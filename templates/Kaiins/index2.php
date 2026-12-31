
<style TYPE="text/css">
<!--
input { width:20px; }
-->
</style>

<?php //$this->addScript("title", "<title>会員情報　一覧</title>");?>

<?php
//$array_ken = Configure::read('KEN_ARRAY');
//$javascript->link('jquery.prettyPopin', false);
//$javascript->link('josa', false);

?>
<div id="actions" class="actions" style="display:;">
	<h3><?php __(''); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('新規登録', true), array('action' => 'add')); ?></li>
		<li><?php echo $this->Html->link(__('一覧(初期値)', true), array('action' => 'index', "df")); ?></li>
		<li><?php echo $this->Html->link(__('管理メニュー', true), array('controller' => '/')); ?> </li>
	</ul>
	<hr>
	<br>
	<h3><?php __('検索条件'); ?></h3>
	<div class="search">
	<?php
		echo $this->Form->create('kaiins');
		echo '<div style="padding-left:8px;">';
		echo '<br><h4>入会状況</h4>';
		echo $form->radio('taikai_flg', array('0' => '在会のみ', '1' => '退会のみ','2' => 'すべて'), array('legend' => false, "separator"=>'<br>', 'value' => $this->data['kaiins']['taikai_flg']));
		echo '<br><br><h4>入会金</h4>';
		echo $form->radio('nyuukaikin', array('0' => 'すべて', '1' => '入金済','2' => '未入金'), array('legend' => false, "separator"=>'<br>', 'value' => $this->data['kaiins']['nyuukaikin']));
		echo '<br><br><h4>本年度会費</h4>';
		echo $form->radio('nennkaihi', array('0' => 'すべて', '1' => '入金済','2' => '未入金'), array('legend' => false, "separator"=>'<br>', 'value' => $this->data['kaiins']['nennkaihi']));
		echo '<br><br><h4>キーワード</h4>';
		echo $this->Form->input('keywords', array('label' => '', 'size' => '20', 'style'=>'width:100%;'));
		echo $this->Form->end('　検　索　');
		echo '</div>';
	?>
	</div>
	<div style="margin-top:10px;font-size:88%;">
	<b>＊キーワード検索について</b><br/>
ID、会社名、会社名カナ、担当者名、担当者名カナ、eMail、備考から検索いたします。 
	</div>
</div>

