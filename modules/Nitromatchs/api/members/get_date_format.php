<?php
/*
API NitroMatchs 1.0 - 07/06/2007 - SekYo
get_date_format.php
Retourne le format de date utilisé par un compte MM
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("members/get_date_format", $_POST);

?>
