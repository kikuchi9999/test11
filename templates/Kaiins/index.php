<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Kaiin> $kaiins
 */
?>
    <aside class="column column-20" style="text-align:left;">
        <div class="list-group" style="margin:80px 20px">
            <button  class="list-group-item"><a href="../seminars">セミナー</a></button >
            <button  class="list-group-item"><a href="../anzens">海外安全情報</a></button >
            <button  class="list-group-item"><a href="../mails">メール</a></button > 
            <button  class="list-group-item"><a href="../users">ユーザー</a></button > 
        </div>
        <div style="margin:30px 10px;">
        <?php
            echo $this->Form->create(null, [
                'type' => 'post',
                'url' => [
                    'controller' => 'kaiins',
                    'action' => 'index'
                ]
            ]) ;
            
            echo '<div style="padding-left:8px;">';
	        echo '<h3>検索条件</h3>';
            echo '<h4>入会状況</h4>';
            echo $this->Form->radio('taikai_flg', array('0' => '在会のみ', '1' => '退会のみ','2' => 'すべて'), array('legend' => false, "separator"=>'<br>', 'value' => $search["taikai_flg"]));//$this->data['kaiins']['taikai_flg']));
            //echo '<br><br><h4>入会金</h4>';
            //echo $this->Form->radio('nyuukaikin', array('0' => 'すべて', '1' => '入金済','2' => '未入金'), array('legend' => false, "separator"=>'<br>', 'value' =>  $search["nyuukaikin"]));//$this->data['kaiins']['nyuukaikin']));
            //echo '<br><br><h4>本年度会費</h4>';
            //echo $this->Form->radio('nennkaihi', array('0' => 'すべて', '1' => '入金済','2' => '未入金'), array('legend' => false, "separator"=>'<br>', 'value' =>  $search["nennkaihi"]));//$this->data['kaiins']['nennkaihi']));
            echo '<br><br><h4>キーワード</h4>';
            echo $this->Form->input('keywords', array('label' => '', 'size' => '20', 'style'=>'width:100%;', "value"=>$search["keywords"]));
            //echo $this->Form->end('　検　索　');
            echo $this->Form->button('絞り込む', [
                    'type' => 'submit'
                ]);
            echo '</div>';
            $this->Form->end();
        ?>
        </div>
    </aside>
    <div class="column column-80">
    
    <?= $this->Html->link(__('New Kaiin'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    
    <h1>JOSA 海外邦人安全協会　会員一覧</h1>
    <div class="table-responsive fs-3">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('kaiin_no') ?></th>
                    <th><?= $this->Paginator->sort('company') ?></th>
                    <th><?= $this->Paginator->sort('tantou_busyo') ?></th>
                    <th><?= $this->Paginator->sort('tantou_yakusyoku') ?></th>
                    <th><?= $this->Paginator->sort('tantou_miyoji') ?></th>
                    <th><?= $this->Paginator->sort('taikai_flg') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kaiins as $kaiin): ?>
                <?php //pr ($kaiin); ?>
                <tr>
                    <td><?= h($kaiin->kaiin_no) ?></td>
                    <td><?= h($kaiin->company) ?><br><?= h($kaiin->tantou_busyo) ?></td>
                    <td><?= $kaiin->tantou_shimei ?><br><?= h($kaiin->tantou_shimeikana) ?></td>
                    <td><?= h($kaiin->tel) ?><br><?= h($kaiin->tantou_email) ?></td>
                    <td><?= $kenArray[h($kaiin->tantou_ken)] ?></td>
                    <td>
                        <?php 
                            echo ($kaiin->taikai_flg)? '<span class="red">退会</span><br/>':"";
                            if($kaiin->nyuukaikin=="0000-00-00"){
                                echo $this->Html->link(__('<span class="red">入会金</span>', true), array('controller'=>'kaiins', 'action' => 'edit', $kaiin['Kaiin']['id']),array('escape' => false));
                                echo "<br/>";
                            }
                        ?>
                    </td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $kaiin->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $kaiin->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $kaiin->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $kaiin->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>