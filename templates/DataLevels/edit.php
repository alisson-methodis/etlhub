<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\DataLevel $dataLevel
 */
?>

<?php
$this->assign('title', __('Edit Data Level'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Data Levels'), 'url' => ['action' => 'index']],
    ['title' => __('View'), 'url' => ['action' => 'view', $dataLevel->id]],
    ['title' => __('Edit')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($dataLevel) ?>
    <div class="card-body">
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('description') ?>
        <?= $this->Form->control('deleted') ?>
        <?= $this->Form->control('level') ?>
        <?= $this->Form->control('category_cronicle') ?>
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
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'view', $dataLevel->id], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>