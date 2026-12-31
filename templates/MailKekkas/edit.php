<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\MailKekka $mailKekka
 * @var string[]|\Cake\Collection\CollectionInterface $mails
 * @var string[]|\Cake\Collection\CollectionInterface $anzens
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $mailKekka->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $mailKekka->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Mail Kekkas'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="mailKekkas form content">
            <?= $this->Form->create($mailKekka) ?>
            <fieldset>
                <legend><?= __('Edit Mail Kekka') ?></legend>
                <?php
                    echo $this->Form->control('haishin_kbn');
                    echo $this->Form->control('mail_id', ['options' => $mails, 'empty' => true]);
                    echo $this->Form->control('anzen_id', ['options' => $anzens, 'empty' => true]);
                    echo $this->Form->control('kaiin_id');
                    echo $this->Form->control('kaiin_no');
                    echo $this->Form->control('email');
                    echo $this->Form->control('soushin_kekka');
                    echo $this->Form->control('soushinbi', ['empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
