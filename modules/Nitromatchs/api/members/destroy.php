<?php
/*
API NitroMatchs 0.9.5 - 05/07/2007 - SekYo
members_destroy.php
Supprime un compte GoMatch
*/
header("Content-Type: text/xml");

include_once("./modules/Nitromatchs/libs/lib_xml.php");
include_once("./modules/Nitromatchs/libs/divers.php");

add_ident();
echo post_file("members/destroy", $_POST);


	
?>
