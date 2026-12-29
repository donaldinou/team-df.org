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

global $language, $user, $cookie_captcha;
translate("modules/Comment/lang/" . $language . ".lang.php");

// Inclusion système Captcha
include_once("Includes/nkCaptcha.php");

// On determine si le captcha est actif ou non
if (_NKCAPTCHA == "off") $captcha = 0;
else if (_NKCAPTCHA == "auto" && $user[1] > 0)  $captcha = 0;
else if (_NKCAPTCHA == "auto" && isset($_COOKIE[$cookie_captcha])) $captcha = 0;
else $captcha = 1;

if ($user)
{
    $visiteur = $user[1];
} 
else
{
    $visiteur = 0;
} 

function com_index($module, $im_id)
{
    global $user, $bgcolor1, $bgcolor2, $bgcolor3, $nuked, $file, $visiteur, $language;

    $level_access = nivo_mod("Comment");
    $level_admin = admin_mod("Comment");
    $module = addslashes($module);

    if ($file == "News")
    {
        if ($visiteur >= $level_access && $level_access > -1)
        {
            echo "<div style=\"text-align: center;\">[ <a href=\"#\" onclick=\"javascript:window.open('index.php?file=Comment&amp;nuked_nude=index&amp;op=post_com&amp;im_id=" . $im_id . "&amp;module=" . $module . "','popup','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=360,height=380,top=100,left=100');return(false)\">" . _POSTCOMMENT . "</a> ]</div><br />";
        } 

      echo "<table style=\"background: " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"3\" cellspacing=\"1\">\n"
      . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width : 30%;\" align=\"center\"><b>" . _AUTHOR . "</b></td>\n"
      . "<td style=\"width : 70%;\" align=\"center\"><b>" . _COMMENT . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, titre, comment, autor, autor_id, date, autor_ip FROM " . COMMENT_TABLE . " WHERE im_id = '" . $im_id . "' AND module = '" . $module . "' ORDER BY id DESC");
    	$count = mysql_num_rows($sql);
            while (list($cid, $titre, $com, $auteur, $autor_id, $date, $auteur_ip) = mysql_fetch_array($sql))
            {	
		$test = 0;
                $date = strftime("%x %H:%M", $date);
                $com = stripslashes($com);
                $titre = stripslashes($titre);

                $titre = htmlentities($titre);
                $com = htmlentities($com);

                $titre = nk_CSS($titre);
                $com = nk_CSS($com);
                $auteur = nk_CSS($auteur);

                if($titre != "")
                {
                    $texte = "<b>" . $titre . "</b><br /><br />" .$com; 
		} 
		else
		{
		    $texte = $com;
		} 

		if($autor_id != "")
		{
			$sql_member = mysql_query("SELECT pseudo, country FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
			$test = mysql_num_rows($sql_member);
		}

		if($autor_id != "" && $test > 0)
		{
                    list($autor, $country) = mysql_fetch_array($sql_member);
                    $autor = stripslashes($autor);
		}
		else
		{
		    $autor = $auteur;
		}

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
                ."<!--\n"
                ."\n"
                . "function delmess(pseudo, id)\n"
                . "{\n"
                . "if (confirm('" . _DELCOMMENT . " '+pseudo+' ! " . _CONFIRM . "'))\n"
                . "{document.location.href = 'index.php?file=Comment&page=admin&op=del_com&cid='+id;}\n"
                . "}\n"
                ."\n"
                . "// -->\n"
                . "</script>\n";

                $admin = "<a href=\"index.php?file=Comment&amp;page=admin&amp;op=edit_com&amp;cid=" . $cid . "\"><img style=\"border : 0;\" src=\"modules/Forum/images/buttons/" . $language . "/edit.gif\" alt=\"\" title=\"" . _EDITTHISCOM . "\" /></a>"
                . "&nbsp;<a href=\"javascript:delmess('" . addslashes($autor) . "', '" . $cid . "');\"><img style=\"border : 0;\" src=\"modules/Forum/images/delete.gif\" alt=\"\" title=\"" . _DELTHISCOM . "\" /></a>";
            } 
            else
            {
                $admin = "";
            } 

            echo "<tr style=\"background: " . $bg . ";\"><td style=\"width : 30%;\" valign=\"top\"><img src=\"images/flags/" . $country . "\" alt=\"" . $country . "\" />&nbsp;<b>" . $autor . "</b>";

            if ($visiteur >= $level_admin && $level_admin > -1)
            {
                echo"<br />Ip : " . $auteur_ip;
            }
 
            if ($test > 0)
            {
                $profil = "<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($autor) . "\"><img style=\"border : 0;\" src=\"modules/Forum/images/buttons/" . $language . "/profile.gif\" alt=\"\" /></a>";
            } 
			else
            {
                $profil = "";
            }
			
			$texte = trunc_hyperlink($texte);			 
			$texte = BBcode($texte);
            $texte = icon($texte);
			
            echo "</td><td style=\"width : 70%;\"><img src=\"images/posticon.gif\" alt=\"\" /><small> " . _POSTED . " : " . $date . "</small>"
            . "<br /><br />" . $texte . "<br /><br /></td></tr><tr style=\"background: " . $bg . ";\"><td style=\"width : 30%;\">&nbsp;</td><td style=\"width : 70%;\">" . $profil . "&nbsp;" . $admin . "</td></tr>\n";
        } 

        if ($count == "0")
        {
            echo "<tr style=\"background: " . $bgcolor2 . ";\"><td align=\"center\" colspan=\"2\">" . _NOCOMMENT . "</td></tr>\n";
        } 
        echo "</table>\n";

    } 
    else if ($level_access > -1)
    {
        echo "<b>" . _COMMENTS . " :</b>";
        $sql2 = mysql_query("SELECT id FROM " . COMMENT_TABLE . " WHERE im_id = '" . $im_id . "' AND module = '" . $module . "'");
        $nb_comment = mysql_num_rows($sql2);
        echo "&nbsp;" . $nb_comment . " <small>[ <a href=\"#\" onclick=\"javascript:window.open('index.php?file=Comment&amp;nuked_nude=index&amp;op=view_com&amp;im_id=" . $im_id . "&amp;module=" . $module . "','popup','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=360,height=380,top=100,left=100');return(false)\">" . _POSTCOMMENT . "</a> ]</small>\n";
    } 
} 


