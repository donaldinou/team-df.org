<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
update.php
Modifie les informations d'une team MM
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident();
echo post_file("teams/update", $_POST);

?>
