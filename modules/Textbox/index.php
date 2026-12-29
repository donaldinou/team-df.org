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

global $user, $nuked, $language;
translate("modules/Textbox/lang/" . $language . ".lang.php");

$level_access = nivo_mod("Textbox");
$level_admin = admin_mod("Textbox");

if ($user)
{
    $visiteur = $user[1];
} 
else
{
    $visiteur = 0;
} 

function index()
{
    global $nuked, $user, $theme, $p, $bgcolor1, $bgcolor2, $bgcolor3, $level_access, $level_admin, $visiteur;

    if ($visiteur >= $level_access && $level_access > -1)
    {
        opentable();

        $nb_mess = $nuked['max_shout'];

        $sql = mysql_query("SELECT id FROM " . TEXTBOX_TABLE);
        $count = mysql_num_rows($sql);

        if (!$p) $p = 1;
        $start = $p * $nb_mess - $nb_mess;

        echo "<br /><div style=\"text-align: center;\"><big><b>" . _SHOUTBOX . "</b></big></div><br />\n";

        if ($count > $nb_mess)
        {
            number($count, $nb_mess, "index.php?file=Textbox");
        } 

        echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"3\" cellspacing=\"1\">\n";

        $sql2 = mysql_query("SELECT id, auteur, ip, texte, date FROM " . TEXTBOX_TABLE . " ORDER BY id DESC LIMIT " . $start . ", " . $nb_mess);
        while (list($mid, $auteur, $ip, $texte, $date) = mysql_fetch_array($sql2))
        {
            $texte = stripslashes($texte);
            $texte = htmlentities($texte);
            $texte = nk_CSS($texte);

            $texte = ' ' . $texte;
            $texte = preg_replace("#([\t\r\n ])([a-z0-9]+?){1}://([\w\-]+\.([\w\-]+\.)*[\w]+(:[0-9]+)?(/[^ \"\n\r\t<]*)?)#i", '\1<a href="\2://\3" onclick="window.open(this.href); return false;">\2://\3</a>', $texte);
            $texte = preg_replace("#([\t\r\n ])(www|ftp)\.(([\w\-]+\.)*[\w]+(:[0-9]+)?(/[^ \"\n\r\t<]*)?)#i", '\1<a href="http://\2.\3" onclick="window.open(this.href); return false;">\2.\3</a>', $texte);
            $texte = preg_replace("#([\n ])([a-z0-9\-_.]+?)@([\w\-]+\.([\w\-\.]+\.)*[\w]+)#i", "\\1<a href=\"mailto:\\2@\\3\">\\2@\\3</a>", $texte);

	    $texte = icon($texte);
            $date = strftime("%x %H:%M", $date);

            $auteur = nk_CSS($auteur);
		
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

            if ($visiteur >= $level_admin && $level_admin > -1)
            {
                echo "<script type=\"text/javascript\">\n"
		. "<!--\n"
		. "\n"
		. "function del_shout(pseudo, id)\n"
		. "{\n"
		. "if (confirm('" . _DELETETEXT . " '+pseudo+' ! " . _CONFIRM . "'))\n"
		. "{document.location.href = 'index.php?file=Textbox&page=admin&op=del_shout&mid='+id;}\n"
		. "}\n"
		. "\n"
		. "// -->\n"
		. "</script>\n";

                $admin = "<div style=\"text-align: right;\"><a href=\"index.php?file=Textbox&amp;page=admin&amp;op=edit_shout&amp;mid=" . $mid . "\"><img style=\"border: 0;\" src=\"images/edition.gif\" alt=\"\" title=\"" . _EDITTHISMESS . "\" /></a>"
		. "&nbsp;<a href=\"javascript:del_shout('" . addslashes($auteur) . "', '" . $mid . "');\"><img style=\"border: 0;\" src=\"images/delete.gif\" alt=\"\" title=\"" . _DELTHISMESS . "\"></a></div>";
             
		$aff_ip = "( $ip )";
            } 
            else
            {
                $admin = "<br />";
                $aff_ip = "&nbsp;";
            } 

            echo "<tr style=\"background: $bgcolor3;\"><td><b>" . $auteur . "</b> " . $aff_ip . "</td></tr>\n"
            . "<tr style=\"background: $bg;\"><td><img src=\"images/posticon.gif\" alt=\"\" />&nbsp;" . $date . "<br /><br />" . $texte . "<br />" . $admin . "</td></tr>\n";
        } 

        if ($count == 0) echo "<tr style=\"background: $bgcolor2;\"><td align=\"center\">" . _NOMESS . "</td></tr>\n";

        echo"</table>";

        if ($count > $nb_mess)
        {
            number($count, $nb_mess, "index.php?file=Textbox");
        } 

        echo "<br /><div style=\"text-align: center;\"><small><i>( " . _THEREIS . "&nbsp;" . $count . "&nbsp;" . _SHOUTINDB . " )</i></small></div><br />\n";

        closetable();
    } 
    else if ($level_access == -1)
    {
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
        closetable();
    } 
    else if ($level_access == 1 && $visiteur == 0)
    {
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | " 
	. "<a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b></div><br /><br />";
        closetable();
    } 
    else
    {
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
        closetable();
    } 
} 

    function smilies()
    {
        global $textarea, $theme, $bgcolor3, $bgcolor2;

       echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
       . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
       . "<head><title>" . _SMILEY . "</title>\n"
       . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
       . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
       . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
       . "<body style=\"background: " . $bgcolor2 . ";\">\n"
       . "<script type=\"text/javascript\" src=\"js/bbcode.js\"></script>\n";

       echo "<script type=\"text/javascript\">\n"
       . "<!--\n"
       . "\n"
       . "function eff(){\n"
       . "if (opener.document.getElementById('" . $textarea . "').value == '" . _YOURMESS . "')\n"
       . "{\n"
       . "opener.document.getElementById('" . $textarea . "').value='';\n"
       . "}\n"
       . "}\n"
       . "\n"
       . "// -->\n"
       . "</script>\n";

       echo "<div style=\"text-align: center;\"><big><b>" . _LISTSMILIES . "</b></big></div>\n"
       . "<table width=\"100%\" cellpadding=\"3\" cellspacing=\"0\"><tr><td colspan=\"2\">&nbsp;</td></tr>\n"
       . "<tr style=\"background: $bgcolor3;\"><td align=\"center\"><b>" . _CODE . "</b></td><td align=\"center\"><b>" . _IMAGE . "</b></td></tr>\n";

        $sql = mysql_query("SELECT code, url, name FROM " . SMILIES_TABLE . " ORDER BY id");
        while (list($code, $url, $name) = mysql_fetch_array($sql))
        {
            $name = stripslashes($name);
            $name = htmlentities($name);
            $code = htmlentities($code);

            echo " <tr><td align=\"center\"><a href=\"javascript:eff();PopupinsertAtCaret('" . $textarea . "', '" . $code . "', '')\" title=\"" . $name . "\">" . $code . "</a></td>\n"
            . "<td align=\"center\"><a href=\"javascript:eff();PopupinsertAtCaret('" . $textarea . "', '" . $code . "')\"><img style=\"border: 0;\" src=\"images/icones/" . $url . "\" alt=\"\" title=\"" . $name . "\" /></a></td></tr>\n";
        } 

        echo "</table><div style=\"text-align: center;\"><br /><a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></body></html>";
    }  


switch ($op)
{

    case"smilies":
        smilies();
        break;

    case"index":
        index();
        break;

    default:
        index();
        break;
} 


?>