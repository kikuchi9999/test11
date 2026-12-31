<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MailKekka $mailKekka
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Mail Kekka'), ['action' => 'edit', $mailKekka->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Mail Kekka'), ['action' => 'delete', $mailKekka->id], ['confirm' => __('Are you sure you want to delete # {0}?', $mailKekka->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Mail Kekkas'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Mail Kekka'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="mailKekkas view content">
            <h3><?= h($mailKekka->email) ?></h3>
            <table>
                <tr>
                    <th><?= __('Haishin Kbn') ?></th>
                    <td><?= h($mailKekka->haishin_kbn) ?></td>
                </tr>
                <tr>
                    <th><?= __('Mail') ?></th>
                    <td><?= $mailKekka->hasValue('mail') ? $this->Html->link($mailKekka->mail->id, ['controller' => 'Mails', 'action' => 'view', $mailKekka->mail->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Anzen') ?></th>
                    <td><?= $mailKekka->hasValue('anzen') ? $this->Html->link($mailKekka->anzen->chiiki1, ['controller' => 'Anzens', 'action' => 'view', $mailKekka->anzen->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin No') ?></th>
                    <td><?= h($mailKekka->kaiin_no) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($mailKekka->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($mailKekka->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Id') ?></th>
                    <td><?= $mailKekka->kaiin_id === null ? '' : $this->Number->format($mailKekka->kaiin_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Soushinbi') ?></th>
                    <td><?= h($mailKekka->soushinbi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Soushin Kekka') ?></th>
                    <td><?= $mailKekka->soushin_kekka ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>