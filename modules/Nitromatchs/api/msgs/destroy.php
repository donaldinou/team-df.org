<?php
/*
API NitroMatchs 0.9 - 03/04/2007 - SekYo
msgs_destroy.php
Supprime un message
*/
header("Content-Type: text/xml");
include_once("modules/Nitromatchs/libs/lib_xml.php");
include_once("modules/Nitromatchs/libs/divers.php");



add_ident("user");
echo post_file("msgs/destroy", $_POST);
	
?>
