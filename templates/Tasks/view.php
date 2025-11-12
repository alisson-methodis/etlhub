<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 */
?>

<?php
$this->assign('title', __('Task'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Tasks'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($task->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Workspace') ?></th>
                <td><?= $task->has('workspace') ? $this->Html->link($task->workspace->name, ['controller' => 'Workspaces', 'action' => 'view', $task->workspace->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Project') ?></th>
                <td><?= $task->has('project') ? $this->Html->link($task->project->name, ['controller' => 'Projects', 'action' => 'view', $task->project->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($task->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Cronicle Event') ?></th>
                <td><?= h($task->cronicle_event) ?></td>
            </tr>
            <tr>
                <th><?= __('Plugin') ?></th>
                <td><?= $task->has('plugin') ? $this->Html->link($task->plugin->name, ['controller' => 'Plugins', 'action' => 'view', $task->plugin->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Data Level') ?></th>
                <td><?= $task->has('data_level') ? $this->Html->link($task->data_level->name, ['controller' => 'DataLevels', 'action' => 'view', $task->data_level->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($task->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($task->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($task->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                
            </tr>
            <tr>
                <th><?= __('Active') ?></th>
                <td><?= $task->active ? __('Yes') : __('No'); ?></td>
            </tr>
        </table>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $task->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $task->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $task->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Description') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($task->description)); ?>
    </div>
</div>

<div class="related related-tag view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Tags') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Tag'), ['controller' => 'Tags', 'action' => 'add', '?' => ['task_id' => $task->id]], ['class' => 'btn btn-primary btn-sm']) ?>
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
            <?php if (empty($task->tags)) : ?>
                <tr>
                    <td colspan="9" class="text-muted">
                        <?= __('Tags record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($task->tags as $tag) : ?>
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

<div class="related related-executionLog view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Execution Logs') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Execution Log'), ['controller' => 'ExecutionLogs', 'action' => 'add', '?' => ['task_id' => $task->id]], ['class' => 'btn btn-primary btn-sm']) ?>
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
            <?php if (empty($task->execution_logs)) : ?>
                <tr>
                    <td colspan="11" class="text-muted">
                        <?= __('Execution Logs record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($task->execution_logs as $executionLog) : ?>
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

<div class="related related-taskDependency view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Task Dependencies') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Task Dependency'), ['controller' => 'TaskDependencies', 'action' => 'add', '?' => ['task_id' => $task->id]], ['class' => 'btn btn-primary btn-sm']) ?>
            <?= $this->Html->link(__('List Task Dependencies'), ['controller' => 'TaskDependencies', 'action' => 'index'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Id') ?></th>
                <th><?= __('Task Id') ?></th>
                <th><?= __('Depends On Id') ?></th>
                <th><?= __('Type') ?></th>
                <th><?= __('Execution Order') ?></th>
                <th><?= __('Created') ?></th>
                <th><?= __('Modified') ?></th>
                <th><?= __('Deleted') ?></th>
                <th class="actions"><?= __('Actions') ?></th>
            </tr>
            <?php if (empty($task->task_dependencies)) : ?>
                <tr>
                    <td colspan="9" class="text-muted">
                        <?= __('Task Dependencies record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($task->task_dependencies as $taskDependency) : ?>
                    <tr>
                        <td><?= h($taskDependency->id) ?></td>
                        <td><?= h($taskDependency->task_id) ?></td>
                        <td><?= h($taskDependency->depends_on_id) ?></td>
                        <td><?= h($taskDependency->type) ?></td>
                        <td><?= h($taskDependency->execution_order) ?></td>
                        <td><?= h($taskDependency->created) ?></td>
                        <td><?= h($taskDependency->modified) ?></td>
                        <td><?= h($taskDependency->deleted) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['controller' => 'TaskDependencies', 'action' => 'view', $taskDependency->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Html->link(__('Edit'), ['controller' => 'TaskDependencies', 'action' => 'edit', $taskDependency->id], ['class' => 'btn btn-xs btn-outline-primary']) ?>
                            <?= $this->Form->postLink(__('Delete'), ['controller' => 'TaskDependencies', 'action' => 'delete', $taskDependency->id], ['class' => 'btn btn-xs btn-outline-danger', 'confirm' => __('Are you sure you want to delete # {0}?', $taskDependency->id)]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>
