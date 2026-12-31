<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Anzens Model
 *
 * @property \App\Model\Table\ChiikisTable&\Cake\ORM\Association\BelongsTo $Chiikis
 * @property \App\Model\Table\CountriesTable&\Cake\ORM\Association\BelongsTo $Countries
 * @property \App\Model\Table\MailKekkasTable&\Cake\ORM\Association\HasMany $MailKekkas
 *
 * @method \App\Model\Entity\Anzen newEmptyEntity()
 * @method \App\Model\Entity\Anzen newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Anzen> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Anzen get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Anzen findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Anzen patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Anzen> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Anzen|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Anzen saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Anzen>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Anzen>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Anzen>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Anzen> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Anzen>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Anzen>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Anzen>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Anzen> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AnzensTable extends Table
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

        $this->setTable('anzens');
        $this->setDisplayField('chiiki1');
        $this->setPrimaryKey('id');

        $this->belongsTo('Chiikis', [
            'foreignKey' => 'chiikis_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Countries', [
            'foreignKey' => ['chiikis_id', 'countries_id'],
            'bindingKey' => ['chiikis_id', 'country_no'],
            'joinType' => 'INNER',
        ]);
        $this->hasMany('MailKekkas', [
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
            ->scalar('caption')
            ->maxLength('caption', 255)
            ->allowEmptyString('caption');

        $validator
            ->scalar('message')
            ->allowEmptyString('message');

        $validator
            ->boolean('open_flg')
            ->allowEmptyString('open_flg');

        $validator
            ->decimal('chiikis_id')
            ->notEmptyString('chiikis_id');

        $validator
            ->decimal('countries_id')
            ->notEmptyString('countries_id');

        $validator
            ->scalar('country2')
            ->maxLength('country2', 5)
            ->notEmptyString('country2');

        $validator
            ->scalar('chiiki1')
            ->maxLength('chiiki1', 60)
            ->notEmptyString('chiiki1');

        $validator
            ->scalar('chiiki2')
            ->maxLength('chiiki2', 60)
            ->notEmptyString('chiiki2');

        $validator
            ->scalar('chiiki3')
            ->maxLength('chiiki3', 60)
            ->notEmptyString('chiiki3');

        $validator
            ->scalar('chiiki4')
            ->maxLength('chiiki4', 60)
            ->notEmptyString('chiiki4');

        $validator
            ->scalar('chiiki5')
            ->maxLength('chiiki5', 60)
            ->notEmptyString('chiiki5');

        $validator
            ->scalar('chiiki6')
            ->maxLength('chiiki6', 60)
            ->notEmptyString('chiiki6');

        $validator
            ->scalar('chiiki7')
            ->maxLength('chiiki7', 60)
            ->notEmptyString('chiiki7');

        $validator
            ->scalar('tsuika_email')
            ->allowEmptyString('tsuika_email');

        $validator
            ->scalar('to_flg')
            ->maxLength('to_flg', 1)
            ->requirePresence('to_flg', 'create')
            ->notEmptyString('to_flg');

        $validator
            ->boolean('soushin_flg')
            ->requirePresence('soushin_flg', 'create')
            ->notEmptyString('soushin_flg');

        $validator
            ->integer('soushin_suu')
            ->requirePresence('soushin_suu', 'create')
            ->notEmptyString('soushin_suu');

        $validator
            ->dateTime('soushinbi')
            ->notEmptyDateTime('soushinbi');

        $validator
            ->dateTime('tourokubi')
            ->allowEmptyDateTime('tourokubi');

        $validator
            ->dateTime('koushinbi')
            ->allowEmptyDateTime('koushinbi');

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
        $rules->add($rules->existsIn(['chiikis_id'], 'Chiikis'), ['errorField' => 'chiikis_id']);
        $rules->add($rules->existsIn(['countries_id'], 'Countries'), ['errorField' => 'countries_id']);

        return $rules;
    }
}
