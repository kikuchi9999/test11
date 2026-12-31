<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class MailsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('mails');
        $this->setDisplayField('caption');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('caption')
            ->maxLength('caption', 255)
            ->requirePresence('caption', 'create')
            ->notEmptyString('caption', '件名は必須です。');

        $validator
            ->scalar('message')
            ->requirePresence('message', 'create')
            ->notEmptyString('message', '本文は必須です。');

        $validator
            ->scalar('filename1')
            ->maxLength('filename1', 255)
            ->allowEmptyString('filename1');

        $validator
            ->scalar('filename2')
            ->maxLength('filename2', 255)
            ->allowEmptyString('filename2');

        $validator
            ->scalar('filename3')
            ->maxLength('filename3', 255)
            ->allowEmptyString('filename3');

        $validator
            ->scalar('tsuika_email')
            ->maxLength('tsuika_email', 4000)
            ->allowEmptyString('tsuika_email');

        $validator
            ->boolean('to_flg')
            ->allowEmptyString('to_flg');

        $validator
            ->boolean('delete_flg')
            ->allowEmptyString('delete_flg');

        $validator
            ->dateTime('soushinbi')
            ->allowEmptyDateTime('soushinbi');

        return $validator;
    }

    public function findActive(SelectQuery $query, array $options): SelectQuery
    {
        return $query->where([$this->aliasField('delete_flg') => 0]);
    }
}
