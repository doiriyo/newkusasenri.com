	<footer id="footer">
		<div class="inner">
			<nav id="footerMenu">
				<ul class="siteMap">
					<li class="home"><a href="<?php echo $root_path ?>">ホーム</a></li>
					<li><a href="<?php echo $root_path ?>#buono">草千里食堂</a></li>
					<li><a href="<?php echo $root_path ?>#roaster">草千里珈琲焙煎所</a></li>
					<li><a href="<?php echo $root_path ?>#shop">山ノ駅物産館</a></li>
					<li><a href="<?php echo $root_path ?>#ice">ice cream shop</a></li>
					<li><a href="<?php echo $root_path ?>info/">Information</a></li>
				</ul>
			</nav>
			<div id="footerData">
				<div class="contactUnit">
					<div class="halfBox">
<?php
$filePath = 'https://www.newkusasenri.com/info/data/col.txt';
$content = file_get_contents($filePath);
$updates = explode("\n", $content);
$updates = array_reverse($updates);
$itemNum = 0;

$store1 = "";
$store2 = "";
$store3 = "";

foreach ($updates as $item) {
	$array = preg_split("/<>/", $item );
	$no = substr($array[0], 0);

	if ( $no < 5 ) {
		continue;
	} elseif ( $no > 7 ) {
		break;
	}

	$date = substr($array[1], 0);
	$sub = substr($array[2], 0);
	//$com = strip_tags(substr($array[3], 0));
	$com = substr($array[3], 0);
	mb_internal_encoding("utf-8");

	$url = substr($array[4], 0);
	$window = substr($array[5], 0);
	$pdf = substr($array[6], 0);
	$imgt = substr($array[7], 0);
	$imgfile = "./info/data/".$no.".".$imgt."";

	if ( $no == 5 ) {
		$store1 .= "\t\t\t\t\t\t\t<dt>".$sub."</dt>\n";
		$store1 .= "\t\t\t\t\t\t\t<dd>".$com."</dd>\n";
	} elseif( $no == 6 ) {
		$store2 .= "\t\t\t\t\t\t\t<dt>".$sub."</dt>\n";
		$store2 .= "\t\t\t\t\t\t\t<dd>".$com."</dd>\n";
	} elseif( $no == 7 ) {
		$store3 .= "\t\t\t\t\t\t\t<dt>".$sub."</dt>\n";
		$store3 .= "\t\t\t\t\t\t\t<dd>".$com."</dd>\n";
	}
}
?>
						<h4>1F</h4>
						<dl>
<?php echo $store1 ?>
<?php echo $store2 ?>
						</dl>
						<p>TEL 0967-34-0011 / FAX 0967-34-2400<br><a href="mailto:k.coffee@newkusasenri.com">k.coffee@newkusasenri.com</a></p>
					</div>
					<div class="halfBox">
						<h4>2F</h4>
						<dl>
<?php echo $store3 ?>
						</dl>
						<p>TEL 0967-34-0131 / FAX 0967-34-2180<br><a href="mailto:info@newkusasenri.com">info@newkusasenri.com</a></p>
					</div>
				</div>
				<div id="footerIndex">
					<div class="siteMapHome"><a href="<?php echo $root_path ?>">有限会社 ニュー草千里</a></div>
					<p>店休日：不定休</p>
					<address>〒869-2231 熊本県阿蘇市永草2391-15<br><a href="https://goo.gl/maps/nM7SM2TVwVtHGPCW7" target="_blank">Googleマップ</a></address>
				</div><!-- #footerIndex -->
			</div>
		</div><!-- .inner -->
	</footer><!-- #footer -->
	<div class="pageTop"><a href="#top" title="ページの先頭へ"></a></div>
	<div id="copyright">COPYRIGHTS &copy; 2022 NEW KUSASENRI. ALL RIGHTS RESERVED.</div>
</div><!-- #wrapper -->
</body>
</html>