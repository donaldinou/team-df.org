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
translate("modules/Links/lang/" . $language . ".lang.php");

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
    function add_link()
    {
        global $nuked, $language;
        
        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Links&amp;page=admin\">" . _NAVLINKS . "</a> | "
	. "</b>" . _ADDLINK . "<b> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Links&amp;page=admin&amp;op=add\" onsubmit=\"backslash('link_texte');BBcode_close('link_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\">\n";

        select_cat();

        echo "</select></td></tr><tr><td><b>" . _COUNTRY . " :</b> <select name=\"country\"><option value=\"\">* " . _NOCOUNTRY . "</option>\n";

        if ($language == "french")
        {
            $pays = "France.gif";
        } 

        $rep = Array();
        $handle = @opendir("images/flags");
        while (false !== ($f = readdir($handle)))
        {
            if ($f != ".." && $f != "." && $f != "index.html" && $f != "Thumbs.db")
            {
                $rep[] = $f;
            }
	}

        closedir($handle);
	sort ($rep);
	reset ($rep);

	while (list ($key, $filename) = each ($rep)) 
	{
            if ($filename == $pays)
            {
                $checked = "selected=\"selected\"";
            } 
            else
            {
                $checked = "";
            } 

            list ($country, $ext) = split ('[.]', $filename);
            echo "<option value=\"" . $filename . "\" " . $checked . ">" . $country . "</option>\n";
	} 

	echo "</select></td></tr><tr><td align=\"center\">\n";

        buttonBB("link_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("link_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " : </b><br /><textarea id=\"link_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('link_texte');\" onclick=\"storeCaret('link_texte');\" onkeyup=\"storeCaret('link_texte');\"></textarea></td></tr>\n"
	. "<tr><td><b>" . _URL . " :</b>  <input type=\"text\" name=\"url\" size=\"55\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _WEBMASTER . " :</b>  <input type=\"text\" name=\"webmaster\" size=\"30\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr><tr><td align=\"center\"><input type=\"submit\" value=\"" . _ADDTHISLINK . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";
    } 


    function add($titre, $description, $webmaster, $country, $cat, $url)
    {
        global $nuked;

        $date = time();
        $description = addslashes($description);
        $titre = addslashes($titre);
        $webmaster = addslashes($webmaster);

        if ($url != "" && !eregi("http://", $url))
        {
            $url = "http://" . $url;
        } 

        $sql = mysql_query("INSERT INTO " . LINKS_TABLE . " ( `id` , `date` , `titre` , `description` , `url` , `cat` , `webmaster`, `country`, `count` , `broke` ) VALUES ( '' , '" . $date . "' , '" . $titre . "' , '" . $description . "' , '" . $url . "' , '" . $cat . "' , '" . $webmaster ."' , '" . $country . "' , '' , '' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LINKADD . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin", 2);
    } 

    function del($link_id)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . LINKS_TABLE . " WHERE id = '" . $link_id . "'");
        $del_com = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE im_id = '" . $link_id . "' AND module = 'Links'");
        $del_vote = mysql_query("DELETE FROM " . VOTE_TABLE . " WHERE vid = '" . $link_id . "' AND module = 'Links'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LINKDEL . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin", 2);
    } 

    function edit_link($link_id)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT titre, description, webmaster, country, cat, url, count FROM " . LINKS_TABLE . " WHERE id = '" . $link_id . "'");
        list($titre, $description, $webmaster, $pays, $cat, $url, $count) = mysql_fetch_array($sql);
        $description = stripslashes($description);
        $titre = stripslashes($titre);
        $webmaster = stripslashes($webmaster);
	
	if ($cat == 0 || !$cat)
	{
            $cid = 0;
            $cat_name = _NONE;
	}
	else
	{
            $cid = $cat;
            $sql2 = mysql_query("SELECT titre FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $cat . "'");
            list($cat_name) = mysql_fetch_array($sql2);
            $cat_name = stripslashes($cat_name);
            $cat_name = htmlentities($cat_name);
	}

	if ($pays == "") $checked1 = "selected=\"selected\"";
       
        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Links&amp;page=admin&amp;op=modif_link\" onsubmit=\"backslash('link_texte');BBcode_close('link_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"" . $cid . "\">" . $cat_name . "</option>\n";

        select_cat();

        echo "</select></td></tr><tr><td><b>" . _COUNTRY . " :</b> <select name=\"country\"><option value=\"\" " . $checked1 . ">* " . _NOCOUNTRY . "</option>\n";

        $rep = Array();
        $handle = @opendir("images/flags");
        while (false !== ($f = readdir($handle)))
        {
            if ($f != ".." && $f != "." && $f != "index.html" && $f != "Thumbs.db")
            {
                $rep[] = $f;
            }
	}

        closedir($handle);
	sort ($rep);
	reset ($rep);

	while (list ($key, $filename) = each ($rep)) 
	{
            if ($filename == $pays)
            {
                $checked = "selected=\"selected\"";
            } 
            else
            {
                $checked = "";
            } 

            list ($country, $ext) = split ('[.]', $filename);
            echo "<option value=\"" . $filename . "\" " . $checked . ">" . $country . "</option>\n";
	} 

	echo "</select></td></tr><tr><td align=\"center\">\n";

        buttonBB("link_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("link_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " : </b><br /><textarea id=\"link_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('link_texte');\" onclick=\"storeCaret('link_texte');\" onkeyup=\"storeCaret('link_texte');\">" . $description . "</textarea></td></tr>\n"
	. "<tr><td><b>" . _URL . " :</b>  <input type=\"text\" name=\"url\" size=\"55\" value=\"" . $url . "\" /></td></tr>\n"
	. "<tr><td><b>" . _WEBMASTER . " :</b>  <input type=\"text\" name=\"webmaster\" size=\"30\" value=\"" . $webmaster . "\" /></td></tr>\n"
	. "<tr><td><b>" . _VISIT . "</b> : <input type=\"text\" name=\"count\" size=\"7\" value=\"" . $count . "\" /></td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"link_id\" value=\"" . $link_id . "\" /></td></tr><tr><td align=\"center\"><input type=\"submit\" value=\"" . _MODIFTHISLINK . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";

    } 

    function modif_link($link_id, $titre, $description, $webmaster, $country, $cat, $count, $url)
    {
        global $nuked;

        $description = addslashes($description);
        $titre = addslashes($titre);
        $webmaster = addslashes($webmaster);

        if ($url != "" && !eregi("http://", $url))
        {
            $url = "http://" . $url;
        } 

        $sql = mysql_query("UPDATE " . LINKS_TABLE . " SET titre = '" . $titre . "', description = '" . $description . "', webmaster = '" . $webmaster . "', country = '" . $country . "', cat = '" . $cat . "', count = '" . $count. "', url = '" . $url . "' WHERE id = '" . $link_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LINKMODIF . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin", 2);
    } 

    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p, $orderby;

        $nb_liens = 30;

        $sql3 = mysql_query("SELECT id FROM " . LINKS_TABLE . "");
        $nb_lk = mysql_num_rows($sql3);

        if (!$p) $p = 1;
        $start = $p * $nb_liens - $nb_liens;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_link(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETELINK . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Links&page=admin&op=del&link_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _NAVLINKS . "<b> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=add_link\">" . _ADDLINK . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";

        if ($orderby == "date")
        {
            $order_by = "L.id DESC";
        } 
        else if ($orderby == "name")
        {
            $order_by = "L.titre";
        } 
        else if ($orderby == "cat")
        {
            $order_by = "LC.titre, LC.parentid";
        } 
        else
        {
            $order_by = "L.id DESC";
        } 

        echo "<table width=\"100%\" cellpadding=\"2\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr><td align=\"right\">" . _ORDERBY . " : ";

        if ($orderby == "date" || !$orderby)
        {
            echo "<b>" . _DATE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Links&amp;page=admin&amp;orderby=date\">" . _DATE . "</a> | ";
        } 

        if ($orderby == "name")
        {
            echo "<b>" . _TITLE . "</b> | ";
        } 
        else
        {
            echo"<a href=\"index.php?file=Links&amp;page=admin&amp;orderby=name\">" . _TITLE . "</a> | ";
        } 

        if ($orderby == "cat")
        {
            echo "<b>" . _CAT . "</b>";
        } 
        else
        {
            echo "<a href=\"index.php?file=Links&amp;page=admin&amp;orderby=cat\">" . _CAT . "</a>";
        } 

        echo "&nbsp;</td></tr></table>\n";

        if ($nb_lk > $nb_liens)
        {
            echo "<div>";
            $url_page = "index.php?file=Links&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_lk, $nb_liens, $url_page);
            echo "</div>\n";
        } 

        echo "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT L.id, L.titre, L.cat, L.url, L.date, LC.titre, LC.parentid FROM " . LINKS_TABLE . " AS L LEFT JOIN " . LINKS_CAT_TABLE . " AS LC ON LC.cid = L.cat ORDER BY " . $order_by . " LIMIT " . $start . ", " . $nb_liens);
        while (list($link_id, $titre, $cat, $url, $date, $namecat, $parentid) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $namecat = stripslashes($namecat);
            $date = strftime("%x", $date);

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

            if ($cat == 0)
            {
                $categorie = _NONE;
            } 
            else if ($parentid == 0)
            {
                $categorie = htmlentities($namecat);
            } 
            else
            {
                $sql3 = mysql_query("SELECT titre FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
                list($parentcat) = mysql_fetch_array($sql3);
                $parentcat = stripslashes($parentcat);
                $categorie = $parentcat . "->" . $namecat;
                $categorie = htmlentities($categorie);
            } 

            if (strlen($titre) > 25)
            {
                $title = "<a href=\"" . $url . "\" title=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . htmlentities(substr($titre, 0, 25)) . "</a>...";
            } 
            else
            {
                $title = "<a href=\"" . $url . "\" title=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . htmlentities($titre) . "</a>";
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td style=\"width: 25%;\">" . $title . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 25%;\" align=\"center\">" . $categorie . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Links&amp;page=admin&amp;op=edit_link&amp;link_id=" . $link_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISLINK . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_link('" . addslashes($titre) . "', '" . $link_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISLINK . "\" /></a></td></tr>\n";
        } 

        if ($nb_lk == 0)
        {
            echo "<tr><td colspan=\"5\" align=\"center\">" . _NOLINKINDB . "</td></tr>\n";
        } 

        echo "</table>\n";

        if ($nb_lk > $nb_liens)
        {
            echo"<div>";
            $url_page = "index.php?file=Links&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_lk, $nb_liens, $url_page);
            echo"</div>\n";
        } 

        echo "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />";
    } 

    function main_cat()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo "<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delcat(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETELINK . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Links&page=admin&op=del_cat&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Links&amp;page=admin\">" . _NAVLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=add_link\">" . _ADDLINK . "</a> | "
	. "</b>" . _CATMANAGEMENT . "<b><br />"
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CATPARENT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _POSITION . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT cid, titre, parentid, position FROM " . LINKS_CAT_TABLE . " ORDER BY parentid, position");
        $nbcat = mysql_num_rows($sql);
        if ($nbcat > 0)
        {
            while (list($cid, $titre, $parentid, $position) = mysql_fetch_array($sql))
            {
                $titre = stripslashes($titre);
                $titre = htmlentities($titre);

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
                . "<td style=\"width: 35%;\" align=\"center\">" . $titre . "</td>\n"
                . "<td style=\"width: 35%;\" align=\"center\">\n";

                if ($parentid > 0)
                {
                    $sql2 = mysql_query("SELECT titre FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
                    list($pnomcat) = mysql_fetch_array($sql2);
                    $pnomcat = stripslashes($pnomcat);
                    $pnomcat = htmlentities($pnomcat);

                    echo "<i>" . $pnomcat . "</i>";
                } 
                else
                {
                    echo _NONE;
                } 

                echo "</td><td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Links&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=down\" title=\"" . _MOVEDOWN . "\">&lt;</a>"
                . "&nbsp;" . $position . "&nbsp;<a href=\"index.php?file=Links&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=up\" title=\"" . _MOVEUP . "\">&gt;</a></td>\n"
                . "<td align=\"center\"><a href=\"index.php?file=Links&amp;page=admin&amp;op=edit_cat&amp;cid=" . $cid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISCAT . "\" /></a></td>\n"
                . "<td align=\"center\"><a href=\"javascript:delcat('" . addslashes($titre) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a></td></tr>\n";

            } 
        } 

        else 
	{
            echo "<tr><td align=\"center\" colspan=\"5\">" . _NONE . "&nbsp;" . _CAT . "&nbsp;" . _INDATABASE . "</td></tr>\n";
	}

        echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin&amp;op=add_cat\"><b>" . _ADDCAT . "</b></a> ]</div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add_cat()
    {
        global $language, $nuked;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Links&amp;page=admin&amp;op=send_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\"><option value=\"0\">" . _NONE . "</option>\n";

        $sql = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $nomcat) = mysql_fetch_array($sql))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            echo "<option value=\"" . $cid . "\">" . $nomcat . "</option>\n";
        } 

        echo "</select></td></tr><tr><td><b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"0\" /></td></tr>\n"
	. "<tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _CREATECAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_cat($titre, $description, $parentid, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("INSERT INTO " . LINKS_CAT_TABLE . " ( `parentid` , `titre` , `description` , `position` ) VALUES ( '" . $parentid . "' , '" . $titre . "' , '" . $description . "' , '" . $position . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATADD . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_cat", 2);
    } 

    function edit_cat($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT parentid, titre, description, position FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        list($parentid, $titre, $description, $position) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $description = stripslashes($description);

        $titre = htmlentities($titre);
        $description = htmlentities($description);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Links&amp;page=admin&amp;op=modif_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" value=\"" . $titre  . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\">\n";

        if ($parentid > 0)
        {
            $sql2 = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
            list($pcid, $pnomcat) = mysql_fetch_array($sql2);
            $pnomcat = stripslashes($pnomcat);
            $pnomcat = htmlentities($pnomcat);

            echo "<option value=\"" . $pcid . "\">" . $pnomcat . "</option>\n";
        } 

        echo "<option value=\"0\">" . _NONE . "</option>\n";

        $sql3 = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($catid, $nomcat) = mysql_fetch_array($sql3))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            if ($nomcat != $titre)
            {
                echo "<option value=\"" . $catid . "\">" . $nomcat . "</option>\n";
            } 
        } 

        echo "</select></td></tr><tr><td><b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td></tr>\n"
	. "<tr><td><b>" . _DESCR . " :</b><input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\">" . $description . "</textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _MODIFTHISCAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

    } 

    function modif_cat($cid, $titre, $description, $parentid, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("UPDATE " . LINKS_CAT_TABLE . " SET parentid = '" . $parentid . "', titre = '" . $titre . "', description = '" . $description . "', position = '" . $position . "' WHERE cid = '" . $cid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_cat", 2);
    } 

    function select_cat()
    {
        global $nuked;

        $sql = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $titre) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            echo "<option value=\"" . $cid . "\">* " . $titre . "</option>\n";

            $sql2 = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = '" . $cid . "' ORDER BY position, titre");
            while (list($s_cid, $s_titre) = mysql_fetch_array($sql2))
            {
                $s_titre = stripslashes($s_titre);
                $s_titre = htmlentities($s_titre);

                echo "<option value=\"" . $s_cid . "\">&nbsp;&nbsp;&nbsp;" . $s_titre . "</option>\n";
            } 
        } 
        echo "<option value=\"0\">* " . _NONE . "</option>\n";
    } 

    function del_cat($cid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . LINKS_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . LINKS_CAT_TABLE . " SET parentid = 0 WHERE parentid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . LINKS_TABLE . " SET cat = 0 WHERE cat = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATDEL . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_cat", 2);
    } 

    function main_pref()
    {
        global $nuked, $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Links&amp;page=admin\">" . _NAVLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=add_link\">" . _ADDLINK . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Links&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\" colspan=\"2\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td>" . _NUMBERLINK . " :</td><td><input type=\"text\" name=\"max_liens\" size=\"2\" value=\"" . $nuked['max_liens'] . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Links&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function change_pref($max_liens)
    {
        global $nuked;

        $upd = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_liens . "' WHERE name = 'max_liens'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin", 2);
    } 

    function modif_position($cid, $method)
    {
        global $nuked;

        if ($method == "up") $upd = mysql_query("UPDATE " . LINKS_CAT_TABLE . " SET position = position - 1 WHERE cid = '" . $cid . "'");
        else if ($method == "down") $upd = mysql_query("UPDATE " . LINKS_CAT_TABLE . " SET position = position + 1 WHERE cid = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</center></div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_cat", 2);
    } 


    function main_broken()
    {
        global $bgcolor1, $bgcolor2, $bgcolor3, $nuked, $language;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_link(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETELINK . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Links&page=admin&op=del&link_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "function delbroke()\n"
	. "{\n"
	. "if (confirm('" . _ERASEALLLIST . "'))\n"
	. "{document.location.href = 'index.php?file=Links&page=admin&op=del_broken';}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Links.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINLINKS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Links&amp;page=admin\">" . _NAVLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=add_link\">" . _ADDLINK . "</a> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "</b>" . _BROKENLINKS . "<b> | "
	. "<a href=\"index.php?file=Links&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>#</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>X</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _ERASE . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $i = 0;
        $l = 0;
        $sql = mysql_query("SELECT id, titre, url, broke FROM " . LINKS_TABLE . " WHERE broke > 0 ORDER BY broke DESC, cat");
        $nb_broke = mysql_num_rows($sql);

        if ($nb_broke > 0)
        {
            while (list($link_id, $titre, $url, $broke) = mysql_fetch_array($sql))
            {
                $titre = stripslashes($titre);
                $titre = htmlentities($titre);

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
                $l++;

                echo"<tr style=\"background: " . $bg . ";\">\n"
		. "<td style=\"width: 10%;\" align=\"center\">" . $l . "</td>\n"
		. "<td style=\"width: 35%;\"><a href=\"" . $url . "\" title=\"" . $url . "\" onclick=\"window.open(this.href); return false;\"><b>" . $titre . "</b></a></td>\n"
		. "<td style=\"width: 10%;\" align=\"center\">" . $broke . "</td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Links&amp;page=admin&amp;op=del_broke&amp;link_id=" . $link_id. "\"><img style=\"border: 0;\" src=\"modules/Links/images/del.gif\" alt=\"\" title=\"" . _ERASEFROMLIST . "\" /></a></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Links&amp;page=admin&amp;op=edit_link&amp;link_id=" . $link_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISLINK . "\" /></a></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_link('" . addslashes($titre) . "', '" . $link_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISLINK . "\" /></a></td></tr>\n";
            } 
        } 
        else
	{
            echo "<tr><td align=\"center\" colspan=\"6\">" . _NOLINKINDB . "</td></tr>\n";
	}

        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"javascript:delbroke();\"><b>" . _ERASELIST . "</b></a> ]</div>\n"
	. "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Links&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 


    function del_broke($link_id)
    {
        global $nuked;

        $sql = mysql_query("UPDATE " . LINKS_TABLE . " SET broke = 0 WHERE id = '" . $link_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LINKERASED . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_broken", 2);
    } 


    function del_broken()
    {
        $sql = mysql_query("UPDATE " . LINKS_TABLE . " SET broke = 0");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LISTERASED . "</div><br /><br />";
        redirect("index.php?file=Links&page=admin&op=main_broken", 2);
    } 


    switch ($op)
    {
        case "edit_link":
            edit_link($link_id);
            break;

        case "add_link":
            add_link();
            break;

        case "del":
            del($link_id);
            break;

        case "add":
            add($titre, $description, $webmaster, $country, $cat, $url);
            break;

        case "modif_link":
            modif_link($link_id, $titre, $description, $webmaster, $country, $cat, $count, $url);
            break;

        case "main":
            main();
            break;

        case "send_cat":
            send_cat($titre, $description, $parentid, $position);
            break;

        case "add_cat":
            add_cat();
            break;

        case "main_cat":
            main_cat();
            break;

        case "edit_cat":
            edit_cat($cid);
            break;

        case "modif_cat":
            modif_cat($cid, $titre, $description, $parentid, $position);
            break;

        case "del_cat":
            del_cat($cid);
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($max_liens);
            break;

        case "modif_position":
            modif_position($cid, $method);
            break;

        case "main_broken":
            main_broken();
            break;

        case "del_broke":
            del_broke($link_id);
            break;

        case "del_broken":
            del_broken();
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