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
translate("modules/Comment/lang/" . $language . ".lang.php");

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
    function edit_com($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT autor, autor_id, titre, comment, autor_ip FROM " . COMMENT_TABLE . " WHERE id = '" . $cid . "'");
        list($auteur, $autor_id, $titre, $texte, $ip) = mysql_fetch_array($sql);
        $auteur = stripslashes($auteur);
        $auteur = htmlspecialchars($auteur);
        $texte = stripslashes($texte);
        $titre = stripslashes($titre);

        $texte = htmlentities($texte);
        $titre = htmlentities($titre);
	
        if($autor_id != "")
        {
     	    $sql_member = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
            $test = mysql_num_rows($sql_member);
        }

        if($autor_id != "" && $test > 0)
        {
            list($autor) = mysql_fetch_array($sql_member);
            $autor = stripslashes($autor);
        }
        else
        {
            $autor = $auteur;
        }

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Comment.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<div style=\"text-align: center;\"><h3>" . _ADMINCOMMENT . "</h3></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Comment&amp;page=admin&amp;op=modif_com\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"3\" border=\"0\">\n"
	. "<tr><td><b>" . _NICK . " :</b> " . $autor . " ( " . $ip . " )</td></tr>\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" value=\"" . $titre . "\" size=\"40\" /></td></tr>\n"
	. "<tr><td><br /><b>" . _MESSAGE . " :</b></td></tr>\n"
	. "<tr><td><textarea name=\"texte\" cols=\"65\" rows=\"10\">" . $texte . "</textarea></td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" />\n"
	. "<br /><input type=\"submit\" name=\"send\" value=\"" . _MODIF . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function modif_com($cid, $titre, $texte)
    {
        global $nuked;

        $texte = addslashes($texte);
        $titre = addslashes($titre);

        $sql = mysql_query("UPDATE " . COMMENT_TABLE . " SET titre = '" . $titre . "', comment = '" . $texte . "' WHERE id = '" . $cid . "'");
        echo "<br /><div style=\"text-align: center;\">" . _COMMENTMODIF . "</div><br />";
        redirect("index.php?file=Comment&page=admin", 2);
    } 

    function del_com($cid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE id = '" . $cid . "'");
        echo "<br /><div style=\"text-align: center;\">" . _COMMENTDEL . "</div><br />";
        redirect("index.php?file=Comment&page=admin", 2);
    } 

    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p;

        $nb_com = 30;

        $sql2 = mysql_query("SELECT id FROM " . COMMENT_TABLE);
        $count = mysql_num_rows($sql2);

        if (!$p) $p = 1;
        $start = $p * $nb_com - $nb_com;

        echo "<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function del_mess(pseudo, id)\n"
	. "{\n"
	. "if (confirm('" . _DELCOMMENT . " '+pseudo+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Comment&page=admin&op=del_com&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Comment.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<div style=\"text-align: center;\"><h3>" . _ADMINCOMMENT . "</h3></div>\n";

        if ($count > $nb_com)
        {
            echo "<table width=\"100%\"><tr><td>";
            number($count, $nb_com, "index.php?file=Comment&amp;page=admin");
            echo"</td></tr></table>\n";
        } 

        echo "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _NICK . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _MODULE . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, im_id, date, autor, autor_id, module FROM " . COMMENT_TABLE . " ORDER BY id DESC LIMIT " . $start . ", " . $nb_com);
        while (list($id, $im_id, $date, $auteur, $autor_id, $module) = mysql_fetch_array($sql))
        {
            $date = strftime("%x %H:%M", $date);
            $auteur = stripslashes($auteur);
            $auteur = htmlspecialchars($auteur);

            if($autor_id != "")
            {
                $sql_member = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
                $test = mysql_num_rows($sql_member);
            }

            if($autor_id != "" && $test > 0)
            {
                list($autor) = mysql_fetch_array($sql_member);
                $autor = stripslashes($autor);
            }
            else
            {
                $autor = $auteur;
            }

            if ($i == 0)
            {
                $bg = $bgcolor2;
                $i++;
            } 
            else
            {
                $bg = $bgcolor1;
                $i = 0;
            } 

            echo "<tr style=\"background: " . $bg . ";\"><td style=\"width: 25%;\" align=\"center\">" . $date . "</td><td style=\"width: 25%;\" align=\"center\">" . $autor . "</td><td style=\"width: 20%;\"align=\"center\">" . $module . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Comment&amp;page=admin&amp;op=edit_com&amp;cid=" . $id . "\" title=\"" . _EDITTHISCOM . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_mess('" . $autor . "', '" . $id . "');\" title=\"" . _DELTHISCOM . "\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" /></a></td></tr>\n";
        } 

        if ($count == "0")
        {
            echo "<tr><td colspan=\"5\" align=\"center\">" . _NOCOMMENT . "</td></tr>\n";
        } 

        echo "</table>";

        if ($count > $nb_com)
        {
            echo "<table width=\"100%\"><tr><td>";
            number($count, $nb_com, "index.php?file=Comment&amp;page=admin");
            echo "</td></tr></table>";
        } 
        echo "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    switch ($op)
    {
        case "edit_com":
            edit_com($cid);
            break;

        case "modif_com":
            modif_com($cid, $titre, $texte);
            break;

        case "del_com":
            del_com($cid);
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