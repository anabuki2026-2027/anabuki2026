<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Announcements Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $CreatedByUsers
 * @method \App\Model\Entity\Announcement newEmptyEntity()
 * @method \App\Model\Entity\Announcement newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Announcement> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Announcement get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Announcement findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Announcement patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Announcement> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Announcement|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Announcement saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Announcement>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Announcement>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Announcement>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Announcement> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Announcement>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Announcement>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Announcement>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Announcement> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class AnnouncementsTable extends Table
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

        $this->setTable('announcements');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('CreatedByUsers', [
            'foreignKey' => 'created_by_user_id',
            'className' => 'Users',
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
            ->scalar('title')
            ->maxLength('title', 200)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('content')
            ->requirePresence('content', 'create')
            ->notEmptyString('content');

        $validator
            ->scalar('target_audience')
            ->maxLength('target_audience', 50)
            ->allowEmptyString('target_audience');

        $validator
            ->dateTime('publish_start')
            ->allowEmptyDateTime('publish_start');

        $validator
            ->dateTime('publish_end')
            ->allowEmptyDateTime('publish_end');

        $validator
            ->boolean('is_important')
            ->notEmptyString('is_important');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status')
            ->inList('status', ['draft', 'scheduled', 'published', 'private', 'archived'], 'お知らせの状態が正しくありません。');

        $validator
            ->notEmptyString('created_by_user_id');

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
        $rules->add($rules->existsIn(['created_by_user_id'], 'CreatedByUsers'), ['errorField' => 'created_by_user_id']);

        return $rules;
    }
}
