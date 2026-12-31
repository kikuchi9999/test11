<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="mails index content" style="max-width: 1100px; margin: 0 auto; text-align: left;">
    <h2>メール一覧</h2>

    <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin-bottom: 20px;']) ?>
    <?= $this->Form->control('keyword', [
        'label' => '検索（件名・本文）',
        'value' => $filters['keyword'] ?? '',
    ]) ?>
    <?= $this->Form->button('検索', ['style' => 'margin-right:8px;']) ?>
    <?= $this->Html->link('新規登録', ['action' => 'add'], ['class' => 'button']) ?>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Mails.id', 'ID') ?></th>
                    <th><?= $this->Paginator->sort('Mails.caption', '件名') ?></th>
                    <th><?= $this->Paginator->sort('Mails.to_flg', '配信対象') ?></th>
                    <th><?= $this->Paginator->sort('Mails.soushinbi', '最終送信日時') ?></th>
                    <th><?= $this->Paginator->sort('Mails.created', '作成日') ?></th>
                    <th><?= $this->Paginator->sort('Mails.modified', '更新日') ?></th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mails as $mail): ?>
                <tr>
                    <td><?= $this->Number->format($mail->id) ?></td>
                    <td><?= h($mail->caption) ?></td>
                    <td><?= $mail->to_flg ? '有効' : '無効' ?></td>
                    <td><?= h($mail->soushinbi) ?></td>
                    <td><?= h($mail->created) ?></td>
                    <td><?= h($mail->modified) ?></td>
                    <td>
                        <?= $this->Html->link('詳細', ['action' => 'view', $mail->id], ['style' => 'margin-right:8px;']) ?>
                        <?= $this->Html->link('編集', ['action' => 'edit', $mail->id], ['style' => 'margin-right:8px;']) ?>
                        <?= $this->Html->link('配信', ['action' => 'deliver', $mail->id], ['style' => 'margin-right:8px;']) ?>
                        <?= $this->Form->postLink('削除', ['action' => 'delete', $mail->id], ['confirm' => '削除してよろしいですか？']) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<<') ?>
            <?= $this->Paginator->prev('<') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('>') ?>
            <?= $this->Paginator->last('>>') ?>
        </ul>
        <p><?= $this->Paginator->counter('全 {{count}} 件中 {{current}} 件を表示（{{page}} / {{pages}} ページ）') ?></p>
    </div>
</div>
