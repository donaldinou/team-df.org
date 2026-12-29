<?php
/*
API NitroMatchs 1.0 - 05/06/2007 - SekYo
get_time_zone.php
Récupère du serveur MatchMonitor la liste des fuseaux horaires supportés
*/

header("Content-Type: text/xml");
global $user,$file;
include_once("modules/$file/libs/lib_xml.php");

echo open_file("members/get_time_zone");
?>
