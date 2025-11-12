<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Catalog $catalog
 */
?>

<?php
$this->assign('title', __('Edit Catalog'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Catalogs'), 'url' => ['action' => 'index']],
    ['title' => __('View'), 'url' => ['action' => 'view', $catalog->id]],
    ['title' => __('Edit')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($catalog) ?>
    <div class="card-body">
        <?= $this->Form->control('workspace_id', ['options' => $workspaces, 'class' => 'form-control']) ?>
        <?= $this->Form->control('project_id', ['options' => $projects, 'empty' => true, 'class' => 'form-control']) ?>
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('description') ?>
        <?= $this->Form->control('metabase_id') ?>
        <?= $this->Form->control('deleted') ?>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $catalog->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $catalog->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'view', $catalog->id], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>