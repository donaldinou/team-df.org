<?php
/*
API NitroMatchs 1.0 - 08/06/2007 - SekYo
get_gameprefs.php
Renvoie les filtres de recherche lié à un jeu
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("gameprefs/list", $_POST);
?>
