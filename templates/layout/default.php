<?php 
use Cake\Core\Configure;
$root_url = Configure::read('ROOT_URL');
$static_url = Configure::read('STATIC_URL');
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta http-equiv="Content-Style-Type" content="text/css" />
<meta http-equiv="Content-Script-Type" content="text/javascript" />
<meta name="keywords" content="海外旅行,渡航,安全対策,テロ,防犯,海外安全,パスポート" />
<meta name="author" content="特例社団法人海外邦人安全協会">
<meta name="description" content="特例社団法人海外邦人安全協会。日本企業・個人の海外活動に際し、テロ・紛争等の緊急事態への対応、危機管理情報の提供を専門に行っています。">
<title>一般社団法人 海外邦人安全協会（JOSA）</title>

<?= $this->Html->css('base') ?>
<?= $this->Html->css('import') ?>
<?= $this->Html->css('seminar') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>

	<?php
		echo $this->Html->meta('icon');
		
		//echo $scripts_for_layout;
	?>

<script type="text/javascript">
/*
  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-29866011-1']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();
*/
</script>
</head>

<body>

<div id="wrap">


<!-- ヘッダー -->
<div id="m_header">
<a name="up" id="up"></a>

<div id="h_navi">
<ul>
<li id="contact"><a href="mailto:josa&#64;josa.or.jp">お問い合せ</a></li>
<li id="logout"><a href="/member/kaiins/logout">ログアウト</a></li>
<li id="member"><?php echo $this->Html->link('社員登録情報の変更',array('controller'=>'kaiins','action'=>'meinte'));?></li>
</ul>

<h1 id="logo"><a href="/member/"><?php echo $this->Html->image("m_logo.jpg", array('alt'=>"一般社団法人 海外邦人安全協会（JOSA）社員専用ページ", 'width'=>"600", 'height'=>"58"));?></a></h1>
</div>
</div><!-- ヘッダー -->

<div id="container">
<div id="g_navi">
<ul>
<li id="top"><a href="/member/">トップ</a></li>
<li id="info" class="<?php  if($this->name =="Anzens") echo "selected";?>"><a href="/member/anzens/">海外安全情報</a></li>
<li id="m_info"><a href="https://www.anzen.mofa.go.jp/anzen_info/kaigikanren.html" target="_blank">海外安全関連会議の紹介</a></li>
<li id="seminar" class="<?php  if($this->name =="Seminars") echo "selected";?>"><a href="/member/seminars/view">講演会・セミナー</a></li>
<li id="consulting"><a href="/member/static/consulting.html">無料コンサルテーションサービス</a></li>
<li id="faq" class="<?php  //if($this->name =="Kaiins" && $this->action == 'qa_form' ) echo "selected";?>"><a href="/member/static/qa.html">海外安全Q＆A</a></li>
</ul>
</div>

    <main class="row" style="text-align:center;">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
    </main>



<br clear="all" />
<div id="pagetop"><a href="#up">↑このページのトップへ</a></div>
</div>


</div>


<div id="footer">




<div id="f_navi">
<div id="menu">
</div>
</div>

<div id="copyright">
Copyright &copy; 一般社団法人 海外邦人安全協会 Japan Overseas Security Association. All Rights Reserved.</div>
</div>
</div>

	<?php //echo $this->element('sql_dump'); ?>
	
</body>
</html>
