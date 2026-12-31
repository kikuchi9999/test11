<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Seminars Model
 *
 * @method \App\Model\Entity\Seminar newEmptyEntity()
 * @method \App\Model\Entity\Seminar newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Seminar> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Seminar get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Seminar findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Seminar patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Seminar> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Seminar|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Seminar saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Seminar>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Seminar>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Seminar>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Seminar> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Seminar>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Seminar>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Seminar>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Seminar> deleteManyOrFail(iterable $entities, array $options = [])
 */
class SeminarsTable extends Table
{
    /**
     * @param array<string, mixed> $config Table configuration.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('seminars');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'tourokubi' => 'new',
                    'koushinbi' => 'always',
                ],
            ],
        ]);
    }

    /**
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->nonNegativeInteger('seminar_no')
            ->allowEmptyString('seminar_no');

        $validator
            ->integer('bosyuu_kbn')
            ->nonNegativeInteger('bosyuu_kbn')
            ->requirePresence('bosyuu_kbn', 'create')
            ->notEmptyString('bosyuu_kbn');

        $validator
            ->scalar('title')
            ->maxLength('title', 128)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('endai')
            ->maxLength('endai', 128)
            ->allowEmptyString('endai');

        $validator
            ->scalar('koushi')
            ->maxLength('koushi', 255)
            ->allowEmptyString('koushi');

        $validator
            ->scalar('gaiyou')
            ->allowEmptyString('gaiyou');

        $validator
            ->scalar('syousai')
            ->allowEmptyString('syousai');

        $validator
            ->date('kaisaibi')
            ->requirePresence('kaisaibi', 'create')
            ->notEmptyDate('kaisaibi');

        $validator
            ->scalar('kaisaibi_txt')
            ->maxLength('kaisaibi_txt', 32)
            ->requirePresence('kaisaibi_txt', 'create')
            ->notEmptyString('kaisaibi_txt');

        $validator
            ->scalar('kaisaijikan')
            ->maxLength('kaisaijikan', 128)
            ->allowEmptyString('kaisaijikan');

        $validator
            ->scalar('hiyou')
            ->maxLength('hiyou', 128)
            ->allowEmptyString('hiyou');

        $validator
            ->scalar('teiin')
            ->maxLength('teiin', 128)
            ->allowEmptyString('teiin');

        $validator
            ->scalar('kaizyou_name')
            ->maxLength('kaizyou_name', 128)
            ->requirePresence('kaizyou_name', 'create')
            ->notEmptyString('kaizyou_name');

        $validator
            ->scalar('kaizyou_address')
            ->allowEmptyString('kaizyou_address');

        $validator
            ->scalar('kaizyou_renrakusaki')
            ->maxLength('kaizyou_renrakusaki', 128)
            ->allowEmptyString('kaizyou_renrakusaki');

        $validator
            ->scalar('kaizyou_url')
            ->maxLength('kaizyou_url', 255)
            ->url('kaizyou_url')
            ->allowEmptyString('kaizyou_url');

        $validator
            ->scalar('kaizyou_koutsuu')
            ->allowEmptyString('kaizyou_koutsuu');

        $validator
            ->scalar('kaizyou_syousai')
            ->allowEmptyString('kaizyou_syousai');

        $validator
            ->nonNegativeInteger('uketsuke_suu')
            ->allowEmptyString('uketsuke_suu');

        $validator
            ->nonNegativeInteger('uketsuke_teiin')
            ->allowEmptyString('uketsuke_teiin');

        $validator
            ->date('uketsuke_kaishibi')
            ->allowEmptyDate('uketsuke_kaishibi');

        $validator
            ->date('uketsuke_shimekiribi')
            ->allowEmptyDate('uketsuke_shimekiribi');

        $validator
            ->scalar('kaiin_title')
            ->maxLength('kaiin_title', 128)
            ->allowEmptyString('kaiin_title');

        $validator
            ->scalar('kaiin_endai')
            ->maxLength('kaiin_endai', 128)
            ->allowEmptyString('kaiin_endai');

        $validator
            ->scalar('kaiin_koushi')
            ->maxLength('kaiin_koushi', 255)
            ->allowEmptyString('kaiin_koushi');

        $validator
            ->scalar('kaiin_gaiyou')
            ->allowEmptyString('kaiin_gaiyou');

        $validator
            ->scalar('kaiin_syousai')
            ->allowEmptyString('kaiin_syousai');

        $validator
            ->date('kaiin_kaisaibi')
            ->allowEmptyDate('kaiin_kaisaibi');

        $validator
            ->scalar('kaiin_kaisaibi_txt')
            ->maxLength('kaiin_kaisaibi_txt', 32)
            ->allowEmptyString('kaiin_kaisaibi_txt');

        $validator
            ->scalar('kaiin_kaisaijikan')
            ->maxLength('kaiin_kaisaijikan', 128)
            ->allowEmptyString('kaiin_kaisaijikan');

        $validator
            ->scalar('kaiin_hiyou')
            ->maxLength('kaiin_hiyou', 128)
            ->allowEmptyString('kaiin_hiyou');

        $validator
            ->scalar('kaiin_teiin')
            ->maxLength('kaiin_teiin', 128)
            ->allowEmptyString('kaiin_teiin');

        $validator
            ->scalar('kaiin_kaizyou_name')
            ->maxLength('kaiin_kaizyou_name', 128)
            ->allowEmptyString('kaiin_kaizyou_name');

        $validator
            ->scalar('kaiin_kaizyou_address')
            ->allowEmptyString('kaiin_kaizyou_address');

        $validator
            ->scalar('kaiin_kaizyou_renrakusaki')
            ->maxLength('kaiin_kaizyou_renrakusaki', 128)
            ->allowEmptyString('kaiin_kaizyou_renrakusaki');

        $validator
            ->scalar('kaiin_kaizyou_url')
            ->maxLength('kaiin_kaizyou_url', 255)
            ->url('kaiin_kaizyou_url')
            ->allowEmptyString('kaiin_kaizyou_url');

        $validator
            ->scalar('kaiin_kaizyou_koutsuu')
            ->allowEmptyString('kaiin_kaizyou_koutsuu');

        $validator
            ->nonNegativeInteger('kaiin_uketsuke_suu')
            ->allowEmptyString('kaiin_uketsuke_suu');

        $validator
            ->nonNegativeInteger('kaiin_uketsuke_teiin')
            ->allowEmptyString('kaiin_uketsuke_teiin');

        $validator
            ->date('kaiin_uketsuke_kaishibi')
            ->allowEmptyDate('kaiin_uketsuke_kaishibi');

        $validator
            ->date('kaiin_uketsuke_shimekiribi')
            ->allowEmptyDate('kaiin_uketsuke_shimekiribi');

        $validator
            ->boolean('open_flg')
            ->requirePresence('open_flg', 'create');

        $validator
            ->boolean('bosyuu_flg')
            ->requirePresence('bosyuu_flg', 'create');

        $validator
            ->boolean('del_flg')
            ->requirePresence('del_flg', 'create');

        $validator
            ->dateTime('tourokubi')
            ->allowEmptyDateTime('tourokubi');

        $validator
            ->dateTime('koushinbi')
            ->allowEmptyDateTime('koushinbi');

        $validator = $this->addDateComparison(
            $validator,
            'uketsuke_shimekiribi',
            'uketsuke_kaishibi',
            'Reception end date must be on or after the reception start date.'
        );
        $validator = $this->addDateComparison(
            $validator,
            'kaisaibi',
            'uketsuke_shimekiribi',
            'Event date must be on or after the reception end date.'
        );
        $validator = $this->addDateComparison(
            $validator,
            'kaiin_uketsuke_shimekiribi',
            'kaiin_uketsuke_kaishibi',
            'Member reception end date must be on or after the member reception start date.'
        );
        $validator = $this->addDateComparison(
            $validator,
            'kaiin_kaisaibi',
            'kaiin_uketsuke_shimekiribi',
            'Member event date must be on or after the member reception end date.'
        );
        $validator = $this->addCountComparison(
            $validator,
            'uketsuke_suu',
            'uketsuke_teiin',
            'Current application count must be less than or equal to the application limit.'
        );
        $validator = $this->addCountComparison(
            $validator,
            'kaiin_uketsuke_suu',
            'kaiin_uketsuke_teiin',
            'Member application count must be less than or equal to the member application limit.'
        );

        return $validator;
    }

    private function addDateComparison(
        Validator $validator,
        string $field,
        string $baseField,
        string $message
    ): Validator {
        return $validator->add($field, 'afterOrSame' . $baseField, [
            'rule' => function ($value, array $context) use ($baseField): bool {
                $baseValue = $context['data'][$baseField] ?? null;
                $current = $this->toComparableDate($value);
                $base = $this->toComparableDate($baseValue);

                if ($current === null || $base === null) {
                    return true;
                }

                return $current >= $base;
            },
            'message' => $message,
        ]);
    }

    private function addCountComparison(
        Validator $validator,
        string $field,
        string $limitField,
        string $message
    ): Validator {
        return $validator->add($field, 'lessThanLimit' . $limitField, [
            'rule' => static function ($value, array $context) use ($limitField): bool {
                $limit = $context['data'][$limitField] ?? null;
                if ($value === null || $value === '' || $limit === null || $limit === '') {
                    return true;
                }

                return (int)$value <= (int)$limit;
            },
            'message' => $message,
        ]);
    }

    /**
     * @param mixed $value Incoming date value
     * @return int|null
     */
    private function toComparableDate(mixed $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            $year = $value['year'] ?? null;
            $month = $value['month'] ?? null;
            $day = $value['day'] ?? null;
            if ($year === null || $month === null || $day === null) {
                return null;
            }

            $value = sprintf('%04d-%02d-%02d', (int)$year, (int)$month, (int)$day);
        }

        $timestamp = strtotime((string)$value);

        return $timestamp === false ? null : $timestamp;
    }
}
