<?php $this->addScript("title", "<title>会員情報　修正</title>");?>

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
<!--
.submit { width:120px; }
.hakenchiiki {width:30px;}
-->
</style>

<div id="actions" class="actions" style="display:;">
	<h3><?php __(''); ?></h3>
	<ul>

		<li><?php echo $this->Html->link(__('詳細', true), array('action' => 'view', $this->Form->value('Kaiin.id'))); ?> </li>
		<li><?php echo $this->Html->link(__('削除', true), array('action' => 'delete', $this->Form->value('Kaiin.id')), null, sprintf(__('指定された会員を削除します。よろしいですか?', true), $this->Form->value('Kaiin.id'))); ?></li>
		<li><?php echo $this->Html->link(__('一覧', true), array('action' => 'index',$param['page'],$param['sort'], $param['direction'])); ?> </li>
		<li><?php echo $this->Html->link(__('管理メニュー', true), array('controller' => '/')); ?> </li>
	</ul>
</div>


<div class="kaiins form">


<?php echo $this->Form->create('Kaiin',array('name'=>'KaiinEditForm', 'onSubmit'=>"return send()"));?>
<?php	echo $this->Form->input('id');?>
<?php  $array_ken = Configure::read('KEN_ARRAY');?>
<?php  $array_gyousyu = Configure::read('GYOUSYU_ARRAY');?>
<?php  $array_chiiki = Configure::read('CHIIKI_ARRAY');?>
<h2 style="width:800px">
<?php  
echo $this->Form->data['Kaiin']['company']."(".$this->Form->data['Kaiin']['kaiin_no'].")";
if(@$this->Form->data['Kaiin']['taikai_flg']) echo '<span class="red">！！退会済！！</span>';
echo $this->Form->input('kaiin_no', array('label' => '', 'div'=> false, 'type'=>'hidden')); 
?>
</h2>

<div style="float:left;">
	<dl style="">
