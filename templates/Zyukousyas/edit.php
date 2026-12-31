<?php
declare(strict_types=1);

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Zyukousya $zyukousya
 * @var list<array<string, mixed>> $fields
 */
?>
<?= $this->element('admin_nav') ?>
<?= $this->element('flash/error') ?>
<?= $this->element('flash/success') ?>
<?php require __DIR__ . DIRECTORY_SEPARATOR . 'form.php'; ?>
