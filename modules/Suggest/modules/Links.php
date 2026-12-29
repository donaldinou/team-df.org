<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - Portal PHP                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("Links.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

function form($content, $sug_id)
{
    global $nuked, $user, $module, $language, $op, $captcha;

    translate("modules/Links/lang/" . $language . ".lang.php");

    if ($content != "")
    {
        $titre = "<big><b>" . _VALIDLINK . "</b></big>";
        $action = "index.php?file=Suggest&amp;page=admin&amp;op=valid_suggest&amp;module=Links";
 	$pays = $content[5];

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
        $titre = "<big><b> " . _WEBLINKS . " </b></big></div>\n"
	. "<div style=\"text-align: center;\"><br />\n"
	. "[ <a href=\"index.php?file=Links\" style=\"text-decoration: underline\">" . _INDEXLINKS . "</a> | "
	. "<a href=\"index.php?file=Links&amp;op=classe&amp;orderby=news\" style=\"text-decoration: underline\">" . _NEWSLINK . "</a> | "
	. "<a href=\"index.php?file=Links&amp;op=classe&amp;orderby=count\" style=\"text-decoration: underline\">" . _TOPLINKS . "</a> | "
	. _SUGGESTLINK . " ]";

        $action = "index.php?file=Suggest&amp;op=add_sug&amp;module=Links";
	$refuse = "</div></form><br />\n";

            if ($language == "french")
            {
                $pays = "France.gif";
            } 
            else
            {
                $pays = "";
            }

    } 
   
    echo "<br /><div style=\"text-align: center;\">" . $titre . "</div><br />\n"
    . "<form method=\"post\" action=\"" . $action . "\" onsubmit=\"backslash('link_texte');BBcode_close('link_texte');\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\"border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" value=\"" . $content[0] . "\" size=\"40\" /></td></tr>\n"
    . "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"0\">* " . _NONE . "</option>\n";

    $sql = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, titre");
    while (list($cid, $titre) = mysql_fetch_array($sql))
    {
        $titre = stripslashes($titre);
        $titre = htmlentities($titre);

        if ($content)
        {
            if ($cid == $content[3]) $selected = "selected=\"selected\"";
            else $selected = "";
        } 

        echo "<option value=\"" . $cid . "\" " . $selected . ">* " . $titre . "</option>\n";

        $sql2 = mysql_query("SELECT cid, titre FROM " . LINKS_CAT_TABLE . " WHERE parentid = '" . $cid . "' ORDER BY position, titre");
        while (list($s_cid, $s_titre) = mysql_fetch_array($sql2))
        {
            $s_titre = stripslashes($s_titre);
            $s_titre = htmlentities($s_titre);

            if ($content)
            {
                if ($s_cid == $content[3]) $selected1 = "selected=\"selected\"";
                else $selected1 = "";
            } 

            echo "<option value=\"" . $s_cid . "\" " . $selected1 . ">&nbsp;&nbsp;&nbsp;" . $s_titre . "</option>\n";
        } 
    } 

    echo "</select></td></tr><tr><td><b>" . _COUNTRY . " :</b> <select name=\"country\"><option value=\"\">* " . _NOCOUNTRY . "</option>\n";

            $rep = @opendir("images/flags");
            while ($f = readdir($rep))
            {
                if ($f != ".." && $f != "." && $f != "Thumbs.db")
                {
                    if ($f == $pays)
                    {
                        $checked = "selected=\"selected\"";
                    } 
                    else
                    {
                        $checked = "";
                    } 
                    list ($country, $ext) = split ('[.]', $f);
                    echo "<option value=\"" . $f . "\" " . $checked . ">" . $country . "</option>\n";
                } 
            } 
            closedir($rep);
            clearstatcache();

    echo "</select></td></tr><tr><td align=\"center\">\n";

    buttonBB("link_texte");

    echo "</td></tr><tr><td align=\"center\">\n";

    smiley("link_texte");

	if($op == "show_suggest" && $content[1] != ""){$button = "<input type=\"button\" name=\"bscreen\" value=\"" . _VIEW . "\" Onclick=\"window.open('$content[1]', 'screen','width=800,height=600,resizable=yes,status=no,location=yes,toolbar=yes,menubar=no');\" /></input>";}

    echo "</td></tr><tr><td><b>" . _DESCR . " : </b></td></tr>\n"
    . "<tr><td><textarea id=\"link_texte\" name=\"description\" rows=\"10\" cols=\"65\" onselect=\"storeCaret('link_texte');\" onclick=\"storeCaret('link_texte');\" onkeyup=\"storeCaret('link_texte');\">" . $content[2] . "</textarea></td></tr>\n"
    . "<tr><td><b>" . _URL . " :</b> <input type=\"text\" name=\"url\" value=\"" . $content[1] . "\" size=\"55\" /> " . $button . "</td></tr>\n"
    . "<tr><td><b>" . _WEBMASTER . " :</b>  <input type=\"text\" name=\"webmaster\" value=\"" . $content[4] . "\" size=\"30\" /></td></tr>\n";
    
	if ($captcha == 1) create_captcha(1);
	
	echo "<tr><td>&nbsp;<input type=\"hidden\" name=\"sug_id\" value=\"" . $sug_id . "\" /></td></tr>\n"
    . "</table><div style=\"text-align: center;\"><input type=\"submit\" value=\"" . _SEND . "\" />" . $refuse;
} 

function make_array($data)
{
    $data['titre'] = htmlentities($data['titre']);
    $data['url'] = htmlentities($data['url']);
    $data['description'] = htmlentities($data['description']);
    $data['cat'] = htmlentities($data['cat']);
    $data['webmaster'] = htmlentities($data['webmaster']);
    $data['country'] = htmlentities($data['country']);

    $data['titre'] = str_replace("|", "&#124;", $data['titre']);
    $data['description'] = str_replace("|", "&#124;", $data['description']);
    $data['webmaster'] = str_replace("|", "&#124;", $data['webmaster']);

    $content = $data['titre'] . "|" . $data['url'] . "|" . $data['description'] . "|" . $data['cat'] . "|" . $data['webmaster'] . "|" . $data['country'];
    return $content;
} 

function send($data)
{
    global $nuked;

    $date = time();
    $data['titre'] = addslashes($data['titre']);
    $data['description'] = addslashes($data['description']);
    $data['webmaster'] = addslashes($data['webmaster']);

    $upd = mysql_query("INSERT INTO " . LINKS_TABLE . " ( `id` , `date` , `titre` , `description` , `url` , `cat` , `webmaster`, `country`, `count` ) VALUES ( '' , '" . $date . "' , '" . $data['titre'] . "' , '" . $data['description'] . "' , '" . $data['url'] . "' , '" . $data['cat'] . "' , '" . $data['webmaster'] . "' , ' " . $data['country'] . "' , '' )");
} 

?>