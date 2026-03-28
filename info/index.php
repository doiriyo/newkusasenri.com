<?php
$entrynum = "";
if(isset($_GET['no'])) {
	$entrynum = $_GET['no'];
} else {
	$entrynum = 0;
}
if ($entrynum) {
	$filePath = 'data/col.txt';
	$content = file_get_contents($filePath);
	$updates = explode("\n", $content);
	$itemNum = 0;
	foreach ($updates as $item) {
		$array = preg_split("/<>/", $item );
		$number = substr($array[0], 0);
		$title = substr($array[2], 0);
		if ( $entrynum == $number ) {
			break;
		}
	}
	$page_title = $title;
} else {
	$page_title = "おしらせ";
	/*
	$filePath0 = 'data/option.txt';
	$option = file_get_contents($filePath0);
	$option = explode("<>", $option);
	$entNum = $option[1];
	$filePath = 'data/col.txt';
	$content = file_get_contents($filePath);
	$updates = explode("\n", $content);
	*/
}
$root_path = "../";
include_once($root_path."header.php");
?>
	<div id="info" class="unitBox">
		<div class="pageHeader ani fadeIn">
<?php
if ($entrynum) {
	echo "\t\t\t<div class=\"pageTitle ani fadeIn\">Information</div>\n";
} else {
	echo "\t\t\t<h1 class=\"ani fadeIn\">Information</h1>\n";
}
?>
		</div>
		<div class="inner ani fadeIn" ani-delay="0.5s">
<?php

if (isset($_GET['num'])) {
	$num = $_GET['num'];
} else {
	$num = "0";
}

