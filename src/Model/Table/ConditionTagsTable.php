<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ConditionTags Model
 *
 * @property \App\Model\Table\FacilityConditionTagsTable&\Cake\ORM\Association\HasMany $FacilityConditionTags
 *
 * @method \App\Model\Entity\ConditionTag newEmptyEntity()
 * @method \App\Model\Entity\ConditionTag newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ConditionTag> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ConditionTag get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ConditionTag findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ConditionTag patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ConditionTag> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ConditionTag|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ConditionTag saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ConditionTag>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ConditionTag> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ConditionTag>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ConditionTag>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ConditionTag> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ConditionTagsTable extends Table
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

        $this->setTable('condition_tags');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('FacilityConditionTags', [
            'foreignKey' => 'condition_tag_id',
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
            ->scalar('code')
            ->maxLength('code', 40)
            ->requirePresence('code', 'create')
            ->notEmptyString('code')
            ->add('code', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('name')
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('category')
            ->maxLength('category', 50)
            ->allowEmptyString('category');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

        $validator
            ->boolean('is_active')
            ->notEmptyString('is_active');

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
        $rules->add($rules->isUnique(['code']), ['errorField' => 'code']);

        return $rules;
    }
}
