<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="mails view content" style="max-width: 820px; margin: 0 auto; text-align: left;">
    <h2>メール詳細</h2>
    <table>
        <tr>
            <th>ID</th>
            <td><?= $this->Number->format($mail->id) ?></td>
        </tr>
        <tr>
            <th>件名</th>
            <td><?= h($mail->caption) ?></td>
        </tr>
        <tr>
            <th>本文</th>
            <td><?= nl2br(h($mail->message)) ?></td>
        </tr>
        <tr>
            <th>追加配信先</th>
            <td><?= nl2br(h((string)$mail->tsuika_email)) ?></td>
        </tr>
        <tr>
            <th>添付ファイル1</th>
            <td><?= h((string)$mail->filename1) ?></td>
        </tr>
        <tr>
            <th>添付ファイル2</th>
            <td><?= h((string)$mail->filename2) ?></td>
        </tr>
        <tr>
            <th>添付ファイル3</th>
            <td><?= h((string)$mail->filename3) ?></td>
        </tr>
        <tr>
            <th>配信対象</th>
            <td><?= $mail->to_flg ? '有効' : '無効' ?></td>
        </tr>
        <tr>
            <th>最終送信日時</th>
            <td><?= h($mail->soushinbi) ?></td>
        </tr>
        <tr>
            <th>作成日</th>
            <td><?= h($mail->created) ?></td>
        </tr>
        <tr>
            <th>更新日</th>
            <td><?= h($mail->modified) ?></td>
        </tr>
    </table>
    <div style="margin-top:16px;">
        <?= $this->Html->link('編集', ['action' => 'edit', $mail->id], ['style' => 'margin-right:8px;']) ?>
        <?= $this->Html->link('配信', ['action' => 'deliver', $mail->id], ['style' => 'margin-right:8px;']) ?>
        <?= $this->Html->link('一覧へ戻る', ['action' => 'index']) ?>
    </div>
</div>