function view_com($module, $im_id)
{
    global $user, $bgcolor2, $bgcolor3, $theme, $nuked, $language, $visiteur;

    if ($language == "french" && ereg("WIN", PHP_OS)) setlocale (LC_TIME, "french");
    else if ($language == "french" && ereg("BSD", PHP_OS)) setlocale (LC_TIME, "fr_FR.ISO8859-1");
    else if ($language == "french") setlocale (LC_TIME, "fr_FR");
    else setlocale (LC_TIME, $language);

    $level_access = nivo_mod("Comment");
    $level_admin = admin_mod("Comment");
    $module = addslashes($module);

    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
    . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
    . "<head><title>" . _COMMENTS . " ::</title>\n"
    . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
    . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
    . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
    . "<body style=\"background : " . $bgcolor2 . ";\">\n";

    echo "<script type=\"text/javascript\">\n"
    ."<!--\n"
    ."\n"
    . "function delmess(autor, id)\n"
    ." {\n"
    . "if (confirm('" . _DELCOMMENT . " '+autor+' ! " . _CONFIRM . "'))\n"
    . "{document.location.href = 'index.php?file=Comment&nuked_nude=index&op=del_comment&cid='+id;}\n"
    . "}\n"
    ."\n"
    . "// -->\n"
    . "</script>\n";

    $sql = mysql_query("SELECT id, titre, comment, autor, autor_id, date, autor_ip FROM " . COMMENT_TABLE . " WHERE im_id = '" . $im_id . "' AND module = '" . $module . "' ORDER BY id DESC");
    if (mysql_num_rows($sql) != 0)
    {
        while (list($cid, $titre, $com, $auteur, $autor_id, $date, $auteur_ip) = mysql_fetch_array($sql))
        {
            $date = strftime("%x %H:%M", $date);
            $com = stripslashes($com);
            $titre = stripslashes($titre);

            $titre = htmlentities($titre);
            $com = htmlentities($com);

            $titre = nk_CSS($titre);
            $com = nk_CSS($com);
            $auteur = nk_CSS($auteur);

			$com = trunc_hyperlink($com);		
            $com = BBcode($com);
            $com = icon($com);
                
            if($autor_id != "")
            {
                $sql_member = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id='" . $autor_id . "'");
                $test = mysql_num_rows($sql_member);
            }

            if($autor_id != "" && $test > 0)
            {
                list($author) = mysql_fetch_array($sql_member);
                $autor = "<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($author) . "\" onclick=\"window.open(this.href); return false;\">" . stripslashes($author) . "</a>";
            }
            else
            {
                $autor = $auteur;
            }

            echo "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\"><tr><td style=\"width: 100%;\"><b>" . $titre . "</b>";

            if ($visiteur >= $level_admin && $level_admin > -1)
            {
                echo "&nbsp;(" . $auteur_ip . ") <a href=\"index.php?file=Comment&amp;nuked_nude=index&amp;op=edit_comment&amp;cid=" . $cid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISCOM . "\" /></a>"
                . "<a href=\"javascript:delmess('" . addslashes($auteur) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCOM . "\"></a>";
            } 

            echo "</td></tr><tr><td><img src=\"images/posticon.gif\" alt=\"\" />&nbsp;" . _POSTEDBY . "&nbsp;" . $autor . "&nbsp;" . _THE . "&nbsp;" . $date . "<br /><br />" . $com . "<br /><hr style=\"height: 1px;color : " . $bgcolor3 . ";\" /></td></tr></table>\n";
        } 
    } 
    else
    {
        echo "<div style=\"text-align: center;\"><br /><br />" . _NOCOMMENT . "<br /></div>\n";
    } 

    if ($visiteur >= $level_access && $level_access > -1)
    {
		echo "<div style=\"text-align: center;\"><br /><input type=\"button\" value=\"" . _POSTCOMMENT . "\" onclick=\"document.location='index.php?file=Comment&amp;nuked_nude=index&amp;op=post_com&amp;im_id=" . $im_id . "&amp;module=" . $module . "'\" /></div>\n";
	} 

    echo "<div style=\"text-align: center;\"><br />[ <a href=\"#\" onclick=\"javascript:window.close();\"><b>" . _CLOSEWINDOW . "</b></a> ]</div></body></html>";
} 


