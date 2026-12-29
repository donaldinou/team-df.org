<?PHP
/**
 * Nuked-KlaN - PHP Portal 
 * http://www.nuked-klan.org   
 * ----------------------------------------------------------------------
 * @copyright : This program is free software. you can redistribute it and/or modify 
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License.
 * ----------------------------------------------------------------------
 * @name : Block Leader
 * @author : Donald_Duck of [*DF*] Team based on Module Sheet
 * @version 1.0.0
 * @description : See who's lead
 * @todo : display en avatar for winning and one for loosing
 */

/**
 * CHANGELOG:
 */ 

if (eregi("block_leader.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $language;
translate("modules/Fiche/lang/" . $language . ".lang.php");

include_once('modules/Fiche/globals.php');

/**
 * Si le textarea est trop petit ou trop grand par rapport à la largeur de
 * vos blocks cotés, veuillez modifier la valeur de la variable $cols en
 * conséquence. Par défaut cette valeur est de '25'
 * -----------------------------------------------------------------------
 * If textarea is too small or too big please modify value of $cols.
 * This value is '25' by default.
 */

/**
 * @desc Display the block
 * @since 1.0.0 
 */ 
function affich_block_leader($blok) {
	global $nuked, $user, $language, $tableOfFilter, $tableOfFilter, $tableOfOrder, $tableOfContent;
	// TODO put in database
	global $drawFilter; // filter in case of draw
	$cols = 25;
  
  $query =  'SELECT active '.
            'FROM '. BLOCK_TABLE .' '.
            'WHERE bid = \''. $blok['bid'] .'\';';
  $result = mysql_query($query);
  if ($result) {
    list($active) = mysql_fetch_array($result);
    
    $query = 'SELECT value FROM '. $nuked['prefix']._config .' WHERE name = \'fiche_leader\';';
    $result = mysql_query($query);
    list($fiche_leader) = mysql_fetch_array($result);
    $query = 'SELECT value FROM '. $nuked['prefix']._config .' WHERE name = \'fiche_leader_date\';';
    $result = mysql_query($query);
    list($fiche_leader_date) = mysql_fetch_array($result);
    $query = 'SELECT value FROM '. $nuked['prefix']._config .' WHERE name = \'fiche_loser\';';
    $result = mysql_query($query);
    list($fiche_loser) = mysql_fetch_array($result);
    $query = 'SELECT value FROM '. $nuked['prefix']._config .' WHERE name = \'fiche_loser_date\';';
    $result = mysql_query($query);
    list($fiche_loser_date) = mysql_fetch_array($result);
    
    $data_content = explode('|', $blok['content']);
	  $display_leader = $data_content[0];
	  $display_loser = $data_content[1];
	  $display_kill = $data_content[2];
	  $display_dead = $data_content[3];
	  $display_ratio = $data_content[4];
	  $display_count_war = $data_content[5];
	  $display_date_lead = $data_content[6];
	  $display_avatar = $data_content[7];
	  $display_realname = $data_content[8];
	  $display_dynamicdate = $data_content[9];
	  $filter_selected = $data_content[10];
	  $display_points = $data_content[11];
	  $display_column = $data_content[12];
	  $blok['content'] = '';
	  
	  if (!in_array($filter_selected, $tableOfFilter)) {
      $filter_selected = $tableOfFilter[0];
    }
    
    switch($filter_selected) {
      case 'pseudo':
        $orderby = $tableOfOrder[1];
        $_orderby = $tableOfOrder[0];
        break; 
      case 'kill':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break; 
      case 'assists':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'dead':
        $orderby = $tableOfOrder[1];
        $_orderby = $tableOfOrder[0];
        break;
      case 'ratio':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'war_win':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'war_lost':
        $orderby = $tableOfOrder[1];
        $_orderby = $tableOfOrder[1];
        break;
      case 'war_ratio':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'percent_ratio':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'percent_war':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'flags':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'count_war':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'war_draw':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      case 'point':
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
      default:
        $orderby = $tableOfOrder[0];
        $_orderby = $tableOfOrder[1];
        break;
    }
    
	if ($display_column == 'true')
	{
		$blok['content'] .= '<link href="modules/Fiche/html/css/module_fiche.css" rel="stylesheet" type="text/css" />';
	}
	
    if (in_array($active, array(1, 2))) { // left or right block
      $query =  'SELECT war.pseudo, war.kill, war.dead, war.kill/war.dead as ratio, war.war_win+war_lost+war_draw as count_war, war.point, '.
                  'user.nom, user.prenom, user.email, user.avatar '.
                'FROM '. $nuked['prefix']._fiche_wars .' AS war '.
                  'INNER JOIN '. $nuked['prefix']._fiche_users . ' AS user '.
                  'ON war.pseudo = user.pseudo '.
                'ORDER BY '.$filter_selected.' '.$orderby.', '.
                		  ''.$drawFilter.' '.$orderby.' '.
                'LIMIT 1;';
      $result_lead = mysql_query($query);
      
      $query =  'SELECT war.pseudo, war.kill, war.dead, war.kill/war.dead as ratio, war.war_win+war_lost+war_draw as count_war, war.point, '.
                  'user.nom, user.prenom, user.email, user.avatar '.
                'FROM '. $nuked['prefix']._fiche_wars .' AS war '.
                  'INNER JOIN '. $nuked['prefix']._fiche_users . ' AS user '.
                  'ON war.pseudo = user.pseudo '.
                'AND war.kill > 0 '.
                'AND war.dead > 0 '.
                'ORDER BY '.$filter_selected.' '.$_orderby.', '.
                		  ''.$drawFilter.' '.$_orderby.' '.
                'LIMIT 1;';
      $result_loz = mysql_query($query);
      
      // Treatment
      if ($result_lead && $result_loz) {
        list($pseudo, $kill, $dead, $ratio, $count_war, $point, $nom, $prenom, $email, $avatar) = mysql_fetch_array($result_lead);
        list($_pseudo, $_kill, $_dead, $_ratio, $_count_war, $_point, $_nom, $_prenom, $_email, $_avatar) = mysql_fetch_array($result_loz);
        
        if (empty($avatar)) {
          $avatar = 'modules/Fiche/images/noavatar.gif';
        }
        if (empty($_avatar)) {
          $_avatar = 'modules/Fiche/images/noavatar.gif';
        }
        
        // Set the new Leader?
        if ($pseudo != $fiche_leader) {
          $fiche_leader_date = date('r');
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$pseudo.'\' WHERE name = \'fiche_leader\';';
          mysql_query($update);
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$fiche_leader_date.'\' WHERE name = \'fiche_leader_date\';';
          mysql_query($update);
        }
        
        // Set the new Loser?
        if ($_pseudo != $fiche_loser) {
          $fiche_loser_date = date('r');
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$_pseudo.'\' WHERE name = \'fiche_loser\';';
          mysql_query($update);
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$fiche_loser_date.'\' WHERE name = \'fiche_loser_date\';';
          mysql_query($update);
        }
        
        if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
          $blok['content'].= _clock();
          $since = _SINCE;
        }
        else {
          $format = 'Y-m-d';
          if ($language == 'french') {
            $format = 'd/m/Y';
          }
          $fiche_leader_date = date($format, strtotime($fiche_leader_date));
          $fiche_loser_date = date($format, strtotime($fiche_loser_date));
          $since = _SINCETHE;
        }
        
        if ($display_leader == 'true') {
          $blok['content'].=
                '<div>'.
                  '<table width="100%" border="0" cellspacing="0" cellpadding="0">';
                    if ($display_date_lead == 'true') {
                      $blok['content'] .= '<caption id="since_leader"><small>'._LEADER.' '.$since.': <div id="clock_leader"><b>'.$fiche_leader_date.'</b></div></small></caption>';
                    }
                    if ($display_avatar == 'true') {
                      $blok['content'] .= '<tr id="avatar_leader">'.
                        '<td align="center"><a href="index.php?file=Fiche&op=fiche&autor='.$pseudo.'"><img src="'.$avatar.'" border="0" width="100" height="100" alt="" title="'._IMGTITLECHAMP.'"/></a></td>'.
                      '</tr>';
                    }
                   $blok['content'] .= '<tr id="name_leader">'.
                      '<td align="center">';
                        if ($display_realname == 'true') { $blok['content'] .= $prenom; }
                        $blok['content'] .= ' "<a href="mailto:'.$email.'">'.$pseudo.'</a>" ';
                        if ($display_realname == 'true') { $blok['content'] .= $nom; }
                      $blok['content'] .= '</td>'.
                    '</tr>';
                    if ($display_points == 'true') {
                      if ($point>0) { $color = '#009900'; } else if ($point<0) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._COUNTPOINTS.'</b>: <span style="color:'.$color.';font-weight: bold;">'.$point.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_kill == 'true' || $display_dead == 'true') {
                      $blok['content'] .= '<tr>'.
                          '<td align="center">';
                            if ($display_kill == 'true') {
                              $blok['content'] .= '<b>'._SHORTKILL.':</b> '.$kill;
                            }
                            if ($display_kill == 'true' && $display_dead == 'true') {
                              $blok['content'] .= ' | ';
                            }
                            if ($display_dead == 'true') {
                              $blok['content'] .= '<b>'._SHORTDEAD.':</b> '.$dead;
                            }
                      $blok['content'] .= '</td>'.
                        '</tr>';
                    }
                    if ($display_ratio == 'true') {
                      if ($ratio>1) { $color = '#009900'; } else if ($ratio<1) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._RATIO.':</b> <span style="color:'.$color.';font-weight: bold;">'.$ratio.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_count_war == 'true') {
                      $blok['content'] .= '<tr>'.
                        '<td align="center">'._ONTOTAL.': '.$count_war.' '._WARS.'.</td>'.
                      '</tr>';
                    }
                  $blok['content'] .= '</table>'.
                '</div>';
                
          if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
            $blok['content'] .= _setclock($fiche_leader_date, 'clock_leader');
          }
        }
        
        if ($display_loser == 'true' && $display_leader == 'true') {
          $blok['content'] .= '<hr/>';
        }
        
        if ($display_loser == 'true') {
          $blok['content'].=
                '<div>'.
                  '<table width="100%" border="0" cellpadding="0" cellspacing="0">';
                    if ($display_date_lead == 'true') {
                      $blok['content'] .= '<caption id="since_loser"><small>'._LOOZER.' '.$since.': <div id="clock_loser"><b>'.$fiche_loser_date.'</b></div></small></caption>';
                    }
                    if ($display_avatar == 'true') {
                      $blok['content'] .= '<tr id="avatar_loser">'.
                        '<td align="center"><a href="index.php?file=Fiche&op=fiche&autor='.$_pseudo.'"><img src="'.$_avatar.'" border="0" width="100" height="100" alt="" title="'._IMGTITLELOOZ.'"/></a></td>'.
                      '</tr>';
                    }
                   $blok['content'] .= '<tr id="name_loser">'.
                      '<td align="center">';
                        if ($display_realname == 'true') { $blok['content'] .= $_prenom; }
                        $blok['content'] .= ' "<a href="mailto:'.$_email.'">'.$_pseudo.'</a>" ';
                        if ($display_realname == 'true') { $blok['content'] .= $_nom; }
                      $blok['content'] .= '</td>'.
                    '</tr>';
                    if ($display_points == 'true') {
                      if ($_point>0) { $color = '#009900'; } else if ($_point<0) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._COUNTPOINTS.'</b>: <span style="color:'.$color.';font-weight: bold;">'.$_point.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_kill == 'true' || $display_dead == 'true') {
                      $blok['content'] .= '<tr>'.
                          '<td align="center">';
                            if ($display_kill == 'true') {
                              $blok['content'] .= '<b>'._SHORTKILL.':</b> '.$_kill;
                            }
                            if ($display_kill == 'true' && $display_dead == 'true') {
                              $blok['content'] .= ' | ';
                            }
                            if ($display_dead == 'true') {
                              $blok['content'] .= '<b>'._SHORTDEAD.':</b> '.$_dead;
                            }
                      $blok['content'] .= '</td>'.
                        '</tr>';
                    }
                    if ($display_ratio == 'true') {
                      if ($_ratio>1) { $color = '#009900'; } else if ($_ratio<1) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._RATIO.':</b> <span style="color:'.$color.';font-weight: bold;">'.$_ratio.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_count_war == 'true') {
                      $blok['content'] .= '<tr>'.
                        '<td align="center">'._ONTOTAL.': '.$_count_war.' '._WARS.'.</td>'.
                      '</tr>';
                    }
                  $blok['content'] .= '</table>'.
                '</div>';
                
          if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
            $blok['content'] .= _setclock($fiche_loser_date, 'clock_loser');
          }
        }
              
        mysql_free_result($result);mysql_free_result($result_lead);mysql_free_result($result_loz);
      }
      else {
        $blok['content'] = $query;
      }
      
    }
    else { //center block
      $query =  'SELECT war.pseudo, war.kill, war.dead, war.kill/war.dead as ratio, war.war_win+war_lost+war_draw as count_war, war.point, '.
                  'user.nom, user.prenom, user.email, user.avatar '.
                'FROM '. $nuked['prefix']._fiche_wars .' AS war '.
                  'INNER JOIN '. $nuked['prefix']._fiche_users . ' AS user '.
                  'ON war.pseudo = user.pseudo '.
                'ORDER BY '.$filter_selected.' '.$orderby.', '.
                		  ''.$drawFilter.' '.$orderby.' '.
                'LIMIT 1;';
      $result_lead = mysql_query($query);
      
      $query =  'SELECT war.pseudo, war.kill, war.dead, war.kill/war.dead as ratio, war.war_win+war_lost+war_draw as count_war, war.point, '.
                  'user.nom, user.prenom, user.email, user.avatar '.
                'FROM '. $nuked['prefix']._fiche_wars .' AS war '.
                  'INNER JOIN '. $nuked['prefix']._fiche_users . ' AS user '.
                  'ON war.pseudo = user.pseudo '.
                'AND war.kill > 0 '.
                'AND war.dead > 0 '.
                'ORDER BY '.$filter_selected.' '.$_orderby.', '.
                		  ''.$drawFilter.' '.$_orderby.' '.
                'LIMIT 1;';
      $result_loz = mysql_query($query);
      
      // Treatment
      if ($result_lead && $result_loz) {
        list($pseudo, $kill, $dead, $ratio, $count_war, $point, $nom, $prenom, $email, $avatar) = mysql_fetch_array($result_lead);
        list($_pseudo, $_kill, $_dead, $_ratio, $_count_war, $_point, $_nom, $_prenom, $_email, $_avatar) = mysql_fetch_array($result_loz);
        
        if (empty($avatar)) {
          $avatar = 'modules/Fiche/images/noavatar.gif';
        }
        if (empty($_avatar)) {
          $_avatar = 'modules/Fiche/images/noavatar.gif';
        }
        
        // Set the new Leader?
        if ($pseudo != $fiche_leader) {
          $fiche_leader_date = date('r');
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$pseudo.'\' WHERE name = \'fiche_leader\';';
          mysql_query($update);
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$fiche_leader_date.'\' WHERE name = \'fiche_leader_date\';';
          mysql_query($update);
        }
        
        // Set the new Loser?
        if ($_pseudo != $fiche_loser) {
          $fiche_loser_date = date('r');
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$_pseudo.'\' WHERE name = \'fiche_loser\';';
          mysql_query($update);
          $update = 'UPDATE '. $nuked['prefix']._config .' SET value = \''.$fiche_loser_date.'\' WHERE name = \'fiche_loser_date\';';
          mysql_query($update);
        }
        
        if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
          $blok['content'].= _clock();
          $since = _SINCE;
        }
        else {
          $format = 'Y-m-d';
          if ($language == 'french') {
            $format = 'd/m/Y';
          }
          $fiche_leader_date = date($format, strtotime($fiche_leader_date));
          $fiche_loser_date = date($format, strtotime($fiche_loser_date));
          $since = _SINCETHE;
        }
        
        if ($display_leader == 'true') {
          $blok['content'].=
                '<div>';
                if ($display_loser == 'true') {
                  $blok['content'].='<table width="100%"><tr><td align="center">';
                }
                  if ($display_date_lead == 'true') {
                    $blok['content'] .= '<div id="since_leader" align="center">'._LEADER.' '.$since.': </div><div id="clock_leader" align="center"><b>'.$fiche_leader_date.'</b></div>';
                  }
                  $blok['content'].='<table width="171px" border="0" cellspacing="0" cellpadding="0">';
                    if ($display_avatar == 'true') {
                      $blok['content'] .= '<tr id="avatar_leader">'.
                        '<td align="center"><a href="index.php?file=Fiche&op=fiche&autor='.$pseudo.'"><img src="'.$avatar.'" border="0" width="100" height="100" alt="" title="'._IMGTITLECHAMP.'"/></a></td>'.
                      '</tr>';
                    }
                   $blok['content'] .= '<tr id="name_leader">'.
                      '<td align="center">';
                        if ($display_realname == 'true') { $blok['content'] .= $prenom; }
                        $blok['content'] .= ' "<a href="mailto:'.$email.'">'.$pseudo.'</a>" ';
                        if ($display_realname == 'true') { $blok['content'] .= $nom; }
                      $blok['content'] .= '</td>'.
                    '</tr>';
                    if ($display_points == 'true') {
                      if ($point>0) { $color = '#009900'; } else if ($point<0) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._COUNTPOINTS.'</b>: <span style="color:'.$color.';font-weight: bold;">'.$point.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_kill == 'true' || $display_dead == 'true') {
                      $blok['content'] .= '<tr>'.
                          '<td align="center">';
                            if ($display_kill == 'true') {
                              $blok['content'] .= '<b>'._SHORTKILL.':</b> '.$kill;
                            }
                            if ($display_kill == 'true' && $display_dead == 'true') {
                              $blok['content'] .= ' | ';
                            }
                            if ($display_dead == 'true') {
                              $blok['content'] .= '<b>'._SHORTDEAD.':</b> '.$dead;
                            }
                      $blok['content'] .= '</td>'.
                        '</tr>';
                    }
                    if ($display_ratio == 'true') {
                      if ($ratio>1) { $color = '#009900'; } else if ($ratio<1) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._RATIO.':</b> <span style="color:'.$color.';font-weight: bold;">'.$ratio.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_count_war == 'true') {
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._ONTOTAL.'</b>: '.$count_war.' '._WARS.'.</td>'.
                      '</tr>';
                    }
                  $blok['content'] .= '</table>'.
                '</div>';
                
          if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
            $blok['content'] .= _setclock($fiche_leader_date, 'clock_leader');
          }
          
          if ($display_loser == 'true') {
              $blok['content'].='</td>';
          }
        }
        
        if ($display_loser == 'true' && $display_leader == 'true') {
          $blok['content'] .= '<td border="1">';
		  $blok['content'] .= '<div id="since_noodle" align="center">
      CoCoy Degelcke
    </div>
    <div id="clock_noodle" align="center">
      <b>Joseph_Duck</b>
    </div>
    <table width="171px" border="0" cellspacing="0" cellpadding="0">
    <tbody>
      <tr id="avatar_noodle">
        <td align="center">
          <img src="http://team-df.org/images/users/joseph_duck/coy_buzz.jpg" border="0" width="100" height="100" alt="" title="nouille of the year!!!"/>
        </td>
      </tr>
      <tr id="name_noodle">
        <td align="center">
			Nouille!!!
        </td>
      </tr>
    </tbody>
    </table>';
		  $blok['content'] .= '</td>';
        }
        
        if ($display_loser == 'true') {
          $blok['content'].=
                '<div>';
                if ($display_leader == 'true') {
                  $blok['content'].='<td align="center">';
                }
                  if ($display_date_lead == 'true') {
                    $blok['content'] .= '<div id="since_loser" align="center">'._LOOZER.' '.$since.': </div><div id="clock_loser" align="center"><b>'.$fiche_loser_date.'</b></div>';
                  }
                  $blok['content'].='<table width="171px" border="0" cellspacing="0" cellpadding="0">';
                    if ($display_avatar == 'true') {
                      $blok['content'] .= '<tr id="avatar_loser">'.
                        '<td align="center"><a href="index.php?file=Fiche&op=fiche&autor='.$_pseudo.'"><img src="'.$_avatar.'" border="0" width="100" height="100" alt="" title="'._IMGTITLELOOZ.'"/></a></td>'.
                      '</tr>';
                    }
                   $blok['content'] .= '<tr id="name_loser">'.
                      '<td align="center">';
                        if ($display_realname == 'true') { $blok['content'] .= $_prenom; }
                        $blok['content'] .= ' "<a href="mailto:'.$_email.'">'.$_pseudo.'</a>" ';
                        if ($display_realname == 'true') { $blok['content'] .= $_nom; }
                      $blok['content'] .= '</td>'.
                    '</tr>';
                    if ($display_points == 'true') {
                      if ($_point>0) { $color = '#009900'; } else if ($_point<0) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._COUNTPOINTS.'</b>: <span style="color:'.$color.';font-weight: bold;">'.$_point.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_kill == 'true' || $display_dead == 'true') {
                      $blok['content'] .= '<tr>'.
                          '<td align="center">';
                            if ($display_kill == 'true') {
                              $blok['content'] .= '<b>'._SHORTKILL.':</b> '.$_kill;
                            }
                            if ($display_kill == 'true' && $display_dead == 'true') {
                              $blok['content'] .= ' | ';
                            }
                            if ($display_dead == 'true') {
                              $blok['content'] .= '<b>'._SHORTDEAD.':</b> '.$_dead;
                            }
                      $blok['content'] .= '</td>'.
                        '</tr>';
                    }
                    if ($display_ratio == 'true') {
                      if ($_ratio>1) { $color = '#009900'; } else if ($_ratio<1) { $color = '#990000'; } else { $color = '#3333FF'; }
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._RATIO.':</b> <span style="color:'.$color.';font-weight: bold;">'.$_ratio.'</span></td>'.
                      '</tr>';
                    }
                    if ($display_count_war == 'true') {
                      $blok['content'] .= '<tr>'.
                        '<td align="center"><b>'._ONTOTAL.'</b>: '.$_count_war.' '._WARS.'.</td>'.
                      '</tr>';
                    }
                  $blok['content'] .= '</table>'.
                '</div>';
                
          if ($display_date_lead == 'true' && $display_dynamicdate == 'true') {
            $blok['content'] .= _setclock($fiche_loser_date, 'clock_loser');
          }
          
          if ($display_leader == 'true') {
              $blok['content'].='</td></tr></table>';
          }
        }
              
        mysql_free_result($result);mysql_free_result($result_lead);mysql_free_result($result_loz);
      }
      else {
        $blok['content'] = $query;
      }
    }
  }
  else {
    $blok['content'] = 'error';
  }
  
  return $blok;  
}

