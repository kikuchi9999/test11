<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Kaiins Model
 *
 * @property \App\Model\Table\MailKekkasTable&\Cake\ORM\Association\HasMany $MailKekkas
 *
 * @method \App\Model\Entity\Kaiin newEmptyEntity()
 * @method \App\Model\Entity\Kaiin newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Kaiin> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Kaiin get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Kaiin findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Kaiin patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Kaiin> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Kaiin|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Kaiin saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Kaiin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Kaiin>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Kaiin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Kaiin> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Kaiin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Kaiin>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Kaiin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Kaiin> deleteManyOrFail(iterable $entities, array $options = [])
 */
class KaiinsTable extends Table
{
    
	// public $virtualFields = array(
	// 	'tantou_shimei'	=> 'CONCAT(IFNULL(Kaiin.tantou_miyoji, \'\'), IFNULL(Kaiin.tantou_namae, \'\'))',
	// 	'tantou_shimei_kana'	=> 'CONCAT(IFNULL(Kaiin.tantou_miyoji_kana, \'\'), IFNULL(Kaiin.tantou_namae_kana, \'\'))',
    // );
        /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('kaiins');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->hasMany('MailKekkas', [
            'foreignKey' => 'kaiin_id',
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
            ->scalar('kaiin_no')
            ->maxLength('kaiin_no', 10)
            ->allowEmptyString('kaiin_no')
            ->add('kaiin_no', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('password')
            ->maxLength('password', 4)
            ->allowEmptyString('password');

        $validator
            ->boolean('duplicate')
            ->allowEmptyString('duplicate');

        $validator
            ->scalar('company')
            ->maxLength('company', 128)
            ->allowEmptyString('company');

        $validator
            ->scalar('company_kana')
            ->maxLength('company_kana', 128)
            ->allowEmptyString('company_kana');

        $validator
            ->scalar('yakuin_yakusyoku')
            ->maxLength('yakuin_yakusyoku', 128)
            ->allowEmptyString('yakuin_yakusyoku');

        $validator
            ->scalar('yakuin_miyoji')
            ->maxLength('yakuin_miyoji', 128)
            ->allowEmptyString('yakuin_miyoji');

        $validator
            ->scalar('yakuin_namae')
            ->maxLength('yakuin_namae', 128)
            ->allowEmptyString('yakuin_namae');

        $validator
            ->scalar('yakuin_miyoji_kana')
            ->maxLength('yakuin_miyoji_kana', 128)
            ->allowEmptyString('yakuin_miyoji_kana');

        $validator
            ->scalar('yakuin_namae_kana')
            ->maxLength('yakuin_namae_kana', 128)
            ->allowEmptyString('yakuin_namae_kana');

        $validator
            ->scalar('tantou_busyo')
            ->maxLength('tantou_busyo', 128)
            ->allowEmptyString('tantou_busyo');

        $validator
            ->scalar('tantou_busyo_kana')
            ->maxLength('tantou_busyo_kana', 128)
            ->allowEmptyString('tantou_busyo_kana');

        $validator
            ->scalar('tantou_yakusyoku')
            ->maxLength('tantou_yakusyoku', 128)
            ->allowEmptyString('tantou_yakusyoku');

        $validator
            ->scalar('tantou_miyoji')
            ->maxLength('tantou_miyoji', 128)
            ->allowEmptyString('tantou_miyoji');

        $validator
            ->scalar('tantou_namae')
            ->maxLength('tantou_namae', 128)
            ->allowEmptyString('tantou_namae');

        $validator
            ->scalar('tantou_miyoji_kana')
            ->maxLength('tantou_miyoji_kana', 128)
            ->allowEmptyString('tantou_miyoji_kana');

        $validator
            ->scalar('tantou_namae_kana')
            ->maxLength('tantou_namae_kana', 128)
            ->allowEmptyString('tantou_namae_kana');

        $validator
            ->scalar('tantou_yuubinno1')
            ->maxLength('tantou_yuubinno1', 3)
            ->allowEmptyString('tantou_yuubinno1');

        $validator
            ->scalar('tantou_yuubinno2')
            ->maxLength('tantou_yuubinno2', 4)
            ->allowEmptyString('tantou_yuubinno2');

        $validator
            ->allowEmptyString('tantou_ken_cd');

        $validator
            ->allowEmptyString('tantou_ken');

        $validator
            ->scalar('tantou_shi')
            ->maxLength('tantou_shi', 64)
            ->allowEmptyString('tantou_shi');

        $validator
            ->scalar('tantou_banchi')
            ->maxLength('tantou_banchi', 128)
            ->allowEmptyString('tantou_banchi');

        $validator
            ->scalar('tantou_tel')
            ->maxLength('tantou_tel', 15)
            ->allowEmptyString('tantou_tel');

        $validator
            ->scalar('tantou_tel1')
            ->maxLength('tantou_tel1', 4)
            ->allowEmptyString('tantou_tel1');

        $validator
            ->scalar('tantou_tel2')
            ->maxLength('tantou_tel2', 4)
            ->allowEmptyString('tantou_tel2');

        $validator
            ->scalar('tantou_tel3')
            ->maxLength('tantou_tel3', 4)
            ->allowEmptyString('tantou_tel3');

        $validator
            ->scalar('tantou_fax')
            ->maxLength('tantou_fax', 15)
            ->allowEmptyString('tantou_fax');

        $validator
            ->scalar('tantou_fax1')
            ->maxLength('tantou_fax1', 4)
            ->allowEmptyString('tantou_fax1');

        $validator
            ->scalar('tantou_fax2')
            ->maxLength('tantou_fax2', 4)
            ->allowEmptyString('tantou_fax2');

        $validator
            ->scalar('tantou_fax3')
            ->maxLength('tantou_fax3', 4)
            ->allowEmptyString('tantou_fax3');

        $validator
            ->scalar('tantou_email')
            ->maxLength('tantou_email', 128)
            ->allowEmptyString('tantou_email');

        $validator
            ->integer('gyousyu')
            ->allowEmptyString('gyousyu');

        $validator
            ->integer('hakensyasuu')
            ->allowEmptyString('hakensyasuu');

        $validator
            ->scalar('hakenchiiki')
            ->maxLength('hakenchiiki', 7)
            ->allowEmptyString('hakenchiiki');

        $validator
            ->integer('hakenchiiki_id')
            ->allowEmptyString('hakenchiiki_id');

        $validator
            ->scalar('hakenkokumei')
            ->maxLength('hakenkokumei', 128)
            ->allowEmptyString('hakenkokumei');

        $validator
            ->scalar('bikou')
            ->allowEmptyString('bikou');

        $validator
            ->scalar('keiri_company')
            ->maxLength('keiri_company', 128)
            ->allowEmptyString('keiri_company');

        $validator
            ->scalar('keiri_company_kana')
            ->maxLength('keiri_company_kana', 128)
            ->allowEmptyString('keiri_company_kana');

        $validator
            ->scalar('keiri_busyo')
            ->maxLength('keiri_busyo', 128)
            ->allowEmptyString('keiri_busyo');

        $validator
            ->scalar('keiri_busyo_kana')
            ->maxLength('keiri_busyo_kana', 128)
            ->allowEmptyString('keiri_busyo_kana');

        $validator
            ->scalar('keiri_yakusyoku')
            ->maxLength('keiri_yakusyoku', 128)
            ->allowEmptyString('keiri_yakusyoku');

        $validator
            ->scalar('keiri_miyoji')
            ->maxLength('keiri_miyoji', 128)
            ->allowEmptyString('keiri_miyoji');

        $validator
            ->scalar('keiri_namae')
            ->maxLength('keiri_namae', 128)
            ->allowEmptyString('keiri_namae');

        $validator
            ->scalar('keiri_miyoji_kana')
            ->maxLength('keiri_miyoji_kana', 128)
            ->allowEmptyString('keiri_miyoji_kana');

        $validator
            ->scalar('keiri_namae_kana')
            ->maxLength('keiri_namae_kana', 128)
            ->allowEmptyString('keiri_namae_kana');

        $validator
            ->scalar('keiri_yuubinno1')
            ->maxLength('keiri_yuubinno1', 3)
            ->allowEmptyString('keiri_yuubinno1');

        $validator
            ->scalar('keiri_yuubinno2')
            ->maxLength('keiri_yuubinno2', 4)
            ->allowEmptyString('keiri_yuubinno2');

        $validator
            ->scalar('keiri_ken')
            ->maxLength('keiri_ken', 4)
            ->allowEmptyString('keiri_ken');

        $validator
            ->scalar('keiri_shi')
            ->maxLength('keiri_shi', 64)
            ->allowEmptyString('keiri_shi');

        $validator
            ->scalar('keiri_banchi')
            ->maxLength('keiri_banchi', 128)
            ->allowEmptyString('keiri_banchi');

        $validator
            ->scalar('keiri_tel')
            ->maxLength('keiri_tel', 15)
            ->allowEmptyString('keiri_tel');

        $validator
            ->scalar('keiri_tel1')
            ->maxLength('keiri_tel1', 4)
            ->allowEmptyString('keiri_tel1');

        $validator
            ->scalar('keiri_tel2')
            ->maxLength('keiri_tel2', 4)
            ->allowEmptyString('keiri_tel2');

        $validator
            ->scalar('keiri_tel3')
            ->maxLength('keiri_tel3', 4)
            ->allowEmptyString('keiri_tel3');

        $validator
            ->scalar('keiri_fax')
            ->maxLength('keiri_fax', 15)
            ->allowEmptyString('keiri_fax');

        $validator
            ->scalar('keiri_fax1')
            ->maxLength('keiri_fax1', 4)
            ->allowEmptyString('keiri_fax1');

        $validator
            ->scalar('keiri_fax2')
            ->maxLength('keiri_fax2', 4)
            ->allowEmptyString('keiri_fax2');

        $validator
            ->scalar('keiri_fax3')
            ->maxLength('keiri_fax3', 4)
            ->allowEmptyString('keiri_fax3');

        $validator
            ->scalar('keiri_email')
            ->maxLength('keiri_email', 128)
            ->allowEmptyString('keiri_email');

        $validator
            ->date('nyuukaibi')
            ->allowEmptyDate('nyuukaibi');

        $validator
            ->date('nyuukaikin')
            ->allowEmptyDate('nyuukaikin');

        $validator
            ->decimal('nennkaihi')
            ->allowEmptyString('nennkaihi');

        $validator
            ->boolean('taikai_flg')
            ->allowEmptyString('taikai_flg');

        $validator
            ->date('taikaibi')
            ->allowEmptyDate('taikaibi');

        $validator
            ->dateTime('taikai_syoribi')
            ->allowEmptyDateTime('taikai_syoribi');

        $validator
            ->integer('old_no')
            ->allowEmptyString('old_no');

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
        $rules->add($rules->isUnique(['kaiin_no'], ['allowMultipleNulls' => true]), ['errorField' => 'kaiin_no']);

        return $rules;
    }
}
