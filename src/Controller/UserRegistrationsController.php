<?php
declare(strict_types=1);

namespace App\Controller;

use App\Mailer\UserRegistrationsMailer;
use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Response;
use Cake\Log\Log;

class UserRegistrationsController extends AppController
{
    private const FORM_FIELDS = [
        'kaisyamei',
        'syozoku',
        'miyoji',
        'namae',
        'email',
    ];

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->addUnauthenticatedActions(['index', 'input', 'confirm', 'submit', 'complete']);
    }

    public function index(): Response
    {
        return $this->redirect(['action' => 'input']);
    }

    public function input(): ?Response
    {
        $registration = $this->UserRegistrations->newEmptyEntity();

        if ($this->request->is('post')) {
            $registration = $this->UserRegistrations->patchEntity(
                $registration,
                $this->extractFormData((array)$this->request->getData())
            );
        }

        $this->set(compact('registration'));

        return null;
    }

    public function confirm(): ?Response
    {
        $this->request->allowMethod(['post']);

        $registration = $this->UserRegistrations->newEmptyEntity();
        $formData = $this->extractFormData((array)$this->request->getData());
        $registration = $this->UserRegistrations->patchEntity($registration, $formData);

        if ($registration->hasErrors()) {
            $this->set(compact('registration'));
            $this->render('input');

            return null;
        }

        $this->set(compact('registration', 'formData'));

        return null;
    }

    public function submit(): Response
    {
        $this->request->allowMethod(['post']);

        $registration = $this->UserRegistrations->newEmptyEntity();
        $formData = $this->extractFormData((array)$this->request->getData());
        $registration = $this->UserRegistrations->patchEntity($registration, $formData);

        if ($registration->hasErrors()) {
            $this->set(compact('registration'));
            $this->render('input');

            return $this->response;
        }

        $saved = $this->UserRegistrations->save($registration);
        if (!$saved) {
            $this->Flash->error('入力内容を確認してください。');
            $this->set(compact('registration'));
            $this->render('input');

            return $this->response;
        }

        $mailSent = true;
        try {
            (new UserRegistrationsMailer('default'))->send('completed', [$saved]);
            $this->Flash->success('ユーザー登録が完了しました。確認メールを送信しました。');
        } catch (\Throwable $exception) {
            $mailSent = false;
            Log::error($exception->getMessage());
            $this->Flash->warning('ユーザー登録は完了しましたが、確認メールの送信に失敗しました。');
        }

        $this->request->getSession()->write('UserRegistrations.completedId', $saved->id);
        $this->request->getSession()->write('UserRegistrations.mailSent', $mailSent);

        return $this->redirect(['action' => 'complete', $saved->id]);
    }

    public function complete(?string $id = null): ?Response
    {
        $completedId = $this->request->getSession()->read('UserRegistrations.completedId');
        if ($id === null || (string)$completedId !== (string)$id) {
            throw new BadRequestException('不正なアクセスです。');
        }

        $mailSent = (bool)$this->request->getSession()->read('UserRegistrations.mailSent');
        $registration = $this->UserRegistrations->get($id);
        $this->request->getSession()->delete('UserRegistrations.completedId');
        $this->request->getSession()->delete('UserRegistrations.mailSent');
        $this->set(compact('registration', 'mailSent'));

        return null;
    }

    private function extractFormData(array $data): array
    {
        $formData = [];
        foreach (self::FORM_FIELDS as $field) {
            $formData[$field] = trim((string)($data[$field] ?? ''));
        }

        return $formData;
    }
}
