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
translate("modules/Irc/lang/" . $language . ".lang.php");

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

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_irc(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _AWARDSDELETE . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Irc&page=admin&op=del&irc_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Irc.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINIRC . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _IRC . "<b> | "
	. "<a href=\"index.php?file=Irc&amp;page=admin&amp;op=add\">" . _ADDAWARD . "</a> | "
	. "<a href=\"index.php?file=Irc&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 40%;\" align=\"center\"><b>" . _TEXT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, date, text FROM " . IRC_AWARDS_TABLE . " ORDER BY id DESC");
        $count = mysql_num_rows($sql);
        while (list($irc_id, $date, $text) = mysql_fetch_array($sql))
        {
            $date = strftime("%x %H:%M", $date);
            $text = stripslashes($text);

            if (strlen($text) > 50)
            {
                $texte = substr($text, 0, 50) . "...";
            } 
            else
            {
                $texte = $text;
            } 

            $texte = htmlentities($texte);
            $texte = BBcode($texte);

            if ($j == 0)
            {
                $bg = $bgcolor2;
                $j++;
            } 
            else
            {
                $bg = $bgcolor1;
                $j = 0;
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td style=\"width: 30%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 40%;\">" . $texte . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Irc&amp;page=admin&amp;op=edit&amp;irc_id=" . $irc_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISAWARD . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_irc('" . $irc_id . "','" . $irc_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISAWARD . "\" /></a></td></tr>\n";

        } 

        if ($count == 0)
        {
            echo "<tr><td colspan=\"4\" align=\"center\">" . _NOAWARD . "</td></tr>\n";
        } 
        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add()
    {
        global $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Irc.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINIRC . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Irc&amp;page=admin\">" . _IRC . "</a> | "
	. "</b>" . _ADDAWARD . "<b> | "
	. "<a href=\"index.php?file=Irc&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Irc&amp;page=admin&amp;op=do_add\">\n"
	. "<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><b>" . _TEXT . "</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"text\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _ADDTHISAWARD . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Irc&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function do_add($text)
    {
        global $nuked;

        $date = time();
        $text = AddSlashes($text);

        $sql = mysql_query("INSERT INTO " . IRC_AWARDS_TABLE . " ( `id` , `text` , `date` ) VALUES ( '' , '" . $text . "' , '" . $date . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _AWARDADD . "</div><br /><br />";
        redirect("index.php?file=Irc&page=admin", 2);
    } 

    function edit($irc_id)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT text FROM " . IRC_AWARDS_TABLE . " WHERE id = '" . $irc_id . "'");
        list($text) = mysql_fetch_array($sql);
        $text = stripslashes($text);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Irc.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINIRC . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Irc&amp;page=admin&amp;op=do_edit\">\n"
	. "<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><b>" . _TEXT . "</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"text\" cols=\"60\" rows=\"10\">" . $text . "</textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"hidden\" name=\"irc_id\" value=\"" . $irc_id . "\" /><input type=\"submit\" value=\"" . _MODIFTHISAWARD . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Irc&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function do_edit($irc_id, $text)
    {
        global $nuked;

        $text = AddSlashes($text);

        $upd = mysql_query("UPDATE " . IRC_AWARDS_TABLE . " SET text = '" . $text . "' WHERE id = '" . $irc_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _AWARDMODIF . "</div><br /><br />";
        redirect("index.php?file=Irc&page=admin", 2);
    } 

    function del($irc_id)
    {
        global $nuked;

        $del = mysql_query("DELETE FROM " . IRC_AWARDS_TABLE . " WHERE id = '" . $irc_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _AWARDDELETE . "</div><br /><br />";
        redirect("index.php?file=Irc&page=admin", 2);
    } 

    function main_pref()
    {
        global $nuked, $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Irc.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINIRC . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Irc&amp;page=admin\">" . _IRC . "</a> | "
	. "<a href=\"index.php?file=Irc&amp;page=admin&amp;op=add\">" . _ADDAWARD . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Irc&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"2\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td><b>" . _IRCHAN . " : #</b><input type=\"text\" name=\"irc_chan\" size=\"15\" value=\"" . $nuked['irc_chan'] . "\" /> <b>" . _IRCSERV . " :</b> <input type=\"text\" name=\"irc_serv\" size=\"20\" value=\"" . $nuked['irc_serv'] . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" value=\"" . _SEND . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Irc&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function change_pref($irc_chan, $irc_serv)
    {
        global $nuked;

        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $irc_chan . "' WHERE name = 'irc_chan'");
        $upd2 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $irc_serv . "' WHERE name = 'irc_serv'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Irc&page=admin", 2);
    } 

    switch ($op)
    {
        case "add":
            add();
            break;

        case "del":
            del($irc_id);
            break;

        case "do_edit":
            do_edit($irc_id, $text);
            break;

        case "edit":
            edit($irc_id);
            break;

        case "do_add":
            do_add($text);
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($irc_chan, $irc_serv);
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