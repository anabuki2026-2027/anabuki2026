<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LoginAuditLogs Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @method \App\Model\Entity\LoginAuditLog newEmptyEntity()
 * @method \App\Model\Entity\LoginAuditLog newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LoginAuditLog> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LoginAuditLog get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LoginAuditLog findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LoginAuditLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LoginAuditLog> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LoginAuditLog|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LoginAuditLog saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LoginAuditLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LoginAuditLog>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LoginAuditLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LoginAuditLog> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LoginAuditLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LoginAuditLog>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LoginAuditLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LoginAuditLog> deleteManyOrFail(iterable $entities, array $options = [])
 * *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LoginAuditLogsTable extends Table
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

        $this->setTable('login_audit_logs');
        $this->setDisplayField('attempted_email');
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
            ->scalar('attempted_email')
            ->maxLength('attempted_email', 255)
            ->requirePresence('attempted_email', 'create')
            ->notEmptyString('attempted_email');

        $validator
            ->scalar('ip_address')
            ->maxLength('ip_address', 45)
            ->requirePresence('ip_address', 'create')
            ->notEmptyString('ip_address');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->requirePresence('status', 'create')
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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
