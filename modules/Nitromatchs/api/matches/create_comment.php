<?php
/*
API NitroMatchs 1.0 - 17/05/2007 - SekYo
create_comment.php
Ajoute un commentaire à un match
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
		
add_ident("user");
echo post_file("com_match/create", $_POST);

	
?>
