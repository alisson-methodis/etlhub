<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Plugins Model
 *
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\HasMany $Tasks
 *
 * @method \App\Model\Entity\Plugin newEmptyEntity()
 * @method \App\Model\Entity\Plugin newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Plugin> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Plugin get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Plugin findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Plugin patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Plugin> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Plugin|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Plugin saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Plugin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plugin>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plugin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plugin> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plugin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plugin>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Plugin>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Plugin> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PluginsTable extends Table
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

        $this->setTable('plugins');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Tasks', [
            'foreignKey' => 'plugin_id',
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
            ->scalar('key')
            ->maxLength('key', 100)
            ->requirePresence('key', 'create')
            ->notEmptyString('key');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->dateTime('deleted')
            ->allowEmptyDateTime('deleted');

        return $validator;
    }
}
