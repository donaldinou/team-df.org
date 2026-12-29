<?php
/*
NitroMatchs 1.0 - 06/06/2007 - SekYo
sync_countries.php
Sauvegarde dans la base _nitromatchs la liste des pays
*/
global $file;
include_once("modules/$file/libs/divers.php");
if( check_admin() == true )
{
	global $nuked;
	if( empty($_POST['pays'] ) ) {
		echo "_ERROR";
		return ;
	}
	mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('countries_list', '".addslashes($_POST['pays'])."')") or die( "_ERROR");
	echo "_OK";
}
?>
