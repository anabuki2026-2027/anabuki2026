<?php
/*
 * 【このファイルは？】
 * expert_application_documents（資格証明添付書類）テーブルをあつかう Table クラスです。
 * 専門家資格申請に添付された書類の保存・検索・入力チェックを行います。
 *
 * 【担当】B チーム
 * 【くわしく】docs/FILES.md
 */
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExpertApplicationDocuments Model
 *
 * @property \App\Model\Table\ExpertApplicationsTable&\Cake\ORM\Association\BelongsTo $ExpertApplications
 * @method \App\Model\Entity\ExpertApplicationDocument newEmptyEntity()
 * @method \App\Model\Entity\ExpertApplicationDocument newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpertApplicationDocument> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ExpertApplicationDocument get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ExpertApplicationDocument findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ExpertApplicationDocument patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ExpertApplicationDocument> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ExpertApplicationDocument|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ExpertApplicationDocument saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExpertApplicationDocumentsTable extends Table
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

        $this->setTable('expert_application_documents');
        $this->setDisplayField('file_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created' => 'new',
                ],
            ],
        ]);

        $this->belongsTo('ExpertApplications', [
            'foreignKey' => 'expert_application_id',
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
            ->notEmptyString('expert_application_id', '申請IDは必須です。');

        $validator
            ->scalar('file_path')
            ->maxLength('file_path', 255, 'ファイルパスは255文字以内で入力してください。')
            ->requirePresence('file_path', 'create', 'ファイルパスは必須です。')
            ->notEmptyString('file_path', 'ファイルパスは必須です。');

        $validator
            ->scalar('file_type')
            ->maxLength('file_type', 100, 'MIMEタイプは100文字以内で入力してください。')
            ->allowEmptyString('file_type');

        $validator
            ->scalar('file_name')
            ->maxLength('file_name', 255, '元ファイル名は255文字以内で入力してください。')
            ->allowEmptyString('file_name');

        $validator
            ->integer('display_order', '表示順は数値で入力してください。')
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
        $rules->add($rules->existsIn(['expert_application_id'], 'ExpertApplications'), ['errorField' => 'expert_application_id']);

        return $rules;
    }
}
