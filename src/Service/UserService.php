<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\User;
use App\Model\Table\UsersTable;
use Cake\ORM\Exception\PersistenceFailedException;
use Cake\ORM\Query\SelectQuery;

class UserService
{
    public function buildIndexQuery(UsersTable $usersTable, array $filters): SelectQuery
    {
        $query = $usersTable->find('active');
        $keyword = trim((string)($filters['keyword'] ?? ''));

        if ($keyword !== '') {
            $query->where([
                'OR' => [
                    'Users.name LIKE' => '%' . $keyword . '%',
                    'Users.email LIKE' => '%' . $keyword . '%',
                ],
            ]);
        }

        return $query;
    }

    public function save(UsersTable $usersTable, User $user, array $data, string $validation = 'default'): User
    {
        $data['to_flg'] = !empty($data['to_flg']) ? 1 : 0;
        $data['delete_flg'] = 0;

        if ($validation === 'update' && empty($data['password'])) {
            unset($data['password']);
        }

        $user = $usersTable->patchEntity($user, $data, ['validate' => $validation]);
        if ($user->hasErrors()) {
            return $user;
        }

        return $usersTable->getConnection()->transactional(function () use ($usersTable, $user): User {
            $saved = $usersTable->save($user);
            if (!$saved) {
                throw new PersistenceFailedException($user, 'ユーザーの保存に失敗しました。');
            }

            return $saved;
        });
    }

    public function softDelete(UsersTable $usersTable, User $user): bool
    {
        return (bool)$usersTable->getConnection()->transactional(function () use ($usersTable, $user) {
            $user->set('delete_flg', 1);
            return $usersTable->save($user);
        });
    }
}