function edit_block_leader($bid) {
    global $nuked, $language, $tableOfFilter, $tableOfContent, $arrayOfFlags, $arrayOfAssists;
    
    $query =  'SELECT active, position, titre, module, content, type, nivo, page '.
              'FROM ' . BLOCK_TABLE . ' '.
              'WHERE bid = \'' . $bid . '\';';
    $result = mysql_query($query);
    list($active, $position, $titre, $modul, $content, $type, $nivo, $pages) = mysql_fetch_array($result);
    $titre = stripslashes($titre);
    $titre = htmlentities($titre);

    if ($active == 1) $checked1 = "selected=\"selected\"";
    else if ($active == 2) $checked2 = "selected=\"selected\"";
	else if ($active == 3) $checked3 = "selected=\"selected\"";
    else if ($active == 4) $checked4 = "selected=\"selected\"";
	else $checked0 = "selected=\"selected\"";
	  
	  $data_content = explode('|', $content);
	  $checked_leader = (isset($data_content[0]) && $data_content[0]=='true') ? 'checked="checked"' : '';
	  $checked_loser = (isset($data_content[1]) && $data_content[1]=='true') ? 'checked="checked"' : '';
	  $checked_kill = (isset($data_content[2]) && $data_content[2]=='true') ? 'checked="checked"' : '';
	  $checked_dead = (isset($data_content[3]) && $data_content[3]=='true') ? 'checked="checked"' : '';
	  $checked_ratio = (isset($data_content[4]) && $data_content[4]=='true') ? 'checked="checked"' : '';
	  $checked_count_war = (isset($data_content[5]) && $data_content[5]=='true') ? 'checked="checked"' : '';
	  $checked_date_lead = (isset($data_content[6]) && $data_content[6]=='true') ? 'checked="checked"' : '';
	  $checked_avatar = (isset($data_content[7]) && $data_content[7]=='true') ? 'checked="checked"' : '';
	  $checked_realname = (isset($data_content[8]) && $data_content[8]=='true') ? 'checked="checked"' : '';
	  $checked_dynamicdate = (isset($data_content[9]) && $data_content[9]=='true') ? 'checked="checked"' : '';
	  $selected_filter = (isset($data_content[10])) ? $data_content[10] : '';
	  $checked_points = (isset($data_content[11]) && $data_content[11]=='true') ? 'checked="checked"' : '';
	  $checked_column = (isset($data_content[12]) && $data_content[12]=='true') ? 'checked="checked"' : '';
	  
	  $query = 'SELECT `mode` '.
             'FROM '. $nuked['prefix']._fiche_admin .' '.
             ';';
	  $result = mysql_query($query);
	  list($mode) = mysql_fetch_array($result);
	  
	  if ($mode != 'dm') {
      array_push($tableOfContent, $arrayOfFlags, $arrayOfAssists);
    }
    uasort($tableOfContent, 'sortContent');

    echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/block.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
    . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINBLOCK . "</h3></div>\n"
    . "<form method=\"post\" action=\"index.php?file=Admin&amp;page=block&amp;op=modif_block\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\" border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . "</b></td><td><b>" . _BLOCK . "</b></td><td><b>" . _POSITION . "</b></td><td><b>" . _LEVEL . "</b></td></tr>\n"
    . "<tr><td align=\"center\"><input type=\"text\" name=\"titre\" size=\"40\" value=\"" . $titre . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"active\">\n"
    . "<option value=\"1\" " . $checked1 . ">" . _LEFT . "</option>\n"
    . "<option value=\"2\" " . $checked2 . ">" . _RIGHT . "</option>\n"
    . "<option value=\"3\" " . $checked3 . ">" . _CENTERBLOCK . "</option>\n"
    . "<option value=\"4\" " . $checked4 . ">" . _FOOTERBLOCK . "</option>\n"
    . "<option value=\"0\" " . $checked0 . ">" . _OFF . "</option></select></td>\n"
    . "<td align=\"center\"><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"nivo\"><option>" . $nivo . "</option>\n"
    . "<option>0</option>\n"
    . "<option>1</option>\n"
    . "<option>2</option>\n"
    . "<option>3</option>\n"
    . "<option>4</option>\n"
    . "<option>5</option>\n"
    . "<option>6</option>\n"
    . "<option>7</option>\n"
    . "<option>8</option>\n"
    . "<option>9</option></select></td></tr><tr><td colspan=\"4\">&nbsp;</td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><b>" . _PAGESELECT . " :</b></td></tr><tr><td colspan=\"4\">&nbsp;</td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><select name=\"pages[]\" size=\"8\" multiple=\"multiple\">\n";

    select_mod2($pages);
    
    echo "</select></td></tr>";
    
    // Edit by donald
    echo '<tr><td colspan="4"><input type="checkbox" name="display_leader" id="display_leader" value="true" '.$checked_leader.'/><label for="display_leader">'._DISPLAYTHE.' '._LEADER.'</label></td></tr>'.
         '<tr><td colspan="4"><input type="checkbox" name="display_loser" id="display_loser" value="true" '.$checked_loser.'/><label for="display_loser">'._DISPLAYTHE.' '._LOOZER.'</label></td></tr>'.
         '<tr><td colspan="4">'._FILTERLEADER.' <select name="filter_leader">';
          foreach ($tableOfContent as $key => $content) {
            echo '<option value="'.$content['filter'].'" ';
            if ($selected_filter == $content['filter']) {
              echo 'selected="selected"';
            }
            echo '>'.$content['name'].'</option>';
          }
          echo '</selected></td></tr>';
         
    echo  '<tr><td colspan="4"><fieldset><legend>'._DISPLAYDATABLOK.'</legend>'.
          '<table><tr><td>'.
            '<input type="checkbox" name="display_kill" id="display_kill" value="true" '.$checked_kill.'/><label for="display_kill">'._DISPLAYTHE.' '._KILL.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_dead" id="display_dead" value="true" '.$checked_dead.'/><label for="display_dead">'._DISPLAYTHE.' '._DEAD.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_ratio" id="display_ratio" value="true" '.$checked_ratio.'/><label for="display_dead">'._DISPLAYTHE.' '._RATIO.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_count_war" id="display_count_war" value="true" '.$checked_count_war.'/><label for="display_count_war">'._DISPLAYTHE.' '._WAR.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_date_lead" id="display_date_lead" value="true" '.$checked_date_lead.'/><label for="display_date_lead">'._DISPLAYTHA.' '._DATELEAD.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_avatar" id="display_avatar" value="true" '.$checked_avatar.'/><label for="display_avatar">'._DISPLAYTH.''._AVATAR.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_realname" id="display_realname" value="true" '.$checked_realname.'/><label for="display_realname">'._DISPLAYTHE.' '._REALNAME.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_dynamicdate" id="display_dynamicdate" value="true" '.$checked_dynamicdate.'/><label for="display_dynamicdate">'._DISPLAYTHA.' '._DYNAMICDATE.'</label></td></tr>'.
            '<tr><td><input type="checkbox" name="display_points" id="display_points" value="true" '.$checked_points.'/><label for="display_points">'._DISPLAYTHE.' '._COUNTPOINTS.'</label></td></tr>'.
			'<tr><td><input type="checkbox" name="display_column" id="display_column" value="true" '.$checked_column.'/><label for="display_column">'._DISPLAYTHA.' '._COLUMNLEAD.'</label></td></tr>'.
          '</table></fieldset>';
    //

    echo "<tr><td colspan=\"4\" align=\"center\"><br />\n"
    . "<input type=\"hidden\" name=\"type\" value=\"" . $type . "\" />\n"
    . "<input type=\"hidden\" name=\"bid\" value=\"" . $bid . "\" />\n"
    . "<input type=\"submit\" name=\"send\" value=\"" . _MODIFBLOCK . "\" />\n"
    . "</td></tr></table>"
    . "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=block\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    
    mysql_free_result($result);
} 

