<?php
/*
API NitroMatchs 1.0 - 07/06/2007 - SekYo
update.php
Met a jour les infos d'un compte MM
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident();
echo post_file("members/update", $_POST);
?>
