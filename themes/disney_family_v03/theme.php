<?

///////////////////////////////////////////////////////////////////////////
///							-=PoWa_Alu-V=-								///
///																		///
///		Theme graphique du Clan -=[PoWa]=- http://www.cs-powa.fr.st		///
///		Realiser le 03/07/2003 by *CoBr@60* (cobra60@ifrance.com)		///
///																		///
///////////////////////////////////////////////////////////////////////////

$titletheme = 'disney_family_v03';

function top() {
	global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked, $nuked, $user, $op, $titletheme;

echo"	<html><head>
		<meta name=\"keywords\" lang=\"fr\" content=\"$nuked[keyword]\">
		<meta name=\"Description\" content=\"$nuked[description]\">
		";

echo"	<title>$nuked[name] :: $nuked[slogan] ::</title>
		";

echo"	<meta http-equiv=\"content-style-type\" content=\"text/css\">
		<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/$titletheme/style.css\">
		";

echo"	</head>
		<body bgcolor=\"333333\" text=\"000000\" link=\"1B5472\" topmargin=\"0\">
		";

$nb=nbvisiteur();
if($nb[0]>1){$s0="s";}
if($nb[1]>1){$s1="s";}
if($nb[2]>1){$s2="s";}


echo"	<center><table width=\"960\"  cellpadding=\"0\" cellspacing=\"0\" border=\"0\">
		<tr><td width=\"960\"><a href=\"http://team-df.org\"><img border=\"0\" src=\"themes/$titletheme/images/banniere.jpg\" alt=\"[*DF*] Team | Team D!&#x24;nEy FaMiLy !!\"></a></td></tr></table>
	
		<table width=\"960\" cellpadding=\"0\" bgcolor=\"333333\" cellspacing=\"0\" border=\"0\">
		<tr valign=\"top\">
		<td width=\"180\" background=\"themes/$titletheme/images/menu_f.gif\" valign=\"top\">
		";

get_blok('gauche');
echo"	</td><td><img src=\"themes/$titletheme/images/pixel.gif\" width=\"15\" height=\"1\" border=\"0\" alt=\"\"></td><td width=\"100%\">
		";

if($op==index){get_blok('centre');}
}


function footer() {
	global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked, $titletheme;

echo"	</td><td><img src=\"themes/$titletheme/images/pixel.gif\" width=\"15\" height=\"1\" border=\"0\" alt=\"\"></td>
		<td valign=\"top\" width=\"180\" background=\"themes/$titletheme/images/menu_f.gif\">\n";
get_blok('droite');

echo"	</td></tr></table>
		<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" bgcolor=\"333333\" width=\"960\">
		<tr><td width=\"550\" background=\"themes/$titletheme/images/footer.jpg\" height=\"142\"></td></tr></table>
		<center><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" bgcolor=\"333333\" width=\"960\">
		<tr><td width=\"960\" background=\"themes/$titletheme/images/footer2.jpg\" height=\"80\">
		<center><a href=\"index.php\"><img src=\"themes/$titletheme/images/banniere_bas.jpg\" width=\"468\" height=\"60\" border=\"0\" alt=\"* St P0oL * FaN !!!\"></a></td>
		</tr></table>";
	
echo"Powered By <a href=\"mailto:donald_duck@team-df.org\">Donald_Duck</a>	& Design By <a href=\"mailto:spacetouf92@hotmail.com\">SpACet0uF</a>
		<br><center><a href=\"http://team-df.org\">$nuked[footmessage]</a><br/>";

echo"	</td>
        </tr><tr>
        </tr></table>
		<br>";
}


