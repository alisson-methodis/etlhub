<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Catalog $catalog
 */
?>

<?php
$this->assign('title', __('Catalog'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Catalogs'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($catalog->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Workspace') ?></th>
                <td><?= $catalog->has('workspace') ? $this->Html->link($catalog->workspace->name, ['controller' => 'Workspaces', 'action' => 'view', $catalog->workspace->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Project') ?></th>
                <td><?= $catalog->has('project') ? $this->Html->link($catalog->project->name, ['controller' => 'Projects', 'action' => 'view', $catalog->project->id]) : '' ?></td>
            </tr>
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($catalog->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($catalog->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Metabase Id') ?></th>
                <td><?= $this->Number->format($catalog->metabase_id) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($catalog->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($catalog->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                <td><?= h($catalog->deleted) ?></td>
            </tr>
        </table>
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
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $catalog->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>

<div class="view text card">
    <div class="card-header">
        <h3 class="card-title"><?= __('Description') ?></h3>
    </div>
    <div class="card-body">
        <?= $this->Text->autoParagraph(h($catalog->description)); ?>
    </div>
</div>
