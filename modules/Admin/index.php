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

global $language, $user;
translate("modules/Admin/lang/" . $language . ".lang.php");
include("Includes/version.php");

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 

opentable();

if ($visiteur >= 2)
{
    echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/admin.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
    . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
    . "<div style=\"text-align: center;\"><h3>" . _ADMINISTRATION . "</h3></div><br />\n";

    if ($visiteur == 9)
    {
        echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"8\" border=\"0\">\n"
	. "<tr><td align=\"center\"><a href=\"index.php?file=Admin&amp;page=setting\"><img style=\"border: 0;\" src=\"images/preferences.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _PREFGEN . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=user\"><img style=\"border: 0;\" src=\"images/members.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _USERADMIN . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=games\"><img style=\"border: 0;\" src=\"images/games.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _GAMESADMIN . "</b></a></td></tr>\n"
	. "<tr><td align=\"center\"><a href=\"index.php?file=Admin&amp;page=modules\"><img style=\"border: 0;\" src=\"images/modules.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _MODULEADMIN . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=block\"><img style=\"border: 0;\" src=\"images/blocks.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _BLOCKADMIN . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=smilies\"><img style=\"border: 0;\" src=\"images/smilies.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _SMILIEADMIN . "</b></a></td></tr>\n"
	. "<tr><td align=\"center\"><a href=\"index.php?file=Admin&amp;page=menu\"><img style=\"border: 0;\" src=\"images/menu.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _MENUADMIN . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=mysql\"><img style=\"border: 0;\" src=\"images/mysql.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _ADMINMYSQL . "</b></a></td>\n"
	. "<td align=\"center\"><a href=\"index.php?file=Admin&amp;page=phpinfo\"><img style=\"border: 0;\" src=\"images/php.gif\" width=\"40\" height=\"40\" alt=\"\" /><br /><b>" . _ADMINPHPINFO . "</b></a></td></tr></table><br />\n";
    } 

    echo "<br /><div style=\"text-align: center;\"><b>.: " . _ADMINMODULE . " :.</b></div>\n"
    . "<br /><table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"70%\" cellspacing=\"1\" cellpadding=\"2\" border=\"0\">\n";

    $count = 0;
    $modules = array();
    $sql = mysql_query("SELECT nom FROM " . MODULES_TABLE . " WHERE " . $visiteur . " >= admin AND niveau > -1 AND admin > -1 ORDER BY nom");
    while (list($mod) = mysql_fetch_array($sql))
    {
        if ($mod == "Gallery")
        {
            $modname = _NAMEGALLERY;
        } 
        else if ($mod == "Calendar")
        {
            $modname = _NAMECALANDAR;
        } 
        else if ($mod == "Defy")
        {
            $modname = _NAMEDEFY;
        } 
        else if ($mod == "Download")
        {
            $modname = _NAMEDOWNLOAD;
        } 
        else if ($mod == "Guestbook")
        {
            $modname = _NAMEGUESTBOOK;
        } 
        else if ($mod == "Irc")
        {
            $modname = _NAMEIRC;
        } 
        else if ($mod == "Links")
        {
            $modname = _NAMELINKS;
        } 
        else if ($mod == "Wars")
        {
            $modname = _NAMEMATCHES;
        } 
        else if ($mod == "News")
        {
            $modname = _NAMENEWS;
        } 
        else if ($mod == "Recruit")
        {
            $modname = _NAMERECRUIT;
        } 
        else if ($mod == "Sections")
        {
            $modname = _NAMESECTIONS;
        } 
        else if ($mod == "Server")
        {
            $modname = _NAMESERVER;
        } 
        else if ($mod == "Suggest")
        {
            $modname = _NAMESUGGEST;
        } 
        else if ($mod == "Survey")
        {
            $modname = _NAMESURVEY;
        } 
        else if ($mod == "Forum")
        {
            $modname = _NAMEFORUM;
        } 
        else if ($mod == "Textbox")
        {
            $modname = _NAMESHOUTBOX;
        } 
        else if ($mod == "Comment")
        {
            $modname = _NAMECOMMENT;
        } 
        else
        {
            $modname = $mod;
        } 

        array_push($modules, $modname . "|" . $mod);
    } 
    natcasesort($modules);
    foreach($modules as $value)
    {
        $temp = explode("|", $value);

        if (is_file("modules/" . $temp[1] . "/admin.php"))
        {
            $count++;
            if ($count == 1)
            {
                echo "<tr>";
            } 

            echo "<td align=\"left\">| <a href=\"index.php?file=" . $temp[1] . "&amp;page=admin\">" . $temp[0] . "</a> |</td>";

            if ($count == 3)
            {
                echo "</tr>\n";
                $count = 0;
            } 
        } 
    } 

    if ($count > 0) echo "</tr>\n";

    echo "</table><br /><br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Stats\" title=\"". _STATS ."\">". _STATS ."</a> ]<br /><br />( <i>" . _CLICTOHELP . "</i> )<br /><br />Nuked-KlaN v" . $nk_version . "&nbsp;"
    . "<a href=\"#\" onclick=\"javascript:window.open('http://nuked-klan.org/check/?lang=" . $language . "&amp;version=" . $nk_version . "','Check','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=700,height=300,top=30,left=0');return(false)\">"
    . "<img style=\"border: 0;\" src=\"images/update.gif\" alt=\"\" title=\"" . _CHECKUPDATE . "\" /></a></div>\n";

} 
else
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 

closetable();

?>