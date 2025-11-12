<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Workspaces Model
 *
 * @property \App\Model\Table\CatalogsTable&\Cake\ORM\Association\HasMany $Catalogs
 * @property \App\Model\Table\ExecutionLogsTable&\Cake\ORM\Association\HasMany $ExecutionLogs
 * @property \App\Model\Table\InstancesTable&\Cake\ORM\Association\HasMany $Instances
 * @property \App\Model\Table\PreferencesTable&\Cake\ORM\Association\HasMany $Preferences
 * @property \App\Model\Table\ProjectsTable&\Cake\ORM\Association\HasMany $Projects
 * @property \App\Model\Table\TagsTable&\Cake\ORM\Association\HasMany $Tags
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\HasMany $Tasks
 *
 * @method \App\Model\Entity\Workspace newEmptyEntity()
 * @method \App\Model\Entity\Workspace newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Workspace> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Workspace get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Workspace findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Workspace patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Workspace> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Workspace|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Workspace saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Workspace>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Workspace>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Workspace>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Workspace> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Workspace>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Workspace>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Workspace>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Workspace> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class WorkspacesTable extends Table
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

        $this->setTable('workspaces');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Catalogs', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('ExecutionLogs', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('Instances', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('Preferences', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('Projects', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('Tags', [
            'foreignKey' => 'workspace_id',
        ]);
        $this->hasMany('Tasks', [
            'foreignKey' => 'workspace_id',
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
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->dateTime('deleted')
            ->allowEmptyDateTime('deleted');

        return $validator;
    }
}
