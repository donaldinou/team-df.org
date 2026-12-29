<?php 
// -------------------------------------------------------------------------//
// Module Fiche cr�� par St3f pour All-Zone.eu     //
// http://www.all-zone.eu                                              //
// Contact: stef@all-zone.eu or donald_duck@team-df.org                     //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

/**
 * @author : Corrected by Donald_Duck of [*DF*] team
 * @version 1.8.3
 * @description : See a ranking page
 * @todo : pagination pour le classement des joueurs
 *         pagination for rankings page
 */

if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $nuked, $language, $user;
translate("modules/Fiche/lang/" . $language . ".lang.php");

include_once(dirname(__FILE__).'/globals.php');

if (!$user) {
    $visiteur = 0;
} else {
    $visiteur = $user[1];
} 
$ModName = basename(dirname(__FILE__));
$level_access = nivo_mod($ModName);

if ($visiteur >= $level_access && $level_access > -1)
{
  function fiche($autor)
  {
  
      global $user, $nuked, $bgcolor1, $bgcolor2, $bgcolor3, $autor, $language;
  		
  		$autor = addslashes($autor);
  		calcul_mvp_lvp();
      calcul_stats($autor);
      
      $query =  'SELECT pseudo, nom, prenom, email, age, sexe, country, date, avatar, com, esl '.
                'FROM '. $nuked['prefix']._fiche_users .' '.
                'WHERE pseudo = \''. $autor .'\';';
      $result = mysql_query($query);
      
      list($pseudo, $nom, $prenom, $email, $birthday, $sexe, $pays, $date, $avatar, $com, $esl) = mysql_fetch_array($result);
      $date = strftime("%x", $date);
  
  //Menu
  		
  		if ($autor == null)
  		{
  	     redirect("index.php?file=Fiche&op=index",0);
  		}
  		
  		else
  		{
  
          echo "<div style=\"text-align: center;\"><br /><big><b>" . _FICHEMEMBRE . "</b></big><br /><br />\n"
  	. _INFO . "<b> | ";

	$query = mysql_query("SELECT esl_activ FROM $nuked[prefix]"._fiche_admin." ");
      list($esl_activ) = mysql_fetch_array($query);
	mysql_free_result($query);

  	if($esl_activ == oui)
  	{
  	if ($esl == Oui)
  	{
  	echo "<a href=\"index.php?file=Fiche&amp;op=esl&amp;membre=" . urlencode($autor) . "\">" . _ESL . "</a> | ";
  	}
  	}
  	echo "<a href=\"index.php?file=Fiche&amp;op=index\">" . _TEAM . "</a>";
  	echo " | <a href=\"index.php?file=Fiche&amp;op=rankstats\">" . _SHORTRANKSTATS . "</a>";
  	if ($user[2] == $autor)
  	{
  	echo " | <a href=\"index.php?file=Fiche&amp;op=admin&amp;edit=" . urlencode($autor) . "\">" . _EDITE . "</a></b></div><br />\n";
  	}
  
  //Fin du menu
  
          if ($email != "")
          {
              $email = $email;
          } 
          else
          {
              $email = "N/A";
          } 
  		if ($birthday != "")
              {
                  list ($jour, $mois, $an) = split ('[/]', $birthday);
                  $age = date("Y") - $an;
                  if (date("m") < $mois)
                  {
                      $age = $age-1;
                  } 
                  if (date("d") < $jour && date("m") == $mois)
                  {
                      $age = $age - 1;
                  } 
              } 
  //D�but des statistiques
          echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"75%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td colspan=\"2\" align=\"center\"><b>" . _ACCOUNT . "</b></td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td><table style=\"background: ". $bgcolor2 . "\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>&nbsp;<b>" . _NICK . " :</b> " . $pseudo . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>&nbsp;<b>" . _NOM . " :</b> " . $nom . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>&nbsp;<b>" . _PRENOM . " :</b> " . $prenom . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>&nbsp;<b>" . _MAIL . " :</b> " . $email . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>&nbsp;<b>" . _AGE . " : </b> " . $age . "</td></tr></td>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>&nbsp;<b>" . _SEXE . " : </b> " . $sexe . "</td></tr></td>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>&nbsp;<b>" . _PAYS . " : </b> " . $pays . "</td></tr></td>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>&nbsp;<b>" . _DATEUSER . " : </b> " . $date . "</td></tr></table></td>\n"
  	. "<td align=\"center\">\n";
  
          if ($avatar != "")
          {
              echo "<img src=\"" . $avatar . "\" alt=\"\" />";
          } 
          else
          {
              echo "<img src=\"modules/Fiche/images/noavatar.gif\" alt=\"\" />";
          } 
  
          echo "</td></tr></table><br />\n"
  	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"75%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _COMPLAYER . "</b></td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>&nbsp;<b>" . $com . "</td></tr>\n";
  
  
          echo "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\">\n"
      . "</td></tr></table><br /><div style=\"text-align: center;\"><big>" . _YOURSTATS . "</big></div>\n"
  	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"75%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _INGAME . "</b></td><td align=\"center\"><b>" . _COUNT . "</b></td></tr>\n";
  
          $sql38 = mysql_query("SELECT `flags`, `kill`, `assists`, `dead`, `ratio`, `war_win`, `war_lost`, `war_draw`, `war_ratio` FROM $nuked[prefix]"._fiche_wars." WHERE `pseudo` = '" . $autor . "'");
          list($flags, $kill, $assists, $dead, $ratio, $war_win, $war_lost, $war_draw, $war_ratio) = mysql_fetch_array($sql38);
  		
  		$sql366 = mysql_query("SELECT `mode` FROM `$nuked[prefix]"._fiche_admin."`");
  	    list($mode) = mysql_fetch_array($sql366); 
  		
  //Pourcentage
      if ($kill + $dead == 0)
  	{
  	$pkill = 0;
  	$pdead = 0;
  	}
  	else
  	{
      $pkill = round(($kill / ($kill + $dead)) * 100, 2);
  	$pdead = round(($dead / ($kill + $dead)) * 100, 2);
  	}
      if ($war_win + $war_lost == 0)
      {
  	$pwar_win = 0;
  	$pwar_lost = 0;
      }	
  	else
  	{
  	$pwar_win = round(($war_win / ($war_win + $war_lost + $war_draw)) * 100, 2);
  	$pwar_lost = round(($war_lost / ($war_win + $war_lost + $war_draw)) * 100, 2);
  	}
  //Fin pourcentage 
  		
  	if ($mode == dm)
  	{
          echo "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _KILL . "</td><td align=\"center\">" . $kill . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _DEAD . "</td><td align=\"center\">" . $dead . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _RATIO . "</td><td align=\"center\">" . $ratio . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _INWAR . "</b></td><td align=\"center\"><b>" . _COUNT . "</b></td></tr>\n"
      . "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _WARWIN . "</td><td align=\"center\">" . $war_win . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _WARLOST . "</td><td align=\"center\">" . $war_lost . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _WARDRAW . "</td><td align=\"center\">" . $war_draw . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _WARRATIO . "</td><td align=\"center\">" . $war_ratio . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _PLAYER . "</b></td><td align=\"center\"><b>" . _POURCENTAGE . "</b></td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _PKILL . "</td><td align=\"center\">" . $pkill . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _PDEAD . "</td><td align=\"center\">" . $pdead . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _PWIN . "</td><td align=\"center\">" . $pwar_win . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _PLOST . "</td><td align=\"center\">" . $pwar_lost . "</td></tr>\n";
  	}
  	else
  	{
  	echo "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _FLAGS2 . "</td><td align=\"center\">" . $flags . "</td></tr>\n"
      . "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _KILL . "</td><td align=\"center\">" . $kill . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _ASSISTS . "</td><td align=\"center\">" . $assists . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _DEAD . "</td><td align=\"center\">" . $dead . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _RATIO . "</td><td align=\"center\">" . $ratio . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _INWAR . "</b></td><td align=\"center\"><b>" . _COUNT . "</b></td></tr>\n"
      . "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _WARWIN . "</td><td align=\"center\">" . $war_win . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _WARLOST . "</td><td align=\"center\">" . $war_lost . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _WARDRAW . "</td><td align=\"center\">" . $war_draw . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _WARRATIO . "</td><td align=\"center\">" . $war_ratio . "</td></tr>\n"
  		. "<tr style=\"background: ". $bgcolor3 . "\"><td align=\"center\"><b>" . _PLAYER . "</b></td><td align=\"center\"><b>" . _POURCENTAGE . "</b></td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _PKILL . "</td><td align=\"center\">" . $pkill . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _PDEAD . "</td><td align=\"center\">" . $pdead . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor1 . "\"><td>" . _PWIN . "</td><td align=\"center\">" . $pwar_win . "</td></tr>\n"
  	. "<tr style=\"background: ". $bgcolor2 . "\"><td>" . _PLOST . "</td><td align=\"center\">" . $pwar_lost . "</td></tr>\n";
  	}
  	   echo "</table><br /><div style=\"text-align: center;\"><big>" . _LASTWAR . "</big></div>\n"
  	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"75%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: ". $bgcolor3 . "\">\n"	
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _N . "</b></td>\n"
  	. "<td style=\"width: 50%;\" align=\"center\"><b>" . _ADVERS . "</b></td>\n"
  	. "<td style=\"width: 50%;\" align=\"center\"><b>" . _RESULT . "</b></td>\n"
  	. "<td style=\"width: 40%;\" align=\"center\"><b>" . _DATE . "</b></td></tr>\n";
  
          if ($war_win == 0 && $war_lost == 0 && $war_draw == 0)
          {
          echo "<tr><td align=\"center\" colspan=\"3\">" . _NOUSERMESS . "</td></tr>\n";
          } 
          else
          {
              $sql39 = mysql_query("SELECT `warid`, `adversaire`, `url_adv`, `score_team`, `score_adv`, `date_jour`, `date_mois`, `date_an` FROM `$nuked[prefix]"._match."` WHERE `player1`='" . $autor . "' or `player2`='" . $autor . "' or `player3`='" . $autor . "' or `player4`='" . $autor . "' or `player5`='" . $autor . "' or `player6`='" . $autor . "'or `player7`='" . $autor . "'or `player8`='" . $autor . "'or `player9`='" . $autor . "'or `player10`='" . $autor . "' ORDER BY date_an DESC, date_mois DESC, date_jour DESC LIMIT 0, 10");
              $j = 0;
              while (list($warid, $adversaire, $url_adv, $score_team, $score_adv, $jour, $mois, $an) = mysql_fetch_array($sql39))
              {
  				  $bg = $bgcolor1;
  				  if ($j != 0)
                  {
                  $bg = $bgcolor2;
                  $j = -1;
                  } 
                  $j++;		
  		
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
  						
          echo "<tr style=\"background: ". $bg . "\">\n"
      . "<td style=\"width: 10%;\" align=\"center\">" 
      . '<a href="index.php?file=Wars&op=detail&war_id='.$warid.'">'
      . $warid
      . '</a>' 
      . "</td>\n";
      if (!empty($url_adv)) {
        echo "<td style=\"width: 50%;\"align=\"center\"><a href=" . $url_adv . " target=\"_bank\">" . $adversaire . "</a></td>\n";
      }
      else {
        echo "<td style=\"width: 50%;\"align=\"center\">" . $adversaire . "</td>\n";
      }
      echo "<td style=\"background: " . $color . ";width: 15%;\" align=\"center\"><span style=\"color: #FFFFFF;\"><b>" . $score_team . "/" . $score_adv . "</b></span></td>\n";
  
  
  	    if ($language == "french")
          {
              $date = $jour . "/" . $mois . "/" . $an;
          } 
          else
          {
              $date = $mois . "/" . $jour. "/" . $an;
          } 
  		echo "<td style=\"width: 10%;\" align=\"center\">" . $date. "</td>\n";
  
              } 
  
          } 
  
       
               
          
  
          echo "</table><br />\n";
  //Fin des statistiques 
          //echo "<a  target=\"_blank\" href=\"http://www.all-zone.eu\"><p align=\"right\">Cr�e par All-Zone.eu</a>";
  		}
  		
      mysql_free_result($result);
  } 
  
  /**
   * Calcul individual stats
   */ 
  function calcul_stats($autor) {
    global $nuked, $user;
    $autor = addslashes($autor);
    
    if (!empty($autor)) {
      $query =  'SELECT pseudo, nom, prenom, email, age, sexe, country, date, avatar, com, esl '.
                'FROM '. $nuked['prefix']._fiche_users .' '.
                'WHERE pseudo = \''. $autor .'\';';
      $result = mysql_query($query);
      
      list($pseudo, $nom, $prenom, $email, $birthday, $sexe, $pays, $date, $avatar, $com, $esl) = mysql_fetch_array($result);
      
      // No pseudo but exist in the database?
      if (empty($pseudo)) {
        $query = 'SELECT id FROM '. $nuked['prefix']._users .' WHERE pseudo = \''.$autor.'\';';
        $result = mysql_query($query);
        if ($result && mysql_num_rows($result)==1) {
          list($id) = mysql_fetch_array($result);
          $query =  'SELECT detail.prenom, user.email, detail.age, detail.sexe, user.country, user.date, user.avatar '.
                    'FROM '. $nuked['prefix']._users .' AS user '.
                      'LEFT JOIN '. $nuked['prefix']._users_detail .' AS detail '.
                      'ON detail.user_id = user.id '.
                    'WHERE user.id = \''. $id .'\';';
          $result = mysql_query($query);
          list($_prenom, $_email, $_age, $_sexe, $_country, $_date, $_avatar) = mysql_fetch_array($result);
          $req = array( 0 => '`pseudo`, ', 1 => '\''.$autor.'\', ');
          $first = true;
          if (empty($prenom) && !empty($_prenom)) {
            $prenom = $_prenom;
            $req[0] .= '`prenom`';
            $req[1] .= '\''.$prenom.'\'';
            $first = false;
          }
          if (empty($email) && !empty($_email)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $email = $_email;
            $req[0] .= '`email`';
            $req[1] .= '\''.$email.'\'';
            $first = false;
          }
          if (empty($birthday) && !empty($_age)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $age = $_age;
            $req[0] .= '`age`';
            $req[1] .= '\''.$age.'\'';
            $first = false;
          }
          if (empty($sexe) && !empty($_sexe)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $sexe = $_sexe;
            $req[0] .= '`sexe`';
            $req[1] .= '\''.$sexe.'\'';
            $first = false;
          }
          if (empty($pays) && !empty($_country)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $pays = $_country;
            $req[0] .= '`country`';
            $req[1] .= '\''.$pays.'\'';
            $first = false;
          }
          if (empty($date) && !empty($_date)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $date = $_date;
            $req[0] .= '`date`';
            $req[1] .= '\''.$date.'\'';
            $first = false;
          }
          if (empty($avatar) && !empty($_avatar)) {
            if (!$first) { $req[0] .= ', ';$req[1] .= ', '; }
            $avatar = $_avatar;
            $req[0] .= '`avatar`';
            $req[1] .= '\''.$avatar.'\'';
          }
          if (!empty($req)) {
            $update = 'REPLACE INTO '. $nuked['prefix']._fiche_users .' ('.$req[0].') VALUES ('.$req[1].');';
            mysql_query($update);
            $update = 'REPLACE INTO '. $nuked['prefix']._fiche_wars .' (`pseudo`) VALUES (\''.$autor.'\');';
            mysql_query($update);
            $update = 'REPLACE INTO '. $nuked['prefix']._fiche_class .' (`pseudo`) VALUES (\''.$autor.'\');';
            mysql_query($update);
          }
          
          $query =  'SELECT pseudo, nom, prenom, email, age, sexe, country, date, avatar, com, esl '.
                'FROM '. $nuked['prefix']._fiche_users .' '.
                'WHERE pseudo = \''. $autor .'\';';
          $result = mysql_query($query);
          list($pseudo, $nom, $prenom, $email, $birthday, $sexe, $pays, $date, $avatar, $com, $esl) = mysql_fetch_array($result);
        }
        else {
          // no pseudo ou trop
          echo _PLAYERNOTINDATABASE;
        }
      }
      
      // selection of older statistiques
      $query =  'SELECT `flags`, `kill`, `assists`, `dead`, `ratio`, `war_win`, `war_lost`, `war_draw`, `war_ratio`, `count_mvp`, `count_lvp`, `point` '.
                'FROM '. $nuked['prefix']._fiche_wars .' '.
                'WHERE `pseudo` = \'' . $pseudo . '\';';
      $result = mysql_query($query);
      list($_flags, $_kill, $_assists, $_dead, $_ratio, $_war_win, $_war_lost, $_war_draw, $_war_ratio, $_count_mvp, $_count_lvp, $_point) = mysql_fetch_array($result);
      //
      
      // init point classement
      $points = 0;
      
      // starting calculate Players stats
      $allkill = 0;
      $alldead = 0;
      $allflags = 0;
      $allassists = 0;
      $win = 0;
      $lost = 0;
      $draw = 0;
      $count_mvp = 0;
      $count_lvp = 0;
      $selection = '';
      $where = '';
      $first = true;
      
      // loop for players stats selection
      for ($i=1; $i<21; $i++) {
        $selection = '`warid`, `player'.$i.'kill`, `player'.$i.'kia`, `flags'.$i.'`, `assists'.$i.'`, `mvp_player`, `lvp_player`,`score_team`, `score_adv` ';
        $where = '`player'.$i.'` = \''. $pseudo .'\' ';
        $query =  'SELECT '.$selection.' '.
                  'FROM '. $nuked['prefix']._match .' '.
                  'WHERE '. $where .' '.
                  'GROUP BY `warid` ORDER BY `warid` ASC;';
        $result = mysql_query($query);
        while ($line = mysql_fetch_array($result)) {
          list($warid, $kill, $dead, $flags, $assists, $mvp_player, $lvp_player, $score_team, $score_adv) = $line;
          $allkill += $kill;
      		$alldead += $dead;
      		$allflags += $flags;
      		$allassists += $assists;
      	  
      	  if ($mvp_player == $pseudo && !empty($mvp_player)) {
            $count_mvp++;
            $points += 10;
          }
          if ($lvp_player == $pseudo && !empty($lvp_player)) {
            $count_lvp++;
            $points -= 20;
          }
      	  
          if ($score_team>$score_adv) {
            if (empty($dead)) { $dead = 1; }
            $ratio = $kill/$dead;
            if ($ratio > 1.5) {
              $points += 5;
            }
            else if ($ratio > 1.2 && $ratio <= 1.5) {
              $points += 3;
            }
            else if ($ratio > 1.02 && $ratio <= 1.2) {
              $points += 1;
            }
            else if ($ratio > 0.98 && $ratio <= 1.02) {
              $points -= 1;
            }
            else if ($ratio > 0.75 && $ratio <= 0.98) {
              $points -= 5;
            }
            else if ($ratio > 0.5 && $ratio <= 0.75) {
              $points -= 7;
            }
            else {
              $points -= 10;
            }
            $points += 3;
            $win++;
          }
          else if ($score_team<$score_adv) {
            if ($dead == 0) { $dead = 1; }
            $ratio = $kill/$dead;
            if ($ratio > 1.5) {
              $points += 10;
            }
            else if ($ratio > 1.2 && $ratio <= 1.5) {
              $points += 7;
            }
            else if ($ratio > 1.02 && $ratio <= 1.2) {
              $points += 5;
            }
            else if ($ratio > 0.98 && $ratio <= 1.02) {
              $points += 3;
            }
            else if ($ratio > 0.75 && $ratio <= 0.98) {
              $points += 0;
            }
            else if ($ratio > 0.5 && $ratio <= 0.75) {
              $points -= 3;
            }
            else {
              $points -= 5;
            }
            $points += 0;
            $lost++;
          }
          else {
            if ($dead == 0) { $dead = 1; }
            $ratio = $kill/$dead;
            if ($ratio > 1.5) {
              $points += 7;
            }
            else if ($ratio > 1.2 && $ratio <= 1.5) {
              $points += 5;
            }
            else if ($ratio > 1.02 && $ratio <= 1.2) {
              $points += 3;
            }
            else if ($ratio > 0.98 && $ratio <= 1.02) {
              $points += 1;
            }
            else if ($ratio > 0.75 && $ratio <= 0.98) {
              $points -= 3;
            }
            else if ($ratio > 0.5 && $ratio <= 0.75) {
              $points -= 5;
            }
            else {
              $points -= 7;
            }
            $points += 1;
            $draw++;
          }
        }
      }
      
      // Treatment
      if ($alldead == 0) {
      $allratio = round($allkill, 2);
  	  }
      else {
      $allratio = round(($allkill/ $alldead), 2);
  	  }
  	  if ($lost == 0) {
      $war_ratio = ($win != 0) ? round($win, 2) : 0;
  	  }
  	  else {
      $war_ratio = round(($win / $lost), 2);
  	  }
  	  
  	  $affine_war_ratio = (!empty($lost)) ? $win/$lost : $win;
  	  if (empty($lost) && empty($win) && !empty($draw)) {
        $affine_war_ratio = 1;
      }
      $affine_allratio = (!empty($alldead)) ? $allkill/$alldead : $allkill;
  		
  	  if ($affine_war_ratio >= 1.02) {
        $points += 6;  
      }
      else if ($affine_war_ratio <= 0.98) {
        $points += 0;
      }
      else {
        $points += 3;
      }
      
      if ($affine_allratio > 1.5) {
        $points += 10;  
      }
      else if ($affine_allratio <= 1.5 && $affine_allratio > 1.2) {
        $points += 7;
      }
      else if ($affine_allratio <= 1.2 && $affine_allratio > 1.02) {
        $points += 5;
      }
      else if ($affine_allratio <= 1.02 && $affine_allratio > 0.98) {
        $points += 3;
      }
      else if ($affine_allratio <= 0.98 && $affine_allratio > 0.75) {
        $points += 1;
      }
      else if ($affine_allratio <= 0.75 && $affine_allratio > 0.5) {
        $points -= 1;
      }
      else {
        $points -= 3;
      }
  		
      $req = ' ';
      if ($allflags != $_flags) {
        $req .= '`flags` = \''.$allflags.'\' ';
        $first = false;
      }
      if ($allkill != $_kill) {
        if (!$first) { $req .= ', '; }
        $req .= '`kill` = \''.$allkill.'\' ';
        $first = false;
      }
      if ($allassists != $_assists) {
        if (!$first) { $req .= ', '; }
        $req .= '`assists` = \''.$allflags.'\' ';
        $first = false;
      }
      if ($alldead != $_dead) {
        if (!$first) { $req .= ', '; }
        $req .= '`dead` = \''.$alldead.'\' ';
        $first = false;
      }
      if ($allratio != $_ratio) {
        if (!$first) { $req .= ', '; }
        $req .= '`ratio` = \''.$allratio.'\' ';
        $first = false;
      }
      if ($_war_win != $win) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`war_win` = \''. $win . '\' ';
  		  $first = false;
  		}
  		if ($_war_lost != $lost) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`war_lost` = \''. $lost . '\' ';
  		  $first = false;
      }
      if ($_war_draw != $draw) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`war_draw` = \''. $draw . '\' ';
  		  $first = false;
      }
  		if ($_war_ratio != $war_ratio) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`war_ratio` = \''. $war_ratio . '\' ';
        $first = false;
      }
      if ($_count_mvp != $count_mvp) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`count_mvp` = \''. $count_mvp . '\' ';
        $first = false;
      }
      if ($_count_lvp != $count_lvp) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`count_lvp` = \''. $count_lvp . '\' ';
        $first = false;
      }
      //
      
      $query = 'SELECT count(*) FROM '. $nuked['prefix']._fiche_wars .';';
      $result = mysql_query($query);
      list($count_players) = mysql_fetch_array($result);
      $count_players -= 4; // we delete the 1st, 2nd, 3th and last player.
      $q1 = ($count_players*25/100)+4; // 1st 25%
      $q2 = ($count_players*50/100)+4; // 50% next
      $query = 'SELECT count(*) FROM '. $nuked['prefix']._fiche_wars .' WHERE `kill`/`dead` > '.$allratio.';';
      $result = mysql_query($query);
      list($rank) = mysql_fetch_array($result);
      $rank++;
      if ($rank == 1) {
        $points += 20;
      }
      else if ($rank == 2) {
        $points += 15;
      }
      else if ($rank == 3) {
        $points += 12;
      }
      else if ($rank == $count_players) {
        $points += 0;
      }
      else if ($rank <= $q1) { // 1st 25%
        $points += 7;
      }
      else if ($rank <= $q2) { // 50% next
        $points += 4;
      }
      else { // last 25%
        $points += 1;
      }
      if ($_point != $points) {
  		  if (!$first) { $req .= ', '; }
        $req .= '`point` = \''. $points . '\' ';
      }
      if (!empty($req)) {
		$update = 'UPDATE '. $nuked['prefix']._fiche_wars .' SET '.$req.' WHERE `pseudo` = \''. $pseudo . '\';';
        //if ($autor=='Donald_Duck') { echo $update;}
		mysql_query($update);
      }
      
      mysql_free_result($result);
    }
    else {
      echo 'ERROR!';
    }
  }
  
  /**
   * 
   */ 
  function calcul_allStats() {
    global $nuked;
    
    $query =  'SELECT DISTINCT pseudo '.
              'FROM '. $nuked['prefix']._users . ' '.
              "WHERE `team` <> '' OR `team2` <> '' OR `team3` <> '' OR `team4` <> '' OR `team5` <> '' OR `team6` <> '';"; 
    //$query = 'SELECT pseudo FROM '. $nuked['prefix']._fiche_wars .';';
    $result = mysql_query($query);
    if ($result) {
      while ($line = mysql_fetch_array($result)) {
        list($pseudonyme) = $line;
        calcul_stats($pseudonyme);
      }
      mysql_free_result($result);
      return true;
    }
    else {
      mysql_free_result($result);
      return false;
    }
  }
  
  /**
   *
   */
  function calcul_mvp_lvp() {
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
    
    $arrayOfWars = array();
    $query =  'SELECT DISTINCT `warid`, `mvp_player`, `lvp_player`'.
              'FROM '. $nuked['prefix']._match .';';
    $result = mysql_query($query);
    if ($result) {
      while($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
        $arrayOfWars[$line['warid']]['mvp_player'] = $line['mvp_player'];
        $arrayOfWars[$line['warid']]['lvp_player'] = $line['lvp_player'];
      }
      mysql_free_result($result);
    }
    
    $query =  'SELECT DISTINCT '. $select .' '.
              'FROM '. $nuked['prefix']._match .';';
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
      
      if (is_array($mvp_players) && sizeof($mvp_players)>0) {
        foreach($mvp_players as $idwar => $player) {
          foreach ($player as $nameplayer => $count_vote) {
            if ($nameplayer == 'count_player') {
              continue;
            }
            if ($count_vote > ($player['count_player']/2)) {
              if (isset($arrayOfWars[$idwar]) && $arrayOfWars[$idwar]['mvp_player'] != $nameplayer) {
                $query =  'UPDATE '. $nuked['prefix']._match .' '.
                          'SET `mvp_player` = \''. $nameplayer .'\' '.
                          'WHERE `warid` = '.$idwar.';';
                mysql_query($query);
                break;
              }
            }
          }
        }
      }
      
      if (is_array($lvp_players) && sizeof($lvp_players)>0) {
        foreach($lvp_players as $idwar => $player) {
          foreach ($player as $nameplayer => $count_vote) {
            if ($nameplayer == 'count_player') {
              continue;
            }
            if ($count_vote > ($player['count_player']/2)) {
              if (isset($arrayOfWars[$idwar]) && $arrayOfWars[$idwar]['mvp_player'] != $nameplayer) {
                $query =  'UPDATE '. $nuked['prefix']._match .' '.
                          'SET `lvp_player` = \''. $nameplayer .'\' '.
                          'WHERE `warid` = '.$idwar.';';
                mysql_query($query);
                break;
              }
            }
          }
        }
      }
    }
  }     
  
  /**
   * Add by donald
   */ 
  function rankstats($filter='kill', $order=0) {
    global $nuked, $user, $autor, $bgcolor1, $bgcolor2, $bgcolor3, $tableOfFilter, $tableOfOrder, $tableOfContent;
    // TODO put in database
    global $drawFilter;
    
    calcul_mvp_lvp();
    $isup = calcul_allStats();
    
    // Variables treatment
    if (!isset($tableOfOrder[$order])) {
      switch($filter) {
        case 'pseudo':
          $order = 1;
          break; 
        case 'kill':
          $order = 0;
          break; 
        case 'assists':
          $order = 0;
          break;
        case 'dead':
          $order = 1;
          break;
        case 'ratio':
          $order = 0;
          break;
        case 'war_win':
          $order = 0;
          break;
        case 'war_lost':
          $order = 1;
          break;
        case 'war_ratio':
          $order = 0;
          break;
        case 'percent_ratio':
          $order = 0;
          break;
        case 'percent_war':
          $order = 0;
          break;
        case 'flags':
          $order = 0;
          break;
        case 'count_war':
          $order = 0;
          break;
        case 'war_draw':
          $order = 0;
          break;
        case 'point':
          $order = 0;
          break;
        case 'count_mvp':
          $order = 0;
          break;
        case 'count_lvp':
          $order = 0;
          break;
        default:
          $order = 0;
          break;
      }
    }
    $style          = array(
                            'background-color'  => $bgcolor2,
                            'border'            => '1px solid '.$bgcolor3,
                      );
    //
    
    // Display
    if ($user) {
      $query =  'SELECT `nb_players`, `mode`, `esl_activ`, `datastodisplay`, `affine`, `filter` '.
                'FROM '. $nuked['prefix']._fiche_admin .'; ';
      $result = mysql_query($query);
      list($nb_players, $mode, $esl_activ, $datastodisplay, $affine, $filterbdd) = mysql_fetch_array($result);
      if (empty($filter)) {
        $filter = $filterbdd;
      }
      else if (!in_array($filter, $tableOfFilter)) {
        $filter = $tableOfFilter[1];
      }
      $datastodisplay = unserialize($datastodisplay);
      if (!in_array($filter, $datastodisplay)) {
        $filter = $datastodisplay[0];
      }
      $datastodisplay_cote = $datastodisplay;
      
      //prepare query operation
      if (in_array('ratio', $datastodisplay) && $affine == 'true') {
        $datastodisplay_cote[array_search('ratio', $datastodisplay)] = '`kill`/`dead` as ratio';
      }
      if (in_array('war_ratio', $datastodisplay) && $affine == 'true') {
        $datastodisplay_cote[array_search('war_ratio', $datastodisplay)] = '`war_win`/`war_lost` as war_ratio';
      }
      if (in_array('percent_ratio', $datastodisplay)) {
        $datastodisplay_cote[array_search('percent_ratio', $datastodisplay)] =  '`kill`*100/(`kill`+`dead`) as percent_ratio';
      }
      if (in_array('percent_war', $datastodisplay)) {
        $datastodisplay_cote[array_search('percent_war', $datastodisplay)] =  '`war_win`*100/(`war_win`+`war_lost`) as percent_war';
      }
      if (in_array('count_war', $datastodisplay)) {
        $datastodisplay_cote[array_search('count_war', $datastodisplay)] =  '`war_win`+`war_lost`+`war_draw` as count_war';
      }
      //
      
      foreach ($datastodisplay_cote as $key => $value) {
        if ($value[0] != '`') {
          $datastodisplay_cote[$key] = '`'.$value.'`';
        }
      }
      $datasSelect = implode(',', $datastodisplay_cote);
      $query =  'SELECT '. $datasSelect .' '.
                'FROM '. $nuked['prefix']._fiche_wars .' '.
                'WHERE `kill`>0 '.
                'AND `dead`>0 '.
                'ORDER BY `'. $filter .'` '.$tableOfOrder[$order].', '.
                	'`'. $drawFilter .'` '.$tableOfOrder[$order].';';
      $result = mysql_query($query);
      if ($result) {
        // to construct the table headers
        $tableOfContent[0]['order'] = ($filter == $tableOfFilter[0]) ? $order+1 : $order;
        $tableOfContent[0]['display'] = (in_array('pseudo', $datastodisplay)) ? true : false;
        $tableOfContent[1]['order'] = ($filter == $tableOfFilter[1]) ? $order+1 : $order;
        $tableOfContent[1]['display'] = (in_array('kill', $datastodisplay)) ? true : false;
        $tableOfContent[2]['order'] = ($filter == $tableOfFilter[3]) ? $order+1 : $order;
        $tableOfContent[2]['display'] = (in_array('dead', $datastodisplay)) ? true : false;
        $tableOfContent[3]['order'] = ($filter == $tableOfFilter[4]) ? $order+1 : $order;
        $tableOfContent[3]['display'] = (in_array('ratio', $datastodisplay)) ? true : false;
        $tableOfContent[4]['order'] = ($filter == $tableOfFilter[8]) ? $order+1 : $order;
        $tableOfContent[4]['display'] = (in_array('percent_ratio', $datastodisplay)) ? true : false;
        $tableOfContent[5]['order'] = ($filter == $tableOfFilter[5]) ? $order+1 : $order;
        $tableOfContent[5]['display'] = (in_array('war_win', $datastodisplay)) ? true : false;
        $tableOfContent[6]['order'] = ($filter == $tableOfFilter[6]) ? $order+1 : $order;
        $tableOfContent[6]['display'] = (in_array('war_lost', $datastodisplay)) ? true : false;
        $tableOfContent[7]['order'] = ($filter == $tableOfFilter[7]) ? $order+1 : $order;
        $tableOfContent[7]['display'] = (in_array('war_ratio', $datastodisplay)) ? true : false;
        $tableOfContent[8]['order'] = ($filter == $tableOfFilter[9]) ? $order+1 : $order;
        $tableOfContent[8]['display'] = (in_array('percent_war', $datastodisplay)) ? true : false;
        $tableOfContent[9]['order'] = ($filter == $tableOfFilter[11]) ? $order+1 : $order;
        $tableOfContent[9]['display'] = (in_array('count_war', $datastodisplay)) ? true : false;
        $tableOfContent[10]['order'] = ($filter == $tableOfFilter[12]) ? $order+1 : $order;
        $tableOfContent[10]['display'] = (in_array('war_draw', $datastodisplay)) ? true : false;+
        $tableOfContent[11]['order'] = ($filter == $tableOfFilter[13]) ? $order+1 : $order;
        $tableOfContent[11]['display'] = (in_array('point', $datastodisplay)) ? true : false;
        $tableOfContent[12]['order'] = ($filter == $tableOfFilter[14]) ? $order+1 : $order;
        $tableOfContent[12]['display'] = (in_array('count_mvp', $datastodisplay)) ? true : false;
        $tableOfContent[13]['order'] = ($filter == $tableOfFilter[15]) ? $order+1 : $order;
        $tableOfContent[13]['display'] = (in_array('count_lvp', $datastodisplay)) ? true : false;
        if ($mode != 'dm') {
          $arrayOfFlags['order'] = ($filter == $tableOfFilter[10]) ? $order+1 : $order;
          $arrayOfFlags['display'] = (in_array('flags', $datastodisplay)) ? true : false;
          $arrayOfAssists['order'] = ($filter == $tableOfFilter[2]) ? $order+1 : $order;
          $arrayOfAssists['display'] = (in_array('assists', $datastodisplay)) ? true : false;
          array_push($tableOfContent, $arrayOfFlags, $arrayOfAssists);
        }
        uasort($tableOfContent, 'sortContent');
        
        echo  '<table style="';
          foreach ($style as $key => $value) { echo $key.': '.$value.';'; }
        echo  '" width="100%" cellpadding="2" cellspacing="1">'.
              '<caption><small><a href="index.php?file=Fiche">'._FICHEMEMBRE.'</a></small> | <b>'._RANKSTATS.'</b><br/><br/></caption>'.
                '<tr align="center" style="background-color:'.$bgcolor3.'">'.
                  '<th align="left">&nbsp;</th>';
                  foreach ($tableOfContent as $key => $content) {
                    if ($content['display']) {
                      if ($filter == $content['filter']) {
                        $content['suffix'] = (!$order) ? ' v' : ' ^';
                      }
                      echo '<th align="'.$content['align'].'"><a href="index.php?file=Fiche&op=rankstats&filter='.$content['filter'].'&order='.$content['order'].'">'.$content['prefix'].$content['name'].$content['suffix'].'</a></th>';
                    }
                  }
                '</tr>';
        $i = mysql_num_rows($result);
        $rank = 1;
        while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
          $bgcolor = $bgcolor1;
          if ($rank%2) {
            $bgcolor = $bgcolor2;
          }
          
          if (isset($line['kill'])) { $line['kill'] = number_format($line['kill'], 0, ',', ' '); }
          if (isset($line['dead'])) { $line['dead'] = number_format($line['dead'], 0, ',', ' '); }
          if ($affine == 'true') {
            if (!isset($line['ratio'])) { 
              $line['ratio'] = (empty($line['dead'])) ? $line['dead'] : 0;
            }
            $line['ratio'] = number_format($line['ratio'], 2, ',', ' ');
            if (!isset($line['war_ratio'])) {
              $line['war_ratio'] = (empty($line['war_lost'])) ? $line['war_win'] : 0;
              if (empty($line['war_lost']) && empty($line['war_win']) && !empty($line['war_draw'])) {
                $line['war_ratio'] = 1;
              }
            }
            $line['war_ratio'] = number_format($line['war_ratio'], 2, ',', ' ');
          }
          if (isset($line['percent_ratio'])) { $line['percent_ratio'] = number_format($line['percent_ratio'], 2, ',', ' '); }
          if (!isset($line['percent_war'])) { 
            $line['percent_war'] = (empty($line['war_lost']) && !empty($line['war_win'])) ? 100 : 0;
          }
          $line['percent_war'] = number_format($line['percent_war'], 2, ',', ' ');
            
          echo  '<tr style="background-color:'.$bgcolor.';">'.
                  '<td>'.$rank++.'</td>';
                  foreach ($tableOfContent as $key => $content) {
                    if ($content['display']) {
                      $ahref = '';
                      $ahref_end = '';
                      if ($content['filter'] == 'pseudo') {
                        $ahref = '<a href="index.php?file=Fiche&op=fiche&autor='.$line['pseudo'].'">';
                        $ahref_end = '</a>';
                      }
                      echo '<td align="'.$content['align'].'">'.$ahref.$line[$content['filter']].$ahref_end.'</td>';
                    }
                  }
                '</tr>';
        }
        echo '</table>';
        mysql_free_result($result);
      }
      else {
        echo _DATABASEERROR;
      }
    }
    else {
      echo _NOENTRANCE;
    }
    
    if (!$isup) {
      echo ''._STATSNOUPTODATE;
    }
    
    echo '<br><br/><center><a href="index.php?file=Admin"><b>['._BACK.']</b></a></center><br>' . "\n";
    
  }
  
  function esl($membre)
  {
      global $nuked, $user;
  	
  
  		
  		$membre = addslashes($membre);
  
      if ($user)
      {
          $sql40 = mysql_query("SELECT pseudo, id_esl, url1, url2, url3, url4, url5, url6, url7, url8, url9, url10 FROM $nuked[prefix]"._fiche_class." WHERE pseudo = '" . $membre . "'");
          list($pseudo, $id_esl, $url1, $url2, $url3, $url4, $url5, $url6, $url7, $url8, $url9, $url10) = mysql_fetch_array($sql40);
          $signature = stripslashes($signature);
  
          echo "<br /><div style=\"text-align: center;\"><big><b>" . _FICHEMEMBRE . "</b></big></div><br />\n"
  	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Fiche&amp;op=fiche&amp;autor=" . urlencode($membre) . "\">" . _INFO . "</a> |"
  	. "</b>" . _ESL . "<b> | "
  	. "<a href=\"index.php?file=Fiche&amp;op=index\">" . _TEAM . "</a>";
  	if ($user[2] == $membre)
  	{
  	echo " | <a href=\"index.php?file=Fiche&amp;op=admin&amp;edit=" . urlencode($membre) . "\">" . _EDITE . "</a>\n";
  	}
  	
  	if ($membre == NULL)
  	{
      redirect("index.php?file=Fiche&op=fiche",0);
  	}
  	else
  	{
  	    echo "<br><br><center><a href=\"http://www.esl.eu/player/" . $id_esl . "/\" title=\"" . _LIENESL . "\" target=\"_blank\">" . _FICHEESL . "</a></center><br><br>";
  	
  	if ($url1 == NULL)
  	{
  	}
  	elseif ($url2 == NULL)
  	{
  	}
  	else 
  	{
      echo "<center><a href=\"" . $url1 . "\" target=\"_blank\"><img style=\"border: 0;\" src=\"" . $url2 . "\" ></a></center><br>";
  	}
  	
  	if ($url3 == NULL)
  	{
  	}
  	elseif ($url4 == NULL)
  	{
  	}
  	else 
  	{
  	 echo "<center><a href=\"" . $url3 . "\" target=\"_blank\"><img style=\"border: 0;\" src=\"" . $url4 . "\" ></a></center><br>";
  	}
  
      if ($url5 == NULL)
  	{
  	}
  	elseif ($url6 == NULL)
  	{
  	}
  	else 
  	{
  	 echo "<center><a href=\"" . $url5 . "\" target=\"_blank\"><img style=\"border: 0;\" src=\"" . $url6 . "\" ></a></center><br>";
  	}
  
      if ($url7 == NULL)
  	{
  	}
  	elseif ($url8 == NULL)
  	{
  	}
  	else 
  	{
  	 echo "<center><a href=\"" . $url7 . "\" target=\"_blank\"><img style=\"border: 0;\" src=\"" . $url8 . "\" ></a></center><br>";
  	}
  	
  	if ($url5 == NULL)
  	{
  	}
  	elseif ($url2 == NULL)
  	{
  	}
  	else 
  	{
  	 echo "<center><a href=\"" . $url9 . "\" target=\"_blank\"><img style=\"border: 0;\" src=\"" . $url10 . "\" ></a></center>";
  	}
  	}
  	   
      } 
  //echo "<a  target=\"_blank\" href=\"http://www.all-zone.eu\"><p align=\"right\">Cr�e par All-Zone.eu</a>";
  } 
  
  
  function index()
      {
          global $bgcolor1, $bgcolor2, $bgcolor3, $theme, $nuked, $cid, $autor;
  
  
  		echo "<br /><div style=\"text-align: center;\"><big><b>" . _FICHEMEMBRE . "</b></big> | ".
              '<a href="index.php?file=Fiche&op=rankstats">'._RANKSTATS.'</a>'
          ."</div><br />\n";
  
          echo "<br />";
  	
  	if ($cid != "") $where2 = "WHERE cid = '" . $cid . "'"; else $where2 = "";
  	$sql41 = mysql_query("SELECT cid, titre, tag, tag2, game FROM " . TEAM_TABLE . " " . $where2 . " ORDER BY ordre, titre");
  	$nb_team = mysql_num_rows($sql41);
  	$res = mysql_fetch_row($sql41); 
  	$where = "";     
        
              if ($nb_team == 0)
              {
                  $team_tag = @html_entity_decode($nuked['tag_pre']);
                  $tag2 = @html_entity_decode($nuked['tag_suf']);
                  $res = array ('', "$titre", "$team_tag", "$tag2", '0');
              } 
              
  
               
              while (is_array($res))
              {
  		list($team, $titre, $team_tag, $tag2, $game) = $res;
                  $titre = stripslashes($titre);
                  $team_tag = stripslashes($team_tag);
                  $tag2 = stripslashes($tag2);
  
                  $titre = htmlentities($titre);
                  $team_tag = htmlentities($team_tag);
                  $tag2 = htmlentities($tag2);
  
  		if ($team != "") $link_titre = "<a href=\"index.php?file=Team&amp;cid=" . $team . "\"><big><b>" . $titre . "</b></big></a>";
  		else $link_titre = "<big><b>" . $titre . "</b></big>";
                  
          echo "<div style=\"text-align: center;\">$link_titre</div>"
  	. "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
  	. "<td style=\"width: 5%;\">&nbsp;</td>\n"
  	. "<td style=\"width: 30%;\" align=\"center\"><b>" . _NICK . "</b></td>\n"
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _MAIL . "</b></td>\n"
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _ICQ . "</b></td>\n"
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _MSN . "</b></td>\n"
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _AIM . "</b></td>\n"
  	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _YIM . "</b></td>\n"
  	. "<td style=\"width: 15%;\" align=\"center\"><b>" . _RANK . "</b></td></tr>\n";
  
  	if($team != "") $where="WHERE team = '" . $team . "' OR team2 = '" . $team . "' OR team3 = '" . $team . "'"; else $where = "WHERE niveau > 1";
  
                  $sql42 = mysql_query("SELECT id, pseudo, email, icq, msn, aim, yim, rang, country FROM " . USER_TABLE . " " . $where . " AND niveau > 0 ORDER BY ordre, pseudo");
                  $nb_members = mysql_num_rows($sql42);
                  if ($nb_members > 0)
                  {
                      $j = 0;
                      while (list($id_user, $pseudo, $email, $icq, $msn, $aim, $yim, $rang, $country) = mysql_fetch_array($sql42))
                      {
                          list ($pays, $ext) = split ('[.]', $country);
                          $temp = $team_tag . $pseudo . $tag2;
                          
                          if (is_file("themes/" . $theme . "/images/mail.gif"))
                          {
                              $img = "themes/" . $theme . "/images/mail.gif";
                          } 
                          else
                          {
                              $img = "modules/Fiche/images/mail.gif";
                          } 
  
                          if ($rang != "" && $rang > 0)
                          {
                              $sql_rank = mysql_query("SELECT titre FROM " . TEAM_RANK_TABLE . " WHERE id = '" . $rang . "'");
                              list($rank_name) = mysql_fetch_array($sql_rank);
                              $rank_name = stripslashes($rank_name);
                              $rank_name = htmlentities($rank_name);
                          } 
                          else
                          {
                              $rank_name = "N/A";
                          } 
  						  
  						  $bg = $bgcolor1;
                          if ($j != 0)
                          {
                              $bg = $bgcolor2;
                              $j = -1;
                          } 
                          $j++;
  
                          if ($game > 0)
                          {
                              $sql43 = mysql_query("SELECT * FROM " . GAMES_PREFS_TABLE . " WHERE game = '" . $game . "' AND user_id = '" . $id_user . "'");
                              $test = mysql_num_rows($sql43);
  
                              if ($test > 0)
                              {
                                  $url_member = "index.php?file=Fiche&amp;op=fiche&amp;autor=" . urlencode($pseudo) . "&amp;game=" . $game;
                              } 
                              else
                              {
                                  $url_member = "index.php?file=Fiche&amp;op=fiche&amp;autor=" . urlencode($pseudo);
                              } 
                          } 
                          else
                          {
                              $url_member = "index.php?file=Fiche&amp;op=fiche&amp;autor=" . urlencode($pseudo);
                          } 
  
                          echo "<tr style=\"background: " . $bg . ";\">\n"
                          . "<td style=\"width: 5%;\" align=\"center\"><img src=\"images/flags/" . $country . "\" alt=\"\" title=\"" . $pays . "\" /></td>\n"
                          . "<td style=\"width: 25%;\"><a href=\"" . $url_member . "\" title=\"" . _VIEWFICHE . "\"><b>" . $temp . "</b></a></td>\n"
                          . "<td style=\"width: 10%;\" align=\"center\">\n";
  
                          if ($email != "")
                          {
                              echo "<a href=\"mailto:" . $email . "\"><img style=\"border: 0;\" src=\"" . $img . "\" alt=\"\" title=\"" . $email . "\" /></a>";
                          } 
                          else
                          {
                              echo "N/A";
                          } 
  
                          echo "</td><td style=\"width: 10%;\" align=\"center\">\n";
  
                          if ($icq != "")
                          {
                              echo "<a href=\"http://web.icq.com/whitepages/add_me?uin=" . $icq . "&amp;action=add\"><img style=\"border: 0;\" src=\"modules/Fiche/images/icq.gif\" alt=\"\" title=\"" . $icq . "\" /></a>";
                          } 
                          else
                          {
                              echo "N/A";
                          } 
  
                          echo "</td><td style=\"width: 10%;\" align=\"center\">\n";
  
                          if ($msn != "")
                          {
                              echo "<a href=\"mailto:" . $msn . "\"><img style=\"border: 0;\" src=\"modules/Fiche/images/msn.gif\" alt=\"\" title=\"" . $msn . "\" /></a>";
                          } 
                          else
                          {
                              echo "N/A";
                          } 
  
                          echo "</td><td style=\"width: 10%;\" align=\"center\">\n";
  
                          if ($aim != "")
                          {
                              echo "<a href=\"aim:goim?screenname=" . $aim . "&amp;message=Hi+" . $aim . "+Are+you+there+?\"><img style=\"border: 0;\" src=\"modules/Fiche/images/aim.gif\" alt=\"\" title=\"" . $aim . "\" /></a>";
                          } 
                          else
                          {
                              echo "N/A";
                          } 
  
                          echo"</td><td style=\"width: 10%;\" align=\"center\">\n";
  
                          if ($yim != "")
                          {
                              echo "<a href=\"http://edit.yahoo.com/config/send_webmesg?.target=" . $yim . "&amp;.src=pg\"><img style=\"border: 0;\" src=\"modules/Fiche/images/yim.gif\" alt=\"\" title=\"" . $yim . "\" /></a>";
                          } 
                          else
                          {
                              echo "N/A";
                          } 
  
                          echo "</td><td style=\"width: 20%;\" align=\"center\">" . $rank_name . "</td></tr>\n";
                      } 
                  } 
                  else
                  {
                      echo "<tr><td align=\"center\" colspan=\"8\">" . _NOMEMBERS . "</td></tr>\n";
                  } 
  
                  echo "</table><br /><br />\n";
                  $j = 0;
                  $res = mysql_fetch_row($sql41); 
              } 
  			 echo "<br /><div style=\"text-align: center;\">( <i>" . _CLICTOHELP . "</i> )<br />Module Fiche v"._FICHEVERSION."  "
  			 . "<a href=\"#\" onclick=\"javascript:window.open('http://all-zone.eu/check/index.php','Check','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=300,height=100,top=30,left=0');return(false)\">"
               . "<img style=\"border: 0;\" src=\"images/update.gif\" alt=\"\" title=\"" . _CHECKUPDATE . "\" /></a>"/*<a  target=\"_blank\" href=\"http://www.all-zone.eu\"><p align=\"right\">Cr�e par All-Zone.eu</a>*/."</div>\n";
      } 
  
  	
  function admin($edit)
      {
  	global $nuked, $user, $language;
  	
  	
  	$edit = addslashes($edit);
  
  	if ($user[2] == $edit || $user[1] >= 2)
  	{
     
          
  		
     
          $sql47 = mysql_query("SELECT pseudo, nom, prenom, email, age, country, sexe, avatar, com, esl, rap FROM $nuked[prefix]"._fiche_users." WHERE pseudo = '" . $edit . "'");
          list($pseudo, $nom, $prenom, $email, $age, $country, $sexe, $avatar, $com, $esl, $rap) = mysql_fetch_array($sql47);
  		list ($pays, $ext) = split ('[.]', $pays);
  		
          if ($age != "")
  	{
              list ($jour, $mois, $an) = split ('[/]', $age);
  	} 
  	
  	
           echo "<br /><div style=\"text-align: center;\"><big><b>" . _FICHEMEMBRE . "</b></big></div><br />\n"
  	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Fiche&amp;op=fiche&amp;autor=" . urlencode($edit) . "\">" . _INFO . "</a> |";
  	
	$query = mysql_query("SELECT esl_activ FROM $nuked[prefix]"._fiche_admin." ");
      list($esl_activ) = mysql_fetch_array($query);
	mysql_free_result($query);

  	if($esl_activ == oui)
  	{
  	if ($esl == Oui)
  	{
  	echo "<a href=\"index.php?file=Fiche&amp;op=esl&amp;membre=" . urlencode($edit) . "\">" . _ESL . "</a> | ";
  	}
  	}
  	echo "<a href=\"index.php?file=Fiche&amp;op=index\">" . _TEAM . "</a></b></div><br />\n<br>";
  	
  	
  
  	    echo "<form method=\"post\" action=\"index.php?file=Fiche&amp;op=update\" enctype=\"multipart/form-data\" onsubmit=\"return verifchamps();\">\n"
  	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"1\" cellpadding=\"2\">\n"
      . "<center><big>" . $pseudo . "</center></big><br>\n"
  	. "<tr><td><b>" . _NOM . " :</b></td><td><input id=\"edit_nom\" type=\"text\" name=\"nom\" size=\"30\" maxlength=\"30\" value=\"" . $nom . "\" /></td></tr>\n"
  	. "<tr><td><b>" . _PRENOM . " :</b></td><td><input id=\"edit_prenom\" type=\"text\" name=\"prenom\" size=\"30\" maxlength=\"30\" value=\"" . $prenom . "\" /></td></tr>\n"
  	. "<tr><td><b>" . _MAIL . " :</b></td><td><input id=\"edit_mail\" type=\"text\" name=\"email\" size=\"30\" maxlength=\"30\" value=\"" . $email. "\" /></td></tr>\n"
      . "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _AGE . " :</b></td><td style=\"width: 70%;\" align=\"left\"><select name=\"jour\">\n";
      
  	if ($jour != "")
  	{
              echo "<option>" . $jour . "</option>\n";
  	} 
  	else
  	{
              $checked1 = "selected=\"selected\"";
  	} 
  
  	$day = 1;
  	while ($day < 32)
  	{
              if ($day == date("d"))
              {
                  echo "<option value=\"" . $day . "\" " . $checked1 . ">" . $day . "</option>\n";
              } 
              else
              {
                  echo "<option value=\"" . $day . "\">" . $day . "</option>\n";
              } 
              $day++;
  	} 
  
      	echo "</select>&nbsp;<select name=\"mois\">\n";
  
      	if ($mois != "")
      	{
              echo "<option value=\"" . $mois . "\">" . $mois . "</option>\n";
      	} 
      	else
      	{
              $checked2 = "selected=\"selected\"";
      	} 
  
      	$month = 1;
      	while ($month < 13)
      	{
              if ($month == date("m"))
              {
  		echo "<option value=\"" . $month . "\" " . $checked2 . ">" . $month . "</option>\n";
              } 
              else
              {
  		echo "<option value=\"" . $month . "\">" . $month . "</option>\n";
              } 
              $month++;
      	} 
  
  	echo "</select>&nbsp;<select name=\"an\">\n";
  
  	if ($an != "")
  	{
              echo "<option value=\"" . $an . "\">" . $an . "</option>\n";
  	} 
  	else
  	{
              $checked3 = "selected=\"selected\"";
  	} 
  
  	$year = 1900;
  	$lastyear = date("Y") + 1;
  
  	while ($year < $lastyear)
  	{
              if ($year == date("Y"))
              {
  		echo "<option value=\"" . $year . "\" " . $checked3 . ">" . $year . "</option>\n";
              } 
              else
              {
  		echo "<option value=\"" . $year . "\">" . $year . "</option>\n";
              } 
              $year++;
  	} 
  	
  	echo "</select></td></tr>";
  
          if ($sexe == "Homme")
  	{ 
              $checked4 = "checked=\"checked\"";
  	}
          else if ($sexe == "Femme")
  	{ 
              $checked5 = "checked=\"checked\"";
  	}
          else
  	{ 
              $checked4 = "";
              $checked5 = "";
  	}
  	echo "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _SEXE . " :</b></td><td style=\"width: 70%;\" align=\"left\"><input type=\"radio\" class=\"checkbox\" name=\"sexe\" value=\"Homme\" " . $checked4 . " /> " . _MALE . " <input type=\"radio\" class=\"checkbox\" name=\"sexe\" value=\"Femme\" " . $checked5 . " /> " . _FEMALE . "</td></tr>\n"
      . "<tr><td><b>" . _COUNTRY . " :</b></td><td><select name=\"country\">";
  
              if ($language == "french")
              {
              	$pays = "France.gif";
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
              	if ($filename == $pays)
              	{
                      $checked = "selected=\"selected\"";
              	} 
              	else
              	{
                      $checked = "";
              	} 
  
              	list ($country, $ext) = split ('[.]', $filename);
              	echo "<option value=\"" . $filename . "\" " . $checked . ">" . $country . "</option>\n";
  	} 
  	
  	
  	echo "</select></td></tr>";
  
          if ($esl == "Oui")
  	{ 
              $checked8 = "checked=\"checked\"";
  	}
          else if ($esl == "Non")
  	{ 
              $checked9 = "checked=\"checked\"";
  	}
          else
  	{ 
              $checked8 = "";
              $checked9 = "";
  	}
  	
  		echo "</select></td></tr>";
  
          if ($rap == "Oui")
  	{ 
              $checked10 = "checked=\"checked\"";
  	}
          else if ($rap == "Non")
  	{ 
              $checked11 = "checked=\"checked\"";
  	}
          else
  	{ 
              $checked10 = "";
              $checked11 = "";
  	}
  	
  	echo "<tr><td><b>" . _COMPLAYER . " :</b></td><td><textarea name=\"com\" rows=\"10\" cols=\"60\">" . $com . "</textarea></td></tr>\n";
  	echo "</select></td></tr><tr><td colspan=\"2\">&nbsp;</td></tr>\n";
  	
  		
              echo "<tr><td><b>" . _AVATAR . " : </b></td>\n";
  
             
  		echo"<td><input type=\"text\" id=\"edit_avatar\" name=\"avatar\" size=\"40\" maxlength=\"100\" value=\"" . $avatar . "\" />"
  		. "&nbsp;[ <a  href=\"#\" onclick=\"javascript:window.open('index.php?file=User&amp;nuked_nude=index&amp;op=show_avatar','Avatar','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=450,top=30,left=0');return(false)\">" . _SEEAVATAR . "</a> ]</td></tr><tr><td>&nbsp;</td>\n";
             
  		   echo "<td>&nbsp;</td></tr>\n";
            
      $sql477 = mysql_query("SELECT esl_activ FROM $nuked[prefix]"._fiche_admin." ");
      list($esl_activ) = mysql_fetch_array($sql477);
  	
  	if ($esl_activ == oui)
  {	
      
  	echo "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _AFFICHER . " :</b></td><td style=\"width: 70%;\" align=\"left\"><input type=\"radio\" class=\"checkbox\" name=\"esl\" value=\"Oui\" " . $checked8 . " /> " . _OUI . " <input type=\"radio\" class=\"checkbox\" name=\"esl\" value=\"Non\" " . $checked9 . " /> " . _NON . "</td></tr>\n";
      
  	$sql48 = mysql_query("SELECT id_esl, url1, url2, url3, url4, url5, url6, url7, url8, url9, url10 FROM $nuked[prefix]"._fiche_class." WHERE pseudo = '" . $edit . "'");
      list($id_esl, $url1, $url2, $url3, $url4, $url5, $url6, $url7, $url8, $url9, $url10) = mysql_fetch_array($sql48);
  
  	if($esl == Oui)
  	{
  	echo "<tr><td><br><b>" . _MEMBERESL . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _IDESL . " :</b></td><td><input id=\"edit_id_esl\" type=\"text\" name=\"id_esl\" size=\"30\"  value=\"" . $id_esl . "\" /></td></tr>\n"
    . "<tr><td><br><b>" . _BAN1 . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _URL1 . " :</b></td><td><input id=\"edit_url1\" type=\"text\" name=\"url1\" size=\"30\"  value=\"" . $url1 . "\" /></td></tr>\n"
    . "<tr><td><b>" . _URL2 . " :</b></td><td><input id=\"edit_url2\" type=\"text\" name=\"url2\" size=\"30\"  value=\"" . $url2 . "\" /></td></tr>\n"
    . "<tr><td><br><b>" . _BAN2 . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _URL1 . " :</b></td><td><input id=\"edit_url3\" type=\"text\" name=\"url3\" size=\"30\"  value=\"" . $url3 . "\" /></td></tr>\n"
    . "<tr><td><b>" . _URL2 . " :</b></td><td><input id=\"edit_url4\" type=\"text\" name=\"url4\" size=\"30\"  value=\"" . $url4 . "\" /></td></tr>\n"
    . "<tr><td><br><b>" . _BAN3 . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _URL1 . " :</b></td><td><input id=\"edit_url5\" type=\"text\" name=\"url5\" size=\"30\"  value=\"" . $url5 . "\" /></td></tr>\n"
    . "<tr><td><b>" . _URL2 . " :</b></td><td><input id=\"edit_url6\" type=\"text\" name=\"url6\" size=\"30\"  value=\"" . $url6 . "\" /></td></tr>\n"
    . "<tr><td><br><b>" . _BAN4 . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _URL1 . " :</b></td><td><input id=\"edit_url7\" type=\"text\" name=\"url7\" size=\"30\"  value=\"" . $url7 . "\" /></td></tr>\n"
    . "<tr><td><b>" . _URL2 . " :</b></td><td><input id=\"edit_url8\" type=\"text\" name=\"url8\" size=\"30\"  value=\"" . $url8 . "\" /></td></tr>\n"
    . "<tr><td><br><b>" . _BAN5 . "</b></br></td><td><br>\n"
    . "<tr><td><b>" . _URL1 . " :</b></td><td><input id=\"edit_url9\" type=\"text\" name=\"url9\" size=\"30\"  value=\"" . $url9 . "\" /></td></tr>\n"
    . "<tr><td><b>" . _URL2 . " :</b></td><td><input id=\"edit_url10\" type=\"text\" name=\"url10\" size=\"30\"  value=\"" . $url10 . "\" /></td></tr>\n";
    }
    }
      echo "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _AFFICHERRAP . " :</b></td><td style=\"width: 70%;\" align=\"left\"><input type=\"radio\" class=\"checkbox\" name=\"rap\" value=\"Oui\" " . $checked10 . " /> " . _OUI . " <input type=\"radio\" class=\"checkbox\" name=\"rap\" value=\"Non\" " . $checked11 . " /> " . _NON . "</td></tr>\n";
  	echo"<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td colspan=\"2\" align=\"center\"><input type=\"submit\" name=\"Submit\" value=\"" . _MODIF . "\" /></td></tr></table></form><br />\n";
      
  	
  	}
  	else
  	{
  	echo "<center><big>Vous n'avez pas le droit de venir ici !</big></center><br>"
  	. "<center><big><a href=\"index.php?file=Fiche\">Un clic ici.</a></big></center>";
  	}
  //echo "<a  target=\"_blank\" href=\"http://www.all-zone.eu\"><p align=\"right\">Cr�e par All-Zone.eu</a>";
  } 
  
  
  function update($nom, $prenom, $email, $jour, $mois, $an, $sexe, $country, $avatar, $com, $esl, $rap, $id_esl, $url1, $url2, $url3, $url4, $url5, $url6, $url7, $url8, $url9, $url10)
      {
  	
  	global $nuked, $user;
  	
  
  	$nom = addslashes($nom);
  	$prenom = addslashes($prenom);
  	$email = addslashes($email);
  	$jour = addslashes($jour);
  	$mois = addslashes($mois);
  	$an = addslashes($an);
  	$sexe = addslashes($sexe);
  	$country = addslashes($country);
  	$avatar = addslashes($avatar);
  	$com = addslashes($com);
  	$esl = addslashes($esl);
  	$rap = addslashes($rap);
  	
  	// NOTA: edit by donald
  	$nom = htmlentities($nom);
  	$prenom = htmlentities($prenom);
  	$email = htmlentities($email);
  	$jour = htmlentities($jour);
  	$mois = htmlentities($mois);
  	$an = htmlentities($an);
  	$sexe = htmlentities($sexe);
  	$country = htmlentities($country);
  	$avatar = htmlentities($avatar);
  	$com = htmlentities($com);
  	$esl = htmlentities($esl);
  	$rap = htmlentities($rap);
  	//
  	
  	list ($country, $ext) = split ('[.]', $country);
  	
  	
  	if ($an < date("Y"))
      {
          $age = $jour . "/" . $mois . "/" . $an;
      } 
      else
      {
          $age = "";
      } 
  
  	
  	$sql49 = mysql_query("SELECT nom, prenom, email, age, sexe, country, avatar, com, esl, rap FROM $nuked[prefix]"._fiche_users." WHERE pseudo = '" . $user[2] . "'");
          list( $old_nom, $old_prenom, $old_email, $old_age, $old_sexe, $old_pays, $old_avatar, $old_com, $old_esl, $old_rap) = mysql_fetch_array($sql49);
  	$sql50 = mysql_query("SELECT id_esl, url1, url2, url3, url4, url5, url6, url7, url8, url9, url10 FROM $nuked[prefix]"._fiche_class." WHERE pseudo = '" . $user[2] . "'");
          list( $old_id_esl, $old_url1, $old_url2, $old_url3, $old_url4, $old_url5, $old_url6, $old_url7, $old_url8, $old_url9, $old_url10) = mysql_fetch_array($sql50);
  	
  	    echo "<center><big>Modifications effectu�es</big></center><br>";
  		if ($rap == Oui)
  		{
  	    echo "<center><big>Chargement automatique au bout de 10 secondes.</big></center><br>";
  		}
  		
  		
  	if ($rap == Oui)
  	  {
  	    if($rap == $old_rap)
  	        {
  	           echo "<center><big>Le rapport n'a pas �t� remplac�.</big></center><br>";
  	        }
  		else
  		    {
  			   $upd9 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET rap = '" . $rap . "' WHERE pseudo = '" . $user[2] . "'");
  			   echo "<center><big>Le rapport $old_rap a �t� remplac� par $rap.</big></center><br>";
  			}
  	  }
  	else
  	  {
  	$upd10 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET rap = '" . $rap . "' WHERE pseudo = '" . $user[2] . "'");
  	  }
  	  
  	if ($rap == Oui)
  	  {
  	     if($nom == $old_nom)
  	         {
  	            echo "<center><big>Le nom n'a pas �t� remplac�.</big></center><br>";
  	         }
  	     else
  	         {
  	            $upd11 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET nom = '" . $nom . "' WHERE pseudo = '" . $user[2] . "'");
  	            echo "<center><big>Le nom $old_nom a �t� remplac� par $nom.</big></center><br>";
  	         }
  	  }
  	  else
  	  {
  	    $upd12 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET nom = '" . $nom . "' WHERE pseudo = '" . $user[2] . "'");
  	  }
  	
  	if ($rap == Oui)
  	  {
  	     if($prenom == $old_prenom)
  	         {
  	            echo "<center><big>Le pr�nom n'a pas �t� remplac�.</big></center><br>";
  	         }
  	     else
  	         {
  	            $upd13 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET prenom = '" . $prenom . "' WHERE pseudo = '" . $user[2] . "'");
  	            echo "<center><big>Le pr�nom $old_prenom a �t� remplac� par $prenom.</big></center><br>";
  	         }
  	  }
  	else
  	  {
  	    $upd14 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET prenom = '" . $prenom . "' WHERE pseudo = '" . $user[2] . "'");
  	  }
  	
  			if ($rap == Oui)
  	  {
  	if($email == $old_email)
  	{
  	echo "<center><big>L' email n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd15 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET email = '" . $email . "' WHERE pseudo = '" . $user[2] . "'");
  	echo "<center><big>Le nom $old_email a �t� remplac� par $email.</big></center><br>";
  	}
  	}
  	else
  	  {
  	 $upd16 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET email = '" . $email . "' WHERE pseudo = '" . $user[2] . "'");
  	 }
  		
  					if ($rap == Oui)
  	  {
  	if($age == $old_age)
  	{
  	echo "<center><big>L' age n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd17 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET age = '" . $age . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>L' age $old_age a �t� remplac� par $age.</big></center><br>";
      }
  	}
  	else
  	  {
  	 $upd18 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET age = '" . $age . "' WHERE pseudo = '" . $user[2] . "'");
     }
  	
     					if ($rap == Oui)
  	  {	
  	if($sexe == $old_sexe)
  	{
  	echo "<center><big>Le sexe n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd19 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET sexe = '" . $sexe . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>Le sexe $old_sexe a �t� remplac� par $sexe.</big></center><br>";
  	}
  	}
  	else
  	  {
  	$upd20 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET sexe = '" . $sexe . "' WHERE pseudo = '" . $user[2] . "'");
      }
  		
  		if ($rap == Oui)
  	  {	
  	if($country == $old_pays)
  	{
  	echo "<center><big>Le pays n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd21 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET country = '" . $country . "' WHERE pseudo = '" . $user[2] . "'");
  	echo "<center><big>Le pays $old_pays a �t� remplac� par $country.</big></center><br>";
  	}
  	}
  	else
  	  {
  	$upd22 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET country = '" . $country . "' WHERE pseudo = '" . $user[2] . "'");
  	 }
  		
  				if ($rap == Oui)
  	  {	
  	if($com == $old_com)
  	{
  	echo "<center><big>Le commentaire n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd23 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET com = '" . $com . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>Le commentaire $old_com a �t� remplac� par $com.</big></center><br>";
  	}
  	}
  		else
  	  {
  	$upd24 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET com = '" . $com . "' WHERE pseudo = '" . $user[2] . "'");
       }
  	
  	if ($rap == Oui)
  	  {	
  	if($avatar == $old_avatar)
  	{
  	echo "<center><big>L'avatar n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd25 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET avatar = '" . $avatar . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>L'avatar $old_avatar a �t� remplac� par $avatar.</big></center><br>";
  	}
  	}
  		else
  	  {
  	$upd26 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET avatar = '" . $avatar . "' WHERE pseudo = '" . $user[2] . "'");
      }
  	 
  		if ($rap == Oui)
  	  {	
  	if($esl == $old_esl)
  	{
  	echo "<center><big>L' esl n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd27 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET esl = '" . $esl . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>L' esl $old_esl a �t� remplac� par $esl.</big></center><br>";
  	}
  	}
  		else
  	  {
  	$upd28 = mysql_query("UPDATE $nuked[prefix]"._fiche_users." SET esl = '" . $esl . "' WHERE pseudo = '" . $user[2] . "'");
      }
  	
  	if ($rap == Oui)
  	  {	
  	if($id_esl == $old_id_esl)
  	{
  	echo "<center><big>L'id esl n'a pas �t� remplac�.</big></center><br>";
  	}
  	else
  	{
  	$upd29 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET id_esl = '" . $id_esl . "' WHERE pseudo = '" . $user[2] . "'");
      echo "<center><big>L' esl $old_id_esl a �t� remplac� par $id_esl.</big></center><br>";
  	}
  	}
  		else
  	  {
  	$upd30 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET id_esl = '" . $id_esl . "' WHERE pseudo = '" . $user[2] . "'");
      }
  	
  	if($url1 != $old_url1)
  	{
  	$u1 = 1;
  	}
  	if($url2 != $old_url2)
  	{
  	$u2 = 2;
  	}
  	if($url3 != $old_url3)
  	{
  	$u3 = 3;
  	}
  	if($url4 != $old_url4)
  	{
  	$u4 = 4;
  	}
  	if($url5 != $old_url5)
  	{
  	$u5 = 5;
  	}
  	if($url6 != $old_url6)
  	{
  	$u6 = 6;
  	}
  	if($url7 != $old_url7)
  	{
  	$u7 = 7;
  	}
  	if($url8 != $old_url8)
  	{
  	$u8 = 8;
  	}
  	if($url9 != $old_url9)
  	{
  	$u9 = 9;
  	}
  	if($url10 != $old_url10)
  	{
  	$u10 = 10;
  	}
  	
  	if ($rap == Oui)
  	  {	
  	if($url1 == $old_url1 && $url2 == $old_url2 && $url3 == $old_url3 && $url4 == $old_url4 && $url5 == $old_url5 && $url6 == $old_url6 && $url7 == $old_url7 && $url8 == $old_url8 && $url9 == $old_url9 && $url10 == $old_url10)
  	{
  	echo "<center><big>Aucune banni�re a �t� remplac�e.</big></center><br>";
  	}
  	else
  	{
  	$upd31 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url1 = '" . $url1 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd32 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url2 = '" . $url2 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd33 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url3 = '" . $url3 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd34 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url4 = '" . $url4 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd35 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url5 = '" . $url5 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd36 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url6 = '" . $url6 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd37 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url7 = '" . $url7 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd38 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url8 = '" . $url8 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd39 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url9 = '" . $url9 . "' WHERE pseudo = '" . $user[2] . "'");
  	$upd40 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url10 = '" . $url10 . "' WHERE pseudo = '" . $user[2] . "'");
  	echo "<center><big>Les banni�res N� $u1 $u2 $u3 $u4 $u5 $u6 $u7 $u8 $u9 $u10 ont �t� changer.</big></center><br>";
  	}
  	}
  	
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd41 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url1 = '" . $url1 . "' WHERE pseudo = '" . $user[2] . "'");
  	 }
  	 if($rap == Non && $url10 != old_url10)
  	 {
  	$upd42 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url2 = '" . $url2 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd43 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url3 = '" . $url3 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd44 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url4 = '" . $url4 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd45 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url5 = '" . $url5 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd46 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url6 = '" . $url6 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd47 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url7 = '" . $url7 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd48 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url8 = '" . $url8 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd49 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url9 = '" . $url9 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	if($rap == Non && $url10 != old_url10)
  	 {
  	$upd50 = mysql_query("UPDATE $nuked[prefix]"._fiche_class." SET url10 = '" . $url10 . "' WHERE pseudo = '" . $user[2] . "'");
  	}
  	
  
  		    if ($rap == Oui)
  	         {
  	         redirect("index.php?file=Fiche&op=fiche&autor=" . $user[2] . "", 10);
  	         }
  	    else 
  		     {
  			 redirect("index.php?file=Fiche&op=fiche&autor=" . $user[2] . "", 2);
  			 }
  	
  	
  	}
  
  switch ($op)
  {
      case"esl":
          opentable();
          esl($membre);
          closetable();
          break;
  
      case"index":
          opentable();
          index();
          closetable();
          break;
  		
      case"update":
          opentable();
          update($nom, $prenom, $email, $jour, $mois, $an, $sexe, $country, $avatar, $com, $esl, $rap, $id_esl, $url1, $url2, $url3, $url4, $url5, $url6, $url7, $url8, $url9, $url10);
          closetable();
          break;
          
      case "rankstats":
          opentable();
          rankstats($filter, $order);
          closetable();
          break;
  
      case"fiche":
  	    opentable();
          fiche($edit);
  		closetable();
          break;
  		
      case"admin":
          opentable();
          admin($edit);
          closetable();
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
