<?php
declare(strict_types=1);

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Seminar $seminar
 */

$isNew = $seminar->isNew();
$pageTitle = $isNew ? 'Seminar Registration' : 'Seminar Edit';
$submitLabel = $isNew ? 'Create Seminar' : 'Update Seminar';
$visibilityOptions = [1 => 'Public', 0 => 'Private'];
$recruitmentOptions = [1 => 'Open', 0 => 'Closed'];
$deleteOptions = [0 => 'Active', 1 => 'Deleted'];
?>

<style>
.seminar-form-shell {
    max-width: 1120px;
    margin: 0 auto 32px;
    padding: 24px;
    background: #fff;
    border: 1px solid #d7dee8;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(18, 52, 86, 0.08);
}

.seminar-form-header {
    display: flex;
    justify-content: space-between;
    gap: 16px;
    align-items: flex-start;
    margin-bottom: 20px;
}

.seminar-form-header h1 {
    margin: 0 0 8px;
    font-size: 28px;
}

.seminar-form-header p {
    margin: 0;
    color: #526173;
}

.seminar-form-meta {
    min-width: 240px;
    background: #f6f9fc;
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 13px;
    color: #526173;
}

.seminar-form-meta strong {
    display: block;
    margin-bottom: 4px;
    color: #203040;
}

.seminar-alert {
    margin-bottom: 20px;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #efb5b5;
    background: #fff5f5;
    color: #8b1e1e;
}

.seminar-form-section {
    margin-bottom: 24px;
    padding: 20px;
    border: 1px solid #e3eaf2;
    border-radius: 12px;
    background: #fbfdff;
}

.seminar-form-section h2 {
    margin: 0 0 8px;
    font-size: 20px;
}

.seminar-form-section p {
    margin: 0 0 18px;
    color: #5a6a7d;
}

.seminar-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 20px;
}

.seminar-grid .full {
    grid-column: 1 / -1;
}

.seminar-radio-group label {
    margin-right: 16px;
}

.seminar-actions {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-top: 24px;
}

.seminar-actions .button {
    margin-bottom: 0;
}

