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
Administration du module - Options Nuked Klan
*/
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $language, $user, $nuked;
translate("modules/Nitromatchs/lang/" . $language . ".lang.php");
include_once("modules/Nitromatchs/libs/divers.php");
header("Content-Type:text/html; charset=iso-8859-1");
function save_form() {
	global $nuked;
	
	/* Ajout auto des Matchs au module Match de NK : Pas encore implémenté
	if( isset( $_POST['autoadd']) && $_POST['autoadd'] == "true" )
		mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('autoadd_match', '1')");
	else
		mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('autoadd_match', '0')");
	*/
	if( isset( $_POST['server'] ) )
		mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('server', '".$_POST['server']."')");
	if( isset( $_POST['def_tab'] ) )
		mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('def_tab', '".$_POST['def_tab']."')");	
}

function view_form() {	
	global $nuked, $tab_prefs;
	$autoadd_checked = "";
	/* Ajout auto des Matchs au module Match de NK : Pas encore implémenté
	if( $tab_prefs['autoadd_match'] == '1' )
		$autoadd_checked = "checked";
	*/
	$sel = Array();
	$sel[$tab_prefs['def_tab']] = 'selected';
	echo "<h3>"._ADMIN_NK_TITLE ."</h3>\n";
	global $file;
	
	
	echo "	<table width='80%' border='0'>";
	/* Ajout auto des Matchs au module Match de NK : Pas encore implémenté
	echo "<tr><td align='right' width='40%'>"._ADMIN_NK_AUTOADD." : </td>"
		."<td><input type='checkbox' name='autoadd' id='autoadd' value='1' $autoadd_checked/></td></tr>";
	*/
	echo "<tr title='"._ADMIN_NK_DEFSERVER_TOOLTIP."' id='tr_defserver'><td align='right' width='40%'>"._ADMIN_NK_DEFSERVER." : </td>"
	."<td><input type='text' name='server' id='server' value='".$tab_prefs['def_server']."' size='21'/></td></tr>";
	
	echo "<tr title='"._ADMIN_NK_DEFTAB_TOOLTIP."' id='tr_deftab'><td align='right' width='40%'>"._ADMIN_NK_DEFTAB." : </td>"
	."<td><select id='def_tab' size='1'><option value='1' ".$sel[1].">"._NM_SEARCH."</option><option value='2' ".$sel[2].">"._NM_GESTION."</option><option value='3' ".$sel[3].">"._NM_MAIL."</option><option value='4' ".$sel[4].">"._NM_NEWS."</option></select></td></tr>";
	echo "<tr><td colspan='2'>&nbsp;</td></tr><tr><td colspan='2' align='center'><input type='button' name='nk_save' id='nk_save' value='"._NM_SAVE."'/></td></tr></table>";
}



if ( check_admin() == true )
{
	switch($op)
	{
		case "save":
			save_form();
		default:
			load_prefs();
			view_form();
			break;
	}
}

?>
