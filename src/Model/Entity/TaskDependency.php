<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * TaskDependency Entity
 *
 * @property int $id
 * @property int $task_id
 * @property int $depends_on_id
 * @property string|null $type
 * @property int|null $execution_order
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Task $task
 * @property \App\Model\Entity\DependsOn $depends_on
 */
class TaskDependency extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'task_id' => true,
        'depends_on_id' => true,
        'type' => true,
        'execution_order' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'task' => true,
        'depends_on' => true,
    ];
}
