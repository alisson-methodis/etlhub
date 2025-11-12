<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Workspace Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property \Cake\I18n\DateTime|null $deleted
 *
 * @property \App\Model\Entity\Catalog[] $catalogs
 * @property \App\Model\Entity\ExecutionLog[] $execution_logs
 * @property \App\Model\Entity\Instance[] $instances
 * @property \App\Model\Entity\Preference[] $preferences
 * @property \App\Model\Entity\Project[] $projects
 * @property \App\Model\Entity\Tag[] $tags
 * @property \App\Model\Entity\Task[] $tasks
 */
class Workspace extends Entity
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
        'name' => true,
        'description' => true,
        'created' => true,
        'modified' => true,
        'deleted' => true,
        'catalogs' => true,
        'execution_logs' => true,
        'instances' => true,
        'preferences' => true,
        'projects' => true,
        'tags' => true,
        'tasks' => true,
    ];
}
