<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityAccessibilities Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $ConfirmedByUsers
 * @method \App\Model\Entity\FacilityAccessibility newEmptyEntity()
 * @method \App\Model\Entity\FacilityAccessibility newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityAccessibility> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityAccessibility findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityAccessibility> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityAccessibility saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityAccessibility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityAccessibility>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityAccessibility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityAccessibility> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityAccessibility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityAccessibility>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityAccessibility>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityAccessibility> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityAccessibilitiesTable extends Table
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

        $this->setTable('facility_accessibilities');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ConfirmedByUsers', [
            'foreignKey' => 'confirmed_by_user_id',
            'className' => 'Users',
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
            ->notEmptyString('facility_id')
            ->add('facility_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('wheelchair_toilet')
            ->maxLength('wheelchair_toilet', 20)
            ->notEmptyString('wheelchair_toilet')
            ->inList('wheelchair_toilet', ['yes', 'no', 'unconfirmed'], '車椅子対応トイレの値が正しくありません。');

        $validator
            ->scalar('elevator')
            ->maxLength('elevator', 20)
            ->notEmptyString('elevator')
            ->inList('elevator', ['yes', 'no', 'unconfirmed'], 'エレベーターの値が正しくありません。');

        $validator
            ->scalar('assistance_dog_info')
            ->maxLength('assistance_dog_info', 20)
            ->notEmptyString('assistance_dog_info')
            ->inList('assistance_dog_info', ['yes', 'no', 'unconfirmed'], '補助犬対応の値が正しくありません。');

        $validator
            ->date('confirmed_date')
            ->allowEmptyDate('confirmed_date');

        $validator
            ->allowEmptyString('confirmed_by_user_id');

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
        $rules->add($rules->isUnique(['facility_id']), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['confirmed_by_user_id'], 'ConfirmedByUsers'), ['errorField' => 'confirmed_by_user_id']);

        return $rules;
    }
}
