<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Seminar $seminar
 */
?>
<?= $this->Html->css('member/navi') ?>
<?= $this->Html->css('member/index') ?>

<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Seminar'), ['action' => 'edit', $seminar->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Seminar'), ['action' => 'delete', $seminar->id], ['confirm' => __('Are you sure you want to delete # {0}?', $seminar->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Seminars'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Seminar'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="seminars view content">
            <h3><?= h($seminar->title) ?></h3>
            <table>
                <tr>
                    <th><?= __('Title') ?></th>
                    <td><?= h($seminar->title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Endai') ?></th>
                    <td><?= h($seminar->endai) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaisaibi Txt') ?></th>
                    <td><?= h($seminar->kaisaibi_txt) ?></td>
                </tr>
                <tr>
                    <th><?= __('Hiyou') ?></th>
                    <td><?= h($seminar->hiyou) ?></td>
                </tr>
                <tr>
                    <th><?= __('Teiin') ?></th>
                    <td><?= h($seminar->teiin) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaizyou Name') ?></th>
                    <td><?= h($seminar->kaizyou_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaizyou Renrakusaki') ?></th>
                    <td><?= h($seminar->kaizyou_renrakusaki) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaizyou Url') ?></th>
                    <td><?= h($seminar->kaizyou_url) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Title') ?></th>
                    <td><?= h($seminar->kaiin_title) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Endai') ?></th>
                    <td><?= h($seminar->kaiin_endai) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Kaisaibi Txt') ?></th>
                    <td><?= h($seminar->kaiin_kaisaibi_txt) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Hiyou') ?></th>
                    <td><?= h($seminar->kaiin_hiyou) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Teiin') ?></th>
                    <td><?= h($seminar->kaiin_teiin) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Kaizyou Name') ?></th>
                    <td><?= h($seminar->kaiin_kaizyou_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Kaizyou Renrakusaki') ?></th>
                    <td><?= h($seminar->kaiin_kaizyou_renrakusaki) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Kaizyou Url') ?></th>
                    <td><?= h($seminar->kaiin_kaizyou_url) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($seminar->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Seminar No') ?></th>
                    <td><?= $seminar->seminar_no === null ? '' : $this->Number->format($seminar->seminar_no) ?></td>
                </tr>
                <tr>
                    <th><?= __('Bosyuu Kbn') ?></th>
                    <td><?= $this->Number->format($seminar->bosyuu_kbn) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uketsuke Suu') ?></th>
                    <td><?= $seminar->uketsuke_suu === null ? '' : $this->Number->format($seminar->uketsuke_suu) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uketsuke Teiin') ?></th>
                    <td><?= $seminar->uketsuke_teiin === null ? '' : $this->Number->format($seminar->uketsuke_teiin) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Uketsuke Suu') ?></th>
                    <td><?= $seminar->kaiin_uketsuke_suu === null ? '' : $this->Number->format($seminar->kaiin_uketsuke_suu) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Uketsuke Teiin') ?></th>
                    <td><?= $seminar->kaiin_uketsuke_teiin === null ? '' : $this->Number->format($seminar->kaiin_uketsuke_teiin) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaisaibi') ?></th>
                    <td><?= h($seminar->kaisaibi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uketsuke Kaishibi') ?></th>
                    <td><?= h($seminar->uketsuke_kaishibi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Uketsuke Shimekiribi') ?></th>
                    <td><?= h($seminar->uketsuke_shimekiribi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Kaisaibi') ?></th>
                    <td><?= h($seminar->kaiin_kaisaibi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Uketsuke Kaishibi') ?></th>
                    <td><?= h($seminar->kaiin_uketsuke_kaishibi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Kaiin Uketsuke Shimekiribi') ?></th>
                    <td><?= h($seminar->kaiin_uketsuke_shimekiribi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tourokubi') ?></th>
                    <td><?= h($seminar->tourokubi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Koushinbi') ?></th>
                    <td><?= h($seminar->koushinbi) ?></td>
                </tr>
                <tr>
                    <th><?= __('Open Flg') ?></th>
                    <td><?= $seminar->open_flg ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Bosyuu Flg') ?></th>
                    <td><?= $seminar->bosyuu_flg ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Del Flg') ?></th>
                    <td><?= $seminar->del_flg ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Koushi') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->koushi)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Gaiyou') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->gaiyou)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Syousai') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->syousai)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaisaijikan') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaisaijikan)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaizyou Address') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaizyou_address)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaizyou Koutsuu') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaizyou_koutsuu)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaizyou Syousai') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaizyou_syousai)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Koushi') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_koushi)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Gaiyou') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_gaiyou)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Syousai') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_syousai)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Kaisaijikan') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_kaisaijikan)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Kaizyou Address') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_kaizyou_address)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Kaiin Kaizyou Koutsuu') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($seminar->kaiin_kaizyou_koutsuu)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>
