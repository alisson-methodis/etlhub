<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Workspace $workspace
 */
?>

<?php
$this->assign('title', __('Workspace'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Workspaces'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($workspace->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($workspace->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($workspace->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($workspace->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($workspace->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                <td><?= h($workspace->deleted) ?></td>
            </tr>
        </table>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $workspace->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $workspace->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $workspace->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Description') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($workspace->description)); ?>
    </div>
</div>

<div class="related related-catalog view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Catalogs') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Catalog'), ['controller' => 'Catalogs', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Catalogs'), ['controller' => 'Catalogs', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Project Id') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Description') ?></th>
                <th><?= __('Metabase Id') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->catalogs)) : ?>
                <tr>
                    <td colspan="10" class="text-muted">
                        <?= __('Catalogs record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->catalogs as $catalog) : ?>
                    <tr>
                        <td><?= h($catalog->id) ?></td>
                        <td><?= h($catalog->workspace_id) ?></td>
                        <td><?= h($catalog->project_id) ?></td>
                        <td><?= h($catalog->name) ?></td>
                        <td><?= h($catalog->description) ?></td>
                        <td><?= h($catalog->metabase_id) ?></td>
                        <td><?= h($catalog->created) ?></td>
                        <td><?= h($catalog->modified) ?></td>
                        <td><?= h($catalog->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Catalogs', 'action' => 'view', $catalog->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Catalogs', 'action' => 'edit', $catalog->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Catalogs', 'action' => 'delete', $catalog->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $catalog->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-executionLog view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Execution Logs') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Execution Log'), ['controller' => 'ExecutionLogs', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Execution Logs'), ['controller' => 'ExecutionLogs', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Task Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Start Time') ?></th>
                <th><?= __('End Time') ?></th>
                <th><?= __('Status') ?></th>
                <th><?= __('Output') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->execution_logs)) : ?>
                <tr>
                    <td colspan="11" class="text-muted">
                        <?= __('Execution Logs record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->execution_logs as $executionLog) : ?>
                    <tr>
                        <td><?= h($executionLog->id) ?></td>
                        <td><?= h($executionLog->task_id) ?></td>
                        <td><?= h($executionLog->workspace_id) ?></td>
                        <td><?= h($executionLog->start_time) ?></td>
                        <td><?= h($executionLog->end_time) ?></td>
                        <td><?= h($executionLog->status) ?></td>
                        <td><?= h($executionLog->output) ?></td>
                        <td><?= h($executionLog->created) ?></td>
                        <td><?= h($executionLog->modified) ?></td>
                        <td><?= h($executionLog->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'ExecutionLogs', 'action' => 'view', $executionLog->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'ExecutionLogs', 'action' => 'edit', $executionLog->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'ExecutionLogs', 'action' => 'delete', $executionLog->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $executionLog->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-instance view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Instances') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Instance'), ['controller' => 'Instances', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Instances'), ['controller' => 'Instances', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Ip Address') ?></th>
                <th><?= __('Port') ?></th>
                <th><?= __('Active') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->instances)) : ?>
                <tr>
                    <td colspan="10" class="text-muted">
                        <?= __('Instances record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->instances as $instance) : ?>
                    <tr>
                        <td><?= h($instance->id) ?></td>
                        <td><?= h($instance->workspace_id) ?></td>
                        <td><?= h($instance->name) ?></td>
                        <td><?= h($instance->ip_address) ?></td>
                        <td><?= h($instance->port) ?></td>
                        <td><?= h($instance->active) ?></td>
                        <td><?= h($instance->created) ?></td>
                        <td><?= h($instance->modified) ?></td>
                        <td><?= h($instance->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Instances', 'action' => 'view', $instance->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Instances', 'action' => 'edit', $instance->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Instances', 'action' => 'delete', $instance->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $instance->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-preference view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Preferences') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Preference'), ['controller' => 'Preferences', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Preferences'), ['controller' => 'Preferences', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Key') ?></th>
                <th><?= __('Value') ?></th>
                <th><?= __('Value Type') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->preferences)) : ?>
                <tr>
                    <td colspan="9" class="text-muted">
                        <?= __('Preferences record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->preferences as $preference) : ?>
                    <tr>
                        <td><?= h($preference->id) ?></td>
                        <td><?= h($preference->workspace_id) ?></td>
                        <td><?= h($preference->key) ?></td>
                        <td><?= h($preference->value) ?></td>
                        <td><?= h($preference->value_type) ?></td>
                        <td><?= h($preference->created) ?></td>
                        <td><?= h($preference->modified) ?></td>
                        <td><?= h($preference->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Preferences', 'action' => 'view', $preference->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Preferences', 'action' => 'edit', $preference->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Preferences', 'action' => 'delete', $preference->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $preference->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-project view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Projects') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Project'), ['controller' => 'Projects', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Projects'), ['controller' => 'Projects', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Description') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->projects)) : ?>
                <tr>
                    <td colspan="8" class="text-muted">
                        <?= __('Projects record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->projects as $project) : ?>
                    <tr>
                        <td><?= h($project->id) ?></td>
                        <td><?= h($project->workspace_id) ?></td>
                        <td><?= h($project->name) ?></td>
                        <td><?= h($project->description) ?></td>
                        <td><?= h($project->created) ?></td>
                        <td><?= h($project->modified) ?></td>
                        <td><?= h($project->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Projects', 'action' => 'view', $project->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Projects', 'action' => 'edit', $project->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Projects', 'action' => 'delete', $project->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $project->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-tag view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Tags') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Tags'), ['controller' => 'Tags', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Color') ?></th>
                <th><?= __('Description') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->tags)) : ?>
                <tr>
                    <td colspan="9" class="text-muted">
                        <?= __('Tags record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->tags as $tag) : ?>
                    <tr>
                        <td><?= h($tag->id) ?></td>
                        <td><?= h($tag->workspace_id) ?></td>
                        <td><?= h($tag->name) ?></td>
                        <td><?= h($tag->color) ?></td>
                        <td><?= h($tag->description) ?></td>
                        <td><?= h($tag->created) ?></td>
                        <td><?= h($tag->modified) ?></td>
                        <td><?= h($tag->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Tags', 'action' => 'view', $tag->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Tags', 'action' => 'edit', $tag->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Tags', 'action' => 'delete', $tag->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $tag->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

<div class="related related-task view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Tasks') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Task'), ['controller' => 'Tasks', 'action' => 'add', '?' => ['workspace_id' => $workspace->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Tasks'), ['controller' => 'Tasks', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Workspace Id') ?></th>
                <th><?= __('Project Id') ?></th>
                <th><?= __('Name') ?></th>
                <th><?= __('Description') ?></th>
                <th><?= __('Cronicle Event') ?></th>
                <th><?= __('Plugin Id') ?></th>
                <th><?= __('Data Level Id') ?></th>
                <th><?= __('Active') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($workspace->tasks)) : ?>
                <tr>
                    <td colspan="13" class="text-muted">
                        <?= __('Tasks record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($workspace->tasks as $task) : ?>
                    <tr>
                        <td><?= h($task->id) ?></td>
                        <td><?= h($task->workspace_id) ?></td>
                        <td><?= h($task->project_id) ?></td>
                        <td><?= h($task->name) ?></td>
                        <td><?= h($task->description) ?></td>
                        <td><?= h($task->cronicle_event) ?></td>
                        <td><?= h($task->plugin_id) ?></td>
                        <td><?= h($task->data_level_id) ?></td>
                        <td><?= h($task->active) ?></td>
                        <td><?= h($task->created) ?></td>
                        <td><?= h($task->modified) ?></td>
                        
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'Tasks', 'action' => 'view', $task->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'Tasks', 'action' => 'edit', $task->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'Tasks', 'action' => 'delete', $task->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $task->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>
