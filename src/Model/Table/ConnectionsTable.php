<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Connections Model
 *
 * @method \App\Model\Entity\Connection newEmptyEntity()
 * @method \App\Model\Entity\Connection newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Connection> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Connection get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Connection findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Connection patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Connection> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Connection|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Connection saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Connection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Connection>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Connection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Connection> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Connection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Connection>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Connection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Connection> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ConnectionsTable extends Table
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

        $this->setTable('connections');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('type')
            ->maxLength('type', 50)
            ->allowEmptyString('type');

        $validator
            ->scalar('host')
            ->maxLength('host', 255)
            ->allowEmptyString('host');

        $validator
            ->integer('port')
            ->allowEmptyString('port');

        $validator
            ->scalar('username')
            ->maxLength('username', 100)
            ->allowEmptyString('username');

        $validator
            ->scalar('password')
            ->allowEmptyString('password');

        $validator
            ->scalar('database_name')
            ->maxLength('database_name', 100)
            ->allowEmptyString('database_name');

        $validator
            ->allowEmptyString('parameters');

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
        $rules->add($rules->isUnique(['username']), ['errorField' => 'username']);

        return $rules;
    }
}
