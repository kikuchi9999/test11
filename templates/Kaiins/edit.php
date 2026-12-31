<?php //$this->atdScript("title", "<title>会員情報　修正</title>");?>

<script language="javascript">
function modifyFunc(){
	alert("経理情報をコピーします。よろしいですか？");
	document.KaiinEditForm.KaiinKeiriCompany.value = document.KaiinEditForm.KaiinCompany.value;
	document.KaiinEditForm.KaiinKeiriCompanyKana.value = document.KaiinEditForm.KaiinCompanyKana.value;
	document.KaiinEditForm.KaiinKeiriBusyo.value = document.KaiinEditForm.KaiinTantouBusyo.value;
	document.KaiinEditForm.KaiinKeiriBusyoKana.value = document.KaiinEditForm.KaiinTantouBusyoKana.value;
	document.KaiinEditForm.KaiinKeiriYakusyoku.value = document.KaiinEditForm.KaiinTantouYakusyoku.value;
	document.KaiinEditForm.KaiinKeiriMiyoji.value = document.KaiinEditForm.KaiinTantouMiyoji.value;
	document.KaiinEditForm.KaiinKeiriNamae.value = document.KaiinEditForm.KaiinTantouNamae.value;
	document.KaiinEditForm.KaiinKeiriNamaeKana.value = document.KaiinEditForm.KaiinTantouNamaeKana.value;
	document.KaiinEditForm.KaiinKeiriMiyojiKana.value = document.KaiinEditForm.KaiinTantouMiyojiKana.value;
	document.KaiinEditForm.KaiinKeiriYuubinno1.value = document.KaiinEditForm.KaiinTantouYuubinno1.value;
	document.KaiinEditForm.KaiinKeiriYuubinno2.value = document.KaiinEditForm.KaiinTantouYuubinno2.value;
	document.KaiinEditForm.KaiinKeiriKen.value = document.KaiinEditForm.KaiinTantouKen.value;
	document.KaiinEditForm.KaiinKeiriShi.value = document.KaiinEditForm.KaiinTantouShi.value;
	document.KaiinEditForm.KaiinKeiriBanchi.value = document.KaiinEditForm.KaiinTantouBanchi.value;
	document.KaiinEditForm.KaiinKeiriTel.value = document.KaiinEditForm.KaiinTantouTel.value;
//	document.KaiinEditForm.KaiinKeiriTel1.value = document.KaiinEditForm.KaiinTantouTel1.value;
//	document.KaiinEditForm.KaiinKeiriTel2.value = document.KaiinEditForm.KaiinTantouTel2.value;
//	document.KaiinEditForm.KaiinKeiriTel3.value = document.KaiinEditForm.KaiinTantouTel3.value;
	document.KaiinEditForm.KaiinKeiriFax.value = document.KaiinEditForm.KaiinTantouFax.value;
//	document.KaiinEditForm.KaiinKeiriFax1.value = document.KaiinEditForm.KaiinTantouFax1.value;
//	document.KaiinEditForm.KaiinKeiriFax2.value = document.KaiinEditForm.KaiinTantouFax2.value;
//	document.KaiinEditForm.KaiinKeiriFax3.value = document.KaiinEditForm.KaiinTantouFax3.value;
	document.KaiinEditForm.KaiinKeiriEmail.value = document.KaiinEditForm.KaiinTantouEmail.value;

}
</script>


<style TYPE="text/css">
    td {
        background-color:#ddd;
    }
    .dt_left {
        background-color:#ddd;
    }
