<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Chiiki $chiiki
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Chiiki'), ['action' => 'edit', $chiiki->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Chiiki'), ['action' => 'delete', $chiiki->id], ['confirm' => __('Are you sure you want to delete # {0}?', $chiiki->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Chiikis'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Chiiki'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="chiikis view content">
            <h3><?= h($chiiki->chiiki_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Chiiki Name') ?></th>
                    <td><?= h($chiiki->chiiki_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($chiiki->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Old  Id') ?></th>
                    <td><?= $this->Number->format($chiiki->old__id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Countries') ?></h4>
                <?php if (!empty($chiiki->countries)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Chiiki Id') ?></th>
                            <th><?= __('Country No') ?></th>
                            <th><?= __('Country Name') ?></th>
                            <th><?= __('Id2') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($chiiki->countries as $country) : ?>
                        <tr>
                            <td><?= h($country->id) ?></td>
                            <td><?= h($country->chiiki_id) ?></td>
                            <td><?= h($country->country_no) ?></td>
                            <td><?= h($country->country_name) ?></td>
                            <td><?= h($country->id2) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Countries', 'action' => 'view', $country->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Countries', 'action' => 'edit', $country->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Countries', 'action' => 'delete', $country->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $country->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>