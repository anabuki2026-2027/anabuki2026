<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DogProfiles Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\DogBreedsTable&\Cake\ORM\Association\BelongsTo $DogBreeds
 * @property \App\Model\Table\DogSizesTable&\Cake\ORM\Association\BelongsTo $DogSizes
 *
 * @method \App\Model\Entity\DogProfile newEmptyEntity()
 * @method \App\Model\Entity\DogProfile newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DogProfile> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DogProfile get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DogProfile findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DogProfile patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DogProfile> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DogProfile|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DogProfile saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DogProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogProfile>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogProfile> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogProfile>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DogProfile>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DogProfile> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DogProfilesTable extends Table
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

        $this->setTable('dog_profiles');
        $this->setDisplayField('dog_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DogBreeds', [
            'foreignKey' => 'dog_breed_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DogSizes', [
            'foreignKey' => 'dog_size_id',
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
            ->notEmptyString('user_id')
            ->add('user_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('dog_name')
            ->maxLength('dog_name', 50)
            ->requirePresence('dog_name', 'create')
            ->notEmptyString('dog_name');

        $validator
            ->integer('dog_breed_id')
            ->notEmptyString('dog_breed_id');

        $validator
            ->integer('dog_size_id')
            ->notEmptyString('dog_size_id');

        $validator
            ->scalar('image_path')
            ->maxLength('image_path', 255)
            ->allowEmptyString('image_path');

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
        $rules->add($rules->isUnique(['user_id']), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['dog_breed_id'], 'DogBreeds'), ['errorField' => 'dog_breed_id']);
        $rules->add($rules->existsIn(['dog_size_id'], 'DogSizes'), ['errorField' => 'dog_size_id']);

        return $rules;
    }
}
