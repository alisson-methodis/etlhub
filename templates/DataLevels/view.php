<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DataLevel $dataLevel
 */
?>

<?php
$this->assign('title', __('Data Level'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Data Levels'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($dataLevel->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($dataLevel->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Category Cronicle') ?></th>
                <td><?= h($dataLevel->category_cronicle) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($dataLevel->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Level') ?></th>
                <td><?= $this->Number->format($dataLevel->level) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($dataLevel->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($dataLevel->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                
            </tr>
        </table>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $dataLevel->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $dataLevel->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $dataLevel->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Description') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($dataLevel->description)); ?>
    </div>
</div>

<div class="related related-task view card">
    <div class="card-header d-flex">
        <h3 class="card-title"><?= __('Related Tasks') ?></h3>
        <div class="ml-auto">
            <?= $this->Html->link(__('New Task'), ['controller' => 'Tasks', 'action' => 'add', '?' => ['data_level_id' => $dataLevel->id]], ['class' => 'btn btn-primary btn-sm']) ?>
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
            <?php if (empty($dataLevel->tasks)) : ?>
                <tr>
                    <td colspan="13" class="text-muted">
                        <?= __('Tasks record not found!') ?>
                    </td>
                </tr>
            <?php else : ?>
                <?php foreach ($dataLevel->tasks as $task) : ?>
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
