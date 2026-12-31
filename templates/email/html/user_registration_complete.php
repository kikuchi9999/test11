<?php
declare(strict_types=1);
?>
<p><?= h($registration->miyoji . ' ' . $registration->namae) ?> 様</p>
<p>ユーザー登録ありがとうございます。以下の内容で受け付けました。</p>
<ul>
    <li>会社名: <?= h($registration->kaisyamei) ?></li>
    <li>所属: <?= h($registration->syozoku) ?></li>
    <li>名字: <?= h($registration->miyoji) ?></li>
    <li>名前: <?= h($registration->namae) ?></li>
    <li>メールアドレス: <?= h($registration->email) ?></li>
</ul>
<p>今後ともよろしくお願いいたします。</p>