function post_com($module, $im_id)
{
    global $user, $nuked, $bgcolor2, $theme, $visiteur, $captcha;
	
    $level_access = nivo_mod("Comment");

    if ($visiteur >= $level_access && $level_access > -1)
    {

    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
    . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
    . "<head><title>" . _POSTCOMMENT . " ::</title>\n"
    . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
    . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
    . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
    . "<body style=\"background : " . $bgcolor2 . ";\">\n";
	
    echo "<script type=\"text/javascript\">\n"
    ."<!--\n"
    . "\n"
    . "function trim(string)\n"
    . "{"
    . "return string.replace(/(^\s*)|(\s*$)/g,'');"
    . "}\n"
    . "\n"
    . "function verifchamps()\n"
    . "{\n"
    . "if (trim(document.getElementById('com_texte').value) == \"\")\n"
    . "{\n"
    . "alert('" . _NOTEXT . "');\n"
    . "return false;\n"
    . "}\n"
    . "\n"
    . "if (trim(document.getElementById('com_pseudo').value) == \"\")\n"
    . "{\n"
    . "alert('" . _NONICK . "');\n"
    . "return false;\n"
    . "}\n"
    . "return true;\n"
    . "}\n"
    . "\n"
    . "// -->\n"
    . "</script>\n";
	
    echo "<form method=\"post\" action=\"index.php?file=Comment&nuked_nude=index&op=post_comment\" onsubmit=\"backslash('com_texte');BBcode_close('com_texte'); return verifchamps();\">\n"
    . "<table width=\"100%\" cellspacing=\"1\" cellpadding=\"0\">\n"
    . "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" maxlength=\"40\" /><br /><br /></td></tr>\n"
    . "<tr><td align=\"center\">\n";

    buttonBB("com_texte");

    echo "</td></tr><tr><td align=\"center\">\n";

    smiley("com_texte");

    echo "</td></tr><tr><td><b>" . _MESSAGE . " :</b><br />"
    . "<textarea id=\"com_texte\" name=\"texte\" cols=\"58\" rows=\"10\"  onselect=\"storeCaret('com_texte');\" onclick=\"storeCaret('com_texte');\" onkeyup=\"storeCaret('com_texte');\"></textarea></td></tr>\n"
    . "<tr><td><b>" . _NICK . " :</b>";

    if ($user)
    {
        echo "&nbsp;&nbsp;<b>" . $user[2] . "</b><input id=\"com_pseudo\" type=\"hidden\" name=\"pseudo\" value=\"" . $user[2] . "\" /></td>\n";
    } 
    else
    {
        echo "<input id=\"com_pseudo\" type=\"text\" size=\"30\" name=\"pseudo\" maxlength=\"30\" /></td>\n";
    } 

    echo "</tr>";
	
	if ($captcha == 1) create_captcha(1);
	
	echo "<tr><td align=\"right\" colspan=\"2\">\n"
    . "<input type=\"hidden\" name=\"im_id\" value=\"" . $im_id . "\" />\n"
    . "<input type=\"hidden\" name=\"module\" value=\"" . $module . "\" />\n"
    . "</td></tr></table><div style=\"text-align: center;\"><input type=\"submit\" value=\"" . _SEND . "\" /><br /></div></form></body></html>";

    }
    else
    {
        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _POSTCOMMENT . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br />" . _NOENTRANCE . "</div><br /></div></body></html>";
    }
} 


