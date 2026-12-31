<?php
declare(strict_types=1);

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Zyukousya $zyukousya
 * @var list<string> $detailColumns
 */
?>
<?= $this->element('admin_nav') ?>

<div class="content" style="max-width: 960px; margin: 0 auto;">
    <h2>Zyukousya Detail</h2>

    <table>
        <tbody>
            <?php foreach ($detailColumns as $column): ?>
                <?php $value = $zyukousya->get($column); ?>
                <tr>
                    <th style="width: 240px;"><?= h(ucwords(str_replace('_', ' ', $column))) ?></th>
                    <td>
                        <?php if (is_bool($value)): ?>
                            <?= $value ? 'Yes' : 'No' ?>
                        <?php elseif ($value instanceof \Cake\I18n\DateTime || $value instanceof \Cake\I18n\Date): ?>
                            <?= h($value->format('Y-m-d H:i:s')) ?>
                        <?php else: ?>
                            <?= nl2br(h((string)$value)) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        <?= $this->Html->link('Edit', ['action' => 'edit', $zyukousya->id], ['class' => 'button', 'style' => 'margin-right: 8px;']) ?>
        <?= $this->Html->link('Back to List', ['action' => 'index'], ['class' => 'button']) ?>
    </div>
</div>