<!--
		<dt><?php __('会員番号'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('kaiin_no', array('label' => '', 'div'=> false)); ?>
		</dd>
-->
		<dt><?php __('重複'); ?></dt>
		<dd>
			<?php echo $this->Form->input('duplicate', array('label' => '', 'div'=> false, 'style'=>'width:20px;')); ?>重複
		</dd>
		<dt><?php __('会社名'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('company', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('会社名カナ'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('company_kana', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('担当役員役職'); ?></dt>
		<dd>
			<?php echo $this->Form->input('yakuin_yakusyoku', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('担当役員'); ?></dt>
		<dd>
			<?php echo $this->Form->input('yakuin_miyoji', array('label' => '', 'div'=> false, 'style'=>'width:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('yakuin_namae', array('label' => '', 'div'=> false, 'style'=>'width:120px;')); ?>
		</dd>
		<dt><?php __('担当役員カナ'); ?></dt>
		<dd>
			<?php echo $this->Form->input('yakuin_miyoji_kana', array('label' => '', 'div'=> false, 'style'=>'width:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('yakuin_namae_kana', array('label' => '', 'div'=> false, 'style'=>'width:120px;')); ?>
		</dd>
		<dt><?php __('担当者部署'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_busyo', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('担当者部署カナ'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_busyo_kana', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('担当者役職'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_yakusyoku', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('担当者氏名'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('tantou_miyoji', array('label' => '', 'div'=> false, 'style'=>'width:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('tantou_namae', array('label' => '', 'div'=> false, 'style'=>'width:120px;')); ?>
		</dd>
		<dt><?php __('担当者氏名カナ'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_miyoji_kana', array('label' => '', 'div'=> false, 'style'=>'width:120px;margin-right:10px;')); ?>
			<?php echo $this->Form->input('tantou_namae_kana', array('label' => '', 'div'=> false, 'style'=>'width:120px;')); ?>
		</dd>
		<dt><?php __('郵便番号'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_yuubinno1', array('label' => '', 'div'=> false, 'style'=>'width:40px;')); ?>-
			<?php echo $this->Form->input('tantou_yuubinno2', array('label' => '', 'div'=> false, 'style'=>'width:50px;')); ?>
		</dd>
		<dt><?php __('住所'); ?></dt>
		<dd>
			<?php echo $this->Form->input('tantou_ken', array('label' => '都道府県：', 'options' => $array_ken, 'empty'=>'下記より選択'));?>
			<?php echo $this->Form->input('tantou_shi', array('label' => '市区町村：', 'div'=> false, 'style'=>'')); ?>
			<?php echo $this->Form->input('tantou_banchi', array('label' => '地域・番地・建物名：', 'div'=> false, 'style'=>'')); ?>
		</dd>
		<dt><?php __('電話番号'); ?><span class="red">*</span></dt>
		<dd>
			<?php //echo $this->Form->input('tantou_tel', array('label' => '', 'div'=> false)); ?>
			<br>半角数字,"-"区切りで入力してください。&nbsp;
			<?php echo $this->Form->input('tantou_tel1', array('label' => '', 'div'=> false, 'style'=>'width:60px;margin-right:10px;')); ?>-
			<?php echo $this->Form->input('tantou_tel2', array('label' => '', 'div'=> false, 'style'=>'width:60px;margin-right:10px;;')); ?>-
			<?php echo $this->Form->input('tantou_tel3', array('label' => '', 'div'=> false, 'style'=>'width:60px')); ?>
		</dd>
		<dt><?php __('ファックス番号'); ?></dt>
		<dd>
			<?php //echo $this->Form->input('tantou_fax', array('label' => '', 'div'=> false)); ?>
			<br>半角数字,"-"区切りで入力してください。&nbsp;
			<?php echo $this->Form->input('tantou_fax1', array('label' => '', 'div'=> false, 'style'=>'width:60px;margin-right:10px;')); ?>-
			<?php echo $this->Form->input('tantou_fax2', array('label' => '', 'div'=> false, 'style'=>'width:60px;margin-right:10px;;')); ?>-
			<?php echo $this->Form->input('tantou_fax3', array('label' => '', 'div'=> false, 'style'=>'width:60px')); ?>
		</dd>
		<dt><?php __('eMail'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('tantou_email', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('業種'); ?></dt>
		<dd>
			<?php echo $this->Form->input('gyousyu', array('label' => false, 'div'=> false, 'options' => $array_gyousyu, 'empty'=>'下記より選択'));?>
		</dd>
		<dt><?php __('海外派遣者数'); ?></dt>
		<dd>
			<?php echo $this->Form->input('hakensyasuu', array('label' => '', 'div'=> false)); ?>
		</dd>
		<dt><?php __('海外派遣地域'); ?></dt>
		<dd>
			<div style="width:260px;margin:0px;padding:0px;">
			<?php //echo $this->Form->input('hakenchiiki_id', array('label' => '', 'div' => false, 'type' => 'select', 'multiple' =>'checkbox', 'options' => $array_chiiki, 'style'=>'hakenchiiki'));?>
			
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 0, 1)==1)? 'checked="checked"':"";?> value="0" id="KaiinHakenchiikiId0" class="hakenchiiki"/>アジア
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo(substr($this->data["Kaiin"]['hakenchiiki'], 1, 1)==1)? 'checked="checked"':"";?> value="1" id="KaiinHakenchiikiId1" class="hakenchiiki"/>太洋州
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 2, 1)==1)? 'checked="checked"':"";?> value="2" id="KaiinHakenchiikiId2" class="hakenchiiki"/>北米<br/>
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 3, 1)==1)? 'checked="checked"':"";?> value="3" id="KaiinHakenchiikiId3" class="hakenchiiki"/>中南米
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 4, 1)==1)? 'checked="checked"':"";?> value="4" id="KaiinHakenchiikiId4" class="hakenchiiki"/>欧州
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 5, 1)==1)? 'checked="checked"':"";?> value="5" id="KaiinHakenchiikiId5" class="hakenchiiki"/>中東
			<input type="checkbox" name="data[Kaiin][hakenchiiki_id][]" <?php echo (substr($this->data["Kaiin"]['hakenchiiki'], 6, 1)==1)? 'checked="checked"':"";?> value="6" id="KaiinHakenchiikiId6" class="hakenchiiki"/>アフリカ
			</div>
		</dd>
		<dt><?php __('主な進出国'); ?></dt>
		<dd>
			<?php echo $this->Form->input('hakenkokumei', array('label' => '', 'div'=> false)); ?>
		</dd>
	</dl>
	<span class="red">*</span>印は、必須項目です。必ず入力してください。
</div>

<div style="float:left;">

	<h3 style="display:inline">入会情報</h3>
	<dl style="margin:0 0 14px 0;">
		<dt><?php __('入会日'); ?></dt>
		<dd>
			<?php echo $this->Form->input('nyuukaibi', array('label' => false, 'div'=> false, 'dateFormat' => 'YMD', 'monthNames' => false, 'separator' => '-', 'minYear' => 1980, 'maxYear' => date('Y'), 'empty'=>'---')); ?>
			&nbsp;
		</dd>
		<dt><?php __('入金日'); ?></dt>
		<dd>
		<?php 
			echo $this->Form->input('nyuukaikin', array('label' => false, 'div'=> false, 'dateFormat' => 'YMD', 'monthNames' => false, 'separator' => '-', 'minYear' => 1980, 'maxYear' => date('Y'), 'empty'=>'---'));
			if((empty($this->Form->data['Kaiin']['nyuukaikin'])||$this->Form->data['Kaiin']['nyuukaikin']=="0000-00-00")){
				echo '<span class="red">未入金</span>';
			}
		?>
		</dd>
	</dl>
	
	<?php if(@$this->Form->data['Kaiin']['taikai_flg']){ ?>
	<h3 style="display:inline">退会情報</h3>
	<dl style="margin:0 0 14px 0;">
		<dt><?php __('退会日'); ?></dt>
		<dd>
			<?php echo $this->Form->data['Kaiin']['taikaibi']; ?>	
			<?php echo "[".$this->Html->link(__('復会', true), array('action' => 'fukukai', $this->Form->data['Kaiin']['id']), null, sprintf(__('会員番号[%s]の復会処理を行います。よろしいですか？', true), $this->Form->data['Kaiin']['id']))."]"; ?>
		</dd>
	</dl>

	<?php }?>
	
	<h3 style="display:inline">入金情報</h3>
	<dl style="margin:0 0 14px 0;">
		<dt><?php __('年会費入金日'); ?></dt>
		<dd>
			<?php 
			if(empty($this->Form->data['Nyuukin'])){
				echo '<span class="red">未入金</span>';

			}else{
				$str = "";
				foreach($this->Form->data['Nyuukin'] as $nyuukin){	
					if(empty($str)){
						if($nyuukin['nendo']<$system['System']['nendo']){
							$str = '<span class="red">'.$system['System']['nendo'].'年度分：未入金</span><br/>';
						}
					}else{
						$str.="<br>";
					}
					$str.= $nyuukin['nendo']."年度分：";
					$str.= $nyuukin['nyuukinbi']; 
				}
				echo $str;
			}
			?>
		</dd>
	</dl>
	
	<dl style="margin-top:40px;">
		<dt><?php __('備考'); ?></dt>
		<dd>
			<?php echo $this->Form->input('bikou', array('label' => '', 'div'=> false, 'rows'=>30)); ?>
		</dd>
		<dt><?php __('パスワード'); ?><span class="red">*</span></dt>
		<dd>
			<?php echo $this->Form->input('password', array('label' => '', 'type'=>'text', 'div'=> false)); ?>
		</dd>
	</dl>
</div>
<?php echo $this->Form->end(__('　登　録　', true));?>
</div>