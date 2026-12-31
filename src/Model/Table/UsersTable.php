<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class UsersTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', '名前は必須です。');

        $validator
            ->scalar('email')
            ->maxLength('email', 255)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'メールアドレスは必須です。')
            ->email('email', false, '正しいメールアドレスを入力してください。');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'パスワードは必須です。')
            ->minLength('password', 8, 'パスワードは8文字以上で入力してください。');

        $validator
            ->boolean('to_flg')
            ->allowEmptyString('to_flg');

        $validator
            ->boolean('delete_flg')
            ->allowEmptyString('delete_flg');

        return $validator;
    }

    public function validationUpdate(Validator $validator): Validator
    {
        $validator = $this->validationDefault($validator);
        $validator
            ->allowEmptyString('password');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }

    public function findActive(SelectQuery $query, array $options): SelectQuery
    {
        return $query->where([$this->aliasField('delete_flg') => 0]);
    }
}