<div class="kaiins index">
	<div class="menuswitch">
		<a href="javascript:;" onmousedown="if(document.getElementById('actions').style.display == 'none'){ document.getElementById('actions').style.display = 'block'; }else{ document.getElementById('actions').style.display = 'none'; }">←メニュー表示/非表示</a>
			<?php //echo $this->Html->link(__('メニュー表示', true), '/'); ?>｜
			<?php echo $this->Html->link(__('トップメニュー', true), '/'); ?>
	</div>
	<h2><?php __('海外邦人安全協会管理画面　会員一覧');?></h2>
	
	<table cellpadding="0" cellspacing="0">
	<tr>
			<th style="width:100px;">
				<?php echo $this->Paginator->sort('LoginID','kaiin_no',array('style'=>'display:inline'));?>
				<?php echo $this->Paginator->sort('PW','password',array('style'=>'display:inline'));?>
			</th>
			<th style="width;auto;">
				<?php echo $this->Paginator->sort('会社名','company',array('style'=>'display:inline'));?>
				<?php echo $this->Paginator->sort('所属部署','tantou_busyo',array('style'=>'display:inline'));?>
			</th>
			<th style="width:170px;">
				<?php echo $this->Paginator->sort('担当者','tantou_shimei',array('style'=>'display:inline'))	;?>
				<?php echo $this->Paginator->sort('カナ','tantou_shimei_kana',array('style'=>'display:inline'));?>
			</th>
			<th style="width:130px;">
				<?php echo $this->Paginator->sort('TEL','tantou_tel',array('style'=>'display:inline'));?>
				<?php echo $this->Paginator->sort('email','tantou_email',array('style'=>'display:inline'));?></th>	
			<th style="width:70px;" style="">
				<?php echo $this->Paginator->sort('所在地','tantou_ken',array('style'=>'display:inline'));?>
			</th>
			<th class="actions"  style="width:60px;"><?php __('状態');?></th>
			<th class="actions" style="width:90px;"><?php __('&nbsp;');?></th>
	</tr>
	<?php
	$i = 0;
	foreach ($kaiins as $kaiin):
		$class = null;
		if ($i++ % 2 == 0) {
			$class = ' class="altrow"';
		}
	?>
	<tr<?php echo $class;?>>
		<td class="p10">
			<?php echo $kaiin['Kaiin']['kaiin_no']; ?>&nbsp;<br>
			<?php echo $kaiin['Kaiin']['password']; ?>&nbsp;<br>
			<?php //echo ($kaiin['Kaiin']['taikai_flg'])? '<span class="red">退会済</span>':""; ?>
			<?php //if(!$kaiin['Kaiin']['taikai_flg']&&($kaiin['Kaiin']['nyuukaikin']=="0000-00-00")) echo '<span class="red">入会金</span>'; ?>
			<?php //if($kaiin['Kaiin']['nennkaihi']!=$system['System']['nendo']) echo '<span class="red">年会費</span>'; ?>
		</td>
		<td class="p11">
			<?php echo $this->Html->link($kaiin['Kaiin']['company'], array('action' => 'view', $kaiin['Kaiin']['id'])); ?>&nbsp;<br>
			<?php echo $kaiin['Kaiin']['tantou_busyo']; ?>&nbsp;
		</td>
		<td class="p11">
			<?php echo $kaiin['Kaiin']['tantou_shimei']; ?>&nbsp;<br>
			<?php echo $kaiin['Kaiin']['tantou_shimei_kana']; ?>&nbsp;
		</td>
		<td class="p10">
			<?php //echo ($kaiin['Kaiin']['tantou_ken'])? $array_ken[$kaiin['Kaiin']['tantou_ken']]."<br/>":""; ?>
			<?php echo $kaiin['Kaiin']['tantou_tel1']."-".$kaiin['Kaiin']['tantou_tel2']."-".$kaiin['Kaiin']['tantou_tel3']; ?>&nbsp;<br>
			<?php echo '<a href="mailto:'.$kaiin['Kaiin']['tantou_email'].'">'.$kaiin['Kaiin']['tantou_email'].'</a>'; ?>&nbsp;
		</td>
		<td class="p10">
			<?php echo ($kaiin['Kaiin']['tantou_ken'])? $array_ken[$kaiin['Kaiin']['tantou_ken']]."<br/>":""; ?>
		</td>
		<td class="p10">
		<?php 
			echo ($kaiin['Kaiin']['taikai_flg'])? '<span class="red">退会</span><br/>':"";
			if($kaiin['Kaiin']['nyuukaikin']=="0000-00-00"){
				echo $this->Html->link(__('<span class="red">入会金</span>', true), array('controller'=>'kaiins', 'action' => 'edit', $kaiin['Kaiin']['id']),array('escape' => false));
				echo "<br/>";
			}
			if($kaiin['Kaiin']['nennkaihi']!=$system['System']['nendo'])
				echo $this->Html->link(__('<span class="red">年会費</span>', true), array('controller'=>'nyuukins', 'action' => 'add', $kaiin['Kaiin']['id'],$system['System']['nendo']),array('escape' => false));
		?>
		<br/>
		</td>
		<td class="actions p9">
			[<?php echo $this->Html->link(__('詳細', true), array('action' => 'view', $kaiin['Kaiin']['id'])); ?>]
			<?php echo "[".$this->Html->link(__('修正', true), array('action' => 'edit', $kaiin['Kaiin']['id']))."]"; ?>
			<br />
			<?php if(!$kaiin['Kaiin']['taikai_flg']) echo "[".$this->Html->link(__('退会', true), array('action' => 'taikai', $kaiin['Kaiin']['id']), null, sprintf(__('%s様の退会処理を行います。よろしいですか？', true), $kaiin['Kaiin']['company']))."]"; ?>
			[<?php echo $this->Html->link(__('削除', true), array('action' => 'delete', $kaiin['Kaiin']['id']), null, sprintf(__('%s様の削除処理を行います。よろしいですか？', true), $kaiin['Kaiin']['company'])); ?>]
			<br />
			<?php //if($kaiin['Kaiin']['nennkaihi']!=$system['System']['nendo']) echo '['.$this->Html->link(__('年会費登録', true), array('controller' => 'nyuukins', 'action' => 'add', $kaiin['Kaiin']['id'], $system['System']['nendo'])).']';?>

			<?php 
			/*
			ポップアップテスト
			if(!$kaiin['Kaiin']['taikai_flg']&&($kaiin['Kaiin']['nyuukaikin']=="0000-00-00")) echo '[<a href="'.FULL_PATH.'kaiins/nyuukaikin/'.$kaiin['Kaiin']['id'].'" rel="prettyPopin"><span class="red">入会金</span></a>]';
			if($kaiin['Kaiin']['nennkaihi']!=$system['System']['nendo']) echo '[<a href="'.FULL_PATH.'kaiins/nennkaihi/'.$kaiin['Kaiin']['id'].'" rel="prettyPopin"><span class="red">年会費</span></a>]'; 
			*/
			?>
		</td>
	</tr>
<?php endforeach; ?>
	</table>
	<div class="menuswitch">
		<a href="javascript:;" onmousedown="if(document.getElementById('actions').style.display == 'none'){ document.getElementById('actions').style.display = 'block'; }else{ document.getElementById('actions').style.display = 'none'; }">←メニュー表示/非表示</a>
			<?php //echo $this->Html->link(__('メニュー表示', true), '/'); ?>｜
			<?php echo $this->Html->link(__('トップメニュー', true), '/'); ?>
	</div>
	<div class="paging">
	<p>
	<?php
	echo $this->Paginator->counter(array(
	'format' => __('%page% ／ %pages%頁（全%count%件）', true)
	));
	?>	</p>

		<?php echo $this->Paginator->prev('<< ' . __('前頁', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('次頁', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
</div>
