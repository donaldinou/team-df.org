<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

/**
 * CHANGELOG:
 *		13/05/08	->	Add the description' param
 *		13/05/08	->	Add the name' param
 *		13/05/08	->	Add the type' param
 *		13/05/08	->	Add alternate management
 *		13/05/08  ->  Add the maxplayers param
 *		13/05/08  ->  Add the image management 
 */

if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $user, $language;
translate("modules/Server/lang/" . $language . ".lang.php");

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
    function main_cat()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_cat(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETESERV . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Server&page=admin&op=del_cat&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Server&amp;page=admin\">" . _SERVER . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=add_serveur\">" . _ADDSERVER . "</a> | "
	. "</b>" . _CATMANAGEMENT . "<b> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"70%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 60%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT cid, titre FROM " . SERVER_CAT_TABLE . " ORDER BY titre");
        $nbcat = mysql_num_rows($sql);
        if ($nbcat > 0)
        {
	    while (list($cid, $titre) = mysql_fetch_row($sql))
	    {
		$titre = stripslashes($titre);
		$titre = htmlentities($titre);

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
		. "<td align=\"center\">" . $titre . "</td>\n"
		. "<td align=\"center\"><a href=\"index.php?file=Server&amp;page=admin&amp;op=edit_cat&amp;cid=" . $cid . "\" ><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISCAT . "\" /></a></td>\n"
		. "<td align=\"center\"><a href=\"javascript:del_cat('" . addslashes($titre) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a></td></tr>\n";
	    }
	}
	else 
	{
		echo "<tr><td align=\"center\" colspan=\"3\">" . _NONECATINDATABASE . "</td></tr>\n"; 
	}

	echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin&amp;op=add_cat\"><b>" . _ADDCAT . "</b></a> ]</div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add_cat()
    {
        global $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"
	. "<br /><form method=\"post\" action=\"index.php?file=Server&amp;page=admin&amp;op=send_cat\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td align=\"center\"><b>" . _TITLE . " : </b><input type=\"text\" name=\"titre\" size=\"30\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr><tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _CREATECAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_cat($titre, $description)
    {
        global $nuked;

        $description = addslashes($description);
        $titre = addslashes($titre);

        $sql = mysql_query("INSERT INTO " . SERVER_CAT_TABLE . " ( `cid` , `titre` , `description` ) VALUES ( '" . $cid . "' , '" . $titre . "' , '" . $description . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATADD . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin&op=main_cat", 2);
    } 

    function edit_cat($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT titre, description FROM " . SERVER_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        list($titre, $description) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $description = stripslashes($description);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"
	. "<br /><form method=\"post\" action=\"index.php?file=Server&amp;page=admin&amp;op=modif_cat\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td align=\"center\"><b>" . _TITLE . " : </b><input type=\"text\" name=\"titre\" size=\"30\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" /></td></tr><tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\">" . $description . "</textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _MODIFTHISCAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function modif_cat($cid, $titre, $description)
    {
        global $nuked;

        $description = addslashes($description);
        $titre = addslashes($titre);

        $sql = mysql_query("UPDATE " . SERVER_CAT_TABLE . " SET titre = '" . $titre . "', description = '" . $description . "' WHERE cid = '" . $cid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin&op=main_cat", 2);
    } 

    function del_cat($cid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . SERVER_CAT_TABLE . " WHERE cid = '" . $cid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATDEL . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin&op=main_cat", 2);
    } 

    function select_serv_cat()
    {
        global $nuked;

        $sql = mysql_query("SELECT cid, titre FROM " . SERVER_CAT_TABLE . " ORDER BY titre");
        while (list($cid, $titre) = mysql_fetch_row($sql))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            echo "<option value=\"" . $cid . "\">" . $titre . "</option>\n";
        } 
    } 

    function add_serveur()
    {
        global $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Server&amp;page=admin\">" . _SERVER . "</a> | "
	. "</b>" . _ADDSERVER . "<b> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Server&amp;page=admin&amp;op=send_serveur\" enctype=\"multipart/form-data\">\n" // NOTA: edit by Donald
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _SERVIP . "</b> <input type=\"text\" name=\"ip_serv\" size=\"30\" />&nbsp;<b>" . _SERVPORT . "</b> <input type=\"text\" size=\"10\" maxlength=\"20\" name=\"port\" /></td></tr>\n"
	. "<tr><td><b>" . _SERVERGAME . "</b> <select name=\"game\">\n"
	. "<option value=\"CSS\">CSS</option>\n"
	. "<option value=\"HL2\">HL2</option>\n"
	. "<option value=\"HL\">HL</option>\n"
	. "<option value=\"DOOM3\">DOOM3</option>\n"
	. "<option value=\"FARCRY\">FARCRY</option>\n"
	. "<option value=\"Q3\">Q3</option>\n"
	. "<option value=\"MOHAA\">MOHAA</option>\n"
	. "<option value=\"RTCW\">RTCW</option>\n"
	. "<option value=\"COD\">COD</option>\n"
	. "<option value=\"UT\">UT</option>\n"
	. "<option value=\"UT2003\">UT2003</option>\n"
	. "<option value=\"UT2004\">UT2004</option>\n"
	. "<option value=\"IGI2\">IGI2</option>\n"
	. "<option value=\"NWN\">NWN</option>\n"
	. "<option value=\"AA\">AA</option>\n"
	. "<option value=\"BTF1942\">BTF1942</option>\n"
	. "</select>&nbsp;<b>" . _SERVERPASS . " :</b> <input type=\"text\" name=\"pass\" size=\"10\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\">\n";

        select_serv_cat();
		
		// NOTA: edit by Donald
		echo "</select></td></tr><tr><td>\n";
		buttonBB('server_description');
		echo "</td></tr><tr><td>\n";
        smiley("server_description");
		echo '</td></tr><tr><td><b>' . _DESCR . ' : </b><br />'."\n"
	. '<textarea id="server_description" name="description" rows="10" cols="50" onselect="storeCaret(\'server_description\');" onclick="storeCaret(\'server_description\');" onkeyup="storeCaret(\'server_description\');"></textarea>'."\n"
  . '</td></tr></table>'."\n"
  
  . '<br/><fieldset style="text-align: center;">'
  . '<legend>' . _ADMINALTERNATE . '</legend>'."\n"
  . '<table style="margin-left: auto;margin-right: auto;text-align: left;" border="0" cellspacing="0" cellpadding="2">'
  . '<tr><td><b>' . _SERVERNAME . ' : </b></td<td><input type="text" name="servername" size="30" maxlength="64"/>&nbsp;'
	. '</td></tr><tr><td><b>'. _SERVERTYPE .' : </b></td><td><input type="texte" "name="servertype" size="15" maxlength="32"/>&nbsp;</td></tr>'
	. '<tr><td><b>'. _SERVERMAXPLAYERS .' : </b></td><td><input type="text" name="maxplayers" size="5" maxlength="3"/></td></tr>'
	. '<tr><td><b>'. _SERVERIMG .' : </b></td><td align="left"><input type="text" name="imgserver" size="30" maxlength="64"/></td></tr>'
  . '<tr><td>&nbsp;</td><td align="left"><input type="file" name="img" size="30" maxlength="64"/></td></tr>'
	. '<tr><td colspan="2"><input type="checkbox" checked="checked" name="isalternate" id="server_alternate" value="true">'
	. '<label for="server_alternate"><b> '. _SERVERALTERNATE .'</b></label>'
	. '</td></tr></table></fieldset></div>'."\n"
		//
		
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"send\" value=\"" . _ADDTHISSERV . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";
    } 
	
	/*
	 * NOTA: edit by Donald: Add the description param, servername param, servertype param, serveralternate param
	 */
    function send_serveur($ip_serv, $port, $servername, $game, $pass, $cat, $servertype, $description, $maxplayers, $imgserver, $img, $isalternate)
    {
        global $nuked;
    		// NOTA: edit by Donald
    		$servername = addslashes($servername);
    		$servername = htmlentities($servername);
    		$servertype = addslashes($servertype);
    		$servertype = htmlentities($servertype);
    		$description = addslashes($description);
    		$description = htmlentities($description);
    		if (!isset($isalternate) && $isalternate != 'true') {
    			$isalternate = 'false';
    		}
    		$img = addslashes($img);
    		$imgserver = addslashes($imgserver);
    		
    		if (!empty($img)) {
          $imgserver = addServerImage($img);
        }
        //
		
		    // NOTA: query by Donald
        $sql = mysql_query("INSERT INTO " . SERVER_TABLE . " ( `sid` , `name` , `game` , `ip` , `port` , `pass` , `cat` , `type` , `description` , `maxplayers`, `img`, `isalternate` ) VALUES ( '' , '" . $servername . "' , '" . $game . "' , '" . $ip_serv . "' , '" . $port . "' , '" . $pass . "' , '" . $cat . "' , '" . $servertype . "' , '" . $description . "' , ' . $maxplayers . ', '" . $imgserver . "', '" . $isalternate . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SERVERADD . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin", 2);
    } 

    function del_serveur($sid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . SERVER_TABLE . " WHERE sid = '" . $sid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SERVERDEL . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin", 2);
    } 

    function edit_serveur($sid)
    {
        global $nuked, $language;
		
		    // NOTA: query by Donald
        $sql = mysql_query("SELECT name, game, ip, port, pass, cat , type, description, maxplayers, img, isalternate FROM " . SERVER_TABLE . " WHERE sid = '" . $sid . "'");
        list($name, $game, $ip_serv, $port, $pass, $cat, $type, $description, $maxplayers, $img, $isalternate) = mysql_fetch_array($sql);

        $sql2 = mysql_query("SELECT cid, titre FROM " . SERVER_CAT_TABLE . " WHERE cid = '" . $cat . "'");
        list($cid, $categorie) = mysql_fetch_array($sql2);
        $categorie = stripslashes($categorie);
        $categorie = htmlentities($categorie);
        
		    // NOTA: edit by Donald
		    $name = stripslashes($name);
		    $type = stripslashes($type);
		    $description = stripslashes($description);
        $description = htmlentities($description);
		    //

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Server&amp;page=admin&amp;op=modif_serveur\" enctype=\"multipart/form-data\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _SERVIP . "</b> <input type=\"text\" name=\"ip_serv\" size=\"30\" value=\"" . $ip_serv . "\" />&nbsp;<b>" . _SERVPORT . "</b> <input type=\"text\" size=\"10\" maxlength=\"20\" name=\"port\" value=\"" . $port . "\" /></td></tr>\n"
	. "<tr><td><b>" . _SERVERGAME . "</b> <select name=\"game\"><option>" . $game . "</option>\n"
	. "<option value=\"CSS\">CSS</option>\n"
	. "<option value=\"HL2\">HL2</option>\n"
	. "<option value=\"HL\">HL</option>\n"
	. "<option value=\"DOOM3\">DOOM3</option>\n"
	. "<option value=\"FARCRY\">FARCRY</option>\n"
	. "<option value=\"Q3\">Q3</option>\n"
	. "<option value=\"MOHAA\">MOHAA</option>\n"
	. "<option value=\"RTCW\">RTCW</option>\n"
	. "<option value=\"COD\">COD</option>\n"
	. "<option value=\"UT\">UT</option>\n"
	. "<option value=\"UT2003\">UT2003</option>\n"
	. "<option value=\"UT2004\">UT2004</option>\n"
	. "<option value=\"IGI2\">IGI2</option>\n"
	. "<option value=\"NWN\">NWN</option>\n"
	. "<option value=\"AA\">AA</option>\n"
	. "<option value=\"BTF1942\">BTF1942</option>\n"
	. "</select>&nbsp;<b>" . _SERVERPASS . " :</b> <input type=\"text\" name=\"pass\" size=\"10\" value=\"" . $pass . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"" . $cid . "\">" . $categorie . "</option>\n";

        select_serv_cat();
		
		// NOTA: edit by Donald: Add the description plug
		$checked = '';
		if ($isalternate == 'true') {
			$checked = 'checked="checked"';
		}
		
		echo '</select><input type="hidden" name="sid" value="' . $sid . '" /></td></tr><tr><td>'."\n";
		buttonBB('server_description');
		echo "</td></tr><tr align=\"center\"><td>\n";
        smiley("server_description");
		echo '</td></tr><tr align=\"center\"><td><b>' . _DESCR . ' : </b><br />'."\n"
	. '<textarea id="server_description" name="description" rows="10" cols="80" onselect="storeCaret(\'server_description\');" onclick="storeCaret(\'server_description\');" onkeyup="storeCaret(\'server_description\');">' . $description . '</textarea>'."\n"
  . '</td></tr></table>'."\n"
  
  . '<br/><fieldset style="text-align: center;">'
  . '<legend>' . _ADMINALTERNATE . '</legend>'."\n"
  . '<table style="margin-left: auto;margin-right: auto;text-align: left;" border="0" cellspacing="0" cellpadding="2">'
  . '<tr><td><b>' . _SERVERNAME . ' : </b></td><td><input type="text" name="servername" size="30" maxlength="64" value="'. $name .'"/>&nbsp;'
	. '</td></tr><tr><td><b>'. _SERVERTYPE .' : </b></td><td><input type="texte" "name="servertype" size="15" maxlength="32" value="'. $type .'"/>&nbsp;</td></tr>'
	. '<tr><td><b>'. _SERVERMAXPLAYERS .' : </b></td><td><input type="text" name="maxplayers" size="5" maxlength="3" value="'. $maxplayers .'"/></td></tr>'
	. '<tr><td><b>'. _SERVERIMG .' : </b></td><td align="left"><input type="text" name="imgserver" size="30" maxlength="64" value="'. $img .'"/></td></tr>'
  . '<tr><td>&nbsp;</td><td align="left"><input type="file" name="img" size="30" maxlength="64"/></td></tr>'
	. '<tr><td colspan="2"><input type="checkbox" '. $checked .' name="isalternate" id="server_alternate" value="true">'
	. '<label for="server_alternate"><b> '. _SERVERALTERNATE .'</b></label>'
	. '</td></tr></table></fieldset></div>'."\n"
		//

	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"send\" value=\"" . _MODIFTHISSERV . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";
    } 
	/*
	 * NOTA: Edit by Donald: add the description param, name param, type param, maxplayers, img,isalternate param
	 */
    function modif_serveur($sid, $ip_serv, $port, $servername, $game, $pass, $cat, $servertype, $description, $maxplayers, $imgserver, $img, $isalternate)
    {
        global $nuked;
        
    		// NOTA : edit by Donald
    		$servername = addslashes($servername);
    		$servername = htmlentities($servername);
    		$servertype = addslashes($servertype);
    		$servertype = htmlentities($servertype);
    		$description = addslashes($description);
    		$description = htmlentities($description);
    		if (!isset($isalternate) && $isalternate != 'true') {
    			$isalternate = 'false';
    		}
    		$img = addslashes($img);
    		$imgserver = addslashes($imgserver);
    		
    		if (!empty($img)) {
          $imgserver = addServerImage($img);
        }
    		//
		
		    // NOTA: query by Donald
        $sql = mysql_query("UPDATE " . SERVER_TABLE . " SET name = '" . $servername . "', game = '" . $game . "', ip = '" . $ip_serv . "', port = '" . $port . "', pass = '" . $pass . "', cat = '" . $cat . "', type = '" . $servertype . "', description = '" . $description . "' , maxplayers = " . $maxplayers . " , img = '" . $imgserver . "' , isalternate = '" . $isalternate . "' WHERE sid = '" . $sid . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SERVERMODIF . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin", 2);
    } 

    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;


        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_server(ip, id)"
	. "{\n"
	. "if (confirm('" . _DELETESERV . " '+ip+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Server&page=admin&op=del_serveur&sid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _SERVER . "<b> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=add_serveur\">" . _ADDSERVER . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _SERVIP . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _SERVERGAME . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT sid, ip, port, game, cat FROM " . SERVER_TABLE . " ORDER BY cat, ip");
        $count = mysql_num_rows($sql);
        while (list($sid, $ip_serv, $port, $game, $cat) = mysql_fetch_row($sql))
        {
            $sql2 = mysql_query("SELECT titre FROM " . SERVER_CAT_TABLE . " WHERE cid = '" . $cat . "'");
            list($categorie) = mysql_fetch_array($sql2);
            $categorie = stripslashes($categorie);
            $categorie = htmlentities($categorie);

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
            . "<td style=\"width: 30%;\" align=\"center\">" . $ip_serv . ":" . $port . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $game . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $categorie . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Server&amp;page=admin&amp;op=edit_serveur&amp;sid=" . $sid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISSERV . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_server('" . $ip_serv . "', '" . $sid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISSERV . "\" /></a></td></tr>\n";
        } 

        if ($count == 0)
        {
            echo "<tr><td colspan=\"5\" align=\"center\">" . _NOSERV . "</td></tr>\n";
        } 

        echo "</table><br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function main_pref()
    {
        global $nuked, $language;
		
		//NOTA: edit by Donald
		$checked = '';
		if ($nuked['server_isalternate'] == 'true') {
			$checked = 'checked="checked"';
		}
		//

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Server.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSERVER . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Server&amp;page=admin\">" . _SERVER . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=add_serveur\">" . _ADDSERVER . "</a> | "
	. "<a href=\"index.php?file=Server&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Server&amp;page=admin&amp;op=change_pref\" enctype=\"multipart/form-data\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><big>" . _SERVERMONITOR . "</big></td></tr>\n"
	. "<tr><td><b>" . _SERVIP . "</b> <input type=\"text\" name=\"server_ip\" size=\"30\" value=\"" . $nuked['server_ip'] . "\" />&nbsp;<b>" . _SERVPORT . "</b> <input type=\"text\" size=\"10\" maxlength=\"20\" name=\"server_port\" value=\"" . $nuked['server_port'] . "\" /></td></tr>\n"
	. "<tr><td><b>" . _SERVERGAME . "</b> <select name=\"server_game\"><option>" . $nuked['server_game'] . "</option>\n"
	. "<option value=\"CSS\">CSS</option>\n"
	. "<option value=\"HL2\">HL2</option>\n"
	. "<option value=\"HL\">HL</option>\n"
	. "<option value=\"DOOM3\">DOOM3</option>\n"
	. "<option value=\"FARCRY\">FARCRY</option>\n"
	. "<option value=\"Q3\">Q3</option>\n"
	. "<option value=\"MOHAA\">MOHAA</option>\n"
	. "<option value=\"RTCW\">RTCW</option>\n"
	. "<option value=\"COD\">COD</option>\n"
	. "<option value=\"UT\">UT</option>\n"
	. "<option value=\"UT2003\">UT2003</option>\n"
	. "<option value=\"UT2004\">UT2004</option>\n"
	. "<option value=\"IGI2\">IGI2</option>\n"
	. "<option value=\"NWN\">NWN</option>\n"
	. "<option value=\"AA\">AA</option>\n"
	. "<option value=\"BTF1942\">BTF1942</option>\n"
	. "</select>&nbsp;<b>" . _SERVERPASS . " :</b> <input type=\"text\" name=\"server_pass\" size=\"10\" value=\"" . $nuked['server_pass'] . "\" /></td></tr>\n"
	
	// NOTA: edit by Donald
	. '<tr><td align="center"><br /><b>'._DESCR.'</b><br />'."\n";
		buttonBB('server_description');
    echo "</td></tr><tr><td>\n";
    smiley('server_description');
	  echo '</td></tr><tr><td><textarea name="server_description" cols="50" rows="10">' . $nuked['server_desc'] . '</textarea></td></tr>'."\n"
	. '</table>'."\n"
  
  . '<br/><fieldset style="text-align: center;">'
  . '<legend>' . _ADMINALTERNATE . '</legend>'."\n"
  . '<table style="margin-left: auto;margin-right: auto;text-align: left;" border="0" cellspacing="0" cellpadding="2">'
  . '<tr><td><b>' . _SERVERNAME . ' : </b></td><td><input type="text" name="server_name" size="30" maxlength="64" value="'. $nuked['server_name'] .'"/>&nbsp;'
	. '</td></tr><tr><td><b>'. _SERVERTYPE .' : </b></td><td><input type="texte" "name="server_type" size="15" maxlength="32" value="'. $nuked['server_type'] .'"/>&nbsp;</td></tr>'
	. '<tr><td><b>'. _SERVERMAXPLAYERS .' : </b></td><td><input type="text" name="server_maxplayers" size="5" maxlength="3" value="'. $nuked['server_maxplayers'] .'"/></td></tr>'
	. '<tr><td><b>'. _SERVERIMG .' : </b></td><td align="left"><input type="text" name="imgserver" size="30" maxlength="64" value="'. $nuked['server_img'] .'"/></td></tr>'
  . '<tr><td>&nbsp;</td><td align="left"><input type="file" name="server_img" size="30" maxlength="64"/></td></tr>'
	. '<tr><td colspan="2"><input type="checkbox" '. $checked .' name="server_isalternate" id="server_alternate" value="true">'
	. '<label for="server_alternate"><b> '. _SERVERALTERNATE .'</b></label>'
	. '</td></tr></table></fieldset></div>'."\n"
	//
	
	. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Server&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 
	
	/*
	 * NOTA: Edit by Donald: add the description param
	 */
    function change_pref($server_ip, $server_port, $server_name, $server_game, $server_pass, $server_type, $description, $server_maxplayers, $serveer_imgserver, $server_img, $server_isalternate)
    {
        global $nuked;
        
    		// NOTA : edit by Donald
    		$server_name = addslashes($server_name);
    		$server_name = htmlentities($server_name);
    		$server_type = addslashes($server_type);
    		$server_type = htmlentities($server_type);
    		$description = addslashes($description);
    		$description = htmlentities($description);
    		if (!isset($server_isalternate) && $server_isalternate != 'true') {
    			$server_isalternate = 'false';
    		}
    		$server_img = addslashes($server_img);
    		$server_imgserver = addslashes($server_imgserver);
    		
    		if (!empty($server_img)) {
          $server_imgserver = addServerImage($server_img);
        }
    		//

        $upd1 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_ip . "' WHERE name = 'server_ip'");
        $upd2 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_port . "' WHERE name = 'server_port'");
        $upd3 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_game . "' WHERE name = 'server_game'");
        $upd4 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_pass . "' WHERE name = 'server_pass'");
		    $upd5 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $description . "' WHERE name = 'server_desc'"); // NOTA: Edit by Donald
		    $upd6 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_name . "' WHERE name = 'server_name'"); // NOTA: Edit by Donald
		    $upd7 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_type . "' WHERE name = 'server_type'"); // NOTA: Edit by Donald
		    $upd7 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_maxplayers . "' WHERE name = 'server_maxplayers'"); // NOTA: Edit by Donald
        $upd8 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_imgserver . "' WHERE name = 'server_img'"); // NOTA: Edit by Donald
        $upd9 = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $server_isalternate . "' WHERE name = 'server_isalternate'"); // NOTA: Edit by Donald
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Server&page=admin", 2);
    } 
    
    function addServerImage($url) {
      if ($url != "" && !eregi("http://", $url)) {
        $url = "http://" . $url;
      }
      $filename = $_FILES['img']['name'];
      $filesize = $_FILES['img']['size'];
      
      if ($filename != "" && $filesize <= 100000) {
        $filename = str_replace(" ", "_", $filename);
        $f = explode(".", $filename);
        $end = count($f) - 1;
        $ext = $f[$end];
        
        $arrayofExtension = array (
                              0 => 'jpg',
                              1 => 'jpeg',
                              2 => 'JPG',
                              3 => 'JPEG',
                              4 => 'gif',
                              5 => 'GIF',
                              6 => 'png',
                              7 => 'PNG',
                            );
        
        if (in_array($ext, $arrayofExtension)) {
      		$url_avatar = "modules/Server/images/" . $filename;
      		move_uploaded_file($_FILES['img']['tmp_name'], $url_avatar) or die ("<br /><br /><div style=\"text-align: center;\"><b>Upload file failed !!!</b></div><br /><br />");
        } else {
      		echo "<br /><br /><div style=\"text-align: center;\">" . _BADFILEFORMAT . "</div><br /><br />";
      		redirect("index.php?file=User&op=edit_account", 5);
      		closetable();
      		footer();
      		exit();
        }
      } else if ($filename != "") {
      	echo "<br /><br /><div style=\"text-align: center;\">" . _FILETOOBIG . "</div><br /><br />";
      	redirect("index.php?file=User&op=edit_account", 5);
      	closetable();
      	footer();
      	exit();
      } else {
        $url_avatar = "";
      }
      
      return $url_avatar;
    }

    switch ($op)
    {
        case "edit_serveur":
            edit_serveur($sid);
            break;

        case "modif_serveur":
            modif_serveur($sid, $ip_serv, $port, $servername, $game, $pass, $cat, $servertype, $description, $maxplayers, $imgserver, $img, $isalternate); // NOTA: edit by Donald
            break;

        case "add_serveur":
            add_serveur();
            break;

        case "send_cat":
            send_cat($titre, $description);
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
            modif_cat($cid, $titre, $description);
            break;

        case "del_cat":
            del_cat($cid);
            break;

        case "del_serveur":
            del_serveur($sid);
            break;

        case "send_serveur":
            send_serveur($ip_serv, $port, $servername, $game, $pass, $cat, $servertype, $description, $maxplayers, $imgserver, $img, $isalternate); // NOTA: edit by Donald
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($server_ip, $server_port, $server_name, $server_game, $server_pass, $server_type, $description, $server_maxplayers, $server_imgserver, $server_img, $server_isalternate);  // NOTA: edit by Donald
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
