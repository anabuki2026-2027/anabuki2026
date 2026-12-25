<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ReportActionHistories Model
 *
 * @property \App\Model\Table\ReviewReportsTable&\Cake\ORM\Association\BelongsTo $ReviewReports
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @method \App\Model\Entity\ReportActionHistory newEmptyEntity()
 * @method \App\Model\Entity\ReportActionHistory newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ReportActionHistory> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ReportActionHistory get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ReportActionHistory findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ReportActionHistory patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ReportActionHistory> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ReportActionHistory|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ReportActionHistory saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ReportActionHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReportActionHistory>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReportActionHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReportActionHistory> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReportActionHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReportActionHistory>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ReportActionHistory>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ReportActionHistory> deleteManyOrFail(iterable $entities, array $options = [])
 * *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ReportActionHistoriesTable extends Table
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

        $this->setTable('report_action_histories');
        $this->setDisplayField('action_type');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('ReviewReports', [
            'foreignKey' => 'review_report_id',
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
            ->notEmptyString('review_report_id');

        $validator
            ->notEmptyString('user_id');

        $validator
            ->scalar('action_type')
            ->maxLength('action_type', 30)
            ->requirePresence('action_type', 'create')
            ->notEmptyString('action_type');

        $validator
            ->scalar('judgment_reason')
            ->requirePresence('judgment_reason', 'create')
            ->notEmptyString('judgment_reason');

        $validator
            ->scalar('previous_status')
            ->maxLength('previous_status', 20)
            ->allowEmptyString('previous_status');

        $validator
            ->scalar('new_status')
            ->maxLength('new_status', 20)
            ->allowEmptyString('new_status');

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
        $rules->add($rules->existsIn(['review_report_id'], 'ReviewReports'), ['errorField' => 'review_report_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
