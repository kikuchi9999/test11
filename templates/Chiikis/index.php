<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Chiiki> $chiikis
 */
?>
<div class="chiikis index content">
    <?= $this->Html->link(__('New Chiiki'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Chiikis') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('chiiki_name') ?></th>
                    <th><?= $this->Paginator->sort('old__id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chiikis as $chiiki): ?>
                <tr>
                    <td><?= $this->Number->format($chiiki->id) ?></td>
                    <td><?= h($chiiki->chiiki_name) ?></td>
                    <td><?= $this->Number->format($chiiki->old__id) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $chiiki->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $chiiki->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $chiiki->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $chiiki->id),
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