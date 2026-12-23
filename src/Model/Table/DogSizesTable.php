<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DogSizes Model
 *
 * @property \App\Model\Table\DogProfilesTable&\Cake\ORM\Association\HasMany $DogProfiles
 * @property \App\Model\Table\FacilityDogSizesTable&\Cake\ORM\Association\HasMany $FacilityDogSizes
 *
 * @method \App\Model\Entity\DogSize newEmptyEntity()
 * @method \App\Model\Entity\DogSize newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DogSize> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DogSize get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DogSize findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DogSize patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DogSize> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DogSize|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DogSize saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DogSize>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogSize>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogSize>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogSize> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogSize>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogSize>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogSize>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogSize> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DogSizesTable extends Table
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

        $this->setTable('dog_sizes');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('DogProfiles', [
            'foreignKey' => 'dog_size_id',
        ]);
        $this->hasMany('FacilityDogSizes', [
            'foreignKey' => 'dog_size_id',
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
            ->scalar('size_code')
            ->maxLength('size_code', 10)
            ->requirePresence('size_code', 'create')
            ->notEmptyString('size_code')
            ->add('size_code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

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
        $rules->add($rules->isUnique(['size_code']), ['errorField' => 'size_code']);

        return $rules;
    }
}