function news($data) {
	global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $titletheme;

echo "	<br><br><center><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"550\">
		<tr><td width=\"40\"><img border=\"0\" src=\"themes/$titletheme/images/new_hg2.jpg\" width=\"40\"></td>
		<td width=\"100\"><img width=\"100\" height=\"40\" src=\"themes/$titletheme/images/new_hg1.jpg\"></td>
		<td width=\"370\" background=\"themes/$titletheme/images/new_he.jpg\" height=\"40\"><center><font color=\"#FFFFFF\"><b>.:: $data[titre] ::.</b></font><center></td>
		<td width=\"100\"><img width=\"100\" height=\"40\" src=\"themes/$titletheme/images/new_hd1.jpg\"></td>
		<td width=\"40\"><img border=\"0\" src=\"themes/$titletheme/images/new_hd2.jpg\" width=\"40\"></td></tr></table>

		<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"550\">
		<tr><td width=\"5\" background=\"themes/$titletheme/images/new_eg.jpg\"></td>
		<td width=\"550\" background=\"themes/$titletheme/images/new_e.jpg\"><br><center>$data[image]<br>$data[texte]<br>
		<br>.:: Post&#xE9;e Par <a href=index.php?file=Members&op=detail&autor=$data[auteur]>$data[auteur]</a> le $data[date] &#xE0; $data[heure]::.<br><br></td>
		<td width=\"5\" background=\"themes/$titletheme/images/new_ed.jpg\"></td></tr></table>
	
		<table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"550\">
		<tr><td width=\"40\"><img border=\"0\" src=\"themes/$titletheme/images/new_bg.jpg\" width=\"40\"></td>
		<td width=\"470\" background=\"themes/$titletheme/images/new_be.jpg\" height=\"20\">
		<center>-  $data[nb_comment] <a href=\"index.php?file=News&op=index_comment&news_id=$data[id]\">Commentaires</a> sur la new - $data[printpage] $data[friend]</font></center></td>
		<td width=\"40\"><img border=\"0\" src=\"themes/$titletheme/images/new_bd.jpg\" width=\"40\"></td></tr></table>
		<br>";
}


function block_gauche($block) {
	global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $titletheme;

echo"	<br><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"180\">
		<tr><td width=\"30\"><img src=\"themes/$titletheme/images/menu_hg.gif\" width=\"30\" height=\"30\"></td>
		<td width=\"120\" height=\"30\" valign=\"center\" background=\"themes/$titletheme/images/menu_he.gif\">
		<center><font color=\"white\"><b>$block[titre]</b></font></CENTER></td>
		<td width=\"30\"><img src=\"themes/$titletheme/images/menu_hd.gif\" width=\"30\" height=\"30\"></td></tr></table>

		<br><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"180\">
		<tr><td width=\"24\"></td>
		<td width=\"150\"><font color=\"#383F01\"><center>$block[content]</CENTER></td>
		<td width=\"24\"></td></tr></table>
		";
}


function block_droite($block) {
	global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $titletheme;

echo"	<br><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"180\">
		<tr><td width=\"30\"><img src=\"themes/$titletheme/images/menu_hg.gif\" width=\"30\" height=\"30\"></td>
		<td width=\"120\" height=\"30\" valign=\"center\" background=\"themes/$titletheme/images/menu_he.gif\">
		<center><font color=\"white\"><b>$block[titre]</b></font></CENTER></td>
		<td width=\"30\"><img src=\"themes/$titletheme/images/menu_hd.gif\" width=\"30\" height=\"30\"></td></tr></table>
		
		<br><table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"180\">
		<tr><td width=\"24\"></td>
		<td width=\"150\"><center>$block[content]</CENTER></td>
		<td width=\"24\"></td></tr></table>
		";
}

function block_centre($block)
{
global $bgcolor1, $bgcolor2,$bgcolor3, $titletheme;
echo "<table width=\"100%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"1\" bgcolor=\"$bgcolor3\">
<tr><td><table width=\"100%\" align=\"center\" border=\"0\" cellspacing=\"1\" cellpadding=\"8\" background=\"themes/$titletheme/images/admin.jpg\" bgcolor=\"$bgcolor2\"><tr><td><b>$block[titre]<br.></b>
$block[content]</td></tr></table></td></tr></table><br.>";}

function OpenTable() {
    global $bgcolor1, $bgcolor2;

echo"	<br><table width=\"100%\" border=\"1\" cellspacing=\"1\" cellpadding=\"2\" bgcolor=\"$bgcolor3\"><tr><td>";
echo"	<table width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"8\" background=\"themes/$titletheme/images/admin.jpg\"><tr><td>";
}

function CloseTable() {
echo"	</td></tr></table></td></tr></table>";
}

///////////////////////////////////////////////////////////////////////////
///							-=PoWa_Alu-V=-								///
///																		///
///		Theme graphique du Clan -=[PoWa]=- http://www.cs-powa.fr.st		///
///		Realiser le 03/07/2003 by *CoBr@60* (cobra60@ifrance.com)		///
///																		///
///////////////////////////////////////////////////////////////////////////

?>
