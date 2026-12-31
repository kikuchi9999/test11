<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Seminar> $seminars
 * @var array<string, string> $search
 */
?>
<style>
#searchForm {
    margin: 10px 0 20px;
    background-color: #f4f8ff;
    padding: 12px 16px;
    border-radius: 5px;
    border: 1px solid #ccd6e0;
}

#searchForm .search-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    align-items: end;
}

#searchForm .field {
    min-width: 180px;
}

#searchForm label {
    display: block;
    margin-bottom: 4px;
    font-weight: bold;
}

#searchForm input {
    width: 100%;
    box-sizing: border-box;
}

table tr:nth-child(2n) td {
    background: #ffffff;
}

table tr:nth-child(2n + 1) td {
    background: #efecef;
}

.paging {
    margin-top: 16px;
}

.paging span,
.paging a {
    margin-right: 8px;
}
</style>

<link type="text/css" href="/css/member/navi.css" rel="stylesheet" />
<link type="text/css" href="/css/member/index.css" rel="stylesheet" />

<?php $this->Paginator->setTemplates([
    'number' => '<a href="{{url}}">{{text}}</a>',
    'current' => '<span class="current">{{text}}</span>',
    'prevActive' => '<a rel="prev" href="{{url}}">{{text}}</a>',
    'prevDisabled' => '<span class="disabled">{{text}}</span>',
    'nextActive' => '<a rel="next" href="{{url}}">{{text}}</a>',
    'nextDisabled' => '<span class="disabled">{{text}}</span>',
]); ?>

<div id="contents">
    <div id="guide">
        <a href="/member/">会員トップ</a><span class="arrow">></span>講演会・セミナー
    </div>

    <div id="l_area">
        <h2>講演会・セミナー</h2>
        <?= $this->Html->link(__('New Seminar'), ['action' => 'add'], ['class' => 'button float-right']) ?>
        <h3><?= __('Seminars') ?></h3>

        <div id="searchForm">
            <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => ['query']]) ?>
            <div class="search-row">
                <div class="field">
                    <?= $this->Form->control('id', [
                        'label' => 'ID',
                        'value' => $search['id'],
                        'required' => false,
                    ]) ?>
                </div>
                <div class="field">
                    <?= $this->Form->control('title', [
                        'label' => 'タイトル',
                        'value' => $search['title'],
                        'required' => false,
                    ]) ?>
                </div>
                <div class="field">
                    <?= $this->Form->button('検索') ?>
                    <?= $this->Html->link('クリア', ['action' => 'index'], ['class' => 'button']) ?>
                </div>
            </div>
            <?= $this->Form->end() ?>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th><?= $this->Paginator->sort('title', 'タイトル') ?></th>
                        <th><?= $this->Paginator->sort('kaisaibi_txt', '開催日') ?></th>
                        <th><?= $this->Paginator->sort('koushi', '講師') ?></th>
                        <th><?= $this->Paginator->sort('kaizyou_name', '会場') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seminars as $seminar): ?>
                    <tr>
                        <td><?= $this->Number->format($seminar->id) ?></td>
                        <td><?= h((string)$seminar->title) ?></td>
                        <td><?= h((string)$seminar->kaisaibi_txt) ?></td>
                        <td><?= h((string)$seminar->koushi) ?></td>
                        <td><?= h((string)$seminar->kaizyou_name) ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'view', $seminar->id]) ?>
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $seminar->id]) ?>
                            <?= $this->Form->postLink(
                                __('Delete'),
                                ['action' => 'delete', $seminar->id],
                                [
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete # {0}?', $seminar->id),
                                ]
                            ) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (count($seminars) === 0): ?>
                    <tr>
                        <td colspan="6">該当するデータはありません。</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <div class="paging">
                <?= $this->Paginator->prev('<< 前のページ', ['url' => $this->request->getQueryParams()]) ?>
                <?= $this->Paginator->numbers(['url' => $this->request->getQueryParams()]) ?>
                <?= $this->Paginator->next('次のページ >>', ['url' => $this->request->getQueryParams()]) ?>
            </div>
        </div>
    </div>
</div>
