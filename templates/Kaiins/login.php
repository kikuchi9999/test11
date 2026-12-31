<style>
#login_box{
margin: 5px auto;padding:10px 30px;width:300px;background-color:#f0f3f6;border-radius:5px;box-shadow:2px 2px 2px #ddd;border:1px solid #ccc;
}
#login_box h1{
font-size:130%;margin:5px 10px 0;
padding-left:5px;
border-left:5px solid #6ac;
}
#login_box p{
margin:10px;
color:#800;
}
</style>
<div id="content" style="height:300px;margin: 0px auto;padding:30px;width:800px;background-color:#fff;">

<div id="login_box"> 
<?php echo $this->Form->create();?>
	<h1><?php __('ログイン'); ?></h1>
	<p><?php if(!empty($login_error))	echo $login_error;	?></p>
	<table style="width:100%;margin:0;border:none;">
	<tr>
	<th>会員番号</th>
	<td><?php echo $this->Form->input('kaiin_no',array('label'=>''));	?></td>
	</tr>
	
	<tr>
	<th>パスワード</th>
	<td><?php echo $this->Form->input('password',array('label'=>''));	?></td>


	<tr>
	<td colspan="2" ><?php echo $this->Form->checkbox('remember_me',array('label'=>false));?> <label for="KaiinRememberMe">会員番号とパスワードを記憶する</label></td>
	</tr>
	<tr>
	<td colspan="2" style="text-align:right;padding-right:50px;"><?php echo $this->Form->submit(__('ログイン', true));?></td>
	</tr>
	</table>
<?php echo $this->Form->end();?>

</div>
</div>