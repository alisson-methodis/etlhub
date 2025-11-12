<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Instances Model
 *
 * @property \App\Model\Table\WorkspacesTable&\Cake\ORM\Association\BelongsTo $Workspaces
 *
 * @method \App\Model\Entity\Instance newEmptyEntity()
 * @method \App\Model\Entity\Instance newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Instance> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Instance get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Instance findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Instance patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Instance> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Instance|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Instance saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Instance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Instance>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Instance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Instance> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Instance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Instance>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Instance>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Instance> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class InstancesTable extends Table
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

        $this->setTable('instances');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Workspaces', [
            'foreignKey' => 'workspace_id',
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
            ->integer('workspace_id')
            ->notEmptyString('workspace_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('ip_address')
            ->maxLength('ip_address', 50)
            ->allowEmptyString('ip_address');

        $validator
            ->integer('port')
            ->allowEmptyString('port');

        $validator
            ->boolean('active')
            ->allowEmptyString('active');

        $validator
            ->dateTime('deleted')
            ->allowEmptyDateTime('deleted');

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
        $rules->add($rules->existsIn(['workspace_id'], 'Workspaces'), ['errorField' => 'workspace_id']);

        return $rules;
    }
}
