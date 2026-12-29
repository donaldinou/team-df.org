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

global $nuked, $language, $user;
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
$level_access = nivo_mod($ModName);
if ($visiteur >= $level_access && $level_access > -1)
{
    compteur("Wars");

    function index()
    {
        global $bgcolor1, $bgcolor2, $bgcolor3, $nuked, $theme, $language, $tid, $p, $orderby;

        opentable();

        $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1");
        $nb_matchs = mysql_num_rows($sql);

	if ($nb_matchs > 0)
        {
            $sql_victory = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1 AND score_team > score_adv");
            $nb_victory = mysql_num_rows($sql_victory);

            $sql_defeat = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1 AND score_adv > score_team");
            $nb_defeat = mysql_num_rows($sql_defeat);

            $nb_nul = $nb_matchs - ($nb_victory + $nb_defeat);
	}
	else
	{
            $nb_victory = 0;
            $nb_defeat = 0;
            $nb_nul = 0;
	}

        if ($nb_matchs == 0)
        {
            echo"<br /><div style=\"text-align: center;\"><big><b>" . _MATCHES . " - " . $nuked['name'] . "</b></big></div>\n"
            . "<br /><div style=\"text-align: center;\">" . _NOMATCH . "</div><br />\n";
        } 
        else
        {
            $sql2 = mysql_query("SELECT A.titre, B.team FROM " . TEAM_TABLE . " AS A LEFT JOIN " . WARS_TABLE . " AS B ON A.cid = B.team WHERE B.etat = 1 GROUP BY B.team ORDER BY A.ordre, A.titre");
            $nb_team = mysql_num_rows($sql2);

            if (!$tid && $nb_team > 1)
            {
                while (list($team_name, $team) = mysql_fetch_array($sql2))
                {
                    if ($team_name!="")
                    {
                        $team_name = stripslashes($team_name);
                        $team_name = htmlentities($team_name);
                    }
                    else
                    {
                        $team_name = $nuked['name'];
                    } 

                    echo "<br /><div style=\"text-align: center;\"><big><b>" . _MATCHES . " - </b></big><a href=\"index.php?file=Wars&amp;tid=" . $team . "\"><b><big>" . $team_name . "</b></big></a></div>\n"
                    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
                    . "<tr style=\"background: ". $bgcolor3 . "\">\n"
                    . "<td style=\"width: 5%;\">&nbsp;</td>\n"
                    . "<td style=\"width: 10%;\"><b>" . _DATE . "</b></td>"
                    . "<td style=\"width: 20%;\" align=\"center\"><b>" . _OPPONENT . "</b></td>\n"
                    . "<td style=\"width: 15%;\" align=\"center\"><b>" . _TYPE . "</b></td>\n"
                    . "<td style=\"width: 25%;\" align=\"center\"><b>" . _STYLE . "</b></td>\n"
                    . "<td style=\"width: 15%;\" align=\"center\"><b>" . _RESULT . "</b></td>\n"
                    . "<td style=\"width: 10%;\" align=\"center\"><b>" . _DETAILS . "</b></td></tr>\n";

                    $sql6 = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1 AND team = '" . $team . "'");
                    $count = mysql_num_rows($sql6);

                    $sql4 = mysql_query("SELECT warid, adversaire, url_adv, pays_adv, type, style, game, date_jour, date_mois, date_an, score_team, score_adv FROM " . WARS_TABLE . " WHERE etat = 1 AND team = " . $team . " ORDER BY date_an DESC, date_mois DESC, date_jour DESC LIMIT 0, 10");
                    while (list($war_id, $adv_name, $adv_url, $pays_adv, $type, $style, $game, $jour, $mois, $an, $score_team, $score_adv) = mysql_fetch_array($sql4))
                    {
                        $adv_name = stripslashes($adv_name);
                        $type = stripslashes($type);
                        $style = stripslashes($style);

                        $adv_name = htmlentities($adv_name);
                        $type = htmlentities($type);
                        $style = htmlentities($style);

                        list ($pays, $ext) = split ('[.]', $pays_adv);

                        if ($language == "french")
                        {
                            $date = $jour . "/" . $mois . "/" . $an;
                        } 
                        else
                        {
                            $date = $mois . "/" . $jour . "/" . $an;
                        } 

                        if ($score_team > $score_adv)
                        {
                            $color = "#009900";
                        } 
                        else if ($score_team < $score_adv)
                        {
                            $color = "#990000";
                        } 
                        else
                        {
                            $color = "#3333FF";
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

                        $sql5 = mysql_query("SELECT name, icon FROM " . GAMES_TABLE . " WHERE id = '" . $game . "'");
                        list($game_name, $icon) = mysql_fetch_array($sql5);
                        $game_name = stripslashes($game_name);
                        $game_name = htmlentities($game_name);

                        if ($icon != "" && is_file($icon))
                        {
                            $icone = $icon;
                        } 
                        else
                        {
                            $icone = "images/games/nk.gif";
                        } 

                        echo "<tr style=\"background: ". $bg . "\">\n"
                        . "<td style=\"width: 5%;\">&nbsp;<img src=\"" . $icone . "\" alt=\"\" title=\"" . $game_name . "\" /></td>\n"
                        . "<td style=\"width: 10%;\">" . $date . "</td>\n"
                        . "<td style=\"width: 30%;\"><img src=\"images/flags/" . $pays_adv . "\" alt=\"\" title=\"" . $pays . "\" /> - ";

                        if ($adv_url != "")
                        {
                            echo "<a href=\"" . $adv_url . "\" onclick=\"window.open(this.href); return false;\">" . $adv_name . "</a>";
                        } 
                        else
                        {
                            echo $adv_name;
                        } 

                        if (is_file("themes/" . $theme . "/images/report.gif"))
                        {
                            $img = "themes/" . $theme . "/images/report.gif";
                        } 
                        else
                        {
                            $img = "modules/Wars/images/report.gif";
                        } 

                        echo "</td><td style=\"width: 15%;\" align=\"center\">" . $type . "</td>\n"
                        . "<td style=\"width: 15%;\" align=\"center\">" . $style . "</td>\n"
                        . "<td style=\"background: " . $color . ";width: 15%;\" align=\"center\"><span style=\"color: #FFFFFF;\"><b>" . $score_team . "/" . $score_adv . "</b></span></td>\n"
                        . "<td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Wars&amp;op=detail&amp;war_id=" . $war_id . "\"><img style=\"border: 0;\" src=\"" . $img . "\" alt=\"\" /></a></td></tr>\n";
                    } 
                    echo "</table>\n";

                    if ($count > 10)
                    {
                        echo "<div style=\"text-align: right;\"><a href=\"index.php?file=Wars&amp;tid=" . $team . "\">" . _MORE . "</a></div>\n";
                    } 
                    $j = 0;
                } 
            } 
            else
            {
                list($team_name, $team) = mysql_fetch_array($sql2);
                $nb_wars = $nuked[max_wars];
                if (!$p) $p = 1;
                $start = $p * $nb_wars - $nb_wars;

                if (!$tid && $team > 0)
                {
                    $tid = $team;
                } 

                if ($tid != "")
                {
                    $team_name = stripslashes($team_name);
                    $team_name = htmlentities($team_name);
                    $and = "AND team = '" . $tid . "'";
                    $sql6 = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1 AND team = '" . $tid . "'");
                    $count = mysql_num_rows($sql6);
                } 
                else
                {
                    $team_name = $nuked['name'];
                    $and = "";
                    $count = $nb_matchs;
                } 

                echo "<br /><div style=\"text-align: center;\"><big><b>" . _MATCHES . " - " . $team_name . "</b></big></div>";

                if (!$orderby)
                {
                    $orderby = "date";
                } 

                if ($orderby == "date")
                {
                    $order = "ORDER BY date_an DESC, date_mois DESC, date_jour DESC";
                } 
                else if ($orderby == "adver")
                {
                    $order = "ORDER BY adversaire";
                } 
                else if ($orderby == "game")
                {
                    $order = "ORDER BY game";
                } 
                else if ($orderby == "type")
                {
                    $order = "ORDER BY type";
                } 
                else if ($orderby == "style")
                {
                    $order = "ORDER BY style";
                } 
                else
                {
                    $order = "ORDER BY date_an DESC, date_mois DESC, date_jour DESC";
                } 

                if ($count > 1)
                {
                    echo "<br /><table width=\"100%\"><tr><td align=\"right\">" . _ORDERBY . " : </b>";

                    if ($orderby == "date")
                    {
                        echo "<b>" . _DATE . "</b> | ";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=date\">" . _DATE . "</a> | ";
                    } 

                    if ($orderby == "adver")
                    {
                        echo "<b>" . _OPPONENT . "</b> | ";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=adver\">" . _OPPONENT . "</a> | ";
                    } 

                    if ($orderby == "game")
                    {
                        echo "<b>" . _GAME . "</b> | ";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=game\">" . _GAME . "</a> | ";
                    }

                    if ($orderby == "type")
                    {
                        echo"<b>" . _TYPE . "</b> | ";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=type\">" . _TYPE . "</a> | ";
                    }

                    if ($orderby == "style")
                    {
                        echo "<b>" . _STYLE . "</b>";
                    } 
                    else
                    {
                        echo "<a href=\"index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=style\">" . _STYLE . "</a>";
                    } 
                    echo "</td></tr></table>\n";
                } 

                if ($count > $nb_wars)
                {
                    $url_page = "index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=" . $orderby;
                    number($count, $nb_wars, $url_page);
                } 
	
		echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
		. "<tr style=\"background: " . $bgcolor3 . "\">\n"
		. "<td style=\"width: 5%;\">&nbsp;</td>\n"
		. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DATE . "</b></td>"
		. "<td style=\"width: 10%;\" align=\"center\"><b>" . _OPPONENT . "</b></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><b>" . _TYPE . "</b></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><b>" . _STYLE . "</b></td>\n"
		. "<td style=\"width: 20%;\" align=\"center\"><b>     MAP      </b></td>\n"
		. "<td style=\"width: 15%;\" align=\"center\"><b>" . _RESULT . "</b></td>\n"
		. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DETAILS . "</b></td></tr>\n";

                $sql4 = mysql_query("SELECT warid, adversaire, url_adv, pays_adv, type, style, game, date_jour, map_1, date_mois, date_an, score_team, score_adv FROM " . WARS_TABLE . " WHERE etat = 1 " . $and . $order . " LIMIT " . $start . "," . $nb_wars);
                while (list($war_id, $adv_name, $adv_url, $pays_adv, $type, $style, $game, $jour, $map_1, $mois, $an, $score_team, $score_adv) = mysql_fetch_array($sql4))
                {
                    $adv_name = stripslashes($adv_name);
                    $type = stripslashes($type);
                    $style = stripslashes($style);

                    $adv_name = htmlentities($adv_name);
                    $type = htmlentities($type);
                    $style = htmlentities($style);

                    list ($pays, $ext) = split ('[.]', $pays_adv);

                    if ($language == "french")
                    {
                        $date = $jour . "/" . $mois . "/" . $an;
                    } 
                    else
                    {
                        $date = $mois . "/" . $jour . "/" . $an;
                    } 

                    if ($score_team > $score_adv)
                    {
                        $color = "#009900";
                    } 
                    else if ($score_team < $score_adv)
                    {
                        $color = "#990000";
                    } 
                    else
                    {
                        $color = "#3333FF";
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

                    $sql5 = mysql_query("SELECT name, icon FROM " . GAMES_TABLE . " WHERE id = '" . $game . "'");
                    list($game_name, $icon) = mysql_fetch_array($sql5);
                    $game_name = stripslashes($game_name);
                    $game_name = htmlentities($game_name);

                    if ($icon != "" && is_file($icon))
                    {
                        $icone = $icon;
                    } 
                    else
                    {
                        $icone = "images/games/nk.gif";
                    }

                    echo "<tr style=\"background: ". $bg . "\">\n"
                    . "<td style=\"width: 5%;\">&nbsp;<img src=\"" . $icone . "\" alt=\"\" title=\"" . $game_name . "\" /></td>\n"
                    . "<td style=\"width: 10%;\" align=\"center\">" . $date . "</td>\n"
                    . "<td style=\"width: 30%;\"><img src=\"images/flags/" . $pays_adv . "\" alt=\"\" title=\"" . $pays . "\" /> - ";
                    
                    if ($adv_url != "")
                    {
                        echo "<a href=\"" . $adv_url . "\" onclick=\"window.open(this.href); return false;\">" . $adv_name . "</a>";
                    } 
                    else
                    {
                        echo $adv_name;
                    } 

                    if (is_file("themes/" . $theme . "/images/report.gif"))
                    {
                        $img = "themes/" . $theme . "/images/report.gif";
                    } 
                    else
                    {
                        $img = "modules/Wars/images/report.gif";
                    } 

                    echo "</td><td style=\"width: 15%;\" align=\"center\">" . $type . "</td>\n"
                    . "<td style=\"width: 15%;\" align=\"center\">" . $style . "</td>\n"
                    . "<td style=\"width: 10%;\" align=\"center\">" . $map_1 . "</td>\n"
                    . "<td style=\"background: " . $color . ";width: 15%;\" align=\"center\"><span style=\"color: #FFFFFF;\"><b>" . $score_team . "/" . $score_adv . "</b></span></td>\n"
                    . "<td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Wars&amp;op=detail&amp;war_id=" . $war_id . "\"><img style=\"border: 0;\" src=\"" . $img . "\" alt=\"\" /></a></td></tr>\n";
                    } 
                    echo "</table>\n";

                if ($count > $nb_wars)
                {
                    $url_page = "index.php?file=Wars&amp;tid=" . $tid . "&amp;orderby=" . $orderby;
                    number($count, $nb_wars, $url_page);
                } 
            } 
        } 

        if ($nb_matchs > 0)
        {
	    if ($nb_matchs > 1) $war = _MATCHES; else $war = _MATCH;
            echo "<br /><div style=\"text-align: center;\"><small><b>" . $nb_matchs . "</b> " . $war . " : <b><span style=\"color: #009900;\">" . $nb_victory . "</span></b> " . _WIN . " - <b><span style=\"color: #990000;\">" . $nb_defeat . "</span></b> " . _LOST . " - <b><span style=\"color: #3333FF;\">" . $nb_nul . "</span></b> " . _DRAW . "</small></div><br />\n";
        } 

        closetable();
    }
    
    /**
     * @desc Convert an enumval into a boolean
     */         
    function enumToBoolean($enum) {
      $return = false;
      if ($enum == 'true') {
        $return = true;
      }
      return $return;
    }
    
    /**
     * @desc Set the mvp and lvp for a user
     */         
    function addpoll($id, $iduser, $pseudo, $warid, $mvp_player, $lvp_player) {
      global $nuked, $user;
      
      $isvotemvp = 'false';
      $mvp_sql = '';
      $isvotemvp_sql = '';
      if (!empty($mvp_player)) {
        $isvotemvp = 'true';
        $isvotemvp_sql = (!empty($id)) ? "`isvotemvp`='$isvotemvp'," : '';
        $mvp_sql = (!empty($id)) ? "`mvp_player`='$mvp_player'," : '';
      }
      
      $isvotelvp = 'false';
      $isvotemvp_sql = '';
      $lvp_sql = '';
      if (!empty($lvp_player)) {
        $isvotelvp = 'true';
        $isvotemvp_sql = (!empty($id)) ? "`isvotelvp`='$isvotelvp'," : '';
        $lvp_sql = (!empty($id)) ? "`lvp_player`='$lvp_player'" : '';
      }
      
      if (!empty($mvp_player) && !empty($lvp_player)) {
        if (!empty($id)) {
          $query =  'UPDATE '. $nuked['prefix']._fiche_poll .' '.
                    "SET `iduser`='$iduser', `pseudo`='$pseudo', `warid`='$warid', $isvotemvp_sql $isvotelvp_sql $mvp_sql $lvp_sql ".
                    'WHERE `id` = '.$id.';';
        }
        else {
          $query =  'INSERT INTO '. $nuked['prefix']._fiche_poll .' '.
                    '(`iduser`, `pseudo`, `warid`, `isvotemvp`, `isvotelvp`, `mvp_player`, `lvp_player`)'.
                  "VALUES ('$iduser', '$pseudo', '$warid', '$isvotemvp', '$isvotelvp', '$mvp_player', '$lvp_player');";
        }
        $result = mysql_query($query);
      }
      else {
        $result = false;
      }
      
      opentable();
      if ($result) {
        echo "<br /><br /><div style=\"text-align: center;\">" . _POLLADD . "</div><br /><br />";
      }
      else {
        echo "<br /><br /><div style=\"text-align: center;\">" . _POLLNOTADD . "</div><br /><br />";
      }
      closetable();
      redirect("index.php?file=Wars&op=detail&war_id=$warid", 2);
    }
    
    /**
     *
     */
    function calcul_mvp_lvp($warid) {
      global $nuked;
    
      $mvp_players = array();
      $lvp_players = array();
    
      $select = '`warid`, ';
      for ($i=1; $i<21; $i++) {
        $select .= '`player'.$i.'`';
        if ($i<20) {
          $select .= ', ';
        }
      }
    
      $query =  'SELECT DISTINCT '. $select .' '.
                'FROM '. $nuked['prefix']._match .' '.
                'WHERE warid = '.$warid.';';
      $result = mysql_query($query);
      if ($result) {
        $row = array();
        while($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
          $row[] = $line;
        }
        mysql_free_result($result);
      
        foreach ($row as $value) {
          for ($i=1; $i<21; $i++) {
            if (!empty($value['player'.$i])) {
              $mvp_players[$value['warid']]['count_player'] += 1;
              $lvp_players[$value['warid']]['count_player'] += 1;
              $query =  'SELECT `mvp_player`, `lvp_player` '.
                        'FROM '. $nuked['prefix']._fiche_poll .' '.
                        'WHERE `warid` = '. $value['warid'] .' '.
                        'AND `pseudo` = \''. $value['player'.$i] .'\';';
              $result = mysql_query($query);
              if ($result) {
                list($mvp_player, $lvp_player) = mysql_fetch_array($result);
                if (!empty($mvp_player)) {
                  $mvp_players[$value['warid']][$mvp_player] = intval($mvp_players[$value['warid']][$mvp_player])+1;
                }
                if (!empty($lvp_player)) {
                  $lvp_players[$value['warid']][$lvp_player] = intval($lvp_players[$value['warid']][$lvp_player])+1;
                }
                mysql_free_result($result);
              }
            }
          }
        }
      
        if (is_array($mvp_player) && sizeof($mvp_player)>0) {
          foreach($mvp_player as $idwar => $player) {
            foreach ($player as $nameplayer => $count_vote) {
              if ($nameplayer == 'count_player') {
                continue;
              }
              if ($count_vote > ($player['count_player']/2)) {
                $query =  'UPDATE '. $nuked['prefix']._match .' '.
                          'SET `mvp_player` = \''. $nameplayer .'\' '.
                          'WHERE `warid` = '.$warid.';';
                mysql_query($query);
                break;
              }
            }
          }
        }
      
        if (is_array($lvp_player) && sizeof($lvp_player)>0) {
          foreach($lvp_player as $idwar => $player) {
            foreach ($player as $nameplayer => $count_vote) {
              if ($nameplayer == 'count_player') {
                continue;
              }
              if ($count_vote > ($player['count_player']/2)) {
                $query =  'UPDATE '. $nuked['prefix']._match .' '.
                          'SET `lvp_player` = \''. $nameplayer .'\' '.
                          'WHERE `warid` = '.$warid.';';
                mysql_query($query);
                break;
              }
            }
          }
        }
      }
    }

    function detail($war_id)
    {
        global $nuked, $user, $visiteur, $language, $bgcolor1, $bgcolor2, $bgcolor3;
        
        calcul_mvp_lvp($war_id);
        
        opentable();
        
        $query =  'SELECT team, adversaire, url_adv, pays_adv, date_jour, date_mois, date_an, '.
                          'type, style, mvp_player, lvp_player, score_team, score_adv, '.
                          'map_1, map_2, map_3, report, player1, player1kill, player1kia, '.
                          'player2, player2kill, player2kia, player3, player3kill, player3kia ,'.
                          'player4, player4kill, player4kia, player5, player5kill, player5kia ,'.
                          'player6, player6kill, player6kia, player7, player7kill, player7kia ,'.
                          'player8, player8kill, player8kia, player9, player9kill, player9kia ,'.
                          'player10, player10kill, player10kia, player11 ,player11kill, player11kia ,'.
                          'player12, player12kill, player12kia, player13 ,player13kill, player13kia ,'.
                          'player14, player14kill, player14kia, player15 ,player15kill, player15kia ,'.
                          'player16, player16kill, player16kia, player17 ,player17kill, player17kia ,'.
                          'player18, player18kill, player18kia, player19 ,player19kill, player19kia ,'.
                          'player20, player20kill, player20kia, auteur, url_league '.
                  'FROM '. WARS_TABLE .' '.
                  'WHERE warid = \''. $war_id .'\';';
        $sql = mysql_query($query);
        list( $team, $adv_name, $adv_url, $pays_adv, $jour, $mois, $an, 
              $type, $style, $mvp_player, $lvp_player, $score_team, $score_adv, 
              $map_1, $map_2, $map_3, $report, $player1, $player1kill, $player1kia, 
              $player2, $player2kill, $player2kia, $player3, $player3kill, $player3kia, 
              $player4, $player4kill, $player4kia, $player5, $player5kill, $player5kia, 
              $player6, $player6kill, $player6kia, $player7, $player7kill, $player7kia, 
              $player8, $player8kill, $player8kia, $player9, $player9kill, $player9kia, 
              $player10, $player10kill, $player10kia, $player11, $player11kill, $player11kia, 
              $player12, $player12kill, $player12kia, $player13, $player13kill, $player13kia, 
              $player14, $player14kill, $player14kia, $player15, $player15kill, $player15kia, 
              $player16, $player16kill, $player16kia, $player17, $player17kill, $player17kia, 
              $player18, $player18kill, $player18kia, $player19, $player19kill, $player19kia, 
              $player20, $player20kill, $player20kia, $auteur, $url_league) = mysql_fetch_array($sql);
        list ($pays, $ext) = split ('[.]', $pays_adv);
        
        // Vars Treatment
        $adv_name = stripslashes($adv_name);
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

        $adv_name = htmlentities($adv_name);
        $report = htmlentities($report);
        $type = htmlentities($type);
        $style = htmlentities($style);
        $map_1 = htmlentities($map_1);
        $map_2 = htmlentities($map_2);
        $map_3 = htmlentities($map_3);
        $mvp_player = htmlentities($mvp_player);
        $lvp_player = htmlentities($lvp_player);
        $player1 = htmlentities($player1);
        $player2 = htmlentities($player2);
        $player3 = htmlentities($player3);
        $player4 = htmlentities($player4);
        $player5 = htmlentities($player5);
        $player6 = htmlentities($player6);
		    $player7 = htmlentities($player7);
		    $player8 = htmlentities($player8);
		    $player9 = htmlentities($player9);
		    $player10 = htmlentities($player10);
		    $player11 = htmlentities($player11);
        $player12 = htmlentities($player12);
        $player13 = htmlentities($player13);
        $player14 = htmlentities($player14);
        $player15 = htmlentities($player15);
        $player16 = htmlentities($player16);
		    $player17 = htmlentities($player17);
		    $player18 = htmlentities($player18);
		    $player19 = htmlentities($player19);
		    $player20 = htmlentities($player20);
        //
        
        $warplayers = array (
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

        if ($language == "french") {
            $date = $jour . "/" . $mois . "/" . $an;
        } 
        else {
            $date = $mois . "/" . $jour. "/" . $an;
        } 

        if ($team > 0) {
            $sql_team = mysql_query("SELECT titre FROM " . TEAM_TABLE . " WHERE cid = '" . $team . "'");
            list($team_name) = mysql_fetch_array($sql_team);
            $team_name = stripslashes($team_name);
            $team_name = htmlentities($team_name);
        } 
        else {
            $team_name = $nuked['name'];
        }
        
        echo '<script type="text/javascript" src="/modules/Wars/js/'.$language.'/validForm.js"></script>';
        
        if ($visiteur >= admin_mod("Wars")) {
            echo"<script type=\"text/javascript\">\n"
            ."<!--\n"
            ."\n"
            . "function delmatch(adversaire, id)\n"
            . "{\n"
            . "if (confirm('" . _DELETEMATCH . " '+adversaire+' ! " . _CONFIRM . "'))\n"
            . "{document.location.href = 'index.php?file=Wars&page=admin&op=del_war&war_id='+id;}\n"
            . "}\n"
            . "\n"
            . "// -->\n"
            . "</script>\n";

            echo "<div style=\"text-align: right;\"><a href=\"index.php?file=Wars&amp;page=admin&amp;op=match&amp;do=edit&amp;war_id=" . $war_id . "\"><img style=\"border: 0;\" src=\"images/edition.gif\" alt=\"\" title=\"" . _EDIT . "\" /></a>"
            . "&nbsp;<a href=\"javascript:delmatch('" . addslashes($adv_name) . "', '" . $war_id . "');\"><img style=\"border: 0;\" src=\"images/delete.gif\" alt=\"\" title=\"" . _DEL . "\" /></a>&nbsp;</div>";
        }
        
        // Display poll players
        if (in_array($user[2], $warplayers) && $visiteur>=1) {
          $query =  'SELECT `id`, `iduser`, `pseudo`, `warid`, `isvotemvp`, `isvotelvp`, `mvp_player`, `lvp_player` '.
                    'FROM '. $nuked['prefix']._fiche_poll .' '.
                    'WHERE `warid` = '. $war_id .' '.
                    'AND `pseudo` = \''. $user[2] . '\';';
          $result = mysql_query($query);
          if ($result && mysql_num_rows($result)<=1) {
            list($id_poll, $iduser_poll, $pseudo_poll, $warid_poll, $isvotemvp_poll, $isvotelvp_poll, $mvp_player_poll, $lvp_player_poll) = mysql_fetch_array($result);
            $display = '';
            if (!enumToBoolean($isvotemvp_poll) || !enumToBoolean($isvotelvp_poll)) {
              $action = 'addpoll';
              $display .= '<form method="post" action="index.php?file=Wars&amp;op=' . $action . '" onsubmit="return checkPollData();">'."\n";
              $display .= '<input type="hidden" name="id" value="'.$id_poll.'" />'.
                          '<input type="hidden" name="iduser" value="'.$user[0].'" />'.
                          '<input type="hidden" name="pseudo" value="'.$user[2].'" />'.
                          '<input type="hidden" name="warid" value="'.$war_id.'" />';
              $display .= '<br /><table style="margin-left: auto;margin-right: auto;text-align: left;background: ' . $bgcolor2 . ';" width="90%" border="0" cellpadding="3" cellspacing="3">'."\n".
                          '<tr><td style="background: ' . $bgcolor2 . ';border: 1px solid ' . $bgcolor3 . ';" align="center" colspan="2"><big><b>'._WARPLAYERSELECTION.'</b></big></td></tr>'."\n";
              if (!enumToBoolean($isvotemvp_poll)) {
                          $display .= '<tr style="background: ' . $bgcolor1 . ';"><td style="border: 1px dashed ' . $bgcolor3 . ';"><b>' . _MVP . '</b> : '.
                            '<select name="mvp_player" id="mvp_player">'.
                              '<option value="">' . _NONE . '</option>'."\n";
                              foreach ($warplayers as $nick) {
                                if ($nick == $user[2] || empty($nick)) {
                                  continue;
                                }
                                $display .= '<option value="'. $nick .'">'. $nick .'</option>'."\n";
                              }
                $display .= '</select>'.
                          '</td></tr>'."\n";
              }
              if (!enumToBoolean($isvotelvp_poll)) {
                          $display .= '<tr style="background: ' . $bgcolor1 . ';"><td style="border: 1px dashed ' . $bgcolor3 . ';"><b>' . _LVP . '</b> : '.
                            '<select name="lvp_player" id="lvp_player">'.
                              '<option value="">' . _NONE . '</option>'."\n";
                              foreach ($warplayers as $nick) {
                                if ($nick == $user[2] || empty($nick)) {
                                  continue;
                                }
                                $display .= '<option value="'. $nick .'">'. $nick .'</option>'."\n";
                              }
                $display .= '</select>'.
                          '</td></tr>'."\n";
              }
              $display .= '<tr align="center"><td><input type="submit" value="'._SEND.'" name="sendpoll"/></td></tr>'.
                          '</table>'."\n";
              $display .= '</form>';
            }
            echo $display;
          }
        }
        //

        echo "<br /><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";\" width=\"90%\" border=\"0\" cellpadding=\"3\" cellspacing=\"3\">\n"
	. "<tr><td style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" align=\"center\" colspan=\"2\"><big><b>" . $team_name . "</b> " . _VS . " <b>" . $adv_name . "</b></big></td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _OPPONENT . "</b> :&nbsp;";

        if ($adv_url != "") {
            echo "<a href=\"" . $adv_url . "\" onclick=\"window.open(this.href); return false;\">" . $adv_name . "</a>";
        } 
        else {
            echo $adv_name;
        } 

        echo "&nbsp;<img src=\"images/flags/" . $pays_adv . "\" alt=\"\" title=\"" . $pays . "\" /></td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _DATE . "</b> : " . $date . "</td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _TYPE . "</b> : " . $type . "</td></tr>\n"
	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _STYLE . "</b> : " . $style . "</td></tr>\n"




	. "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _MAPS . "</b> : " . $map_1;



        if ($map_2 != "")
        {
            echo ", " . $map_2;
        } 

        if ($map_3 != "")
        {
            echo ", " . $map_3;
        } 

        echo "</td></tr><tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><b>" . _RESULT . "</b> :";

        if ($score_team < $score_adv)
        {
            echo "&nbsp;<span style=\"color: #990000;\"><b>" . $score_team . "</b></span> - <span style=\"color: #009900;\"><b>" . $score_adv . "</b></span></td></tr>\n";
        } 
        else if ($score_team > $score_adv)
        {
            echo "&nbsp;<span style=\"color: #009900;\"><b>" . $score_team . "</b></span> - <span style=\"color: #990000;\"><b>" . $score_adv . "</b></span></td></tr>\n";
        } 
        else
        {
            echo "&nbsp;<b>" . $score_team . " - " . $score_adv . "</b></td></tr>\n";
        } 
        
///// Display MVP & LVP
  $mvp_player = (!empty($mvp_player)) ? '<a href="index.php?file=Fiche&op=fiche&autor='.$mvp_player.'">'.$mvp_player.'</a>' : $mvp_player;
  $lvp_player = (!empty($lvp_player)) ? '<a href="index.php?file=Fiche&op=fiche&autor='.$lvp_player.'">'.$lvp_player.'</a>' : $lvp_player;
  
  echo '<tr style="background: '. $bgcolor1 .';">'.
          '<td style="border: 1px dashed '. $bgcolor3 .';"><b>' . _MVP . '</b> : ' . $mvp_player.
          '</td>'.
       '</tr>';
  echo '<tr style="background: '. $bgcolor1 .';">'.
          '<td style="border: 1px dashed '. $bgcolor3 .';"><b>' . _LVP . '</b> : ' . $lvp_player.
          '</td>'.
       '</tr>';         
/////

        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";

        include ("modules/Comment/index.php");
        com_index("match", $war_id);

/////Debut Modification Score Player/////
        $query = 'SELECT `nb_players` FROM '. $nuked['prefix']._fiche_admin .';'; 
        $result = mysql_query($query);
        list($nb_players) = mysql_fetch_array($result);
		   
        echo "</td></tr><tr style=\"background: " . $bgcolor2 . ";\"><td>&nbsp;</td></tr>\n";
        echo "<tr style=\"background: " . $bgcolor2 . ";\"><th colspan=\"3\" align=\"center\" style=\"border: 1px solid " . $bgcolor3 . ";\">"._PLAYERSSCORES."</th></tr>\n";

        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><b>Joueur(s) :</b></td><td width=\"25%\"><b>Kill(s) :</b></td><td width=\"25%\"><b>Died(s) :</b></td></tr></table></td></tr>";


      if (!empty($player1)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player1\">$player1</a></td><td width=\"25%\">$player1kill</td><td width=\"25%\">$player1kia</td></tr></table></td></tr>";
      }

      if (!empty($player2)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player2\">$player2</a></td><td width=\"25%\">$player2kill</td><td width=\"25%\">$player2kia</td></tr></table></td></tr>";
      }

      if (!empty($player3)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player3\">$player3</a></td><td width=\"25%\">$player3kill</td><td width=\"25%\">$player3kia</td></tr></table></td></tr>";
      }

      if (!empty($player4)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player4\">$player4</a></td><td width=\"25%\">$player4kill</td><td width=\"25%\">$player4kia</td></tr></table></td></tr>";
      } 
      
      if (!empty($player5)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player5\">$player5</a></td><td width=\"25%\">$player5kill</td><td width=\"25%\">$player5kia</td></tr></table></td></tr>";
      }
 
      if (!empty($player6)) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player6\">$player6</a></td><td width=\"25%\">$player6kill</td><td width=\"25%\">$player6kia</td></tr></table></td></tr>";
      }

		  if (!empty($player7) && intval($nb_players)>6) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player7\">$player7</a></td><td width=\"25%\">$player7kill</td><td width=\"25%\">$player7kia</td></tr></table></td></tr>";
      }
		  
      if (!empty($player8) && intval($nb_players)>7) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player8\">$player8</a></td><td width=\"25%\">$player8kill</td><td width=\"25%\">$player8kia</td></tr></table></td></tr>";
      }
      
		  if (!empty($player9) && intval($nb_players)>8) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player9\">$player9</a></td><td width=\"25%\">$player9kill</td><td width=\"25%\">$player9kia</td></tr></table></td></tr>";
      }
        
		  if (!empty($player10) && intval($nb_players)>9) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player10\">$player10</a></td><td width=\"25%\">$player10kill</td><td width=\"25%\">$player10kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player11) && intval($nb_players)>10) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player11\">$player11</a></td><td width=\"25%\">$player11kill</td><td width=\"25%\">$player11kia</td></tr></table></td></tr>";
      }
        
			if (!empty($player12) && intval($nb_players)>11) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player12\">$player12</a></td><td width=\"25%\">$player12kill</td><td width=\"25%\">$player12kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player13) && intval($nb_players)>12) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player13\">$player13</a></td><td width=\"25%\">$player13kill</td><td width=\"25%\">$player13kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player14) && intval($nb_players)>13) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player14\">$player14</a></td><td width=\"25%\">$player14kill</td><td width=\"25%\">$player14kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player15) && intval($nb_players)>14) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player15\">$player15</a></td><td width=\"25%\">$player15kill</td><td width=\"25%\">$player15kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player16) && intval($nb_players)>15) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player16\">$player16</a></td><td width=\"25%\">$player16kill</td><td width=\"25%\">$player16kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player17) && intval($nb_players)>16) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player17\">$player17</a></td><td width=\"25%\">$player17kill</td><td width=\"25%\">$player17kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player18) && intval($nb_players)>17) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player18\">$player18</a></td><td width=\"25%\">$player18kill</td><td width=\"25%\">$player18kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player19) && intval($nb_players)>18) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player19\">$player19</a></td><td width=\"25%\">$player19kill</td><td width=\"25%\">$player19kia</td></tr></table></td></tr>";
      }
      
      if (!empty($player20) && intval($nb_players)>19) {
        echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\"><table width=\"100%\"><tr><td width=\"50%\"><a href=\"index.php?file=Fiche&op=fiche&autor=$player20\">$player20</a></td><td width=\"25%\">$player20kill</td><td width=\"25%\">$player20kia</td></tr></table></td></tr>";
      }
      
      echo "</td></tr><tr style=\"background: " . $bgcolor2 . ";\"><td>&nbsp;</td></tr>\n";
      
      mysql_free_result($result);
