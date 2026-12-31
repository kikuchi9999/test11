<?php
declare(strict_types=1);
?>
<?= $this->element('admin_nav') ?>
<div class="users index content" style="max-width: 1100px; margin: 0 auto; text-align: left;">
    <h2>ユーザー一覧</h2>

    <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin-bottom: 20px;']) ?>
    <?= $this->Form->control('keyword', [
        'label' => '検索（名前・メールアドレス）',
        'value' => $filters['keyword'] ?? '',
    ]) ?>
    <?= $this->Form->button('検索', ['style' => 'margin-right:8px;']) ?>
    <?= $this->Html->link('新規登録', ['action' => 'add'], ['class' => 'button']) ?>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('Users.id', 'ID') ?></th>
                    <th><?= $this->Paginator->sort('Users.name', '名前') ?></th>
                    <th><?= $this->Paginator->sort('Users.email', 'メールアドレス') ?></th>
                    <th><?= $this->Paginator->sort('Users.to_flg', '配信対象') ?></th>
                    <th><?= $this->Paginator->sort('Users.created', '作成日') ?></th>
                    <th><?= $this->Paginator->sort('Users.modified', '更新日') ?></th>
                    <th>操作</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $this->Number->format($user->id) ?></td>
                    <td><?= h($user->name) ?></td>
                    <td><?= h($user->email) ?></td>
                    <td><?= $user->to_flg ? '対象' : '対象外' ?></td>
                    <td><?= h($user->created) ?></td>
                    <td><?= h($user->modified) ?></td>
                    <td>
                        <?= $this->Html->link('詳細', ['action' => 'view', $user->id], ['style' => 'margin-right:8px;']) ?>
                        <?= $this->Html->link('編集', ['action' => 'edit', $user->id], ['style' => 'margin-right:8px;']) ?>
                        <?= $this->Form->postLink('削除', ['action' => 'delete', $user->id], ['confirm' => '削除してよろしいですか？']) ?>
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
