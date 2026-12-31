<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Chiikis Model
 *
 * @property \App\Model\Table\CountriesTable&\Cake\ORM\Association\HasMany $Countries
 *
 * @method \App\Model\Entity\Chiiki newEmptyEntity()
 * @method \App\Model\Entity\Chiiki newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Chiiki> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Chiiki get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Chiiki findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Chiiki patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Chiiki> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Chiiki|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Chiiki saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Chiiki>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chiiki>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chiiki>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chiiki> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chiiki>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chiiki>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Chiiki>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Chiiki> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ChiikisTable extends Table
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

        $this->setTable('chiikis');
        $this->setDisplayField('chiiki_name');
        $this->setPrimaryKey('id');

        $this->hasMany('Countries', [
            'foreignKey' => 'chiiki_id',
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
            ->scalar('chiiki_name')
            ->maxLength('chiiki_name', 24)
            ->requirePresence('chiiki_name', 'create')
            ->notEmptyString('chiiki_name');

        $validator
            ->decimal('old__id')
            ->requirePresence('old__id', 'create')
            ->notEmptyString('old__id');

        return $validator;
    }
}
