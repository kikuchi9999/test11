<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Kaiin $kaiin
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Kaiin'), ['action' => 'edit', $kaiin->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Kaiin'), ['action' => 'delete', $kaiin->id], ['confirm' => __('Are you sure you want to delete # {0}?', $kaiin->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Kaiins'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Kaiin'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="">
        <div class="kaiins view content">
            <table>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($kaiin->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin No') ?></th>
                    <td><?= h($kaiin->kaiin_no) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company') ?></th>
                    <td><?= h($kaiin->company) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company Kana') ?></th>
                    <td><?= h($kaiin->company_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Yakuin Yakusyoku') ?></th>
                    <td><?= h($kaiin->yakuin_yakusyoku) ?></td>
                </tr>
                <tr>
                    <th><?= __('Yakuin Miyoji') ?></th>
                    <td><?= h($kaiin->yakuin_miyoji) ?></td>
                </tr>
                <tr>
                    <th><?= __('Yakuin Namae') ?></th>
                    <td><?= h($kaiin->yakuin_namae) ?></td>
                </tr>
                <tr>
                    <th><?= __('Yakuin Miyoji Kana') ?></th>
                    <td><?= h($kaiin->yakuin_miyoji_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Yakuin Namae Kana') ?></th>
                    <td><?= h($kaiin->yakuin_namae_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Busyo') ?></th>
                    <td><?= h($kaiin->tantou_busyo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Busyo Kana') ?></th>
                    <td><?= h($kaiin->tantou_busyo_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Yakusyoku') ?></th>
                    <td><?= h($kaiin->tantou_yakusyoku) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Miyoji') ?></th>
                    <td><?= h($kaiin->tantou_miyoji) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Namae') ?></th>
                    <td><?= h($kaiin->tantou_namae) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Miyoji Kana') ?></th>
                    <td><?= h($kaiin->tantou_miyoji_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Namae Kana') ?></th>
                    <td><?= h($kaiin->tantou_namae_kana) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Yuubinno1') ?></th>
                    <td><?= h($kaiin->tantou_yuubinno1) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Yuubinno2') ?></th>
                    <td><?= h($kaiin->tantou_yuubinno2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Shi') ?></th>
                    <td><?= h($kaiin->tantou_shi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Banchi') ?></th>
                    <td><?= h($kaiin->tantou_banchi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Tel') ?></th>
                    <td><?= h($kaiin->tantou_tel) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Tel1') ?></th>
                    <td><?= h($kaiin->tantou_tel1) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Tel2') ?></th>
                    <td><?= h($kaiin->tantou_tel2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Tel3') ?></th>
                    <td><?= h($kaiin->tantou_tel3) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Fax') ?></th>
                    <td><?= h($kaiin->tantou_fax) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Fax1') ?></th>
                    <td><?= h($kaiin->tantou_fax1) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Fax2') ?></th>
                    <td><?= h($kaiin->tantou_fax2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Fax3') ?></th>
                    <td><?= h($kaiin->tantou_fax3) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Email') ?></th>
                    <td><?= h($kaiin->tantou_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hakenchiiki') ?></th>
                    <td><?= h($kaiin->hakenchiiki) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hakenkokumei') ?></th>
                    <td><?= h($kaiin->hakenkokumei) ?></td>
                </tr>
                <tr>
                    <th><?= __('Keiri Company') ?></th>
                    <td><?= h($kaiin->keiri_company) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Ken Cd') ?></th>
                    <td><?= $kaiin->tantou_ken_cd === null ? '' : $this->Number->format($kaiin->tantou_ken_cd) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tantou Ken') ?></th>
                    <td><?= $kaiin->tantou_ken === null ? '' : $this->Number->format($kaiin->tantou_ken) ?></td>
                </tr>
                <tr>
                    <th><?= __('Gyousyu') ?></th>
                    <td><?= $kaiin->gyousyu === null ? '' : $this->Number->format($kaiin->gyousyu) ?></td>
                </tr>
                <tr>
                    <th><?= __('Taikai Flg') ?></th>
                    <td><?= $kaiin->taikai_flg ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Taikaibi') ?></th>
                    <td><?= h($kaiin->taikaibi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Taikai Syoribi') ?></th>
                    <td><?= h($kaiin->taikai_syoribi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tourokubi') ?></th>
                    <td><?= h($kaiin->tourokubi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Koushinbi') ?></th>
                    <td><?= h($kaiin->koushinbi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duplicate') ?></th>
                    <td><?= $kaiin->duplicate ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Bikou') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($kaiin->bikou)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Mail Kekkas') ?></h4>
                <?php if (!empty($kaiin->mail_kekkas)) : ?>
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
                        <?php foreach ($kaiin->mail_kekkas as $mailKekka) : ?>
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
            <div class="related">
                <h4><?= __('Related Nyuukins') ?></h4>
                <?php if (!empty($kaiin->nyuukins)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Kaiin Id') ?></th>
                            <th><?= __('Kubun') ?></th>
                            <th><?= __('Nendo') ?></th>
                            <th><?= __('Nyuukinbi') ?></th>
                            <th><?= __('Tourokubi') ?></th>
                            <th><?= __('Koushinbi') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($kaiin->nyuukins as $nyuukin) : ?>
                        <tr>
                            <td><?= h($nyuukin->id) ?></td>
                            <td><?= h($nyuukin->kaiin_id) ?></td>
                            <td><?= h($nyuukin->kubun) ?></td>
                            <td><?= h($nyuukin->nendo) ?></td>
                            <td><?= h($nyuukin->nyuukinbi) ?></td>
                            <td><?= h($nyuukin->tourokubi) ?></td>
                            <td><?= h($nyuukin->koushinbi) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Nyuukins', 'action' => 'view', $nyuukin->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Nyuukins', 'action' => 'edit', $nyuukin->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Nyuukins', 'action' => 'delete', $nyuukin->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $nyuukin->id),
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