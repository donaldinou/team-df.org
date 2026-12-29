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
Administration du module - Maintenance
*/
if (!defined("INDEX_CHECK"))
{
	die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 
header("Content-Type:text/html; charset=iso-8859-1");
global $language, $user, $nuked;
translate("modules/Nitromatchs/lang/" . $language . ".lang.php");
include_once("modules/Nitromatchs/libs/divers.php");


function view_infos() {
	global $file;
	
	echo "<h3>"._ADMIN_MAINT_TITLE."</h3><div align='justify'>"._ADMIN_MAINT_TITLE_DETAILS."</div>";

	echo "<br/><h4>"._ADMIN_MAINT_SYNC_TITLE."</h4><div align='justify'>"._ADMIN_MAINT_SYNC_TITLE_DETAILS."</div>";
	echo "<br/><div align='center'><input type='button' id='go_sync' value='"._NM_CONTINUE."'/></div><br/>";
	echo "<div id='sync'></div><br/>";
	
	echo "<h4>"._ADMIN_MAINT_REINSTALL."</h4><p align='justify'>"._ADMIN_MAINT_REINSTALL_DETAIL."</p>";
	echo "<div align='center'><a href='index.php?file=$file&page=install&op=reinstall'>"._ADMIN_MAINT_REINSTALL_BUTTON."</a><br/><br/></div>";
}


if ( check_admin() == true )
{
	switch($op)
	{
		default:
			view_infos();
			break;
	}
}
?>