</style>
<?php
$queries = ["id"=>5];
//$url = $this->Html->url(['controller'=>'kaiins', 'action'=>'edit', "?"=>$queries]); 
?>
<div id="actions" class="column column-20" style="display:;">
	<h3><?php __(''); ?></h3>
	<ul class="list-group">
        <li class="list-group-item">
            <?= $this->Html->link(
            '削除',
            ['controller' => 'kaiins', 'action' => 'index', 6],
            ['confirm' => 'このレシピを削除してよろしいですか?']
            );?>
        </li>
        <li class="list-group-item"><?= $this->Html->link(__('List Kaiins'), ['action' => 'index'], ['class' => 'side-nav-item']) ?></li>
		<li class="list-group-item"><?php echo $this->Html->link(__('詳細', true), array('action' => 'view', $this->Form->value('Kaiin.id'))); ?> </li>
		<li class="list-group-item"><?php //echo $this->Html->link(__('削除', true), array('action' => 'delete', $this->Form->value('Kaiin.id')), null, sprintf(__('指定された会員を削除します。よろしいですか?', true), $this->Form->value('Kaiin.id'))); ?></li>
		<li class="list-group-item"><?php echo $this->Html->link(__('一覧', true), array('action' => 'index',$param['page'],$param['sort'], $param['direction'])); ?> </li>
		<li class="list-group-item"><?php echo $this->Html->link(__('管理メニュー', true), array('controller' => '/')); ?> </li>
	</ul>
</div>


<div class="column column-80">


<?= $this->Form->create($kaiin) ?>
<?php //echo $this->Form->create('Kaiin',array('name'=>'KaiinEditForm', 'onSubmit'=>"return send()"));?>
<?php //echo $this->Form->input('id');?>
<h2 style="witdh:800px">
<?php  
//echo $this->Form->data['Kaiin']['company']."(".$this->Form->data['Kaiin']['kaiin_no'].")";
if(@$this->Form->data['Kaiin']['taikai_flg']) echo '<span class="red">！！退会済！！</span>';
//echo $this->Form->input('kaiin_no', array('label' => '', 'div'=> false, 'type'=>'hitden')); 
?>
</h2>

