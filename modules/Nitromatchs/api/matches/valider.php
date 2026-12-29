<?php
/*
API NitroMatchs 0.9.5 - 17/05/2007 - SekYo
valider.php
Valide un match joué
*/
header("Content-Type: text/xml");
include_once("modules/Nitromatchs/libs/lib_xml.php");
include_once("modules/Nitromatchs/libs/divers.php");


add_ident("user");
echo post_file("matches/validate", $_POST);

?>
