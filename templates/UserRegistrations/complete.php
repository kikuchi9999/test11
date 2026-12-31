<?php
declare(strict_types=1);
?>
<div class="user-registrations complete content" style="max-width: 720px; margin: 0 auto; text-align: left;">
    <h2>登録完了</h2>
    <p>ユーザー登録が完了しました。</p>
    <p><?= h($registration->miyoji . ' ' . $registration->namae) ?> 様、ありがとうございました。</p>
    <?php if ($mailSent): ?>
        <p>確認メールを <?= h($registration->email) ?> 宛に送信しました。</p>
    <?php else: ?>
        <p>登録は完了しましたが、確認メールの送信には失敗しました。</p>
    <?php endif; ?>
    <div style="margin-top: 16px;">
        <?= $this->Html->link('新しく登録する', ['action' => 'input'], ['class' => 'button']) ?>
    </div>
</div>