function modif_advanced_leader($data)
{
	if (empty($data['display_leader']) || $data['display_leader'] != 'true') {
    $data['display_leader'] = 'false';
  }
  if (empty($data['display_loser']) || $data['display_loser'] != 'true') {
    $data['display_loser'] = 'false';
  }
  if (empty($data['display_kill']) || $data['display_kill'] != 'true') {
    $data['display_kill'] = 'false';
  }
  if (empty($data['display_dead']) || $data['display_dead'] != 'true') {
    $data['display_dead'] = 'false';
  }
  if (empty($data['display_ratio']) || $data['display_ratio'] != 'true') {
    $data['display_ratio'] = 'false';
  }
  if (empty($data['display_count_war']) || $data['display_count_war'] != 'true') {
    $data['display_count_war'] = 'false';
  }
  if (empty($data['display_date_lead']) || $data['display_date_lead'] != 'true') {
    $data['display_date_lead'] = 'false';
  }
  if (empty($data['display_avatar']) || $data['display_avatar'] != 'true') {
    $data['display_avatar'] = 'false';
  }
  if (empty($data['display_realname']) || $data['display_realname'] != 'true') {
    $data['display_realname'] = 'false';
  }
  if (empty($data['display_dynamicdate']) || $data['display_dynamicdate'] != 'true') {
    $data['display_dynamicdate'] = 'false';
  }
  if (empty($data['display_points']) || $data['display_points'] != 'true') {
    $data['display_points'] = 'false';
  }
  if (empty($data['display_column']) || $data['display_column'] != 'true') {
    $data['display_column'] = 'false';
  }
  if (empty($data['filter_leader'])) {
    $data['filter_leader'] = 'ratio';
  }
  $data['content'] = $data['display_leader'] . "|" . $data['display_leader']. "|" . $data['display_kill']. "|" . $data['display_dead']. "|" . $data['display_ratio']. "|" . $data['display_count_war']. "|" . $data['display_date_lead']. "|" . $data['display_avatar']. "|" . $data['display_realname']. "|" . $data['display_dynamicdate']. "|" . $data['filter_leader']. "|" . $data['display_points']. "|" . $data['display_column'];
  
	return $data;
}

