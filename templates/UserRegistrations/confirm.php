<?php
declare(strict_types=1);
?>
<div class="user-registrations confirm content" style="max-width: 720px; margin: 0 auto; text-align: left;">
    <h2>ユーザー登録</h2>
    <h3>確認画面</h3>

    <table>
        <tr>
            <th>会社名</th>
            <td><?= h($registration->kaisyamei) ?></td>
        </tr>
        <tr>
            <th>所属</th>
            <td><?= h($registration->syozoku) ?></td>
        </tr>
        <tr>
            <th>名字</th>
            <td><?= h($registration->miyoji) ?></td>
        </tr>
        <tr>
            <th>名前</th>
            <td><?= h($registration->namae) ?></td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td><?= h($registration->email) ?></td>
        </tr>
    </table>

    <?= $this->Form->create(null, ['url' => ['action' => 'submit']]) ?>
    <?php foreach ($formData as $field => $value): ?>
        <?= $this->Form->hidden($field, ['value' => $value]) ?>
    <?php endforeach; ?>
    <div style="margin-top: 16px;">
        <?= $this->Form->button('登録する', ['style' => 'margin-right: 8px;']) ?>
    </div>
    <?= $this->Form->end() ?>

    <?= $this->Form->create(null, ['url' => ['action' => 'input']]) ?>
    <?php foreach ($formData as $field => $value): ?>
        <?= $this->Form->hidden($field, ['value' => $value]) ?>
    <?php endforeach; ?>
    <div style="margin-top: 8px;">
        <?= $this->Form->button('入力画面へ戻る') ?>
    </div>
    <?= $this->Form->end() ?>
</div>
