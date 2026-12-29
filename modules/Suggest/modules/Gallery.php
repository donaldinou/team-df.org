<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - Portal PHP                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("Gallery.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $nuked, $user, $language;
translate("modules/Gallery/lang/" . $language . ".lang.php");

function form($content, $sug_id)
{
    global $nuked, $user, $module, $captcha;

    include("modules/Suggest/config.php");

    echo "<script type=\"text/javascript\">\n"  
    ."<!--\n"
    ."\n"  
    . "function showtype(type)\n"     
    . "{\n"	
    . "if (document.getElementById('size').style.display != 'none' && type == 'image')\n"
    . "{\n"
    . "document.getElementById('size').style.display='none';\n"   
    . "}\n"
    . "else\n"
    . "{\n"
    . "document.getElementById('size').style.display='';\n"	
    . "}\n"
    . "}\n"
    . "\n"
    . "// -->\n"
    . "</script>\n";

    if ($content != "")
    {
        $titre = "<big><b>" . _VALIDIMG . "</b></big>";
        $action = "index.php?file=Suggest&amp;page=admin&op=valid_suggest&amp;module=Gallery";
	$autor = $content[6];

	if ($content[7] == "video")
	{
            $selected2 = "selected=\"selected\"";
            $selected1 = "";
            $selected3 = "";
            $display = "";
	}
	else if ($content[7] == "youtube")
	{
            $selected3 = "selected=\"selected\"";
            $selected1 = "";
            $selected2 = "";
            $display = "";
	}
	else
	{
            $selected1 = "selected=\"selected\"";
            $selected2 = "";
            $selected3 = "";
            $display = "style=\"display: none;\"";
	}

	echo "<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function del_sug(id)\n"
	. "{\n"
	. "if (confirm('" . _DELETESUG . " '+id+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Suggest&page=admin&op=del&sug_id='+id;}\n"
	. "}\n"
	. "\n"
	. "// -->\n"
	. "</script>\n";

        $refuse = "&nbsp;<input type=\"button\" value=\"" . _REMOVE . "\" onclick=\"javascript:del_sug('" . $sug_id . "');\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Suggest&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 
    else
    {
        if ($nuked['gallery_title'] != "")
        {
            $title = $nuked['gallery_title'];
        } 
        else
        {
            $title = _GALLERY;
        } 

	$selected1 = "";
	$selected2 = "";
	$selected3 = "";
	$display = "style=\"display: none;\"";

        $titre = "<big><b> " . $title . " </b></big></div>\n"
	. "<div style=\"text-align: center;\"><br />\n"
	. "[ <a href=\"index.php?file=Gallery\" style=\"text-decoration: underline\">" . _INDEXGALLERY . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSIMG . "</a> | "
	. "<a href=\"index.php?file=Gallery&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPIMG . "</a> | "
	. _SUGGESTIMG . " ]";

        $action = "index.php?file=Suggest&amp;op=add_sug&amp;module=Gallery";
	$autor = $user[2];

	$refuse = "</div></form><br />\n";
    } 
    
    echo "<br /><div style=\"text-align: center;\">" . $titre . "</div><br />\n"
    . "<form method=\"post\" action=\"" . $action . "\" enctype=\"multipart/form-data\" onsubmit=\"backslash('gallery_texte');BBcode_close('gallery_texte');\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\"border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" value=\"" . $content[0] . "\" size=\"40\" /></td></tr>\n"
    . "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"0\">* " . _NONE . "</option>\n";

    $sql = mysql_query("SELECT cid, titre FROM " . GALLERY_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
    while (list($cid, $titre) = mysql_fetch_array($sql))
    {
        $titre = stripslashes($titre);
        $titre = htmlentities($titre);

        if ($content)
        {
            if ($cid == $content[4]) $selected = "selected=\"selected\"";
            else $selected = "";
        } 

        echo "<option value=\"" . $cid . "\" " . $selected . ">* " . $titre . "</option>\n";

        $sql2 = mysql_query("SELECT cid, titre FROM " . GALLERY_CAT_TABLE . " WHERE parentid = '" . $cid . "' ORDER BY position, titre");
        while (list($s_cid, $s_titre) = mysql_fetch_array($sql2))
        {
            $s_titre = stripslashes($s_titre);
            $s_titre = htmlentities($s_titre);

            if ($content)
            {
                if ($s_cid == $content[4]) $selected1 = "selected=\"selected\"";
                else $selected1 = "";
            } 
            echo "<option value=\"" . $s_cid . "\" " . $selected1 . ">&nbsp;&nbsp;&nbsp;" . $s_titre . "</option>\n";
        } 
    } 

    echo "</select>&nbsp;<b>" . _TYPE . "</b>: <select name=\"type\" onchange=\"showtype(this.options[this.selectedIndex].value);\">\n"
    . "<option value=\"image\" ". $selected1 .">" . _IMAGE ."</option><option value=\"video\" ". $selected2 .">" . _VIDEO ."</option><option value=\"youtube\" ". $selected3 .">" . _YOUTUBE ."</option>\n"
    . "</select></td></tr><tr><td><b>" . _AUTHOR . " :</b> <input type=\"text\" name=\"auteur\" size=\"30\" value=\"" . $autor . "\" /></td></tr>\n"
    . "<tr><td align=\"center\">\n";

    buttonBB("gallery_texte");

    echo "</td></tr><tr><td align=\"center\">";

    smiley("gallery_texte");

    echo "</td></tr><tr><td><b>" . _DESCR . " :</b></td></tr>\n"
    . "<tr><td><textarea id=\"gallery_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('gallery_texte');\" onclick=\"storeCaret('gallery_texte');\" onkeyup=\"storeCaret('gallery_texte');\">" . $content[3] . "</textarea></td></tr>\n";

    if ($sug_id != "")
    {
	echo "<tr><td><b>" . _URLIMG . " :</b> <input type=\"text\" name=\"url\" value=\"" . $content[1] . "\" size=\"49\" />\n"
	. "<div id=\"size\" " . $display . "><b>" . _WIDTH . " :</b> <input type=\"text\" name=\"width\" size=\"5\" maxlength=\"5\" value=\"" . $content[8] . "\" />&nbsp;<b>" . _HEIGHT . " :</b> <input type=\"text\" name=\"height\" size=\"5\" maxlength=\"5\" value=\"" . $content[9] . "\" /><br /><br /></div>\n";
    }
    else
    {
	echo "<tr><td><b>" . _URLIMG . " :</b> <input type=\"text\" name=\"url\" size=\"49\" value=\"http://\" />\n"
	. "<div id=\"size\" " . $display . "><b>" . _WIDTH . " :</b> <input type=\"text\" name=\"width\" size=\"5\" maxlength=\"5\" />&nbsp;<b>" . _HEIGHT . " :</b> <input type=\"text\" name=\"height\" size=\"5\" maxlength=\"5\" /><br /><br /></div>\n";

	if ($upload_img == "on") echo "</td></tr><tr><td align=\"left\"><b>" . _UPIMG . " :</b><br /><input type=\"file\" name=\"fichiernom\" /></td></tr><tr><td>&nbsp;\n";
    }

    echo "</td></tr><tr><td><b>" . _URLIMG2 . " :</b> <input type=\"text\" name=\"url2\" value=\"" . $content[2] . "\" size=\"45\" /></td></tr>\n"
    . "<tr><td><b>" . _URLFILE . " :</b> <input type=\"text\" name=\"url_file\" value=\"" . $content[5] . "\" size=\"45\" /></td></tr>\n";

    if ($captcha == 1) create_captcha(1);

    echo "<tr><td>&nbsp;<input type=\"hidden\" name=\"sug_id\" value=\"" . $sug_id . "\" /></td></tr>\n"
    . "</table><div style=\"text-align: center;\"><input type=\"submit\" value=\"" . _SEND . "\" />" . $refuse;
} 

function make_array($data)
{
    include("modules/Suggest/config.php");

    $data['titre'] = htmlentities($data['titre']);
    $data['auteur'] = htmlentities($data['auteur']);
    $data['url'] = htmlentities($data['url']);
    $data['url2'] = htmlentities($data['url2']);
    $data['url_file'] = htmlentities($data['url_file']);
    $data['description'] = htmlentities($data['description']);
    $data['cat'] = htmlentities($data['cat']);


    $data['titre'] = str_replace("|", "|", $data['titre']);
    $data['description'] = str_replace("|", "|", $data['description']);
    $data['auteur'] = str_replace("|", "|", $data['auteur']);

    $filename = $_FILES['fichiernom']['name'];
    $filename = str_replace(" ", "_", $filename);

    if ($filename != "" && $upload_img == "on")
    {
	$f = explode(".", $filename);
	$end = count($f) - 1;
	$ext = $f[$end];

	if (eregi("jpg", $ext) || eregi("jpeg", $ext) || eregi("gif", $ext) || eregi("png", $ext)) $file_upload = "image";
	else if (eregi("avi", $ext) || eregi("wmv", $ext) || eregi("mov", $ext) || eregi("mpg", $ext) || eregi("mpeg", $ext) || eregi("swf", $ext)) $file_upload = "video";

	if (!eregi(".php", $filename) && !eregi(".htm", $filename) && ($file_upload == "image" || $file_upload == "video"))
	{
	    $url_file = $rep_img . time() . "." . $ext;

	    move_uploaded_file($_FILES['fichiernom']['tmp_name'], $url_file) or die ("<br /><br /><div style=\"text-align: center;\"><b>Upload file failed !!!</b></div><br /><br />");
	    @chmod ($url_file, 0644);
	}
	else
	{

	    $url_file = "Error : no image/video file !";
	}
    }
    else
    {
	$url_file = $data['url'];
    }

    $content = $data['titre'] . "|" . $url_file . "|" . $data['url2'] . "|" . $data['description'] . "|" . $data['cat'] . "|" . $data['url_file'] . "|" . $data['auteur'] . "|" . $data['type'] . "|" . $data['width'] . "|" . $data['height'];
    return $content;
} 

function send($data)
{
    global $nuked;

    include("modules/Suggest/config.php");

    $data['titre'] = addslashes($data['titre']);
    $data['description'] = addslashes($data['description']);
    $data['auteur'] = addslashes($data['auteur']);
    $date = time();

    if ($upload_img == "on" && !eregi("http://", $data['url']) && $rep_img != $rep_img_ok && eregi($rep_img, $data['url']))
    {
	$url_ok = str_replace($rep_img, $rep_img_ok, $data['url']);
	$url_dest = $url_ok;

	$is_ok = @rename($data['url'], $url_dest);

	if ($is_ok)
	{    
	    if (is_file($data['url'] ))
	    {
		@chmod($data['url'], 0666);
		@unlink($data['url']);
	    } 
   
	    $url_img = $url_dest;
	}
	else
	{    
	    $url_img = $data['url'];
	}

	@chmod ($url_img, 0644);
    }
    else
    {
	$url_img = $data['url'];
    }

    $upd = mysql_query("INSERT INTO " . GALLERY_TABLE . " ( `sid` , `titre` , `description` , `url` , `url2` , `url_file` , `cat`, `date` , `autor` , `level`, `type`, `width`, `height` ) VALUES ( '' , '" . $data['titre'] . "' , '" . $data['description'] . "' , '" . $url_img . "' , '" . $data['url2'] . "' , '" . $data['url_file'] . "' , '" . $data['cat'] . "' , '" . $date . "' , '" . $data['auteur'] . "', '', '" . $data['type'] . "', '" . $data['width'] . "', '" . $data['height'] . "' )");
} 

?>