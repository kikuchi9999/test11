<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class UserRegistrationsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('user_registrations');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('kaisyamei')
            ->maxLength('kaisyamei', 255)
            ->requirePresence('kaisyamei', 'create')
            ->notEmptyString('kaisyamei', '会社名を入力してください。');

        $validator
            ->scalar('syozoku')
            ->maxLength('syozoku', 255)
            ->requirePresence('syozoku', 'create')
            ->notEmptyString('syozoku', '所属を入力してください。');

        $validator
            ->scalar('miyoji')
            ->maxLength('miyoji', 100)
            ->requirePresence('miyoji', 'create')
            ->notEmptyString('miyoji', '名字を入力してください。');

        $validator
            ->scalar('namae')
            ->maxLength('namae', 100)
            ->requirePresence('namae', 'create')
            ->notEmptyString('namae', '名前を入力してください。');

        $validator
            ->scalar('email')
            ->maxLength('email', 255)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'メールアドレスを入力してください。')
            ->email('email', false, '正しいメールアドレスを入力してください。');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']), [
            'errorField' => 'email',
            'message' => 'このメールアドレスは既に登録されています。',
        ]);

        return $rules;
    }
}
