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
translate("modules/Gallery/lang/" . $language . ".lang.php");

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
    function add_screen()
    {
        global $language;

	include("modules/Gallery/config.php");

	echo "<script type=\"text/javascript\">\n"  
	."<!--\n"
	."\n"  
	. "function showtype(type)\n"     
	. "{\n"	
	. "if (document.getElementById('size').style.display != 'none' && type == 'image')\n"
	. "{\n"
	. "document.getElementById('size').style.display='none';\n"
	. "document.getElementById('gd').style.display='';\n"	    
	. "}\n"
	. "else\n"
	. "{\n"
	. "document.getElementById('size').style.display='';\n"	
	. "document.getElementById('gd').style.display='none';\n"	
	. "document.getElementById('img_gd').checked = false;\n"
	. "}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";
	
        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Gallery&amp;page=admin\">" . _GALLERY . "</a> | "
	. "</b>" . _ADDSCREEN . "<b> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=chooserep\">". _ADDMASSIVE ."</a><br />"
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list\">" . _DELETEMASSIVE . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=send_screen\" enctype=\"multipart/form-data\" onsubmit=\"backslash('img_texte');BBcode_close('img_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"	
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"44\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . "</b>: <select name=\"cat\">\n";

        select_cat();

        echo "</select>&nbsp;<b>" . _TYPE . "</b>: <select name=\"type\" onchange=\"showtype(this.options[this.selectedIndex].value);\">\n"
	. "<option value=\"image\">" . _IMAGE ."</option><option value=\"video\">" . _VIDEO ."</option><option value=\"youtube\">" . _YOUTUBE ."</option>\n"
	. "</select></td></tr><tr><td><b>" . _AUTHOR . " :</b> <input type=\"text\" name=\"auteur\" size=\"30\" /></td></tr>\n"
	. "<tr><td align=\"center\">\n";

        buttonBB("img_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("img_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td><textarea id=\"img_texte\" name=\"description\" cols=\"66\" rows=\"10\" onselect=\"storeCaret('img_texte');\" onclick=\"storeCaret('img_texte');\" onkeyup=\"storeCaret('img_texte');\"></textarea></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLIMG . " :</b> <input type=\"text\" name=\"url\" size=\"50\" maxlength=\"200\" value=\"http://\" />\n"
	. "<div id=\"size\" style=\"display: none;\"><b>" . _WIDTH . " :</b> <input type=\"text\" name=\"width\" size=\"5\" maxlength=\"5\" />&nbsp;<b>" . _HEIGHT . " :</b> <input type=\"text\" name=\"height\" size=\"5\" maxlength=\"5\" /><br /><br /></div>\n"
	. "</td></tr><tr><td><b>" . _UPIMG . " :</b><br /><input type=\"file\" name=\"fichiernom\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" />&nbsp;" . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLIMG2 . " :</b> <input type=\"text\" name=\"url2\" size=\"46\" maxlength=\"200\" value=\"http://\" /></td></tr>\n"
	. "<tr><td><b>" . _URLFILE . " :</b> <input type=\"text\" name=\"url_file\" size=\"51\" maxlength=\"200\" value=\"http://\" /></td></tr>\n";

	if ($image_gd == "on") echo "<tr><td>&nbsp;</td></tr><tr><td><div id=\"gd\"><b>" . _MAKEGDIMG . " : </b><input id=\"img_gd\" type=\"checkbox\" class=\"checkbox\" name=\"img_gd\" value=\"ok\" checked=\"checked\" /></div></td></tr>\n";

	echo "<tr><td>&nbsp;</td></tr><tr><td align=\"center\"><input type=\"submit\" value=\"" . _ADDSCREEN . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function send_screen($titre, $description, $auteur, $fichiernom, $maxi, $cat, $url, $url2, $url_file, $ecrase_screen, $type, $width, $height, $img_gd, $add_mass = 0)
    {
	include("modules/Gallery/config.php");

        if ($url == "http://") $url = "";
        if ($url2 == "http://") $url2 = "";
        if ($url_file == "http://") $url_file = ""; 

        if ($type == "youtube" && eregi("watch\?", $url) && eregi("\=", $url))
	{
	    $url = eregi_replace("watch\?","", $url);
	    $url = eregi_replace("\=","/", $url);
	}

        if ($_FILES['fichiernom']['name'] != "" || $url != "")
        {        
	    if ($_FILES['fichiernom']['name'] != "")
	    {
		$filename = $_FILES['fichiernom']['name'];
		$filename = str_replace(" ", "_", $filename);
		$url_screen = $rep_img . $filename;
		$url = $url_screen;
	    }
	    else
	    {
		$filename = substr(strrchr($url, '/'), 1 );
	    }
							
	    if (($_FILES['fichiernom']['name'] == "" && $url != "") || (!is_file($url_screen) || ( $ecrase_screen == 1 && is_file($url_screen))))
	    {
		if ($_FILES['fichiernom']['name'] != "" && (!is_file($url_screen) || ( $ecrase_screen == 1 && is_file($url_screen))))
		{
		    $ext = strrchr($filename, ".");
		    $ext = substr($filename, 1);

		    if (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)) $file_upload = "image";
		    else if (eregi("avi", $ext) || eregi("wmv", $ext) || eregi("mov", $ext) || eregi("qt", $ext) || eregi("mpg", $ext) || eregi("mpeg", $ext) || eregi("ram", $ext) || eregi("rm", $ext) || eregi("swf", $ext))  $file_upload = "video";

		    if (!eregi("\.php", $filename) && !eregi("\.htm", $filename) && !eregi("\.[a-z]htm", $filename) && ($file_upload == "image" || $file_upload == "video"))
		    {
			move_uploaded_file($_FILES['fichiernom']['tmp_name'], $url_screen) or die ("Upload file failed !!!");
			@chmod ($url_screen, 0644);
		    }
		    else
		    {
			echo "<br /><br /><div style=\"text-align: center;\">No image/video file !!!</div><br /><br />";
			redirect("index.php?file=Gallery&page=admin&op=add_screen", 2);
			closetable();
			footer();
			exit();
		    }
		}

		if ($url2 == "" && $type == "image" && $image_gd == "on" && $img_gd == "ok" && @extension_loaded('gd') && !eregi("http://", $url) && is_file($url))
		{
		    $size = @getimagesize($url);

		    if ($size && $size[0] > $img_screen1)
		    {
			$f = explode(".", $filename);
			$end = count($f) - 1;
			$ext = $f[$end];
			$file_name = eregi_replace("." . $ext, "", $filename);

			if (eregi("jpg", $ext) || eregi("jpeg", $ext)) $src = @imagecreatefromjpeg($url);
			if (eregi("png", $ext)) $src = @imagecreatefrompng($url);
			if (eregi("gif", $ext)) $src = @imagecreatefromgif($url);
			if (eregi("bmp", $ext)) $src = @imagecreatefromwbmp($url);

			$img = @imagecreatetruecolor($img_screen1, round(($img_screen1/$size[0])*$size[1]));
			if (!$img) $img = @imagecreate($img_screen1, round(($img_screen1/$size[0])*$size[1]));

			@imagecopyresampled($img, $src, 0, 0, 0, 0, $img_screen1, round($size[1]*($img_screen1/$size[0])), $size[0], $size[1]);

			$temp = $rep_img_gd . $file_name . "_tmb." . $ext;
			if (is_file($temp)) $miniature = $rep_img_gd . time() . $file_name . "_tmb." . $ext;
			else  $miniature = $temp;

			if (eregi("jpg", $ext) || eregi("jpeg", $ext)) @ImageJPEG($img, $miniature);
			if (eregi("png", $ext)) @ImagePNG($img, $miniature);
			if (eregi("bmp", $ext)) @imagewbmp($img, $miniature);

			if (eregi("gif", $ext) && @function_exists("imagegif")) @ImageGIF($img, $miniature);
			else @ImageJPEG($img, $miniature);						

			if (is_file($miniature)) $url2 = $miniature;
		    }
		}	
				
		$titre = addslashes($titre);
		$description = addslashes($description);
		$author = addslashes($auteur);
		$date = time();
		
		//Recherche du niveau de la catégorie
		$sql_cat = mysql_query("SELECT level FROM " . GALLERY_CAT_TABLE . " WHERE cid = '"  . $cat . "'");
		list($cat_level) = mysql_fetch_array($sql_cat);
		
		$sql = mysql_query("INSERT INTO " . GALLERY_TABLE . " ( `sid` , `titre` , `description` , `url` , `url2` , `url_file` , `cat` , `date` , `autor` , `level`, `type`, `width`, `height` ) VALUES ( '' , '" . $titre . "' , '" . $description . "' , '" . $url . "' , '" . $url2 . "' , '" . $url_file . "' , '" . $cat . "' , '" . $date . "' , '" . $author . "' , '" . $cat_level . "', '" . $type . "', '" . $width . "', '" . $height . "')");

		if ($sql && $add_mass == 0)
		{
		    echo "<br /><br /><div style=\"text-align: center;\">" . _SCREENADD . "</div><br /><br />";
		    redirect("index.php?file=Gallery&page=admin", 2);
		}
			
	    }
	    else
	    {
		echo "<br /><br /><div style=\"text-align: center;\">" . _DEJASCREEN . "<br />" . _REPLACEIT . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
	    }              
        } 
        else
	{
	    echo "<br /><br /><div style=\"text-align: center;\">"._SPECIFY."</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin&op=add_screen", 3);
        }

    } 


    function del_screen($sid, $delete_mass = 0)
    {
        global $nuked;

        $sql = mysql_query("SELECT url, url2 FROM " . GALLERY_TABLE . " WHERE sid = '" . $sid . "'");
        list($url, $url2) = mysql_fetch_array($sql);

        $del = mysql_query("DELETE FROM " . GALLERY_TABLE . " WHERE sid = '" . $sid . "'");
        $del_com = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE im_id = '" . $sid . "' AND module = 'Gallery'");
        $del_vote = mysql_query("DELETE FROM " . VOTE_TABLE . " WHERE vid = '" . $sid . "' AND module = 'Gallery'");

	if (!eregi("http://", $url) && is_file($url))
	{
	    $filesys1 = str_replace("/", "\\", $url);
	    @chmod ($url, 0775);
	    @unlink($url);
	    @system("del $filesys");
	}
	
	if (!eregi("http://", $url2) && is_file($url2))
	{
	    $filesys2 = str_replace("/", "\\", $url2);
	    @chmod ($url2, 0775);
	    @unlink($url2);
	    @system("del $filesys2");
	}

        if ($delete_mass == 0) 
	{
	    echo "<br /><br /><div style=\"text-align: center;\">" . _SCREENDEL . "</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin", 1);
	}
    } 


    function modif_img($sid, $titre, $description, $auteur, $fichiernom, $maxi, $cat, $url, $url2, $url_file, $ecrase_screen, $type, $width, $height)
    {
        global $nuked;

	include("modules/Gallery/config.php");

        $titre = addslashes($titre);
        $description = addslashes($description);
	$auteur = addslashes($auteur);

        if ($type == "youtube" && eregi("watch\?", $url) && eregi("\=", $url))
	{
	    $url = eregi_replace("watch\?","", $url);
	    $url = eregi_replace("\=","/", $url);
	}

      	if ($_FILES['fichiernom']['name'] != "")
        {     
	    $img_name = $_FILES['fichiernom']['name'];
	    $img_name = str_replace(" ", "_", $img_name);
	    $img_url = $rep_img . $img_name;

	    if (!is_file($img_url) || $ecrase_screen == 1)
	    {
		$ext = strrchr($img_name, ".");
		$ext = substr($img_name, 1);

		if (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)) $file_upload = "image";
		else if (eregi("avi", $ext) || eregi("wmv", $ext) || eregi("mov", $ext) || eregi("qt", $ext) || eregi("mpg", $ext) || eregi("mpeg", $ext) || eregi("ram", $ext) || eregi("rm", $ext) || eregi("swf", $ext))  $file_upload = "video";

		if (!eregi("\.php", $filename) && !eregi("\.htm", $filename) && !eregi("\.[a-z]htm", $filename) && ($file_upload == "image" || $file_upload == "video"))
		{
		    move_uploaded_file($_FILES['fichiernom']['tmp_name'], $img_url) or die ("Upload file failed !!!");
                    @chmod ($img_url, 0644);
		}
		else
		{
                    echo "<br /><br /><div style=\"text-align: center;\">No image file !!!</div><br /><br />";
                    redirect("index.php?file=Gallery&page=admin&op=edit_screen&sid=" . $sid, 2);
                    closetable();
                    footer();
                    exit();
		}
	    }
	    else
	    {
		echo "<br /><br /><div style=\"text-align: center;\">" . _DEJASCREEN . "<br />" . _REPLACEIT . "<br /><br /><a href=\"javascript:history.back();\"><b>" . _BACK . "</b></a></div><br /><br />";
		closetable();
		footer();
		exit();
	    }
	}
	else
	{
	    $img_url = $url;
	    $img_name = substr(strrchr($img_url, '/'), 1 );
	}

	if ($url2 == "" && $type == "image" && $image_gd == "on" && $img_gd == "ok" && @extension_loaded('gd') && !eregi("http://", $url) && is_file($url))
	{
	    $size = @getimagesize($img_url);

	    if ($size[0] > $img_screen1)
	    {
		$f = explode(".", $img_name);
		$end = count($f) - 1;
		$ext = $f[$end];
		$file_name = eregi_replace("." . $ext, "", $img_name);

		if (eregi("jpg", $ext) || eregi("jpeg", $ext)) $src = @imagecreatefromjpeg($img_url);
		if (eregi("png", $ext)) $src = @imagecreatefrompng($img_url);
		if (eregi("gif", $ext)) $src = @imagecreatefromgif($img_url);
		if (eregi("bmp", $ext)) $src = @imagecreatefromwbmp($img_url);

		$img = @imagecreatetruecolor($img_screen1, round(($img_screen1/$size[0])*$size[1]));
		if (!$img) $img = @imagecreate($img_screen1, round(($img_screen1/$size[0])*$size[1]));

		@imagecopyresampled($img, $src, 0, 0, 0, 0, $img_screen1, round($size[1]*($img_screen1/$size[0])), $size[0], $size[1]);

		$temp = $rep_img_gd . $file_name . "_tmb." . $ext;
		if (is_file($temp)) $miniature = $rep_img_gd . time() . $file_name . "_tmb." . $ext;
		else  $miniature = $temp;	

		if (eregi("jpg", $ext) || eregi("jpeg", $ext)) @ImageJPEG($img, $miniature);
		if (eregi("png", $ext)) @ImagePNG($img, $miniature);
		if (eregi("bmp", $ext)) @imagewbmp($img, $miniature);

		if (eregi("gif", $ext) && @function_exists("imagegif")) @ImageGIF($img, $miniature);
		else @ImageJPEG($img, $miniature);	
 
		if (is_file($miniature)) $url2 = $miniature;
	    }
	}
		//Recherche du niveau de la catégorie
		$sql_cat=mysql_query("SELECT level FROM ".GALLERY_CAT_TABLE." WHERE cid = '" . $cat . "' ");
		list($cat_level) = mysql_fetch_array($sql_cat);
		
        $sql = mysql_query("UPDATE " . GALLERY_TABLE . " SET titre = '" . $titre . "', description = '" . $description . "', autor = '" . $auteur . "', url = '" . $img_url . "', url2 = '" . $url2 . "', url_file = '" . $url_file . "', cat = '" . $cat . "', level = '" . $cat_level . "', type = '" . $type . "', width = '" . $width . "', height = '" . $height . "' WHERE sid = '" . $sid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SCREENMODIF . "</div><br /><br />";
        redirect("index.php?file=Gallery&page=admin", 2);
    } 


    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p, $orderby;

        $nb_img_guest = 30;

        $sql3 = mysql_query("SELECT sid FROM " . GALLERY_TABLE);
        $count = mysql_num_rows($sql3);

        if (!$p) $p = 1;
        $start = $p * $nb_img_guest - $nb_img_guest;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_img(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _SCREENDELETE . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Gallery&page=admin&op=del_screen&sid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _GALLERY . "<b> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=add_screen\">" . _ADDSCREEN . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=chooserep\">" . _ADDMASSIVE ."</a><br />"
	
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list\">" . _DELETEMASSIVE . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";

        if ($orderby == "date")
        {
            $order_by = "G.sid DESC";
        } 
        else if ($orderby == "name")
        {
            $order_by = "G.titre";
        } 
        else if ($orderby == "cat")
        {
            $order_by = "GC.titre, GC.parentid";
        } 
        else
        {
            $order_by = "G.sid DESC";
        } 

        echo "<table width=\"100%\" cellpadding=\"2\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr><td align=\"right\">" . _ORDERBY . " : ";

        if ($orderby == "date" || !$orderby)
        {
            echo "<b>" . _DATE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;orderby=date\">" . _DATE . "</a> | ";
        } 

        if ($orderby == "name")
        {
            echo "<b>" . _TITLE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;orderby=name\">" . _TITLE . "</a> | ";
        } 

        if ($orderby == "cat")
        {
            echo "<b>" . _CAT . "</b>";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;orderby=cat\">" . _CAT . "</a>";
        } 

        echo "&nbsp;</td></tr></table>\n";

        if ($count > $nb_img_guest)
        {
            echo "<div>";
            $url_page = "index.php?file=Gallery&amp;page=admin&amp;orderby=" . $orderby;
            number($count, $nb_img_guest, $url_page);
            echo "</div>\n";
        } 

        echo "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT G.sid, G.titre, G.cat, G.url, G.date, GC.parentid, GC.titre, GC.level FROM " . GALLERY_TABLE . " AS G LEFT JOIN " . GALLERY_CAT_TABLE . " AS GC ON GC.cid = G.cat ORDER BY " . $order_by . " LIMIT " . $start . ", " . $nb_img_guest);
        while (list($sid, $titre, $cat, $url, $date, $parentid, $namecat, $cat_level) = mysql_fetch_array($sql))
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

            if ($cat == "0")
            {
                $categorie = _NONE;
                $categorie_level = "";
            } 
            else if ($parentid == 0)
            {
                $categorie = $namecat;
                $categorie_level = "&nbsp;(" . _LEVEL . ": " . $cat_level . ")";	

            } 
            else
            {
                $sql3 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "' ORDER BY position, titre");
                list($parentcat) = mysql_fetch_array($sql3);
                $parentcat = stripslashes($parentcat);
                $categorie = "$parentcat -> $namecat";
                $categorie = htmlentities($categorie);
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td style=\"width: 20%;\"><a href=\"" . $url . "\" title=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . $titre . "</a></td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 30%;\" align=\"center\">" . $categorie . $categorie_level . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Gallery&amp;page=admin&amp;op=edit_screen&amp;sid=" . $sid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISSCREEN . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_img('" . addslashes($titre) . "', '" . $sid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISSCREEN . "\" /></a></td></tr>\n";
        } 

        if ($count == 0) echo "<tr><td colspan=\"5\" align=\"center\">" . _NOSCREENINDB . "</td></tr>\n";

        echo "</table>\n";

        if ($count > $nb_img_guest)
        {
            echo "<div>";
            $url_page = "index.php?file=Gallery&amp;page=admin&amp;orderby=" . $orderby;
            number($count, $nb_img_guest, $url_page);
            echo "</div>\n";
        } 

        echo "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 


    function edit_screen($sid)
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

	include("modules/Gallery/config.php");

	echo "<script type=\"text/javascript\">\n"  
	."<!--\n"
	."\n"  
	. "function showtype(type)\n"     
	. "{\n"	
	. "if (document.getElementById('size').style.display != 'none' && type == 'image')\n"
	. "{\n"
	. "document.getElementById('size').style.display='none';\n"
	. "document.getElementById('gd').style.display='';\n"	    
	. "}\n"
	. "else\n"
	. "{\n"
	. "document.getElementById('size').style.display='';\n"	
	. "document.getElementById('gd').style.display='none';\n"	
	. "document.getElementById('img_gd').checked = false;\n"
	. "}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        $sql = mysql_query("SELECT cat, titre, description, autor, url, url2, url_file, type, width, height FROM " . GALLERY_TABLE . " WHERE sid = '" . $sid . "'");
        list($cat, $titre, $description, $autor, $url, $url2, $url_file, $type, $width, $height) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $description = stripslashes($description);
        $autor = stripslashes($autor);

	if ($type == "image")
	{
            $selected1 = "selected=\"selected\"";
            $selected2 = "";
            $selected3 = "";
            $display1 = "style=\"display: none;\"";
            $display2 = "";	
	}
	else if ($type == "video")
	{
            $selected2 = "selected=\"selected\"";
            $selected1 = "";
            $selected3 = "";
            $display1 = "";
            $display2 = "style=\"display: none;\"";
	 
	}
	else if ($type == "youtube")
	{
            $selected3 = "selected=\"selected\"";
            $selected1 = "";
            $selected2 = "";
            $display1 = "";
            $display2 = "style=\"display: none;\"";
	}
	else
	{
            $selected1 = "";
            $selected2 = "";
            $selected3 = "";
            $display1 = "style=\"display: none;\"";
            $display2 = "";
	}	

        if ($url2 != "") $img = $url2;
        else if ($type == "video" || $type == "youtube") $img = $img_video;
	else  $img = $url;

	if (!eregi("%20", $img)) list($w, $h, $t, $a) = @getimagesize($img);
	if ($w != "" && $w <= $img_screen1) $img_width = "width=\"" . $w . "\"";
	else $img_width = "width=\"" . $img_screen1 . "\"";
	$image = "<img style=\"border: 1px solid #000000;\" src=\"" . $img . "\" " . $img_width . " alt=\"\" title=\"" .  _CLICTOSCREEN . "\" />";

        $name = strrchr($img, '/');
        $name = substr($name, 1);
        $name_enc = rawurlencode($name);
        $img = str_replace($name, $name_enc, $img);
	
	if ($cat > 0){
            $sql2 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $cat . "'");
            list($cat_name) = mysql_fetch_array($sql2);
            $cat_name = stripslashes($cat_name);
            $cat_name = htmlentities($cat_name);
	}
	else
	{
            $cat_name = _NONE;
	}

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=modif_img\" enctype=\"multipart/form-data\" onsubmit=\"backslash('img_texte');BBcode_close('img_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellpadding=\"10\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">\n"
	. "<a href=\"#\" onclick=\"javascript:window.open('" . $url . "','Gallery','toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=yes,copyhistory=no,width=800,height=600,top=30,left=0')\">" . $image . "</a></td></tr></table><br />\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"	
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"44\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . "</b>: <select name=\"cat\"><option value=\"" . $cat . "\">" . $cat_name . "</option>\n";

        select_cat();

        echo "</select>&nbsp;<b>" . _TYPE . "</b>: <select name=\"type\" onchange=\"showtype(this.options[this.selectedIndex].value);\">\n"
	. "<option value=\"image\" " . $selected1 . ">" . _IMAGE ."</option><option value=\"video\" " . $selected2 . ">" . _VIDEO ."</option><option value=\"youtube\" " . $selected3 . ">" . _YOUTUBE ."</option>\n"
	. "</select></td></tr><tr><td><b>" . _AUTHOR . " :</b> <input type=\"text\" name=\"auteur\" size=\"30\" value=\"" . $autor . "\" /></td></tr>\n"
	. "<tr><td align=\"center\">\n";

        buttonBB("img_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("img_texte");

        echo "</td></tr><tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td><textarea id=\"img_texte\" name=\"description\" cols=\"66\" rows=\"10\" onselect=\"storeCaret('img_texte');\" onclick=\"storeCaret('img_texte');\" onkeyup=\"storeCaret('img_texte');\">" . $description . "</textarea></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLIMG . " :</b> <input type=\"text\" name=\"url\" size=\"50\" maxlength=\"200\" value=\"" . $url . "\" />\n"
	. "<div id=\"size\" " . $display1 . "><b>" . _WIDTH . " :</b> <input type=\"text\" name=\"width\" size=\"5\" maxlength=\"5\" value=\"" . $width . "\" />&nbsp;<b>" . _HEIGHT . " :</b> <input type=\"text\" name=\"height\" size=\"5\" maxlength=\"5\" value=\"" . $height . "\" /><br /><br /></div>\n"
	. "</td></tr><tr><td><b>" . _UPIMG . " :</b><br /><input type=\"file\" name=\"fichiernom\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" />&nbsp;" . _REPLACE . "</td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td><b>" . _URLIMG2 . " :</b> <input type=\"text\" name=\"url2\" size=\"46\" maxlength=\"200\" value=\"" . $url2 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _URLFILE . " :</b> <input type=\"text\" name=\"url_file\" size=\"51\" maxlength=\"200\" value=\"" . $url_file . "\" /></td></tr>\n";

	if ($image_gd == "on") echo "<tr><td>&nbsp;</td></tr><tr><td><div id=\"gd\" " . $display2 . "><b>" . _MAKEGDIMG . " : </b><input id=\"img_gd\" type=\"checkbox\" class=\"checkbox\" name=\"img_gd\" value=\"ok\" /></div></td></tr>\n";

	echo "<tr><td>&nbsp;<input type=\"hidden\" name=\"sid\" value=\"" . $sid . "\" /></td></tr><tr><td align=\"center\"><input type=\"submit\" value=\"" . _MODIFTHISSCREEN . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function main_cat()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delcat(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _SCREENDELETE  . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Gallery&page=admin&op=del_cat&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Gallery&amp;page=admin\">" . _GALLERY . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=add_screen\">" . _ADDSCREEN . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=chooserep\">" . _ADDMASSIVE . "</a><br />"
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list\">" . _DELETEMASSIVE . "</a> | "
	. "</b>" . _CATMANAGEMENT . "<b> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CATPARENT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _POSITION . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _LEVEL . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT cid, titre, parentid, position, level FROM " . GALLERY_CAT_TABLE . " ORDER BY parentid, position");
        $nbcat = mysql_num_rows($sql);

        if ($nbcat > 0)
        {
            while (list($cid, $titre, $parentid, $position, $level) = mysql_fetch_array($sql))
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
                    $sql2 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
                    list($pnomcat) = mysql_fetch_array($sql2);
                    $pnomcat = stripslashes($pnomcat);
                    $pnomcat = htmlentities($pnomcat);

                    echo "<i>" . $pnomcat . "</i>";
                } 
                else
                {
                    echo _NONE;
                } 

                echo "</td><td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Gallery&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=down\" title=\"" . _MOVEDOWN . "\">&lt;</a>"
                . "&nbsp;" . $position . "&nbsp;<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=up\" title=\"" . _MOVEUP . "\">&gt;</a></td>\n"
				. "<td style=\"width: 35%;\" align=\"center\">".$level."</td>\n"
                . "<td align=\"center\"><a href=\"index.php?file=Gallery&amp;page=admin&amp;op=edit_cat&amp;cid=" . $cid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISCAT . "\" /></a></td>\n"
                . "<td align=\"center\"><a href=\"javascript:delcat('" . addslashes($titre) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a></td></tr>\n";
            } 
        } 
        else
	{ 
            echo "<tr><td align=\"center\" colspan=\"6\">" . _NONE . "&nbsp;" . _CAT . "&nbsp;" . _INDATABASE . "</td></tr>\n";
	}

        echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin&amp;op=add_cat\"><b>" . _ADDCAT . "</b></a> ]</div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 


    function add_cat()
    {
        global $language, $nuked;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=send_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\"><option value=\"0\">" . _NONE . "</option>\n";

        $sql = mysql_query("SELECT cid, titre FROM " . GALLERY_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $nomcat) = mysql_fetch_array($sql))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            echo "<option value=\"" . $cid . "\">" . $nomcat . "</option>\n";
        } 

        echo "</select></td></tr><tr><td>\n"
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
	. "<option>9</option></select>\n"
	. "&nbsp;<b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"0\" /></td></tr>\n"
	. "<tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _CREATECAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function send_cat($titre, $description, $parentid, $position, $level)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);
		
	$sql1= mysql_query("SELECT level FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
	list($niveau) = mysql_fetch_array($sql1);
	//Vérification que le niveau d'accès de la catégorie fille est bien supérieur ou égal au niveau de la catégorie parent

	if ( $level < $niveau )
	{
	    echo "<br /><br /><div style=\"text-align: center;\">" . _CATADDFORBIDDEN . "</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin&op=add_cat", 4);
	}
	else
	{
	    $sql2 = mysql_query("INSERT INTO " . GALLERY_CAT_TABLE . " ( `parentid` , `titre` , `description` , `position`, `level` ) VALUES ('" . $parentid . "', '" . $titre . "', '" . $description . "', '" . $position . "', '".$level."')");
	    echo "<br /><br /><div style=\"text-align: center;\">" . _CATADD . "</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin&op=main_cat", 2);
	}
    } 


    function edit_cat($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT titre, description, parentid, position, level FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        list($titre, $description, $parentid, $position, $level) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $description = stripslashes($description);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=modif_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\">\n";

        if ($parentid > 0)
        {
            $sql2 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "'");
            list($pnomcat) = mysql_fetch_array($sql2);
            $pnomcat = stripslashes($pnomcat);
            $pnomcat = htmlentities($pnomcat);

            echo "<option value=\"" . $parentid . "\">" . $pnomcat . "</option>\n";
        } 

        echo "<option value=\"0\">" . _NONE . "</option>\n";

        $sql3 = mysql_query("SELECT cid, titre FROM " . GALLERY_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($catid, $nomcat) = mysql_fetch_array($sql3))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            if ($nomcat != $titre)
            {
                echo "<option value=\"" . $catid . "\">" . $nomcat . "</option>\n";
            } 

        } 

        echo "</select></td></tr><tr><td>\n"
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
	. "<option>9</option></select>\n"	
	. "&nbsp;<b>" . _POSITION . " : </b><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td></tr>\n"
	. "<tr><td><b>" . _DESCR . " :</b><input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\">" . $description . "</textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _MODIFTHISCAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function modif_cat($cid, $titre, $description, $parentid, $position, $level)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);
		
    	//Vérification que le niveau d'accès de la catégorie fille est bien supérieur ou égal au niveau de la catégorie parent
	$sql1 = mysql_query("SELECT level FROM " . GALLERY_CAT_TABLE . " WHERE cid = '".$parentid."'");
	list($niveau) = mysql_fetch_array($sql1);
		
	if ($level < $niveau)
	{
    	    echo "<br /><br /><div style=\"text-align: center;\">" . _CATADDFORBIDDEN . "</div><br /><br />";
    	    redirect("index.php?file=Gallery&page=admin&op=add_cat", 4);
	}
	else
	{
	    $sql = mysql_query("UPDATE " . GALLERY_CAT_TABLE . " SET parentid = '" . $parentid . "', titre = '" . $titre . "', description = '" . $description . "', position = '" . $position . "', level = '" . $level . "' WHERE cid = '" . $cid . "'");

	    //MAJ du level des images associées à cette carégorie
	    $sql2 = mysql_query("UPDATE " . GALLERY_TABLE . " SET level = '" . $level . "' WHERE cat = '" . $cid . "'");

	    echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin&op=main_cat", 2);
	}
    } 


    function select_cat()
    {
        global $nuked;

        $sql = mysql_query("SELECT cid, titre, level FROM " . GALLERY_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
        while (list($cid, $titre) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            echo "<option value=\"" . $cid . "\">* " . $titre . "</option>\n";

            $sql2 = mysql_query("SELECT cid, titre, level FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cid . "' ORDER BY position, titre");
            while (list($s_cid, $s_titre) = mysql_fetch_array($sql2))
            {
                $s_titre = stripslashes($s_titre);
                $s_titre = htmlentities($s_titre);

                echo"<option value=\"" . $s_cid . "\">&nbsp;&nbsp;&nbsp;" . $s_titre . "</option>\n";
            } 
        } 
        echo "<option value=\"0\">* " . _NONE . "</option>\n";
    } 


    function del_cat($cid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . GALLERY_CAT_TABLE . " SET parentid = 0 WHERE parentid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . GALLERY_TABLE . " SET cat = 0 WHERE cat = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATDEL . "</div><br /><br />";
        redirect("index.php?file=Gallery&page=admin&op=main_cat", 2);
    } 


    function main_pref()
    {
        global $nuked, $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Gallery&amp;page=admin\">" . _GALLERY . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=add_screen\">" . _ADDSCREEN . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=chooserep\">" . _ADDMASSIVE . "</a><br />"
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list\">" . _DELETEMASSIVE . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\" colspan=\"2\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td>" . _GALLERYTITLE . " : </td><td> <input type=\"text\" name=\"gallery_title\" size=\"40\" value=\"" . $nuked['gallery_title']. "\" /></td></tr>\n"
	. "<tr><td>" . _NUMBERIMG . " : </td><td><input type=\"text\" name=\"max_img\" size=\"2\" value=\"" . $nuked['max_img'] . "\" /></td></tr>\n"
	. "<tr><td>" . _NUMBERIMG2 . " : </td><td><input type=\"text\" name=\"max_img_line\" size=\"2\" value=\"" . $nuked['max_img_line'] . "\" /></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Gallery&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function change_pref($gallery_title, $max_img, $max_img_line)
    {
        global $nuked;

        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $gallery_title . "' WHERE name = 'gallery_title'");
        $upd2 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_img . "' WHERE name = 'max_img'");
        $upd3 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_img_line . "' WHERE name = 'max_img_line'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Gallery&page=admin", 2);
    } 


    function modif_position($cid, $method)
    {
        global $nuked;

        if ($method == "up") $upd = mysql_query("UPDATE " . GALLERY_CAT_TABLE . " SET position = position - 1 WHERE cid = '" . $cid . "'");
        else if ($method == "down") $upd = mysql_query("UPDATE " . GALLERY_CAT_TABLE . " SET position = position + 1 WHERE cid = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Gallery&page=admin&op=main_cat", 2);
    }
	

    function chooserep()
    {
	include("modules/Gallery/config.php");


    	echo "<br /><form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=mass\">\n"
	. "<div style=\"text-align: center;\"><b><big>" . _ETAPE1 . "</big></b><br /><br />" . _ETAPE1DESC . "</div>\n"
	. "<br /><div style=\"text-align: center;\"><b>" . _CHOOSEREP . " :</b> <i>/" . $rep_img . "</i></div>\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td><b>" . _CHOISIRREP . " :</b></td><td><select name=\"newfolder\">\n"
	. "<option value=\"\">...</option>\n";
	
	$dir = opendir($rep_img); 
	
	while ($f = readdir($dir))
	{
	    if ($f !="." && $f != "..")
	    {
		if (is_dir($rep_img . "/" . $f)) echo "<option value=\"" . $f . "\">" . $f . "</option>\n";
	    } 
	}

	closedir($dir);
	
	echo "</select></td><tr><td><b>" . _CAT . " :</b></td><td><select name=\"cat\">\n";
	
	select_cat();
		 
	echo "</select></td></tr><tr><td colspan=\"2\">&nbsp;</td></tr></table>\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td>"._NOTITLE." &nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"notitle\" value=\"1\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" name=\"test\" value=\"" . _VALIDER . "\">"
	. "&nbsp;<input type=\"button\" value=\"" . _ANNULER . "\" name=\"annuler\" onClick=\"document.location='index.php?file=Gallery&amp;page=admin'\">\n"
	. "</td></tr></table></form>\n";
    }
	

    function mass($newfolder, $cat, $notitle)
    {
	global $nuked, $bgcolor1, $bgcolor2, $bgcolor3;
		
	include("modules/Gallery/config.php");
		
	if ($cat == "" || $newfolder == "")
	{
	    echo "<br /><br /><div style=\"text-align: center;\">" . _FORGOTCHOOSE . "</div><br /><br />";
	    redirect("index.php?file=Gallery&page=admin&op=chooserep",2);
	}
	else
	{
	    $rep = $rep_img . $newfolder;
	    $album = Array();
	    $nb_img = 0;
	    $handle = @opendir($rep);
	    while (false !== ($f = readdir($handle)))
	    {
		if ($f != ".." && $f != "." && $f != "index.html" && $f != "Thumbs.db")
		{
                    $album[] = $f;
                    $nb_img++;				    
		}
	    }

	    closedir($handle);
	    sort ($album);
	    reset ($album);

	    echo "<script type=\"text/javascript\">\n"
	    ."<!--\n"
	    ."\n"
	    ."function setCheckboxes(checkbox, nbcheck, do_check)\n"
	    ."{\n"
	    ."for (var i = 0; i < nbcheck; i++)\n"
	    ."{\n"
	    ."cbox = checkbox + i;\n"
	    ."document.getElementById(cbox).checked = do_check;\n"
	    ."}\n"
	    ."return true;\n"
	    ."}\n"
	    ."\n"
	    . "// -->\n"
	    . "</script>\n";

	    echo "<br /><form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=add_mass\">\n"
	    . "<div style=\"text-align: center;\"><b><big>" . _ETAPE2 . "</big></b><br /><br />" . _ETAPE2DESC . " : <b>" . $newfolder . "</b></div><br />\n"
	    . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	    . "<td style=\"width: 3%;\" align=\"center\">&nbsp;<b>#</b></td>\n"
	    . "<td style=\"width: 47%;\" align=\"center\"><b>" . _FILE . "</b></td>\n"
	    . "<td style=\"width: 40%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	    . "<td style=\"width: 10%;\" align=\"center\"><b>" . _APERCU . "</b></td></tr>\n";

	    $i = 0;
	    while (list ($key, $img_name) = each ($album)) 
	    {
		$name = explode(".", $img_name);
		$end = count($name) - 1;
		$ext = $name[$end];
		if ($notitle == 1) $img_title = "";
		else  $img_title = eregi_replace("." . $ext, "", $img_name);

		if (!eregi(".php", $img_name) && !eregi(".htm", $img_name) && (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)))
		{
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

                    $url = $rep . "/" . htmlentities($img_name);

                    $sql_verif = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE url = '" . $url . "' ");
                    if (mysql_num_rows($sql_verif) == 0) $ckecked = "checked=\"checked\"";
                    else $ckecked = "";

                    echo "<tr style=\"background: " . $bg . ";\">\n"
                    . "<td><input id=\"box" . $i . "\" type=\"checkbox\" class=\"checkbox\" name=\"ajouterfichier[]\" value=\"" . $i . "\" " . $ckecked . " /></td>\n"
                    . "<td align=\"center\"><input type=\"text\" value=\"" . $url . "\" name=\"urlfichier[]\" size=\"50\" /></td>\n"
                    . "<td align=\"center\"><input type=\"text\" value=\"" . htmlentities($img_title) . "\" name=\"titrefichier[]\" size=\"40\" /></td>\n"
                    . "<td align=\"center\"><a href=\"#\" onclick=\"javascript:window.open('" . $rep . "/" . $img_name . "','view_img','toolbar=no,location=no,directories=no,status=no,scrollbars=yes,resizable=no,copyhistory=no,width=800,height=600')\"><img style=\"border: 0;\" src=\"modules/Gallery/images/view.gif\" alt=\"\" /></a></td></tr>\n";

                    $i++;
		} 
	    }

	    if ($nb_img == 0) echo "<tr><td align=\"center\" colspan=\"4\">" . _NOMASSIMG . "</td></tr>\n";
	    echo "</table>\n";

	    if ($nb_img > 1)
	    {
		echo "<div style=\"text-align: left;\">&nbsp;<img src=\"images/flech_coch.gif\" alt=\"\" />\n"
		. "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $nb_img . "', true);\">" . _CHECKALL . "</a> / " 
		. "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $nb_img . "', false);\">" . _UNCHECKALL . "</a><br /></div>\n";
	    } 
	    else
	    {
		echo "<br />";
	    }

	    echo "<div style=\"text-align: center;\">" . _MAKEGDIMGS . " : <input type=\"checkbox\" class=\"checkbox\" name=\"img_gd\" value=\"ok\" /></div><br />\n"
	    . "<div style=\"text-align: center;\"><input type=\"hidden\" name=\"cat\" value=\"" . $cat . "\">\n";

	    if ($nb_img > 0) echo "<input type=\"submit\" value=\"" . _CONTINUER . "\">";

	    echo "&nbsp;<input type=\"button\" value=\"" . _ANNULER . "\" name=\"annuler\" onClick=\"document.location='index.php?file=Gallery&amp;page=admin&amp;op=chooserep'\"></div></form>\n";	
	}
    }
	

    function add_mass($urlfichier, $titrefichier, $ajouterfichier, $cat, $img_gd)
    {
	global $nuked, $bgcolor1, $bgcolor2, $bgcolor3;

	$nb_img = count($ajouterfichier);

	echo "<br /><form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=add_mass\">\n"
	. "<div style=\"text-align: center;\"><b><big>" . _ETAPE2 . "</big></b><br /><br />" . _ETAPE2DESC . " : <b>" . $newfolder . "</b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 10%;\" align=\"center\">&nbsp;<b>#</b></td>\n"
	. "<td style=\"width: 50%;\" align=\"center\"><b>" . _FILE . "</b></td>\n"
	. "<td style=\"width: 50%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 40%;\" align=\"center\"><b>" . _STATUS . "</b></td></tr>\n";
	
	for($i=0;$i<$nb_img;$i++) 
	{
	    $img_id = $ajouterfichier[$i];
	    $titre = addslashes($titrefichier[$img_id]);
	    $description = "";
	    $auteur = "";
	    $fichiernom = "";
	    $url = $urlfichier[$img_id];
	    $url2 = "";
	    $maxi = "";
	    $url_file = "";
	    $ecrase_screen = "";
	    $type = "image";
	    $width = "";
	    $height = "";
	    $date = time();

	    $sql_verif = mysql_query("SELECT sid FROM " . GALLERY_TABLE . " WHERE url = '" . $url . "' ");
	    
	    if (mysql_num_rows($sql_verif) == 0)
	    { 
		send_screen($titre, $description, $auteur, $fichiernom, $maxi, $cat, $url, $url2, $url_file, $ecrase_screen, $type, $width, $height, $img_gd, 1);
		$status = "<img src=\"modules/Gallery/images/valide.gif\" alt=\"\" />";	
	    }
	    else
	    { 
		$status = "<img src=\"modules/Gallery/images/nonvalide.gif\" alt=\"\" />";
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

	    echo "<tr style=\"background: " . $bg . ";\">\n"
	    . "<td align=\"center\">" . $i . "</td>\n"
	    . "<td align=\"center\">" . $urlfichier[$i] . "</td>\n"
	    . "<td align=\"center\">" . htmlentities($titrefichier[$i]) . "</td>\n"
	    . "<td align=\"center\">" . $status . "</td></tr>\n";

	}

	echo "</table><br /><br /><div style=\"text-align: center;\">" . _ALBUMCREE . "</div><br /><br />\n";
	redirect("index.php?file=Gallery&page=admin", 5);
    }


    function delete_mass_list()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p, $orderby;

        $nb_img_guest = 30;

        $sql3 = mysql_query("SELECT sid FROM " . GALLERY_TABLE);
        $count = mysql_num_rows($sql3);

        if (!$p) $p = 1;
        $start = $p * $nb_img_guest - $nb_img_guest;
	
	echo "<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	."function setCheckboxes(checkbox, nbcheck, do_check)\n"
	."{\n"
	."for (var i = 0; i < nbcheck; i++)\n"
	."{\n"
	."cbox = checkbox + i;\n"
	."document.getElementById(cbox).checked = do_check;\n"
	."}\n"
	."return true;\n"
	."}\n"
	."\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Gallery.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINGALLERY . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Gallery&amp;page=admin\">" . _GALLERY . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=add_screen\">" . _ADDSCREEN . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=chooserep\">" . _ADDMASSIVE . "</a><br />"
	. "</b>" . _DELETEMASSIVE . "<b> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";

        if ($orderby == "date")
        {
            $order_by = "G.sid DESC";
        } 
        else if ($orderby == "name")
        {
            $order_by = "G.titre";
        } 
        else if ($orderby == "cat")
        {
            $order_by = "GC.titre, GC.parentid";
        } 
        else
        {
            $order_by = "G.sid DESC";
        } 

        echo "<table width=\"100%\" cellpadding=\"2\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr><td align=\"right\">" . _ORDERBY . " : ";

        if ($orderby == "date" || !$orderby)
        {
            echo "<b>" . _DATE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list&amp;orderby=date\">" . _DATE . "</a> | ";
        } 

        if ($orderby == "name")
        {
            echo "<b>" . _TITLE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list&amp;orderby=name\">" . _TITLE . "</a> | ";
        } 

        if ($orderby == "cat")
        {
            echo "<b>" . _CAT . "</b>";
        } 
        else
        {
            echo "<a href=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list&amp;orderby=cat\">" . _CAT . "</a>";
        } 

        echo "&nbsp;</td></tr></table>\n";

        if ($count > $nb_img_guest)
        {
            echo "<div>";
            $url_page = "index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list&amp;orderby=" . $orderby;
            number($count, $nb_img_guest, $url_page);
            echo "</div>\n";
        } 

        echo "<form method=\"post\" action=\"index.php?file=Gallery&amp;page=admin&amp;op=delete_mass\">\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 5%;\" align=\"center\">&nbsp;<b>#</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _CAT . "</b></td></tr>\n";

	$j = 0;
        $sql = mysql_query("SELECT G.sid, G.titre, G.cat, G.url, G.date, GC.parentid, GC.titre, GC.level FROM " . GALLERY_TABLE . " AS G LEFT JOIN " . GALLERY_CAT_TABLE . " AS GC ON GC.cid = G.cat ORDER BY " . $order_by . " LIMIT " . $start . ", " . $nb_img_guest);
        while (list($sid, $titre, $cat, $url, $date, $parentid, $namecat, $cat_level) = mysql_fetch_array($sql))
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

            if ($cat == "0")
            {
                $categorie = _NONE;
                $categorie_level = "";
            } 
            else if ($parentid == 0)
            {
                $categorie = $namecat;
                $categorie_level = "&nbsp;(" . _LEVEL . ": " . $cat_level . ")";	

            } 
            else
            {
                $sql3 = mysql_query("SELECT titre FROM " . GALLERY_CAT_TABLE . " WHERE cid = '" . $parentid . "' ORDER BY position, titre");
                list($parentcat) = mysql_fetch_array($sql3);
                $parentcat = stripslashes($parentcat);
                $categorie = "$parentcat -> $namecat";
                $categorie = htmlentities($categorie);
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td><input id=\"box" . $j . "\" type=\"checkbox\" class=\"checkbox\" name=\"sid[]\" value=\"" . $sid . "\" /></td>\n"
            . "<td align=\"center\"><a href=\"" . $url . "\" title=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . $titre . "</a></td>\n"
            . "<td align=\"center\">" . $date . "</td>\n"
            . "<td align=\"center\">" . $categorie . $categorie_level . "</td></tr>\n";

            $j++;
        } 

        if ($count == 0) echo "<tr><td colspan=\"5\" align=\"center\">" . _NOSCREENINDB . "</td></tr>\n";

        echo "</table>\n";

        if ($count > 1)
        {
	    echo "<div style=\"text-align: left;\">&nbsp;<img src=\"images/flech_coch.gif\" alt=\"\" />\n"
	    . "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $count . "', true);\">" . _CHECKALL . "</a> / " 
	    . "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $count . "', false);\">" . _UNCHECKALL . "</a><br /></div>\n";
        } 
        else
        {
	    echo "<br />";
        }

	echo "<div style=\"text-align: center;\">";

	if ($count > 1) echo "<input type=\"submit\" value=\"" . _DEL . "\">";

	echo "&nbsp;<input type=\"button\" value=\"" . _ANNULER . "\" name=\"annuler\" onClick=\"document.location='index.php?file=Gallery&amp;page=admin'\"></div></form>\n";

        if ($count > $nb_img_guest)
        {
            echo "<div>";
            $url_page = "index.php?file=Gallery&amp;page=admin&amp;op=delete_mass_list&amp;orderby=" . $orderby;
            number($count, $nb_img_guest, $url_page);
            echo "</div><br />\n";
        } 

        echo "<div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

	
    function delete_mass($sid)
    {
	$nb_img = count($sid);
	if($nb_img > 0)
	{
	    for($i=0;$i<$nb_img;$i++) 
	    {		
		$img_id = $sid[$i];
		del_screen($img_id, 1);
	    }

            echo "<br /><br /><div style=\"text-align: center;\">" . $nb_img . _DELMASS . "</div><br /><br />";
            redirect("index.php?file=Gallery&page=admin&op=delete_mass_list", 2);
	}
	else
	{
            echo "<br /><br /><div style=\"text-align: center;\">" . _FORGOTCHOOSE2 . "</div><br /><br />";
            redirect("index.php?file=Gallery&page=admin", 2);
	}
    }

    switch ($op)
    {
        case "add_screen":
            add_screen();
            break;

        case "del_screen":
            del_screen($sid);
            break;

        case "send_screen":
            send_screen($titre, $description, $auteur, $fichiernom, $maxi, $cat, $url, $url2, $url_file, $ecrase_screen, $type, $width, $height, $img_gd);
            break;

        case "edit_screen":
            edit_screen($sid);
            break;

        case "modif_img":
            modif_img($sid, $titre, $description, $auteur, $fichiernom, $maxi, $cat, $url, $url2, $url_file, $ecrase_screen, $type, $width, $height);
            break;

        case "send_cat":
            send_cat($titre, $description, $parentid, $position, $level);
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
            modif_cat($cid, $titre, $description, $parentid, $position, $level);
            break;

        case "del_cat":
            del_cat($cid);
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($gallery_title, $max_img, $max_img_line);
            break;

        case "modif_position":
            modif_position($cid, $method);
            break;
			
	case "chooserep":
            chooserep();
            break;

	case "mass":
            mass($newfolder, $cat, $notitle);
            break;

	case "add_mass":
            add_mass($urlfichier, $titrefichier, $ajouterfichier, $cat, $img_gd);
            break;
		
	case "delete_mass":
            delete_mass($sid);
            break;

	case "delete_mass_list":
            delete_mass_list();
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
