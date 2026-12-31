<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Lineups model.
 */
class LineupsTable extends Table
{
    /**
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        // lineups はアプリ標準DB（josa）とは別の tokiwado DB にあります。
        if (ConnectionManager::getConfig('lineups') === null) {
            $connectionConfig = ConnectionManager::getConfig('default');
            if ($connectionConfig === null) {
                throw new \RuntimeException('標準データベース接続が設定されていません。');
            }
            $connectionConfig['database'] = 'tokiwado';
            ConnectionManager::setConfig('lineups', $connectionConfig);
        }
        $this->setConnection(ConnectionManager::get('lineups'));
        $this->setTable('lineups');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('no')
            ->maxLength('no', 8)
            ->requirePresence('no', 'create')
            ->notEmptyString('no');

        $validator
            ->scalar('name')
            ->maxLength('name', 126)
            ->allowEmptyString('name');

        $validator
            ->scalar('comment')
            ->maxLength('comment', 256)
            ->allowEmptyString('comment');

        $validator
            ->integer('price')
            ->greaterThanOrEqual('price', 0)
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        return $validator;
    }
}
