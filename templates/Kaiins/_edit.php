<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Kaiin $kaiin
 */
?>
<div class="row">
    <aside class="column column-20">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $kaiin->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $kaiin->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Kaiins'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="kaiins form content">
            <?= $this->Form->create($kaiin) ?>
            <fieldset>
                <legend><?= __('Edit Kaiin') ?></legend>
                <?php
                    echo $this->Form->control('kaiin_no');
                    echo $this->Form->control('password');
                    echo $this->Form->control('duplicate');
                    echo $this->Form->control('company');
                    echo $this->Form->control('company_kana');
                    echo $this->Form->control('yakuin_yakusyoku');
                    echo $this->Form->control('yakuin_miyoji');
                    echo $this->Form->control('yakuin_namae');
                    echo $this->Form->control('yakuin_miyoji_kana');
                    echo $this->Form->control('yakuin_namae_kana');
                    echo $this->Form->control('tantou_busyo');
                    echo $this->Form->control('tantou_busyo_kana');
                    echo $this->Form->control('tantou_yakusyoku');
                    echo $this->Form->control('tantou_miyoji');
                    echo $this->Form->control('tantou_namae');
                    echo $this->Form->control('tantou_miyoji_kana');
                    echo $this->Form->control('tantou_namae_kana');
                    echo $this->Form->control('tantou_yuubinno1');
                    echo $this->Form->control('tantou_yuubinno2');
                    echo $this->Form->control('tantou_ken_cd');
                    echo $this->Form->control('tantou_ken');
                    echo $this->Form->control('tantou_shi');
                    echo $this->Form->control('tantou_banchi');
                    echo $this->Form->control('tantou_tel');
                    echo $this->Form->control('tantou_tel1');
                    echo $this->Form->control('tantou_tel2');
                    echo $this->Form->control('tantou_tel3');
                    echo $this->Form->control('tantou_fax');
                    echo $this->Form->control('tantou_fax1');
                    echo $this->Form->control('tantou_fax2');
                    echo $this->Form->control('tantou_fax3');
                    echo $this->Form->control('tantou_email');
                    echo $this->Form->control('gyousyu');
                    echo $this->Form->control('hakensyasuu');
                    echo $this->Form->control('hakenchiiki');
                    echo $this->Form->control('hakenchiiki_id');
                    echo $this->Form->control('hakenkokumei');
                    echo $this->Form->control('bikou');
                    echo $this->Form->control('keiri_company');
                    echo $this->Form->control('keiri_company_kana');
                    echo $this->Form->control('keiri_busyo');
                    echo $this->Form->control('keiri_busyo_kana');
                    echo $this->Form->control('keiri_yakusyoku');
                    echo $this->Form->control('keiri_miyoji');
                    echo $this->Form->control('keiri_namae');
                    echo $this->Form->control('keiri_miyoji_kana');
                    echo $this->Form->control('keiri_namae_kana');
                    echo $this->Form->control('keiri_yuubinno1');
                    echo $this->Form->control('keiri_yuubinno2');
                    echo $this->Form->control('keiri_ken');
                    echo $this->Form->control('keiri_shi');
                    echo $this->Form->control('keiri_banchi');
                    echo $this->Form->control('keiri_tel');
                    echo $this->Form->control('keiri_tel1');
                    echo $this->Form->control('keiri_tel2');
                    echo $this->Form->control('keiri_tel3');
                    echo $this->Form->control('keiri_fax');
                    echo $this->Form->control('keiri_fax1');
                    echo $this->Form->control('keiri_fax2');
                    echo $this->Form->control('keiri_fax3');
                    echo $this->Form->control('keiri_email');
                    echo $this->Form->control('nyuukaibi', ['empty' => true]);
                    echo $this->Form->control('nyuukaikin', ['empty' => true]);
                    echo $this->Form->control('nennkaihi');
                    echo $this->Form->control('taikai_flg');
                    echo $this->Form->control('taikaibi', ['empty' => true]);
                    echo $this->Form->control('taikai_syoribi', ['empty' => true]);
                    echo $this->Form->control('old_no');
                    echo $this->Form->control('tourokubi', ['empty' => true]);
                    echo $this->Form->control('koushinbi', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
