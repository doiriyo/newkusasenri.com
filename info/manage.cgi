#!/usr/local/bin/perl

###############################################
#	新着情報cgi (2009.12.22)
#	create : H.Nishioka
###############################################

require './cgi-lib.pl';

$script = 'manage.cgi';
$base = './data';				#データ格納ディレクトリ
$colfile = "$base/col.txt";			#記事
$opfile = "$base/option.txt";
$cgi_lib'maxdata = 10000000;			#入力最大容量（byte）

open (IN,"$opfile") || &error("OPEN ERROR");	$opdata = <IN>;		close IN;
if (!$opdata) {
	$pass = &crypt('cgi');
	chmod(0666,$opfile);	open(OUT,">$opfile") || &error("OPEN ERROR");
	print OUT "$pass<>10<>300<>300";
	close OUT;
	chmod(0666,$colfile);
}

###　メイン処理　###
&ReadParse;
$mode = $in{'mode'};
$num = $in{'num'};

open (IN,"$opfile") || &error("OPEN ERROR");
($pass,$page,$max_w,$max_h) = split(/<>/,<IN>);
close IN;
if ($page == 0) {$page = 10;}

if ($mode eq 'dsp') {&dsp;}
elsif ($mode eq 'admin') {&admin;}
else {&main;}

&footer;
exit;

###

sub header {
	print "Content-type: text/html\n\n";
print <<EOL;
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" />
<title>おしらせ管理</title>
<meta name="copyright" content="(c) 2018 AsoTeleWorkCenter. All Rights Reserved." />
<meta http-equiv="Pragma" CONTENT="no-cache" />
</head>
<body style="width:100%;padding:0px;margin:0;">
EOL
}

sub footer {
print <<EOL;
</body>
</html>
EOL
}

###
sub main {
	&header;
	&list;
	print "<div style=\"padding:100px;text-align:center;\"><a href=\"./\">公開ページを開く</a></div>\n";
}

###
sub list {
	$back = $num - $page;
	$next = $num + $page;
	$m = -1;

	print "\t\t\t\t<ul class=\"recentList adminView\">\n";
	open (IN,"$colfile") || &error("OPEN ERROR");
	while (<IN>) {
		$m++;
		if ($m < $num || $next <= $m) {next;}
		($no,$date,$sub,$com,$url,$window,$pdf,$imgt) = split(/<>/);
		$com =~ s/<.*?>//g;
		$com =~ s/（/(/g;
		$com =~ s/）/)/g;

		use Encode;
		$com = Encode::encode_utf8(substr(Encode::decode_utf8($com), 0, 120))."...";

		$imgfile = "$base/$no.$imgt";
		if ($mode eq 'admin') {
			print "\t\t\t\t\t<li>\n";
			print "\t\t\t\t\t\t<input type=submit name=$no value=\"修正\"> $sub\n";
			print "\t\t\t\t\t</li>\n";
		}
	}
	close IN;
	print "\t\t\t\t</ul>\n";
}

###

sub dsp {

}


###
sub admin {
	&header;
	$inpass = $in{'pass'};
	if ($inpass eq '') {
		print "<table width=100%><tr><td><a href=\"$script\">[ログオフ]</a></td></tr></table>\n";
		print "<div align=\"center\"><h3>おしらせ情報配信</h3><br>パスワードを入力して下さい\n";
		print "<form action=\"$script\" method=\"POST\">\n";
		print "<input type=hidden name=mode value=\"admin\">\n";
		print "<input type=password size=10 maxlength=8 name=pass>\n";
		print "<input type=submit value=\" ログイン \"></form></div>\n";
		&footer;
		exit;
	}
	$mat = &decrypt($inpass,$pass);
	if (!$mat) {&error("パスワードが違います");}

	print "<table width=100% bgcolor=\"#eeeeee\"><tr><td>　<a href=\"$script\">[ログオフ]</a></td>\n";
	print "<td align=right><form action=\"$script\" method=POST>\n";
	print "<input type=hidden name=mode value=\"admin\">\n";
	print "<input type=hidden name=pass value=\"$inpass\">\n";
	print "<input type=submit value=\"新規\">\n";
	print "<input type=submit name=set value=\"基本設定\">\n";
	print "</td></form><td width=10></td></tr></table><br \/>\n";

	if ($in{'set'}) {&setup;} else {&edtin;}

}

