<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
members_create.php
Créé un compte MatchMonitor
*/
header("Content-Type: text/xml");
global $user,$file;
include_once("modules/$file/libs/lib_xml.php");

if (!$user)
	$visiteur = 0;
else
	$visiteur = $user[1];
	
if( $visiteur > 8 ) {
	echo post_file("members/create", $_POST);
}

	
?>
