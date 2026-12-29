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
translate("modules/Suggest/lang/" . $language . ".lang.php");

opentable();

echo "<script type=\"text/javascript\">\n"
. "<!--\n"
. "\n"
."function trim(string)\n"
."{"
."return string.replace(/(^\s*)|(\s*$)/g,'');"
."}\n"
. "// -->\n"
. "</script>\n";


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
    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Suggest.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
		. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSUGGEST . "</h3></div>\n"	
		. "<div style=\"text-align: center;\">" . _SUGGEST . "<b> | "
		. "<a href=\"index.php?file=Suggest&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
		. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
		. "<td style=\"width: 10%;\" align=\"center\"><b>" . _SUGGESTID . "</b></td>\n"
		. "<td style=\"width: 30%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
		. "<td style=\"width: 30%;\" align=\"center\"><b>" . _NICK . "</b></td>\n"
		. "<td style=\"width: 30%;\" align=\"center\"><b>" . _DATE . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, module, date, user_id FROM " . SUGGEST_TABLE . " ORDER BY module, date");
        $count = mysql_num_rows($sql);
        while (list($sug_id, $mod_name, $date, $id_user) = mysql_fetch_array($sql))
        {
            $date = strftime("%x", $date);

            $sql2 = mysql_query("SELECT id, pseudo FROM " . USER_TABLE . " WHERE id = '" . $id_user . "'");
            $nb_user = mysql_num_rows($sql2);

            if ($nb_user > 0)
            {
                list($user_for, $pseudo) = mysql_fetch_array($sql2);
            } 
            else
            {
                $pseudo = _VISITOR . " (" . $id_user . ")";
				$user_for = 0;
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
            . "<td style=\"width: 10%;\" align=\"center\">" . $sug_id . "</td>\n"
            . "<td style=\"width: 30%;\" align=\"center\"><a href=\"index.php?file=Suggest&amp;page=admin&amp;op=show_suggest&amp;sug_id=" . $sug_id . "\" title=\"" . _SEESUGGEST . "\">" . $mod_name . "</a></td>\n"
            . "<td style=\"width: 30%;\" align=\"center\">" . $pseudo . "</td>\n"
            . "<td style=\"width: 30%;\" align=\"center\">" . $date . "</td></tr>\n";
        }

        if ($count == 0)
        {
            echo "<tr><td colspan=\"4\" align=\"center\">" . _NOSUGGEST . "</td></tr>";
        } 

        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function show_suggest($sug_id)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT module, date, user_id, proposition FROM " . SUGGEST_TABLE . " WHERE id = '" . $sug_id . "'");
        list($mod_name, $date, $id_user, $proposition) = mysql_fetch_array($sql);
        $date = strftime("%x %H:%M", $date);
        $proposition = stripslashes($proposition);
        $content = explode('|', $proposition);

        $sql2 = mysql_query("SELECT id, pseudo FROM " . USER_TABLE . " WHERE id = '" . $id_user . "'");
        $nb_user = mysql_num_rows($sql2);

        if ($nb_user > 0)
        {
            list($user_for, $pseudo) = mysql_fetch_array($sql2);
        } 
        else
        {
            $pseudo = _VISITOR . " (" . $id_user . ")";
			$user_for = 0;
        } 

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Suggest.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
		. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSUGGEST . "</h3></div>\n"
		. "<div style=\"text-align: center;\">" . _SUGGESTBY . "&nbsp;" . $pseudo . "&nbsp;" . _THE . "&nbsp;" . $date . "</div>\n";

        require("modules/Suggest/modules/" . $mod_name . ".php");
        form($content, $sug_id, $user_for);
    } 

    function valid_suggest($data)
    {
        global $nuked, $module;

        require("modules/Suggest/modules/" . $module . ".php");
        send($data);

        $del = mysql_query("DELETE FROM " . SUGGEST_TABLE . " WHERE id = '" . $data['sug_id'] . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SUGGESTADD . "</div><br /><br />";
        redirect("index.php?file=Suggest&page=admin", 1);
    } 

    function del($sug_id)
    {
        global $nuked, $subject, $corps, $user;
		
        $sql = mysql_query("SELECT user_id FROM " . SUGGEST_TABLE . " WHERE id='" . $sug_id . "' ");
		list($for) = @mysql_fetch_array($sql);
		
		$sql = mysql_query("DELETE FROM " . SUGGEST_TABLE . " WHERE id = '" . $sug_id . "'");
		
		//Envoi du MP de refus		
		if ($for != "" && ereg("^[a-zA-Z0-9]+$", $for) && isset($subject) && isset($corps)) 
		{
			require('modules/Userbox/index.php');
			send_message($subject, $for, $corps);
		} else 	echo "<br /><br /><div style=\"text-align: center;\">" . _SUGGESTDEL . "</div><br /><br />";

		redirect("index.php?file=Suggest&page=admin", 2);		
    } 

    function raison($sug_id)
    {
        global $nuked, $user;
  
		echo"<table style=\"width:50%; border:0; align:center; valign:top; margin-left:auto; margin-right:auto\" cellspacing=\"1\" cellpadding=\"1\"><tr>
		<td align=\"center\" colspan=\"2\"><form method=\"POST\" action=\"index.php?file=Suggest&page=admin&op=del&sug_id=" . $sug_id . "\">
		<br><h3>"._RMOTIF."</h3></td></tr>
		<tr>
			<td align=\"left\"><b>"._RSUBJECT."</b> : </td><td><input type=\"text\" name=\"subject\" maxlength=\"100\" value=\"" . _REFUS2 . "\" size=\"45\"></td>
		</tr>
		<tr>
			<td align=\"left\" valign=\"top\"><b>"._RCORPS."</b> : </td><td><textarea id=\"raison\" name=\"corps\" rows=\"10\" cols=\"39\" />" . _REFUS . "\n" . $user[2] . "</textarea></td>
		</tr>
		<tr><td colspan=\"2\"><p align=\"center\">&nbsp;<input type=\"submit\" value=\""._SEND."\"> <input type=\"button\" value=\""._CANCEL."\" onclick=\"document.location.href='index.php?file=Suggest&page=admin&op=del&sug_id=" . $sug_id . "';\"></td></tr>
		</form></table><br><center>[ <a href=\"index.php?file=Suggest&amp;page=admin\"><b>"._BACK."</b></a> ]</center><br>";	
    } 

    function main_pref()
    {
        global $nuked, $language;

        if ($nuked['suggest_avert'] == "on")
        {
            $checked = "checked=\"checked\"";
        } 
		else
		{
	            $checked = "";
		}

		echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Suggest.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
		. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSUGGEST . "</h3></div>\n"	
		. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Suggest&amp;page=admin\">" . _SUGGEST . "</a> | "
		. "</b>" . _PREFS . "</div><br />\n"
		. "<form method=\"post\" action=\"index.php?file=Suggest&amp;page=admin&amp;op=change_pref\">\n"
			. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
		. "<tr><td align=\"center\"><big>" . _PREFS . "</big></td></tr>\n"
		. "<tr><td>" . _SUGGESTMAIL . " : <input class=\"checkbox\" type=\"checkbox\" name=\"suggest_avert\" value=\"on\" " . $checked. " /></td></tr>\n"
		. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
		. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Suggest&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";
    } 

    function change_pref($suggest_avert)
    {
        global $nuked;

        if ($suggest_avert != 'on')
        {
            $suggest_avert = "off";
        } 

        $upd = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $suggest_avert . "' WHERE name = 'suggest_avert'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Suggest&page=admin", 2);
    } 

    switch ($op)
    {
        case"main":
            main();
            break;

        case"module":
            module($mod_name);
            break;

        case"show_suggest":
            show_suggest($sug_id);
            break;

        case"valid_suggest":
            valid_suggest($_POST);
            break;

        case"del":
            del($sug_id);
            break;

        case"raison":
            raison($sug_id);
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($suggest_avert);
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