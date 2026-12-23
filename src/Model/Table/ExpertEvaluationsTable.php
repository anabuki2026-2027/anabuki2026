<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExpertEvaluations Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\ReviewReportsTable&\Cake\ORM\Association\HasMany $ReviewReports
 * @method \App\Model\Entity\ExpertEvaluation newEmptyEntity()
 * @method \App\Model\Entity\ExpertEvaluation newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpertEvaluation> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ExpertEvaluation get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ExpertEvaluation findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ExpertEvaluation patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpertEvaluation> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ExpertEvaluation|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ExpertEvaluation saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ExpertEvaluation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpertEvaluation>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpertEvaluation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpertEvaluation> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpertEvaluation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpertEvaluation>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExpertEvaluation>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExpertEvaluation> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExpertEvaluationsTable extends Table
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

        $this->setTable('expert_evaluations');
        $this->setDisplayField('status');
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
        $this->hasMany('ReviewReports', [
            'foreignKey' => 'expert_evaluation_id',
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
            ->decimal('rating_safety')
            ->requirePresence('rating_safety', 'create', '安全性の評価は必須です。')
            ->notEmptyString('rating_safety', '安全性の評価を入力してください。')
            ->range('rating_safety', [1.0, 5.0], '安全性の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_comfort')
            ->requirePresence('rating_comfort', 'create', '快適性の評価は必須です。')
            ->notEmptyString('rating_comfort', '快適性の評価を入力してください。')
            ->range('rating_comfort', [1.0, 5.0], '快適性の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_cleanliness')
            ->requirePresence('rating_cleanliness', 'create', '清潔さの評価は必須です。')
            ->notEmptyString('rating_cleanliness', '清潔さの評価を入力してください。')
            ->range('rating_cleanliness', [1.0, 5.0], '清潔さの評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_equipment')
            ->requirePresence('rating_equipment', 'create', '設備の評価は必須です。')
            ->notEmptyString('rating_equipment', '設備の評価を入力してください。')
            ->range('rating_equipment', [1.0, 5.0], '設備の評価は1.0〜5.0で入力してください。');

        $validator
            ->decimal('rating_service')
            ->requirePresence('rating_service', 'create', '対応の評価は必須です。')
            ->notEmptyString('rating_service', '対応の評価を入力してください。')
            ->range('rating_service', [1.0, 5.0], '対応の評価は1.0〜5.0で入力してください。');

        $validator
            ->scalar('comment')
            ->allowEmptyString('comment');

        $validator
            ->scalar('certification_snapshot')
            ->maxLength('certification_snapshot', 100)
            ->allowEmptyString('certification_snapshot');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['published', 'under_review', 'private', 'deleted'], '専門家評価の状態が正しくありません。');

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
        $rules->add($rules->existsIn(['facility_id'], 'Facilities'), ['errorField' => 'facility_id']);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
