<?php
/*
API NitroMatchs 1.0 - 12/06/2007 - SekYo
mylist.php
Récupère la liste des matchs enregistrés par un compte
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");

add_ident("user");
echo post_file("matches/mylist", $_POST);

?>
