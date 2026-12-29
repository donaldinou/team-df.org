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
 *      14/05/08    ->    correctif fonction add_ban
 *      14/05/08    ->    optimisation du code pour publication 
 *    4.2.2
 *      15/05/08    ->    pré-gestion multiTS 
 *      15/05/08    ->    libération des pointeurs mémoires   
 *      16/05/08    ->    gestion mise à jour en ligne 
 *    4.3.1
 *      16/05/08    ->    Gestion TSView et des préférences  
 *    4.3.2
 *      28/09/08    ->    Gestion du password serveur.  
 */  


if (!defined("INDEX_CHECK")) {
    die ("<center>You cannot open this page directly</center>");
}

$ModName = basename( dirname( __FILE__ ) );

if ($user[1]>=admin_mod($ModName)) {
  include("modules/Teamspeak/lang/".$language.".lang.php");
  
  /**
   * Edit by Donald 
   * @since 4.0.1
   */ 
  function main()
  {
      global $nuked, $langname, $bgcolor3;
      
      opentable();
      displayHeadMenu();
      
      $query = 'SELECT value FROM '. $nuked['prefix']._config .' WHERE name= \'idactivets\';';
      $sql = mysql_query($query);
      list($idactivets) = mysql_fetch_array($sql);
      mysql_free_result($sql); 
      
      $query =  'SELECT id, tschannelpassword, tschannel, tsqueryport, nameserv, ipteamspeak, portteamspeak, passteamspeak ' .
                'FROM '. $nuked['prefix']._teamspeak .';';
  	  $sql = mysql_query($query); 
  	  if ($sql || mysql_num_row($sql) != 0) {
        echo '<form method="post" action="index.php?file=Teamspeak&page=admin&op=add_defaultts">';
        echo '<table width="100%" border="0" cellspacing="0" cellpadding="3">' ."\n".
                '<tr><td align="center" bgcolor="'.$bgcolor3.'"><b>'._NAMESERV.'</b></td>' ."\n".
                    '<td align="center" bgcolor="'.$bgcolor3.'"><b>'._IP.'</b></td>' ."\n".
      	            '<td align="center" bgcolor="'.$bgcolor3.'"><b>'._SHORTPASS.'</b></td>' ."\n".
      	            '<td align="center" bgcolor="'.$bgcolor3.'"><b>'._EDITTS.'</b></td>'."\n".
      	            '<td align="center" bgcolor="'.$bgcolor3.'"><b>'._SHORTDEL.'</b></td>'."\n".
                    '<td align="center" bgcolor="'.$bgcolor3.'"><b>'._DEFAULTTS.'</b></td></tr>'."\n";
      	            
        while ($result = mysql_fetch_array($sql)) {
          list($id, $tschannelpassword, $tschannel, $tsqueryport, $nameserv, $ipteamspeak, $portteamspeak, $passteamspeak) = $result;
          
          $checked = '';
          if ($id == $idactivets) {
            $checked = 'checked="checked"'; 
          }
          
          $ispassword = _NO;
          if (!empty($passteamspeak)) {
            $ispassword = _YES;
          }
          
          echo '<tr><td align="center">'.$nameserv.'</td>' ."\n".
                   '<td align="center">'.$ipteamspeak.':'.$portteamspeak.'</td>' ."\n".
	                 '<td align="left"><center>'.$ispassword.'</center></td>' ."\n".
                   '<td align="center">'."\n".
	                   '<a href="index.php?file=Teamspeak&page=admin&op=display_tsserver&id='.$id.'">'.
                        '<img src="images/edit.gif" border="0" style="text-decoration:none" alt="'._EDIT.'" title="'._EDIT.'">'.
                     '</a>'."\n".
                   '</td>'."\n".
                   '<td align="center">'."\n".
	                   '<a href="index.php?file=Teamspeak&page=admin&op=del_tsserver&id='.$id.'">'.
                        '<img src="images/del.gif" border="0" style="text-decoration:none" alt="'._DEL.'" title="'._DEL.'">'.
                     '</a>'."\n".
                   '</td>'."\n".
                   '<td align="center">'."\n".
	                   '<input type="radio" name="default" value="'.$id.'" '.$checked.'/>'."\n".
                   '</td>'."\n";
               '</tr>'; 
        }
        echo '</table>';
        echo '<br/><br/><center><input type="submit" value="'._SEND.'"></center>' . "\n";
        echo '</form>';
        mysql_free_result($sql);
      } else {
        echo '<table width="70%" border="0" cellspacing="0" cellpadding="3">' . "\n" .
                '<tr><td>' . "\n" .
                  _NOTEAMSPEAK;
                '</td></tr>' . "\n" .
              '</table>';
      }
      echo '<br><center><a href="index.php?file=Admin"><b>'._BACK.'</b></a></center><br>' . "\n";
      
      displayFooterMenu();
      closetable();
  }
  
  /**
   * Add by Donald
   */     
  function add_defaultts($default) {
      global $nuked;
      
      opentable();
      
      $query =  'UPDATE '. $nuked['prefix']._config . ' ' .
                'SET value = \''.$default.'\' WHERE name = \'idactivets\';'; 
      $add = mysql_query($query);
      
      if ($add) {
        echo '<center><br><font size="3">'._ADDSUCCESS.'</center></font><br>';
      } else {
        echo '<center><br><font size="3">'._ADDERROR.'</center></font><br>';
      }
      
      closetable();
      
      redirect("index.php?file=Teamspeak&page=admin",2);
  }
  
  /**
   * Add by Donald
   */     
  function display_addserver() {
    global $nuked, $langname, $bgcolor3;
      
    opentable();
    displayHeadMenu(1);
      
    echo  '<br/>' .
          '<div align="center">' . "\n" .
              '<form method="post" action="index.php?file=Teamspeak&page=admin&op=add_tsserver">' . "\n" .
                '<input type="hidden" value="'.$id.'" name="id">' . "\n" .
                '<table width="70%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
                  '<tr><td align="left"><b>'._IP.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="ipteamspeak"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._PORT.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="portteamspeak"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._PASS.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="passteamspeak"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._TSCHANNEL.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="tschannel"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._PASSCHANNEL.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="tschannelpassword"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._TSQUERYPORT.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="tsqueryport"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._NAMESERV.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="nameserv"></td></tr>' . "\n" .
                  '<tr><td align="left"><b>'._IDTSVIEWER.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="" name="idtsviewer"></td></tr>' . "\n" .
                '</table>' . "\n" .
                '<br/>' .
                '<input type="submit" value="'._SEND.'">' . "\n" .
              '</form>' . "\n" .
          '</div>' . "\n" .
          '<br><center><a href="index.php?file=Teamspeak&page=admin"><b>'._BACK.'</b></a></center><br>' . "\n";
    
    displayFooterMenu();
    closetable();
  }
  
  /**
   * Add by Donald
   */     
  function display_tsserver($id)
  {
      global $nuked, $langname, $bgcolor3;
      
      opentable();
      displayHeadMenu(999);      
      
      $query =  'SELECT id, passteamspeak, tschannel, tschannelpassword, tsqueryport, nameserv, ipteamspeak, portteamspeak, idtsviewer ' .
                'FROM '. $nuked['prefix']._teamspeak . ' ' .
                'WHERE id = '.$id.';';
  	  $sql = mysql_query($query); 
  	  if ($sql || mysql_num_row($sql) != 0) {
        list($id, $passteamspeak, $tschannel, $tschannelpassword, $tsqueryport, $nameserv, $ipteamspeak, $portteamspeak, $idtsviewer) = mysql_fetch_array($sql);
    
        echo  '<br/>' .
              '<div align="center">' . "\n" .
                  '<form method="post" action="index.php?file=Teamspeak&page=admin&op=add_tsserver">' . "\n" .
                    '<input type="hidden" value="'.$id.'" name="id">' . "\n" .
                    '<table width="70%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
                      '<tr><td align="left"><b>'._IP.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$ipteamspeak.'" name="ipteamspeak"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._PORT.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$portteamspeak.'" name="portteamspeak"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._PASS.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$passteamspeak.'" name="passteamspeak"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._TSCHANNEL.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$tschannel.'" name="tschannel"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._PASSCHANNEL.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$tschannelpassword.'" name="tschannelpassword"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._TSQUERYPORT.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$tsqueryport.'" name="tsqueryport"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._NAMESERV.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$nameserv.'" name="nameserv"></td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._IDTSVIEWER.':&nbsp;&nbsp;</b></td><td align="right"><input type="text" value="'.$idtsviewer.'" name="idtsviewer"></td></tr>' . "\n" .
                    '</table>' . "\n" .
                    '<br/>' .
                    '<input type="submit" value="'._SEND.'">' . "\n" .
                  '</form>' . "\n" .
              '</div>' . "\n" .
      	      '<br><center>[ <b><a href="index.php?file=Teamspeak&page=admin&op=del_tsserver&id='.$id.'">'._DEL.'</a></b> ]</center>' . "\n";
        mysql_free_result($sql);
      } else {
        echo '<table width="70%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
                '<tr><td>' . "\n" .
                  _NOTEAMSPEAK;
                '</td></tr>' . "\n" .
              '</table>';
      }
      echo '<br><center><a href="index.php?file=Teamspeak&page=admin"><b>'._BACK.'</b></a></center><br>' . "\n";
      
      displayFooterMenu();
      closetable();
  }
  
  /**
   * Edit by Donald
   * @since 4.0.1
   */  
  function add_tsserver($id, $passteamspeak, $tschannel, $tschannelpassword, $tsqueryport, $nameserv, $ipteamspeak, $portteamspeak, $idtsviewer)
  {
      global $nuked;
      
      opentable();
      
      if (!empty($id)) {      
        $query = 'REPLACE INTO '. $nuked['prefix']._teamspeak . ' ' .
                    '(id, ipteamspeak, portteamspeak, passteamspeak, tschannel, tschannelpassword, tsqueryport, nameserv, idtsviewer) ' .
                 "VALUES ($id, '$ipteamspeak', '$portteamspeak', '$passteamspeak', '$tschannel', '$tschannelpassword', '$tsqueryport', '$nameserv', '$idtsviewer'); ";
      } else {
        $query = 'INSERT INTO '. $nuked['prefix']._teamspeak . ' ' .
                  '(ipteamspeak, portteamspeak, passteamspeak, tschannel, tschannelpassword, tsqueryport, nameserv, idtsviewer) ' .
                 "VALUES ('$ipteamspeak', '$portteamspeak', '$passteamspeak', '$tschannel', '$tschannelpassword','$tsqueryport', '$nameserv', '$idtsviewer');"; 
      }
      $add = mysql_query($query);
      
      if ($add) {
        echo '<center><br>'._ADDSUCCESS.'</center><br>';
      } else {
        echo '<center><br>'._ADDERROR.'</center><br>';
      }
      
      closetable();
      
      redirect("index.php?file=Teamspeak&page=admin",2);
  }
  
  /**
   * Edit by Donald: function del_com deleted!
   * @since 4.0.1 
   */ 
  function del_tsserver($id)
  {
      global $nuked;
      
      opentable();
      
      $query = 'DELETE FROM '.$nuked['prefix']._teamspeak.' WHERE id='.$id.';';
      $del = mysql_query($query);
      
      if ($del) {
        echo '<center><br>'._DELSUCCESS.'</center><br>';
      } else {
        echo '<center><br>'._DELERROR.'</center><br>';
      }
      
      closetable();
      
      redirect("index.php?file=Teamspeak&page=admin",2);
  }
  
  /**
   * Add by Donald
   */     
  function preferences() {
      global $nuked;
      $config = array();
      
      opentable();
      displayHeadMenu(2);   
      
      // get all servers
      $query =  'SELECT `id`, `nameserv` FROM '. $nuked['prefix']._teamspeak .';';
      $sql = mysql_query($query);
      while ($result = mysql_fetch_array($sql, MYSQL_ASSOC)) {
        $serverList[] = $result;
      }
      mysql_free_result($sql);
      //
      
      $query =  'SELECT name, value ' .
                'FROM '. $nuked['prefix']._config . ' ' .
                'WHERE name IN (\'tsdisplaymod\', \'istsviewerimage\', \'idactivets\'); ';
  	  $sql = mysql_query($query); 
  	  if ($sql || mysql_num_row($sql) != 0) {
        while ($result = mysql_fetch_array($sql)) {
          if ($result['name'] == 'tsdisplaymod') {
            $istsviewer = $result['value'];
          }
          if ($result['name'] == 'istsviewerimage') {
            $istsviewerimage = $result['value'];
          }
          if ($result['name'] == 'idactivets') {
            $idactivets = $result['value'];
          }
        }
        
        if (!isset($istsviewer) || !isset($istsviewerimage) || !isset($idactivets)) {
          echo '<table width="70%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
            '<tr><td>' . "\n" .
              _TEAMSPEAKLOAD;
            '</td></tr>' . "\n" .
          '</table>';
        } else {
          //Set the selected value
          switch ($istsviewer)
          {
            case 0:
              $selected1 = 'selected="selected"';
              $selected2 = '';
              break;
            
            case 1:
              $selected1 = '';
              $selected2 = 'selected="selected"';
              break;
          
            default:
              $selected1 = 'selected="selected"';
              $selected2 = '';
              break;
          }
          if ($istsviewerimage == 'true') {
            $active1 = 'checked="checked"';
            $active2 = '';
          } else {
            $active1 = '';
            $active2 = 'checked="checked"';
          }
          
          echo '<div align="center">' . "\n" .
                  '<form method="post" action="index.php?file=Teamspeak&page=admin&op=add_tsprefs">' . "\n" .
                    '<table width="80%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
                      '<tr><td align="left"><b>'._TSDISPLAYEDINBLOCK.':&nbsp;&nbsp;</b></td><td align="right">'.
                        '<select name="idactivets" style="width: 125px;">';
                          foreach ($serverList as $key => $value) {
                            if ($value['id'] == $idactivets) {
                              $serverSelected = 'selected="selected"';
                            } else {
                              $serverSelected = '';
                            }
                            echo '<option value="'.$value['id'].'" '.$serverSelected.'>'.$value['nameserv'].'</option>';
                          }
                        echo '</select>'.
                      '</td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._TSDISPLAYVIEWER.':&nbsp;&nbsp;</b></td><td align="right">'.
                        '<select name="tsdisplaymod" style="width: 125px;">'.
                          '<option value="0" '.$selected1.'>'._TSCLASSICAL.'</option>'.
                          '<option value="1" '.$selected2.'>'._TSVIEWER.'</option>'.
                        '</select>'.
                      '</td></tr>' . "\n" .
                      '<tr><td align="left"><b>'._TSDISPLAYSVIEWERIMAGE.':&nbsp;&nbsp;</b></td><td align="left">'.
                        '<input type="radio" name="istsviewerimage" value="true" id="tsyes" '.$active1.'/><label for="'._TSYES.'">'._TSYES.'</label><br/>'.
                        '<input type="radio" name="istsviewerimage" value="false" id="tsno"' .$active2.'/><label for="'._TSNO.'">'._TSNO.'</label>'.
                      '</td></tr>' . "\n" .
                    '</table>' . "\n" .
                    '<br/>' .
                    '<input type="submit" value="'._SEND.'">' . "\n" .
                  '</form>' . "\n" .
          '</div>' . "\n";
          mysql_free_result($sql);
        }
      } else {
        echo '<table width="70%" border="0" cellspacing="0" cellpadding="\">' . "\n" .
            '<tr><td>' . "\n" .
               _NOTEAMSPEAK;
            '</td></tr>' . "\n" .
        '</table>';
      }
      echo '<br><center><a href="index.php?file=Teamspeak&page=admin"><b>'._BACK.'</b></a></center><br>' . "\n";
      
      displayFooterMenu();
      closetable();
  }
  
  /**
   * Add by Donald
   */     
  function add_tsprefs($idactivets, $tsdisplaymod, $istsviewerimage) {
      global $nuked;
      
      opentable();
       
      $query = 'REPLACE INTO '. $nuked['prefix']._config . ' ' .
                    '(name, value) ' .
                "VALUES ('idactivets', '$idactivets'),".
                        "('tsdisplaymod', '$tsdisplaymod'),".
                        "('istsviewerimage', '$istsviewerimage');";
      $add = mysql_query($query);
      
      if ($add) {
        echo '<center><br><font size="3">'._ADDSUCCESS.'</center></font><br>';
      } else {
        echo '<center><br><font size="3">'._ADDERROR.'</center></font><br>';
      }
      
      closetable();
      
      redirect("index.php?file=Teamspeak&page=admin&op=preferences",2);
  }
  
  /**
   * Add by Donald
   * current_menu =>  0 = Server List
   *                  1 = Add      
   */     
  function displayHeadMenu($current_menu=0) {
    echo  '<center><h3>'.$text.'</h3></center>' . "\n";
    echo '<br/><div align="center">';
          if ($current_menu != 0) {
            echo '<a href="index.php?file=Teamspeak&page=admin">' . _MANAGESERV . '</a>';
          } else {
            echo '<b>'._MANAGESERV.'</b>';
          }
    echo ' | ';
          if ($current_menu != 1) {
            echo '<a href="index.php?file=Teamspeak&page=admin&op=display_addserver">' . _ADD . '</a>';
          } else {
            echo '<b>'._ADD.'</b>';
          }
    echo ' | ';
          if ($current_menu != 2) {
            echo '<a href="index.php?file=Teamspeak&page=admin&op=preferences">' . _TSPREFERENCES . '</a>';
          } else {
            echo '<b>'._TSPREFERENCES.'</b>';
          }
    echo '</div><br/><br/>';
  }
  
  function displayFooterMenu() {
    echo '<center>'._MODTSVERSION .' '.
            '<a href="#" onclick="javascript:window.open(\'http://nuked-klan.org/check/?lang=french&version=1.7.7\', \'Check\', \'toolbar=0,location=0,directories=0,status=0,scrollbars=
            ,resizable=0,copyhistory=0,menuBar=0,width=700,height=300,top=30,left=0\');return false">' .
              '<img style="border: 0pt none ;" src="images/update.gif" alt="" title="V‚rifier les mises … jour de nuked-klan">' . 
            '</a>'.
    '</center>';
  }
  
  switch ($op)
  {
    case 'main':
      main();
      break;
      
    case 'add_defaultts':
      add_defaultts($default);
      break;
    
    case 'display_addserver':
      display_addserver();
      break;
    
    case 'display_tsserver':
      display_tsserver($id);
      break;
  
    case 'add_tsserver':
      add_tsserver($id, $passteamspeak, $tschannel, $tschannelpassword, $tsqueryport, $nameserv, $ipteamspeak, $portteamspeak, $idtsviewer);
      break;
    
    case 'preferences':
      preferences();
      break;
      
    case 'add_tsprefs':
      add_tsprefs($idactivets, $tsdisplaymod, $istsviewerimage);
      break;
      
    case 'del_tsserver':
      del_tsserver($id);
      break;
  
    default:
      main();
      break;
  }
} else if($user[1] > 1) {
  echo"<br>"._NOENTRANCE."<br>";
} else{
  echo "<br>"._ZONEADMIN."<br>";
}

?>
