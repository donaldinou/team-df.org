<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
?>
<head>
<script type="text/javascript" src="js/prototype.js"></script>
<script type="text/javascript" src="js/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="js/lightbox.js"></script>
<link rel="stylesheet" href="css/lightbox.css" type="text/css" media="screen" />
</head>
<?php
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $nuked, $language, $user;
translate("modules/Gallery/lang/" . $language . ".lang.php");
include("modules/Gallery/config.php");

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
    compteur("Gallery");

    function view_screen($sid)
    {
        global $nuked, $bgcolor2;

        $sql = mysql_query("SELECT titre, url, type, width, height FROM " . GALLERY_TABLE . " WHERE sid = '" . $sid . "'");
        list($titre, $url, $type, $width, $height) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $titre = htmlentities($titre);

        $name = strrchr($url, '/');
        $name = substr($name, 1);
        $name_enc = rawurlencode($name);
        $url = str_replace($name, $name_enc, $url);

	if($type == "image") $image = "<img style=\"border: 0;\" src=\"" . $url . "\" alt=\"\" title=\"" . _CLICTOCLOSE . "\" />";
	else if ($type == "video") $image = "<script type=\"text/javascript\">show_video('" . $width . "', '" . $height . "', '" . $url . "', 'true');</script>\n";
	else if ($type == "youtube") $image = "<script type=\"text/javascript\">show_flash('" . $width . "', '" . $height . "', '" . $url . "');</script>\n";

	echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
	. "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
	. "<head><title>" . $titre . "</title>\n"
	. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
	. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
	. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" />\n"
	. "<script type=\"text/javascript\" src=\"modules/Gallery/video.js\"></script></head>\n"
	. "<body style=\"background: " . $bgcolor2 . ";margin-top: 0px;margin-bottom: 0px;margin-left: 0px;margin-right: 0px;\">\n"
	. "<div style=\"text-align: center;\"><a href=\"javascript: self.close()\">" . $image . "</a></div></body></html>";

    } 

    function cat($cat)
    {
        global $nuked, $visiteur, $bgcolor1, $bgcolor2, $bgcolor3, $img_cat, $img_none, $image_resize, $img_video;

        $counter = 0;

        $sql = mysql_query("SELECT cid, titre, description FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cat . "' AND " . $visiteur . " >= level");
	$nb_subcat = mysql_num_rows($sql);

        if ($nb_subcat > 0)
        {
            echo "<table width=\"100%\" cellspacing=\"5\" cellpadding=\"0\" border=\"0\">\n";

            $sql = mysql_query("SELECT cid, titre, description FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cat . "' AND " . $visiteur . " >= level");
            while (list($catid, $parentcat, $parentdesc) = mysql_fetch_array($sql))
            {
                $parentcat = stripslashes($parentcat);
                $parentdesc = stripslashes($parentdesc);

                $parentcat = htmlentities($parentcat);
                $parentdesc = htmlentities($parentdesc);

                $parentdesc = BBcode($parentdesc);
                $parentdesc = icon($parentdesc);

                $sql_img = mysql_query("SELECT url, url2, date, type FROM " . GALLERY_TABLE . " WHERE cat = '" . $catid . "' ORDER BY sid DESC");
                $nb_imgcat = mysql_num_rows($sql_img);
                list($url, $url2, $date, $type) = mysql_fetch_array($sql_img);

                if ($url2 != "" && $url2 != "http://") $image = $url2;
                else if ($type == "video" || $type == "youtube")  $image = $img_video;
                else $image = $url;

                $name = strrchr($image, '/');
                $name = substr($name, 1);
                $name_enc = rawurlencode($name);
                $image = str_replace($name, $name_enc, $image);

                if ($date)
                {
                    $date = strftime("%x", $date);
                    $last_date = _LASTADD . "&nbsp;" . $date;
                } 
                else
		{
                    $last_date = "";
		}

                if ($catid != $last_catid)
                {
                    $counter++;

                    if ($counter == 1)
                    {
                        echo "<tr>";
                    } 

                    echo "<td style=\"width: 50%;\" valign=\"top\">\n"
                    . "<table style=\"background: " . $bgcolor1 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellspacing=\"1\" cellpadding=\"5\" border=\"0\">\n"
                    . "<tr><td colspan=\"2\"><a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $catid . "\"><b>" . $parentcat . "</b></a></td></tr>\n"
                    . "<tr><td style=\"width: 50px;background: " . $bgcolor2 . ";\" align=\"center\" valign=\"middle\">";

                    if ($image != "")
                    {
                        echo "<a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $catid . "\">" . img_size($image, $img_cat, $parentcat, $image_resize) . "</a>";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $catid . "\">" . img_size($img_none, $img_cat, $parentcat, $image_resize) . "</a>";
                    } 

                    echo "</td><td style=\"height: 100%;background: " . $bgcolor2 . ";\">\n"
                    . "<table cellspacing=\"0\" cellpadding=\"0\" border=\"0\">\n";

                    if ($parentdesc != "") echo "<tr><td>" . $parentdesc . "</td></tr>\n";

                    echo "<tr><td>" . $nb_imgcat . "&nbsp;" . _SCREENINDB;

                    if ($last_date != "") echo "<br />" . $last_date;

                    echo "</td></tr></table></td></tr></table></td>\n";

                    if ($counter == 2)
                    {
                        $counter = 0;
                        echo "</tr>";
                    } 

                    $last_catid = $catid;
                } 
            } 

            if ($counter == 1) echo "<td style=\"width: 50%;border: 1px solid " . $bgcolor3 . ";\">&nbsp;</td></tr>\n";

            echo "</table>\n";
        } 
    } 


    function categorie($cat)
    {
        global $nuked, $visiteur;

        opentable();
		
	$sql_cat = mysql_query("SELECT level FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $cat . "'");
	list($cat_level) = mysql_fetch_array($sql_cat);
		
	if ($visiteur >= $cat_level)
	{	
	    if ($nuked['gallery_title'] != "") $title = $nuked['gallery_title'];
	    else $title = _GALLERY;

	    $sql = mysql_query("SELECT titre, description, parentid FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $cat . "' AND " . $visiteur . " >= level");
	    list($cat_titre, $cat_desc, $parentid) = mysql_fetch_array($sql);
	    $cat_titre = stripslashes($cat_titre);
	    $cat_desc = stripslashes($cat_desc);
	
	    $cat_titre = htmlentities($cat_titre);
	    $cat_desc = htmlentities($cat_desc);
	
	    $cat_desc = BBcode($cat_desc);
	    $cat_desc = icon($cat_desc);
	
	    if ($parentid > 0)
	    {
		$sql_parent = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "' AND " . $visiteur . " >= level");
		list($parent_titre) = mysql_fetch_array($sql_parent);
		$parent_titre = stripslashes($parent_titre);
		$parent_titre = htmlentities($parent_titre);
	
		echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Gallery\" style=\"text-decoration:none\"><big><b>" . $title . "</b></big></a> &gt; <a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $parentid . "\" style=\"text-decoration:none\"><big><b>" . $parent_titre . "</b></big></a> &gt; <big><b>" . $cat_titre . "</b></big></div><br />\n";
	    } 
	    else
	    {
		echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Gallery\" style=\"text-decoration:none\"><big><b>" . $title . "</b></big></a> &gt; <big><b>" . $cat_titre . "</b></big></div><br />\n";
	    } 
	
	    if ($cat_desc != "")
	    {
		echo "<div style=\"text-align: center;\">" . $cat_desc . "</div><br />\n";
	    } 
			
	    cat($cat);
	    classe($cat);

	}
	else if ($cat_level == 1 && $visiteur == 0)
	{
	    echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | <a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b><br /><br /></div>";
	}
	else
	{
	    echo "<br /><br /><div style=\"text-align: center;\">" . _CAUTION . "</div><br /><br />";
	    redirect("index.php?file=Gallery", 3);
	}
        closetable();
    } 

    function description($sid)
    {
        global $nuked, $user, $visiteur, $orderby, $bgcolor1, $bgcolor2, $bgcolor3, $img_width, $image_resize, $autostart, $controller;
	
	$sql_cat = mysql_query("SELECT CAT.level, CAT.titre, CAT.parentid FROM " . GALLERY_CAT_TABLE . " AS CAT LEFT JOIN ". GALLERY_TABLE ."  AS GAL ON CAT.cid=GAL.cat WHERE GAL.sid = '" . $sid . "'");		
	list($cat_level, $cat_name, $parentid) = mysql_fetch_array($sql_cat);
		
	opentable();
		
	if ( $visiteur >= $cat_level)
	{	
	    if ($nuked['gallery_title'] != "") $title = $nuked['gallery_title'];
	    else $title = _GALLERY;
	
	    $upd = mysql_query("UPDATE " . GALLERY_TABLE . " SET count = count + 1 WHERE sid = '" . $sid . "'");
	
	    $sql = mysql_query("SELECT cat, titre, description, autor, url, url_file, date, count, type, width, height FROM " . GALLERY_TABLE . " WHERE sid = '" . $sid . "'");
	    list($cat, $titre, $description, $autor, $url, $url_file, $date, $count, $type, $width, $height) = mysql_fetch_array($sql);
	    $titre = stripslashes($titre);
	    $description = stripslashes($description);
	    $autor = stripslashes($autor);
	
	    $titre = htmlentities($titre);
	    $description = htmlentities($description);
	    $autor = htmlentities($autor);

	    if ($type == "video" || $type == "youtube")
	    {
		echo "<script type=\"text/javascript\" src=\"modules/Gallery/video.js\"></script>\n";

		if ($width > 0 && $width > $img_width)
		{
		    $video_w = $img_width;
		    $video_h = round(($img_width/$width)*$height);
		}
		else if ($width == 0)
		{
		    $video_w = $img_width;
		    $video_h = round($video_w/1.33);							
		}
		else
		{
		    $video_w = $width;
		    $video_h = $height;	
		}

		if ($type == "video") $image = "<script type=\"text/javascript\">show_video('" . $video_w . "', '" . $video_h . "', '" . $url . "', '" . $autostart . "');</script>\n";
		else if ($type == "youtube") $image = "<script type=\"text/javascript\">show_flash('" . $video_w . "', '" . $video_h . "', '" . $url . "');</script>\n";
	    }
	    else
	    {
		$name = strrchr($url, '/');
		$name = substr($name, 1);
		$name_enc = rawurlencode($name);
		$url = str_replace($name, $name_enc, $url);

		$image = "<a href=\"#\" onclick=\"javascript:window.open('index.php?file=Gallery&amp;nuked_nude=index&amp;op=view_screen&amp;sid=" . $sid . "','Gallery','toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=600,top=30,left=0')\">"
		. img_size($url, $img_width, _CLICTOSCREEN, $image_resize) . "</a>";
	    }

	
	    if (!$name) $name = "N/A";
	
	    if ($date) $date = strftime("%x %H:%M", $date);
	    else $date = "N/A";
	
	    if ($url_file != "") $button = "<br /><div style=\"text-align: center;\"><input type=\"button\" value=\"" . _DOWNFILE . "\" onclick=\"window.open('" . $url_file . "')\" /><div><br />\n";
	    else $button = "<br />\n";

	    $cat_name = stripslashes($cat_name);
	    $cat_name = htmlentities($cat_name);
	
	    if ($cat == 0)
	    {
		$category = _NONE;
	    } 
	    else if ($parentid > 0)
	    {
		$sql3 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "' AND " . $visiteur . " >= level");
		list($parent_name) = mysql_fetch_array($sql3);
		$parent_name = stripslashes($parent_name);
		$parent_name = htmlentities($parent_name);
	
		$category = "<a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $parentid . "\">" . $parent_name . "</a> -&gt; <a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $cat . "\">" . $cat_name . "</a>";
	    } 
	    else
	    {
		$category = "<a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $cat . "\">" . $cat_name . "</a>";
	    } 
	
	    if ($orderby == "name")
	    {
		$sql_next = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND titre > '" . $titre . "' ORDER BY titre LIMIT 0, 1");
		list($nextid) = mysql_fetch_array($sql_next);
	
		$sql_last = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND titre < '" . $titre . "' ORDER BY titre DESC LIMIT 0, 1");
		list($lastid) = mysql_fetch_array($sql_last);
	    } 
	    else if ($orderby == "count")
	    {
		$sql_next = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND count < '" . $count . "' ORDER BY count DESC LIMIT 0, 1");
		list($nextid) = mysql_fetch_array($sql_next);
	
		$sql_last = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND count > '" . $count . "' ORDER BY count LIMIT 0, 1");
		list($lastid) = mysql_fetch_array($sql_last);
	    } 
	    else if ($orderby == "note")
	    {
		$sql_note = mysql_query("SELECT AVG(vote) FROM " . VOTE_TABLE . " WHERE vid = '" . $sid . "' AND module = 'Gallery'");
		list($note) = mysql_fetch_array($sql_note);
	
		$sql_next = mysql_query("SELECT L.sid, AVG(V.vote) AS note FROM " . GALLERY_TABLE . " AS L LEFT JOIN " . VOTE_TABLE . " AS V ON L.sid = V.vid AND V.module = 'Gallery' WHERE L.cat = '" . $cat . "' GROUP BY L.sid HAVING note < '" . $note . "' ORDER BY note DESC LIMIT 0, 1");
		list($nextid) = mysql_fetch_array($sql_next);
	
		$sql_last = mysql_query("SELECT L.sid, AVG(V.vote) AS note FROM " . GALLERY_TABLE . " AS L LEFT JOIN " . VOTE_TABLE . " AS V ON L.sid = V.vid AND V.module = 'Gallery' WHERE L.cat = '" . $cat . "' GROUP BY L.sid HAVING note > '" . $note . "' ORDER BY note LIMIT 0, 1");
		list($lastid) = mysql_fetch_array($sql_last);
	    } 
	    else
	    {
		$orderby = "news";
	
		$sql_next = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND sid < '" . $sid . "' ORDER BY sid DESC LIMIT 0, 1");
		list($nextid) = mysql_fetch_array($sql_next);
	
		$sql_last = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE cat = '" . $cat . "' AND sid > '" . $sid . "' ORDER BY sid LIMIT 0, 1");
		list($lastid) = mysql_fetch_array($sql_last);
	    } 
	
	
	    if ($nextid != "") $next = "<small><a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $nextid . "&amp;orderby=" . $orderby . "\">" . _NEXTIMG . "</a> &gt;</small>";
	    if ($lastid != "") $prev = "<small>&lt; <a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $lastid . "&amp;orderby=" . $orderby . "\">" . _LASTIMG . "</a> &nbsp;</small>";
	
	    echo "<br />\n";
	
	    if ($visiteur >= admin_mod("Gallery"))
	    {
		echo"<script type=\"text/javascript\">\n"
		."<!--\n"
		."\n"
		. "function delimg(titre, id)\n"
		. "{\n"
		. "if (confirm('" . _SCREENDELETE  . " '+titre+' ! " . _CONFIRM . "'))\n"
		. "{document.location.href = 'index.php?file=Gallery&page=admin&op=del_screen&sid='+id;}\n"
		. "}\n"
		. "\n"
		. "// -->\n"
		. "</script>\n";
	
		echo "<div style=\"text-align: right;\"><a href=\"index.php?file=Gallery&amp;page=admin&amp;op=edit_screen&amp;sid=" . $sid . "\"><img style=\"border: 0;\" src=\"images/edition.gif\" alt=\"\" title=\"" . _EDIT . "\" /></a>"
		. "&nbsp;<a href=\"javascript:delimg('" . addslashes($titre) . "', '" . $sid . "');\"><img style=\"border: 0;\" src=\"images/delete.gif\" alt=\"\" title=\"" . _DEL . "\" /></a></div>\n";
	    } 
	
	    echo "<br /><div style=\"text-align: center;\"><a href=\"index.php?file=Gallery\" style=\"text-decoration:none\"><big><b>" . $title . "</b></big></a></div><br />\n"
	    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellpadding=\"20\" cellspacing=\"0\" border=\"0\">\n"
	    . "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";
		
		if ($type == "youtube")
		{
		echo "<script type=\"text/javascript\">show_flash('" . $video_w . "', '" . $video_h . "', '" . $url . "');</script>";
		}
		else if ($type == "video")
		{
		echo "<script type=\"text/javascript\">show_video('" . $video_w . "', '" . $video_h . "', '" . $url . "', '" . $autostart . "');</script>";
		}
		else { echo "<a href=\"" . $url . "\" rel=\"lightbox\">" . img_size($url, $img_width, _CLICTOSCREEN, $image_resize) . "</a>"; }
		
		echo "</td></tr></table><br />\n"
	    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\" cellpadding=\"3\" cellspacing=\"0\">\n"
	    . "<tr><td align=\"left\">" . $prev . "</td><td align=\"right\">" . $next . "</td></tr></table>\n"
	    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";\" width=\"90%\" cellpadding=\"3\" cellspacing=\"3\" border=\"0\">\n"
	    . "<tr style=\"background: " . $bgcolor2 . ";\"><td style=\"border: 1px solid " . $bgcolor3 . ";\" align=\"center\"><big><b>" . $titre . "</b></big></td></tr>\n";
	
	    if ($description != "")
	    {
		$description = BBcode($description);
		$description = icon($description);
	
		echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">" . $description . "</td></tr>\n"
		. "<tr style=\"background: " . $bgcolor2 . ";\"><td>&nbsp;</td></tr>";
	    } 
	
	    echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _CAT . " :</b> " . $category . "</td></tr>\n";
	
	    if ($autor != "") echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _AUTHOR . " :</b>  " . $autor . "</td></tr>\n";
	
	    echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _ADDTHE . " :</b>  " . $date . "</td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _FILENAME . " :</b> " . $name . "</td></tr>\n";


	    if ($type != "image" && $width != "" && $height != "") echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _RESOLUTION . " :</b> " . $width . "x" . $height . "</td></tr>\n";

	    echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _SEEN . " :</b> " . $count . "&nbsp;" . _TIMES . "</td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";
	
	    include ("modules/Comment/index.php");
	    com_index("Gallery", $sid);
	
	    echo "</td></tr><tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";
	
	    include ("modules/Vote/index.php");
	    vote_index("Gallery", $sid);
	
	    echo "</td></tr></table>" . $button;
	}
	else
	{
	    //L'utilisateur n'a pas les droits d'accès
	    echo "<br /><br /><div style=\"text-align: center;\">" . _CAUTION . "</div><br /><br />";
	    redirect("index.php?file=Gallery", 2);
	}

        closetable();
    } 

    function index()
    {
        global $nuked, $visiteur, $bgcolor1, $bgcolor2, $bgcolor3, $nb_subcat, $orderby, $p;

        if ($nuked['gallery_title'] != "")
        {
            $title = $nuked['gallery_title'];
        } 
        else
        {
            $title = _GALLERY;
        } 

        opentable();

        echo "<br /><div style=\"text-align: center;\"><big><b>" . $title . "</b></big></div>\n"
        . "<div style=\"text-align: center;\"><br />\n"
        . "[  " . _INDEXGALLERY . " | "
	. "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSIMG . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPIMG . "</a> | "
	. "<a href=\"index.php?file=Suggest&amp;module=Gallery\" style=\"text-decoration: underline\">" . _SUGGESTIMG . "</a> ]</div><br />\n";

        $sql_nbimages = mysql_query("SELECT sid FROM " . GALLERY_TABLE . "");
        $nb_images = mysql_num_rows($sql_nbimages);

        $sql_nbcat = mysql_query("SELECT cid FROM " . GALLERY_CAT_TABLE . "");
        $nb_cat = mysql_num_rows($sql_nbcat);
		
	$sql_nbcatpriv = mysql_query("SELECT cid FROM " . GALLERY_CAT_TABLE . " Where " . $visiteur . " >= level");
        $nb_catacces = mysql_num_rows($sql_nbcatpriv);
	$nb_catpriv = $nb_cat - $nb_catacces;

        if ($nb_cat > 0)
        {
            echo "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\"><tr><td>";

            $sql_cat = mysql_query("SELECT cid, titre, description FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '0' AND " . $visiteur . " >= level ORDER BY position, titre");
            while (list($cid, $titre, $description) = mysql_fetch_array($sql_cat))
            {
                $titre = stripslashes($titre);
                $description = stripslashes($description);

                $titre = htmlentities($titre);
                $description = htmlentities($description);

                $description = BBcode($description);
                $description = icon($description);

                $sql_img = mysql_query("SELECT sid, date FROM " . GALLERY_TABLE . " WHERE cat = '" . $cid . "' ORDER BY sid DESC LIMIT 0, 1");
                $nb_imgcat = mysql_num_rows($sql_img);
                list($sid, $date) = mysql_fetch_row($sql_img);

                $sql_img_tt = mysql_query("SELECT sid FROM " . GALLERY_TABLE . ", " . GALLERY_CAT_TABLE . " WHERE cat = cid AND (parentid = '" . $cid . "' OR cid = '" . $cid . "')");
                $nb_imgcat_tt = mysql_num_rows($sql_img_tt);

                $sql_nbcat = mysql_query("SELECT cid FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cid . "' AND " . $visiteur . " >= level");
                $nb_nbcat = mysql_num_rows($sql_nbcat);

                if ($date != "")
                {
                    $date = strftime("%x", $date);
                    $last_date = "" . _LASTADD . " $date";
                } 
                else
                {
                    $last_date = "";
                } 

                echo "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\" border=\"0\" style=\"border: 1px solid " . $bgcolor3 . ";\"><tr><td>\n"
                . "<table style=\"background: " . $bgcolor2 . ";\" width=\"100%\" cellspacing=\"1\" cellpadding=\"5\" border=\"0\">\n"
                . "<tr><td style=\"width: 80%;background: " . $bgcolor1 . ";\"><a href=\"index.php?file=Gallery&amp;op=categorie&amp;cat=" . $cid . "\"><big><b>" . $titre . "</b></big></a></td>\n"
                . "<td style=\"width: 10%;background: " . $bgcolor1 . ";\">" . $nb_imgcat_tt . "&nbsp;" . _SCREENINDB . "</td>\n";

                if ($nb_nbcat)
                {
                    echo "<td style=\"width: 10%;background: " . $bgcolor1 . ";\">" . $nb_nbcat . "&nbsp;" . _NBCAT . "</td>";
                } 

                echo "</tr></table></td></tr><tr><td>";

                if ($nb_nbcat == 0)
                {
                    echo "<table width=\"100%\"><tr><td>&nbsp;</td></tr><tr><td align=\"center\">" . $description . "</td></tr><tr><td>&nbsp;</td></tr></table>\n";
                } 
                else
                {
                    cat($cid);
                } 

                echo "</td></tr></table><br />\n";
            } 

            echo "</td></tr></table>\n";
        }
        else
	{
            echo "<br />";
	}

        classe("0");
         
        if ($nb_cat > 0 || $nb_images > 0) echo "<br /><div style=\"text-align: center;\"><small>( <i>" . _THEREIS . "&nbsp;" . $nb_images . "&nbsp;" . _SCREENINDB . " &amp; " . $nb_cat . "&nbsp;" . _NBCAT . "&nbsp;" . _INDATABASE . "&nbsp;". _DONT ."&nbsp;" . $nb_catpriv . "&nbsp;". _CATPRIV ."</i> )</small></div><br /><br />\n";
        else echo "<div style=\"text-align: center;\">" . _NOSCREENINDB . "</div><br /><br />\n";

        closetable();
    } 
    

    function classe($cat)
    {
	global $nuked, $visiteur, $p, $bgcolor1, $bgcolor2, $bgcolor3, $op, $orderby, $img_screen1, $img_screen2, $img_screen3, $image_resize, $img_video;
    
	$nb_img_guest = $nuked['max_img'];
	$nb_img_line = $nuked['max_img_line'];
	
	if ($cat > 0)
	{
            $sql = mysql_query("SELECT cid FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cat . "' AND " . $visiteur . " >= level");
            $nb_subcat = mysql_num_rows($sql);
	}
	else
	{
            $nb_subcat = 0;
	}

        if ($op == "classe")
        {
	
            if ($nuked['gallery_title'] != "")
            {
                $title = $nuked['gallery_title'];
            } 
            else
            {
                $title = _GALLERY;
            } 

            echo "<br /><div style=\"text-align: center;\"><big><b>" . $title . "</b></big></div>\n"
            . "<div style=\"text-align: center;\"><br />\n"
            . "[ <a href=\"index.php?file=Gallery\" style=\"text-decoration: underline\">" . _INDEXGALLERY . "</a> | ";

            if ($orderby == "news")
            {
                echo _NEWSIMG . " | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSIMG . "</a> | ";
            } 

            if ($orderby == "count")
            {
                echo _TOPIMG . " | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPIMG . "</a> | ";
            } 

            echo "<a href=\"index.php?file=Suggest&amp;module=Gallery\" style=\"text-decoration: underline\">" . _SUGGESTIMG . "</a> ]</div><br />\n";
        } 
        
	/*Modification patch Privte Gallery: ajout du controle du niveau*/
        if ($cat != "") $where = "WHERE L.cat = '" . $cat . "' AND ".$visiteur ." >= level ";
	else $where = "WHERE ".$visiteur ." >= level ";

        if ($orderby == "name")
        {
            $order = "ORDER BY L.titre";
        } 

        else if ($orderby == "count")
        {
            $order = "ORDER BY L.count DESC";
        }
 
        else if ($orderby == "note")
        {
            $order = "ORDER BY note DESC";
        } 

        else
        {
            $orderby = "news";
            $order = "ORDER BY L.sid DESC";
        } 
		
        $sql = mysql_query("SELECT L.sid, L.titre, L.url, L.url2, L.date, L.type, AVG(V.vote) AS note  FROM " . GALLERY_TABLE . " AS L LEFT JOIN " . VOTE_TABLE . " AS V ON L.sid = V.vid AND V.module = 'Gallery' " . $where . " GROUP BY L.sid " . $order);
        $count = mysql_num_rows($sql);

        if ($count > 1 && $cat != "")
        {
            echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\">\n"
            . "<tr><td align=\"right\"><small>" . _ORDERBY . " : ";

            if ($orderby == "news")
            {
                echo "<b>" . _DATE . "</b> | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=" . $op . "&amp;orderby=news&amp;cat=" . $cat . "\">" . _DATE . "</a> | ";
            }

            if ($orderby == "name")
            {
                echo "<b>" . _NAME . "</b> | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=" . $op . "&amp;orderby=name&amp;cat=" . $cat . "\">" . _NAME . "</a> | ";
            }

            if ($orderby == "count")
            {
                echo "<b>" . _TOPFILE . "</b> | ";
            } 
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=" . $op . "&amp;orderby=count&amp;cat=" . $cat . "\">" . _TOPFILE . "</a> | ";
            }

            if ($orderby == "note")
            {
                echo "<b>" . _NOTE . "</b>&nbsp;";
            }
            else
            {
                echo "<a href=\"index.php?file=Gallery&amp;op=" . $op . "&amp;orderby=note&amp;cat=" . $cat . "\">" . _NOTE . "</a>&nbsp;";
            }

            echo "</small></td></tr></table>\n";
        } 

        if ($count > 0)
        {
            if (!$p) $p = 1;
            $start = $p * $nb_img_guest - $nb_img_guest;

            echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\" cellspacing=\"5\" cellpadding=\"10\" border=\"0\">\n"
            . "<tr><td  style=\"background: " . $bgcolor1 . ";border: 1px solid " . $bgcolor3 . ";\" colspan=\"" . $nb_img_line . "\">";

            if ($count > $nb_img_guest)
            {
                $url_page = "index.php?file=Gallery&amp;op=" . $op . "&amp;cat=" . $cat . "&amp;orderby=" . $orderby;
                number($count, $nb_img_guest, $url_page);
            } 
            else
            {
                echo "&nbsp;";
            }

            echo "</td></tr>\n";

            $l = 0;
            $pourcent = 100 / $nb_img_line;
            $seek = mysql_data_seek($sql, $start);
            for($i = 0;$i < $nb_img_guest;$i++)
            {
                if (list($sid, $titre, $url, $url2, $date, $type) = mysql_fetch_row($sql))
                {
                    if ($url2 != "" && $url2 != "http://") $img = $url2;
                    else if ($type == "video" || $type == "youtube")  $img = $img_video;
                    else $img = $url;

                    if ($nb_img_line > 4)
                    {
                        $img_w = $img_screen3;
                    } 
                    else if ($nb_img_line > 3)
                    {
                        $img_w = $img_screen2;
                    } 
                    else
                    {
                        $img_w = $img_screen1;
                    } 

                    $name = strrchr($img, '/');
                    $name = substr($name, 1);
                    $name_enc = rawurlencode($name);
                    $img = str_replace($name, $name_enc, $img);

                    $titre = stripslashes($titre);
                    $titre = htmlentities($titre);

                    if ($date != "") $alt = _ADDTHE . "&nbsp;" . strftime("%x %H:%M", $date);
                    else $alt = $titre;

                    if ($sid != $last_sid)
                    {
                        $l++;
                        if ($l == 1)
                        {
                            echo "<tr>";
                        } 

                        echo "<td style=\"width: " . $pourcent . "%;background: " . $bgcolor1 . ";border: 1px solid $bgcolor3;\" align=\"center\">"               
                        . "<a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $sid . "&amp;orderby=" . $orderby . "\">" . img_size($img, $img_w, $alt, $image_resize) . "</a><br />\n"
                        . "<a href=\"index.php?file=Gallery&amp;op=description&amp;sid=" . $sid . "&amp;orderby=" . $orderby . "\"><b>" . $titre . "</b></a></td>\n";

                        if ($l == $nb_img_line)
                        {
                            $l = 0;
                            echo "</tr>";
                        } 

                        $last_sid = $sid;
                    }
                } 
            } 

            if ($l > 0)
            {
                for ($j = $l;$j < $nb_img_line;$j++)
                {
                    echo "<td style=\"width: " . $pourcent . "%;background: " . $bgcolor1 . ";border: 1px solid $bgcolor3;\">&nbsp;</td>\n";
                } 

                echo "</tr>\n";
            } 

            if ($nb_subcat == 0 && $count == 0) echo "<tr><td align=\"center\" colspan=\"$nb_img_line\">" . _NOSCREEN . "</td></tr>\n";

            echo "<tr><td style=\"background: " . $bgcolor1 . ";border: 1px solid $bgcolor3;\" colspan=\"$nb_img_line\">";

            if ($count > $nb_img_guest)
            {
                $url_page = "index.php?file=Gallery&amp;op=" . $op . "&amp;cat=" . $cat . "&amp;orderby=" . $orderby;
                number($count, $nb_img_guest, $url_page);
            } 
            else
            {		 
                echo "&nbsp;";
            }

            echo "</td></tr></table><br />\n";

        } 
        else
        {
             if ($nb_subcat == 0 && $cat > 0) echo "<div style=\"text-align: center;\"><br />" . _NOSCREEN . "</div><br /><br />\n";
             if ($op == "classe") echo "<div style=\"text-align: center;\"><br />" . _NOSCREENINDB . "</div><br /><br />\n";
        } 
    
    }


    function img_size($image, $largeur, $title, $image_resize)
    {
	if ($image_resize == "off") $test = 0;
	else if (eregi("http://", $image) && $image_resize == "local") $test = 0;
	else  $test = 1;

	if (!eregi("%20", $image) && $test == 1) list($w, $h, $t, $a) = @getimagesize($image);
	if ($w != "" && $w <= $largeur) $width = "width=\"" . $w . "\" ";
	else $width = "width=\"" . $largeur . "\" ";
	$image_resize = "<img style=\"border: 1px solid #000000;\" src=\"" . $image . "\" " . $width . "alt=\"\" title=\"" . $title . "\" />";
	return($image_resize);
    }


    switch ($op)
    {
        case "view_screen":
            view_screen($sid);
            break;

        case "description":
            description($sid);
            break;

        case "categorie":
            categorie($cat);
            break;
            
        case "classe":
            opentable();
            classe($cat);
            closetable();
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
