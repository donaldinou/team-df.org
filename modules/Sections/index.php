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
translate("modules/Sections/lang/" . $language . ".lang.php");

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 
$ModName = basename(dirname(__FILE__));
$level_access = nivo_mod($ModName);
if ($visiteur >= $level_access && $level_access > -1)
{
    include ("modules/Vote/index.php");
    compteur("Sections");

    function index()
    {
        global $nuked;

        opentable();

        echo "<br /><div style=\"text-align: center;\"><big><b>" . _SECTIONS . "</b></big></div>\n"
	. "<div style=\"text-align: center;\"><br />\n"
	. "[ " . _INDEXSECTIONS . " | "
	. "<a href=\"index.php?file=Sections&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSART . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPART . "</a> | "
	. "<a href=\"index.php?file=Suggest&amp;module=Sections\" style=\"text-decoration: underline\">" . _SUGGESTART . "</a> ]</div>\n";

        $sql = mysql_query("SELECT artid FROM " . SECTIONS_TABLE);
        $nb_arts = mysql_num_rows($sql);

        $sql_nbcat = mysql_query("SELECT secid FROM " . SECTIONS_CAT_TABLE);
        $nb_cat = mysql_num_rows($sql_nbcat);

        if ($nb_cat > 0)
        {
            echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"15\" cellpadding=\"5\">\n";

            $sql_cat = mysql_query("SELECT secid, secname, description FROM " . SECTIONS_CAT_TABLE . "  WHERE parentid = 0 ORDER BY position, secname");
            $test = 0;
            while (list($secid, $secname, $description) = mysql_fetch_array($sql_cat))
            {
                $secname = stripslashes($secname);
                $description = stripslashes($description);

                $secname = htmlentities($secname);
                $description = htmlentities($description);

                $description = BBcode($description);
                $description = icon($description);


                if ($secid != $last_cid)
                {
                    $test++;
                    if ($test == 1)
                    {
                        echo "<tr>";
                    } 

                    echo "<td valign=\"top\"><img src=\"modules/Sections/images/fleche.gif\" alt=\"\" /><a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $secid . "\"><b>" . $secname . "</b></a>";

                    $sql2 = mysql_query("SELECT secid FROM " . SECTIONS_TABLE . "  WHERE secid = '" . $secid . "'");
                    $nb_art = mysql_num_rows($sql2);

                    if ($nb_art > 0)
                    {
                        echo "<small>&nbsp;(" . $nb_art . ")</small>\n";
                    } 

                    if ($description != "")
                    {
                        echo "<div style=\"width: 225px;\">" . $description . "</div>\n";
                    } 
                    else
                    {
                        echo "<br />";
                    }
			
                    $sql_subcat = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . "  WHERE parentid = '" . $secid . "' ORDER BY position, secname LIMIT 0, 4");
                    $nb_subcat = mysql_num_rows($sql_subcat);

                    if ($nb_subcat > 0)
                    {
                        $t = 0;
                        while (list($sub_cat_id, $sub_cat_titre) = mysql_fetch_array($sql_subcat))
                        {
                            $sub_cat_titre = stripslashes($sub_cat_titre);
                            $sub_cat_titre = htmlentities($sub_cat_titre);
                            $t++;
                            if ($t <= 3) echo "<small><a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $sub_cat_id . "\">" . $sub_cat_titre . "</a></small>&nbsp;&nbsp;";
                            else echo "<small><a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $secid . "\">...</a></small>";
                        } 
                    } 

                    echo "</td>\n";

                    if ($test == 2)
                    {
                        $test = 0;
                        echo "</tr>\n";
                    } 
                    $last_secid = $secid;
                } 
            } 

            if ($test == 1) echo "</tr>\n";
            echo "</table>\n";
        } 
        else
	{
            echo "<br />\n";
	}

        classe("0", "0");

        if ($nb_cat > 0 || $nb_arts > 0) echo "<div style=\"text-align: center;\"><br /><small><i>( " . _THEREIS . "&nbsp;" . $nb_arts . "&nbsp;" . _ARTDB . " &amp; " . $nb_cat . "&nbsp;" . _SECDB . "&nbsp;" . _INDATABASE . " )</i></small></div><br />\n";
        else echo "<div style=\"text-align: center;\"><br />" . _NOARTINDB . "</div><br /><br />\n";

        closetable();
    } 

    function categorie($secid)
    {
        global $nuked;

        opentable();

        $sql = mysql_query("SELECT secname, description, parentid FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $secid . "'");
        list($secname, $description, $parentid) = mysql_fetch_row($sql);
        $secname = stripslashes($secname);
        $description = stripslashes($description);

        $secname = htmlentities($secname);
        $description = htmlentities($description);

        $description = BBcode($description);
        $description = icon($description);

        $sql2 = mysql_query("SELECT * FROM " . SECTIONS_TABLE . " WHERE secid = '" . $secid . "'");
        $nb_art = mysql_num_rows($sql2);

        if ($parentid > 0)
        {
            $sql_parent = mysql_query("SELECT secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $parentid . "'");
            list($parent_titre) = mysql_fetch_array($sql_parent);
            $parent_titre = stripslashes($parent_titre);
            $parent_titre = htmlentities($parent_titre);

            echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Sections\" style=\"text-decoration:none\"><big><b>" . _SECTIONS . "</b></big></b></a> &gt; <a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $parentid . "\" style=\"text-decoration:none\"><big><b>" . $parent_titre . "</b></big></a> &gt; <big><b>" . $secname . "</b></big></div><br />\n";
        } 
        else
        {
            echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Sections\" style=\"text-decoration:none\"><big><b>" . _SECTIONS . "</b></big></a> &gt; <big><b>" . $secname . "</b></big></div><br />\n";
        } 

        $sql_subcat = mysql_query("SELECT secid, secname, description FROM " . SECTIONS_CAT_TABLE . "  WHERE parentid = '" . $secid . "' ORDER BY position, secname");
        $nb_subcat = mysql_num_rows($sql_subcat);
        $count = 0;

    if ($nb_subcat > 0)
    {
        echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"15\" cellpadding=\"5\">\n";

        while (list($catid, $parentcat, $parentdesc) = mysql_fetch_array($sql_subcat))
        {
            $parentcat = stripslashes($parentcat);
            $parentdesc = stripslashes($parentdesc);

            $parentcat = htmlentities($parentcat);
            $parentdesc = htmlentities($parentdesc);

            $parentdesc = BBcode($parentdesc);
            $parentdesc = icon($parentdesc);

            $sql_nbcat = mysql_query("SELECT secid FROM " . SECTIONS_TABLE . " WHERE secid = '" . $catid . "'");
            $nb_artcat = mysql_num_rows($sql_nbcat);

            if ($catid != $last_catid)
            {
                $count++;
                if ($count == 1)
                {
                    echo "<tr>";
                } 

                echo "<td style=\"width: 225px;\" valign=\"top\"><img src=\"modules/Sections/images/fleche.gif\" alt=\"\" /><a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $catid . "\"><b>" . $parentcat . "</b></a> <small>(" . $nb_artcat . ")</small><br />" . $parentdesc . "</td>";

                if ($count == 2)
                {
                    $count = 0;
                    echo "</tr>\n";
                } 
                $last_catid = $catid;
            } 
        } 

        if ($count == 1) echo "</tr>\n";
        echo "</table>\n";

    }
    else
    {
	echo "<div style=\"text-align: center;\">" . $description . "</div><br />\n";
    } 

        classe($secid, $nb_subcat);

	echo "<br />\n";

        closetable();
    } 

    function article($artid)
    {
        global $nuked, $user, $visiteur, $p, $bgcolor3, $bgcolor2, $bgcolor1;

        opentable();

        if (($p == 1) OR ($p == ""))
        {
            $upd = mysql_query("UPDATE " . SECTIONS_TABLE . "  SET counter = counter + 1 WHERE artid = '" . $artid . "'");
        } 

        $sql = mysql_query("SELECT artid, secid, title, content, autor, autor_id, counter, bbcodeoff, smileyoff, date FROM " . SECTIONS_TABLE . "  WHERE artid = '" . $artid . "'");
        list($artid, $secid, $title, $content, $autor, $autor_id, $counter, $bbcodeoff, $smileyoff, $date) = mysql_fetch_row($sql);

        $sql2 = mysql_query("SELECT secname, parentid FROM " . SECTIONS_CAT_TABLE . "  WHERE secid = '" . $secid . "'");
        list($secname, $parentid) = mysql_fetch_row($sql2);
        $secname = stripslashes($secname);
        $secname = htmlentities($secname);

        if ($secid == 0)
        {
            $category = _NONE;
        } 
        else if ($parentid > 0)
        {
            $sql3 = mysql_query("SELECT secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $parentid . "'");
            list($parent_name) = mysql_fetch_array($sql3);
            $parent_name = stripslashes($parent_name);
            $parent_name = htmlentities($parent_name);

            $category = "<a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $parentid . "\">" . $parent_name . "</a> -&gt; <a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $secid . "\">" . $secname . "</a>";
        } 
        else
        {
            $category = "<a href=\"index.php?file=Sections&amp;op=categorie&amp;secid=" . $secid . "\">" . $secname . "</a>";
        } 

        $title = stripslashes($title);
        $content = stripslashes($content);
        $autor = stripslashes($autor);

        $title = htmlentities($title);
        $autor = htmlentities($autor);

        $words = sizeof(explode(" ", $content));

        if ($bbcodeoff == 0)
        {
            $content = htmlentities($content);
            $content = BBcode($content);
        }
	else
	{
            $content = htmlentities($content, ENT_NOQUOTES);
            $content = eregi_replace("&lt;", "<", $content);
            $content = eregi_replace("&gt;", ">", $content);
	}

        if ($smileyoff == 0)
        {
            $content = icon($content);
        } 


        if ($autor_id != "")
        {
            $sql4 = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
            $test = mysql_num_rows($sql4);
        }

        if ($autor_id != "" && $test > 0)
        {
            list($auteur) = mysql_fetch_array($sql4);
            $auteur = "<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($auteur) . "\">" . $auteur . "</a>";
        } 
        else
        {
            $auteur = $autor;
        }

        $contentpages = explode("(--pagebreak--)", $content);
        $pageno = count($contentpages);
        if ($p == "" || $p < 1) $p = 1;
        if ($p > $pageno) $p = $pageno;
        $arrayelement = (int)$p;
        $arrayelement --;

        if ($date != "") $date = strftime("%x %H:%M", $date);

        if ($visiteur >= admin_mod("Sections"))
        {
            echo"<script type=\"text/javascript\">\n"
            ."<!--\n"
            ."\n"
            . "function delart(titre, id)\n"
            . "{\n"
            . "if (confirm('" . _DELETEART . " '+titre+' ! " . _CONFIRM . "'))\n"
            . "{document.location.href = 'index.php?file=Sections&page=admin&op=del&art_id='+id;}\n"
            . "}\n"
            . "\n"
            . "// -->\n"
            . "</script>\n";

            echo "<div style=\"text-align: right;\"><a href=\"index.php?file=Sections&amp;page=admin&amp;op=edit&amp;art_id=" . $artid . "\"><img style=\"border: 0;\" src=\"images/edition.gif\" alt=\"\" title=\"" . _EDIT . "\" /></a>"
            . "&nbsp;<a href=\"javascript:delart('" . addslashes($title) . "','" . $artid . "');\"><img style=\"border: 0;\" src=\"images/delete.gif\" alt=\"\" title=\"" . _DEL . "\" /></a></div>\n";
        } 

        include ("modules/Comment/index.php");

        echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Sections\" style=\"text-decoration:none\"><big><b>" . _SECTIONS . "</b></big></a></div><br />\n"
	. "<table width=\"100%\" border=\"0\" cellspacing=\"3\" cellpadding=\"3\">\n"
	. "<tr><td style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" align=\"center\">\n"
	. "<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">\n"
	. "<tr><td style=\"width: 5%;\">&nbsp;</td>\n"
	. "<td style=\"width: 90%;\" align=\"center\"><big><b>" . $title . "</b></big></td>\n"
	. "<td style=\"width: 5%;\" align=\"center\"><a href=\"#\" onclick=\"javascript:window.open('index.php?file=Sections&amp;nuked_nude=index&amp;op=pdf&amp;artid=" . $artid . "','projet','toolbar=yes,location=no,directories=no,scrollbars=yes,resizable=yes')\"><img style=\"border: 0;\" src=\"images/pdf.gif\" alt=\"\" title=\"" . _PDF . "\" /></a></td></tr></table></td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _CAT . " :</b> " . $category . "</td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _ADDTHE . " :</b> " . $date . "</td></tr>\n";
       
 	if ($auteur != "")
        {
           echo"<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _AUTHOR . " :</b> " . $auteur . "</td></tr>\n";
	}

	echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _READSART . " :</b> " . $counter . "</td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";

        com_index("Sections", $artid);

        echo "</td></tr><tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";

        vote_index("Sections", $artid);

        echo "</td></tr><tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";

        if ($pageno > 1)
        {
            echo _PAGE . " : " . $p . "/" . $pageno . "<br /><br />";
        } 
        else
        {
            echo "<br />";
        } 

        echo $contentpages[$arrayelement];

        if ($p >= $pageno)
        {
            $next_page = "";
        } 
        else
        {
            $next_pagenumber = $p + 1;

            if ($p != 1)
            {
                $next_page .= "";
            } 

            $next_page .= "<a href=\"index.php?file=Sections&amp;op=article&amp;artid=" . $artid . "&amp;p=" . $next_pagenumber . "\">" . _NEXTPAGE . " (" . $next_pagenumber . "/" . $pageno . ")</a>&nbsp;" 
            . "<a href=\"index.php?file=Sections&amp;op=article&amp;artid=" . $artid . "&amp;p=" . $next_pagenumber . "\"><img style=\"border: 0;\" src=\"modules/Sections/images/right.gif\" alt=\"\" title=\"" . _NEXTPAGE . "\" align=\"top\"></a>";
        } 

        if ($p <= 1)
        {
            $previous_page = "";
        } 
        else
        {
            $previous_pagenumber = $p - 1;
            $previous_page = "<a href=\"index.php?file=Sections&amp;op=article&amp;artid=" . $artid . "&amp;p=" . $previous_pagenumber . "\"><img style=\"border: 0;\" src=\"modules/Sections/images/left.gif\" alt=\"\" title=\"" . _PREVIOUSPAGE . "\"></a>"
            . "&nbsp;<a href=\"index.php?file=Sections&amp;op=article&amp;artid=" . $artid . "&amp;p=" . $previous_pagenumber . "\">" . _PREVIOUSPAGE . " (" . $previous_pagenumber . "/" . $pageno . ")</a>";
        } 

        echo "<br /><div style=\"text-align: center;\">" . $previous_page. "&nbsp;&nbsp;" . $next_page . "</div></td></tr></table><br />\n";

        closetable();
    } 

    function classe($sid, $nb_subcat)
    {
        global $nuked, $orderby, $theme, $op, $bgcolor1, $bgcolor2, $bgcolor3, $p;

        if ($op == "classe")
        {
            echo "<br /><div style=\"text-align: center;\"><big><b>" . _SECTIONS . "</b></big></div>\n"
            . "<div style=\"text-align: center;\"><br />\n"
            . "[ <a href=\"index.php?file=Sections\" style=\"text-decoration: underline\">" . _INDEXSECTIONS . "</a> | ";

            if ($orderby == "news")
            {
                echo _NEWSART . " | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Sections&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSART . "</a> | ";
            } 

            if ($orderby == "count")
            {
                echo _TOPART . " | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Sections&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPART . "</a> | ";
            } 

            echo "<a href=\"index.php?file=Suggest&amp;module=Sections\" style=\"text-decoration: underline\">" . _SUGGESTART . "</a> ]</div><br />\n";
        } 

        $nb_max = $nuked['max_sections'];
        if (!$p) $p = 1;
        $start = $p * $nb_max - $nb_max;

        if ($sid != "") $where = "WHERE S.secid = '" . $sid . "'";
	else $where = "";

        if ($orderby == "name")
        {
            $order = "ORDER BY S.title";
        } 

        else if ($orderby == "count")
        {
            $order = "ORDER BY S.counter DESC";
        } 

        else if ($orderby == "note")
        {
            $order = "ORDER BY note DESC";
        } 

        else
        {
            $orderby = "news";
            $order = "ORDER BY S.artid DESC";
        } 

        $sql = mysql_query("SELECT S.artid, S.title, S.date, S.counter, S.content, S.bbcodeoff, S.smileyoff , AVG(V.vote) AS note  FROM " . SECTIONS_TABLE . " AS S LEFT JOIN " . VOTE_TABLE . " AS V ON S.artid = V.vid AND V.module = 'Sections' " . $where . " GROUP BY S.artid " . $order);
        $nb_art = mysql_num_rows($sql);

        if ($nb_art > 1 && $sid != "")
        {
            echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\">\n"
            . "<tr><td align=\"right\"><small>" . _ORDERBY . " : ";

            if ($orderby == "news") echo "<b>" . _DATE . "</b> | ";
            else echo "<a href=\"index.php?file=Sections&amp;op=" . $op . "&amp;orderby=news&amp;secid=" . $sid . "\">" . _DATE . "</a> | ";

            if ($orderby == "count") echo "<b>" . _TOPFILE . "</b> | ";
            else echo "<a href=\"index.php?file=Sections&amp;op=" . $op . "&amp;orderby=count&amp;secid=" . $sid . "\">" . _TOPFILE . "</a> | ";

            if ($orderby == "name") echo "<b>" . _NAME . "</b> | ";
            else echo"	<a href=\"index.php?file=Sections&amp;op=" . $op . "&amp;orderby=name&amp;secid=" . $sid . "\">" . _NAME . "</a> | ";

            if ($orderby == "note") echo"<b>" . _NOTE . "</b>";
            else echo"	<a href=\"index.php?file=Sections&amp;op=" . $op . "&amp;orderby=note&amp;secid=" . $sid . "\">" . _NOTE . "</a>";

            echo "</small></td></tr></table>\n";
        } 

        if ($nb_art > 0)
        {
            if ($nb_art > $nb_max)
            {
                echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\"><tr><td>";
                $url = "index.php?file=Sections&amp;op=" . $op . "&amp;secid=" . $sid . "&amp;orderby=" . $orderby;
                number($nb_art, $nb_max, $url);
                echo "</td></tr></table>\n";
            } 

            echo "<br />";

            $sqlhot = mysql_query("SELECT artid FROM " . SECTIONS_TABLE . " ORDER BY counter DESC LIMIT 0, 10");

            $seek = mysql_data_seek($sql, $start);
            for($i = 0;$i < $nb_max;$i++)
            {
                if (list($artid, $title, $date, $counter, $content, $bbcodeoff, $smileyoff) = mysql_fetch_row($sql))
                {
                    $title = stripslashes($title);
                    $title = htmlentities($title);
                    $newsdate = time() - 604800;
                    $att = "";

                    if ($date != "" && $date > $newsdate) $att = "&nbsp;&nbsp;" . _NEW;

                    if ($content != "")
                    {
                        $content = stripslashes($content);
                        $content = str_replace("\r", "", $content);
                        $content = str_replace("\n", " ", $content);
                        if (!$bbcodeoff) $content = BBcode($content);
                        $texte = strip_tags($content);
                        $texte = str_replace("(--pagebreak--)", "", $texte);

                        if (strlen($texte) > 150)
                        {
                            $texte = substr($texte, 0, 150) . "...";
                        } 

                        $texte = htmlentities($texte);
                    } 
                    else
                    {
                        $texte = "";
                    } 

                    mysql_data_seek($sqlhot, 0);
                    while (list($id_hot) = mysql_fetch_array($sqlhot))
                    {
                        if ($artid == $id_hot && $nb_art > 1 && $counter > 9) $att .= "&nbsp;&nbsp;" . _HOT;
                    } 

                    if ($date != "") $alt = "title=\"" . _ADDTHE . "&nbsp;" . strftime("%x %H:%M", $date) . "\"";
                    else $alt = "";

                    if (is_file("themes/" . $theme . "/images/articles.gif"))
                    {
                        $img = "<img src=\"themes/" . $theme . "/images/articles.gif\" alt=\"\" " . $alt . "/>";
                    } 
                    else
                    {
                        $img = "<img src=\"modules/Sections/images/articles.gif\" alt=\"\" " . $alt . "/>";
                    } 

                    echo "<table style=\"background: " . $bgcolor3 . ";margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\" cellspacing=\"1\" cellpadding=\"0\">\n"
                    . "<tr><td><table style=\"background: " . $bgcolor2 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
                    . "<tr><td style=\"width: 100%;\">" .  $img . " <a href=\"index.php?file=Sections&amp;op=article&amp;artid=" . $artid . "\" style=\"text-decoration: none\"><big><b>" . $title . "</b></big></a>" . $att . "</td>\n"
	            . "<td><a href=\"#\" onclick=\"javascript:window.open('index.php?file=Sections&amp;nuked_nude=index&amp;op=pdf&amp;artid=" . $artid . "','projet','toolbar=yes,location=no,directories=no,scrollbars=yes,resizable=yes')\">"
	            . "<img style=\"border: 0;\" src=\"images/pdf.gif\" alt=\"\" title=\"" . _PDF . "\" /></a></td></tr>\n";

                    if ($texte != "")
                    {
                        echo "<tr><td colspan=\"2\">" . $texte . "</td></tr>\n";
                    } 

                    echo "<tr style=\"background: " . $bgcolor1 . ";\"><td colspan=\"2\">&nbsp;<b>" . _READSART . " :</b> " . $counter . "&nbsp;";

                    vote_index("Sections", $artid);

                    echo "</td></tr></table></td></tr></table><br />\n";
                } 
            } 

            if ($nb_art > $nb_max)
            {
                echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\"><tr><td>";
                $url = "index.php?file=Sections&amp;op=" . $op . "&amp;secid=" . $sid . "&amp;orderby=" . $orderby;
                number($nb_art, $nb_max, $url);
                echo "</td></tr></table>\n";
            } 

        } 
        else
        {
            if ($nb_subcat == 0 && $sid > 0) echo "<div style=\"text-align: center;\"><br />" . _NOARTS . "</div><br /><br />\n";
            if ($op == "classe") echo "<div style=\"text-align: center;\"><br />" . _NOARTINDB . "</div><br /><br />\n";
        } 
    } 



    function pdf($artid)
    {
        global $nuked;

        $sql = mysql_query("SELECT title, content, bbcodeoff, smileyoff FROM " . SECTIONS_TABLE . "  WHERE artid = '" . $artid . "'");
        list($title, $text, $bbcodeoff, $smileyoff) = mysql_fetch_row($sql);
        $title = stripslashes($title);
        $text = stripslashes($text);

        $text = "<br>" . $text;

        $text = str_replace("[code]", "<code><b>Code :</b><br>", $text);
        $text = str_replace("[/code]", "</code>", $text);
        $text = str_replace("[/quote]", "</quote>", $text);
        $text = str_replace("[quote]", "<quote><b>Citation : </b><br />", $text);
        $text = preg_replace("/\[quote=(.*?)\]/i", "<quote><b>\\1 " . _HASWROTE . " :</b><br />", $text);

        if ($bbcodeoff == 0)
        {
        $text = preg_replace("/\[color=(.*?)\](.*?)\[\/color\]/i", "<font color=\"\\1\">\\2</font>", $text);
        $text = preg_replace("/\[size=(.*?)\](.*?)\[\/size\]/i", "<font size=\"\\1\">\\2</font>", $text);
        $text = preg_replace("/\[font=(.*?)\](.*?)\[\/font\]/i", "<font face=\"\\1\">\\2</font>", $text);
        $text = preg_replace("/\[align=(.*?)\](.*?)\[\/align\]/i", "<p align=\"\\1\">\\2</p>", $text);
        $text = str_replace("[b]", "<b>", $text);
        $text = str_replace("[/b]", "</b>", $text);
        $text = str_replace("[i]", "<i>", $text);
        $text = str_replace("[/i]", "</i>", $text);
        $text = str_replace("[u]", "<u>", $text);
        $text = str_replace("[/u]", "</u>", $text);
        $text = str_replace("[li]", "<li>", $text);
        $text = str_replace("[/li]", "</li>", $text);
        $text = str_replace("[center]", "<center>", $text);
        $text = str_replace("[/center]", "</center>", $text);
        $text = str_replace("[strike]", "<strike>", $text);
        $text = str_replace("[/strike]", "</strike>", $text);
        $text = str_replace("[blink]", "", $text);
        $text = str_replace("[/blink]", "", $text);
        $text = str_replace("[flip]", "", $text);
        $text = str_replace("[/flip]", "", $text);
        $text = str_replace("[blur]", "", $text);
        $text = str_replace("[/blur]", "", $text);
        $text = preg_replace("/\[glow\](.*?)\[\/glow\]/i", "", $text);
        $text = preg_replace("/\[glow=(.*?)\](.*?)\[\/glow\]/i", "", $text);
        $text = preg_replace("/\[shadow\](.*?)\[\/shadow\]/i", "", $text);
        $text = preg_replace("/\[shadow=(.*?)\](.*?)\[\/shadow\]/i", "", $text);
        $text = preg_replace("/\[email\](.*?)\[\/email\]/i", "<a href=\"mailto:\\1\">\\1</a>", $text);
        $text = preg_replace("/\[email=(.*?)\](.*?)\[\/email\]/i", "<a href=\"mailto:\\1\">\\2</a>", $text);
        $text = preg_replace("/\[img\](.*?)\[\/img\]/i", "<img src=\"\\1\" border=\"0\">", $text);
        $text = preg_replace("/\[img=(.*?)x(.*?)\](.*?)\[\/img\]/i", "<img width=\"\\1\" height=\"\\2\" src=\"\\3\" border=\"0\">", $text);
        $text = preg_replace("/\[flash\](.*?)\[\/flash\]/i", "", $text);
        $text = preg_replace("/\[flash=(.*?)x(.*?)\](.*?)\[\/flash\]/i","", $text);
        $text = preg_replace("/\[url\]www.(.*?)\[\/url\]/i", "<a href=\"http://www.\\1\" target=\"_blank\">\\1</a>", $text);
        $text = preg_replace("/\[url\](.*?)\[\/url\]/i", "<a href=\"\\1\" target=\"_blank\">\\1</a>", $text);
        $text = preg_replace("/\[url=(.*?)\](.*?)\[\/url\]/i", "<a href=\"\\1\" target=\"_blank\">\\2</a>", $text);

	$text = str_replace("\n", "<br />", $text);
	}

	if ($smileyoff == 0)
        {
            $text = icon($text);
        } 

	$text = str_replace("<font color=\"red;\">", "<font color=\"#FF0000\">", $text);
	$text = str_replace("<font color=\"darkred\">", "<font color=\"#8B0000\">", $text);
	$text = str_replace("<font color=\"blue\">", "<font color=\"#0000FF\">", $text);
	$text = str_replace("<font color=\"darkblue\">", "<font color=\"#00008B\">", $text);
	$text = str_replace("<font color=\"orange\">", "<font color=\"#FFA500\">", $text);
	$text = str_replace("<font color=\"orange\">", "<font color=\"#FFA500\">", $text);
	$text = str_replace("<font color=\"brown\">", "<font color=\"#A52A2A\">", $text);
	$text = str_replace("<font color=\"yellow\">", "<font color=\"#FFFF00\">", $text);
	$text = str_replace("<font color=\"green\">", "<font color=\"#008000\">", $text);
	$text = str_replace("<font color=\"violet\">", "<font color=\"#EE82EE\">", $text);
	$text = str_replace("<font color=\"olive\">", "<font color=\"#808000\">", $text);
	$text = str_replace("<font color=\"cyan\">", "<font color=\"#00FFFF\">", $text);
	$text = str_replace("<font color=\"indigo\">", "<font color=\"#4B0082\">", $text);
	$text = str_replace("<font color=\"white\">", "<font color=\"#FFFFFF\">", $text);
	$text = str_replace("<font color=\"black\">", "<font color=\"#000000\">", $text);

	$text = str_replace("&quot;", "\"", $text);
	$text = str_replace("&#039;", "\'", $text);
	$text = str_replace("&agrave;", "à", $text);
	$text = str_replace("&acirc;", "â", $text);
	$text = str_replace("&eacute;", "é", $text);
	$text = str_replace("&egrave;", "è", $text);
	$text = str_replace("&ecirc;", "ê", $text);
	$text = str_replace("&ucirc;", "û", $text);

        $text = str_replace("(--pagebreak--)", _PAGEB, $text);
        $articleurl = $nuked['url'] . "/index.php?file=Sections&op=article&artid=" . $artid;

        include ('Includes/html2fpdf/html2fpdf.php');
        $sitename = $nuked['name'] . " - " . $nuked['slogan'];
        $sitename  = @html_entity_decode($sitename);

		$texte = "<h1>".$title."</h1><hr />".$text."<hr />".$sitename."<br />".$articleurl;
		$file = $sitename."_".$title;
		$file = str_replace(' ','_',$file);
		$file .= ".pdf";
		
        $pdf = new HTML2FPDF();
		$pdf->AddPage();
		$pdf->header();
        $pdf->WriteHTML($texte);
        $pdf->Output($file,D);
    } 

    switch ($op)
    {
        case "article":
            article($artid);
            break;

        case "classe":
            opentable();
            classe($sid, $nb_subcat);
            closetable();
            break;

        case "categorie":
            categorie($secid);
            break;

        case "pdf":
            pdf($artid);
            break;

        default:
            index();
            break;
    } 

} 
else if ($level_access == -1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a><br /><br /></div>";
    closetable();
} 
else if ($level_access == 1 && $visiteur == 0)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | <a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b><br /><br /></div>";
    closetable();
} 
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a><br /><br /></div>";
    closetable();
} 

?>