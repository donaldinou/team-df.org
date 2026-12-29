<?php
// -------------------------------------------------------------------------//
// NitroMatchs Module written by SekYo                                      //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
/*
Page principale - Recherche d'un match
*/
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 
header("Content-Type:text/html; charset=iso-8859-1");
global $language, $user, $nuked;
translate("modules/$file/lang/" . $language . ".lang.php");
include_once("modules/$file/libs/divers.php");

function view_form()
{
	global $tab_prefs,$file,$bgcolor2;
	
	
	echo "<h3>"._SEARCH_TITLE."</h3><div align='justify'>"._SEARCH_TITLE_DETAILS."</div>";
	echo "<table width='90%' align='center' border='0'>"
			."<tr><td width='40%' align='right'><b>"._NM_GAME." : </b></td><td id='td_game'><select id='game' name ='game'><option value='-1'>"._NM_PLEASE_WAIT."</option></select></td>"
		."<tr><td width='40%' align='right'><b>"._NM_DATE." : </b></td><td><input type='text' id='date' name='date' size='10' value=''/></td></tr>"
		."<tr><td width='40%' align='right'><b>"._NM_HOUR." : </b></td><td><select id='heure' name='heure'><option value='-1'>"._NM_HOUR." </option>";
		for ( $i=0; $i < 24;  $i++)
		{
			echo "<option value='$i:00'>$i:00</option>";
			echo "<option value='$i:30'>$i:30</option>";
		}
	echo "</select></td></tr>";
	echo '</table>';
		
	if( empty( $tab_prefs['def_server'] ) )
	{
		$chk_oui = "";
		$chk_non = "checked";
		$disp_ip = "none";
		$disp_nitro = "visible";
		$val_serv  = "";
	}
	else
	{
		$chk_oui = "checked";
		$chk_non = "";
		$disp_ip = "visible";
		$disp_nitro = "none";
		$val_serv  = $tab_prefs['def_server'];
	}
	
	echo "<div id='div_gameprefs' align='center'></div>";
	echo "<table width='100%' align='center' border='0'>";
	echo '<tr><td align="center">'._SEARCH_MATCH_ADD_HASSERV.' <input type="radio" name="serv" value="1" '.$chk_oui.'/>'._NM_YES.'<input type="radio" name="serv" value="0" '.$chk_non.'/>'._NM_YES.'</td></tr>';
	echo '<tr><td align="center"><div id="info_serv" style="display:'.$disp_nitro.';">'._SEARCH_MATCH_ADD_RENT.'</div>';
	echo '<div id="ip_serv"  style="display:'.$disp_ip.';">'._SEARCH_MATCH_ADD_SERVIP.' : <input type="text" name="server_ip" id="server_ip"  size="24" value="'.$val_serv.'"/><br/>'._NM_PASSWORD.' : <input type="text" name="server_password" id="server_password"  size="12" value=""/></div></td></tr></table>';
	echo "<br/><div align='center'><input type='button' value='"._SEARCH_MATCH_ADD."' id='bton_match_save'/></div><br/>";
	echo "<div id='div_results' align='center'></div>";
}

if( check_level() == true )
{
	switch($op)
	{
		default:
			load_prefs();
			view_form();
			break;
	}
}
?>
