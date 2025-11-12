<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Connection $connection
 */
?>

<?php
$this->assign('title', __('Edit Connection'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Connections'), 'url' => ['action' => 'index']],
    ['title' => __('View'), 'url' => ['action' => 'view', $connection->id]],
    ['title' => __('Edit')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($connection) ?>
    <div class="card-body">
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('type') ?>
        <?= $this->Form->control('host') ?>
        <?= $this->Form->control('port') ?>
        <?= $this->Form->control('username') ?>
        <?= $this->Form->control('password') ?>
        <?= $this->Form->control('database_name') ?>
        <?= $this->Form->control('parameters') ?>
        <?= $this->Form->control('active', ['custom' => true]) ?>
        <?= $this->Form->control('deleted') ?>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $connection->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $connection->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'view', $connection->id], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>