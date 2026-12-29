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
translate("modules/Wars/lang/" . $language . ".lang.php");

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

        opentable();

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_match(adversaire, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEMATCH . " '+adversaire+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Wars&page=admin&op=del_war&war_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Wars.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINMATCH . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _MATCHES . "<b> | "
	. "<a href=\"index.php?file=Wars&amp;page=admin&amp;op=match&amp;do=add\">" . _ADDMATCH . "</a> | "
	. "<a href=\"index.php?file=Wars&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
        . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _STATUS . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _OPPONENT . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _TEAM . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT warid, team, adversaire, url_adv, etat, date_jour, date_mois, date_an FROM " . WARS_TABLE . " ORDER BY etat, date_an DESC, date_mois DESC, date_jour DESC");
        $count = mysql_num_rows($sql);
        while (list($war_id, $team, $adv_name, $adv_url, $status, $jour, $mois, $an) = mysql_fetch_array($sql))
        {
            $adv_name = stripslashes($adv_name);
            $adv_name = htmlentities($adv_name);

            if ($status > 0)
            {
                $etat = _FINISH;
            } 
            else
            {
                $etat = _HASTOPLAY;
            } 

            if ($team > 0)
            {
                $sql2 = mysql_query("SELECT titre FROM " . TEAM_TABLE . " WHERE cid = '" . $team . "'");
                list($team_name) = mysql_fetch_array($sql2);
                $team_name = stripslashes($team_name);
                $team_name = htmlentities($team_name);
            } 
            else
            {
                $team_name = "N/A";
            } 

            if ($language == "french")
            {
                $date = $jour . "/" . $mois . "/" . $an;
            } 
            else
            {
                $date = $mois . "/" . $jour . "/" . $an;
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
            . "<td style=\"width: 15%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\">" . $etat . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">";

            if ($adv_url != "")
            {
                echo "<a href=\"" . $adv_url . "\" title=\"" . $adv_url . "\" onclick=\"window.open(this.href); return false;\">" . $adv_name . "</a>";
            } 
            else
            {
                echo $adv_name;
            } 

            echo "</td><td style=\"width: 20%;\" align=\"center\">" . $team_name . "</td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"index.php?file=Wars&amp;page=admin&amp;op=match&amp;do=edit&amp;war_id=" . $war_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISMATCH . "\" /></a></td>\n"
            . "<td style=\"width: 15%;\" align=\"center\"><a href=\"javascript:del_match('" . addslashes($adv_name) . "', '" . $war_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISMATCH . "\" /></a></td></tr>\n";
        } 

        if ($count == 0)
        {
            echo "<tr><td colspan=\"6\" align=\"center\">" . _NOMATCH . "</td></tr>\n";
        } 

        echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />";

        closetable();
    } 

    function match($war_id)
    {
        global $nuked, $user, $language, $do;

        opentable();

        if ($do == "edit")
        {
            $sql = mysql_query("SELECT etat, team, game, adversaire, url_adv, pays_adv, type, style, date_jour, date_mois, date_an, heure, map_1, map_2, map_3, mvp_player, lvp_player, score_team, score_adv, report, player1, player1kill, player1kia, player2, player2kill, player2kia, player3, player3kill, player3kia, player4, player4kill, player4kia, player5, player5kill, player5kia, player6, player6kill, player6kia, player7, player7kill, player7kia, player8, player8kill, player8kia, player9, player9kill, player9kia, player10, player10kill, player10kia, player11 ,player11kill ,player11kia ,player12 ,player12kill ,player12kia ,player13 ,player13kill ,player13kia ,player14 ,player14kill ,player14kia ,player15 ,player15kill ,player15kia ,player16 ,player16kill ,player16kia, player17 ,player17kill ,player17kia ,player18 ,player18kill ,player18kia ,player19 ,player19kill ,player19kia ,player20 ,player20kill ,player20kia, flags1, flags2, flags3, flags4, flags5, flags6, flags7, flags8, flags9, flags10, flags11, flags12, flags13, flags14, flags15, flags16, flags17, flags18, flags19, flags20, assists1, assists2, assists3, assists4, assists5, assists6, assists7, assists8, assists9, assists10, assists11, assists12, assists13, assists14, assists15, assists16, assists17, assists18, assists19, assists20, url_league FROM " . WARS_TABLE . " WHERE warid='$war_id'");
            list($status, $team, $game, $adv_name, $adv_url, $pays_adv, $type, $style, $jour, $mois, $an, $heure, $map_1, $map_2, $map_3, $mvp_player, $lvp_player, $score_team, $score_adv, $report, $player1, $player1kill, $player1kia, $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, $player20, $player20kill, $player20kia, $flags1, $flags2, $flags3, $flags4, $flags5, $flags6, $flags7, $flags8, $flags9, $flags10, $flags11, $flags12, $flags13, $flags14, $flags15, $flags16, $flags17, $flags18, $flags19, $flags20, $assists1, $assists2, $assists3, $assists4, $assists5, $assists6, $assists7, $assists8, $assists9, $assists10, $assists11, $assists12, $assists13, $assists14, $assists15, $assists16, $assists17, $assists18, $assists19, $assists20, $url_league) = mysql_fetch_array($sql);
            $adv_name = stripslashes($adv_name);
            $adv_name = htmlspecialchars($adv_name);
            $report = stripslashes($report);
            $type = stripslashes($type);
            $style = stripslashes($style);
            $map_1 = stripslashes($map_1);
            $map_2 = stripslashes($map_2);
            $map_3 = stripslashes($map_3);
            $mvp_player = stripslashes($mvp_player);
            $lvp_player = stripslashes($lvp_player);
            $player1 = stripslashes($player1);
            $player2 = stripslashes($player2);
            $player3 = stripslashes($player3);
            $player4 = stripslashes($player4);
            $player5 = stripslashes($player5);
            $player6 = stripslashes($player6);
			$player7 = stripslashes($player7);
		    $player8 = stripslashes($player8);
		    $player9 = stripslashes($player9);
		    $player10 = stripslashes($player10);
			$player11 = stripslashes($player11);
			$player12 = stripslashes($player12);
			$player13 = stripslashes($player13);
			$player14 = stripslashes($player14);
			$player15 = stripslashes($player15);
			$player16 = stripslashes($player16);
			$player17 = stripslashes($player17);
			$player18 = stripslashes($player18);
			$player19 = stripslashes($player19);
			$player20 = stripslashes($player20);

         $sql22 = mysql_query("SELECT nb_players FROM $nuked[prefix]"._fiche_admin."");
           list($nb_players) = mysql_fetch_array($sql22);

        } 

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Wars.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINMATCH . "</h3></div>\n";

        if ($do == "add")
        {
            echo "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Wars&amp;page=admin\">" . _MATCHES . "</a> | "
            . "</b>" . _ADDMATCH . "<b> | "
            . "<a href=\"index.php?file=Wars&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";
        } 

        if ($do == "edit")
        {
            $action = "do_edit&amp;war_id=" . $war_id;
        } 
        else if ($do == "add")
        {
            $action = "add_war";
        } 

        if ($status > 0)
        {
            $etat = _FINISH;
            $checked1 = "selected=\"selected\"";	
        } 
        else
        {
            $etat = _HASTOPLAY;
            $checked2 = "selected=\"selected\"";
        }
        
        // Add javascript
        if ($do == "add") {
          echo '<script type="text/javascript" src="/modules/Wars/js/'.$language.'/validForm.js"></script>';
        }
        //

        echo "<form method=\"post\" action=\"index.php?file=Wars&amp;page=admin&amp;op=" . $action . "\" onsubmit=\"return checkWarsData();\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><b>" . _STATUS . " :</b> <select name=\"etat\">\n"
	. "<option value=\"1\" " . $checked1 . ">" . _FINISH . "</option>\n"
	. "<option value=\"0\" " . $checked2 . ">" . _HASTOPLAY . "</option>\n"
	. "</select>&nbsp;&nbsp;<b>" . _TEAM . " : </b><select name=\"team\"><option value=\"\">" . _NONE . "</option>\n";

        $sql2 = mysql_query("SELECT cid, titre FROM " . TEAM_TABLE . " ORDER BY ordre, titre");
        while (list($cid, $titre) = mysql_fetch_array($sql2))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            if ($cid == $team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 
            echo "<option value=\"" . $cid . "\" " . $checked3 . ">" . $titre . "</option>\n";
        } 
        echo "</select>&nbsp;&nbsp;<b>" . _GAME . " : </b><select name=\"game\">\n";

        $sql3 = mysql_query("SELECT id, name FROM " . GAMES_TABLE . " ORDER BY name");
        while (list($id, $name) = mysql_fetch_array($sql3))
        {
            $name = stripslashes($name);
            $name = htmlentities($name);

            if ($id == $game)
            {
                $checked4 = "selected=\"selected\"";
            } 
            else
            {
                $checked4 = "";
            } 
            echo "<option value=\"" . $id . "\" " . $checked4 . ">" . $name . "</option>\n";
        } 

        echo "</select></td></tr><tr><td align=\"center\"><b>" . _DATE . " : </b><select name=\"jour\">\n";

        $day = 1;
        while ($day < 32)
        {
            if ($day == date("d") && $do == "add")
            {
                echo "<option value=\"$day\" selected=\"selected\">" . $day . "</option>\n";
            } 
            else if ($day == $jour && $do == "edit")
            {
                echo "<option value=\"" . $day . "\" selected=\"selected\">" . $day . "</option>\n";
            } 
            else
            {
                echo "<option value=\"" . $day . "\">" . $day . "</option>\n";
            } 
            $day++;
        } 

        echo "</select>&nbsp;<select name=\"mois\">";

        $month = 1;
        while ($month < 13)
        {
            if ($month == date("m") && $do == "add")
            {
                echo "<option value=\"" . $month . "\" selected=\"selected\">" . $month . "</option>\n";
            } 
            else if ($month == $mois && $do == "edit")
            {
                echo "<option value=\"" . $month . "\" selected=\"selected\">" . $month . "</option>\n";
            } 
            else
            {
                echo "<option value=\"" . $month . "\">" . $month . "</option>\n";
            } 
            $month++;
        } 

        echo"</select>&nbsp;<select name=\"annee\">";

        if ($do == "edit")
        {
            $prevprevprevyear = $an - 3;
            $prevprevyear = $an - 2;
            $prevyear = $an - 1;
            $year = $an;
            $nextyear = $an + 1;
            $nextnextyear = $an + 2;
        } 
        else
        {
            $prevprevprevyear = date(Y) - 3;
            $prevprevyear = date(Y) - 2;
            $prevyear = date(Y) - 1;
            $year = date(Y);
            $nextyear = date(Y) + 1;
            $nextnextyear = date(Y) + 2;
        } 

        echo"<option value=\"" . $prevprevprevyear . "\">" . $prevprevprevyear . "</option>\n"
	. "<option value=\"" . $prevprevyear . "\">" . $prevprevyear . "</option>\n"
	. "<option value=\"" . $prevyear . "\">" . $prevyear . "</option>\n"
	. "<option value=\"" . $year . "\" selected=\"selected\">" . $year . "</option>\n";

        if ($do == "add")
        {
            $heure = date("H:i");
        } 

        echo "<option value=\"" . $nextyear . "\">" . $nextyear . "</option>\n"
	. "<option value=\"" . $nextnextyear . "\">" . $nextnextyear . "</option>\n"
	. "</select>&nbsp;&nbsp;<b>" . _HOUR . " :</b> <input type=\"text\" name=\"heure\" size=\"5\" maxlength=\"5\" value=\"" . $heure . "\" /></td></tr></table>\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\"><tr><td>&nbsp;</td></tr>\n"
	. "<tr><th align=\"center\"  colspan=\"3\"><b>" . _OPPONENT . "</b></th></tr>\n"
	. "<tr><td><b>" . _NAME . " : </b><input type=\"text\" name=\"adversaire\" maxlength=\"100\" size=\"20\" value=\"" . $adv_name . "\" />&nbsp;&nbsp;<b>" . _URL . " : </b><input type=\"text\" name=\"url_adv\" size=\"30\" maxlength=\"100\" value=\"" . $adv_url . "\" /></td></tr>\n"
	. "<td><b>" . _COUNTRY . " : </b> <select name=\"country\">\n";

        if ($do == "add" && $language == "french")
        {
            $pays_adv = "France.gif";
        } 

        $rep = Array();
        $handle = @opendir("images/flags");
        while (false !== ($f = readdir($handle)))
        {
            if ($f != ".." && $f != "." && $f != "index.html" && $f != "Thumbs.db")
            {
                $rep[] = $f;
            }
	}

        closedir($handle);
	sort ($rep);
	reset ($rep);

	while (list ($key, $filename) = each ($rep)) 
	{
            if ($filename == $pays_adv)
            {
                $checked5 = "selected=\"selected\"";
            } 
            else
            {
                $checked5 = "";
            } 

            list ($country, $ext) = split ('[.]', $filename);
            echo "<option value=\"" . $filename . "\" " . $checked5 . ">" . $country . "</option>\n";
	} 

        echo "</select></td></tr></table>\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\"><tr><td>&nbsp;</td></tr>\n"
	. "<tr><th align=\"center\"  colspan=\"2\"><b>" . _MATCH . "</b></th></tr>\n"
	. "<tr><td><b>" . _TYPE . " : </b><input type=\"text\" name=\"type\" maxlength=\"100\" size=\"20\" value=\"" . $type . "\" />&nbsp;&nbsp;<b>" . _STYLE . " : </b><input type=\"text\" name=\"style\" maxlength=\"100\" size=\"20\" value=\"" . $style . "\" /></td></tr>\n"
	. "<tr><td><b>" . _FIRSTMAP . " : </b><input type=\"text\" name=\"map_1\" value=\"" . $map_1 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _SECONDMAP . " : </b><input type=\"text\" name=\"map_2\" value=\"" . $map_2 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _THIRDMAP . " :</b> <input type=\"text\" name=\"map_3\" value=\"" . $map_3 . "\" /></td></tr>\n"
	. "<tr><td><b>" . _OURSCORE . " : </b><input type=\"text\" name=\"score_team\" maxlength=\"10\" size=\"5\" value=\"" . $score_team . "\" />&nbsp;&nbsp;<b>" . _OPPSCORE . " : </b><input type=\"text\" name=\"score_adv\" maxlength=\"10\" size=\"5\" value=\"" . $score_adv . "\" /></td></tr>";
    
  //////////// MVP & LVP
  if ($do == "add") {
    $query =  'SELECT `cid` FROM '. TEAM_TABLE . ';';
    $result = mysql_query($query);
    $count_team = mysql_num_rows($result);
    
    $where = (!empty($count_team)) ? '`team` > 0' : '`niveau` > 1';
    $query =  'SELECT `pseudo` FROM '. USER_TABLE . ' WHERE ' . $where . ' ORDER BY pseudo;';
    $result = mysql_query($query);
    $nicks = array();
    while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
      $nicks[] = $line['pseudo'];
    }
    
    echo '<tr><td>'.
           '<fieldset><legend><b>'._AWARDS.'</b></legend><table>'.
            '<tr><td>'.
              ''._ME.', '. $user[2] .' '._WANTVOTE.' :<br/>'.
            '</td></tr>';
    
    echo    '<tr><td>'.
              '<b>'._MVP.'&nbsp;</b>'.
              '<select name="mvp_player" id="mvp_player">'.
                '<option value="">' . _NONE . '</option>'."\n";
    foreach ($nicks as $nick) { 
      if ($nick == $user[2]) {
        continue;
      }
      echo      '<option value="'. $nick .'">'. $nick .'</option>'."\n";
    }
    echo      '</select>'.
            '</td></tr>';
          
    echo    '<tr><td>'.
              '<b>'._LVP.'&nbsp;</b>'.
              '<select name="lvp_player" id="lvp_player">'.
                '<option value="">' . _NONE . '</option>'."\n";
    foreach ($nicks as $nick) {
      if ($nick == $user[2]) {
        continue;
      }
      echo      '<option value="'. $nick .'">'. $nick .'</option>'."\n";
    }
    echo      '</select>'.
            '</td></tr>'.
            '<tr><td>'.
              '('._VOTENOTEDITABLE.')'.
            '</td></tr>'.
          '</table></fieldset>'.
        '</td></tr>'.
      '</table><br>'."\n";
          
    mysql_free_result($result);
  }
  ////////////

echo "<table  cellpadding=\"6\" style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
. "<tr><th align=\"center\" colspan=\"3\" ><b>"._PLAYERSSCORES."</b></th></tr>\n";

    $sql222 = mysql_query("SELECT mode FROM $nuked[prefix]"._fiche_admin."");
    list($mode) = mysql_fetch_array($sql222);
    mysql_free_result($sql222);
    
if ($mode == dm)
{
  echo "<tr><td><b>Player1 :&nbsp;</b><select name=\"player1\" id=\"player1\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player1 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player1kill\" value=\"" . $player1kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player1kia\" value=\"" . $player1kia . "\" /></td></tr>\n"


. "<tr><td><b>Player2 :</b>&nbsp;<select name=\"player2\" id=\"player2\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player2 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player2kill\" value=\"" . $player2kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player2kia\" value=\"" . $player2kia . "\" /></td></tr>\n"







. "<tr><td><b>Player3 :</b>&nbsp;<select name=\"player3\" id=\"player3\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player3 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player3kill\" value=\"" . $player3kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player3kia\" value=\"" . $player3kia . "\" /></td></tr>\n"







. "<tr><td><b>Player4 :</b>&nbsp;<select name=\"player4\" id=\"player4\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player4 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>


</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player4kill\" value=\"" . $player4kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player4kia\" value=\"" . $player4kia . "\" /></td></tr>\n"







. "<tr><td><b>Player5 :&nbsp;</b><select name=\"player5\" id=\"player5\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player5 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>


</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player5kill\" value=\"" . $player5kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player5kia\" value=\"" . $player5kia . "\" /></td></tr>\n"






. "<tr><td><b>Player6 :&nbsp;</b><select name=\"player6\" id=\"player6\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player6 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>



</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player6kill\" value=\"" . $player6kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player6kia\" value=\"" . $player6kia . "\" /></td></tr>\n";


	
$sql20 = mysql_query("SELECT `nb_players` FROM `$nuked[prefix]"._fiche_admin."` ");
           list($nb_players) = mysql_fetch_array($sql20);
	
	
  if (intval($nb_players)>6) {
    echo "<tr><td><b>Player7 :&nbsp;</b><select name=\"player7\" id=\"player7\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player7 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player7kill\" value=\"" . $player7kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player7kia\" value=\"" . $player7kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>7) {
    echo "<tr><td><b>Player8 :&nbsp;</b><select name=\"player8\" id=\"player8\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player8 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player8kill\" value=\"" . $player8kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player8kia\" value=\"" . $player8kia . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>8) {
    echo "<tr><td><b>Player9 :&nbsp;</b><select name=\"player9\" id=\"player9\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player9 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player9kill\" value=\"" . $player9kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player9kia\" value=\"" . $player9kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>9) {
    echo "<tr><td><b>Player10 :&nbsp;</b><select name=\"player10\" id=\"player10\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player10 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player10kill\" value=\"" . $player10kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player10kia\" value=\"" . $player10kia . "\" /></td></tr>\n";

  }
  
  if (intval($nb_players)>10) {
    echo "<tr><td><b>Player11 :&nbsp;</b><select name=\"player11\" id=\"player11\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player11 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player11kill\" value=\"" . $player11kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player11kia\" value=\"" . $player11kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>11) {
    echo "<tr><td><b>Player12 :&nbsp;</b><select name=\"player12\" id=\"player12\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player12 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player12kill\" value=\"" . $player12kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player12kia\" value=\"" . $player12kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>12) {
    echo "<tr><td><b>Player13 :&nbsp;</b><select name=\"player13\" id=\"player13\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player13 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player13kill\" value=\"" . $player13kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player13kia\" value=\"" . $player13kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>13) {
    echo "<tr><td><b>Player14 :&nbsp;</b><select name=\"player14\" id=\"player14\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player14 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player14kill\" value=\"" . $player14kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player14kia\" value=\"" . $player14kia . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>14) {
    echo "<tr><td><b>Player15 :&nbsp;</b><select name=\"player15\" id=\"player15\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player15 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
      
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player15kill\" value=\"" . $player15kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player15kia\" value=\"" . $player15kia . "\" /></td></tr>\n";
  
  }
  
  if (intval($nb_players)>15) {
    echo "<tr><td><b>Player16 :&nbsp;</b><select name=\"player16\" id=\"player16\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player16 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player16kill\" value=\"" . $player16kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player16kia\" value=\"" . $player16kia . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>16) {
    echo "<tr><td><b>Player17 :&nbsp;</b><select name=\"player17\" id=\"player17\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player17 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player17kill\" value=\"" . $player17kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player17kia\" value=\"" . $player17kia . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>17) {
    echo "<tr><td><b>Player18 :&nbsp;</b><select name=\"player18\" id=\"player18\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player18 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player18kill\" value=\"" . $player18kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player18kia\" value=\"" . $player18kia . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>18) {
    echo "<tr><td><b>Player19 :&nbsp;</b><select name=\"player19\" id=\"player19\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player19 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player19kill\" value=\"" . $player19kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player19kia\" value=\"" . $player19kia . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>19) {
    echo "<tr><td><b>Player20 :&nbsp;</b><select name=\"player20\" id=\"player20\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player20 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
     
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player20kill\" value=\"" . $player20kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player20kia\" value=\"" . $player20kia . "\" /></td></tr>\n";

	}
}  
else if ($mode == flags) {		
  echo "<tr><td><b>Player1 :&nbsp;</b><select name=\"player1\" id=\"player1\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player1 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player1kill\" value=\"" . $player1kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player1kia\" value=\"" . $player1kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags1\" value=\"" . $flags1 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists1\" value=\"" . $assists1 . "\" /></td></tr>\n"


. "<tr><td><b>Player2 :</b>&nbsp;<select name=\"player2\" id=\"player2\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player2 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player2kill\" value=\"" . $player2kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player2kia\" value=\"" . $player2kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags2\" value=\"" . $flags2 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists2\" value=\"" . $assists2 . "\" /></td></tr>\n"







. "<tr><td><b>Player3 :</b>&nbsp;<select name=\"player3\" id=\"player3\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player3 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player3kill\" value=\"" . $player3kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player3kia\" value=\"" . $player3kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags3\" value=\"" . $flags3 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists3\" value=\"" . $assists3 . "\" /></td></tr>\n"







. "<tr><td><b>Player4 :</b>&nbsp;<select name=\"player4\" id=\"player4\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player4 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>


</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player4kill\" value=\"" . $player4kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player4kia\" value=\"" . $player4kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags4\" value=\"" . $flags4 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists4\" value=\"" . $assists4 . "\" /></td></tr>\n"







. "<tr><td><b>Player5 :&nbsp;</b><select name=\"player5\" id=\"player5\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player5 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>


</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player5kill\" value=\"" . $player5kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player5kia\" value=\"" . $player5kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags5\" value=\"" . $flags5 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists5\" value=\"" . $assists5 . "\" /></td></tr>\n"






. "<tr><td><b>Player6 :&nbsp;</b><select name=\"player6\" id=\"player6\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player6 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

     }

    
        echo "</select>



</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player6kill\" value=\"" . $player6kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player6kia\" value=\"" . $player6kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags6\" value=\"" . $flags6 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists6\" value=\"" . $assists6 . "\" /></td></tr>\n";


	
$sql20 = mysql_query("SELECT `nb_players` FROM `$nuked[prefix]"._fiche_admin."` ");
           list($nb_players) = mysql_fetch_array($sql20);
	
	
  if (intval($nb_players)>6) {
    echo "<tr><td><b>Player7 :&nbsp;</b><select name=\"player7\" id=\"player7\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player7 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player7kill\" value=\"" . $player7kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player7kia\" value=\"" . $player7kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags7\" value=\"" . $flags7 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists7\" value=\"" . $assists7 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>7) {
    echo "<tr><td><b>Player8 :&nbsp;</b><select name=\"player8\" id=\"player8\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player8 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player8kill\" value=\"" . $player8kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player8kia\" value=\"" . $player8kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags8\" value=\"" . $flags8 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists8\" value=\"" . $assists8 . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>8) {
    echo "<tr><td><b>Player9 :&nbsp;</b><select name=\"player9\" id=\"player9\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player9 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player9kill\" value=\"" . $player9kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player9kia\" value=\"" . $player9kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags9\" value=\"" . $flags9 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists9\" value=\"" . $assists9 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>9) {
    echo "<tr><td><b>Player10 :&nbsp;</b><select name=\"player10\" id=\"player10\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player10 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player10kill\" value=\"" . $player10kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player10kia\" value=\"" . $player10kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags10\" value=\"" . $flags10 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists10\" value=\"" . $assists10 . "\" /></td></tr>\n";

  }
  
  if (intval($nb_players)>10) {
    echo "<tr><td><b>Player11 :&nbsp;</b><select name=\"player11\" id=\"player11\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player11 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }

    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player11kill\" value=\"" . $player11kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player11kia\" value=\"" . $player11kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags11\" value=\"" . $flags11 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists11\" value=\"" . $assists11 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>11) {
    echo "<tr><td><b>Player12 :&nbsp;</b><select name=\"player12\" id=\"player12\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player12 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player12kill\" value=\"" . $player12kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player12kia\" value=\"" . $player12kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags12\" value=\"" . $flags12 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists12\" value=\"" . $assists12 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>12) {
    echo "<tr><td><b>Player13 :&nbsp;</b><select name=\"player13\" id=\"player13\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player13 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player13kill\" value=\"" . $player13kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player13kia\" value=\"" . $player13kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags13\" value=\"" . $flags13 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists13\" value=\"" . $assists13 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>13) {
    echo "<tr><td><b>Player14 :&nbsp;</b><select name=\"player14\" id=\"player14\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player14 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player14kill\" value=\"" . $player14kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player14kia\" value=\"" . $player14kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags14\" value=\"" . $flags14 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists14\" value=\"" . $assists14 . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>14) {
    echo "<tr><td><b>Player15 :&nbsp;</b><select name=\"player15\" id=\"player15\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player15 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
      
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player15kill\" value=\"" . $player15kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player15kia\" value=\"" . $player15kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags15\" value=\"" . $flags15 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists15\" value=\"" . $assists15 . "\" /></td></tr>\n";
  
  }
  
  if (intval($nb_players)>15) {
    echo "<tr><td><b>Player16 :&nbsp;</b><select name=\"player16\" id=\"player16\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player16 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player16kill\" value=\"" . $player16kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player16kia\" value=\"" . $player16kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags16\" value=\"" . $flags16 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists16\" value=\"" . $assists16 . "\" /></td></tr>\n";

  }

  if (intval($nb_players)>16) {
    echo "<tr><td><b>Player17 :&nbsp;</b><select name=\"player17\" id=\"player17\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player17 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player17kill\" value=\"" . $player17kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player17kia\" value=\"" . $player17kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags17\" value=\"" . $flags17 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists17\" value=\"" . $assists17 . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>17) {
    echo "<tr><td><b>Player18 :&nbsp;</b><select name=\"player18\" id=\"player18\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player18 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player18kill\" value=\"" . $player18kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player18kia\" value=\"" . $player18kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags18\" value=\"" . $flags18 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists18\" value=\"" . $assists18 . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>18) {
    echo "<tr><td><b>Player19 :&nbsp;</b><select name=\"player19\" id=\"player19\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player19 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
    
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player19kill\" value=\"" . $player19kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player19kia\" value=\"" . $player19kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags19\" value=\"" . $flags19 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists19\" value=\"" . $assists19 . "\" /></td></tr>\n";
  
  }

  if (intval($nb_players)>19) {
    echo "<tr><td><b>Player20 :&nbsp;</b><select name=\"player20\" id=\"player20\"><option value=\"\">" . _NONE . "</option>\n";


    $sql_team = mysql_query("SELECT cid FROM " . TEAM_TABLE . "");
    $nb_team = mysql_num_rows($sql_team);
        
    if ($nb_team > 0) $where = "WHERE team > 0"; else $where = "WHERE niveau > 1"; 

    $sql = mysql_query("SELECT pseudo FROM " . USER_TABLE . " " . $where . " ORDER BY  pseudo");

    while (list($pseudo) = mysql_fetch_array($sql))
    {
        $nick_team = $pseudo;

            if ($player20 == $nick_team)
            {
                $checked3 = "selected=\"selected\"";
            } 
            else
            {
                $checked3 = "";
            } 

        echo "<option value=\"" . $nick_team . "\" " . $checked3 . ">" . $nick_team . "</option>\n";

    }
     
    echo "</select>

</td><td><b>Kills :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player20kill\" value=\"" . $player20kill . "\" /></td><td><b>Morts :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"player20kia\" value=\"" . $player20kia . "\" /></td><td><b>Flags :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"flags20\" value=\"" . $flags20 . "\" /></td><td><b>Assists :&nbsp;</b><input type=\"text\" size=\"2\" maxlength=\"20\" name=\"assists3\" value=\"" . $assists20 . "\" /></td></tr>\n";

	}
}