/////Fin Modification Score Player/////



        if ($report != "")
        {
            $report = BBcode($report);
            echo "<tr><td style=\"background: " . $bgcolor2 . ";border: 1px dashed " . $bgcolor3 . ";\"><b>" . _REPORTBY . " <a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($auteur) . "\">" . $auteur . "</a> : </b></td></tr>\n"
            . "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">" . $report;
     
            if ($url_league != "")
            {
                echo "<br /><br /><a href=\"" . $url_league . "\" onclick=\"window.open(this.href); return false;\"><i>" . _OFFICIALREPORT . "</i></a>";
            } 

            echo "</td></tr><tr style=\"background: " . $bgcolor2 . ";\"><td>&nbsp;</td></tr>\n";
	}

        $sql_screen = mysql_query("SELECT url FROM " . JOIN_FILES_TABLE . " WHERE module = 'Wars' AND type = 'screen' AND im_id = '" . $war_id . "'");
        $nb_screen = mysql_num_rows($sql_screen);

        if ($nb_screen > 0)
        {
            echo "<tr style=\"background: " . $bgcolor1 . ";\"><td style=\"border: 1px dashed " . $bgcolor3 . ";\">";

            while (list($url) = mysql_fetch_array($sql_screen))
            {
                echo " <a href=\"#\" onclick=\"javascript:window.open('" . $url . "','screen','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=800,height=600,top=30,left=0');return(false)\">"
                . "<img style=\"border: 1px solid #000000;\" src=\"" . $url . "\" width=\"150\" alt=\"\" /></a>";
            } 
            echo "</td></tr><tr style=\"background: " . $bgcolor2 . ";\"><td>&nbsp;</td></tr>\n";
        } 

        $sql_demo = mysql_query("SELECT url FROM " . JOIN_FILES_TABLE . " WHERE module = 'Wars' AND type = 'demo' AND im_id = '" . $war_id . "'");
        $nb_demo = mysql_num_rows($sql_demo);

        if ($nb_demo > 0)
        {
            $l = 1;
            echo "<tr style=\"background: " . $bgcolor2 . ";\"><td><table align=\"center\">";

            while (list($url) = mysql_fetch_array($sql_demo))
            {
                if ($nb_demo > 1)
                {
                    $demos = $l . "/" . $nb_demo;
                } 
                else
                {
                    $demos = "";
                } 
                $l++;
                echo "<tr><td><img src=\"modules/Wars/images/demo.gif\" alt=\"\" /></td><td><a href=\"" . $url . "\" onclick=\"window.open(this.href); return false;\">" . _DOWNLOADDEMO . " " . $demos . "</a></td></tr>\n";
            } 
            echo "</table></td></tr>\n";
        } 
        echo "</table><br />\n";

        closetable();
    } 

    switch ($op)
    {
        case"index":
            index();
            break;

        case"detail":
            detail($war_id);
            break;
        
        case 'addpoll':
            addpoll($id, $iduser, $pseudo, $warid, $mvp_player, $lvp_player);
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
