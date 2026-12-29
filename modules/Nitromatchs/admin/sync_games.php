<?php
/*
NitroMatchs 1.0 - 06/06/2007 - SekYo
sync_games.php
Sauvegarde dans la base _nitromatchs la liste des jeux
*/
global $file;
include_once("modules/$file/libs/divers.php");

if( check_admin() == true )
{
	global $nuked;
	if( empty($_POST['games'] ) ) {
		echo "_ERROR";
		return ;
	}
	mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('games_list', '".addslashes($_POST['games'])."')") or die( "_ERROR");
	echo "_OK";
}	mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('last_sync', '".date("Y-m-d H:i:s")."')");
?>
