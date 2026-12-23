<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Qualifications Model
 *
 * @property \App\Model\Table\ExpertApplicationsTable&\Cake\ORM\Association\HasMany $ExpertApplications
 *
 * @method \App\Model\Entity\Qualification newEmptyEntity()
 * @method \App\Model\Entity\Qualification newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Qualification> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Qualification get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Qualification findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Qualification patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Qualification> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Qualification|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Qualification saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Qualification>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Qualification>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Qualification>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Qualification> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Qualification>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Qualification>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Qualification>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Qualification> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class QualificationsTable extends Table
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

        $this->setTable('qualifications');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('ExpertApplications', [
            'foreignKey' => 'qualification_id',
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
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('grade')
            ->maxLength('grade', 50)
            ->allowEmptyString('grade');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

        $validator
            ->boolean('is_active')
            ->notEmptyString('is_active');

        return $validator;
    }
}
