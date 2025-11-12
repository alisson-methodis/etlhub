<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Project $project
 */
?>

<?php
$this->assign('title', __('Project'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Projects'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($project->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Workspace') ?></th>
                <td><?= $project->has('workspace') ? $this->Html->link($project->workspace->name, ['controller' => 'Workspaces', 'action' => 'view', $project->workspace->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($project->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($project->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($project->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($project->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                <td><?= h($project->deleted) ?></td>
            </tr>
        </table>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $project->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $project->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $project->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Description') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($project->description)); ?>
    </div>
</div>

<div class="related related-catalog view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Catalogs') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Catalog'), ['controller' => 'Catalogs', 'action' => 'add', '?' => ['project_id' => $project->id]], ['class' => 'btn btn-primary btn-sm']) ?>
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
            <?php if (empty($project->catalogs)) : ?>
                <tr>
                    <td colspan="10" class="text-muted">
                        <?= __('Catalogs record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($project->catalogs as $catalog) : ?>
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

<div class="related related-task view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Tasks') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Task'), ['controller' => 'Tasks', 'action' => 'add', '?' => ['project_id' => $project->id]], ['class' => 'btn btn-primary btn-sm']) ?>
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
            <?php if (empty($project->tasks)) : ?>
                <tr>
                    <td colspan="13" class="text-muted">
                        <?= __('Tasks record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($project->tasks as $task) : ?>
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
