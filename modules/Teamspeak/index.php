<?php
/**
 * Nuked-KlaN - PHP Portal 
 * http://www.nuked-klan.org   
 * ----------------------------------------------------------------------
 * @copyright : This program is free software. you can redistribute it and/or modify 
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License.
 * ----------------------------------------------------------------------
 * @name : Teamspeak Module
 * @author : Idea of GoOmY and speed. Remade by Donald_Duck
 * @version 4.2.1 
 * @description : See who's connected on teamspeak
 * @todo :
 */
 
/**
 * CHANGELOG:
 *    4.1.4 
 *      14/05/08    ->    centrage des composants
 *      14/05/08    ->    correctif boucle de connexion
 *      14/05/08    ->    gestion i18n 
 *      14/05/08    ->    optimisation du code pour publication 
 *    4.2.1
 *      15/05/08    ->    pré-gestion multiTS 
 *      15/05/08    ->    libération des pointeurs mémoires    
 *    4.3.2
 *                  ->    prise en charge des TS par défaut  
 */ 

if(!$user) {
  $visiteur="0";
} else {
  $visiteur=$user[1];
}
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = $_GET['id'];
} else {
  // get the default teamspeak
  $query = 'SELECT value FROM '.$nuked['prefix']._config . ' WHERE name = \'idactivets\';';
  $sql = mysql_query($query);
  if (!empty($sql)) {
    list($id) = mysql_fetch_array($sql);
  }
  else{
    $id = 1;
  }
}
$ModName  = basename( dirname( __FILE__ ) );
$connect  = true;
$selected = '';
$serverList = array();

