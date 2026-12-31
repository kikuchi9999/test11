<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="users view content" style="max-width: 720px; margin: 0 auto; text-align: left;">
    <h2>ユーザー詳細</h2>
    <table>
        <tr>
            <th>ID</th>
            <td><?= $this->Number->format($user->id) ?></td>
        </tr>
        <tr>
            <th>名前</th>
            <td><?= h($user->name) ?></td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td><?= h($user->email) ?></td>
        </tr>
        <tr>
            <th>配信対象</th>
            <td><?= $user->to_flg ? '対象' : '対象外' ?></td>
        </tr>
        <tr>
            <th>作成日</th>
            <td><?= h($user->created) ?></td>
        </tr>
        <tr>
            <th>更新日</th>
            <td><?= h($user->modified) ?></td>
        </tr>
    </table>
    <div style="margin-top:16px;">
        <?= $this->Html->link('編集', ['action' => 'edit', $user->id], ['style' => 'margin-right:8px;']) ?>
        <?= $this->Html->link('一覧へ戻る', ['action' => 'index']) ?>
    </div>
</div>
