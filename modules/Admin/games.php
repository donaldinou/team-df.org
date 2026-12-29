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
    function main()
    {
        global $nuked, $language, $bgcolor3, $bgcolor2, $bgcolor1;

        echo "<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function delgame(name, id)\n"
	. "{\n"
	. "if (confirm('" . _DELBLOCK . " '+name+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Admin&page=games&op=del_game&game_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/games.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<div style=\"text-align: center;\"><h3>" . _GAMESADMIN . "</h3></div><br />\n"
	. "<div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin&amp;page=games&amp;op=add_game\"><b>" . _GAMEADD . "</b></a> ]</div><br />\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"70%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 50%;\" align=\"center\"><b>" . _NAME . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _DELETE . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, name FROM " . GAMES_TABLE . " ORDER BY name");
        while (list($game_id, $name) = mysql_fetch_array($sql))
        {
            $name = stripslashes($name);
            $name = htmlentities($name);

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
            . "<td style=\"width: 50%;\" align=\"center\">" . $name . "</td>\n"
            . "<td style=\"width: 25%;\" align=\"center\"><a href=\"index.php?file=Admin&amp;page=games&amp;op=edit_game&amp;game_id=" . $game_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _GAMEEDIT . "\" /></a></td>\n"
            . "<td style=\"width: 25%;\" align=\"center\"><a href=\"javascript:delgame('" . addslashes($name) . "', '" . $game_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _GAMEDEL . "\" /></a></td></tr>\n";
        } 
        echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add_game()
    {
        global $language;

        echo "<script type=\"text/javascript\">\n"
        ."<!--\n"
        ."\n"
        . "function verifchamps()\n"
        . "{\n"
        . "if (document.getElementById('game_nom').value.length == 0)\n"
        . "{\n"
        . "alert('" . _ERRORCHAMPS . "');\n"
        . "return false;\n"
        . "}\n"
        . "\n"
        . "if (document.getElementById('game_icon').value.length == 0)\n"
        . "{\n"
        . "alert('" . _ERRORCHAMPS . "');\n"
        . "return false;\n"
        . "}\n"
    	."\n"
	. "if (document.getElementById('game_titre').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref1').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref2').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref3').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref4').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref5').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
        . "return true;\n"
        . "}\n"
    	."\n"
    	. "// -->\n"
    	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/games.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<div style=\"text-align: center;\"><h3>" . _GAMESADMIN . "</h3></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Admin&amp;page=games&amp;op=send_game\" onsubmit=\"return verifchamps();\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\" border=\"0\">\n"
	. "<tr><td><b>" . _NAME . " :</b> <input id=\"game_nom\" type=\"text\" name=\"nom\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _ICON . " :</b> <input id=\"game_icon\" type=\"text\" name=\"icon\" size=\"49\" />&nbsp[ <a  href=\"#\" onclick=\"javascript:window.open('index.php?file=Admin&amp;page=games&amp;nuked_nude=games&amp;op=show_icon','" . _ICON . "','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=300,height=125,top=30,left=0');return(false)\">" . _SEEICON . "</a> ]</td></tr>\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input id=\"game_titre\" type=\"text\" name=\"titre\" size=\"50\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 1 :</b> <input id=\"game_pref1\" type=\"text\" name=\"pref1\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 2 :</b> <input id=\"game_pref2\" type=\"text\" name=\"pref2\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 3 :</b> <input id=\"game_pref3\" type=\"text\" name=\"pref3\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 4 :</b> <input id=\"game_pref4\" type=\"text\" name=\"pref4\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 5 :</b> <input id=\"game_pref5\" type=\"text\" name=\"pref5\" size=\"30\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr><tr><td align=\"center\"><input type=\"submit\" value=\"" . _SEND . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=games\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_game($nom, $titre, $icon, $pref1, $pref2, $pref3, $pref4, $pref5)
    {
        global $nuked;

        $nom = addslashes($nom);
        $titre = addslashes($titre);
        $pref1 = addslashes($pref1);
        $pref2 = addslashes($pref2);
        $pref3 = addslashes($pref3);
        $pref4 = addslashes($pref4);
        $pref5 = addslashes($pref5);

        $sql = mysql_query("INSERT INTO " . GAMES_TABLE . " ( `id` , `name` , `titre` , `icon` , `pref_1` , `pref_2` , `pref_3` , `pref_4` , `pref_5` ) VALUES ( '' , '" . $nom . "' , '" . $titre . "' , '" . $icon . "' , '" . $pref1 . "' , '" . $pref2 . "' , '" . $pref3 . "' , '" . $pref4 . "' , '" . $pref5 . "')");
        echo "<br /><br /><div style=\"text-align: center;\">" . _GAMESUCCES . "</div><br /><br />";
        redirect("index.php?file=Admin&page=games", 2);
    } 

    function edit_game($game_id)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT name, titre, icon, pref_1, pref_2, pref_3, pref_4, pref_5 FROM " . GAMES_TABLE . " WHERE id = '" . $game_id . "'");
        list($name, $titre, $icon, $pref_1, $pref_2, $pref_3, $pref_4, $pref_5) = mysql_fetch_array($sql);
        $name = stripslashes($name);
        $titre = stripslashes($titre);
        $pref_1 = stripslashes($pref_1);
        $pref_2 = stripslashes($pref_2);
        $pref_3 = stripslashes($pref_3);
        $pref_4 = stripslashes($pref_4);
        $pref_5 = stripslashes($pref_5);

        echo "<script type=\"text/javascript\">\n"
        ."<!--\n"
        ."\n"
        . "function verifchamps()\n"
        . "{\n"
        . "if (document.getElementById('game_nom').value.length == 0)\n"
        . "{\n"
        . "alert('" . _ERRORCHAMPS . "');\n"
        . "return false;\n"
        . "}\n"
        . "\n"
        . "if (document.getElementById('game_icon').value.length == 0)\n"
        . "{\n"
        . "alert('" . _ERRORCHAMPS . "');\n"
        . "return false;\n"
        . "}\n"
    	."\n"
	. "if (document.getElementById('game_titre').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref1').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref2').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref3').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref4').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
	. "if (document.getElementById('game_pref5').value.length == 0)\n"
	. "{\n"
	. "alert('" . _ERRORCHAMPS . "');\n"
   	. "return false;\n"
	. "}\n"
    	."\n"
        . "return true;\n"
        . "}\n"
    	."\n"
    	. "// -->\n"
    	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/games.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<div style=\"text-align: center;\"><h3>" . _GAMESADMIN . "</h3></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Admin&amp;page=games&amp;op=modif_game\" onsubmit=\"return verifchamps();\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\" border=\"0\">\n"
	. "<tr><td><b>" . _NAME . " :</b> <input id=\"game_nom\" type=\"text\" name=\"nom\" size=\"30\" value=\"" . $name . "\" /></td></tr>\n"
	. "<tr><td><b>" . _ICON . " :</b> <input id=\"game_icon\" type=\"text\" name=\"icon\" size=\"49\" value=\"" . $icon . "\" />&nbsp[ <a  href=\"#\" onclick=\"javascript:window.open('index.php?file=Admin&amp;page=games&amp;nuked_nude=games&amp;op=show_icon','" . _ICON . "','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=300,height=125,top=30,left=0');return(false)\">" . _SEEICON . "</a> ]</td></tr>\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input id=\"game_titre\" type=\"text\" name=\"titre\" size=\"50\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 1 :</b> <input id=\"game_pref1\" type=\"text\" name=\"pref1\" size=\"30\" value=\"" . $pref_1 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 2 :</b> <input id=\"game_pref2\" type=\"text\" name=\"pref2\" size=\"30\" value=\"" . $pref_2 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 3 :</b> <input id=\"game_pref3\" type=\"text\" name=\"pref3\" size=\"30\" value=\"" . $pref_3 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 4 :</b> <input id=\"game_pref4\" type=\"text\" name=\"pref4\" size=\"30\" value=\"" . $pref_4 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _PREFNAME . " 5 :</b> <input id=\"game_pref5\" type=\"text\" name=\"pref5\" size=\"30\" value=\"" . $pref_5 . "\" /></td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"game_id\" value=\"" . $game_id . "\" /></td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" value=\"" . _SEND . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=games\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

    } 

    function modif_game($game_id, $nom, $titre, $icon, $pref1, $pref2, $pref3, $pref4, $pref5)
    {
        global $nuked;

        $nom = addslashes($nom);
        $titre = addslashes($titre);
        $pref1 = addslashes($pref1);
        $pref2 = addslashes($pref2);
        $pref3 = addslashes($pref3);
        $pref4 = addslashes($pref4);
        $pref5 = addslashes($pref5);

        $sql = mysql_query("UPDATE " . GAMES_TABLE . " SET name = '" . $nom . "', titre = '" . $titre . "', icon = '" . $icon . "', pref_1 = '" . $pref1 . "', pref_2 = '" . $pref2 . "', pref_3 = '" . $pref3 . "', pref_4 = '" . $pref4 . "', pref_5 = '" . $pref5 . "' WHERE id = '" . $game_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _GAMEMODIF . "</div><br /><br />";
        redirect("index.php?file=Admin&page=games", 2);
    } 

    function del_game($game_id)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . GAMES_TABLE . " WHERE id = '" . $game_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _GAMEDELETE . "</div><br /><br />";
        redirect("index.php?file=Admin&page=games", 2);
    } 
    
    function show_icon()
    {
    global $bgcolor2, $theme;

    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
    . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
    . "<head><title>" . _ICONLIST . "</title>\n"
    . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
    . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
    . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
    . "<body style=\"background: " . $bgcolor2 . ";\">\n";

    echo "<script type=\"text/javascript\">\n"
    . "<!--\n"
    . "\n"
    . "function go(img) {\n"
    . "opener.document.getElementById('game_icon').value=img;\n"
    . "}\n"
    . "\n"
    . "// -->\n"
    . "</script>\n";

    echo "<div style=\"text-align: center;\"><br /><b>" . _CLICICON . "</b></div>\n"
    . "<div style=\"text-align: center;\"><br />\n";

    if ($dir = @opendir("images/games/"))
    {
        while (false !== ($f = readdir($dir)))
        {
            if ($f != "." && $f != ".." && $f != "index.html"  && $f != "Thumbs.db")
            {
                $icon = "images/games/" . $f;
                echo " <a href=\"#\" onclick=\"javascript:go('" . $icon . "');\"><img style=\"border: 0;\" src=\"images/games/" . $f . "\" alt=\"\" title=\"" . $f . "\" /></a>";      
            } 
        } 

        closedir($dir);
    } 
    echo "</div><div style=\"text-align: center;\"><br /><b><a href=\"#\" onclick=\"self.close()\">" . _CLOSEWINDOWS . "</a></b></div></body></html>";
}

    switch ($op)
    {
        case "add_game":
	opentable();
	add_game();
	closetable();
            break;

        case "send_game":
	opentable();
	send_game($nom, $titre, $icon, $pref1, $pref2, $pref3, $pref4, $pref5);
	closetable();
            break;

        case "edit_game":
	opentable();
	edit_game($game_id);
	closetable();
            break;

        case "modif_game":
	opentable();
	modif_game($game_id, $nom, $titre, $icon, $pref1, $pref2, $pref3, $pref4, $pref5);
	closetable();
            break;

        case "del_game":
	opentable();
	del_game($game_id);
	closetable();
            break;

        case "main":
	opentable();
        main();
	closetable();
        break;
		
	case"show_icon":
	show_icon();
	break;

        default:
	opentable();
        main();
	closetable();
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