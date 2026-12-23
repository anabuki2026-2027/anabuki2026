<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizOptions Model
 *
 * @property \App\Model\Table\QuizQuestionsTable&\Cake\ORM\Association\BelongsTo $QuizQuestions
 *
 * @method \App\Model\Entity\QuizOption newEmptyEntity()
 * @method \App\Model\Entity\QuizOption newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizOption> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\QuizOption get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\QuizOption findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\QuizOption patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizOption> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\QuizOption|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\QuizOption saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\QuizOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizOption>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizOption> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizOption>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizOption> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizOptionsTable extends Table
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

        $this->setTable('quiz_options');
        $this->setDisplayField('option_text');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'quiz_question_id',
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
            ->notEmptyString('quiz_question_id');

        $validator
            ->scalar('option_text')
            ->maxLength('option_text', 255)
            ->requirePresence('option_text', 'create')
            ->notEmptyString('option_text');

        $validator
            ->boolean('is_correct')
            ->notEmptyString('is_correct');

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
        $rules->add($rules->existsIn(['quiz_question_id'], 'QuizQuestions'), ['errorField' => 'quiz_question_id']);

        return $rules;
    }
}
