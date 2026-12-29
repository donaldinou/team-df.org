<?php
/*
API NitroMatchs 1.0 - 07/06/2007 - SekYo
mylist.php
Renvoie la liste des teams appartenant à un compte
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("teams/mylist", $_POST);

?>
