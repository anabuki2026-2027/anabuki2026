<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @property \App\Model\Table\DogProfilesTable&\Cake\ORM\Association\HasOne $DogProfiles
 * @property \App\Model\Table\AiConversationsTable&\Cake\ORM\Association\HasMany $AiConversations
 * @property \App\Model\Table\AuditLogsTable&\Cake\ORM\Association\HasMany $AuditLogs
 * @property \App\Model\Table\EmailVerificationTokensTable&\Cake\ORM\Association\HasMany $EmailVerificationTokens
 * @property \App\Model\Table\ExpertApplicationsTable&\Cake\ORM\Association\HasMany $ExpertApplications
 * @property \App\Model\Table\ExpertEvaluationsTable&\Cake\ORM\Association\HasMany $ExpertEvaluations
 * @property \App\Model\Table\FacilityManagersTable&\Cake\ORM\Association\HasMany $FacilityManagers
 * @property \App\Model\Table\FavoritesTable&\Cake\ORM\Association\HasMany $Favorites
 * @property \App\Model\Table\LoginAuditLogsTable&\Cake\ORM\Association\HasMany $LoginAuditLogs
 * @property \App\Model\Table\PasswordResetTokensTable&\Cake\ORM\Association\HasMany $PasswordResetTokens
 * @property \App\Model\Table\QuizAttemptsTable&\Cake\ORM\Association\HasMany $QuizAttempts
 * @property \App\Model\Table\ReportActionHistoriesTable&\Cake\ORM\Association\HasMany $ReportActionHistories
 * @property \App\Model\Table\ReviewsTable&\Cake\ORM\Association\HasMany $Reviews
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\User> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\User> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table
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

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasOne('DogProfiles', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('AiConversations', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('AuditLogs', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('EmailVerificationTokens', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('ExpertApplications', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('ExpertEvaluations', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('FacilityManagers', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('Favorites', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('LoginAuditLogs', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('PasswordResetTokens', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('QuizAttempts', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('ReportActionHistories', [
            'foreignKey' => 'user_id',
        ]);
        $this->hasMany('Reviews', [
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
            ->uuid('public_user_id', '公開用IDの形式が正しくありません。')
            ->requirePresence('public_user_id', 'create', '公開用IDは必須です。')
            ->notEmptyString('public_user_id', '公開用IDは必須です。')
            ->add('public_user_id', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'message' => 'この公開用IDは既に使われています。']);

        $validator
            ->email('email', false, 'メールアドレスの形式が正しくありません。')
            ->requirePresence('email', 'create', 'メールアドレスは必須です。')
            ->notEmptyString('email', 'メールアドレスを入力してください。')
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'message' => 'このメールアドレスは既に登録されています。']);

        $validator
            ->scalar('password')
            ->maxLength('password', 255, 'パスワードは255文字以内で入力してください。')
            ->requirePresence('password', 'create', 'パスワードは必須です。')
            ->notEmptyString('password', 'パスワードを入力してください。');

        $validator
            ->scalar('role')
            ->maxLength('role', 20)
            ->notEmptyString('role')
            ->inList('role', ['general', 'expert', 'facility_manager', 'admin'], '権限の値が正しくありません。');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['pending', 'active', 'suspended', 'withdrawn'], '状態の値が正しくありません。');

        $validator
            ->dateTime('terms_agreed_at')
            ->requirePresence('terms_agreed_at', 'create', '規約同意日時は必須です。')
            ->notEmptyDateTime('terms_agreed_at', '規約同意日時は必須です。');

        $validator
            ->scalar('terms_version')
            ->maxLength('terms_version', 20, '規約バージョンは20文字以内で入力してください。')
            ->requirePresence('terms_version', 'create', '規約バージョンは必須です。')
            ->notEmptyString('terms_version', '規約バージョンは必須です。');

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
        $rules->add($rules->isUnique(['public_user_id']), ['errorField' => 'public_user_id']);
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }
}
