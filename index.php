<?php
$page_title = "";
$root_path = "./";
include_once("header.php");
?>
	<div id="branding" class="ani fadeIn">
		<div id="slideShow"></div>
	</div>
	<div id="info" class="unitBox">
		<div class="inner">
			<h2 class="topUnitTitle ani fadeIn">Information</h2>
			<ul class="recentList">
<?php
$filePath = 'info/data/col.txt';
$content = file_get_contents($filePath);
$updates = explode("\n", $content);
$itemNum = 0;
$maxnum = 3;
foreach ($updates as $item) {
	$array = preg_split("/<>/", $item );
	$no = substr($array[0], 0);

	if ( $no == "" ) {
		break;
	} elseif ( $no < 8 ) {
		//固定表示のメニューを排除
		continue;
	}

	$date = substr($array[1], 0);
	$sub = substr($array[2], 0);
	mb_internal_encoding("utf-8");
	$com = strip_tags(substr($array[3], 0));
	$com = mb_substr($com, 0, 50);
	if (mb_strlen($com) > 49 ) {
		$com = $com.'...';
	}


	$url = substr($array[4], 0);
	$window = substr($array[5], 0);
	$pdf = substr($array[6], 0);
	$imgt = substr($array[7], 0);
	$imgfile = "./info/data/".$no.".".$imgt."";
	$delayTime = 0.3*$itemNum;



	echo "\t\t\t\t<li class=\"item".$itemNum." ani fadeIn\" ani-delay=\"".$delayTime."s\">\n";

		if ($url == '') {
			if ($pdf == '') {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./info/?mode=dsp&no=".$no."\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./info/?mode=dsp&no=".$no."\" style=\"background-image:url(".$imgfile.")\"></a></div>\n";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"./info/?mode=dsp&no=".$no."\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";
			} else {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"info/data/".$no.".pdf\" target=\"_blank\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"info/data/".$no.".pdf\" target=\"_blank\" style=\"background-image:url(".$imgfile.")\"></a></div>";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"info/data/".$no.".pdf\" target=\"_blank\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";

			}
		} else {
			if ($window == '1') {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"".$url."\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"".$url."\" style=\"background-image:url(".$imgfile.")\"></a></div>\n";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"".$url."\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";
			} else {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"".$url."\" target=\"_blank\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"".$url."\" target=\"_blank\" style=\"background-image:url(".$imgfile.")\"></a></div>\n";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"".$url."\" target=\"_blank\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";

			}
		}


	echo "\t\t\t\t</li>\n";
	$itemNum++;
	if ( $itemNum == $maxnum ) {
		break;
	}
}
?>
			</ul>
			<div class="backNumber ani fadeIn" ani-delay="0.5s"><a href="info/" class="button">more</a></div>
		</div>
	</div>
	<div id="home" class="unitBox" style="background-image: url(assets/img/syokudo_bg.jpg);padding-bottom: 300px !important">
		<div class="inner">
			<h2 class="topUnitTitle">ニュー草千里とは</h2>
			<p>草千里の正面に位置し、1Fに熊本阿蘇の名産品などを販売する『<a href="#shop">山ノ駅物産館</a>』、ドライブのご休憩などのお立ち寄りに最適な併設の自家焙煎カフェ『<a href="#roaster">草千里珈琲焙煎所</a>』、阿蘇の草と水で育てた牛の搾りたてミルクを味わう特製アイス『<a href="#ice">ASOMILK ice cream shop</a>』がございます。</p>
			<p>また、2Fには阿蘇山・草千里の絶景をお楽しみいただきながらお食事ができる、『<a href="#buono">草千里食堂</a>』がございます。今や阿蘇の名物丼となった"あか牛丼"をはじめ、熊本名物の馬肉料理、熊本阿蘇の郷土料理などをお召し上がり頂くことができます。</p>
			<p><iframe style="width: 100%;height: 53vw;max-height: 450px" src="https://www.youtube.com/embed/MYW3nsWIBr8?si=AiWFqWi4pozy2enK" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe><a href="https://youtube.com/channel/UCey3hahtkbKG9VrXTSotZoQ?si=D5dicYyX4tBCww9q" target="_blank">自然公園財団 阿蘇支部チャンネル</a></p>
		</div>
	</div>
	<div id="buono" class="unitBox">
		<div class="inner alignCenter">
			<h2 class="topUnitTitle"><img src="assets/img/logo_syokudo.svg" alt="草千里食堂" style="max-width: 240px"></h2>
			<h3>全席、草千里を望む特等席。</h3>
			<div class="aboutText">
				<p>当店は300席ほどございますので、バス旅行、ツーリングなど団体様でのご来店もお待ちしております。</p>
				<p><a href="info/?mode=dsp&no=8" class="button">ご利用案内<br>Restaurant information</a></p>
				<p>※<strong>草千里食堂は"食券"をご購入いただく【フードコードスタイル】のレストランです。</strong><br>10名以上より、ご予約専用メニューにてご予約をお受け致します。</p>
			</div>
		</div>
	</div>
	<div id="buono2" class="unitBox">
		<div class="inner">
			<h3>草千里食堂<br>MENU</h3>
			<ul class="menuList">