###
sub edtin {
	if ($in{'newwrt'}) {&newwrt;}
	elsif ($in{'edtwrt'}) {&edtwrt;}
	elsif ($in{'delwrt'}) {&delwrt;}

	&in_form;
	print "<div style=\"padding:30px 0;\">修正、削除する場合は[修正]をクリックして下さい。</div>\n";
	print "<form action=\"$script\" method=\"POST\">\n";
	print "<input type=hidden name=mode value=\"admin\">\n";
	print "<input type=hidden name=pass value=\"$inpass\">\n";
	print "<input type=hidden name=edt value=\"1\">\n";
	print "<input type=hidden name=num value=\"$num\">\n";
	&list;
	print "</form>\n";

	print "<table width=100%><tr>";
	if (0 <= $back) {
		print "<td width=50><form action=\"$script\" method=POST>\n";
		print "<input type=hidden name=mode value=\"admin\">\n";
		print "<input type=hidden name=pass value=\"$inpass\">\n";
		print "<input type=hidden name=num value=\"$back\">\n";
		print "<input type=submit value=\"前へ\"></td></form>\n";
	}
	print "<td width=100 align=center>（全",$m+1,"件）</td>\n";
	if ($next <= $m) {
		print "<td><form action=\"$script\" method=POST>\n";
		print "<input type=hidden name=mode value=\"admin\">\n";
		print "<input type=hidden name=pass value=\"$inpass\">\n";
		print "<input type=hidden name=num value=\"$next\">\n";
		print "<input type=submit value=\"次へ\"></td></form>\n";
	}
	print "<td></td></tr></table>\n";
}

