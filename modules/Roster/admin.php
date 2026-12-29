<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $user, $language;
translate("modules/Roster/lang/" . $language . ".lang.php");

opentable();

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 
$ModName = basename(dirname(__FILE__));
$level_admin = admin_mod($ModName);
if ($visiteur >= $level_admin && $level_admin > -1)
{
    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

	echo "	<div style=\"text-align: center;\"><h3>" . _ROSTER . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Roster&amp;page=admin&amp;op=send\" enctype=\"multipart/form-data\">\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr>\n"
	. "<td style=\"width: 60%;\" align=\"right\"><b>" . _NBR . " :</b></td>\n";

	$sql = mysql_query("SELECT value FROM " . $nuked['prefix']. "_config WHERE name='Roster' ");
	list($roster) = mysql_fetch_array($sql);

	$sql2 = mysql_query("SELECT value FROM " . $nuked['prefix']. "_config WHERE name='LRoster' ");
	list($lroster) = mysql_fetch_array($sql2);


	$sql2 = mysql_query("SELECT value FROM " . $nuked['prefix']. "_config WHERE name='TRoster' ");
	list($troster) = mysql_fetch_array($sql2);

 echo"	<td align=\"left\"><input type=\"text\" name=\"roste\" value=\"" . $roster . "\" size=\"1\" /></td></tr>\n"
	. "<tr>\n"
	. "<td style=\"width: 60%;\" align=\"right\"><b>" . _NBRL . " :</b></td>\n"
	 . "<td align=\"left\"><input type=\"text\" name=\"lroste\" value=\"" . $lroster . "\" size=\"1\" /></td></tr>\n"
	. "<tr>\n"
	. "<td style=\"width: 60%;\" align=\"right\"><b>" . _MINIATURE . " :</b></td>\n"
	 . "<td align=\"left\"><input type=\"text\" name=\"troste\" value=\"" . $troster . "\" size=\"3\" /></td></tr>\n"
	. "</table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send($roste,$lroste,$troste)
    {
        global $nuked;

        $defie_charte = addslashes($defie_charte);

        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $roste . "' WHERE name = 'Roster'");
        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $lroste . "' WHERE name = 'LRoster'");
        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $troste . "' WHERE name = 'TRoster'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATE . "</div><br /><br />";
        redirect("index.php?file=Roster&page=admin", 2);
    } 

    switch ($op)
    {
        case "send":
            send($roste,$lroste,$troste);
            break;

        default:
            main();
            break;
    } 

} 
else if ($level_admin == -1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 
else if ($visiteur > 1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 
else
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 

closetable();

?>