<?php
$filePath = 'info/data/col.txt';
$content = file_get_contents($filePath);
$updates = explode("\n", $content);
$updates = array_reverse($updates);
$itemNum = 0;
$maxnum = 3;
foreach ($updates as $item) {
	$array = preg_split("/<>/", $item );
	$no = substr($array[0], 0);

	if ( $no == "" ) {
		continue;
	}

	$date = substr($array[1], 0);
	$sub = substr($array[2], 0);
	$com = strip_tags(substr($array[3], 0));
	mb_internal_encoding("utf-8");

	$url = substr($array[4], 0);
	$window = substr($array[5], 0);
	$pdf = substr($array[6], 0);
	$imgt = substr($array[7], 0);
	$imgfile = "./info/data/".$no.".".$imgt."";
	$delayTime = 0.3*$itemNum;


	echo "\t\t\t\t<li class=\"item".$itemNum." ani fadeIn\" ani-delay=\"".$delayTime."s\">\n";
	echo "\t\t\t\t\t<h4>".$sub."</h4>\n";
	echo "\t\t\t\t\t<p>".$com."</p>\n";
	echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"info/data/".$no.".pdf\" target=\"_blank\"><img src=\"".$imgfile."\" alt=\"\"></a></div>\n";
	echo "\t\t\t\t</li>\n";
	$itemNum++;
	if ( $itemNum == $maxnum ) {
		break;
	}
}
?>
			</ul>
		</div>
	</div>
	<div id="roaster" class="unitBox">
		<div class="inner">
			<h2 class="topUnitTitle"><img src="assets/img/logo_roaster.png" alt="草千里珈琲焙煎所" style="max-width: 200px"></h2>
			<div class="alignCenter"><a href="https://www.kusasenricoffeeroastery.com/" class="button" target="_blank">Webサイト</a></div>
			<ul class="recentList paddingTop60 paddingBottom0">
				<li class="ani fadeIn"><img src="files/cofee01.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.2s"><img src="files/cofee02.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.4s"><img src="files/cofee03.jpg" alt=""></li>
			</ul>
		</div>
	</div>
	<div id="shop" class="unitBox">
		<div class="inner">
			<h2 class="topUnitTitle"><img src="assets/img/logo_shop.png" alt="山ノ駅物産館" style="max-width: 300px"></h2>
			<h3 class="paddingTop0">豊かな自然と歴史に育まれた、熊本・阿蘇の逸品を。</h3>
			<p>各地の伝統に根ざした商品を、店主の目利きにてセレクトしました。<br>郷土のお菓子、食品、酒、化粧品等、豊富な商品からお選びいただけます。</p>
			<ul class="recentList paddingTop60 paddingBottom0">
				<li class="ani fadeIn"><img src="files/yamanoeki01.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.2s"><img src="files/yamanoeki02.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.4s"><img src="files/yamanoeki03.jpg" alt=""></li>
			</ul>
		</div>
	</div>
	<div id="ice" class="unitBox">
		<div class="inner">
			<h2 class="topUnitTitle"><img src="assets/img/logo_ice.png" alt="ASOMILK ice cream shop" style="max-width: 230px"></h2>
			<h3>阿蘇の草と水で育てた牛の搾りたてミルクを味わう特製アイス。</h3>
			<p><a href="files/menu_ice.pdf" class="button" target="_blank">MENU</a></p>
			<ul class="recentList paddingTop60 paddingBottom0">
				<li class="ani fadeIn"><img src="files/nics01.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.2s"><img src="files/nics02.jpg" alt=""></li>
				<li class="ani fadeIn" ani-delay="0.4s"><img src="files/nics03.jpg" alt=""></li>
			</ul>
		</div>
	</div>
	<div id="parking" class="unitBox">
		<h2 class="topUnitTitle ani fadeIn">Access</h2>
		<div class="inner">
			<p><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d107218.93786399082!2d131.0078067!3d32.8825179!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3540d8c12c0783dd%3A0xc0ad780bce6717d2!2z44OL44Ol44O86I2J5Y2D6YeMKE5ldyBLdXNhc2Vucmkp!5e0!3m2!1sja!2sjp!4v1675765280028!5m2!1sja!2sjp" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></p>
			<h3 class="alignCenter">草千里有料駐車場について</h3>
			<p>当店を含む草千里の各施設へのお食事・お立寄・ご見学等のご来店には【<strong>自然公園財団</strong>】管理の草千里有料駐車場のご利用が必要となります。<br><strong>下記駐車料金がかかりますので何卒ご了承下さい。</strong></p>
			<div class="bottomLink alignCenter"><a href="https://www.npfj.or.jp/blanch-list/aso" target="_blank" class="button">駐車料金はこちら</a></div>
			<table class="dataTable fir">
				<tbody>
					<tr>
						<th>車種</th>
						<td>二輪車</td>
						<td>乗用車</td>
						<td>マイクロバス</td>
						<td>大型バス</td>
					</tr>
					<tr>
						<th>利用料金</th>
						<td>200円</td>
						<td>500円</td>
						<td>1,000円</td>
						<td>2,000円</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
<?php include_once("footer.php"); ?>
