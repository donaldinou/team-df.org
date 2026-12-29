<?php
/*
API NitroMatchs 1.0 - 17/05/2007 - SekYo
accepter.php
Accepte une proposition de match
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
		
add_ident("user");
echo post_file("matches/accept", $_POST);

	
?>
