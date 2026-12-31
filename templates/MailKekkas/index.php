<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\MailKekka> $mailKekkas
 */
?>
<div class="mailKekkas index content">
    <?= $this->Html->link(__('New Mail Kekka'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Mail Kekkas') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('haishin_kbn') ?></th>
                    <th><?= $this->Paginator->sort('mail_id') ?></th>
                    <th><?= $this->Paginator->sort('anzen_id') ?></th>
                    <th><?= $this->Paginator->sort('kaiin_id') ?></th>
                    <th><?= $this->Paginator->sort('kaiin_no') ?></th>
                    <th><?= $this->Paginator->sort('email') ?></th>
                    <th><?= $this->Paginator->sort('soushin_kekka') ?></th>
                    <th><?= $this->Paginator->sort('soushinbi') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mailKekkas as $mailKekka): ?>
                <tr>
                    <td><?= $this->Number->format($mailKekka->id) ?></td>
                    <td><?= h($mailKekka->haishin_kbn) ?></td>
                    <td><?= $mailKekka->hasValue('mail') ? $this->Html->link($mailKekka->mail->id, ['controller' => 'Mails', 'action' => 'view', $mailKekka->mail->id]) : '' ?></td>
                    <td><?= $mailKekka->hasValue('anzen') ? $this->Html->link($mailKekka->anzen->chiiki1, ['controller' => 'Anzens', 'action' => 'view', $mailKekka->anzen->id]) : '' ?></td>
                    <td><?= $mailKekka->kaiin_id === null ? '' : $this->Number->format($mailKekka->kaiin_id) ?></td>
                    <td><?= h($mailKekka->kaiin_no) ?></td>
                    <td><?= h($mailKekka->email) ?></td>
                    <td><?= h($mailKekka->soushin_kekka) ?></td>
                    <td><?= h($mailKekka->soushinbi) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $mailKekka->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $mailKekka->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $mailKekka->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $mailKekka->id),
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