<?php
/*
API NitroMatchs 1.0 - 12/06/2007 - SekYo
list.php
Récupère la liste des réponses de matchs d'un compte
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident("user");
echo post_file("matches/list", $_POST);

?>
