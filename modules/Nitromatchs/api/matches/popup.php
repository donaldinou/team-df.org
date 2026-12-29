<?php
/*
API NitroMatchs 1.0 - 08/06/2007 - SekYo
popup.php
Affiche les détails d'un match à partir de son ID
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident("user");
echo post_file("matches/popup", $_POST);

?>
