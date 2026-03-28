<?php include_once("function.php"); ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-TKCSP2GNTT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-TKCSP2GNTT');
</script>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=100; IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<?php if ( $page_title ) : ?>
<title><?php echo $page_title ?> | ニュー草千里</title>
<?php else: ?>
<title>ニュー草千里 | 熊本阿蘇の絶景スポット草千里にあるカフェ・レストラン・お土産物</title>
<?php endif; ?>
<script type="text/javascript" src="<?php echo $root_path ?>assets/js/jquery.min.js"></script>
<link rel="stylesheet" type="text/css" media="all" href="<?php echo $root_path ?>assets/css/ani.css">
<link rel="stylesheet" type="text/css" media="all" href="<?php echo $root_path ?>assets/css/common.css?2">
<script type="text/javascript" src="<?php echo $root_path ?>assets/js/common.js"></script>
<script type="text/javascript" src="ss/jquery.bgswitcher.js"></script>
<script type="text/javascript" src="ss/top.js?2"></script>
<meta property="og:title" content="世界に誇る観光とアクティビティやグルメ | ニュー草千里">
<meta property="og:type" content="website">
<meta property="og:url" content="http://www.newkusasenri.com/">
<meta property="og:image" content="assets/img/ogimage.png">
<meta property="og:site_name" content="ニュー草千里 | 世界に誇る観光とアクティビティやグルメ">
<meta property="og:description" content="熊本阿蘇の絶景スポット草千里にあるカフェ・レストラン・お土産物">
<meta name="keywords" content="阿蘇,草千里,お土産,売店,グルメ,珈琲,喫茶">
<meta name="description" content="熊本阿蘇の絶景スポット草千里にあるカフェ・レストラン・お土産物">
<link rel="stylesheet" type="text/css" media="all" href="<?php echo $root_path ?>assets/css/second.css">
<link rel="shortcut icon" href="<?php echo $root_path ?>favicon.png">
</head>
<?php if ( $root_path == "./" ) : ?>
<body id="top" class="home">
<?php else: ?>
<body id="top" class="second">
<?php endif; ?>
<div id="wrapper">
<div id="loading"><img src="<?php echo $root_path ?>assets/img/default.svg" alt=""></div>
<header id="headerWrapper">
	<div id="header">
<?php if ( $root_path == "./" ) : ?>
		<h1 id="headerLogo"><a href="<?php echo $root_path ?>"><img src="<?php echo $root_path ?>assets/img/logo_mark_w.svg" alt="ニュー草千里"></a></h1>
<?php else: ?>
		<div id="headerLogo"><a href="<?php echo $root_path ?>"><img src="<?php echo $root_path ?>assets/img/logo_mark_w.svg" alt="ニュー草千里"></a></div>
<?php endif; ?>
		<nav id="globalNavigation">
			<dl class="mainMenu">
<?php
	function active_flag($title,$now) {
		if ( $title == $now ) {
			echo " class=\"active\"";
		}
	}
?>
<?php
if ( $root_path == "./" ) {
	$root_path = "";
}
?>
				<dt>1F</dt>
				<dd><a href="<?php echo $root_path ?>#roaster">草千里珈琲焙煎所</a></dd>
				<dd><a href="<?php echo $root_path ?>#shop">山ノ駅物産館</a></dd>
				<dd><a href="<?php echo $root_path ?>#ice">ice cream shop</a></dd>
				<dt>2F</dt>
				<dd><a href="<?php echo $root_path ?>#buono">草千里食堂</a></dd>
			</dl>
			<dl class="mainMenu">
				<dd class="home"><a href="<?php echo $root_path ?>">ホーム</a></dd>
				<dd><a href="<?php echo $root_path ?>info/">Information</a></dd>
				<dd><a href="<?php echo $root_path ?>#footer">営業時間・お問い合わせ</a></dd>
			</dl>
			<ul class="socialIcon">
				<li><a href="https://www.instagram.com/kusasenricoffeeroastery/" target="_blank"><img src="<?php echo $root_path ?>assets/img/instagram_w.svg" alt="インスタグラム"></a></li>
				<li><a href="https://twitter.com/newkusasenri/" target="_blank"><img src="<?php echo $root_path ?>assets/img/twitter_w.svg" alt="ツイッター"></a></li>
				<!--li><a href="https://www.facebook.com/newkusasenri" target="_blank"><img src="<?php echo $root_path ?>assets/img/facebook_w.svg" alt="フェイスブックページ"></a></li-->
				<!--li><a href="https://www.youtube.com/channel/" target="_blank"><img src="<?php echo $root_path ?>assets/img/youtube.svg" alt="YouTubeチャンネル"></a></li-->
			</ul>
		</nav>
		<div id="smToggle" class="nav-trigger">
			<span class="barM"></span>
			<span class="barT"></span>
			<span class="barB"></span>
		</div>
	</div><!-- #header -->
</header><!-- #headerWrapper -->

