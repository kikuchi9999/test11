<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\Mail;
use App\Model\Table\MailsTable;
use Cake\Core\Configure;
use Cake\I18n\FrozenTime;
use Cake\Mailer\Mailer;
use Cake\ORM\Exception\PersistenceFailedException;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\TableRegistry;
use Cake\Utility\Text;
use Psr\Http\Message\UploadedFileInterface;

class MailService
{
    private const BULK_CHUNK_SIZE = 50;

    public function buildIndexQuery(MailsTable $mailsTable, array $filters): SelectQuery
    {
        $query = $mailsTable->find('active');
        $keyword = trim((string)($filters['keyword'] ?? ''));

        if ($keyword !== '') {
            $query->where([
                'OR' => [
                    'Mails.caption LIKE' => '%' . $keyword . '%',
                    'Mails.message LIKE' => '%' . $keyword . '%',
                ],
            ]);
        }

        return $query;
    }

    public function save(MailsTable $mailsTable, Mail $mail, array $data, array $uploadedFiles): Mail
    {
        $data['to_flg'] = !empty($data['to_flg']) ? 1 : 0;
        $data['delete_flg'] = (int)($mail->delete_flg ?? 0);

        $mail = $mailsTable->patchEntity($mail, $data);
        $this->applyAttachmentChanges($mail, $uploadedFiles);
        if ($mail->hasErrors()) {
            return $mail;
        }

        return $mailsTable->getConnection()->transactional(function () use ($mailsTable, $mail): Mail {
            $saved = $mailsTable->save($mail);
            if (!$saved) {
                throw new PersistenceFailedException($mail, 'メールの保存に失敗しました。');
            }

            return $saved;
        });
    }

    public function prepareDelivery(MailsTable $mailsTable, Mail $mail, array $data, array $uploadedFiles): array
    {
        $mail = $this->save($mailsTable, $mail, $data, $uploadedFiles);
        $summary = $this->buildRecipientSummary($mail);

        return [
            'mail' => $mail,
            'recipientSummary' => $summary,
            'duplicateEmails' => $summary['duplicates'],
            'recipients' => $summary['recipients'],
        ];
    }

    public function send(MailsTable $mailsTable, Mail $mail): array
    {
        $summary = $this->buildRecipientSummary($mail);
        if ($summary['count'] === 0) {
            throw new \RuntimeException('送信先がありません。');
        }

        $attachments = $this->buildAttachments($mail);
        $toAddress = $this->resolveBulkToAddress();
        $chunks = array_chunk($summary['recipients'], self::BULK_CHUNK_SIZE);

        foreach ($chunks as $chunk) {
            $mailer = new Mailer('default');
            $mailer
                ->setTo($toAddress)
                ->setBcc($chunk)
                ->setSubject($mail->caption)
                ->setEmailFormat('text')
                ->setAttachments($attachments)
                ->deliver($mail->message);
        }

        $mail = $mailsTable->patchEntity($mail, [
            'soushinbi' => FrozenTime::now(),
        ], ['validate' => false]);

        $mailsTable->getConnection()->transactional(function () use ($mailsTable, $mail): void {
            $saved = $mailsTable->save($mail, ['validate' => false]);
            if (!$saved) {
                throw new PersistenceFailedException($mail, '送信日時の更新に失敗しました。');
            }
        });

        return $summary;
    }

    public function softDelete(MailsTable $mailsTable, Mail $mail): bool
    {
        return (bool)$mailsTable->getConnection()->transactional(function () use ($mailsTable, $mail) {
            $mail->set('delete_flg', 1);
            return $mailsTable->save($mail);
        });
    }

    private function applyAttachmentChanges(Mail $mail, array $uploadedFiles): void
    {
        foreach ([1, 2, 3] as $index) {
            $fileKey = 'attachment' . $index;
            $column = 'filename' . $index;

            if (
                !empty($uploadedFiles[$fileKey]) &&
                $uploadedFiles[$fileKey] instanceof UploadedFileInterface &&
                $uploadedFiles[$fileKey]->getError() === UPLOAD_ERR_OK
            ) {
                $stored = $this->storeAttachment($uploadedFiles[$fileKey]);
                if ($stored !== null) {
                    $mail->set($column, $stored);
                }
            }
        }
    }

    private function storeAttachment(UploadedFileInterface $uploadedFile): ?string
    {
        $clientFilename = $uploadedFile->getClientFilename();
        if ($clientFilename === null || $clientFilename === '') {
            return null;
        }

        $uploadDir = WWW_ROOT . 'uploads' . DS . 'mails' . DS;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $extension = pathinfo($clientFilename, PATHINFO_EXTENSION);
        $storedName = Text::uuid() . ($extension !== '' ? '.' . strtolower($extension) : '');
        $uploadedFile->moveTo($uploadDir . $storedName);

        return $storedName;
    }

    private function buildRecipientSummary(Mail $mail): array
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $userEmails = $usersTable->find()
            ->select(['email'])
            ->where([
                'Users.to_flg' => 1,
                'Users.delete_flg' => 0,
            ])
            ->enableHydration(false)
            ->all()
            ->extract('email')
            ->map(static fn (?string $email): string => strtolower(trim((string)$email)))
            ->filter(static fn (string $email): bool => $email !== '')
            ->toList();

        $extraEmails = $this->parseEmails((string)$mail->tsuika_email);
        $duplicates = array_values(array_intersect($extraEmails, $userEmails));
        $recipients = array_values(array_unique(array_merge($userEmails, $extraEmails)));

        return [
            'userEmails' => $userEmails,
            'extraEmails' => $extraEmails,
            'duplicates' => $duplicates,
            'recipients' => $recipients,
            'count' => count($recipients),
            'bulkChunks' => count(array_chunk($recipients, self::BULK_CHUNK_SIZE)),
            'chunkSize' => self::BULK_CHUNK_SIZE,
        ];
    }

    private function parseEmails(string $rawEmails): array
    {
        $normalized = str_replace(["\r\n", "\r", ';'], ["\n", "\n", ','], $rawEmails);
        $parts = preg_split('/[\n,\s]+/', $normalized) ?: [];
        $emails = [];

        foreach ($parts as $part) {
            $email = strtolower(trim($part));
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $emails[] = $email;
            }
        }

        return array_values(array_unique($emails));
    }

    private function buildAttachments(Mail $mail): array
    {
        $attachments = [];
        foreach ([1, 2, 3] as $index) {
            $fileName = (string)$mail->{'filename' . $index};
            if ($fileName === '') {
                continue;
            }

            $path = WWW_ROOT . 'uploads' . DS . 'mails' . DS . $fileName;
            if (is_file($path)) {
                $attachments[$fileName] = ['file' => $path];
            }
        }

        return $attachments;
    }

    private function resolveBulkToAddress(): string
    {
        $defaultProfile = (array)Configure::read('Email.default', []);
        $from = $defaultProfile['from'] ?? null;

        if (is_array($from) && $from !== []) {
            $address = array_key_first($from);
            if (is_string($address) && $address !== '') {
                return $address;
            }
        }

        if (is_string($from) && $from !== '') {
            return $from;
        }

        return 'undisclosed-recipients:;';
    }
}
