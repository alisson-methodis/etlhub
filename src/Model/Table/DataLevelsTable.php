<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * DataLevels Model
 *
 * @property \App\Model\Table\TasksTable&\Cake\ORM\Association\HasMany $Tasks
 *
 * @method \App\Model\Entity\DataLevel newEmptyEntity()
 * @method \App\Model\Entity\DataLevel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\DataLevel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\DataLevel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\DataLevel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\DataLevel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\DataLevel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\DataLevel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\DataLevel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\DataLevel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DataLevel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DataLevel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DataLevel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DataLevel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DataLevel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\DataLevel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\DataLevel> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class DataLevelsTable extends Table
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

        $this->setTable('data_levels');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->hasMany('Tasks', [
            'foreignKey' => 'data_level_id',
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
            ->maxLength('name', 50)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->dateTime('deleted')
            ->allowEmptyDateTime('deleted');

        $validator
            ->requirePresence('level', 'create')
            ->notEmptyString('level');

        $validator
            ->scalar('category_cronicle')
            ->maxLength('category_cronicle', 100)
            ->allowEmptyString('category_cronicle');

        return $validator;
    }
}