function post_comment($im_id, $module, $titre, $texte, $pseudo)
{
    global $user, $nuked, $bgcolor2, $theme, $user_ip, $visiteur, $captcha;

    $level_access = nivo_mod("Comment");

    if ($visiteur >= $level_access && $level_access > -1)
    {
    	echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
    	. "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
    	. "<head><title>" . _POSTCOMMENT . " ::</title>\n"
    	. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
    	. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
    	. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
    	. "<body style=\"background : " . $bgcolor2 . ";\">\n";
		
		if ($captcha == 1 && $_POST['code_confirm'] != crypt_captcha($_POST['code']))
		{
			die ("<div style=\"text-align: center;\"><br /><br />" . _BADCODECONFIRM . "<br /><br /><a href=\"javascript:history.back()\">[ <b>" . _BACK . "</b> ]</a></div>");
		} 

    	if ($visiteur > 0)
    	{
    	    $autor = $user[2];
    	    $autor_id = $user[0];
    	} 
    	else
    	{
            $pseudo = htmlentities($pseudo, ENT_QUOTES);
            $pseudo = verif_pseudo($pseudo);
            if ($pseudo == "error1")
            {
            	die ("<div style=\"text-align: center;\"><br /><br />" . _PSEUDOFAILDED . "<br><a href=\"#\" onclick=\"history.back()\">" . _BACK . "</a></div>");
            } 
            else if ($pseudo == "error2")
            {
            	die ("<div style=\"text-align: center;\"><br /><br />" . _RESERVNICK . "<br><a href=\"#\" onclick=\"history.back()\">" . _BACK . "</a></div>");
            } 
            else if ($pseudo == "error3")
            {
            	die ("<div style=\"text-align: center;\"><br /><br />" . _BANNEDNICK . "<br><a href=\"#\" onclick=\"history.back()\">" . _BACK . "</a></div>");
            } 
            else
            {
	            $autor = $pseudo;
	            $autor_id="";
            } 
    	} 

		$flood = mysql_query("SELECT date FROM " . COMMENT_TABLE . " WHERE autor = '" . $autor . "' OR autor_ip = '" . $user_ip . "' ORDER BY date DESC LIMIT 0, 1");
        list($flood_date) = mysql_fetch_row($flood);
        $anti_flood = $flood_date + $nuked['post_flood'];

        $date = time();

        if ($date < $anti_flood && $user[1] < admin_mod("Comment"))
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _NOFLOOD . "</div><br /><br />";
            $url = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
            redirect($url, 2);
            closetable();
            footer();
            exit();
        } 

    	$titre = addslashes($titre);
    	$texte = addslashes($texte);
    	$module = addslashes($module);

    	if (strlen($titre) > 40)
    	{
             $titre = substr($titre, 0, 40) . "...";
    	} 

    	$add = mysql_query("INSERT INTO " . COMMENT_TABLE . " ( `id` , `module` , `im_id` , `autor` , `autor_id` , `titre` , `comment` , `date` , `autor_ip` ) VALUES ( '' , '" . $module . "' , '" . $im_id . "' , '" . $autor . "' , '" . $autor_id . "' , '" . $titre . "' , '" . $texte . "' , '" . $date . "' , '" . $user_ip . "')");
    	echo "<div style=\"text-align: center;\"><br /><br /><br /><b>" . _COMMENTADD . "</b>";

    	if ($module == "news")
    	{
            echo "<br /><br />[ <a href=\"#\" onclick=\"javascript:window.close();window.opener.document.location.reload(true);\">" . _CLOSEWINDOW . "</a> ]</div></body></html>";
    	} 
    	else
    	{
            echo "</div>";
            $url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
            redirect($url_redir, 2);
            echo "</body></html>";
    	}
 
    }
    else
    {
    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _POSTCOMMENT . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br />" . _NOENTRANCE . "</div><br /><br /><br />\n"
        . "<a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></body></html>";
    }
} 


function del_comment($cid)
{
    global $nuked, $user, $file, $theme, $bgcolor2, $nuked_nude, $visiteur;

    $level_admin = admin_mod("Comment");

    if ($visiteur >= $level_admin)
    {
        $sql = mysql_query("SELECT module, im_id FROM " . COMMENT_TABLE . " WHERE id = '" . $cid . "'");
        list($module, $im_id) = mysql_fetch_array($sql);

        $del = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE id = '" . $cid . "'");

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _COMMENTS . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br /><b>" . _COMMENTDEL . "</b></div>\n";

        $url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
        redirect($url_redir, 2);
        echo "</body></html>";
    } 
    else
    {
        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _COMMENTS . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br />" . _ZONEADMIN . "</div>\n";

	$url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
        redirect($url_redir, 5);
        echo "</body></html>";
    } 
} 

