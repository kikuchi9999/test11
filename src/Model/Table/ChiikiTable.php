<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Chiiki Model
 *
 * @property \App\Model\Table\AnzensTable&\Cake\ORM\Association\HasMany $Anzens
 * @property \App\Model\Table\CountryTable&\Cake\ORM\Association\HasMany $Country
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
class ChiikiTable extends Table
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

        $this->setTable('chiiki');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('Anzens', [
            'foreignKey' => 'chiiki_id',
        ]);
        $this->hasMany('Country', [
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
            ->integer('chiiki_name')
            ->requirePresence('chiiki_name', 'create')
            ->notEmptyString('chiiki_name');

        return $validator;
    }
}
