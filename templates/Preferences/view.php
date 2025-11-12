<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Preference $preference
 */
?>

<?php
$this->assign('title', __('Preference'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Preferences'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($preference->id) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Workspace') ?></th>
                <td><?= $preference->has('workspace') ? $this->Html->link($preference->workspace->name, ['controller' => 'Workspaces', 'action' => 'view', $preference->workspace->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Key') ?></th>
                <td><?= h($preference->key) ?></td>
            </tr>
            <tr>
                <th><?= __('Value Type') ?></th>
                <td><?= h($preference->value_type) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($preference->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($preference->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($preference->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                <td><?= h($preference->deleted) ?></td>
            </tr>
        </table>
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
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $preference->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Value') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($preference->value)); ?>
    </div>
</div>
