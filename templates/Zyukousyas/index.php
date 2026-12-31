<?php
declare(strict_types=1);

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Zyukousya> $zyukousyas
 * @var list<string> $displayColumns
 * @var string $keyword
 */
?>
<?= $this->element('admin_nav') ?>

<div class="content" style="max-width: 1200px; margin: 0 auto;">
    <h2>Zyukousyas Maintenance</h2>

    <?= $this->Form->create(null, ['type' => 'get', 'style' => 'margin-bottom: 16px;']) ?>
    <?= $this->Form->control('keyword', [
        'label' => 'Keyword Search',
        'value' => $keyword,
        'required' => false,
    ]) ?>
    <?= $this->Form->button('Search', ['style' => 'margin-right: 8px;']) ?>
    <?= $this->Html->link('New Record', ['action' => 'add'], ['class' => 'button']) ?>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <?php foreach ($displayColumns as $column): ?>
                        <th><?= $this->Paginator->sort($column, ucwords(str_replace('_', ' ', $column))) ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($zyukousyas as $zyukousya): ?>
                    <tr>
                        <?php foreach ($displayColumns as $column): ?>
                            <td>
                                <?php $value = $zyukousya->get($column); ?>
                                <?php if (is_bool($value)): ?>
                                    <?= $value ? 'Yes' : 'No' ?>
                                <?php elseif ($value instanceof \Cake\I18n\DateTime || $value instanceof \Cake\I18n\Date): ?>
                                    <?= h($value->format('Y-m-d H:i:s')) ?>
                                <?php else: ?>
                                    <?= h(mb_strimwidth((string)$value, 0, 80, '...')) ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td>
                            <?= $this->Html->link('View', ['action' => 'view', $zyukousya->id], ['style' => 'margin-right: 8px;']) ?>
                            <?= $this->Html->link('Edit', ['action' => 'edit', $zyukousya->id], ['style' => 'margin-right: 8px;']) ?>
                            <?= $this->Form->postLink('Delete', ['action' => 'delete', $zyukousya->id], [
                                'confirm' => 'Delete this record?',
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($zyukousyas) === 0): ?>
                    <tr>
                        <td colspan="<?= count($displayColumns) + 1 ?>">No records found.</td>
                    </tr>
                <?php endif; ?>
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
    </div>
</div>
