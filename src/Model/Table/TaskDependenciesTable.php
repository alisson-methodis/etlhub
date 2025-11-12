<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * TaskDependencies Model
 *
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\BelongsTo $Tasks
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\BelongsTo $DependsOns
 *
 * @method \App\Model\Entity\TaskDependency newEmptyEntity()
 * @method \App\Model\Entity\TaskDependency newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\TaskDependency> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\TaskDependency get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\TaskDependency findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\TaskDependency patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\TaskDependency> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\TaskDependency|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\TaskDependency saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\TaskDependency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TaskDependency>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TaskDependency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TaskDependency> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TaskDependency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TaskDependency>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\TaskDependency>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\TaskDependency> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TaskDependenciesTable extends Table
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

        $this->setTable('task_dependencies');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Tasks', [
            'foreignKey' => 'task_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DependsOns', [
            'foreignKey' => 'depends_on_id',
            'className' => 'Tasks',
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
            ->integer('depends_on_id')
            ->notEmptyString('depends_on_id');

        $validator
            ->scalar('type')
            ->maxLength('type', 50)
            ->allowEmptyString('type');

        $validator
            ->integer('execution_order')
            ->allowEmptyString('execution_order');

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
        $rules->add($rules->existsIn(['depends_on_id'], 'DependsOns'), ['errorField' => 'depends_on_id']);

        return $rules;
    }
}
