<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Anzen $anzen
 * @var string[]|\Cake\Collection\CollectionInterface $chiikis
 * @var string[]|\Cake\Collection\CollectionInterface $countries
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $anzen->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $anzen->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Anzens'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="anzens form content">
            <?= $this->Form->create($anzen) ?>
            <fieldset>
                <legend><?= __('Edit Anzen') ?></legend>
                <?php
                    echo $this->Form->control('caption');
                    echo $this->Form->control('message');
                    echo $this->Form->control('open_flg');
                    echo $this->Form->control('chiikis_id', ['options' => $chiikis]);
                    echo $this->Form->control('countries_id', ['options' => $countries]);
                    echo $this->Form->control('country2');
                    echo $this->Form->control('chiiki1');
                    echo $this->Form->control('chiiki2');
                    echo $this->Form->control('chiiki3');
                    echo $this->Form->control('chiiki4');
                    echo $this->Form->control('chiiki5');
                    echo $this->Form->control('chiiki6');
                    echo $this->Form->control('chiiki7');
                    echo $this->Form->control('tsuika_email');
                    echo $this->Form->control('to_flg');
                    echo $this->Form->control('soushin_flg');
                    echo $this->Form->control('soushin_suu');
                    echo $this->Form->control('soushinbi');
                    echo $this->Form->control('tourokubi', ['empty' => true]);
                    echo $this->Form->control('koushinbi', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
