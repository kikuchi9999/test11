<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Anzen $anzen
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Anzen'), ['action' => 'edit', $anzen->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Anzen'), ['action' => 'delete', $anzen->id], ['confirm' => __('Are you sure you want to delete # {0}?', $anzen->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Anzens'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Anzen'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="anzens view content">
            <h3><?= h($anzen->chiiki1) ?></h3>
            <table>
                <tr>
                    <th><?= __('Caption') ?></th>
                    <td><?= h($anzen->caption) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki') ?></th>
                    <td><?= $anzen->hasValue('chiiki') ? $this->Html->link($anzen->chiiki->chiiki_name, ['controller' => 'Chiikis', 'action' => 'view', $anzen->chiiki->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Country') ?></th>
                    <td><?= $anzen->hasValue('country') ? $this->Html->link($anzen->country->country_name, ['controller' => 'Countries', 'action' => 'view', $anzen->country->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Country2') ?></th>
                    <td><?= h($anzen->country2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki1') ?></th>
                    <td><?= h($anzen->chiiki1) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki2') ?></th>
                    <td><?= h($anzen->chiiki2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki3') ?></th>
                    <td><?= h($anzen->chiiki3) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki4') ?></th>
                    <td><?= h($anzen->chiiki4) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki5') ?></th>
                    <td><?= h($anzen->chiiki5) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki6') ?></th>
                    <td><?= h($anzen->chiiki6) ?></td>
                </tr>
                <tr>
                    <th><?= __('Chiiki7') ?></th>
                    <td><?= h($anzen->chiiki7) ?></td>
                </tr>
                <tr>
                    <th><?= __('To Flg') ?></th>
                    <td><?= h($anzen->to_flg) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($anzen->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Soushin Suu') ?></th>
                    <td><?= $this->Number->format($anzen->soushin_suu) ?></td>
                </tr>
                <tr>
                    <th><?= __('Soushinbi') ?></th>
                    <td><?= h($anzen->soushinbi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tourokubi') ?></th>
                    <td><?= h($anzen->tourokubi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Koushinbi') ?></th>
                    <td><?= h($anzen->koushinbi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Open Flg') ?></th>
                    <td><?= $anzen->open_flg ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Soushin Flg') ?></th>
                    <td><?= $anzen->soushin_flg ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Message') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($anzen->message)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Tsuika Email') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($anzen->tsuika_email)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Mail Kekkas') ?></h4>
                <?php if (!empty($anzen->mail_kekkas)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Haishin Kbn') ?></th>
                            <th><?= __('Mail Id') ?></th>
                            <th><?= __('Anzen Id') ?></th>
                            <th><?= __('Kaiin Id') ?></th>
                            <th><?= __('Kaiin No') ?></th>
                            <th><?= __('Email') ?></th>
                            <th><?= __('Soushin Kekka') ?></th>
                            <th><?= __('Soushinbi') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($anzen->mail_kekkas as $mailKekka) : ?>
                        <tr>
                            <td><?= h($mailKekka->id) ?></td>
                            <td><?= h($mailKekka->haishin_kbn) ?></td>
                            <td><?= h($mailKekka->mail_id) ?></td>
                            <td><?= h($mailKekka->anzen_id) ?></td>
                            <td><?= h($mailKekka->kaiin_id) ?></td>
                            <td><?= h($mailKekka->kaiin_no) ?></td>
                            <td><?= h($mailKekka->email) ?></td>
                            <td><?= h($mailKekka->soushin_kekka) ?></td>
                            <td><?= h($mailKekka->soushinbi) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'MailKekkas', 'action' => 'view', $mailKekka->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'MailKekkas', 'action' => 'edit', $mailKekka->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'MailKekkas', 'action' => 'delete', $mailKekka->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $mailKekka->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>