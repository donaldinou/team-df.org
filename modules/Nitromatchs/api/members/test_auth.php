<?php
/*
API NitroMatchs 1.0 - 05/06/2007 - SekYo
test_auth.php
Permet de tester si un couple login/password est reconnu par MatchMonitor
*/

header("Content-Type: text/xml");
global $user,$file;


if (!$user)
	$visiteur = 0;
else
	$visiteur = $user[1];
	
if( $visiteur > 8 ) {
	include_once("modules/$file/libs/lib_xml.php");
	echo post_file("members/test_auth", $_POST);
}
	
?>
