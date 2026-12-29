<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("blok.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $user, $language, $nuked, $bgcolor1, $bgcolor3;
translate("modules/Gallery/lang/" . $language . ".lang.php");
include("modules/Gallery/config.php");

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
}

$sql2 = mysql_query("SELECT active FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
list($active) = mysql_fetch_array($sql2);
if ($active == 3 || $active == 4)
{
    echo"<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellpadding=\"10\" cellspacing=\"10\" border=\"0\">\n"
    . "<tr style=\"background: " . $bgcolor1 . ";\">";

    $sql = mysql_query("SELECT sid, titre, url, url2, type FROM " . GALLERY_TABLE . " WHERE level <= '" . $visiteur . "' ORDER BY sid DESC LIMIT 0, 3");
    while (list($sid, $titre, $url, $url2, $type) = mysql_fetch_array($sql))
    {
        if ($url2 != "") $img = $url2;
        else if ($type == "video" || $type == "youtube") $img = $img_video;
        else $img = $url;

	if (!eregi("%20", $img)) list($w, $h, $t, $a) = @getimagesize($img);
	if ($w != "" && $w <= $img_screen1) $width = "width=\"" . $w . "\"";
	else $width = "width=\"" . $img_screen1 . "\"";
	$image = "<img style=\"border: 1px solid #000000;\" src=\"" . $img . "\" " . $width . " alt=\"\" title=\"" .  _CLICTOSCREEN . "\" />";

        $titre = stripslashes($titre);
        $titre = htmlentities($titre);

	if ($img != "")
	{
            echo" <td style=\"border: 1px dashed " . $bgcolor3 . ";\" align=\"center\"><a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $sid . "\"><b>" . $titre . "</b></a><br />\n"
            . "<a href=\"#\" onclick=\"javascript:window.open('index.php?file=Gallery&amp;nuked_nude=index&amp;op=view_screen&amp;sid=" . $sid . "','screen','toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=600,top=30,left=0')\">" . $image . "</a></td>\n";
	}
    } 
    echo "</tr></table>\n";
} 
else
{
    $sql = mysql_query("SELECT sid, titre, url, url2, type FROM " . GALLERY_TABLE . " WHERE level <= '" . $visiteur . "' ORDER BY sid DESC LIMIT 0, 1");
    list($sid, $titre, $url, $url2, $type) = mysql_fetch_array($sql);
    $titre = stripslashes($titre);
    $titre = htmlentities($titre);

    if ($url2 != "") $img = $url2;
    else if ($type == "video" || $type == "youtube") $img = $img_video;
    else $img = $url;

    if (!eregi("%20", $img)) list($w, $h, $t, $a) = @getimagesize($img);
    if ($w != "" && $w <= $img_screen1) $width = "width=\"" . $w . "\"";
    else $width = "width=\"" . $img_screen1 . "\"";
    $image = "<img style=\"border: 1px solid #000000;\" src=\"" . $img . "\" " . $width . " alt=\"\" title=\"" .  _CLICTOSCREEN . "\" />";

    if ($img != "") 
    {
	echo "<div style=\"text-align: center;\"><a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $sid . "\"><b>" . $titre . "</b></a></div>\n"
	. "<div style=\"text-align: center;\"><a href=\"#\" onclick=\"javascript:window.open('index.php?file=Gallery&amp;nuked_nude=index&amp;op=view_screen&amp;sid=" . $sid . "','screen','toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=600,top=30,left=0')\">" . $image . "</a></div>\n";
    }
} 

?>