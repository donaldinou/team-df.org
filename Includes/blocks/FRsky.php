<?PHP

extract($_GET);

echo"<meta http-equiv=\"refresh\" content=\"" . $t . "\"> ";
if($code1 != "")
{
	$code1 = urldecode(stripslashes($code1));
	$a = 1;
}
if($code2 != "")
{
	$code2 = urldecode(stripslashes($code2));
	$b = 1;
}
if($code3 != "")
{
	$code3 = urldecode(stripslashes($code3));
	$c = 1;
}
if($code4 != "")
{
	$code4 = urldecode(stripslashes($code4));
	$d = 1;
}
if($code5 != "")
{
	$code5 = urldecode(stripslashes($code5));
	$e = 1;
}
$rmax = $a + $b + $c + $d + $e;

$r = rand(1,$rmax);

if ($active == 1 || $active == 2) //blocks centres
{
	echo"	<body style=\"background-color: transparent; margin-left: auto; margin-right: auto; margin-down: auto; margin-top: auto;\">\n"
			."	<table border=\"0\" width=\"100%\">\n"
				."	<tr>\n"
					."	<td>\n"
						."	<div align=\"center\">\n";

							if($r==1)
							{
								echo"	" . $code1 . "\n";
							}
							elseif($r==2)
							{
								echo"	" . $code2 . "\n";
							}
							elseif($r==3)
							{
								echo"	" . $code3 . "\n";
							}
							elseif($r==4)
							{
								echo"	" . $code4 . "\n";
							}
							else
							{
								echo"	" . $code5 . "\n";
							}
		
					echo"	</div>\n"
					."	</td>\n"
				."	</tr>\n"
			."	</table>\n"
		."	</body>\n";
}
?>