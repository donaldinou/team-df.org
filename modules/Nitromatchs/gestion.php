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
Page principale - Gestion des Matchs
*/
if (!defined("INDEX_CHECK"))
{
	die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 
header("Content-Type:text/html; charset=iso-8859-1");
global $language, $user, $nuked;
translate("modules/$file/lang/" . $language . ".lang.php");
include_once("modules/$file/libs/divers.php");


function view_list()
{
	global $tab_prefs,$file,$bgcolor2;
	
	
	echo "<h3>"._GESTION_TITLE."</h3><div align='justify'>"._GESTION_TITLE_DETAILS."</div>";
	echo "<div id='div_mymatch'></div>";
	echo "<div id='div_other'></div>";
}

if ( check_level() == true )
{
	switch($op)
	{
		default:
			view_list();
			break;
	}
}
?>
