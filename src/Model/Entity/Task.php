<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Task Entity
 *
 * @property int $id
 * @property int $workspace_id
 * @property int|null $project_id
 * @property string|null $name
 * @property string|null $description
 * @property string|null $cronicle_event
 * @property int|null $plugin_id
 * @property int|null $data_level_id
 * @property bool|null $active
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Workspace $workspace
 * @property \App\Model\Entity\Project $project
 * @property \App\Model\Entity\Plugin $plugin
 * @property \App\Model\Entity\DataLevel $data_level
 * @property \App\Model\Entity\ExecutionLog[] $execution_logs
 * @property \App\Model\Entity\TaskDependency[] $task_dependencies
 * @property \App\Model\Entity\Tag[] $tags
 */
class Task extends Entity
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
        'workspace_id' => true,
        'project_id' => true,
        'name' => true,
        'description' => true,
        'cronicle_event' => true,
        'plugin_id' => true,
        'data_level_id' => true,
        'active' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'workspace' => true,
        'project' => true,
        'plugin' => true,
        'data_level' => true,
        'execution_logs' => true,
        'task_dependencies' => true,
        'tags' => true,
    ];
}
