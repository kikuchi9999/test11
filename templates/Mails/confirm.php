<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="mails confirm content" style="max-width: 820px; margin: 0 auto; text-align: left;">
    <h2>配信確認</h2>
    <table>
        <tr>
            <th>件名</th>
            <td><?= h($mail->caption) ?></td>
        </tr>
        <tr>
            <th>本文</th>
            <td><?= nl2br(h($mail->message)) ?></td>
        </tr>
        <tr>
            <th>Users配信対象件数</th>
            <td><?= count($recipientSummary['userEmails']) ?> 件</td>
        </tr>
        <tr>
            <th>追加配信先件数</th>
            <td><?= count($recipientSummary['extraEmails']) ?> 件</td>
        </tr>
        <tr>
            <th>最終送信件数</th>
            <td><?= count($recipients) ?> 件</td>
        </tr>
        <tr>
            <th>一斉配信回数</th>
            <td><?= (int)$recipientSummary['bulkChunks'] ?> 回（1回あたり最大 <?= (int)$recipientSummary['chunkSize'] ?> 件）</td>
        </tr>
    </table>

    <?php if ($duplicateEmails !== []): ?>
        <div style="margin-top:18px; padding:12px; border:1px solid #cc9900; background:#fff8e1;">
            <strong>重複メールアドレスがあります。</strong>
            <p>Usersテーブルに登録済みのメールアドレスと追加配信先が重複しています。重複分は1件として送信します。</p>
            <ul>
                <?php foreach ($duplicateEmails as $email): ?>
                    <li><?= h($email) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div style="margin-top:18px;">
        <h3>送信先一覧</h3>
        <ul>
            <?php foreach ($recipients as $recipient): ?>
                <li><?= h($recipient) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <?= $this->Form->create(null, ['url' => ['action' => 'send', $mail->id], 'onsubmit' => "return confirm('送信を実行してよろしいですか？');"]) ?>
    <?= $this->Form->button('送信', ['style' => 'margin-top:16px; margin-right:8px;']) ?>
    <?= $this->Html->link('配信画面へ戻る', ['action' => 'deliver', $mail->id], ['style' => 'display:inline-block; margin-top:16px;']) ?>
    <?= $this->Form->end() ?>
</div>