<div style="float:left;">
	<table class="table">
    <tbody>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">重複</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('duplicate', array('label' => '', 'div'=> false, 'style'=>'witdh:20px;')); ?>重複
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">会社名<span class="red">*</span></td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('company', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">会社名カナ<span class="red">*</span></td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('company_kana', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当役員役職</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('yakuin_yakusyoku', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当役員</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('yakuin_miyoji', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('yakuin_namae', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;')); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当役員カナ</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('yakuin_miyoji_kana', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('yakuin_namae_kana', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;')); ?>
		<td style="border:1px solid rgba(0,0,0,.125)">
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当者部署</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_busyo', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当者部署カナ</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_busyo_kana', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当者役職</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_yakusyoku', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当者氏名<span class="red">*</span></td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_miyoji', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('tantou_namae', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;')); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">担当者氏名カナ</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_miyoji_kana', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('tantou_namae_kana', array('label' => '', 'div'=> false, 'style'=>'witdh:120px;')); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">郵便番号</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_yuubinno1', array('label' => '', 'div'=> false, 'style'=>'witdh:40px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('tantou_yuubinno2', array('label' => '', 'div'=> false, 'style'=>'witdh:50px;')); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">住所</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_ken', array('label' => '都道府県：',  'style'=>'witdh:40px;margin-right:10px;', 'options' => $array_ken, 'empty'=>'下記より選択'));?>
			<?php echo $this->Form->input('tantou_shi', array('label' => '市区町村：', 'div'=> false, 'style'=>'')); ?><br>
			<?php echo $this->Form->input('tantou_banchi', array('label' => '地域・番地・建物名：', 'maxlength'=>100, 'div'=> false, 'style'=>'')); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">電話番号<span class="red">*</span></td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php //echo $this->Form->input('tantou_tel', array('label' => '', 'div'=> false)); ?>
			<?php echo $this->Form->input('tantou_tel1', array('label' => '', 'div'=> false, 'style'=>'witdh:60px;margin-right:10px;')); ?>-
			<?php echo $this->Form->input('tantou_tel2', array('label' => '', 'div'=> false, 'style'=>'witdh:60px;margin-right:10px;;')); ?>-
			<?php echo $this->Form->input('tantou_tel3', array('label' => '', 'div'=> false, 'style'=>'witdh:60px')); ?>
			<br>半角数字,"-"区切りで入力してください。&nbsp;
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">ファックス番号</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php //echo $this->Form->input('tantou_fax', array('label' => '', 'div'=> false)); ?>
			<?php echo $this->Form->input('tantou_fax1', array('label' => '', 'div'=> false, 'style'=>'witdh:60px;margin-right:10px;')); ?>-
			<?php echo $this->Form->input('tantou_fax2', array('label' => '', 'div'=> false, 'style'=>'witdh:60px;margin-right:10px;;')); ?>-
			<?php echo $this->Form->input('tantou_fax3', array('label' => '', 'div'=> false, 'style'=>'witdh:60px')); ?>
			<br>半角数字,"-"区切りで入力してください。&nbsp;
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">eMail<span class="red">*</span></td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('tantou_email', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">業種</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('gyousyu', array('label' => false, 'div'=> false, 'options' => $array_gyousyu, 'empty'=>'下記より選択'));?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">海外派遣者数</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('hakensyasuu', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">海外派遣地域</td>
		<td style="border:1px solid rgba(0,0,0,.125)"></td>
        </tr>
        <tr>
		<td style="border:1px solid rgba(0,0,0,.125);background-color:#eee;">主な進出国</td>
		<td style="border:1px solid rgba(0,0,0,.125)">
			<?php echo $this->Form->input('hakenkokumei', array('label' => '', 'div'=> false)); ?>
		</td>
        </tr>
	</table>
	<span class="red">*</span>印は、必須項目です。必ず入力してください。
</div>

<div style="float:left;">

	<h3 style="display:inline">入会情報</h3>
	<table style="margin:0 0 14px 0;">
		<td>入会日</td>
		<td>
			<?php echo $this->Form->input('nyuukaibi', array('label' => false, 'div'=> false, 'dateFormat' => 'YMD', 'monthNames' => false, 'separator' => '-', 'minYear' => 1980, 'maxYear' => date('Y'), 'empty'=>'---')); ?>
			&nbsp;
		</td>
        </tr>
        <tr>
		<td>入金日</td>
		<td>
		<?php 
			echo $this->Form->input('nyuukaikin', array('label' => false, 'div'=> false, 'dateFormat' => 'YMD', 'monthNames' => false, 'separator' => '-', 'minYear' => 1980, 'maxYear' => date('Y'), 'empty'=>'---'));
			if((empty($this->Form->data['Kaiin']['nyuukaikin'])||$this->Form->data['Kaiin']['nyuukaikin']=="0000-00-00")){
				echo '<span class="red">未入金</span>';
			}
		?>
		</td>
        </tr>
	</table>
	
	<?php if(@$this->Form->data['Kaiin']['taikai_flg']){ ?>
	<h3 style="display:inline">退会情報</h3>
	<table style="margin:0 0 14px 0;">
        <tr>
		<td>退会日</td>
		<td>
			<?php echo $this->Form->data['Kaiin']['taikaibi']; ?>	
			<?php echo "[".$this->Html->link(__('復会', true), array('action' => 'fukukai', $this->Form->data['Kaiin']['id']), null, sprintf(__('会員番号[%s]の復会処理を行います。よろしいですか？', true), $this->Form->data['Kaiin']['id']))."]"; ?>
		</td>
	</table>

	<?php }?>
	
	
	<table style="margin-top:40px;">
		<td>備考</td>
		<td>
			<?php echo $this->Form->input('bikou', array('label' => '', 'div'=> false, 'rows'=>30)); ?>
		</td>
		<td>パスワード<span class="red">*</span></td>
		<td>
			<?php echo $this->Form->input('password', array('label' => '', 'type'=>'text', 'div'=> false)); ?>
		</td>
	</table>
</div>
<?php //echo $this->Form->end(__('　登　録　', true));?>
</div>