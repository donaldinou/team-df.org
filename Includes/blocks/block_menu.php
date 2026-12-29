<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("block_menu.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

function affich_block_menu($blok)
{
    $blok['content'] = stripslashes(block_link($blok['content']));
    return $blok;
} 

function block_link($content)
{
    global $user;

    $link = explode('NEWLINE', $content);
    $screen = "<table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\n";

    foreach ($link as $link)
    {
        list($url, $title, $comment, $nivo, $blank) = explode('|', $link);
        $url = preg_replace("/\[(.*?)\]/si", "index.php?file=\\1", $url);
        $nivuser = $user[1];
        $title = stripslashes($title);
        $comment = stripslashes($comment);
        $title = htmlentities($title, ENT_NOQUOTES);
        $title = eregi_replace("&lt;", "<", $title);
        $title = eregi_replace("&gt;", ">", $title);
        $comment = htmlentities($comment);
	$url = htmlentities($url);

        if (!$nivuser)$nivuser = 0;
        if ($nivuser >= $nivo)
        {
            if ($url <> "" && $title <> "" && $blank == 0)
                $screen .= "<tr><td><a href=\"" . $url . "\" title=\"" . $comment . "\" style=\"padding-left: 10px;\" class=\"menu\">" . $title . "</a></td></tr>\n";

            if ($url <> "" && $title <> "" && $blank == 1)
                $screen .= "<tr><td><a href=\"" . $url . "\" title=\"" . $comment . "\" class=\"menu\" style=\"padding-left: 10px;\" onclick=\"window.open(this.href); return false;\">" . $title . "</a></td></tr>\n";

            if ($url == "" && $title <> "" && $comment == "")
                $screen .= "<tr><td><div style=\"padding-left: 20px;\" class=\"titlemenu\">" . $title . "</div></td></tr>\n";
        } 
    } 
    $screen .= "</table>\n";
    return $screen;
} 

function edit_block_menu($bid)
{
    global $nuked, $language;

    $sql = mysql_query("SELECT active, position, titre, module, content, type, nivo, page FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
    list($active, $position, $titre, $modul, $content, $type, $nivo, $pages) = mysql_fetch_array($sql);
    $titre = stripslashes($titre);
    $content = stripslashes($content);
    $titre = htmlentities($titre);
    $content = htmlentities($content);

    if ($active == 1) $checked1 = "selected=\"selected\"";
    else if ($active == 2) $checked2 = "selected=\"selected\"";
    else $checked0 = "selected=\"selected\"";

    echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/block.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
    . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINBLOCK . "</h3></div>\n"
    . "<form method=\"post\" action=\"index.php?file=Admin&amp;page=block&amp;op=modif_block\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\" border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . "</b></td><td><b>" . _BLOCK . "</b></td><td><b>" . _POSITION . "</b></td><td><b>" . _LEVEL . "</b></td></tr>\n"
    . "<tr><td align=\"center\"><input type=\"text\" name=\"titre\" size=\"40\" value=\"" . $titre . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"active\">\n"
    . "<option value=\"1\" " . $checked1 . ">" . _LEFT . "</option>\n"
    . "<option value=\"2\" " . $checked2 . ">" . _RIGHT . "</option>\n"
    . "<option value=\"0\" " . $checked0 . ">" . _OFF . "</option></select></td>\n"
    . "<td align=\"center\"><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"nivo\"><option>" . $nivo . "</option>\n"
    . "<option>0</option>\n"
    . "<option>1</option>\n"
    . "<option>2</option>\n"
    . "<option>3</option>\n"
    . "<option>4</option>\n"
    . "<option>5</option>\n"
    . "<option>6</option>\n"
    . "<option>7</option>\n"
    . "<option>8</option>\n"
    . "<option>9</option></select></td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><br /><input type=\"button\" value=\"" . _EDITMENU . "\" onclick=\"javascript:window.location='index.php?file=Admin&amp;page=menu&amp;op=edit_menu&amp;bid=" . $bid . "'\" /></td></tr>\n"
    . "<tr><td colspan=\"4\">&nbsp;</td></tr><tr><td colspan=\"4\" align=\"center\"><b>" . _PAGESELECT . " :</b></td></tr><tr><td colspan=\"4\">&nbsp;</td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><select name=\"pages[]\" size=\"8\" multiple=\"multiple\">\n";

    select_mod2($pages);

    echo "</select></td></tr><tr><td colspan=\"4\" align=\"center\"><br />\n"
    . "<input type=\"hidden\" name=\"type\" value=\"" . $type . "\" />\n"
    . "<input type=\"hidden\" name=\"bid\" value=\"" . $bid . "\" />\n"
    . "<input type=\"hidden\" name=\"content\" value=\"$content\" />\n"
    . "<input type=\"submit\" name=\"send\" value=\"" . _MODIFBLOCK . "\" />\n"
    . "</td></tr></table>\n"
    . "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=block\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

}  

?>