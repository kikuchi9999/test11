<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Chiiki $chiiki
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Chiikis'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="chiikis form content">
            <?= $this->Form->create($chiiki) ?>
            <fieldset>
                <legend><?= __('Add Chiiki') ?></legend>
                <?php
                    echo $this->Form->control('chiiki_name');
                    echo $this->Form->control('old__id');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
