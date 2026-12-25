<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * QuizAttempts Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\QuizAnswersTable&\Cake\ORM\Association\HasMany $QuizAnswers
 * @method \App\Model\Entity\QuizAttempt newEmptyEntity()
 * @method \App\Model\Entity\QuizAttempt newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizAttempt> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\QuizAttempt get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\QuizAttempt findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\QuizAttempt patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\QuizAttempt> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\QuizAttempt|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\QuizAttempt saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\QuizAttempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizAttempt>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizAttempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizAttempt> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizAttempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizAttempt>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\QuizAttempt>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\QuizAttempt> deleteManyOrFail(iterable $entities, array $options = [])
 * *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QuizAttemptsTable extends Table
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

        $this->setTable('quiz_attempts');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('QuizAnswers', [
            'foreignKey' => 'quiz_attempt_id',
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
            ->allowEmptyString('user_id');

        $validator
            ->scalar('visitor_key')
            ->maxLength('visitor_key', 64)
            ->allowEmptyString('visitor_key');

        $validator
            ->integer('score')
            ->notEmptyString('score');

        $validator
            ->integer('total_questions')
            ->notEmptyString('total_questions');

        $validator
            ->dateTime('completed_at')
            ->allowEmptyDateTime('completed_at');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
