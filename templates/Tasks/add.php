<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Task $task
 */
?>

<?php
$this->assign('title', __('Add Task'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Tasks'), 'url' => ['action' => 'index']],
    ['title' => __('Add')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($task, ['valueSources' => ['query', 'context']]) ?>
    <div class="card-body">
        <?= $this->Form->control('workspace_id', ['options' => $workspaces, 'class' => 'form-control']) ?>
        <?= $this->Form->control('project_id', ['options' => $projects, 'empty' => true, 'class' => 'form-control']) ?>
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('description') ?>
        <?= $this->Form->control('cronicle_event') ?>
        <?= $this->Form->control('plugin_id', ['options' => $plugins, 'empty' => true, 'class' => 'form-control']) ?>
        <?= $this->Form->control('data_level_id', ['options' => $dataLevels, 'empty' => true, 'class' => 'form-control']) ?>
        <?= $this->Form->control('active', ['custom' => true]) ?>
        <?= $this->Form->control('deleted') ?>
        <?= $this->Form->control('tags._ids', ['options' => $tags]) ?>
    </div>
    <div class="card-footer d-flex">
        <div class="ml-auto">
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>