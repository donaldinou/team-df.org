<?php

/*
API NitroMatchs 1.0 - 07/06/2007 - SekYo
destroy.php
Supprime une team
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident();
echo post_file("teams/destroy", $_POST);

	
	
?>
