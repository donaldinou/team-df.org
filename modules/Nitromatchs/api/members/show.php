<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
show.php
Renvoie les infos détaillée d'un compte MM
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident();
echo post_file("members/show", $_POST);

?>