function _setclock($date, $idclock) {
  return '<script language="JavaScript">'.
            'timeLead(\''.$date.'\', \''.$idclock.'\');'.
  '</script>';
}

function _clock() {
  return '<script language="JavaScript">'."\n".
          'if (!arrayOfDate) {'."\n".
            'var arrayOfDate = new Array();'."\n".
          '}'."\n".
          'function timeLead(daterecord, idclock) {'."\n".
            'var DateRecord = new Date(daterecord);'."\n".
          	'var moisRecord = DateRecord.getMonth();'."\n".
            'var jourRecord = DateRecord.getDate();'."\n".
            'var heureRecord = DateRecord.getHours();'."\n".
          	'var minutesRecord = DateRecord.getMinutes();'."\n".
          	'var secondesRecord = DateRecord.getSeconds();'."\n".
          	
          	'var DateActuel = new Date();'."\n".
          	'var anActuel = DateActuel.getYear();'."\n".
          	'var moisActuel = DateActuel.getMonth();'."\n".
            'var jourActuel = DateActuel.getDate();'."\n".
          	'var heureActuel = DateActuel.getHours();'."\n".
          	'var minutesActuel = DateActuel.getMinutes();'."\n".
          	'var secondesActuel = DateActuel.getSeconds();'."\n".
            
            'arrayOfDate[idclock] = new Array();'."\n".
            'arrayOfDate[idclock]["mois"] = moisActuel - moisRecord;'."\n".
            'arrayOfDate[idclock]["jour"] = jourActuel - jourRecord;'."\n".
            'arrayOfDate[idclock]["heure"] = heureActuel - heureRecord;'."\n".
            'arrayOfDate[idclock]["minutes"] = minutesActuel - minutesRecord;'."\n".
            'arrayOfDate[idclock]["secondes"] = secondesActuel - secondesRecord;'."\n".
            
            'var dayByMonth = new Array(30,28,31,30,31,30,31,31,30,31,30,31);'."\n".
            'if (anActuel%4==0) dayByMonth[1] = 29;'."\n".
            'if (anActuel%100==0) dayByMonth[1] = 28;'."\n".
            'if (anActuel%400==0) dayByMonth[1] = 29;'."\n".
            
            'if (arrayOfDate[idclock]["jour"] < 0) {'."\n".
              'arrayOfDate[idclock]["jour"] =  jourActuel+dayByMonth[(moisActuel-1)] - jourRecord;'."\n".
              'arrayOfDate[idclock]["mois"] = arrayOfDate[idclock]["mois"] - 1;'."\n".
            '}'."\n".
          	'if (arrayOfDate[idclock]["jour"] == 0) {'."\n".
              'arrayOfDate[idclock]["jour"] = "0" + arrayOfDate[idclock]["jour"];'."\n".
            '}'."\n".
            
            'if (arrayOfDate[idclock]["heure"] < 0) {'."\n".
              'arrayOfDate[idclock]["heure"] =  heureActuel+24 - heureRecord;'."\n".
              'arrayOfDate[idclock]["jour"] = arrayOfDate[idclock]["jour"] - 1;'."\n".
            '}'."\n".
          	'if (arrayOfDate[idclock]["heure"] == 0) {'."\n".
              'arrayOfDate[idclock]["heure"] = "0" + arrayOfDate[idclock]["heure"];'."\n".
            '}'."\n".
            
            'if (arrayOfDate[idclock]["minutes"] < 0) {'."\n".
              'arrayOfDate[idclock]["minutes"] =  minutesActuel+60 - minutesRecord;'."\n".
              'arrayOfDate[idclock]["heure"] = arrayOfDate[idclock]["heure"] - 1;'."\n".
            '}'."\n".
          	'if (arrayOfDate[idclock]["minutes"] <= 9) {'."\n".
              'arrayOfDate[idclock]["minutes"] = "0" + arrayOfDate[idclock]["minutes"];'."\n".
            '}'."\n".
            
            'if (arrayOfDate[idclock]["secondes"] < 0) {'."\n".
              'arrayOfDate[idclock]["secondes"] =  secondesActuel+60 - secondesRecord;'."\n".
              'arrayOfDate[idclock]["minutes"] = arrayOfDate[idclock]["minutes"] - 1;'."\n".
            '}'."\n".
            'if (arrayOfDate[idclock]["secondes"] <= 9) {'."\n".
              'arrayOfDate[idclock]["secondes"] = "0" + arrayOfDate[idclock]["secondes"];'."\n".
            '}'."\n".
          	
          	'if (arrayOfDate[idclock]["jour"] != 0) {'."\n".
              'Horloge = "<b>"+ arrayOfDate[idclock]["jour"]+ "j. et " + arrayOfDate[idclock]["heure"] + "h " + arrayOfDate[idclock]["minutes"] + "m " + arrayOfDate[idclock]["secondes"] + "s.</b>";'."\n".
            '} else {'."\n".
              'Horloge = "<b>" + arrayOfDate[idclock]["heure"] + "h " + arrayOfDate[idclock]["minutes"] + "m " + arrayOfDate[idclock]["secondes"] + "s.</b>";'."\n".
            '}'."\n".
          	
          	'if (document.getElementById) {'."\n".
          		'document.getElementById(idclock).innerHTML = Horloge;'."\n".
            '}'."\n".
            
          	'if (document.layers) { '."\n".
              'document.clock.document.write("<br>&nbsp;&nbsp;"+Horloge); '."\n".
              'document.clock.document.close(); '."\n".
            '}'."\n".
          
            'if ((document.all)&&(!document.getElementById)) { '."\n".
              'document.all[idclock].innerHTML = Horloge;'."\n".
            '}'."\n".
          
            'setTimeout("timeLead(\'"+daterecord+"\', \'"+idclock+"\')", 1000)'."\n".
          '}'."\n".
  '</script>'."\n";
}
?>
