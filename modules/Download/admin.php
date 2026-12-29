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
translate("modules/Download/lang/" . $language . ".lang.php");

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
    function add_file()
    {
        global $nuked, $language, $bgcolor3;

        $upload_max_filesize = @ini_get('upload_max_filesize');
        $file_uploads = @ini_get('file_uploads');
	
	if ($file_uploads == 1 && $upload_max_filesize != "")
	{
	    list($maxfilesize) = split('M', $upload_max_filesize);
	    $upload_status = "(" . _MAX . " : " . $maxfilesize . "&nbsp;" . _MO . ")";
	}
	else
	{
	    $upload_status = "";
	}

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Download&amp;page=admin\">" . _DOWNLOAD . "</a> | "
	. "</b>" . _ADDFILE . "<b> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Download&amp;page=admin&amp;op=send_file\" enctype=\"multipart/form-data\" onsubmit=\"backslash('dl_texte');BBcode_close('dl_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\">\n";

        select_cat();

        echo "</select></td></tr>\n"
	. "<tr><td align=\"left\" colspan=\"2\"><b>" . _AUTOR . " :</b> <input type=\"text\" name=\"autor\" size=\"40\" /></td></tr>\n"
	. "<tr><td align=\"left\"><b>" . _SITE . " :</b> <input type=\"text\" name=\"site\" size=\"55\" value=\"http://\" /></td></tr>\n"
	. "<tr><td align=\"center\">\n";

        buttonBB("dl_texte");

        echo"</td></tr><tr><td align=\"center\">\n";

        smiley("dl_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " : </b><br />\n"
	. "<textarea id=\"dl_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('dl_texte');\" onclick=\"storeCaret('dl_texte');\" onkeyup=\"storeCaret('dl_texte');\"></textarea></td></tr>\n"
	. "<tr><td align=\"left\"><b>" . _SIZE . " :  </b><input type=\"text\" name=\"size\" size=\"5\" /> (" . _KO . ")"
	. "&nbsp;<b>" . _LEVEL . " :</b> <select name=\"level\">\n"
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
	. "<tr><td><b>" . _COMPATIBLE . " :</b> <input type=\"text\" name=\"comp\" size=\"45\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLFILE . " :</b> <input type=\"text\" name=\"url\" size=\"55\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _URL2 . " :</b> <input type=\"text\" name=\"url2\" size=\"55\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _URL3 . " :</b> <input type=\"text\" name=\"url3\" size=\"55\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _UPFILE . " :</b>&nbsp;" . $upload_status . " <br /><input type=\"file\" name=\"copy\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_file\" value=\"1\" /> " . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _CAPTURE . " :</b> <input type=\"text\" name=\"screen\" size=\"42\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _UPIMG . " :</b> <br /><input type=\"file\" name=\"screen2\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" /> " . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" value=\"" . _ADDTHISFILE . "\" /></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_file($date, $size, $titre, $description, $cat, $url, $url2, $url3, $level, $autor, $site, $comp, $screen, $screen2, $copy, $ecrase_file, $ecrase_screen)
    {
        global $nuked;

        $description = addslashes($description);
        $titre = addslashes($titre);
        $autor = addslashes($autor);
        $comp = addslashes($comp);

        $date = time();
        $taille = str_replace(",", ".", $size);

        if ($site == "http://") $site = "";
        if ($url == "http://") $url = "";
        if ($url2 == "http://") $url2 = "";
        if ($url3 == "http://") $url3 = "";
        if ($screen == "http://") $screen = "";

        if ($site != "" && !eregi("http://", $site))
        {
            $site = "http://" . $site;
        } 

        $racine_up = "upload/Download/";
        $racine_down = "";

        if ($_FILES['copy']['name'] != "")
        {
            $filename = $_FILES['copy']['name'];
            $filesize = $_FILES['copy']['size'];
            $taille = $filesize / 1024;
            $taille = (round($taille * 100)) / 100;
            $url_file = $racine_up . $filename;

            if (!is_file($url_file) || $ecrase_file == 1)
            {
                if (!eregi("\.php", $filename) && !eregi("\.htm", $filename) && !eregi("\.[a-z]htm", $filename) && $filename != ".htaccess")
                {
		    move_uploaded_file($_FILES['copy']['tmp_name'], $url_file) or die ("Upload file failed !!!");
                    @chmod ($url_file, 0644);
                }
                else
                {
                    echo "<br /><br /><div style=\"text-align: center;\">Unauthorized file !!!</div><br /><br />";
                    redirect("index.php?file=Download&page=admin&op=add_file", 2);
                    closetable();
                    footer();
                    exit();
                }
            } 
            else
            {
                $deja_file = 1;
            }

            $url_full = $racine_down . $url_file;
            $url_full = $url_file;

            if ($url == "") $url = $url_full;
            else if ($url2 == "") $url2 = $url_full;
            else if ($url3 == "") $url3 = $url_full;
            else $url = $url_full;	
        } 

        if ($_FILES['screen2']['name'] != "")
        {
            $screenname = $_FILES['screen2']['name'];
	    $ext = strrchr($screenname, ".");
	    $ext = substr($screenname, 1);
            $filename2 = str_replace($ext, "", $screenname);
            $url_screen = $racine_up . $filename2 . $ext;

            if (!is_file($url_screen) || $ecrase_screen == 1)
            {
                if (!eregi("\.php", $screenname) && !eregi("\.htm", $screenname) && !eregi("\.[a-z]htm", $screenname) && (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)))
                {
                    move_uploaded_file($_FILES['screen2']['tmp_name'], $url_screen) or die ("Upload screen failed !!!");
                    @chmod ($url_screen, 0644);
		}
		else
		{
                    echo "<br /><br /><div style=\"text-align: center;\">No image file !!!</div><br /><br />";
                    redirect("index.php?file=Download&page=admin&op=add_file", 2);
                    closetable();
                    footer();
                    exit();
		}
            } 
            else
            {
                $deja_screen = 1;
            }

            $url_full_screen = $racine_down . $url_screen;
            $screen = $url_full_screen;
        } 

        if ($deja_file == 1 || $deja_screen == 1)
        {
            echo "<br /><br /><div style=\"text-align: center;\">";

            if ($deja_file == 1) echo _DEJAFILE;
            if ($deja_screen == 1) echo "&nbsp;" . _DEJASCREEN;

            echo "<br />" . _REPLACEIT . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
        } 
        else if ($url != "" && $titre != "")
        {
            $sql = mysql_query("INSERT INTO " . DOWNLOAD_TABLE . " ( `date` , `taille` , `titre` , `description` , `type` , `url` , `url2`  , `url3` , `level`, `autor` , `url_autor`  , `comp` , `screen` )  VALUES ( '" . $date . "' , '" . $taille . "' , '" . $titre . "' , '" . $description . "' , '" . $cat . "' , '" . $url . "' , '" . $url2 . "' , '" . $url3 . "' , '" . $level ."' , '" . $autor . "' , '" . $site . "' , '" . $comp . "' , '" . $screen . "' )");
            echo "<br /><br /><div style=\"text-align: center;\">" . _FILEADD . "</div><br /><br />";
            redirect("index.php?file=Download&page=admin", 2);
        } 
        else
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _URLORTITLEFAILDED . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
        } 

    } 

    function del_file($did)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . DOWNLOAD_TABLE . " WHERE id = '" . $did . "'");
        $del_com = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE im_id = '" . $did . "' AND module = 'Download'");
        $del_vote = mysql_query("DELETE FROM " . VOTE_TABLE . " WHERE vid = '" . $did . "' AND module = 'Download'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _FILEDEL . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin", 2);
    } 

    function edit_file($did)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT titre, description, type, taille, url, url2, url3, count, level, screen, autor, url_autor, comp  FROM " . DOWNLOAD_TABLE . " WHERE id = '" . $did . "'");
        list($titre, $description, $cat, $taille, $url, $url2, $url3, $count, $level, $screen, $autor, $url_autor, $comp) = mysql_fetch_array($sql);
        $description = stripslashes($description);
        $titre = stripslashes($titre);
        $autor = stripslashes($autor);
        $comp = stripslashes($comp);

        $upload_max_filesize = @ini_get('upload_max_filesize');
        $file_uploads = @ini_get('file_uploads');
	
	if ($file_uploads == 1 && $upload_max_filesize != "")
	{
	    list($maxfilesize) = split('M', $upload_max_filesize);
	    $upload_status = "(" . _MAX . " : " . $maxfilesize . "&nbsp;" . _MO . ")";
	}
	else
	{
	    $upload_status = "";
	}

	if ($cat == 0 || !$cat)
	{
            $cid = 0;
            $cat_name = _NONE;
	}
	else
	{
            $cid = $cat;
            $sql2 = mysql_query("SELECT titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $cat . "'");
            list($cat_name) = mysql_fetch_array($sql2);
            $cat_name = stripslashes($cat_name);
            $cat_name = htmlentities($cat_name);
	}

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Download&amp;page=admin&amp;op=modif_file\" enctype=\"multipart/form-data\" onsubmit=\"backslash('dl_texte');BBcode_close('dl_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"40\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"" . $cid . "\">" . $cat_name . "</option>\n";

        select_cat();

        echo "</select></td></tr>\n"
	. "<tr><td align=\"left\" colspan=\"2\"><b>" . _AUTOR . " :</b> <input type=\"text\" name=\"autor\" size=\"40\" value=\"" . $autor . "\" /></td></tr>\n"
	. "<tr><td align=\"left\"><b>" . _SITE . " :</b> <input type=\"text\" name=\"site\" size=\"55\" value=\"" . $url_autor . "\" /></td></tr>\n"
	. "<tr><td align=\"center\">\n";

        buttonBB("dl_texte");

        echo"</td></tr><tr><td align=\"center\">\n";

        smiley("dl_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " : </b><br />\n"
	. "<textarea id=\"dl_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('dl_texte');\" onclick=\"storeCaret('dl_texte');\" onkeyup=\"storeCaret('dl_texte');\">" . $description . "</textarea></td></tr>\n"
	. "<tr><td><b>" . _DOWNLOADED . "</b> : <input type=\"text\" name=\"count\" size=\"7\" value=\"" . $count . "\" />&nbsp;<b>" . _SIZE . " :  </b><input type=\"text\" name=\"taille\" size=\"5\" value=\"" . $taille . "\" /> (" . _KO . ")"
	. "&nbsp;<b>" . _LEVEL . " :</b> <select name=\"level\"><option>" . $level . "</option>\n"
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
	. "<tr><td><b>" . _COMPATIBLE . " :</b> <input type=\"text\" name=\"comp\" size=\"45\" value=\"" . $comp . "\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLFILE . " :</b> <input type=\"text\" name=\"url\" size=\"55\" value=\"" . $url . "\" /></td></tr>\n"
	. "<tr><td><b>" . _URL2 . " :</b> <input type=\"text\" name=\"url2\" size=\"55\" value=\"" . $url2 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _URL3 . " :</b> <input type=\"text\" name=\"url3\" size=\"55\" value=\"" . $url3 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _UPFILE . " :</b>&nbsp;" . $upload_status . " <br /><input type=\"file\" name=\"copy\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_file\" value=\"1\" /> " . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _CAPTURE . " :</b> <input type=\"text\" name=\"screen\" size=\"42\" value=\"" . $screen . "\" /></td></tr>\n"
	. "<tr><td><b>" . _UPIMG . " :</b> <br /><input type=\"file\" name=\"screen2\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" /> " . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"did\" value=\"" . $did . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" value=\"" . _MODIFFILE . "\" /></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

    } 

    function modif_file($did, $date, $taille, $titre, $description, $cat, $count, $url, $url2, $url3, $level, $autor, $site, $comp, $screen, $screen2, $copy, $ecrase_file, $ecrase_screen)
    {
        global $nuked;

        $description = addslashes($description);
        $titre = addslashes($titre);
        $autor = addslashes($autor);
        $comp = addslashes($comp);

        $day = time();
        $taille = str_replace(",", ".", $taille);

        if ($site == "http://") $site = "";
        if ($url == "http://") $url = "";
        if ($url2 == "http://") $url2 = "";
        if ($url3 == "http://") $url3 = "";
        if ($screen == "http://") $screen = "";

        if ($site != "" && !eregi("http://", $site))
        {
            $site = "http://" . $site;
        } 

        $racine_up = "upload/Download/";
        $racine_down = "";

        if ($_FILES['copy']['name'] != "")
        {
            $filename = $_FILES['copy']['name'];
            $filesize = $_FILES['copy']['size'];
            $taille = $filesize / 1024;
            $taille = (round($taille * 100)) / 100;
            $url_file = $racine_up . $filename;

            if (!is_file($url_file) || $ecrase_file == 1)
            {
                if (!eregi("\.php", $filename) && !eregi("\.htm", $filename) && !eregi("\.[a-z]htm", $filename) && $filename != ".htaccess")
                {
		    move_uploaded_file($_FILES['copy']['tmp_name'], $url_file) or die ("Upload file failed !!!");
                    @chmod ($url_file, 0644);
                }
                else
                {
                    echo "<br /><br /><div style=\"text-align: center;\">Unauthorized file !!!</div><br /><br />";
                    redirect("index.php?file=Download&page=admin&op=edit_file&did=" . $did, 2);
                    closetable();
                    footer();			
                    exit();
                }
            } 
            else
            {
                $deja_file = 1;
            }

            $url_full = $racine_down . $url_file;
            $url_full = $url_file;

            if ($url == "") $url = $url_full;
            else if ($url2 == "") $url2 = $url_full;
            else if ($url3 == "") $url3 = $url_full;
            else $url = $url_full;
        } 

        if ($_FILES['screen2']['name'] && $url)
        {

            $screenname = $_FILES['screen2']['name'];
	    $ext = strrchr($screenname, ".");
	    $ext = substr($screenname, 1);
            $filename2 = str_replace($ext, "", $screenname);
            $url_screen = $racine_up . $filename2 . $ext;

            if (!is_file($url_screen) || $ecrase_screen == 1)
            {
                if (!eregi("\.php", $screenname) && !eregi("\.htm", $screenname) && !eregi("\.[a-z]htm", $screenname) && (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)))
                {
                    move_uploaded_file($_FILES['screen2']['tmp_name'], $url_screen) or die ("Upload screen failed !!!");
                    @chmod ($url_screen, 0644);
		}
		else
		{
                    echo "<br /><br /><div style=\"text-align: center;\">No image file !!!</div><br /><br />";
                    redirect("index.php?file=Download&page=admin&op=edit_file&did=" . $did, 2);
                    closetable();
                    footer();
                    exit();
		}
            } 
            else
            {
                $deja_screen = 1;
            }

            $url_full_screen = $racine_down . $url_screen;
            $screen = $url_full_screen;
        } 

        if ($deja_file == 1 || $deja_screen == 1)
        {
            echo "<br /><br /><div style=\"text-align: center;\">";

            if ($deja_file == 1) echo _DEJAFILE;
            if ($deja_screen == 1) echo "&nbsp;" . _DEJASCREEN;

            echo "<br />" . _REPLACEIT . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
        } 
        else if ($url != "" && $titre != "")
        {
            $sql = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET titre = '" . $titre . "', description = '" . $description . " ', type = '" . $cat . "', count = '" . $count . "', url = '" . $url . "', url2 = '" . $url2 . "', url3 = '" . $url3 . "', taille = '" . $taille . "', level = '" . $level . "', edit = '" . $day . "', autor = '" . $autor . "', url_autor = '" . $site . "', comp = '" . $comp . "', screen = '" . $screen . "' WHERE id = '" . $did . "'");
            echo "<br /><br /><div style=\"text-align: center;\">" . _FILEEDIT . "</div><br /><br />";
            redirect("index.php?file=Download&page=admin", 2);
        } 
        else
	{
	 echo "<br /><br /><div style=\"text-align: center;\">" . _URLORTITLEFAILDED . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
	}
    } 

    function main_broken()
    {
        global $bgcolor1, $bgcolor2, $bgcolor3, $nuked, $language;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delfile(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEFILE . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Download&page=admin&op=del_file&did='+id;}\n"
	. "}\n"
    	. "\n"
	. "function delbroke()\n"
	. "{\n"
	. "if (confirm('" . _ERASEALLLIST . "'))\n"
	. "{document.location.href = 'index.php?file=Download&page=admin&op=del_broken';}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Download&amp;page=admin\">" . _DOWNLOAD . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=add_file\">" . _ADDFILE . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "</b>" . _BROKENLINKS . "<b> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>#</b></td>\n"
	. "<td colspan=\"2\" style=\"width: 35%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>X</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _ERASE . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DELETE . "</b></td></tr>\n";

        $i = 0;
        $l = 0;
        $sql = mysql_query("SELECT id, titre, url, broke FROM " . DOWNLOAD_TABLE . " WHERE broke > 0 ORDER BY broke DESC, type");
        $nb_broke = mysql_num_rows($sql);

        if ($nb_broke > 0)
        {
            while (list($did, $titre, $url, $broke) = mysql_fetch_array($sql))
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
		. "<td style=\"width: 30%;\"><b>" . $titre . "</b></td><td style=\"width: 5%;\" align=\"center\"><a href=\"" . $url . "\" onclick=\"window.open(this.href); return false;\"><img style=\"border: 0;\" src=\"modules/Download/images/download.gif\" alt=\"\" title=\"" . $url . "\" /></a></td>\n"
		. "<td style=\"width: 10%;\" align=\"center\">" . $broke . "</td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Download&amp;page=admin&amp;op=del_broke&amp;did=" . $did. "\"><img style=\"border: 0;\" src=\"modules/Download/images/del.gif\" alt=\"\" title=\"" . _ERASEFROMLIST . "\" /></a></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Download&amp;page=admin&amp;op=edit_file&amp;did=" . $did . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISFILE . "\" /></a></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:delfile('" . addslashes($titre) . "', '" . $did . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISFILE . "\" /></a></td></tr>\n";
            } 
        } 
        else
	{
            echo "<tr><td align=\"center\" colspan=\"6\">" . _NODOWNLOADINDB . "</td></tr>\n";
	}

        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"javascript:delbroke();\"><b>" . _ERASELIST . "</b></a> ]</div>\n"
	. "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Download&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function del_broke($did)
    {
        global $nuked;

        $sql = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET broke = 0 WHERE id = '" . $did . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _FILEERASED . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_broken", 2);
    } 


    function del_broken()
    {
        $sql = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET broke = 0");
        echo "<br /><br /><div style=\"text-align: center;\">" . _LISTERASED . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_broken", 2);
    } 

    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p, $orderby;

        $nb_download = 30;

        $sql3 = mysql_query("SELECT id FROM " . DOWNLOAD_TABLE);
        $nb_dl = mysql_num_rows($sql3);

        if (!$p) $p = 1;
        $start = $p * $nb_download - $nb_download;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delfile(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEFILE . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Download&page=admin&op=del_file&did='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _DOWNLOAD . "<b> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=add_file\">" . _ADDFILE . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";

        if ($orderby == "date")
        {
            $order_by = "D.id DESC";
        } 
        else if ($orderby == "name")
        {
            $order_by = "D.titre";
        } 
        else if ($orderby == "cat")
        {
            $order_by = "DC.titre, DC.parentid";
        } 
        else
        {
            $order_by = "D.id DESC";
        } 

        echo "<table width=\"100%\" cellpadding=\"2\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr><td align=\"right\">" . _ORDERBY . " : ";

        if ($orderby == "date" || !$orderby)
        {
            echo "<b>" . _DATE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Download&amp;page=admin&amp;orderby=date\">" . _DATE . "</a> | ";
        } 

        if ($orderby == "name")
        {
            echo "<b>" . _TITLE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Download&amp;page=admin&amp;orderby=name\">" . _TITLE . "</a> | ";
        } 

        if ($orderby == "cat")
        {
            echo "<b>" . _CAT . "</b>";
        } 
        else
        {
            echo "<a href=\"index.php?file=Download&amp;page=admin&amp;orderby=cat\">" . _CAT . "</a>";
        } 

        echo "&nbsp;</td></tr></table>\n";


        if ($nb_dl > $nb_download)
        {
            echo "<div>";
            $url_page = "index.php?file=Download&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_dl, $nb_download, $url_page);
            echo "</div>\n";
        } 

	echo "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 30%;\" align=\"center\" colspan=\"2\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DELETE . "</b></td></tr>\n";

        $i = 0;
        $sql = mysql_query("SELECT D.id, D.type, D.titre, D.url, D.date, DC.parentid, DC.titre  FROM " . DOWNLOAD_TABLE . " AS D LEFT JOIN " . DOWNLOAD_CAT_TABLE . " AS DC ON DC.cid = D.type ORDER BY " . $order_by . " LIMIT " . $start . ", " . $nb_download);
        while (list($did, $cat, $titre, $url, $date, $parentid, $namecat) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $namecat = stripslashes($namecat);

            $titre = htmlentities($titre);

            $date = strftime("%x", $date);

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

            if ($cat == 0)
            {
                $categorie = _NONE;
            } 
            else if ($parentid == 0)
            {
                $categorie = $namecat;
            } 
            else
            {
                $sql3 = mysql_query("SELECT titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
                list($parentcat) = mysql_fetch_array($sql3);
                $parentcat = stripslashes($parentcat);
                $categorie = $parentcat . " -> " . $namecat;
                $categorie = htmlentities($categorie);
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td style=\"width: 25%;\">" . $titre . "</td><td style=\"width: 5%;\" align=\"center\"><a href=\"" . $url . "\" onclick=\"window.open(this.href); return false;\"><img style=\"border: 0;\" src=\"modules/Download/images/download.gif\" alt=\"\" title=\"" . $url . "\" /></a></td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $categorie . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Download&amp;page=admin&amp;op=edit_file&amp;did=" . $did . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISFILE . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:delfile('" . addslashes($titre) . "', '" . $did . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISFILE . "\" /></a></td></tr>\n";
        } 

        if ($nb_dl == 0)
        {
            echo "<tr><td align=\"center\" colspan=\"6\">" . _NODOWNLOADINDB . "</td></tr>\n";
        } 

        echo "</table>\n";

        if ($nb_dl > $nb_download)
        {
            echo "<div>";
            $url_page = "index.php?file=Download&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_dl, $nb_download, $url_page);
            echo "</div>\n";
        } 

        echo "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function main_cat()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo "<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delcat(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEFILE . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Download&page=admin&op=del_cat&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Download&amp;page=admin\">" . _DOWNLOAD . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=add_file\">" . _ADDFILE . "</a> | "
	. "</b>" . _CATMANAGEMENT . "<b><br />"
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CATPARENT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _POSITION . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DELETE . "</b></td></tr>\n";

        $i = 0;
        $sql = mysql_query("SELECT cid, titre, parentid, position FROM " . DOWNLOAD_CAT_TABLE . " ORDER BY parentid, position");
        $nbcat = mysql_num_rows($sql);

        if ($nbcat > 0)
        {
            while (list($cid, $titre, $parentid, $position) = mysql_fetch_array($sql))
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

                echo "<tr style=\"background: " . $bg . ";\">\n"
                . "<td style=\"width: 35%;\" align=\"center\">" . $titre . "</td>\n"
                . "<td style=\"width: 35%;\" align=\"center\">\n";

                if ($parentid > 0)
                {
                    $sql2 = mysql_query("SELECT titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
                    list($pnomcat) = mysql_fetch_array($sql2);
                    $pnomcat = stripslashes($pnomcat);
                    $pnomcat = htmlentities($pnomcat);

                    echo "<i>" . $pnomcat . "</i>";
                } 
                else
                {
                    echo _NONE;
                } 

                echo "</td><td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Download&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=down\" title=\"" . _MOVEDOWN . "\">&lt;</a>"
                . "&nbsp;" . $position . "&nbsp;<a href=\"index.php?file=Download&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=up\" title=\"" . _MOVEUP . "\">&gt;</a></td>\n"
                . "<td align=\"center\"><a href=\"index.php?file=Download&amp;page=admin&amp;op=edit_cat&amp;cid=" . $cid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISCAT . "\" /></a></td>\n"
                . "<td align=\"center\"><a href=\"javascript:delcat('" . addslashes($titre) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a></td></tr>\n";
            } 
        } 
        else
	{
            echo "<tr><td align=\"center\" colspan=\"5\">" . _NONE . "&nbsp;" . _CAT . "&nbsp;" . _INDATABASE . "</td></tr>\n";
	}

        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Download&amp;page=admin&amp;op=add_cat\"><b>" . _ADDCAT . "</b></a> ]</div>\n"
	 . "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add_cat()
    {
        global $language, $nuked;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Download&amp;page=admin&amp;op=send_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\"><option value=\"0\">" . _NONE . "</option>\n";

        $sql = mysql_query("SELECT cid, titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $nomcat) = mysql_fetch_array($sql))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            echo "<option value=\"" . $cid . "\">" . $nomcat . "</option>\n";
        } 

        echo "</select></td></tr><tr><td><b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"0\" />\n"
	. "&nbsp;<b>" . _LEVEL . " :</b> <select name=\"level\">\n"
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
	. "<tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _CREATECAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_cat($titre, $description, $parentid, $level, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("INSERT INTO " . DOWNLOAD_CAT_TABLE . " ( `parentid` , `titre` , `description` , `level` , `position` ) VALUES ( '" . $parentid . "' , '" . $titre . "' , '" . $description . "' , '" . $level . "' , '" . $position . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATADD . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_cat", 2);
    } 

    function edit_cat($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT titre, description, parentid, level, position FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        list($titre, $description, $parentid, $level, $position) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $description = stripslashes($description);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Download&amp;page=admin&amp;op=modif_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\">\n";

        if ($parentid > 0)
        {
            $sql2 = mysql_query("SELECT cid, titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
            list($pcid, $pnomcat) = mysql_fetch_array($sql2);
            $pnomcat = stripslashes($pnomcat);
            $pnomcat = htmlentities($pnomcat);

            echo "<option value=\"" . $pcid . "\">" . $pnomcat . "</option>\n";
        } 

        echo "<option value=\"0\">" . _NONE . "</option>\n";

        $sql3 = mysql_query("SELECT cid, titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($catid, $nomcat) = mysql_fetch_array($sql3))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            if ($nomcat != $titre)
            {
                echo "<option value=\"" . $catid . "\">" . $nomcat . "</option>\n";
            } 
        } 

        echo "</select></td></tr><tr><td><b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" />\n"
	. "&nbsp;<b>" . _LEVEL . " :</b> <select name=\"level\"><option>" . $level . "</option>\n"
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
	. "<tr><td><b>" . _DESCR . " :</b> <input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\">" . $description . "</textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _MODIFTHISCAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function modif_cat($cid, $titre, $description, $parentid, $level, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("UPDATE " . DOWNLOAD_CAT_TABLE . " SET parentid = '" . $parentid . "', titre = '" . $titre . "', description = '" . $description . "', level = '" . $level . "', position = '" . $position . "' WHERE cid = '" . $cid . "'");
        $sql_file = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET level = '" . $level . "' WHERE type = '" . $cid . "'");
        $sql_cat = mysql_query("UPDATE " . DOWNLOAD_CAT_TABLE . " SET level = '" . $level . "' WHERE parentid = '" . $cid . "'");

        $sql_cat = mysql_query("SELECT cid FROM " . DOWNLOAD_CAT_TABLE . " WHERE parentid = '" . $cid . "'");
        while (list($cat_id) = mysql_fetch_array($sql_cat))
        {
            $sql_file2 = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET level = '" . $level . "' WHERE type = '" . $cat_id . "'");
	}

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_cat", 2);
    } 

    function select_cat()
    {
        global $nuked;

        $sql = mysql_query("SELECT cid, titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $titre) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            echo "<option value=\"" . $cid . "\">* " . $titre . "</option>\n";

            $sql2 = mysql_query("SELECT cid, titre FROM " . DOWNLOAD_CAT_TABLE . " WHERE parentid = '" . $cid . "' ORDER BY position, titre");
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

        $sql = mysql_query("DELETE FROM " . DOWNLOAD_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . DOWNLOAD_CAT_TABLE . " SET parentid = 0 WHERE parentid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . DOWNLOAD_TABLE . " SET type = 0 WHERE type = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATDEL . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_cat", 2);
    } 

    function main_pref()
    {
        global $nuked, $language;

        if ($nuked['hide_download'] == "on") $checked = "checked=\"checked\"";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Download.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINDOWN . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Download&amp;page=admin\">" . _DOWNLOAD . "</a> | "
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=add_file\">" . _ADDFILE . "</a> | "
	. "<a href=\"index.php?file=Download&page=admin&op=main_cat\">" . _CATMANAGEMENT . "</a><br />"
	. "<a href=\"index.php?file=Download&amp;page=admin&amp;op=main_broken\">" . _BROKENLINKS . "</a> | </b>"
	. "" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Download&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\" colspan=\"2\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td>" . _NUMBERFILE . " :</td><td><input type=\"text\" name=\"max_download\" size=\"2\" value=\"" . $nuked['max_download'] . "\" /></td></tr>\n"
	. "<tr><td>" . _HIDEDESC . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"hide_download\" value=\"on\" " . $checked . " /></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Download&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function change_pref($max_download, $hide_download)
    {
        global $nuked;

        if ($hide_download != "on") $hide_download = "off";

        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_download . "' WHERE name = 'max_download'");
        $upd2 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $hide_download . "' WHERE name = 'hide_download'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Download&page=admin", 2);
    } 

    function modif_position($cid, $method)
    {
        global $nuked;

        if ($method == "up") $upd = mysql_query("UPDATE " . DOWNLOAD_CAT_TABLE . " SET position = position - 1 WHERE cid = '" . $cid . "'");
        else if ($method == "down") $upd = mysql_query("UPDATE " . DOWNLOAD_CAT_TABLE . " SET position = position + 1 WHERE cid = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">"._CATMODIF."</div><br /><br />";
        redirect("index.php?file=Download&page=admin&op=main_cat", 2);
    } 

    switch ($op)
    {
        case "edit_file":
            edit_file($did);
            break;

        case "add_file":
            add_file();
            break;

        case "del_file":
            del_file($did);
            break;

        case "send_file":
            send_file($date, $taille, $titre, $description, $cat, $url, $url2, $url3, $level, $autor, $site, $comp, $screen, $screen2, $copy, $ecrase_file, $ecrase_screen);
            break;

        case "modif_file":
            modif_file($did, $date, $taille, $titre, $description, $cat, $count, $url, $url2, $url3, $level, $autor, $site, $comp, $screen, $screen2, $copy, $ecrase_file, $ecrase_screen);
            break;

        case "main":
            main();
            break;

        case "send_cat":
            send_cat($titre, $description, $parentid, $level, $position);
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
            modif_cat($cid, $titre, $description, $parentid, $level, $position);
            break;

        case "del_cat":
            del_cat($cid);
            break;

        case "main_broken":
            main_broken();
            break;

        case "del_broke":
            del_broke($did);
            break;

        case "del_broken":
            del_broken();
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($max_download, $hide_download);
            break;

        case "modif_position":
            modif_position($cid, $method);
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