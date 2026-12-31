<style>

#searchForm{margin:10px 0;background-color:#aaccff;padding:10px 20px 15px;border-radius:5px;border:1px solid #ccc;box-shadow:1px 1px 1px #ddd;}


table tr:nth-child(2n) td {
	background: #FFFFFF;
}
table tr:nth-child(2n+1) td {
	background: #EFECEF;
}

li  {
  display: inline-block;
  list-style: none;
  margin: 0px 10px;       /* 項目間の隙間を作る */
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
<?php 
//if($this->Paginator->params['paging']['Anzen']['pageCount']):
// if($this->Paginator->params['paging']['Anzen']['page'] == $this->Paginator->params['paging']['Anzen']['pageCount']){
// 	$cnt_from = ($this->Paginator->params['paging']['Anzen']['page']-1)*$this->Paginator->params['paging']['Anzen']['defaults']['limit']+1;
// 	$cnt = $this->Paginator->params['paging']['Anzen']['current'];
// }else{
// 	$cnt_from = ($this->Paginator->params['paging']['Anzen']['page']-1)*$this->Paginator->params['paging']['Anzen']['current']+1;
// 	$cnt = $this->Paginator->params['paging']['Anzen']['current'];
// }
?>
<p><?php //echo $cnt_from;?>から<?php //echo $cnt;?>件目（全<?php //echo $this->Paginator->params['paging']['Anzen']['count'];?>件中）</p>
<?php pr($this->Paginator->params);//else:?>
<p>該当するデータは見つかりませんでした。</p>
<?php //endif;?>

<?php if($anzens){ ?>
<table cellpadding="0" cellspacing="0" style="table-layout:fixed;">
<tr>
	<th width="480">件名</th><th width="160">送信日時</th>
</tr>


<?php foreach($anzens AS $anzen){ ?>
<tr>
	<td WIDTH="480">   
	<?php echo $anzen->caption;//echo $this->Html->link(__($anzen['Anzen']['caption'], true), array('action' => 'view', $anzen['Anzen']['id'])); ?>
	</td>
	<td WIDTH="160"><?php echo($anzen->soushinbi); //echo $anzen->Anzen->soushinbi;?></td>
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
<div id="s_navi" style="margin-left:0px;">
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

    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => ['action' => 'index'],
    ]) ?>
    <?= $this->Form->control('search', [
        'label' => '検索語',
        'value' => $search ?? '',
    ]) ?>
    <?= $this->Form->button('検索') ?>
    <?= $this->Html->link('クリア', ['action' => 'index']) ?>
    <?= $this->Form->end() ?>
</div>

</div>

<div id="link">

</div>