<?
$titletheme = 'disney_family_v04';
$bg="background=\"themes/$titletheme/images/";
$table="<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">";
function top()
{
global $nuked, $op, $bg, $table, $titletheme;

echo "
<html>
<head><style>
BODY      
{ 	
	scrollbar-face-color: #FFFFFF; 
	scrollbar-shadow-color: #000000; 
	scrollbar-highlight-color: #000000; 
	scrollbar-3dlight-color: #666666; 
	scrollbar-darkshadow-color: #FFFFFF; 
	scrollbar-track-color: #333333; 
}
</style>
<meta name=\"keywords\" lang=\"fr\" content=\"$nuked[keywords]\">
<meta name=\"description\" content=\"$nuked[description]\">
<title>$nuked[name] :: $nuked[slogan] ::</title>
<meta http-equiv=\"content-style-type\" content=\"text/css\">
<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/$titletheme/style.css\">
</head>
<body>
<table width=\"960\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\" align=\"center\">
<tr><td width=\"76\" height=\"100%\" ".$bg."cg.png\"></td>
<td width=\"809\">
".$table."
<tr><td width=\"809\" height=\"208\" ".$bg."header.png\"></td></tr>
<tr><td width=\"809\">
".$table."
<tr><td width=\"182\" valign=\"top\" bgcolor=\"#131212\">";
get_blok('gauche');
echo "
</td><td width=\"445\" valign=\"top\" bgcolor=\"#131212\">";
if($op==index && $file != "Forum"){get_blok('centre');}
else if($req==index && $file != "Forum"){get_blok('centre');}
}
function footer()
{
global $nuked, $op, $bg;
			if ($op == "index" && $file != "Admin" && $page != "admin")
{ 
get_blok('bas'); 
}
echo "
</td><td width=\"182\" valign=\"top\" bgcolor=\"#131212\">";
get_blok('droite');
echo "
</td></tr></table>
</td></tr>
<tr><td align=\"center\" width=\"809\" height=\"34\" ".$bg."footer.png\">";include("Includes/copyleft.php"); echo "</td></tr>
</table>
</td><td width=\"76\" height=\"100%\" ".$bg."cd.png\"></td></tr></table>";
exit();
}
function news($data)
{
	$date = explode(" ", $data['date']);
	$mois = array ("janvier", "f&#xE9;vrier", "mars", "avril", "mai", "juin", "juillet", "aout", "septembre", "octobre", "novembre", "d&#xE9;cembre");
	$date[2] = array_search($date[2], $mois);
	$date[2]++;
	$mois_ = strlen($date[2]);
	if($mois_ != 2) {$date[2] = "0".$date[2];}
	$date = "" . $date[1] ."/". $date[2] ."/". $date[3][2]. $date[3][3];
global $bg;
echo "
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"445\" height=\"24\" ".$bg."nh.png\"><b>".$data['titre']."</b></td></tr>
<tr><td width=\"445\" class=\"posted\" height=\"15\" style=\"padding-left:7px;padding-bottom:2px\" ".$bg."np.png\">Post&#xE9;e par <a href=\"?file=Members&op=detail&autor=".$data['auteur']."\">".$data['auteur']."</a> le ".$date." | 
<a href=\"index.php?file=News&op=index_comment&news_id=".$data['id']."\">Commentaires (".$data['nb_comment'].")</a></td></tr>
<tr><td width=\"445\" height=\"100%\" style=\"padding-left:7px;padding-right:7px;padding-top:2px\" ".$bg."nc.png\">".$data['image']."<br />".$data['texte']."</td></tr>
<tr><td width=\"445\" height=\"21\" ".$bg."nb.png\"></td></tr>
</table>";
}
function block_gauche($block)
{
global $bg;
echo "
<table width=\"182\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"182\" height=\"24\" ".$bg."bgh.png\">".$block['titre']."</td></tr>
<tr><td width=\"182\" height=\"100%\" style=\"padding-left:6px;padding-right:8px;padding-top:2px\"  ".$bg."bgc.png\">".$block['content']."</td></tr>
<tr><td width=\"182\" height=\"19\" ".$bg."bgb.png\"></td></tr>
</table>";
}
function block_droite($block)
{
global $bg;
echo "
<table width=\"182\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"180\" height=\"24\" ".$bg."bdh.png\">".$block['titre']."</td></tr>
<tr><td width=\"182\" height=\"100%\" style=\"padding-left:8px;padding-right:6px;padding-top:2px\" ".$bg."bdc.png\">".$block['content']."</td></tr>
<tr><td width=\"182\" height=\"19\" ".$bg."bdb.png\"></td></tr>
</table>";
}
function block_centre($block)
{
global $bg;
echo "
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"445\" height=\"24\" ".$bg."nh.png\">".$block['titre']."</td></tr>
<tr><td width=\"445\" height=\"100%\" style=\"padding-left:7px;padding-right:7px;padding-top:2px\" ".$bg."nc.png\">".$block['content']."</td></tr>
<tr><td width=\"445\" height=\"21\" ".$bg."nb.png\"></td></tr>
</table>";
}
function block_bas($block)
{
global $bg;
echo "
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"445\" height=\"24\" ".$bg."nh.png\">".$block['titre']."</td></tr>
<tr><td width=\"445\" height=\"100%\" style=\"padding-left:7px;padding-right:7px;padding-top:2px\" ".$bg."nc.png\">".$block['content']."</td></tr>
<tr><td width=\"445\" height=\"21\" ".$bg."nb.png\"></td></tr>
</table>";
}
function opentable()
{
global $bg, $file;
echo "
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td align=\"center\" class=\"titre\" width=\"445\" height=\"24\" ".$bg."nh.png\"><b>".$file."</b></td></tr>
</table>
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td width=\"445\" height=\"100%\" style=\"padding-left:7px;padding-right:7px;padding-top:2px\" ".$bg."nc.png\">";
}

function closetable()
{
global $bg;
echo "
</td></tr></table>
<table width=\"445\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
<tr><td width=\"445\" height=\"21\" ".$bg."nb.png\"></td></tr></table>";
}
?>