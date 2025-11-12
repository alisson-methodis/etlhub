<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Plugin $plugin
 */
?>

<?php
$this->assign('title', __('Edit Plugin'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Plugins'), 'url' => ['action' => 'index']],
    ['title' => __('View'), 'url' => ['action' => 'view', $plugin->id]],
    ['title' => __('Edit')],
]);
?>

<div class="card card-primary card-outline">
    <?= $this->Form->create($plugin) ?>
    <div class="card-body">
        <?= $this->Form->control('name') ?>
        <?= $this->Form->control('key') ?>
        <?= $this->Form->control('description') ?>
        <?= $this->Form->control('deleted') ?>
    </div>
    <div class="card-footer d-flex">
        <div class="mr-auto">
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $plugin->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $plugin->id), 'class' => 'btn btn-danger']
            ) ?>
        </div>
        <div class="ml-auto">
            <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'view', $plugin->id], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
    <?= $this->Form->end() ?>
</div>