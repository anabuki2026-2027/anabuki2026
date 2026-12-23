<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizQuestions Model
 *
 * @property \App\Model\Table\QuizAnswersTable&\Cake\ORM\Association\HasMany $QuizAnswers
 * @property \App\Model\Table\QuizOptionsTable&\Cake\ORM\Association\HasMany $QuizOptions
 * @method \App\Model\Entity\QuizQuestion newEmptyEntity()
 * @method \App\Model\Entity\QuizQuestion newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizQuestion> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\QuizQuestion get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\QuizQuestion findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\QuizQuestion patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizQuestion> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\QuizQuestion|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\QuizQuestion saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\QuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizQuestion>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizQuestion> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizQuestion>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizQuestion> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizQuestionsTable extends Table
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

        $this->setTable('quiz_questions');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('QuizAnswers', [
            'foreignKey' => 'quiz_question_id',
        ]);
        $this->hasMany('QuizOptions', [
            'foreignKey' => 'quiz_question_id',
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
            ->scalar('question_text')
            ->requirePresence('question_text', 'create')
            ->notEmptyString('question_text');

        $validator
            ->scalar('explanation')
            ->allowEmptyString('explanation');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['draft', 'published', 'private'], 'クイズ設問の状態が正しくありません。');

        return $validator;
    }
}