function modif_comment($cid, $titre, $texte, $module, $im_id)
{
    global $nuked, $user, $file, $theme, $bgcolor2, $visiteur;

    $level_admin = admin_mod("Comment");

    if ($visiteur >= $level_admin)
    {
        $sql = mysql_query("UPDATE " . COMMENT_TABLE . " SET titre = '" . $titre . "', comment = '" . $texte . "' WHERE id = '" . $cid . "'");

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _COMMENTS . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br /><b>" . _COMMENTMODIF . "</b></div>\n";

	$url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
        redirect($url_redir, 2);
        echo "</body></html>";
    } 
    else
    {
        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _COMMENTS . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br />" . _ZONEADMIN . "</div>\n";

	$url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&amp;module=" . $module;
        redirect($url_redir, 5);
        echo "</body></html>";
    } 
} 

function edit_comment($cid)
{
    global $user, $nuked, $bgcolor2, $theme, $visiteur;

    $level_admin = admin_mod("Comment");

    if ($visiteur >= $level_admin)
    {
        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _POSTCOMMENT . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n";

        $sql = mysql_query("SELECT autor, autor_id, titre, comment, autor_ip, module, im_id FROM " . COMMENT_TABLE . " WHERE id = '" . $cid . "'");
        list($auteur, $autor_id, $titre, $texte, $ip, $module, $im_id) = mysql_fetch_array($sql);
        $auteur = stripslashes($auteur);
        $texte = stripslashes($texte);
        $titre = stripslashes($titre);

        $texte = htmlentities($texte);
        $titre = htmlentities($titre);
	
	if($autor_id != "")
	{
	    $sql_member = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
	    list($autor) = mysql_fetch_array($sql_member);
	    $autor = stripslashes($autor);
	}
	else
	{
	    $autor = $auteur;
	}

        echo "<form method=\"post\" action=\"index.php?file=Comment&amp;nuked_nude=index&amp;op=modif_comment\" onsubmit=\"backslash('com_texte');BBcode_close('com_texte');\">\n"
        . "<table width=\"100%\" cellspacing=\"1\" cellpadding=\"0\">\n"
        . "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" maxlength=\"40\" value=\"" . $titre . "\" /><br /><br /></td></tr>\n"
        . "<tr><td align=\"center\">\n";

        buttonBB("com_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("com_texte");

        echo "</td></tr><tr><td><b>" . _MESSAGE . " :</b><br />\n"
        . "<textarea id=\"com_texte\" name=\"texte\" cols=\"58\" rows=\"10\"  onselect=\"storeCaret('com_texte');\" onclick=\"storeCaret('com_texte');\" onkeyup=\"storeCaret('com_texte');\">" . $texte . "</textarea></td></tr>\n"
        . "<tr><td><b>" . _NICK . " :</b> " . $autor ." ( " . $ip . " )</td></tr>\n"
        . "<tr><td align=\"right\" colspan=\"2\">\n"
        . "<input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" />\n"
        . "<input type=\"hidden\" name=\"im_id\" value=\"" . $im_id . "\" />\n"
        . "<input type=\"hidden\" name=\"module\" value=\"" . $module . "\" />\n"
        . "</td></tr></table><div style=\"text-align: center;\"><input type=\"submit\" value=\"" . _SEND . "\" /><br /><br />\n"
        . "<a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></form></body></html>";

    } 
    else
    {
        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _COMMENTS . " ::</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background : " . $bgcolor2 . ";\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><br />" . _ZONEADMIN . "</div>\n";

	$url_redir = "index.php?file=Comment&nuked_nude=index&op=view_com&im_id=" . $im_id . "&module=" . $module;
        redirect($url_redir, 5);
	echo "</body></html>";
    } 
} 

switch ($op)
{
    case"del_comment":
        del_comment($cid);
        break;

    case"modif_comment":
        modif_comment($cid, $titre, $texte, $module, $im_id);
        break;

    case "com_index":
        com_index($im, $im_id);
        break;

    case "post_com":
        post_com($module, $im_id);
        break;

    case "view_com":
        view_com($module, $im_id);
        break;

    case "post_comment":
        post_comment($im_id, $module, $titre, $texte, $pseudo);
        break;

    case "edit_comment":
        edit_comment($cid);
        break;

    default:
        break;
} 

?>