if ($visiteur>=nivo_mod($ModName)) {
  global $nuked, $language, $bgcolor3, $bgcolor1, $user;
  include("modules/Teamspeak/lang/".$language.".lang.php");
  
  opentable();
  
  // get teamspeak view
  $query = 'SELECT value FROM '.$nuked['prefix']._config . ' WHERE name = \'tsdisplaymod\';';
  $sql = mysql_query($query);
  list($tsdisplaymod) = mysql_fetch_array($sql);
  mysql_free_result($sql);
  //
  
  // Build SelectBox
  $query =  'SELECT id, nameserv ' .
            'FROM ' . $nuked['prefix']._teamspeak .';';
  $sql = mysql_query($query);
  while ($result = mysql_fetch_array($sql, MYSQL_ASSOC)) {
    $serverList[] = $result;
  }
  mysql_free_result($sql);
  //
  
  // Get the vars
  $query =  'SELECT ipteamspeak, portteamspeak, passteamspeak, tschannel, tschannelpassword, tsqueryport, nameserv, idtsviewer '.
            'FROM '. $nuked['prefix']._teamspeak . ' ' .
            'WHERE id = '. $id .';';
  $sql = mysql_query($query); 
  if ($sql) {
    list($ipteamspeak, $portteamspeak, $passteamspeak, $tschannel, $tschannelpassword, $tsqueryport, $nameserv, $idtsviewer) = mysql_fetch_array($sql);
      
    $query =  'SELECT loguserts,passuserts ' .
              'FROM ' . USER_TABLE . ' ' .
              'WHERE id = \''. $user[0] .'\';';
    $sql = mysql_query($query); 
    if ($sql) {
      list($loguserts, $passuserts) = mysql_fetch_array($sql);
      mysql_free_result($sql);
    } else {
      echo '<center>'._TEAMSPEAKCONNECT.'</center>';
      $connect = false;
    }
  } else {
    echo '<center>'._TEAMSPEAKCONNECT.'</center>';
    $connect = false;
  }
  //
  
  // Start Script
  if ($connect) {
    if (isset($tsdisplaymod) && $tsdisplaymod == '0') {
      //Variables de la connexion
      $ts = array(
                  'ip'        =>  $ipteamspeak,
                  'port'      =>  $portteamspeak,
                  'queryport' =>  $tsqueryport,
                  'name'      =>  $nameserv,
                  );
      $loginname    = '';
      $nickname     = '';
      $chhashid     = 0;
      $plhashid     = 0;
      $subchhashid  = 0;
      $imgpath = 'modules/Teamspeak/images/icones';
      
      include(dirname(__FILE__).'/tsfuncties.php');
      
      //Connexion avec le serveur
      $cmd = "cl " . $ts['port'] . "\nquit\n";
      $int_cmd = "pl " . $ts['port'] . "\nquit\n";
      $connection = @fsockopen ($ts['ip'], $ts['queryport'], &$errno, &$errstr, 1);
      if (!$connection) {
        echo '<center>'._TEAMSPEAKCONNECT.'</center>';
      } else {
        @fputs($connection,$cmd, strlen($cmd));
        while($channeldata = @fgets($connection, 4096)) {	
          $channeldata = explode("	", $channeldata);
          if(isset($channeldata[5]) && $channeldata[5] !== "name") {
            if($channeldata[2] > -1) { // Sub-Channel
              $subchhash[$subchhashid] = $channeldata[3] . ";" . $channeldata[5] . ";" . $channeldata[6]  . ";" . $channeldata[0] . ";" . $channeldata[2];
              $subchhashid++;
            } else { //Channel
              $chhash[$chhashid] = $channeldata[3] . ";" . $channeldata[5] . ";" . $channeldata[6]  . ";" . $channeldata[0];
              $chhashid++;
            }
      	
            //Connexion avec le serveur
            $int_connection = @fsockopen ($ts['ip'], $ts['queryport'], &$errno, &$errstr, 1);
            if (!$int_connection) {
              echo '<center>'._TEAMSPEAKCONNECT.'</center>';
            } else {
              @fputs($int_connection,$int_cmd, strlen($int_cmd));
              while($userdata = @fgets($int_connection, 4096)) {
                $userdata = explode("	", $userdata);
                if(isset($userdata[14]) && $userdata[1] == $channeldata[0]) {  //Player
                  $plhash[$plhashid] = $userdata[11] . ";" . $userdata[10] . ";" . $userdata[14] . ";" . $userdata[12] . ";" . $userdata[1];
                  $plhashid++;
                }
              }
              @fclose($int_connection);
            }
          }
        }
        @fclose($connection);
      }
       
      echo '<table style="margin-left: auto; '.
                         'margin-right: auto; '.
                         'text-align: left; '.
                         'background: '. $bgcolor3 .'; '. 
                         'border: 1px solid '. $bgcolor3 . ';" '.
                         'width="80%" cellpadding="2" cellspacing="1">'."\n".
            '<tr style="background: '. $bgcolor3 . ';">'."\n".
              '<td style="width: 100%;" align="center">'.
                //'<b><big>'. $ts['name'] .'</big></b>'.
                '<b><big>'; displaySelectServerList(&$serverList, $id) ;echo'</big></b>'.
              '</td>'.
            '</tr>'."\n".
            '<tr><td>'."\n";
              
              if(isset($chhash)) {
                rsort($chhash);
                sort($chhash, SORT_NUMERIC);
              }
               
              if(isset($plhash)) {
                sort($plhash);
                rsort($plhash, SORT_NUMERIC);
              }
              
              if(isset($subchhash)) {
                rsort($subchhash);
                sort($subchhash, SORT_NUMERIC);
              }
      
              echo '<table style="margin-left: auto; '.
                         'margin-right: auto; '.
                         'text-align: left; '.
                         'background: '. $bgcolor3 .'; '. 
                         'border: 1px solid pink;" '.
                         'width="80%" cellpadding="2" cellspacing="1">'."\n".
                    '<tr style="background: ' . $bgcolor3 . ';">'."\n".
                      '<td style="width: 100%;" align="center"><small>'._MODTSVERSION.'</small></td>'.
                    '</tr>'."\n".
                    '<tr><td>'."\n";
      
                for($i=0; $i<$chhashid; $i++) {
                  $chhashdata = explode(";", $chhash[$i]);
                  
                  //Informatie echo'en...
                  echo '<br><img src="'.$imgpath.'/bullet_channel.gif" title="'.trim($chhashdata[1], '\x22\x27').'"/>&nbsp;' . trim($chhashdata[1], '\x22\x27');
                  echo ch_flags($chhashdata[2]);
                  echo "<br>\n";
         
                  //Sub-Channel Data
                  for($sub_i=0; $sub_i<$subchhashid; $sub_i++) {
                    $subchhashdata = explode(";", $subchhash[$sub_i]);
                    
                    if($chhashdata[3] == $subchhashdata[4]) { 
                      //Sub-Channel Informatie echo'en...
                      echo '<img src="'.$imgpath.'/bullet_subchannel.gif" title="'.trim($chhashdata[1], '\x22\x27').'"/>&nbsp;' . trim($subchhashdata[1], '\x22\x27');
                      echo "<br>\n";
                      
                      //Playerdata in subchannel...
                      getPlayersDatas($plhashid, $plhash, $subchhashdata, true);
                    }
                  }
         
                  //Playerdata...
                  getPlayersDatas($plhashid, $plhash, $chhashdata);
                }
  
                $userts = rawurlencode($user[2]);
                $loguserts  = rawurlencode($loguserts);
                
                  echo '</td></tr>'."\n".
              '</table>'."\n";
                
            // starting encode connection' string
            $connectionString = array();
            $connectionString[0] = 'teamspeak://'.$ipteamspeak.':'.$portteamspeak;
            $connectionString[1] = '?nickname=';
            $connectionString[2] = '';
            $connectionString[3] = '';
            if (!empty($loguserts) && !empty($passuserts)) {
              $connectionString[2] = '?loginname='.$loguserts;
              $connectionString[3] = '?password='.$passuserts;
            }
            $connectionString[31] = '';
            if (!empty($passteamspeak)) {
              $connectionString[31] = '?password='.$passteamspeak;
            }
            $connectionString[4] = '';
            $connectionString[5] = '';
            if (!empty($tschannel)) {
              $connectionString[4] = '?channel='.$tschannel;
              if (!empty($tschannelpassword)) {
                $connectionString[5] = '?channelpassword='.$tschannelpassword;
              }
            }
            //  
                
            echo '</td></tr><tr><td>'.
              '<a href="javascript:void(0);" onclick="location.href=\''. $connectionString[0].$connectionString[1].$connectionString[2].$connectionString[3].$connectionString[4].$connectionString[5] .'\'">'."\n".
                '<font size=2><center>'. _ENTERIN .'</center></font>'."\n".
              '</a><br/>'.
              '<br><center><a href="javascript:history.back();"><b>'._BACK.'</b></a><br></center>'."\n".
            '</td>'.
          '</tr>'."\n".
        '</table>'."\n";
    } else { // display ts viewer
      echo '<table style="margin-left: auto; '.
                         'margin-right: auto; '.
                         'text-align: left; '.
                         'background: '. $bgcolor3 .'; '. 
                         'border: 1px solid '. $bgcolor3 . ';" '.
                         'width="80%" cellpadding="2" cellspacing="1">'."\n".
            '<tr style="background: '. $bgcolor3 . ';">'."\n".
              '<td style="width: 100%;" align="center">'.
                '<b><big>'; displaySelectServerList(&$serverList, $id) ;echo'</big></b>'.
              '</td>'.
            '</tr>'."\n".
            '<tr><td>'."\n";
      include(
                'http://www.tsviewer.com/ts_viewer_pur.php?ID='.$idtsviewer.
                '&bg=&type=&type_size=11&type_family=1&info=1&channels=1&users=1&type_s_weight=normal'.
                '&type_s_style=normal&type_s_variant=normal&type_s_decoration=none&type_s_weight_h=bold'.
                '&type_s_style_h=normal&type_s_variant_h=normal&type_s_decoration_h=none&type_i_weight=normal'.
                '&type_i_style=normal&type_i_variant=normal&type_i_decoration=none&type_i_weight_h=bold'.
                '&type_i_style_h=normal&type_i_variant_h=normal&type_i_decoration_h=none&type_c_weight=normal'.
                '&type_c_style=normal&type_c_variant=normal&type_c_decoration=none&type_c_weight_h=bold'.
                '&type_c_style_h=normal&type_c_variant_h=normal&type_c_decoration_h=none'.
                '&type_u_weight=normal&type_u_style=normal&type_u_variant=normal'.
                '&type_u_decoration=none&type_u_weight_h=bold&type_u_style_h=normal'.
                '&type_u_variant_h=normal&type_u_decoration_h=none'
              );
      echo '</td></tr></table>';
    }
  } else {
    echo '<center>'._TEAMSPEAKCONNECT.'</center>';
  }
  //
  closetable();
  
} else {
  opentable();
  echo '<br><br><center>Module reservé<br><br><a href="javascript:history.back();"><b>'._BACK.'</b></a><br><br></center>';
  closetable();
}

/**
 * Add by donald
 */ 
function displaySelectServerList(&$list, $id) {
  echo '<select name="ServerSelectBox" onchange="changeDisplayedServer(this.options[this.selectedIndex].value);" style="width: 80%;">';
  foreach ($list as $key => $value) {
    $selected = '';
    if ($value['id'] == $id) {
      $selected = 'selected="selected"';
    }
    echo '<option value="'.$value['id'].'" '.$selected.' >'.$value['nameserv'].'</option>';
  }
  echo '</select>';
}

/**
 * Add by Donald
 */ 
 function getPlayersDatas($hashId, $player_hash, $channel_hash, $addTab=false) {
  //Playerdata...
  for($int_i=0; $int_i<$hashId; $int_i++) {
    $plhashdata = explode(";", $player_hash[$int_i]);
    if($plhashdata[4] == $channel_hash[3]) {
      if ($addTab) { echo '&nbsp;&nbsp;&nbsp;&nbsp;'; }
      echo pl_status($plhashdata[3]);
      echo addslashes(htmlspecialchars(trim($plhashdata[2], "\x22\x27")));  
      echo '&nbsp;';
      echo pl_flags($plhashdata[0], $plhashdata[1]);
      echo "<br>\n";
    }
  }
 }

?>
