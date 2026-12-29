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

global $nuked, $user, $language, $forum_id, $p, $date_max;

translate("modules/Forum/lang/" . $language . ".lang.php");
include("modules/Forum/template.php");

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
$level_access = nivo_mod($ModName);
if ($visiteur >= $level_access && $level_access > -1)
{
    $nb_mess_for = $nuked['thread_forum_page'];

    if ($date_max != "")
    {
        $date_jour = time();
        $date_select = $date_jour - $date_max;
    } 

    if ($date_max != "")
    {
        $sql2 = mysql_query("SELECT forum_id FROM " . FORUM_THREADS_TABLE . " WHERE forum_id = '" . $forum_id . "' AND date > " . $date_select . " ORDER BY last_post DESC");
    } 
    else
    {
        $sql2 = mysql_query("SELECT forum_id FROM " . FORUM_THREADS_TABLE . " WHERE forum_id = '" . $forum_id . "' ORDER BY last_post DESC");
    } 

    $count = mysql_num_rows($sql2);

    if (!$p) $p = 1;
    $start = $p * $nb_mess_for - $nb_mess_for;

    $sql = mysql_query("SELECT nom, moderateurs, cat, level FROM " . FORUM_TABLE . " WHERE " . $visiteur . " >= niveau AND id = '" . $forum_id . "'");
    $level_ok = mysql_num_rows($sql);

    if ($level_ok == 0)
    {
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOACCESSFORUM . "</div><br /><br />";
    } 
    else
    {
        list($nom, $modos, $cat, $level) = mysql_fetch_array($sql);
        $nom = stripslashes($nom);
        $nom = htmlentities($nom);

        $sql_cat = mysql_query("SELECT nom FROM " . FORUM_CAT_TABLE . " WHERE id = '" . $cat . "'");
        list($cat_name) = mysql_fetch_array($sql_cat);
        $cat_name = stripslashes($cat_name);
        $cat_name = htmlentities($cat_name);

        if ($modos != "")
        {
            $moderateurs = explode('|', $modos);
            for ($i = 0;$i < count($moderateurs);$i++)
            {
                if ($i > 0) $sep = ",&nbsp;";
                $sql2 = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $moderateurs[$i] . "'");
                list($modo_pseudo) = mysql_fetch_row($sql2);
                $modo .= $sep . $modo_pseudo;
            } 
        } 
        else
        {
            $modo = _NONE;
        } 

        if ($user && $modos != "" && ereg($user[0], $modos))
        {
            $administrator = 1;
        } 
        else
        {
            $administrator = 0;
        } 

        echo "<br /><table width=\"100%\" cellspacing=\"0\" cellpadding=\"4\" border=\"0\">\n"
	 ."<tr><td><big><b>" . $nom . "</b></big><small> -  " . _MODO . " : " . $modo . "</small></td></tr>\n"
	. "<tr><td valign=\"bottom\"><a href=\"index.php?file=Forum\"><b>" . _INDEXFORUM . "</b></a> -&gt; <a href=\"index.php?file=Forum&amp;cat=" . $cat . "\"><b>" . $cat_name . "</b></a> -&gt; <b>" . $nom . "</b>\n";

        if ($count > $nb_mess_for)
        {
            echo "<br /><br />\n";
            $url_page = "index.php?file=Forum&amp;page=viewforum&amp;forum_id=" . $forum_id . "&amp;date_max=" . $date_max;
            number($count, $nb_mess_for, $url_page);
        } 

        echo "</td><td align=\"right\" valign=\"bottom\">";

        if ($level == 0 || $user[1] >= $level || $administrator == 1)
        {
            echo "<a href=\"index.php?file=Forum&amp;page=post&amp;forum_id=" . $forum_id . "\"><img style=\"border: 0;\" src=\"modules/Forum/images/buttons/" . $language . "/newthread.gif\" alt=\"\" title=\"" . _NEWSTOPIC . "\" /></a>";
        } 

        if ($user)
        {
            echo "<br /><a href=\"index.php?file=Forum&amp;op=mark&amp;forum_id=" . $forum_id . "\">" . _MARKSUBJECTREAD . "</a>";
        } 

        echo "</td></tr></table>\n"
	. "<table style=\"background: " . $color3 . ";\" width=\"100%\" cellspacing=\"1\" cellpadding=\"4\" border=\"0\">\n"
	. "<tr " . $background . "><td style=\"width: 4%;\">&nbsp;</td>\n"
    	. "<td style=\"width: 40%;\" align=\"center\"><b>" . _SUBJECTS . "</b></td>\n"
    	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _AUTHOR . "</b></td>\n"
	. "<td style=\"width: 8%;\" align=\"center\"><b>" . _ANSWERS . "</b></td>\n"
	. "<td style=\"width: 8%;\" align=\"center\"><b>" . _VIEWS . "</b></td>\n"
    	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _LASTPOST . "</b></td></tr>\n";

        if ($count == 0)
        {
            echo "<tr style=\"background: " . $color2 . ";\"><td colspan=\"6\" align=\"center\">" . _NOPOSTFORUM . "</td></tr>\n";
        } 

        if ($date_max != "")
        {
            $sql3 = mysql_query("SELECT id, titre, auteur, view, closed, annonce, sondage FROM " . FORUM_THREADS_TABLE . " WHERE forum_id = '" . $forum_id . "' AND date > " . $date_select . " ORDER BY annonce DESC, last_post DESC LIMIT " . $start . ", " . $nb_mess_for);
        } 
        else
        {
            $sql3 = mysql_query("SELECT id, titre, auteur, auteur_id, view, closed, annonce, sondage FROM " . FORUM_THREADS_TABLE . " WHERE forum_id = '" . $forum_id . "' ORDER BY annonce DESC, last_post DESC LIMIT " . $start . ", " . $nb_mess_for);
        } 

        while (list($thread_id, $titre, $auteur, $auteur_id, $nb_read, $closed, $annonce, $sondage) = mysql_fetch_row($sql3))
        {
            $sql8 = mysql_query("SELECT txt FROM " . FORUM_MESSAGES_TABLE . " WHERE thread_id = '" . $thread_id . "' ORDER BY id LIMIT 0, 1");
            list($txt) = mysql_fetch_array($sql8);
            $titre = stripslashes($titre);

            $auteur = stripslashes($auteur);
            $auteur = nk_CSS($auteur);

            $txt = stripslashes($txt);
            $txt = str_replace("\r", "", $txt);
            $txt = str_replace("\n", " ", $txt);
            $txt = BBcode($txt);

            $texte = strip_tags($txt);
            $title = strip_tags(htmlentities($titre));

            if (!eregi("[a-zA-Z0-9\?\.]", $texte))
            {
                $texte = _NOTEXTRESUME;
            } 

            if (strlen($texte) > 150)
            {
                $texte = substr($texte, 0, 150) . "...";
            } 

            $texte = htmlentities($texte);
            $texte = nk_CSS($texte);

            if (strlen($titre) > 30)
            {
                $titre_topic = "<a href=\"index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $thread_id . "\" onmouseover=\"AffBulle('" . addslashes($title) . "', '" . addslashes($texte) . "', 400)\" onmouseout=\"HideBulle()\"><b>" . htmlentities(substr($titre, 0, 30)) . "...</b></a>";
            } 
            else
            {
                $titre_topic = "<a href=\"index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $thread_id . "\" onmouseover=\"AffBulle('" . addslashes($title) . "', '" . addslashes($texte) . "', 400)\" onmouseout=\"HideBulle()\"><b>" . htmlentities($titre) . "</b></a>";
            } 

            $sql4 = mysql_query("SELECT file FROM " . FORUM_MESSAGES_TABLE . " WHERE thread_id = '" . $thread_id . "'");
            $nb_rep = mysql_num_rows($sql4) - 1;
            
            $fichier_joint = 0;
            while (list($url_file) = mysql_fetch_row($sql4))
            {	
                if ($url_file != "") $fichier_joint++;
            }

            $sql6 = mysql_query("SELECT MAX(id) FROM " . FORUM_MESSAGES_TABLE . " WHERE thread_id = '" . $thread_id . "'");
            $idmax = mysql_result($sql6, 0, "MAX(id)");

            $sql7 = mysql_query("SELECT id, date, auteur, auteur_id FROM " . FORUM_MESSAGES_TABLE . " WHERE id = '" . $idmax . "'");
            list($mess_id, $last_date, $last_auteur, $last_auteur_id) = mysql_fetch_array($sql7);
            $last_auteur = stripslashes($last_auteur);
            $last_auteur = nk_CSS($last_auteur);

            if ($user)
            {
				if (isset($_COOKIE[$cookie_forum]) && $_COOKIE[$cookie_forum] != "")
				{
					$id_read_forum = $_COOKIE[$cookie_forum];
				} else $id_read_forum = "";				
				if (eregi("[^0-9,]", $id_read_forum)) $id_read_forum = "";				
				/*if ($id_read_forum) $not_in = " AND FMT.id NOT IN (" . $id_read_forum . ") ";
				else $not_in = "";*/
				
                $req = "SELECT MAX(FMT.id) FROM " . FORUM_MESSAGES_TABLE . " AS FMT WHERE FMT.thread_id = " . $thread_id . " AND FMT.forum_id = " . $forum_id . " AND FMT.date > " . $user[4] . "";
                //echo "<!--" . $req . "-->";
                $visit = mysql_query($req);
                list($max_id_visit) = @mysql_fetch_array($visit);
				$user_visit = 0;
				if ($max_id_visit > 0)				
				{
					if ($id_read_forum)
					{
						$table_read_forum = explode(',',$id_read_forum);
						if (!in_array($max_id_visit,$table_read_forum)) $user_visit = 1;
					} 
					else $user_visit = 1;	
				}				
            } 
            else
            {
                $user_visit = 0;
            } 

            if ($user && $closed == 1 && $user_visit > 0)
            {
                $img = "<img src=\"modules/Forum/images/folder_new_lock.gif\" alt=\"\" />";
            } 
            else if ($closed == 1)
            {
                $img = "<img src=\"modules/Forum/images/folder_lock.gif\" alt=\"\" />";
            } 
            else if ($user && $nb_rep >= $nuked['hot_topic'] && $user_visit > 0)
            {
                $img = "<img src=\"modules/Forum/images/folder_new_hot.gif\" alt=\"\" />";
            } 
            else if ($user && $user_visit == 0 && $nb_rep >= $nuked['hot_topic'])
            {
                $img = "<img src=\"modules/Forum/images/folder_hot.gif\" alt=\"\" />";
            } 
            else if ($user && $user_visit > 0 && $nb_rep < $nuked['hot_topic'])
            {
                $img = "<img src=\"modules/Forum/images/folder_new.gif\" alt=\"\" />";
            } 
            else
            {
                $img = "<img src=\"modules/Forum/images/folder.gif\" alt=\"\" />";
            } 


            if ($annonce == 1)
            {
                $a_img = "<img src=\"modules/Forum/images/announce.gif\" alt=\"\" title=\"" . _ANNOUNCE . "\" />&nbsp;";
            } 
            else
            {
                $a_img = "";            
            }		

            if ($sondage == 1)
            {
                $s_img = "<img src=\"modules/Forum/images/poll.gif\" alt=\"\" title=\"" . _SURVEY . "\" />&nbsp;";
            } 
            else
            {
                $s_img = "";
            } 

            if ($fichier_joint > 0)
            {
                $f_img = "<img src=\"modules/Forum/images/clip.gif\" alt=\"\" title=\"" . _ATTACHFILE . " (" . $fichier_joint . ")\" />&nbsp;";
            } 
            else
            {
                $f_img = "";
            } 

            $title = $a_img . $s_img . $f_img . $titre_topic;

            $posts = $nb_rep + 1;
            if ($posts > $nuked['mess_forum_page'])
            {
                $topicpages = $posts / $nuked['mess_forum_page'];
                $topicpages = ceil($topicpages);

                $link_post = "index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $thread_id . "&amp;p=" . $topicpages . "#" . $mess_id;

                for ($l = 1; $l <= $topicpages; $l++)
                {
                    $pagelinks .= " <a href=\"index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $thread_id . "&amp;p=" . $l . "\">" . $l . "</a>";
                } 

                $multipage2 = "<small>( " . _PAGES . ": " . $pagelinks . " )</small>";
                $pagelinks = "";
            } 
            else
            {
                $multipage2 = "";
                $link_post = "index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $thread_id . "#" . $mess_id;
            } 

            if ($auteur_id != "")
            {
                $sql5 = mysql_query("SELECT pseudo, country FROM " . USER_TABLE . " WHERE id = '" . $auteur_id . "'");
                $test = mysql_num_rows($sql5);
                list($autor, $country) = mysql_fetch_array($sql5);

                if ($test > 0 && $autor != "")
                {
                    $initiat = "<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($autor) . "\"><b>" . $autor . "</b></a>";
                } 
                else
                {
                    $initiat = "<b>" . $auteur . "</b>";
                } 
            } 
            else
            {
                $initiat = "<b>" . $auteur . "</b>";
            } 

            echo "<tr style=\"background: " . $color2 . ";\"><td style=\"width: 4%;\" align=\"center\">" . $img . "</td>\n"
            . "<td style=\"width: 40%;\" onmouseover=\"this.style.backgroundColor='" . $color1 . "'\" onmouseout=\"this.style.backgroundColor='" . $color2 . "'\">&nbsp;" . $title . $multipage2 . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\">" . $initiat . "</td>\n"
            . "<td style=\"width: 8%;\" align=\"center\">" . $nb_rep . "</td>\n"
            . "<td style=\"width: 8%;\" align=\"center\">" . $nb_read . "</td>\n";

            if (strftime("%d %m %Y", time()) ==  strftime("%d %m %Y", $last_date)) $last_date = _FTODAY . "&nbsp;" . strftime("%H:%M", $last_date);
            else if (strftime("%d", $last_date) == (strftime("%d", time()) - 1) && strftime("%m %Y", time()) == strftime("%m %Y", $last_date)) $last_date = _FYESTERDAY . "&nbsp;" . strftime("%H:%M", $last_date);	
            else $last_date = strftime("%x %H:%M", $last_date);

            echo "<td style=\"width: 25%;\" align=\"center\">" . $last_date . "<br />\n";

            if ($last_auteur_id != "")
            {
                $sql8 = mysql_query("SELECT pseudo, country FROM " . USER_TABLE . " WHERE id = '" . $last_auteur_id . "'");
                $test1 = mysql_num_rows($sql8);
                list($last_autor, $last_country) = mysql_fetch_array($sql8);

                if ($test1 > 0 && $last_autor != "")
                {
                    echo "<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . $last_autor . "\"><b>" . $last_autor . "</b></a>";
                } 
                else
                {
                    echo "<b>" . $last_auteur . "</b>";
                } 
            } 
            else
            {
                echo "<b>" . $last_auteur . "</b>";
            } 

            echo "&nbsp;<a href=\"" . $link_post . "\"><img style=\"border: 0;\" src=\"modules/Forum/images/icon_latest_reply.gif\" alt=\"\" title=\"" . _SEELASTPOST . "\" /></a></td></tr>\n";
        } 

        echo "</table><table width=\"100%\" cellspacing=\"0\" cellpadding=\"4\" border=\"0\"><tr><td valign=\"top\">";

        if ($count > $nb_mess_for)
        {
            $url_page = "index.php?file=Forum&amp;page=viewforum&amp;forum_id=" . $forum_id . "&amp;date_max=" . $date_max;
            number($count, $nb_mess_for, $url_page);
        } 

        echo "</td><td align=\"right\" valign=\"top\">";

        if ($user)
        {
            echo "<a href=\"index.php?file=Forum&amp;op=mark&amp;forum_id=" . $forum_id . "\">" . _MARKSUBJECTREAD . "</a><br />\n";
        } 

        if ($level == 0 || $user[1] >= $level || $administrator == 1)
        {
            echo "<a href=\"index.php?file=Forum&amp;page=post&amp;forum_id=" . $forum_id . "\">"
            . "<img style=\"border: 0;\" src=\"modules/Forum/images/buttons/" . $language . "/newthread.gif\" alt=\"\" title=\"" . _NEWSTOPIC . "\" /></a>";
        } 

        echo "</td></tr></table>\n"
        . "<table cellspacing=\"0\" cellpadding=\"1\" border=\"0\">\n"
	. "<tr><td><img src=\"modules/Forum/images/folder_new.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _POSTNEW . "</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src=\"modules/Forum/images/folder_lock.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _SUBJECTCLOSE . "</td></tr>\n"
	. "<tr><td><img src=\"modules/Forum/images/folder.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _NOPOSTNEW . "</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src=\"modules/Forum/images/folder_new_hot.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _POSTNEWHOT . "</td></tr>\n"
	. "<tr><td><img src=\"modules/Forum/images/folder_new_lock.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _POSTNEWCLOSE . "</td><td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<img src=\"modules/Forum/images/folder_hot.gif\" alt=\"\" /></td><td valign=\"middle\">&nbsp;" . _NOPOSTNEWHOT . "</td></tr></table><br />\n"
        . "<table cellspacing=\"0\" cellpadding=\"1\" border=\"0\">\n"
        . "<tr><td><form method=\"post\" action=\"index.php?file=Forum&amp;page=viewforum\">\n"
        . "<div>" . _JUMPTO . " : <select name=\"forum_id\" onchange=\"submit();\">\n"
        . "<option value=\"\">" . _SELECTFORUM . "</option>";

        $sql_forum = mysql_query("SELECT nom, id FROM " . FORUM_TABLE . " WHERE cat = '" . $cat . "' ORDER BY ordre, nom");
        while (list($forum_name, $fid) = mysql_fetch_row($sql_forum))
        {
            $forum_name = stripslashes($forum_name);
            $forum_name = htmlentities($forum_name);

            echo "<option value=\"" . $fid . "\">" . $forum_name . "</option>\n";
        } 

        echo "</select></div></form></td><td>"
        . "<form method=\"post\" action=\"index.php?file=Forum&amp;page=viewforum&amp;forum_id=" . $forum_id . "\">\n"
   	. "<div>&nbsp;&nbsp;" . _SEETHETOPIC . " : <select name=\"date_max\" onchange=\"submit();\">\n"
	. "<option>" . _THEFIRST . "</option>\n"
	. "<option value=\"86400\">" . _ONEDAY . "</option>\n"
	. "<option value=\"604800\">" . _ONEWEEK . "</option>\n"
	. "<option value=\"2592000\">" . _ONEMONTH . "</option>\n"
	. "<option value=\"15552000\">" . _SIXMONTH . "</option>\n"
	. "<option value=\"31104000\">" . _ONEYEAR . "</option></select></div></form></td></tr></table><br />\n";
    } 

} 
else if ($level_access == -1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 
else if ($level_access == 1 && $visiteur == 0)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | <a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b></div><br /><br />";
} 
else
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 

closetable();

?>