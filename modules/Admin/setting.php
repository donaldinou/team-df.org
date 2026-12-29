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
translate("modules/Admin/lang/" . $language . ".lang.php");

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 

if ($visiteur == 9)
{
    function select_theme($mod)
    {
        $handle = @opendir("themes/");
        while (false !== ($f = readdir($handle)))
        {
            if ($f != "." && $f != ".." && $f != "CVS" && $f != "index.html" && !ereg("[.]", $f))
            {
                if ($mod == $f)
                {
                    $checked = "selected=\"selected\"";
                } 
                else
                {
                    $checked = "";
                } 

                if (is_file("themes/" . $f . "/theme.php"))
                {
                    echo "<option value=\"" . $f . "\" " . $checked . ">" . $f . "</option>\n";
                } 
            } 
        } 
        closedir($handle);
    } 

    function select_langue($mod)
    {
        if ($rep = @opendir("lang/"))
        {
            while (false !== ($f = readdir($rep)))
            {
                if ($f != ".." && $f != "." && $f != "index.html")
                {
                    list ($langfile, ,) = split ('[.]', $f);

                    if ($mod == $langfile)
                    {
                        $checked = "selected=\"selected\"";
                    } 
                    else
                    {
                        $checked = "";
                    } 
                        echo "<option value=\"" . $langfile . "\" " . $checked . ">" . $langfile . "</option>\n";
                }
            } 

            closedir($rep);
        } 
    } 

    function select_mod($mod)
    {
        global $nuked;

        $sql = mysql_query("SELECT nom FROM " . MODULES_TABLE . " ORDER BY nom");
        while (list($nom) = mysql_fetch_array($sql))
        {
            if ($mod == $nom)
            {
                $checked = "selected=\"selected\"";
            } 
            else
            {
                $checked = "";
            } 

            if (is_file("modules/" . $nom . "/index.php")) echo "<option value=\"" . $nom . "\" " . $checked . ">" . $nom . "</option>\n";
        } 
    } 


    function edit_config()
    {
        global $nuked, $language;

        opentable();

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/preference.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _PREFGEN . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Admin&amp;page=setting&amp;op=save_config\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr><td colspan=\"2\"><big><b>" . _GENERAL . "</b></big></td></tr>\n"
	. "<tr><td>" . _SITENAME . " :</td><td><input type=\"text\" name=\"name\" size=\"40\" value=\"" . $nuked['name'] . "\" /></td></tr>\n"
	. "<tr><td>" . _SLOGAN . " : </td><td><input type=\"text\" name=\"slogan\" size=\"40\" value=\"" . $nuked['slogan'] . "\" /></td></tr>\n"
	. "<tr><td>" . _TAGPRE . " :</td><td><input type=\"text\" name=\"tag_pre\" size=\"10\" value=\"" . $nuked['tag_pre'] . "\" />&nbsp;" . _TAGSUF . " :<input type=\"text\" name=\"tag_suf\" size=\"10\" value=\"" . $nuked['tag_suf'] . "\" /></td></tr>\n"
	. "<tr><td>" . _SITEURL . " :</td><td><input type=\"text\" name=\"url\" size=\"40\" value=\"" . $nuked['url'] . "\" /></td></tr>\n"
	. "<tr><td>" . _ADMINMAIL . " :</td><td><input type=\"text\" name=\"mail\" size=\"40\" value=\"" . $nuked['mail'] . "\" /></td></tr>\n"
	. "<tr><td>" . _FOOTMESS . " :</td><td><textarea name=\"footmessage\" cols=\"50\" rows=\"6\">" . $nuked['footmessage'] . "</textarea></td></tr>\n"
	. "<tr><td>" . _SITESTATUS . " :</td><td><select name=\"nk_status\">\n";

        if ($nuked['nk_status'] == "open")
	{
            $checked11 = "selected=\"selected\"";
            $checked12 = "";
	}
        else if ($nuked['nk_status'] == "closed")
	{
            $checked12 = "selected=\"selected\"";
            $checked11 = "";
	}

	echo "<option value=\"open\" " . $checked11 . ">" . _OPENED . "</option>\n"
	. "<option value=\"closed\" " . $checked12 . ">" . _CLOSED . "</option>\n"
	. "</select></td></tr><tr><td>" . _SITEINDEX . " :</td><td><select name=\"index_site\">\n";

        select_mod($nuked['index_site']);

        echo "</select></td></tr><tr><td>" . _THEMEDEF . " :</td><td><select name=\"theme\">\n";

        select_theme($nuked['theme']);

        echo "</select></td></tr><tr><td>" . _LANGDEF . " :</td><td><select name=\"langue\">\n";

        select_langue($nuked['langue']);

        echo "</select></td></tr>\n";

        if ($nuked['inscription'] == "on")
	{
            $checked1 = "selected=\"selected\"";
            $checked2 = "";
            $checked3 = "";
	}
        else if ($nuked['inscription'] == "off") 
	{
            $checked2 = "selected=\"selected\"";
            $checked1 = "";
            $checked3 = "";
	}
        else if ($nuked['inscription'] == "mail")
	{
            $checked3 = "selected=\"selected\"";
            $checked1 = "";
            $checked2 = "";
	}


        if ($nuked['inscription_avert'] == "on") $checked4 = "checked=\"checked\"";
        else $checked4 = "";


        if ($nuked['validation'] == "auto")
	{
            $checked5 = "selected=\"selected\"";
            $checked6 = "";
            $checked7 = "";
	}
        else if ($nuked['validation'] == "admin")
	{
            $checked6 = "selected=\"selected\"";
            $checked5 = "";
            $checked7 = "";
	}
        else if ($nuked['validation'] == "mail")
	{
            $checked7 = "selected=\"selected\"";
            $checked5 = "";
            $checked6 = "";
	}
	

	if ($nuked['avatar_upload'] == "on") $checked8 = "checked=\"checked\"";
        else $checked8 = "";

	if ($nuked['avatar_url'] == "on") $checked9 = "checked=\"checked\"";
        else $checked9 = "";

	if ($nuked['user_delete'] == "on") $checked10 = "checked=\"checked\"";
        else $checked10 = "";
	
	$nuked['level_analys']==-1?$level_analys=_OFFMODULE:$level_analys=$nuked['level_analys'];
	
        echo "<tr><td>" . _REGISTRATION . " :</td><td><select name=\"inscription\">\n"
	. "<option value=\"on\" " . $checked1 . ">" . _OPEN . "</option>\n"
	. "<option value=\"off\" " . $checked2 . ">" . _CLOSE . "</option>\n"
	. "<option value=\"mail\" " . $checked3 . ">" . _BYMAIL . "</option></select></td></tr>\n"
	. "<tr><td>" . _VALIDATION . " :</td><td><select name=\"validation\">\n"
	. "<option value=\"auto\" " . $checked5 . ">" . _AUTO . "</option>\n"
	. "<option value=\"admin\" " . $checked6 . ">" . _ADMINISTRATOR . "</option>\n"
	. "<option value=\"mail\" " . $checked7 . ">" . _BYMAIL . "</option></select></td></tr>\n"
	. "<tr><td>" . _USERDELETE . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"user_delete\" value=\"on\" " . $checked10 . " /></td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _SITEMEMBERS . "</b></big></td></tr>\n"
	. "<tr><td>" . _NUMBERMEMBER . " :</td><td><input type=\"text\" name=\"max_members\" size=\"2\" value=\"" . $nuked['max_members'] . "\" /></td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _AVATARS . "</b></big></td></tr>\n"
	. "<tr><td>" . _AVATARUPLOAD . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"avatar_upload\" value=\"on\" " . $checked8 . " /></td></tr>\n"
	. "<tr><td>" . _AVATARURL . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"avatar_url\" value=\"on\" " . $checked9 . " /></td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _REGISTRATION . "</b></big></td></tr>"
	. "<tr><td>" . _REGISTERMAIL . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"inscription_avert\" value=\"on\" " . $checked4 . " /></td></tr>\n"
	. "<tr><td>" . _REGISTERDISC . " :</td><td><textarea name=\"inscription_charte\" cols=\"50\" rows=\"6\">" . $nuked['inscription_charte'] . "</textarea></td></tr>\n"
	. "<tr><td>" . _REGISTERTXT . " :</td><td><textarea name=\"inscription_mail\" cols=\"50\" rows=\"6\">" . $nuked['inscription_mail'] . "</textarea></td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _STATS . "</b></big></td></tr>\n"
	. "<tr><td>" . _VISITTIME . " :</td><td><input type=\"text\" name=\"visit_delay\" size=\"2\" value=\"" . $nuked['visit_delay'] . "\" /></td></tr>\n"
	. "<tr><td>" . _LEVELANALYS . " :</td><td><select name=\"level_analys\"><option value=\"" . $nuked['level_analys'] . "\">" . $level_analys . "</option>\n"
	. "<option value='-1'>" . _OFFMODULE . "</option>\n"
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
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _OPTIONCONNEX . "</b></big></td></tr>\n"
	. "<tr><td>" . _COOKIENAME . " :</td><td><input type=\"text\" name=\"cookiename\" size=\"20\" value=\"" . $nuked['cookiename'] . "\" /></td></tr>\n"
	. "<tr><td>" . _CONNEXMIN . " :</td><td><input type=\"text\" name=\"sess_inactivemins\" size=\"2\" value=\"" . $nuked['sess_inactivemins'] . "\" /></td></tr>\n"
	. "<tr><td>" . _CONNEXDAY . " :</td><td><input type=\"text\" name=\"sess_days_limit\" size=\"3\" value=\"" . $nuked['sess_days_limit'] . "\" /></td></tr>\n"
	. "<tr><td>" . _CONNEXSEC . " :</td><td><input type=\"text\" name=\"nbc_timeout\" size=\"3\" value=\"" . $nuked['nbc_timeout'] . "\" /></td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><big><b>" . _METATAG . "</b></big></td></tr>\n"
	. "<tr><td>" . _METAWORDS . " :</td><td><input type=\"text\" name=\"keyword\" size=\"40\" value=\"" . $nuked['keyword'] . "\" /></td></tr>\n"
	. "<tr><td>" . _METADESC . " :</td><td><textarea name=\"description\" cols=\"50\" rows=\"6\">" . $nuked['description'] . "</textarea></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"ok\" value=\"" . _MODIF . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

        closetable();
    } 

    function save_config()
    {
        global $nuked;

        if ($_POST['inscription_avert'] != "on") $_POST['inscription_avert'] = "off";
        if ($_POST['avatar_upload'] != "on") $_POST['avatar_upload'] = "off";
        if ($_POST['avatar_url'] != "on") $_POST['avatar_url'] = "off";
		if ($_POST['user_delete'] != "on") $_POST['user_delete'] = "off";
		if (substr($_POST['url'], -1) == "/") $_POST['url'] = substr($_POST['url'], 0, -1); 
		$_POST['cookiename'] = str_replace(' ','',$_POST['cookiename']);

        $sql = mysql_query("SELECT name, value  FROM " . CONFIG_TABLE);
        while (list($config_name, $config_value) = mysql_fetch_array($sql))
        {
            $default_config[$config_name] = $config_value;
            $new[$config_name] = (isset($_POST[$config_name])) ? $_POST[$config_name] : $default_config[$config_name];
            $new_value = addslashes($new[$config_name]);
            $upd = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $new_value . "' WHERE name = '" . $config_name . "'");
        } 

        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _CONFIGSAVE . "</div><br /><br />";
        redirect("index.php?file=Admin", 2);
        closetable();
    } 

    switch ($op)
    {
        case "save_config":
            save_config($_POST);
            break;

        default:
            edit_config();
            break;
    } 

} 
else if ($visiteur > 1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 

?>