if(isset($_GET['no'])) {

	$filePath = './data/col.txt';
	$content = file_get_contents($filePath);
	$updates = explode("\n", $content);
	$itemNum = 0;


	function url2link($body, $link_title = null) {
	    $pattern = '/(href=")?https?:\/\/[-_.!~*\'()a-zA-Z0-9;\/?:@&=+$,%#]+/';
	    $body = preg_replace_callback($pattern, function($matches) use ($link_title) {
	        // 既にリンクの場合や Markdown style link の場合はそのまま
	        if (isset($matches[1])) return $matches[0];
	        $link_title = $link_title ?: $matches[0];
	        return "<a href=\"{$matches[0]}\" target=\"_blank\">$link_title</a>";
	    }, $body);
	    return $body;
	}

	foreach ($updates as $item) {
		$array = preg_split("/<>/", $item );
		$no = substr($array[0], 0);
		$date = substr($array[1], 0);
		$sub = substr($array[2], 0);
		$com = substr($array[3], 0);
		$com = url2link($com);
		$url = substr($array[4], 0);
		$window = substr($array[5], 0);
		$pdf = substr($array[6], 0);
		$imgt = substr($array[7], 0);
		$imgfile = "./data/".$no.".".$imgt."";
		$imgw = substr($array[8], 0);
		$imgh = substr($array[9], 0);
		$imgb = substr($array[10], 0);
		if ($no == $_GET['no']) {break;}
	}

	echo "\t\t\t<div class=\"infoDetail\">\n";
	echo "\t\t\t\t<h1>".$sub."</h1>\n";
	echo "\t\t\t\t<div class=\"infoDate\">".$date."</div>\n";
	echo "\t\t\t\t<div class=\"infoContent\">\n";
	if ($imgt) {
		$imgsrc = "<img src=\"".$imgfile."\" width=".$imgw." height=".$imgh." class=\"photoFrame\">";
		if ($imgb) {
			echo "\t\t\t\t\t<div class=\"imgRight\"><a href=\"".$imgfile."\" rel=\"lightbox\" title=\"".$sub."\" target=\"_blank\">".$imgsrc."</a></div>";
		} else {
			echo "\t\t\t\t\t<div class=\"imgRight\">".$imgsrc."</div>";
		}
	}
	echo "\n\t\t\t\t\t";
	echo $com;
	echo "\t\t\t\t\t<div class=\"clr\"></div>\n";
	echo "\t\t\t\t</div>\n";

	if ($num) {
		echo "\t\t\t\t<div class=\"btnGotoList\"><a href=\"./?num=".$num."\" class=\"button\">to LIST</a></div>\n";
	} else {
		echo "\t\t\t\t<div class=\"btnGotoList\"><a href=\"./\" class=\"button\">to LIST</a></div>\n";
	}
	echo "\t\t\t</div>";

} else {
	echo "\t\t\t<ul class=\"recentList\">\n";
	$filePath0 = './data/option.txt';
	$option = file_get_contents($filePath0);
	$config = preg_split("/<>/", $option);
	$page = $config[1];

	$back = $num - $page;
	$next = $num + $page;
	$m = -1;


	$filePath = './data/col.txt';
	$content = file_get_contents($filePath);
	$updates = explode("\n", $content);
	$itemNum = 0;
	foreach ($updates as $item) {


		$m++;
		if ($m < $num || $next <= $m) {continue;}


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
		$com = strip_tags(substr($array[3], 0));
		mb_internal_encoding("UTF-8");
		$com = mb_substr($com, 0, 60);
		if (mb_strlen($com) > 59 ) {
			$com = $com.'...';
		}
		$url = substr($array[4], 0);
		$window = substr($array[5], 0);
		$pdf = substr($array[6], 0);
		$imgt = substr($array[7], 0);
		$imgfile = "./data/".$no.".".$imgt."";
		$delayTime = 0.3*$itemNum;
#		echo "\t\t\t\t<li class=\"item ani fadeInUp\" ani-delay=\"".$delayTime."s\">\n";
		echo "\t\t\t\t<li class=\"item ani fadeInUp\">\n";
		if ($url == '') {
			if ($pdf == '') {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./?mode=dsp&no=".$no."&num=".$num."\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./?mode=dsp&no=".$no."&num=".$num."\" style=\"background-image:url(".$imgfile.")\"></a></div>\n";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"./?mode=dsp&no=".$no."&num=".$num."\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";
			}else {
				if ($imgt == '') {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./data/".$no.".pdf\" target=\"_blank\"></a></div>\n";
				} else {
#					echo "\t\t\t\t\t<div class=\"itemImg\"><a href=\"./data/".$no.".pdf\" target=\"_blank\" style=\"background-image:url(".$imgfile.")\"></a></div>";
				}
				echo "\t\t\t\t\t<div class=\"upDate\">".$date."</div>\n";
				echo "\t\t\t\t\t<h3><a href=\"./data/".$no.".pdf\" target=\"_blank\">".$sub."</a></h3>\n";
				echo "\t\t\t\t\t<div class=\"itemTxt\">".$com."</div>\n";

			}
		}else {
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
	}
	echo "\t\t\t</ul>\n";

	echo "\t\t\t<div class=\"listBottom\" width=\"100%\" style=\"clear:both;margin-top:30px;text-align:center;line-height:2em;\">";

	if (0 <= $back) {
		echo "<a href=\"./?num=".$back."\">古</a>　";
	}
	//固定表示のメニューを「-3」で排除
	$all = $m-6;
	$nation = floor($all/$page);

	for ($na = 0; $na < $nation; $na++) {
		$nam = $na+1;
		$nap = $na*$page;
		if ( $num == $nap ) {
			echo "<span>".$nam."</span> ";
		} elseif( !$num && ($na == 0) ) {
			echo "<span>".$nam."</span> ";
		} else {
			echo "<a href=\"./?num=".$nap."\" class=\"pageNation\">".$nam."</a> ";
		}
	}
	echo "<span class=\"allnum\">（全 ".$all." 件）</span>";

	if ($next < $m) {echo "<a href=\"./?num=".$next."\">新</a>";}

	echo "</div>\n";
}
?>
		</div>
	</div>
<?php include_once($root_path."footer.php"); ?>
