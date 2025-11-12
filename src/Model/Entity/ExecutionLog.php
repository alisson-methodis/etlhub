<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ExecutionLog Entity
 *
 * @property int $id
 * @property int $task_id
 * @property int $workspace_id
 * @property \Cake\I18n\DateTime $start_time
 * @property \Cake\I18n\DateTime|null $end_time
 * @property string $status
 * @property string|null $output
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Task $task
 * @property \App\Model\Entity\Workspace $workspace
 */
class ExecutionLog extends Entity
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
        'workspace_id' => true,
        'start_time' => true,
        'end_time' => true,
        'status' => true,
        'output' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'task' => true,
        'workspace' => true,
    ];
}
