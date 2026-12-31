<?php
declare(strict_types=1);
?>
<?= $this->Form->create($user) ?>
<fieldset style="max-width: 720px; margin: 0 auto; text-align: left;">
    <legend><?= $user->isNew() ? 'ユーザー登録' : 'ユーザー編集' ?></legend>
    <?= $this->Form->control('name', ['label' => '名前']) ?>
    <?= $this->Form->control('email', ['label' => 'メールアドレス']) ?>
    <?= $this->Form->control('password', ['label' => 'パスワード', 'type' => 'password', 'required' => $user->isNew()]) ?>
    <?= $this->Form->control('to_flg', ['label' => '配信対象にする', 'type' => 'checkbox']) ?>
</fieldset>
<div style="margin-top:16px;">
    <?= $this->Form->button('保存', ['style' => 'margin-right:8px;']) ?>
    <?= $this->Html->link('一覧へ戻る', ['action' => 'index'], ['class' => 'button']) ?>
</div>
<?= $this->Form->end() ?>