###
sub in_form {
	print "<form action=\"$script\" method=POST enctype=\"multipart/form-data\">\n";
	print "<input type=hidden name=mode value=\"admin\">\n";
	print "<input type=hidden name=pass value=\"$inpass\">\n";
	if ($in{'edt'}) {
		open (IN,"$colfile") || &error("OPEN ERROR");
		while (<IN>) {
			($no,$date,$sub,$com,$url,$window,$typep,$imgt,$imgw,$imgh,$imgb) = split(/<>/);
			if ($in{$no}) {last;}
		}
		close IN;
		print "<input type=hidden name=no value=\"$no\">\n";
		print "<input type=hidden name=num value=\"$num\">\n";
		$com =~ s/<br>/\r/g;
	} else {
		$sub=$com=$url=$typep=$imgt='';
	}
	print "<table width=100% bgcolor=\"#f3f3f3\" cellspacing=10><tr><td><table cellspacing=5 cellpadding=5>\n";
	print "<tr><td width=50 valign=top>題名</td><td><input type=text size=50 name=sub value=\"$sub\"><br>　</td></tr>\n";
	print "<tr><td valign=top>内容</td><td><textarea cols=60 rows=20 name=com>$com</textarea><br>\n";
#	print "※htmlタグ使用可能です。（装飾：font-1～font-6、太字：strong、色：textred、textred2、textgreen2、textblue2、textorange、textpink、textpurple）";
	print "<br>　</td></tr>\n";

	if ($imgt) {
		$imgfile = "$base/$no.$imgt";
		$imgsrc = "<img src=\"$imgfile\" width=$imgw height=$imgh border=0 hspace=8 align=left>";
		print "<tr><td valign=top>画像</td><td><a href=\"$imgfile\" target=\"_blank\">$imgsrc</a>←現在の画像<br clear=left><input type=file size=70 name=img><br>　</td></tr>"; 

	}else{	print "<tr><td valign=top>画像</td><td><input type=file size=70 name=img><br>　</td></tr>\n";}



	if ($typep eq '') {
		print "<tr><td valign=top>PDF</td><td><input type=file size=70 name=pdf>\n";
		print "<p>※PDFを登録するとPDFが直接開きます（別画面リンク）</p></td></tr>\n";
	} else {
		$pdf = "$base/$no.$typep";
		print "<tr><td valign=top>PDF</td><td><input type=file size=70 name=pdf>\n";
		print "<p><a href=\"$pdf\" target=\"_blank\">[ 現在登録されているPDFファイルを開く ]</a><br>\n";
		print "※PDFを登録するとPDFが直接開きます（別画面リンク）</p></td></tr>\n";
	}	



	if ($url eq '') {
		print "<tr><td valign=top>URL</td><td><input type=text size=50 name=url></td></tr>";
	} else {
		print "<tr><td valign=top>URL</td><td><input type=text size=50 name=url value=\"$url\"></td></tr>\n";
	}
	if ($window eq '0') {
		print "<tr><td></td><td><input type=radio name=window value=\"0\" checked=checked>別画面リンク　　<input type=radio name=window value=\"1\">同一画面リンク</td></tr>\n";
	} elsif($window eq '1') {
		print "<tr><td></td><td><input type=radio name=window value=\"0\">別画面リンク　　<input type=radio name=window value=\"1\" checked=checked>同一画面リンク</td></tr>\n";
	} else {
		print "<tr><td></td><td><input type=radio name=window value=\"0\" checked=checked>別画面リンク　　<input type=radio name=window value=\"1\">同一画面リンク</td></tr>\n";
	}	
	print "<tr><td></td><td>※URLにアドレスを入力するとURLが直接開きます。</td></tr>\n";
	print "<tr><td></td><td align=center>\n";
	if ($in{'edt'}) {
		print "<br><input type=submit name=edtwrt value=\"修正確定\">\n";
		print "　　　　　　<input type=submit name=delwrt value=\"この記事を削除\">\n";
	} else {print "<br><input type=submit name=newwrt value=\"新規登録\">";}
	print "</td></tr></table></td></tr></table></form>\n";
}

###
sub newwrt {
	&in_chk;
	($sec,$min,$hour,$mday,$mon,$year) = localtime;
	$date = sprintf("%4d.%02d.%02d",$year+1900,++$mon,$mday);

	open (IN,"$colfile") || &error("OPEN ERROR");		@new = <IN>;		close IN;
	($no) = split(/<>/,$new[0]);
	$no++;
	&img("$base/$no",'img');
	&pdf("$base/$no",'pdf');
	unshift(@new,"$no<>$date<>$in{'sub'}<>$in{'com'}<>$in{'url'}<>$in{'window'}<>$typep<>$type<>$width<>$height<>$big<>\n");
	open (OUT,">$colfile") || &error("OPEN ERROR");		print OUT @new;		close OUT;
}

###
sub in_chk {
	if (!$in{'sub'}) {&error("題名を入力して下さい");}
#	if (!$in{'com'}) {&error("内容を入力して下さい");}
	$in{'com'} =~ s/\r\n|\r|\n/<br>/g;
}

###
sub edtwrt {
	&in_chk;
	&img("$base/$in{'no'}",'img');
	&pdf("$base/$in{'no'}",'pdf');
	@new = ();
	open (IN,"$colfile") || &error("OPEN ERROR");
	while (<IN>) {
		($no,$date,$sub,$com,$url,$window,$pdft,$imgt,$imgw,$imgh,$imgb) = split(/<>/);
		if ($no eq $in{'no'}) {
			if ($type) {$imgt = $type; $imgw = $width; $imgh = $height; $imgb = $big;}
			if ($typep) {$pdft = $typep;}
			push(@new,"$no<>$date<>$in{'sub'}<>$in{'com'}<>$in{'url'}<>$in{'window'}<>$pdft<>$imgt<>$imgw<>$imgh<>$imgb<>\n");
		} else {push(@new,$_);}
	}
	close IN;
	open (OUT,">$colfile") || &error("OPEN ERROR");		print OUT @new;		close OUT;
}

