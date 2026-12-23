<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityCategories Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\HasMany $Facilities
 *
 * @method \App\Model\Entity\FacilityCategory newEmptyEntity()
 * @method \App\Model\Entity\FacilityCategory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityCategory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityCategory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityCategory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityCategory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityCategory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityCategory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityCategory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityCategory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityCategory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityCategory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityCategory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityCategory> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityCategoriesTable extends Table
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

        $this->setTable('facility_categories');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Facilities', [
            'foreignKey' => 'facility_category_id',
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
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name')
            ->add('name', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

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
        $rules->add($rules->isUnique(['name']), ['errorField' => 'name']);

        return $rules;
    }
}
