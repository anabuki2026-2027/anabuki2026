<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityManagers Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @method \App\Model\Entity\FacilityManager newEmptyEntity()
 * @method \App\Model\Entity\FacilityManager newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityManager> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityManager get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityManager findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityManager patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityManager> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityManager|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityManager saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityManager>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityManager>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityManager>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityManager> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityManager>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityManager>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityManager>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityManager> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityManagersTable extends Table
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

        $this->setTable('facility_managers');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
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
            ->notEmptyString('facility_id');

        $validator
            ->notEmptyString('user_id');

        $validator
            ->scalar('role_scope')
            ->maxLength('role_scope', 30)
            ->notEmptyString('role_scope');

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
        $rules->add(
            $rules->isUnique(['facility_id', 'user_id']),
            [
                'errorField' => 'facility_id',
                'message' => __('This combination of facility_id and user_id already exists'),
            ],
        );
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
