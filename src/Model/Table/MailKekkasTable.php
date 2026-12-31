<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * MailKekkas Model
 *
 * @property \App\Model\Table\MailsTable&\Cake\ORM\Association\BelongsTo $Mails
 * @property \App\Model\Table\AnzensTable&\Cake\ORM\Association\BelongsTo $Anzens
 *
 * @method \App\Model\Entity\MailKekka newEmptyEntity()
 * @method \App\Model\Entity\MailKekka newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\MailKekka> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\MailKekka get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\MailKekka findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\MailKekka patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\MailKekka> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\MailKekka|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\MailKekka saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\MailKekka>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MailKekka>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MailKekka>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MailKekka> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MailKekka>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MailKekka>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\MailKekka>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\MailKekka> deleteManyOrFail(iterable $entities, array $options = [])
 */
class MailKekkasTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('mail_kekkas');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->belongsTo('Mails', [
            'foreignKey' => 'mail_id',
        ]);
        $this->belongsTo('Anzens', [
            'foreignKey' => 'anzen_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('haishin_kbn')
            ->maxLength('haishin_kbn', 1)
            ->allowEmptyString('haishin_kbn');

        $validator
            ->nonNegativeInteger('mail_id')
            ->allowEmptyString('mail_id');

        $validator
            ->nonNegativeInteger('anzen_id')
            ->allowEmptyString('anzen_id');

        $validator
            ->nonNegativeInteger('kaiin_id')
            ->allowEmptyString('kaiin_id');

        $validator
            ->scalar('kaiin_no')
            ->maxLength('kaiin_no', 10)
            ->allowEmptyString('kaiin_no');

        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email');

        $validator
            ->boolean('soushin_kekka')
            ->allowEmptyString('soushin_kekka');

        $validator
            ->dateTime('soushinbi')
            ->allowEmptyDateTime('soushinbi');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['mail_id'], 'Mails'), ['errorField' => 'mail_id']);
        $rules->add($rules->existsIn(['anzen_id'], 'Anzens'), ['errorField' => 'anzen_id']);

        return $rules;
    }
}
