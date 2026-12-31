<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\UserService;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Cake\ORM\Exception\PersistenceFailedException;

class UsersController extends AppController
{
    private UserService $userService;

    public function initialize(): void
    {
        parent::initialize();
        $this->userService = new UserService();
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
    }

    public function index(): void
    {
        $filters = (array)$this->request->getQueryParams();
        $query = $this->userService->buildIndexQuery($this->Users, $filters);

        $this->paginate = [
            'limit' => 10,
            'order' => ['Users.id' => 'DESC'],
            'sortableFields' => ['Users.id', 'Users.name', 'Users.email', 'Users.to_flg', 'Users.created', 'Users.modified'],
        ];

        $users = $this->paginate($query);
        $this->set(compact('users', 'filters'));
    }

    public function view(?string $id = null): void
    {
        $user = $this->Users->find('active')->where(['Users.id' => $id])->firstOrFail();
        $this->set(compact('user'));
    }

    public function add(): ?Response
    {
        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            try {
                $user = $this->userService->save($this->Users, $user, (array)$this->request->getData(), 'default');
                if (!$user->hasErrors()) {
                    $this->Flash->success('ユーザーを登録しました。');

                    return $this->redirect(['action' => 'index']);
                }
            } catch (PersistenceFailedException $exception) {
                $user = $exception->getEntity();
            }

            $this->Flash->error('ユーザーを登録できませんでした。入力内容を確認してください。');
        }

        $this->set(compact('user'));

        return null;
    }

    public function edit(?string $id = null): ?Response
    {
        $user = $this->Users->find('active')->where(['Users.id' => $id])->firstOrFail();

        if ($this->request->is(['patch', 'post', 'put'])) {
            try {
                $user = $this->userService->save($this->Users, $user, (array)$this->request->getData(), 'update');
                if (!$user->hasErrors()) {
                    $this->Flash->success('ユーザーを更新しました。');

                    return $this->redirect(['action' => 'view', $user->id]);
                }
            } catch (PersistenceFailedException $exception) {
                $user = $exception->getEntity();
            }

            $this->Flash->error('ユーザーを更新できませんでした。入力内容を確認してください。');
        }

        $this->set(compact('user'));

        return null;
    }

    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);

        $user = $this->Users->find('active')->where(['Users.id' => $id])->firstOrFail();
        if ($this->userService->softDelete($this->Users, $user)) {
            $this->Flash->success('ユーザーを削除しました。');
        } else {
            $this->Flash->error('ユーザーを削除できませんでした。');
        }

        return $this->redirect(['action' => 'index']);
    }
}
