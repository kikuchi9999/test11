<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Anzen> $anzens
 */
?>
<div class="anzens index content">
    <?= $this->Html->link(__('New Anzen'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Anzens') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('caption') ?></th>
                    <th><?= $this->Paginator->sort('chiikis_id') ?></th>
                    <th><?= $this->Paginator->sort('countries_id') ?></th>
                    <th><?= $this->Paginator->sort('open_flg') ?></th>
                    <th><?= $this->Paginator->sort('to_flg') ?></th>
                    <th><?= $this->Paginator->sort('soushin_flg') ?></th>
                    <th><?= $this->Paginator->sort('soushinbi') ?></th>
                    <th><?= $this->Paginator->sort('tourokubi') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($anzens as $anzen): ?>
                <tr>
                    <td><?= h($anzen->caption) ?></td>
                    <td><?= $anzen->hasValue('chiiki') ? $this->Html->link($anzen->chiiki->chiiki_name, ['controller' => 'Chiikis', 'action' => 'view', $anzen->chiiki->id]) : '' ?></td>
                    <td><?= $anzen->hasValue('country') ? $this->Html->link($anzen->country->country_name, ['controller' => 'Countries', 'action' => 'view', $anzen->country->id]) : '' ?></td>
                    <td><?= h($anzen->open_flg) ?></td>
                    <td><?= h($anzen->to_flg) ?></td>
                    <td><?= h($anzen->soushin_flg) ?></td>
                    <td><?= h($anzen->soushinbi) ?></td>
                    <td><?= h($anzen->tourokubi) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $anzen->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $anzen->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $anzen->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $anzen->id),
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