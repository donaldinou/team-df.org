<?php
/*
API NitroMatchs 1.0 - 12/06/2007 - SekYo
destroy.php
Supprimer un match
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("matches/destroy", $_POST);

?>
