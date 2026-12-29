<?php
/*
API NitroMatchs 1.0 - 07/06/2007 - SekYo
mylist.php
Renvoie les informations détaillées d'une team
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("teams/show", $_POST);

	
?>
