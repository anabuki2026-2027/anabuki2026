<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FacilityPhotos Model
 *
 * @property \App\Model\Table\FacilitiesTable&\Cake\ORM\Association\BelongsTo $Facilities
 *
 * @method \App\Model\Entity\FacilityPhoto newEmptyEntity()
 * @method \App\Model\Entity\FacilityPhoto newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityPhoto> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPhoto get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\FacilityPhoto findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\FacilityPhoto patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\FacilityPhoto> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\FacilityPhoto|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\FacilityPhoto saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPhoto>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPhoto> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPhoto>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\FacilityPhoto>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\FacilityPhoto> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class FacilityPhotosTable extends Table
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

        $this->setTable('facility_photos');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Facilities', [
            'foreignKey' => 'facility_id',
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
            ->notEmptyString('facility_id');

        $validator
            ->scalar('image_path')
            ->maxLength('image_path', 255)
            ->requirePresence('image_path', 'create')
            ->notEmptyString('image_path');

        $validator
            ->boolean('is_main')
            ->notEmptyString('is_main');

        $validator
            ->integer('display_order')
            ->notEmptyString('display_order');

        $validator
            ->boolean('rights_confirmed')
            ->notEmptyString('rights_confirmed');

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

        return $rules;
    }
}
