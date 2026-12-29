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
 * @todo : Config file to dsplay choosen images
 */

/**
 * CHANGELOG:
 *    4.1.4 
 *      14/05/08    ->    centrage des composants
 *      14/05/08    ->    gestion i18n 
 *      14/05/08    ->    optimisation du code pour publication (le code inutile sa va un peu -_-'! Faites attention quand vous codez)
 *    4.2.1
 *      15/05/08    ->    pré-gestion multiTS 
 *      15/05/08    ->    libération des pointeurs mémoires  
 *    4.3.2
 *      28/09/08    ->    Gestion du log en anonyme  
 */ 


if (eregi("blok.php", $_SERVER['PHP_SELF'])) {
  die ("You cannot open this page directly");
}

global $nuked, $language, $bgcolor3,$bgcolor1, $user;
include('modules/Teamspeak/lang/'.$language.'.lang.php');

if(!$user) {
  $visiteur="0";
} else { 
  $visiteur=$user[1];
}

// vars
$loginname  = '';
$nickname   = '';	

$query = 'SELECT active FROM '. $nuked['prefix'] ._block.' WHERE module = \'Teamspeak\'';
$sql2 = mysql_query($query);
if ($sql2) {
  list($active) = mysql_fetch_array($sql2);
} else {
  echo _TEAMSPEAKERROR;
}
mysql_free_result($sql2);

if (isset($active)) {
  
  $query = 'SELECT value FROM '.$nuked['prefix']._config . ' WHERE name = \'idactivets\';';
  $sql = mysql_query($query);
  list($id) = mysql_fetch_array($sql);
  
  $query = 'SELECT value FROM '.$nuked['prefix']._config . ' WHERE name = \'istsviewerimage\';';
  $sql = mysql_query($query);
  list($istsviewerimage) = mysql_fetch_array($sql);
  
  $query =  'SELECT ipteamspeak, portteamspeak, passteamspeak, tschannel, tschannelpassword, nameserv, idtsviewer '.
            'FROM '. $nuked['prefix']._teamspeak . ' '.
            'WHERE id = '.$id.';';
	$sql = mysql_query($query);
	if ($sql) {
    list($ipteamspeak, $portteamspeak, $passteamspeak, $tschannel, $tschannelpassword, $nameserv, $idtsviewer) = mysql_fetch_array($sql);
      
    $query = 'SELECT loguserts, passuserts FROM '. USER_TABLE . ' WHERE id = \''. $user[0] .'\';';
    $sql = mysql_query($query);
      
    if ($sql) {
      list($loguserts, $passuserts) = mysql_fetch_array($sql);
	      
      echo('<br><center>'. _ENTERSERV .'</center>');
      //echo('<center><img src="modules/Teamspeak/images/link_to_teamspeak.gif"></center><br>');
      
      $userts = rawurlencode($user[2]);
      $tschannel = rawurlencode($tschannel);
      $loguserts  = urlencode($loguserts);
      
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
       
      addJavascript('functions');
      
      //define default form option
      $anonymChecked = 'checked="checked"';
      if (!empty($userts)) {
        $anonymChecked = '';
      }
      //
     
      if ($istsviewerimage == 'true') {
        echo '<img src="http://www.tsviewer.com/promotion/dynamic_sig/sig.php/clan160x283_cs/'.$idtsviewer.'.png" border="0" alt="" title="TSViewer Link" />';
      } else {
        echo('<br><center><strong>'. $nameserv .'</strong></center><br>');
      }
      
      echo '<center><a href="index.php?file=Teamspeak"><img src="modules/Teamspeak/images/enlignets.gif" border="0"></a></center><br>';
      echo '<div align="center"><form action="javascript:void(0);" method="post" id="chat" onsubmit="return connectTeamspeak();">'."\n".
              '<input name="tsname" id="tsname" type="text" value="'.$userts.'" size="35"/>&nbsp;</br>'."\n";
              if (!empty($loguserts) && !empty($passuserts)) {
                 echo '<input name="tsanonym" id="tsanonym" type="checkbox" '.$anonymChecked.' />'.
                    '<label for="tsanonym">'._ANONYMOUS.'</label>&nbsp;'."\n";
              }
              echo '<input name="tssubmit" id="tssubmit" type="submit" value="'._ENTERIN.'" />'."\n".
           '</form></div>';	
      //echo('<br><center><a href="http://xpload.ngservers.com/"><img src="modules/Teamspeak/images/locts2.gif" border="0"></center></a><br>');
      echo '</center>';
      
      echo '<script type="text/javascript">'."\n".
                'function connectTeamspeak() { '."\n".
                  'var login = document.getElementById(\'tsname\').value;'."\n".
                  'var anonym = true;'."\n".
                  'if (document.getElementById(\'tsanonym\')) {'."\n".
                     'anonym = document.getElementById(\'tsanonym\').checked;'."\n".
                  '}'."\n".
                  'if (!empty(login)) {'."\n".
                     'if (anonym) {'."\n".
                         'location.href = \''.
                           $connectionString[0].$connectionString[1].'\' + '.
                              'login + \''.
                           $connectionString[31].$connectionString[4].$connectionString[5].'\''.
                           ';'."\n".
                     '} else {'."\n".
                         'location.href = \''.
                           $connectionString[0].$connectionString[1].'\' + '.
                              'login + \''.
                           $connectionString[2].$connectionString[3].$connectionString[4].$connectionString[5].'\''.
                           ';'."\n".
                     '}'."\n".
                     'return true;' ."\n".
                  '} else { '."\n".
                      'alert(\''._TSNOLOGIN.'\'); '."\n".
                      'return false;'."\n".
                  '} '."\n".
                '} '."\n".
            '</script>';
      
      mysql_free_result($sql);
    } else {
      echo _TEAMSPEAKCONNECT;
    }
      
  } else {
    echo _TEAMSPEAKCONNECT;
  }
}

/**
 * Add by donald
 */ 
function addJavascript($file) {
  //echo '<script type="text/javascript" src="'.dirname(__FILE__).'/js/'.$file.'.js"></script>';
  include_once(dirname(__FILE__).'/js/'.$file.'.js');
}
	
?> 
