<?php
/*
API NitroMatchs 1.0 - 12/06/2007 - SekYo
confirmer.php
Valider la réponse d'une team à un match
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("matches/confirm", $_POST);

?>
