<?php
declare(strict_types=1);

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Zyukousya $zyukousya
 * @var list<array<string, mixed>> $fields
 */
?>
<div class="content" style="max-width: 1100px; margin: 0 auto;">
    <?php if ($zyukousya->hasErrors()): ?>
        <div class="message error">Please review the validation errors below.</div>
    <?php endif; ?>

    <?= $this->Form->create($zyukousya) ?>
    <fieldset>
        <legend><?= $zyukousya->isNew() ? 'Add Zyukousya' : 'Edit Zyukousya' ?></legend>

        <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 20px;">
            <?php foreach ($fields as $field): ?>
                <?php
                $controlOptions = [
                    'label' => $field['label'],
                    'type' => $field['type'],
                    'required' => $field['required'],
                ];
                if ($field['type'] === 'textarea') {
                    $controlOptions['rows'] = 4;
                    $controlOptions['style'] = 'grid-column: 1 / -1;';
                }
                if (in_array($field['type'], ['number'], true)) {
                    $controlOptions['step'] = 'any';
                }
                ?>
                <div<?= $field['type'] === 'textarea' ? ' style="grid-column: 1 / -1;"' : '' ?>>
                    <?= $this->Form->control($field['name'], $controlOptions) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </fieldset>

    <?= $this->Form->button($zyukousya->isNew() ? 'Create' : 'Update') ?>
    <?= $this->Html->link('Back to List', ['action' => 'index'], ['class' => 'button', 'style' => 'margin-left: 8px;']) ?>
    <?= $this->Form->end() ?>
</div>
