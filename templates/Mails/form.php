<?php
declare(strict_types=1);
?>
<?= $this->Form->create($mail, ['type' => 'file']) ?>
<fieldset style="max-width: 820px; margin: 0 auto; text-align: left;">
    <legend><?= $mail->isNew() ? 'メール登録' : 'メール編集' ?></legend>
    <?= $this->Form->control('caption', ['label' => '件名']) ?>
    <?= $this->Form->control('message', ['label' => '本文', 'type' => 'textarea', 'rows' => 10]) ?>
    <?= $this->Form->control('to_flg', ['label' => '配信対象メールとして有効', 'type' => 'checkbox']) ?>
    <?= $this->Form->control('tsuika_email', ['label' => '追加配信先メールアドレス', 'type' => 'textarea', 'rows' => 4, 'placeholder' => "example1@example.com\nexample2@example.com"]) ?>

    <?php foreach ([1, 2, 3] as $index): ?>
        <?php $field = 'filename' . $index; ?>
        <div style="margin-bottom:12px;">
            <label>添付ファイル<?= $index ?></label>
            <?php if (!empty($mail->{$field})): ?>
                <div>現在のファイル: <?= h($mail->{$field}) ?></div>
            <?php endif; ?>
            <?= $this->Form->control('attachment' . $index, ['type' => 'file', 'label' => false, 'required' => false]) ?>
        </div>
    <?php endforeach; ?>
</fieldset>
<div style="margin-top:16px;">
    <?= $this->Form->button('保存', ['style' => 'margin-right:8px;']) ?>
    <?= $this->Html->link('一覧へ戻る', ['action' => 'index'], ['class' => 'button']) ?>
</div>
<?= $this->Form->end() ?>
