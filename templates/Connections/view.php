<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Connection $connection
 */
?>

<?php
$this->assign('title', __('Connection'));
$this->Breadcrumbs->add([
    ['title' => __('Home'), 'url' => '/'],
    ['title' => __('List Connections'), 'url' => ['action' => 'index']],
    ['title' => __('View')],
]);
?>

<div class="view card card-primary card-outline">
    <div class="card-header d-sm-flex">
        <h2 class="card-title"><?= h($connection->name) ?></h2>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <tr>
                <th><?= __('Name') ?></th>
                <td><?= h($connection->name) ?></td>
            </tr>
            <tr>
                <th><?= __('Type') ?></th>
                <td><?= h($connection->type) ?></td>
            </tr>
            <tr>
                <th><?= __('Host') ?></th>
                <td><?= h($connection->host) ?></td>
            </tr>
            <tr>
                <th><?= __('Username') ?></th>
                <td><?= h($connection->username) ?></td>
            </tr>
            <tr>
                <th><?= __('Database Name') ?></th>
                <td><?= h($connection->database_name) ?></td>
            </tr>
            <tr>
                <th><?= __('Parameters') ?></th>
                <td><?= h($connection->parameters) ?></td>
            </tr>
            <tr>
                <th><?= __('Id') ?></th>
                <td><?= $this->Number->format($connection->id) ?></td>
            </tr>
            <tr>
                <th><?= __('Port') ?></th>
                <td><?= $this->Number->format($connection->port) ?></td>
            </tr>
            <tr>
                <th><?= __('Created') ?></th>
                <td><?= h($connection->created) ?></td>
            </tr>
            <tr>
                <th><?= __('Modified') ?></th>
                <td><?= h($connection->modified) ?></td>
            </tr>
            <tr>
                <th><?= __('Deleted') ?></th>
                <td><?= h($connection->deleted) ?></td>
            </tr>
            <tr>
                <th><?= __('Active') ?></th>
                <td><?= $connection->active ? __('Yes') : __('No'); ?></td>
            </tr>
        </table>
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
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $connection->id], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>
</div>
