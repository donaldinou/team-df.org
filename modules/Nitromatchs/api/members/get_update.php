<?php
/*
API NitroMatchs 0.9 - 03/04/2007 - SekYo
get_update.php
Récupère du serveur GoMatch s'il y a besoin d'une synchronisation
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident("user");

$rs = mysql_query("SELECT * FROM ".$nuked['prefix']."_nitromatchs WHERE name='last_sync'");
if( $rs && $data = mysql_fetch_assoc($rs) )
{
	$_POST['date_sync'] = $data['value'];
}
echo post_file("members/get_update", $_POST);

?>