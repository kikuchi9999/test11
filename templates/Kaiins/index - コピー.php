<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Kaiin> $kaiins
 */
?>
<div class="kaiins index content">
    <?= $this->Html->link(__('New Kaiin'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Kaiins') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('kaiin_no') ?></th>
                    <th><?= $this->Paginator->sort('company') ?></th>
                    <th><?= $this->Paginator->sort('tantou_busyo') ?></th>
                    <th><?= $this->Paginator->sort('tantou_yakusyoku') ?></th>
                    <th><?= $this->Paginator->sort('tantou_miyoji') ?></th>
                    <th><?= $this->Paginator->sort('tantou_namae') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kaiins as $kaiin): ?>
                <tr>
                    <td><?= h($kaiin->kaiin_no) ?></td>
                    <td><?= h($kaiin->company) ?></td>
                    <td><?= h($kaiin->tantou_busyo) ?></td>
                    <td><?= h($kaiin->tantou_yakusyoku) ?></td>
                    <td><?= h($kaiin->tantou_miyoji) ?></td>
                    <td><?= h($kaiin->tantou_namae) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $kaiin->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $kaiin->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $kaiin->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $kaiin->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>