###
sub delwrt {
	@new = ();
	open (IN,"$colfile") || &error("OPEN ERROR");
	while (<IN>) {
		($no,$date,$sub,$com,$url,$window,$typep,$imgt) = split(/<>/);
		if ($no eq $in{'no'}) {
			if ($imgt) {unlink "$base/$no.$imgt";}
			if ($typep) {unlink "$base/$no.$typep";}
		} else {push(@new,$_);}
	}
	close IN;
	open (OUT,">$colfile") || &error("OPEN ERROR");		print OUT @new;		close OUT;
}

###
sub setup {
	if ($in{'wrt'}) {
		if ($in{'newpass'} ne '') {$pass = &crypt($in{'newpass'});}
		$page = $in{'page'};
		$max_w = $in{'max_w'};
		$max_h = $in{'max_h'};

		open (OUT,">$opfile") || &error("OPEN ERROR");
		print OUT "$pass<>$page<>$max_w<>$max_h";
		close OUT;
	}
	print "下記に入力後、「設定する」を押して下さい。\n";
	print "<form action=\"$script\" method=POST enctype=\"multipart/form-data\">\n";
	print "<input type=hidden name=mode value=\"admin\">\n";
	print "<input type=hidden name=pass value=\"$inpass\">\n";
	print "<input type=hidden name=set value=\"1\">\n";
	print "<table width=100% bgcolor=\"#dddddd\" cellspacing=10><tr><td><table cellspacing=10 cellpadding=0>\n";
	print "<tr><td width=40%><b>一覧表\示件数</b></td><td width=60%><input type=text size=3 name=page value=\"$page\" style=\"text-align:right; ime-mode:disabled;\">件/ページ</td></tr>\n";
	print "<tr><td><b>画像表\示サイズ</b></td><td>横max<input type=text size=4 name=max_w value=\"$max_w\" style=\"text-align:right; ime-mode:disabled;\">px　　縦max<input type=text size=4 name=max_h value=\"$max_h\" style=\"text-align:right; ime-mode:disabled;\">px</td></tr>\n";
	print "<tr><td><b>パスワード変更</b></td><td><input type=password size=10 maxlength=8 name=newpass> （英数8文字以内）<br>※変更する場合新しいパスワードを入力します。</td></tr>\n";
	print "</table></td></tr></table>\n";
	print "<br><div align=\"center\"><input type=submit name=wrt value=\"設定する\"></div></form>\n";
}

###
sub img {
	$type=$width=$height=$big=$mac='';
	$imgdata = $in{"$_[1]"};
	if (!$imgdata) {return;}

	foreach (@in) {
		if (/$_[1]/ and /Content-Type:(.+)/i) {
			if ($1 =~ /image\/.*jpeg/i) {$type = 'jpg';}
			elsif ($1 =~ /image\/gif/i) {$type = 'gif';}
			elsif ($1 =~ /image\/.*png/i) {$type = 'png';}
		}
		if (/application\/x-macbinary/i) {$mac = 1;}
	}
	if (!$type) {&error("このファイルはアップロードできません");}

	if ($mac) {
		$leng = substr($imgdata,83,4);
		$leng = unpack("%N",$leng);
		$imgdata = substr($imgdata,128,$leng);
	}
	$img_file = "$_[0].$type";
	open (IMG,">$img_file") || &error("$img_fileファイルを作成できません");
	binmode IMG;
	print IMG $imgdata;
	close IMG;
	chmod (0666,$img_file);

	($t,$width,$height) = &getImageSize("$img_file");
	if (!$width || !$height) {&error("ファイルを認識できません");}

	$big = 0;
	if ($max_w && $max_w < $width) {$rate_w = $max_w / $width; $big = 1;} else {$rate_w = 1;}
	if ($max_h && $max_h < $height) {$rate_h = $max_h / $height; $big = 1;} else {$rate_h = 1;}
	if ($big) {
		if ($rate_w < $rate_h) {$rate = $rate_w;} else {$rate = $rate_h;}
		$width = int($width * $rate);
		$height = int($height * $rate);
	}
}