@media (max-width: 820px) {
    .seminar-form-shell {
        padding: 16px;
    }

    .seminar-form-header {
        flex-direction: column;
    }

    .seminar-form-meta {
        width: 100%;
    }

    .seminar-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="seminar-form-shell">
    <div class="seminar-form-header">
        <div>
            <h1><?= h($pageTitle) ?></h1>
            <p>Manage publication status, reception windows, public details, and member-only details in one place.</p>
        </div>
        <div class="seminar-form-meta">
            <strong><?= $isNew ? 'New record' : 'Record info' ?></strong>
            <div>ID: <?= $isNew ? 'Not assigned yet' : h((string)$seminar->id) ?></div>
            <div>Created: <?= $seminar->tourokubi ? h($seminar->tourokubi->format('Y-m-d H:i')) : 'Set automatically' ?></div>
            <div>Updated: <?= $seminar->koushinbi ? h($seminar->koushinbi->format('Y-m-d H:i')) : 'Auto-updated on save' ?></div>
        </div>
    </div>

    <?php if ($seminar->hasErrors()): ?>
        <div class="seminar-alert">
            There are validation errors in the form. Please review the highlighted fields.
        </div>
    <?php endif; ?>

    <?= $this->Form->create($seminar) ?>

    <section class="seminar-form-section">
        <h2>Basic Information</h2>
        <p>Core information shown in the list and detail screens.</p>
        <div class="seminar-grid">
            <div>
                <?= $this->Form->control('seminar_no', [
                    'label' => 'Seminar No.',
                    'type' => 'number',
                    'min' => 0,
                    'required' => false,
                    'help' => 'Optional internal management number.',
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('bosyuu_kbn', [
                    'label' => 'Recruitment Category Code',
                    'type' => 'number',
                    'min' => 0,
                    'required' => true,
                    'help' => 'Enter the category code used in operations.',
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('title', [
                    'label' => 'Title',
                    'required' => true,
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('endai', [
                    'label' => 'Subtitle / Topic',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('koushi', [
                    'label' => 'Speaker',
                    'type' => 'textarea',
                    'rows' => 3,
                    'maxlength' => 255,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('gaiyou', [
                    'label' => 'Summary',
                    'type' => 'textarea',
                    'rows' => 4,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('syousai', [
                    'label' => 'Details',
                    'type' => 'textarea',
                    'rows' => 8,
                ]) ?>
            </div>
        </div>
    </section>

    <section class="seminar-form-section">
        <h2>Schedule and Reception</h2>
        <p>Dates and application settings used by both admins and participants.</p>
        <div class="seminar-grid">
            <div>
                <?= $this->Form->control('kaisaibi', [
                    'label' => 'Event Date',
                    'type' => 'date',
                    'required' => true,
                    'empty' => true,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaisaibi_txt', [
                    'label' => 'Event Date Display',
                    'required' => true,
                    'maxlength' => 32,
                    'help' => 'Example: 2026-04-20 (Mon)',
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaisaijikan', [
                    'label' => 'Event Time',
                    'maxlength' => 128,
                    'placeholder' => '13:30-15:00',
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('hiyou', [
                    'label' => 'Fee',
                    'maxlength' => 128,
                    'placeholder' => 'Free / 3000 JPY',
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('teiin', [
                    'label' => 'Capacity Label',
                    'maxlength' => 128,
                    'placeholder' => 'First 50 attendees',
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('uketsuke_teiin', [
                    'label' => 'Application Limit',
                    'type' => 'number',
                    'min' => 0,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('uketsuke_suu', [
                    'label' => 'Current Applications',
                    'type' => 'number',
                    'min' => 0,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('uketsuke_kaishibi', [
                    'label' => 'Reception Start Date',
                    'type' => 'date',
                    'empty' => true,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('uketsuke_shimekiribi', [
                    'label' => 'Reception End Date',
                    'type' => 'date',
                    'empty' => true,
                ]) ?>
            </div>
        </div>
    </section>

    <section class="seminar-form-section">
        <h2>Venue</h2>
        <p>Contact and access information for attendees.</p>
        <div class="seminar-grid">
            <div>
                <?= $this->Form->control('kaizyou_name', [
                    'label' => 'Venue Name',
                    'required' => true,
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaizyou_renrakusaki', [
                    'label' => 'Venue Contact',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaizyou_address', [
                    'label' => 'Address',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaizyou_url', [
                    'label' => 'Venue URL',
                    'type' => 'url',
                    'maxlength' => 255,
                    'placeholder' => 'https://example.com',
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaizyou_koutsuu', [
                    'label' => 'Access',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaizyou_syousai', [
                    'label' => 'Venue Notes',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
        </div>
    </section>

    <section class="seminar-form-section">
        <h2>Member-only Information</h2>
        <p>Fill these fields only when member-facing content differs from the public content.</p>
        <div class="seminar-grid">
            <div class="full">
                <?= $this->Form->control('kaiin_title', [
                    'label' => 'Member Title',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_endai', [
                    'label' => 'Member Subtitle / Topic',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_koushi', [
                    'label' => 'Member Speaker',
                    'type' => 'textarea',
                    'rows' => 3,
                    'maxlength' => 255,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_gaiyou', [
                    'label' => 'Member Summary',
                    'type' => 'textarea',
                    'rows' => 4,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_syousai', [
                    'label' => 'Member Details',
                    'type' => 'textarea',
                    'rows' => 8,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_kaisaibi', [
                    'label' => 'Member Event Date',
                    'type' => 'date',
                    'empty' => true,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_kaisaibi_txt', [
                    'label' => 'Member Event Date Display',
                    'maxlength' => 32,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_kaisaijikan', [
                    'label' => 'Member Event Time',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_hiyou', [
                    'label' => 'Member Fee',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_teiin', [
                    'label' => 'Member Capacity Label',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_uketsuke_teiin', [
                    'label' => 'Member Application Limit',
                    'type' => 'number',
                    'min' => 0,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_uketsuke_suu', [
                    'label' => 'Member Current Applications',
                    'type' => 'number',
                    'min' => 0,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_uketsuke_kaishibi', [
                    'label' => 'Member Reception Start Date',
                    'type' => 'date',
                    'empty' => true,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_uketsuke_shimekiribi', [
                    'label' => 'Member Reception End Date',
                    'type' => 'date',
                    'empty' => true,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_kaizyou_name', [
                    'label' => 'Member Venue Name',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('kaiin_kaizyou_renrakusaki', [
                    'label' => 'Member Venue Contact',
                    'maxlength' => 128,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_kaizyou_address', [
                    'label' => 'Member Address',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_kaizyou_url', [
                    'label' => 'Member Venue URL',
                    'type' => 'url',
                    'maxlength' => 255,
                    'placeholder' => 'https://example.com',
                ]) ?>
            </div>
            <div class="full">
                <?= $this->Form->control('kaiin_kaizyou_koutsuu', [
                    'label' => 'Member Access',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
        </div>
    </section>

    <section class="seminar-form-section">
        <h2>Status</h2>
        <p>Control publication and operational state.</p>
        <div class="seminar-grid">
            <div class="seminar-radio-group">
                <?= $this->Form->control('open_flg', [
                    'label' => 'Visibility',
                    'type' => 'radio',
                    'options' => $visibilityOptions,
                    'legend' => false,
                    'default' => 1,
                ]) ?>
            </div>
            <div class="seminar-radio-group">
                <?= $this->Form->control('bosyuu_flg', [
                    'label' => 'Recruitment Status',
                    'type' => 'radio',
                    'options' => $recruitmentOptions,
                    'legend' => false,
                    'default' => 1,
                ]) ?>
            </div>
            <div class="seminar-radio-group full">
                <?= $this->Form->control('del_flg', [
                    'label' => 'Record State',
                    'type' => 'radio',
                    'options' => $deleteOptions,
                    'legend' => false,
                    'default' => 0,
                ]) ?>
            </div>
        </div>
    </section>

    <div class="seminar-actions">
        <?= $this->Form->button($submitLabel) ?>
        <?= $this->Html->link('Back to List', ['action' => 'index'], ['class' => 'button button-clear']) ?>
        <?php if (!$isNew): ?>
            <?= $this->Html->link('View Details', ['action' => 'view', $seminar->id], ['class' => 'button button-clear']) ?>
        <?php endif; ?>
    </div>

    <?= $this->Form->end() ?>
</div>
