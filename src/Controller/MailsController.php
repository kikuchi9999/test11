<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\MailService;
use Cake\Http\Response;
use Cake\ORM\Exception\PersistenceFailedException;

class MailsController extends AppController
{
    private MailService $mailService;

    public function initialize(): void
    {
        parent::initialize();
        $this->mailService = new MailService();
    }

    public function index(): void
    {
        $filters = (array)$this->request->getQueryParams();
        $query = $this->mailService->buildIndexQuery($this->Mails, $filters);

        $this->paginate = [
            'limit' => 10,
            'order' => ['Mails.id' => 'DESC'],
            'sortableFields' => ['Mails.id', 'Mails.caption', 'Mails.to_flg', 'Mails.soushinbi', 'Mails.created', 'Mails.modified'],
        ];

        $mails = $this->paginate($query);
        $this->set(compact('mails', 'filters'));
    }

    public function view(?string $id = null): void
    {
        $mail = $this->Mails->find('active')->where(['Mails.id' => $id])->firstOrFail();
        $this->set(compact('mail'));
    }

    public function add(): ?Response
    {
        $mail = $this->Mails->newEmptyEntity();

        if ($this->request->is('post')) {
            try {
                $mail = $this->mailService->save(
                    $this->Mails,
                    $mail,
                    (array)$this->request->getData(),
                    (array)$this->request->getUploadedFiles()
                );
                if (!$mail->hasErrors()) {
                    $this->Flash->success('メールを登録しました。');

                    return $this->redirect(['action' => 'index']);
                }
            } catch (PersistenceFailedException $exception) {
                $mail = $exception->getEntity();
            }

            $this->Flash->error('メールを登録できませんでした。入力内容を確認してください。');
        }

        $this->set(compact('mail'));

        return null;
    }

    public function edit(?string $id = null): ?Response
    {
        $mail = $this->Mails->find('active')->where(['Mails.id' => $id])->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            try {
                $mail = $this->mailService->save(
                    $this->Mails,
                    $mail,
                    (array)$this->request->getData(),
                    (array)$this->request->getUploadedFiles()
                );
                if (!$mail->hasErrors()) {
                    $this->Flash->success('メールを更新しました。');

                    return $this->redirect(['action' => 'view', $mail->id]);
                }
            } catch (PersistenceFailedException $exception) {
                $mail = $exception->getEntity();
            }

            $this->Flash->error('メールを更新できませんでした。入力内容を確認してください。');
        }

        $this->set(compact('mail'));

        return null;
    }

    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $mail = $this->Mails->find('active')->where(['Mails.id' => $id])->firstOrFail();
        if ($this->mailService->softDelete($this->Mails, $mail)) {
            $this->Flash->success('メールを削除しました。');
        } else {
            $this->Flash->error('メールを削除できませんでした。');
        }

        return $this->redirect(['action' => 'index']);
    }

    public function deliver(?string $id = null): ?Response
    {
        $mail = $this->Mails->find('active')->where(['Mails.id' => $id])->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            try {
                $result = $this->mailService->prepareDelivery(
                    $this->Mails,
                    $mail,
                    (array)$this->request->getData(),
                    (array)$this->request->getUploadedFiles()
                );
                if (!$result['mail']->hasErrors()) {
                    $this->set($result);
                    $this->render('confirm');

                    return null;
                }

                $mail = $result['mail'];
            } catch (PersistenceFailedException $exception) {
                $mail = $exception->getEntity();
            }

            $this->Flash->error('配信確認を表示できませんでした。入力内容を確認してください。');
        }

        $this->set(compact('mail'));
        $this->render('deliver');

        return null;
    }

    public function send(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);

        $mail = $this->Mails->find('active')->where(['Mails.id' => $id])->firstOrFail();

        try {
            $summary = $this->mailService->send($this->Mails, $mail);
            $this->Flash->success(sprintf('メールを配信しました。送信件数: %d件', $summary['count']));
        } catch (\Throwable $exception) {
            $this->Flash->error('メール配信に失敗しました。メール設定と配信先を確認してください。');
        }

        return $this->redirect(['action' => 'view', $mail->id]);
    }
}
