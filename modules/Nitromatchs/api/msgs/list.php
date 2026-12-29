<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
news_list.php
Récupère du serveur MatchMonitor les messages
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident("user");
echo post_file("msgs/list", $_POST);
mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('last_msgs', '".date("Y-m-d H:i:s")."')");
?>

