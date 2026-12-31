<style>

#searchForm{margin:10px 0;background-color:#aaccff;padding:10px 20px 15px;border-radius:5px;border:1px solid #ccc;box-shadow:1px 1px 1px #ddd;}


table tr:nth-child(2n) td {
	background: #FFFFFF;
}
table tr:nth-child(2n+1) td {
	background: #EFECEF;
}
</style>

<link type="text/css" href="/css/member/navi.css" rel="stylesheet" />
<link type="text/css" href="/css/member/index.css" rel="stylesheet" />

<?php 
use Cake\Core\Configure;
$root_url = Configure::read('ROOT_URL');
?>


<div id="contents">
<div id="guide"><a href="/member/">社員トップ</a><span class="arrow">→</span>海外安全情報</div>


<div id="l_area">
<h2>海外安全情報</h2>


<?php if($anzens){ ?>
<table cellpadding="0" cellspacing="0" style="table-layout:fixed;">
<tr>
	<th width="480">件名</th><th width="160">送信日時</th>
</tr>


<?php foreach($anzens AS $anzen){ ?>
<?php //pr($anzen) ?>
<tr>
	<td WIDTH="480">   
	<?php echo $this->Html->link(__($anzen->caption, true), array('action' => 'view', $anzen->id)); ?>
	</td>
	<td WIDTH="160"><?php echo $anzen->soushinbi;?></td>
</tr>

<?php } ?>


</table>
	<div class="paging">
		<?php echo $this->Paginator->prev('<< ' . __('前のページ', true), array(), null, array('class'=>'disabled'));?>
	 | 	<?php echo $this->Paginator->numbers();?>
 |
		<?php echo $this->Paginator->next(__('次のページ', true) . ' >>', array(), null, array('class' => 'disabled'));?>
	</div>
<?php } ?>

</div>
<div id="s_navi">
<ul>
	<li class="off"><?php echo $this->Html->link('最新情報一覧',array('action'=>'index'));?></li>
	<li class="off"><?php echo $this->Html->link('地域・国別検索',array('action'=>'search'));?></li>
	<li class="off"><a href="/member/static/about_safetyinfo.html">海外安全情報とは</a></li>

</ul>
<style>
#searchForm select{
width:190px;
}

</style>
<div id="searchForm">
<b>検索フォーム</b>
<p style="color:#444;">国または地域名およびキーワードによる検索</p>
<?php	
	//echo $this->Form->create();
	//echo $this->Form->create('Anzen',array('action'=>'index'));
	
            echo $this->Form->create(null, [
                'type' => 'post',
                'name'=>'AnzensIndex',
                'url'=>[
                    'controller'=>'anzens',
                    'action'    =>'index'
                ]
            ]) ;
	echo $this->Form->input('keywords_country', array('label' => '国または地域名', 'size' => '20', 'valeu'=>""));
?>
<p style="font-size:90%;color:#444;">ヒント：スペース区切りで複数の国を検索できます。</p>
<?php
	echo $this->Form->input('keywords', array('label' => 'キーワード', 'size' => '20', 'valeu'=>""));
?>

<?php
	//echo $this->Form->end('検索');
?>

</div>

</div>

<div id="link">

</div>