echo "</table>\n"






	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\"><tr><td>&nbsp;</td></tr>\n"
	. "<tr><td align=\"center\"><big>" . _REPORT . "</big></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"report\" cols=\"60\" rows=\"10\">" . $report . "</textarea></td></tr>\n"
	. "<tr><td align=\"center\"><b>" . _URLREPORT . " :</b> <input type=\"text\" name=\"url_league\" size=\"35\" maxlength=\"200\" value=\"" . $url_league . "\" /></td></tr></table>\n";

        if ($do == "edit")
        {
            $sql4 = mysql_query("SELECT id FROM " . JOIN_FILES_TABLE . " WHERE module = 'Wars' AND im_id = '" . $war_id ."'");
            $nb_file = mysql_num_rows($sql4);

            if ($nb_file > 0)
            {
                echo "<div style=\"text-align: center;\"><br />[ <a href=\"#\" onclick=\"javascript:window.open('index.php?file=Wars&amp;nuked_nude=admin&amp;op=main_file&amp;im_id=" . $war_id . "','popup','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=340,top=30,left=0');return(false)\">" . _ADDMODFILE . "</a> ]</div>\n";
            } 
            else
            {
                echo "<div style=\"text-align: center;\"><br />[ <a href=\"#\" onclick=\"javascript:window.open('index.php?file=Wars&amp;nuked_nude=admin&amp;op=add_file&amp;im_id=" . $war_id ."','popup','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=340,top=30,left=0');return(false)\">" . _ADDFILE . "</a> ]</div>\n";
            } 
        } 

        echo "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Wars&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

        closetable();
    } 

    function add_war($etat, $team, $game, $jour, $mois, $annee, $heure, $adversaire, $url_adv, $country, $type, $style, $map_1, $map_2, $map_3, $mvp_player, $lvp_player, $score_team, $score_adv, $report, $player1, $player1kill, $player1kia, $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, $player20, $player20kill, $player20kia, $flags1, $flags2, $flags3, $flags4, $flags5, $flags6, $flags7, $flags8, $flags9, $flags10, $flags11, $flags12, $flags13, $flags14, $flags15, $flags16, $flags17, $flags18, $flags19, $flags20, $assists1, $assists2, $assists3, $assists4, $assists5, $assists6, $assists7, $assists8, $assists9, $assists10, $assists11, $assists12, $assists13, $assists14, $assists15, $assists16, $assists17, $assists18, $assists19, $assists20, $url_league)
    {
        global $nuked, $user;

        $autor = $user[2];
        $adversaire = addslashes($adversaire);
        $report = addslashes($report);
        $type = addslashes($type);
        $style = addslashes($style);
        $map_1 = addslashes($map_1);
        $map_2 = addslashes($map_2);
        $map_3 = addslashes($map_3);
        $mvp_player = addslashes($mvp_player);
        $lvp_player = addslashes($lvp_player);
        $warplayers = array (
                              0  => '',
                              1  => $player1,
                              2  => $player2,
                              3  => $player3,
                              4  => $player4,
                              5  => $player5,
                              6  => $player6,
                              7  => $player7,
                              8  => $player8,
                              9  => $player9,
                              10 => $player10,
                              11 => $player11,
                              12 => $player12,
                              13 => $player13,
                              14 => $player14,
                              15 => $player15,
                              16 => $player16,
                              17 => $player17,
                              18 => $player18,
                              19 => $player19,
                              20 => $player20,
                            );
        $player1 = addslashes($player1);
        $player2 = addslashes($player2);
        $player3 = addslashes($player3);
        $player4 = addslashes($player4);
        $player5 = addslashes($player5);
        $player6 = addslashes($player6);
		    $player7 = addslashes($player7);
		    $player8 = addslashes($player8);
		    $player9 = addslashes($player9);
		    $player10 = addslashes($player10);
		    $player11 = addslashes($player11);
		    $player12 = addslashes($player12);
		    $player13 = addslashes($player13);
		    $player14 = addslashes($player14);
		    $player15 = addslashes($player15);
		    $player16 = addslashes($player16);
		    $player17 = addslashes($player17);
		    $player18 = addslashes($player18);
		    $player19 = addslashes($player19);
		    $player20 = addslashes($player20);

        if ($url_adv != "" && !eregi("http://", $url_adv))
        {
            $url_adv = "http://" . $url_adv;
        } 

        if ($url_league != "" && !eregi("http://", $url_league))
        {
            $url_league = "http://" . $url_league;
        } 

        $add = mysql_query("INSERT INTO " . WARS_TABLE . " ( `warid` , `etat` , `team` , `game` , `adversaire` , `url_adv` , `pays_adv` , `type` , `style` , `date_jour` , `date_mois` , `date_an` , `heure` , `map_1` , `map_2` , `map_3` , `score_team` , `score_adv` , `report` , `player1` , `player1kill` , `player1kia` , `player2` , `player2kill` , `player2kia` , `player3` , `player3kill` , `player3kia` , `player4` , `player4kill` , `player4kia` , `player5` , `player5kill` , `player5kia` , `player6` , `player6kill` , `player6kia` , `player7` , `player7kill` , `player7kia` , `player8` , `player8kill` , `player8kia` , `player9` , `player9kill` , `player9kia` , `player10` , `player10kill` , `player10kia`, `player11` , `player11kill` , `player11kia` , `player12` , `player12kill` , `player12kia` , `player13` , `player13kill` , `player13kia` , `player14` , `player14kill` , `player14kia` , `player15` , `player15kill` , `player15kia` , `player16` , `player16kill` , `player16kia` , `player17` , `player17kill` , `player17kia` , `player18` , `player18kill` , `player18kia` , `player19` , `player19kill` , `player19kia` , `player20` , `player20kill` , `player20kia`, `auteur` , `url_league` , `dispo` , `pas_dispo` , `flags1` , `flags2` , `flags3` , `flags4` , `flags5` , `flags6` , `flags7` , `flags8` , `flags9` , `flags10` , `flags11` , `flags12` , `flags13` , `flags14` , `flags15` , `flags16` , `flags17` , `flags18` , `flags19` , `flags20` , `assists1` , `assists2` , `assists3` , `assists4` , `assists5` , `assists6` , `assists7` , `assists8` , `assists9` , `assists10` , `assists11` , `assists12` , `assists13` , `assists14` , `assists15` , `assists16` , `assists17` , `assists18` , `assists19` , `assists20` ) VALUES ( '' , '" . $etat . "' , '" . $team . "' , '" . $game . "' , '" . $adversaire . "' , '" . $url_adv . "' , '" . $country ."' , '" . $type. "' , '" . $style . "' , '" . $jour . "' , '" . $mois . "' , '" . $annee . "' , '" . $heure . "' , '" . $map_1 . "' , '" . $map_2 . "' , '" . $map_3 . "' , '" . $score_team . "' , '" . $score_adv . "' , '" . $report . "' , '" . $player1 . "' , '" . $player1kill . "' , '" . $player1kia . "' , '" . $player2 . "' , '" . $player2kill . "' , '" . $player2kia . "' , '" . $player3 . "' , '" . $player3kill . "' , '" . $player3kia . "' , '" . $player4 . "' , '" . $player4kill . "' , '" . $player4kia . "' , '" . $player5 . "' , '" . $player5kill . "' , '" . $player5kia . "' , '" . $player6 . "' , '" . $player6kill . "' , '" . $player6kia . "' , '" . $player7 . "' , '" . $player7kill . "' , '" . $player7kia . "' , '" . $player8 . "' , '" . $player8kill . "' , '" . $player8kia . "' , '" . $player9 . "' , '" . $player9kill . "' , '" . $player9kia . "' , '" . $player10 . "' , '" . $player10kill . "' , '" . $player10kia . "' , '" . $player11 . "' , '" . $player11kill . "' , '" . $player11kia . "' , '" . $player12 . "' , '" . $player12kill . "' , '" . $player12kia . "' , '" . $player13 . "' , '" . $player13kill . "' , '" . $player13kia . "' , '" . $player14 . "' , '" . $player14kill . "' , '" . $player14kia . "' , '" . $player15 . "' , '" . $player15kill . "' , '" . $player15kia . "' , '" . $player16 . "' , '" . $player16kill . "' , '" . $player16kia . "' , '" . $player17 . "' , '" . $player17kill . "' , '" . $player17kia . "' , '" . $player18 . "' , '" . $player18kill . "' , '" . $player18kia . "' , '" . $player19 . "' , '" . $player19kill . "' , '" . $player19kia . "' , '" . $player20 . "' , '" . $player20kill . "' , '" . $player20kia . "' , '" . $autor . "' , '" . $url_league . "' , '' , '' , '" . $flags1 . "' , '" . $flags2 . "' , '" . $flags3 . "' , '" . $flags4 . "', '" . $flags5 . "' , '" . $flags6 . "' , '" . $flags7 . "' , '" . $flags8 . "', '" . $flags9 . "' , '" . $flags10 . "' , '" . $flags11 . "' , '" . $flags12 . "', '" . $flags13 . "' , '" . $flags14 . "' , '" . $flags15 . "' , '" . $flags16 . "', '" . $flags17 . "' , '" . $flags18 . "' , '" . $flags19 . "' , '" . $flags20 . "' , '" . $assists1 . "' , '" . $assists2 . "' , '" . $assists3 . "' , '" . $assists4 . "', '" . $assists5 . "' , '" . $assists6 . "' , '" . $assists7 . "' , '" . $assists8 . "', '" . $assists9 . "' , '" . $assists10 . "' , '" . $assists11 . "' , '" . $assists12 . "', '" . $assists13 . "' , '" . $assists14 . "' , '" . $assists15 . "' , '" . $assists16 . "', '" . $assists17 . "' , '" . $assists18 . "' , '" . $assists19 . "' , '" . $assists20 . "' )");
        
        if ($add) {
          $last_id = mysql_insert_id();
          $isvotemvp = 'false';
          if (!empty($mvp_player)) {
            $isvotemvp = 'true';
          }
          $isvotelvp = 'false';
          if (!empty($lvp_player)) {
            $isvotelvp = 'true';
          }
          if (($isvotemvp == 'true' || $isvotelvp == 'true') && in_array($mvp_player, $warplayers) && in_array($lvp_player, $warplayers)) {
            $query =  'INSERT INTO '. $nuked['prefix']._fiche_poll . ' '.
                        '(`iduser`, `pseudo`, `warid`, `isvotemvp`, `isvotelvp`, `mvp_player`, `lvp_player`)'.
                      "VALUES ('$user[0]', '$autor', '$last_id', '$isvotemvp', '$isvotelvp', '$mvp_player', '$lvp_player');";
            $result = mysql_query($query);
          
            opentable();
            echo "<br /><br /><div style=\"text-align: center;\">" . _MATCHADD . "</div><br /><br />";
		        closetable();
          }
          else {
            opentable();
            $msg = '';
            if (!empty($mvp_player) || !empty($lvp_player)) {
              $msg = _POLLNOTADD;
            }
            echo "<br /><br /><div style=\"text-align: center;\">" . _MATCHADD .'<br/>'. $msg . "</div><br /><br />";
		        closetable();
          }
        } 
        else {
          opentable();
          echo "<br /><br /><div style=\"text-align: center;\">" . _MATCHNOTADD . "</div><br /><br />";
		      closetable();
        }
        
        redirect("index.php?file=Wars&page=admin", 2);
    } 

    function del_war($war_id)
    {
        global $nuked;

        $del = mysql_query("DELETE FROM " . WARS_TABLE . " WHERE warid = '" . $war_id . "'");
        $del_com = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE im_id = '" . $war_id . "' AND module = 'Wars'");
        $del_file = mysql_query("DELETE FROM " . JOIN_FILES_TABLE . " WHERE im_id = '" . $war_id . "' AND module = 'Wars'");
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _MATCHDEL . "</div><br /><br />";
        closetable();
        redirect("index.php?file=Wars&page=admin", 2);
    } 

    function do_edit($war_id, $etat, $team, $game, $jour, $mois, $annee, $heure, $adversaire, $url_adv, $country, $type, $style, $map_1, $map_2, $map_3, $mvp_player, $lvp_player, $score_team, $score_adv, $report, $player1, $player1kill, $player1kia, $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, $player20, $player20kill, $player20kia, $flags1, $flags2, $flags3, $flags4, $flags5, $flags6, $flags7, $flags8, $flags9, $flags10, $flags11, $flags12, $flags13, $flags14, $flags15, $flags16, $flags17, $flags18, $flags19, $flags20, $assists1, $assists2, $assists3, $assists4, $assists5, $assists6, $assists7, $assists8, $assists9, $assists10, $assists11, $assists12, $assists13, $assists14, $assists15, $assists16, $assists17, $assists18, $assists19, $assists20, $url_league)
    {
        global $nuked, $user;

        $adversaire = addslashes($adversaire);
        $report = addslashes($report);
        $type = addslashes($type);
        $style = addslashes($style);
        $map_1 = addslashes($map_1);
        $map_2 = addslashes($map_2);
        $map_3 = addslashes($map_3);
        $mvp_player = addslashes($mvp_player);
        $lvp_player = addslashes($lvp_player);
        $player1 = addslashes($player1);
        $player2 = addslashes($player2);
        $player3 = addslashes($player3);
        $player4 = addslashes($player4);
        $player5 = addslashes($player5);
        $player6 = addslashes($player6);
		$player7 = addslashes($player7);
		$player8 = addslashes($player8);
		$player9 = addslashes($player9);
		$player10 = addslashes($player10);
		$player11 = addslashes($player11);
		$player12 = addslashes($player12);
		$player13 = addslashes($player13);
		$player14 = addslashes($player14);
		$player15 = addslashes($player15);
		$player16 = addslashes($player16);
		$player17 = addslashes($player17);
		$player18 = addslashes($player18);
		$player19 = addslashes($player19);
		$player20 = addslashes($player20);
		
		

        if ($url_adv != "" && !eregi("http://", $url_adv))
        {
            $url_adv = "http://" . $url_adv;
        } 

        if ($url_league != "" && !eregi("http://", $url_league))
        {
            $url_league = "http://" . $url_league;
        } 

        $upd = mysql_query("UPDATE " . WARS_TABLE . " SET etat = '" . $etat . "', team = '" . $team . "', game = '" . $game . "', adversaire = '" . $adversaire . "', url_adv = '" . $url_adv . "', pays_adv = '" . $country . "', type = '" . $type . "', style = '" . $style . "', date_jour = '" . $jour . "', date_mois = '" . $mois . "', date_an = '" . $annee . "', heure = '" . $heure . "', map_1 = '" . $map_1 . "', map_2 = '" . $map_2 . "', map_3 = '" . $map_3 . "', mvp_player = '" . $mvp_player . "', lvp_player = '" . $lvp_player . "', score_team = '" . $score_team . "', score_adv = '" . $score_adv . "', report = '" . $report . "', player1 = '" . $player1 . "', player1kill = '" . $player1kill . "', player1kia = '" . $player1kia . "', player2 = '" . $player2 . "', player2kill = '" . $player2kill . "', player2kia = '" . $player2kia . "', player3 = '" . $player3 . "', player3kill = '" . $player3kill . "', player3kia = '" . $player3kia . "', player4 = '" . $player4 . "', player4kill = '" . $player4kill . "', player4kia = '" . $player4kia . "', player5 = '" . $player5 . "', player5kill = '" . $player5kill . "', player5kia = '" . $player5kia . "', player6 = '" . $player6 . "', player6kill = '" . $player6kill . "', player6kia = '" . $player6kia . "', player7 = '" . $player7 . "', player7kill = '" . $player7kill . "', player7kia = '" . $player7kia . "', player8 = '" . $player8 . "', player8kill = '" . $player8kill . "', player8kia = '" . $player8kia . "', player9 = '" . $player9 . "', player9kill = '" . $player9kill . "', player9kia = '" . $player9kia . "', player10 = '" . $player10 . "', player10kill = '" . $player10kill . "', player10kia = '" . $player10kia . "', player11 = '" . $player11 . "', player11kill = '" . $player11kill . "', player11kia = '" . $player11kia . "', player12 = '" . $player12 . "', player12kill = '" . $player12kill . "', player12kia = '" . $player12kia . "', player13 = '" . $player13 . "', player13kill = '" . $player13kill . "', player13kia = '" . $player13kia . "', player14 = '" . $player14 . "', player14kill = '" . $player14kill . "', player14kia = '" . $player14kia . "', player15 = '" . $player15 . "', player15kill = '" . $player15kill . "', player15kia = '" . $player15kia . "', player16 = '" . $player16 . "', player16kill = '" . $player16kill . "', player16kia = '" . $player16kia . "', player17 = '" . $player17 . "', player17kill = '" . $player17kill . "', player17kia = '" . $player17kia . "', player18 = '" . $player18 . "', player18kill = '" . $player18kill . "', player18kia = '" . $player18kia . "', player19 = '" . $player19 . "', player19kill = '" . $player19kill . "', player19kia = '" . $player19kia . "', player20 = '" . $player20 . "', player20kill = '" . $player20kill . "', player20kia = '" . $player20kia . "', url_league = '" . $url_league . "', flags1 = '" . $flags1 . "', flags2 = '" . $flags2 . "', flags3 = '" . $flags3 . "', flags4 = '" . $flags4 . "', flags5 = '" . $flags5 . "', flags6 = '" . $flags6 . "', flags7 = '" . $flags7 . "', flags8 = '" . $flags8 . "', flags9 = '" . $flags9 . "', flags10 = '" . $flags10 . "', flags11 = '" . $flags11 . "', flags12 = '" . $flags12 . "', flags13 = '" . $flags13 . "', flags14 = '" . $flags14 . "', flags15 = '" . $flags15 . "', flags16 = '" . $flags16 . "', flags17 = '" . $flags17 . "', flags18 = '" . $flags18 . "', flags19 = '" . $flags19 . "', flags20 = '" . $flags20 . "', assists1 = '" . $assists1 . "', assists2 = '" . $assists2 . "', assists3 = '" . $assists3 . "', assists4 = '" . $assists4 . "', assists5 = '" . $assists5 . "', assists6 = '" . $assists6 . "', assists7 = '" . $assists7 . "', assists8 = '" . $assists8 . "', assists9 = '" . $assists9 . "', assists10 = '" . $assists10 . "', assists11 = '" . $assists11 . "', assists12 = '" . $assists12 . "', assists13 = '" . $assists13 . "', assists14 = '" . $assists14 . "', assists15 = '" . $assists15 . "', assists16 = '" . $assists16 . "', assists17 = '" . $assists17 . "', assists18 = '" . $assists18 . "', assists19 = '" . $assists19 . "', assists20 = '" . $assists20 . "' WHERE warid = '" . $war_id . "'");
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _MATCHMODIF . "</div><br /><br />";
        closetable();
        redirect("index.php?file=Wars&page=admin", 2);
    } 

    function main_file($im_id)
    {
        global $nuked, $theme, $bgcolor1, $bgcolor2, $bgcolor3;

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _ADMINMATCH . "</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background: " . $bgcolor2 . ";\">\n";

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_file(type, id)\n"
	. "{\n"
	. "if (confirm('" . _DEL . " '+type+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Wars&nuked_nude=admin&op=del_file&fid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

	echo "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Wars&amp;nuked_nude=admin&amp;op=add_file&amp;im_id=" . $im_id . "\"><b>" . _ADDFILE . "</b></a> ]<br /><br /></div>\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
	. "<tr style=\"background: ". $bgcolor3 . "\">\n"
	. "<td align=\"center\"><b>" . _TYPE . "</b></td>\n"
	. "<td align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT id, type, url FROM " . JOIN_FILES_TABLE . " WHERE module = 'Wars' AND im_id = '" . $im_id . "'");
        while (list($fid, $type, $url) = mysql_fetch_array($sql))
        {
            if ($type == "screen")
            {
                $typename = _IMG;
            } 
            else if ($type == "demo")
            {
                $typename = _DEMO;
            } 
            else
            {
                $typename = $type;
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

            echo "<tr style=\"background: ". $bg . "\">\n"
            . "<td align=\"center\"><a href=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . $typename . "</a></td>\n"
            . "<td align=\"center\"><a href=\"index.php?file=Wars&amp;nuked_nude=admin&amp;op=edit_file&amp;fid=" . $fid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITFILE . "\" /></a></td>\n"
            . "<td align=\"center\"><a href=\"javascript:del_file('" . addslashes($typename) . "', '" . $fid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELETEFILE . "\" /></a></td></tr>\n";
        } 
        echo "</table><div style=\"text-align: center;\"><br /><a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></body></html>";
    } 

    function add_file($im_id)
    {
        global $nuked, $theme, $bgcolor2;

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _ADMINMATCH . "</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background: " . $bgcolor2 . ";\">\n"
	. "<form method=\"post\" action=\"index.php?file=Wars&amp;nuked_nude=admin&amp;op=send_file\" enctype=\"multipart/form-data\">\n"
	. "<div style=\"text-align: center;\"><br /><big><b>" . _ADDFILE . "</b></big></div>\n"
	. "<div><br /><b>" . _URL . " :</b> <input type=\"text\" size=\"40\" name=\"url_file\" /><br />\n"
	. "<br /><b>" . _UPFILE . " :</b><br /><input type=\"file\" name=\"fichiernom\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" /> " . _REPLACE . "<br />\n"
	. "<b>" . _TYPE . " :</b> <select name=\"file_type\"><option value=\"screen\">" . _IMG . "</option><option value=\"demo\">" . _DEMO . "</option></select><br />\n"
	. "<input type=\"hidden\" name=\"im_id\" value=\"" . $im_id . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br /><a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></form></body></html>";
    } 

    function edit_file($fid)
    {
        global $nuked, $theme, $bgcolor2;

        $sql = mysql_query("SELECT im_id, type, url FROM " . JOIN_FILES_TABLE . " WHERE id = '" . $fid . "'");
        list($im_id, $type, $url) = mysql_fetch_array($sql);

        if ($type == "screen")
        {
            $typename = _IMG;
            $checked1 = "selected=\"selected\"";

        } 
        else if ($type == "demo")
        {
            $typename = _DEMO;
            $checked2 = "selected=\"selected\"";
        } 
        else
        {
            $typename = $type;
        } 

      echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _ADMINMATCH . "</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background: " . $bgcolor2 . ";\">\n"
	. "<form method=\"post\" action=\"index.php?file=Wars&amp;nuked_nude=admin&amp;op=modif_file\" enctype=\"multipart/form-data\">\n"
	. "<div style=\"text-align: center;\"><br /><big><b>" . _ADDFILE . "</b></big></div>\n"
	. "<div><br /><b>" . _URL . " :</b> <input type=\"text\" size=\"40\" name=\"url_file\" value=\"" . $url . "\" /><br />\n"
	. "<br /><b>" . _UPFILE . " :</b><br /><input type=\"file\" name=\"fichiernom\" />&nbsp;<input class=\"checkbox\" type=\"checkbox\" name=\"ecrase_screen\" value=\"1\" /> " . _REPLACE . "<br />\n"
	. "<b>" . _TYPE . " :</b> <select name=\"file_type\"><option value=\"screen\" " . $checked1 . ">" . _IMG . "</option><option value=\"demo\" " . $checked2 . ">" . _DEMO . "</option></select><br />\n"
	. "<input type=\"hidden\" name=\"im_id\" value=\"" . $im_id . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br /><a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a></div></form></body></html>";
    } 



    function send_file($im_id, $file_type, $url_file, $fichiernom, $ecrase_screen)
    {
        global $nuked, $theme, $bgcolor2;

        if ($_FILES['fichiernom']['name'] != "" || $url_file != "")
        {     
	    $racine_up = "upload/Wars/";
	    $filename = $_FILES['fichiernom']['name'];
	    $file_url = $racine_up . $filename;
                
	    if (!is_file($file_url) || $ecrase_screen == 1)
	    {
		if($_FILES['fichiernom']['name'] != "")
		{
		    move_uploaded_file($_FILES['fichiernom']['tmp_name'], $file_url) or die ("Upload file failed !!!");
		    @chmod ($file_url, 0644);
		}
		else
		{
		    $file_url = $url_file;
		}
		
		$add = mysql_query("INSERT INTO " . JOIN_FILES_TABLE . " ( `id` , `module` , `im_id` , `type` , `url` ) VALUES ( '' , 'Wars' , '" . $im_id . "' , '" . $file_type . "' , '" . $file_url . "' )");
	
		echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
		. "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
		. "<head><title>" . _ADMINMATCH . "</title>\n"
		. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
		. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
		. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
		. "<body style=\"background: " . $bgcolor2 . ";\">\n"
		. "<div style=\"text-align: center;\"><br /><br /><br /><br />" . _FILEADD . "</div></body></html>";

		redirect("index.php?file=Wars&nuked_nude=admin&op=main_file&im_id=" . $im_id, 2);
	    }
	    else 
	    {
		echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
		. "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
		. "<head><title>" . _ADMINMATCH . "</title>\n"
		. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
		. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
		. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
		. "<body style=\"background: " . $bgcolor2 . ";\">\n"
		. "<div style=\"text-align: center;\"><br /><br /><br /><br />" . _DEJAFILE . "<br />" . _REPLACEIT . "</div></body></html>";

		redirect("index.php?file=Wars&nuked_nude=admin&op=add_file&im_id=" . $im_id, 3);
	    }
                        
        } 
        else 
	{
	    echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
	    . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
	    . "<head><title>" . _ADMINMATCH . "</title>\n"
	    . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
	    . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
	    . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
	    . "<body style=\"background: " . $bgcolor2 . ";\">\n"
	    . "<div style=\"text-align: center;\"><br /><br /><br /><br />" . _SPECIFY . "</div></body></html>";

	    redirect("index.php?file=Wars&nuked_nude=admin&op=add_file&im_id=" . $im_id, 3);
	}

    } 



    function modif_file($im_id, $fid, $file_type, $url_file, $fichiernom, $ecrase_screen)
    {
        global $nuked, $theme, $bgcolor2;

	if ($_FILES['fichiernom']['name'] != "")
        {     
	    $racine_up = "upload/Wars/";
	    $filename = $_FILES['fichiernom']['name'];
	    $file_url = $racine_up . $filename;

	    if (!is_file($file_url) || $ecrase_screen == 1)
	    {
		move_uploaded_file($_FILES['fichiernom']['tmp_name'], $file_url) or die ("Upload file failed !!!");
		@chmod ($file_url, 0644);
	    }
	    else
	    {
		echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
		. "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
		. "<head><title>" . _ADMINMATCH . "</title>\n"
		. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
		. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
		. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
		. "<body style=\"background: " . $bgcolor2 . ";\">\n"
		. "<div style=\"text-align: center;\"><br /><br /><br /><br /><br /><br /><br /><br />" . _DEJAFILE . "<br />" . _REPLACEIT . "</div></body></html>";

		redirect("index.php?file=Wars&amp;nuked_nude=admin&op=edit_file&fid=" . $fid, 3);
		exit();
	    }

	}
	else
	{
	    $file_url = $url_file;
	}

        $upd = mysql_query("UPDATE " . JOIN_FILES_TABLE . " SET type = '" . $file_type . "' , url = '" . $file_url . "' WHERE id = '" . $fid . "'");

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
	. "<head><title>" . _ADMINMATCH . "</title>\n"
	. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
	. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
	. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
	. "<body style=\"background: " . $bgcolor2 . ";\">\n"
	. "<div style=\"text-align: center;\"><br /><br /><br /><br />" . _FILEADD . "</div></body></html>";

	redirect("index.php?file=Wars&nuked_nude=admin&op=main_file&im_id=" . $im_id, 2);
    } 



    function del_file($fid)
    {
        global $nuked, $theme, $bgcolor2;

        $sql = mysql_query("SELECT im_id FROM " . JOIN_FILES_TABLE . " WHERE id = '" . $fid . "'");
        list($im_id) = mysql_fetch_array($sql);

        $del = mysql_query("DELETE FROM " . JOIN_FILES_TABLE . " WHERE id = '" . $fid . "'");

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
	. "<head><title>" . _ADMINMATCH . "</title>\n"
	. "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
	. "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
	. "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
	. "<body style=\"background: " . $bgcolor2 . ";\">\n"
	. "<div style=\"text-align: center;\"><br /><br /><br /><br />" . _FILEDEL . "</div></body></html>";

	redirect("index.php?file=Wars&nuked_nude=admin&op=main_file&im_id=" . $im_id, 2);

    } 


    function main_pref()
    {
        global $nuked, $language;

        opentable();

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Wars.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINMATCH . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Wars&amp;page=admin\">" . _MATCHES . "</a> | "
	. "<a href=\"index.php?file=Wars&amp;page=admin&amp;op=match&amp;do=add\">" . _ADDMATCH . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Wars&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td align=\"center\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td>" . _NUMBERWARS . " :</td><td> <input type=\"text\" name=\"max_wars\" size=\"2\" value=\"" . $nuked['max_wars'] . "\" /></td></tr>\n"
	. "</table><div style=\"text-align: center;\"><br /><input type=\"submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Wars&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

        closetable();
    } 

    function change_pref($max_wars)
    {
        global $nuked;

        $upd = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_wars . "' WHERE name = 'max_wars'");
        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        closetable();
        redirect("index.php?file=Wars&page=admin", 2);
    } 

    switch ($op)
    {
        case "main":
            main();
            break;

        case "match":
            match($war_id);
            break;

        case "add_war":
            add_war($etat, $team, $game, $jour, $mois, $annee, $heure, $adversaire, $url_adv, $country, $type, $style, $map_1, $map_2, $map_3, $mvp_player, $lvp_player, $score_team, $score_adv, $report, $player1, $player1kill, $player1kia, $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, $player20, $player20kill, $player20kia, $flags1, $flags2, $flags3, $flags4, $flags5, $flags6, $flags7, $flags8, $flags9, $flags10, $flags11, $flags12, $flags13, $flags14, $flags15, $flags16, $flags17, $flags18, $flags19, $flags20, $assists1, $assists2, $assists3, $assists4, $assists5, $assists6, $assists7, $assists8, $assists9, $assists10, $assists11, $assists12, $assists13, $assists14, $assists15, $assists16, $assists17, $assists18, $assists19, $assists20, $url_league);
			break;

        case "del_war":
            del_war($war_id);
            break;

        case "do_edit":
            do_edit($war_id, $etat, $team, $game, $jour, $mois, $annee, $heure, $adversaire, $url_adv, $country, $type, $style, $map_1, $map_2, $map_3, $mvp_player, $lvp_player, $score_team, $score_adv, $report, $player1, $player1kill, $player1kia, $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, $player20, $player20kill, $player20kia, $flags1, $flags2, $flags3, $flags4, $flags5, $flags6, $flags7, $flags8, $flags9, $flags10, $flags11, $flags12, $flags13, $flags14, $flags15, $flags16, $flags17, $flags18, $flags19, $flags20, $assists1, $assists2, $assists3, $assists4, $assists5, $assists6, $assists7, $assists8, $assists9, $assists10, $assists11, $assists12, $assists13, $assists14, $assists15, $assists16, $assists17, $assists18, $assists19, $assists20, $url_league);
            break;

        case "main_file":
            main_file($im_id);
            break;

        case "add_file":
            add_file($im_id);
            break;

        case "edit_file":
            edit_file($fid);
            break;

        case "send_file":
            send_file($im_id, $file_type, $url_file, $fichiernom, $ecrase_screen);
            break;

        case "modif_file":
            modif_file($im_id, $fid, $file_type, $url_file, $fichiernom, $ecrase_screen);
            break;

        case "del_file":
            del_file($fid);
            break;

        case "main_pref":
            main_pref();
            break;

        case "change_pref":
            change_pref($max_wars);
            break;

        default:
            main();
            break;
    } 

} 
else if ($level_admin == -1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 
else if ($visiteur > 1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></div></a><br /><br />";
    closetable();
} 
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 

?>
