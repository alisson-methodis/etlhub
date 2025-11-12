<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Preferences Model
 *
 * @property \App\Model\Table\WorkspacesTable&\Cake\ORM\Association\BelongsTo $Workspaces
 *
 * @method \App\Model\Entity\Preference newEmptyEntity()
 * @method \App\Model\Entity\Preference newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Preference> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Preference get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Preference findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Preference patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Preference> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Preference|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Preference saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Preference>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Preference>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Preference>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Preference> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Preference>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Preference>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Preference>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Preference> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PreferencesTable extends Table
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

        $this->setTable('preferences');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Workspaces', [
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
            ->integer('workspace_id')
            ->allowEmptyString('workspace_id');

        $validator
            ->scalar('key')
            ->maxLength('key', 100)
            ->allowEmptyString('key');

        $validator
            ->scalar('value')
            ->allowEmptyString('value');

        $validator
            ->scalar('value_type')
            ->maxLength('value_type', 50)
            ->allowEmptyString('value_type');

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
