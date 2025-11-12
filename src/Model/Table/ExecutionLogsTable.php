<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ExecutionLogs Model
 *
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\BelongsTo $Tasks
 * @property \App\Model\Table\WorkspacesTable&\Cake\ORM\Association\BelongsTo $Workspaces
 *
 * @method \App\Model\Entity\ExecutionLog newEmptyEntity()
 * @method \App\Model\Entity\ExecutionLog newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ExecutionLog> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ExecutionLog get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ExecutionLog findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ExecutionLog patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ExecutionLog> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ExecutionLog|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ExecutionLog saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ExecutionLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExecutionLog>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExecutionLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExecutionLog> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExecutionLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExecutionLog>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ExecutionLog>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ExecutionLog> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ExecutionLogsTable extends Table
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

        $this->setTable('execution_logs');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Tasks', [
            'foreignKey' => 'task_id',
            'joinType' => 'INNER',
        ]);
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
            ->integer('task_id')
            ->notEmptyString('task_id');

        $validator
            ->integer('workspace_id')
            ->notEmptyString('workspace_id');

        $validator
            ->dateTime('start_time')
            ->requirePresence('start_time', 'create')
            ->notEmptyDateTime('start_time');

        $validator
            ->dateTime('end_time')
            ->allowEmptyDateTime('end_time');

        $validator
            ->scalar('status')
            ->maxLength('status', 50)
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->scalar('output')
            ->allowEmptyString('output');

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
        $rules->add($rules->existsIn(['task_id'], 'Tasks'), ['errorField' => 'task_id']);
        $rules->add($rules->existsIn(['workspace_id'], 'Workspaces'), ['errorField' => 'workspace_id']);

        return $rules;
    }
}
