<?php
/*
API NitroMatchs 1.0 - 08/06/2007 - SekYo
search.php
Effectue une recherche de match basée sur un ensemble de critères
*/
global $file;
header("Content-Type: text/xml");
include_once("modules/$file/libs/lib_xml.php");
include_once("modules/$file/libs/divers.php");
add_ident("user");
echo post_file("matches/search", $_POST);

	
?>
