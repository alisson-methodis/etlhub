<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Preference $preference
 */
?>

<?php
$this->assign('title', __('Edit Preference'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Preferences'), 'url' => ['action' => 'index']],
    ['title' => __('View'), 'url' => ['action' => 'view', $preference->id]],
    ['title' => __('Edit')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($preference) ?>
    <div class="card-body">
        <?= $this->Form->control('workspace_id', ['options' => $workspaces, 'empty' => true, 'class' => 'form-control']) ?>
        <?= $this->Form->control('key') ?>
        <?= $this->Form->control('value') ?>
        <?= $this->Form->control('value_type') ?>
        <?= $this->Form->control('deleted') ?>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $preference->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $preference->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'view', $preference->id], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>