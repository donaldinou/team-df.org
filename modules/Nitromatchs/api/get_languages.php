<?php
/*
API NitroMatchs 1.0 - 05/06/2007 - SekYo
get_lang.php
Récupère du serveur MatchMonitor la liste des langues supportées
*/

header("Content-Type: text/xml");
global $user,$file;
include_once("modules/$file/libs/lib_xml.php");

echo open_file("members/get_languages");
?>
