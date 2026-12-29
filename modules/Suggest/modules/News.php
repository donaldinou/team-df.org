<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - Portal PHP                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("News.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

function form($content, $sug_id)
{
    global $nuked, $user, $module, $captcha;

    if ($content != "")
    {
        $titre = "<big><b>" . _VALIDNEWS . "</big></b>";
        $action = "index.php?file=Suggest&amp;page=admin&amp;op=valid_suggest&amp;module=News";
        $autor = $content[2];
        $autor_id = $content[3];
	$date = $content[4];

	echo "<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function del_sug(id)\n"
	. "{\n"
	. "if (confirm('" . _DELETESUG . " '+id+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Suggest&page=admin&op=raison&sug_id='+id;}\n"
	. "}\n"
	. "\n"
	. "// -->\n"
	. "</script>\n";

        $refuse = "&nbsp;<input type=\"button\" value=\"" . _REMOVE . "\" onclick=\"javascript:del_sug('" . $sug_id . "');\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Suggest&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 
    else
    {
        $titre = "<a href=\"index.php?file=News\" style=\"text-decoration:none\"><big><b>" . _NEWS . "</b></big></a> &gt; <big><b>" . _SUG . "</b></big>";
        $action = "index.php?file=Suggest&amp;op=add_sug&amp;module=News";
        $autor = $user[2];
        $autor_id = $user[0];
        $date = time();
	$refuse = "</div></form><br />\n";
    } 
    
    echo "<br /><div style=\"text-align: center;\">" . $titre . "</div><br />\n"
    . "<form method=\"post\" action=\"" . $action . "\" onsubmit=\"backslash('news_texte');BBcode_close('news_texte');\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\"border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" maxlength=\"100\" size=\"45\" value=\"" . $content[0] . "\" /></td></tr>\n"
    . "<tr><td><b>" . _SUBJECT . " :</b> <select name=\"cat\">\n";

    $sql = mysql_query("SELECT nid, titre FROM " . NEWS_CAT_TABLE . " ORDER BY titre");
    while (list($nid, $cat_name) = mysql_fetch_array($sql))
    {
        $cat_name = stripslashes($cat_name);
        $cat_name = htmlentities($cat_name);

        if ($content)
        {
            if ($cat_name == $content[5]) $selected = "selected=\"selected\"";
            else $selected = "";
        } 

        echo "<option value=\"" . $nid . "\" " . $selected . ">" . $cat_name . "</option>\n";
    } 

    echo "</select></td></tr><tr><td align=\"center\">\n";

    buttonBB("news_texte");

    echo "</td></tr><tr><td align=\"center\">\n";

    smiley("news_texte");

    echo "</td></tr><tr><td><b>" . _TEXT . " :</b></td></tr>\n"
    . "<tr><td><textarea id=\"news_texte\" name=\"texte\" cols=\"65\" rows=\"12\" onselect=\"storeCaret('news_texte');\" onclick=\"storeCaret('news_texte');\" onkeyup=\"storeCaret('news_texte');\">" . $content[1] . "</textarea></td></tr>\n";
    
	if ($captcha == 1) create_captcha(1);
	
	echo "<tr><td>&nbsp;<input type=\"hidden\" name=\"sug_id\" value=\"" . $sug_id . "\" />\n"
    . "<input type=\"hidden\" name=\"auteur\" value=\"" . $autor . "\" />\n"
    . "<input type=\"hidden\" name=\"auteur_id\" value=\"" . $autor_id . "\" />\n"
    . "<input type=\"hidden\" name=\"date\" value=\"" . $date . "\" /></td></tr>\n"
    . "</table><div style=\"text-align: center;\"><input type=\"submit\" value=\"" . _SEND . "\" />" . $refuse;
} 

function make_array($data)
{
    $data['titre'] = htmlentities($data['titre']);
    $data['texte'] = htmlentities($data['texte']);
    $data['auteur'] = htmlentities($data['auteur']);
    $data['auteur_id'] = htmlentities($data['auteur_id']);
    $data['date'] = htmlentities($data['date']);
    $data['cat'] = htmlentities($data['cat']);

    $data['titre'] = str_replace("|", "&#124;", $data['titre']);
    $data['texte'] = str_replace("|", "&#124;", $data['texte']);

    $content = $data['titre'] . "|" . $data['texte'] . "|" . $data['auteur'] . "|" . $data['auteur_id'] . "|" . $data['date'] . "|" . $data['cat'];
    return $content;
} 

function send($data)
{
    global $nuked;

    if ($data['auteur'] != "")
    {
        $autor = $data['auteur'];
    } 
    else
    {
        $autor = $user[2];
    } 

    if ($data['auteur_id'] != "")
    {
        $autor_id = $data['auteur_id'];
    } 
    else
    {
        $autor_id = $user[0];
    } 

    $data['titre'] = addslashes($data['titre']);
    $data['texte'] = addslashes($data['texte']);

    $add = mysql_query("INSERT INTO " . NEWS_TABLE . " ( `id` , `cat` , `titre` , `auteur` , `auteur_id` , `texte` , `suite` , `date` , `bbcodeoff` , `smileyoff` ) VALUES ( '' , '" . $data['cat'] . "' , '" . $data['titre'] . "' , '" . $autor . "' , '" . $autor_id . "' , '" . $data['texte'] . "' , '' , '" . $data['date'] . "' , '' , '' )");
} 


?>