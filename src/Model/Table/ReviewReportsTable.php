<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ReviewReports Model
 *
 * @property \App\Model\Table\ReviewsTable&\Cake\ORM\Association\BelongsTo $Reviews
 * @property \App\Model\Table\ExpertEvaluationsTable&\Cake\ORM\Association\BelongsTo $ExpertEvaluations
 * @property \App\Model\Table\ReportActionHistoriesTable&\Cake\ORM\Association\HasMany $ReportActionHistories
 * @method \App\Model\Entity\ReviewReport newEmptyEntity()
 * @method \App\Model\Entity\ReviewReport newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ReviewReport> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ReviewReport get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ReviewReport findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ReviewReport patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ReviewReport> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ReviewReport|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ReviewReport saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ReviewReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReviewReport>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReviewReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReviewReport> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReviewReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReviewReport>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReviewReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReviewReport> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ReviewReportsTable extends Table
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

        $this->setTable('review_reports');
        $this->setDisplayField('reporter_identifier');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Reviews', [
            'foreignKey' => 'review_id',
        ]);
        $this->belongsTo('ExpertEvaluations', [
            'foreignKey' => 'expert_evaluation_id',
        ]);
        $this->hasMany('ReportActionHistories', [
            'foreignKey' => 'review_report_id',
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
            ->allowEmptyString('review_id');

        $validator
            ->allowEmptyString('expert_evaluation_id');

        $validator
            ->scalar('reporter_identifier')
            ->maxLength('reporter_identifier', 100)
            ->requirePresence('reporter_identifier', 'create')
            ->notEmptyString('reporter_identifier');

        $validator
            ->scalar('reason_type')
            ->maxLength('reason_type', 50)
            ->requirePresence('reason_type', 'create')
            ->notEmptyString('reason_type');

        $validator
            ->scalar('reason_detail')
            ->allowEmptyString('reason_detail');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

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
            $rules->isUnique(['review_id', 'reporter_identifier'], ['allowMultipleNulls' => true]),
            [
                'errorField' => 'review_id',
                'message' => __('This combination of review_id and reporter_identifier already exists'),
            ],
        );
        $rules->add(
            $rules->isUnique(['expert_evaluation_id', 'reporter_identifier'], ['allowMultipleNulls' => true]),
            [
                'errorField' => 'expert_evaluation_id',
                'message' => __('This combination of expert_evaluation_id and reporter_identifier already exists'),
            ],
        );
        $rules->add($rules->existsIn(['review_id'], 'Reviews'), ['errorField' => 'review_id']);
        $rules->add(
            $rules->existsIn(['expert_evaluation_id'], 'ExpertEvaluations'),
            [
                'errorField' => 'expert_evaluation_id',
            ],
        );

        return $rules;
    }
}