sub pdf {
	$pdfdata = $in{"$_[1]"};
	if (!$pdfdata) {return;}

	if ($pdfdata eq '') {
		$typep = '';
	} else {
		$typep = 'pdf';
	}

	$pdf_file = "$_[0].$typep";
	open (OUT,">$pdf_file") || &error("$pdf_fileファイルを作成できません");
	print OUT $pdfdata;
	close OUT;
	chmod (0666,$pdf_file);
}


#=========================================
# Get Image Pixel Size.（出典：stdio-902）
#=========================================
sub getImageSize {
	local($file_name) = @_;
	local($head);

	return if (!open IMG, $file_name);
	binmode IMG;
	read IMG, $head, 8;
	if ($head eq "\x89\x50\x4e\x47\x0d\x0a\x1a\x0a") {
		local($width, $height);
		if (read(IMG, $head, 4) != 4 || read(IMG, $head, 4) != 4 || $head ne 'IHDR') {
			close IMG;
			return "PNG", 0;
		}
		read IMG, $head, 8;
		close IMG;
		$width = unpack "N", substr($head, 0, 4);
		$height = unpack "N", substr($head, 4, 4);
		return "PNG", $width, $height;
	}
	$head = substr $head, 0, 3;
	if ($head eq "\x47\x49\x46") {
		local($head, $width, $height);
		seek IMG, 6, 0;
		read IMG, $head, 4;
		close IMG;
		($width, $height) = unpack "vv", $head;
		return "GIF", $width, $height;
	}
	$head = substr $head, 0, 2;
	if ($head eq "\xff\xd8") {
		local($head, $width, $height, $w1, $w2, $h1, $h2, $l1, $l2, $length);
		seek IMG, 2, 0;
		while (read IMG, $head, 1) {
			last if ($head eq "");
			if ($head eq "\xff") {
				$head = getc IMG;
				if ($head =~ /^[\xc0-\xc3\xc5-\xcf]$/) {
					seek IMG, 3, 1;
					last if (read(IMG, $head, 4) != 4);
					close IMG;
					($h1, $h2, $w1, $w2) = unpack "C4", $head;
					$height = $h1 * 256 + $h2;
					$width  = $w1 * 256 + $w2;
					return "JPG", $width, $height;
				} elsif ($head eq "\xd9" || $head eq "\xda") {
					last;
				} else {
					last if (read(IMG, $head, 2) != 2);
					($l1, $l2) = unpack "CC", $head;
					$length = $l1 * 256 + $l2;
					seek IMG, $length - 2, 1;
				}
			}
		}
		close IMG;
		return "JPG", 0;
	}
	return 0;
}

###
sub crypt {
	@salt = ('a' .. 'z','A' .. 'Z','0' .. '9');
	srand;
	$salt = "$salt[int(rand($#salt))]$salt[int(rand($#salt))]";
	return crypt($_[0],$salt);
}

###
sub decrypt {
	$salt = $_[1] =~ /^\$1\$(.*)\$/ && $1 || substr($_[1],0,2);
	if (crypt($_[0],$salt) eq $_[1] || crypt($_[0],'$1$' . $salt) eq $_[1]) {return 1;}
	return 0;
}

###
sub error {
	if (!$head) {&header;}
	print "<br><br><br><br><h3>ERROR !!</h3><font color=red><b>$_[0]</b></font>\n";
	&footer;
	exit;
}

###
sub ceil {
  my $num = shift;
  my $val = 0;
 
  $val = 1 if($num > 0 and $num != int($num));
  return int($num + $val);
}
