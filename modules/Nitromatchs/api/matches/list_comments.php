<?php
/*
API NitroMatchs 1.0 - 17/05/2007 - SekYo
list_comments.php
Récupère les commentaires d'un match
*/
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
		


header("Content-Type: text/xml");
add_ident("user");
echo post_file("com_match/list", $_POST);

?>
