<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Country $country
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Country'), ['action' => 'edit', $country->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Country'), ['action' => 'delete', $country->id], ['confirm' => __('Are you sure you want to delete # {0}?', $country->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Country'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Country'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="country view content">
            <h3><?= h($country->chiiki_id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Chiiki Id') ?></th>
                    <td><?= h($country->chiiki_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Country Name') ?></th>
                    <td><?= h($country->country_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id2') ?></th>
                    <td><?= h($country->id2) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($country->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Anzens') ?></h4>
                <?php if (!empty($country->anzens)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Caption') ?></th>
                            <th><?= __('Message') ?></th>
                            <th><?= __('Open Flg') ?></th>
                            <th><?= __('Chiiki Id') ?></th>
                            <th><?= __('Country Id') ?></th>
                            <th><?= __('Country2') ?></th>
                            <th><?= __('Chiiki1') ?></th>
                            <th><?= __('Chiiki2') ?></th>
                            <th><?= __('Chiiki3') ?></th>
                            <th><?= __('Chiiki4') ?></th>
                            <th><?= __('Chiiki5') ?></th>
                            <th><?= __('Chiiki6') ?></th>
                            <th><?= __('Chiiki7') ?></th>
                            <th><?= __('Tsuika Email') ?></th>
                            <th><?= __('To Flg') ?></th>
                            <th><?= __('Soushin Flg') ?></th>
                            <th><?= __('Soushin Suu') ?></th>
                            <th><?= __('Soushinbi') ?></th>
                            <th><?= __('Tourokubi') ?></th>
                            <th><?= __('Koushinbi') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($country->anzens as $anzen) : ?>
                        <tr>
                            <td><?= h($anzen->id) ?></td>
                            <td><?= h($anzen->caption) ?></td>
                            <td><?= h($anzen->message) ?></td>
                            <td><?= h($anzen->open_flg) ?></td>
                            <td><?= h($anzen->chiiki_id) ?></td>
                            <td><?= h($anzen->country_id) ?></td>
                            <td><?= h($anzen->country2) ?></td>
                            <td><?= h($anzen->chiiki1) ?></td>
                            <td><?= h($anzen->chiiki2) ?></td>
                            <td><?= h($anzen->chiiki3) ?></td>
                            <td><?= h($anzen->chiiki4) ?></td>
                            <td><?= h($anzen->chiiki5) ?></td>
                            <td><?= h($anzen->chiiki6) ?></td>
                            <td><?= h($anzen->chiiki7) ?></td>
                            <td><?= h($anzen->tsuika_email) ?></td>
                            <td><?= h($anzen->to_flg) ?></td>
                            <td><?= h($anzen->soushin_flg) ?></td>
                            <td><?= h($anzen->soushin_suu) ?></td>
                            <td><?= h($anzen->soushinbi) ?></td>
                            <td><?= h($anzen->tourokubi) ?></td>
                            <td><?= h($anzen->koushinbi) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Anzens', 'action' => 'view', $anzen->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Anzens', 'action' => 'edit', $anzen->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Anzens', 'action' => 'delete', $anzen->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $anzen->id),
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