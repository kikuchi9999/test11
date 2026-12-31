<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="mails form content" style="max-width: 820px; margin: 0 auto; text-align: left;">
    <h2>配信画面</h2>
    <?= $this->Form->create($mail, ['type' => 'file']) ?>
    <fieldset>
        <legend>配信内容の編集</legend>
        <?= $this->Form->control('caption', ['label' => '件名']) ?>
        <?= $this->Form->control('message', ['label' => '本文', 'type' => 'textarea', 'rows' => 10]) ?>
        <?= $this->Form->control('to_flg', ['label' => 'このメールを配信可能にする', 'type' => 'checkbox']) ?>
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
        <?= $this->Form->button('OK', ['style' => 'margin-right:8px;']) ?>
        <?= $this->Html->link('詳細へ戻る', ['action' => 'view', $mail->id]) ?>
    </div>
    <?= $this->Form->end() ?>
</div>
