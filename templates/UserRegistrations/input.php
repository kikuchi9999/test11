<?php
declare(strict_types=1);
?>
<div class="user-registrations form content" style="max-width: 720px; margin: 0 auto; text-align: left;">
    <h2>ユーザー登録</h2>
    <?= $this->Form->create($registration, ['url' => ['action' => 'confirm']]) ?>
    <fieldset>
        <legend>入力画面</legend>
        <?= $this->Form->control('kaisyamei', ['label' => '会社名']) ?>
        <?= $this->Form->control('syozoku', ['label' => '所属']) ?>
        <?= $this->Form->control('miyoji', ['label' => '名字']) ?>
        <?= $this->Form->control('namae', ['label' => '名前']) ?>
        <?= $this->Form->control('email', ['label' => 'メールアドレス']) ?>
    </fieldset>
    <div style="margin-top: 16px;">
        <?= $this->Form->button('確認画面へ') ?>
    </div>
    <?= $this->Form->end() ?>
</div>
