<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * SearchSynonyms Model
 *
 * @method \App\Model\Entity\SearchSynonym newEmptyEntity()
 * @method \App\Model\Entity\SearchSynonym newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\SearchSynonym> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\SearchSynonym get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\SearchSynonym findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\SearchSynonym patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\SearchSynonym> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\SearchSynonym|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\SearchSynonym saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\SearchSynonym>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SearchSynonym>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SearchSynonym>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SearchSynonym> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SearchSynonym>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SearchSynonym>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\SearchSynonym>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\SearchSynonym> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class SearchSynonymsTable extends Table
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

        $this->setTable('search_synonyms');
        $this->setDisplayField('keyword');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('keyword')
            ->maxLength('keyword', 100)
            ->requirePresence('keyword', 'create')
            ->notEmptyString('keyword');

        $validator
            ->scalar('normalized_code')
            ->maxLength('normalized_code', 50)
            ->requirePresence('normalized_code', 'create')
            ->notEmptyString('normalized_code');

        $validator
            ->scalar('category_type')
            ->maxLength('category_type', 50)
            ->requirePresence('category_type', 'create')
            ->notEmptyString('category_type');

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
            $rules->isUnique(['keyword', 'category_type']),
            [
                'errorField' => 'keyword',
                'message' => __('This combination of keyword and category_type already exists'),
            ],
        );

        return $rules;
    }
}
