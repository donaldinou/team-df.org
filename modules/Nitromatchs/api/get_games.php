<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
get_games.php
Récupère du serveur MatchMonitor ou de la table nuked_nitromatchs la liste des jeux
*/

if ( isset($_GET['html']) && $_GET['html'] == "true" ) {
	$html = "true";
	header("Content-Type:text/html; charset=iso-8859-1");
}
else {
	$html = "false";
	header("Content-Type: text/xml");
}
global $file;
include_once("modules/$file/libs/lib_xml.php");


if ( isset($_GET['force_update']) && $_GET['force_update'] == "true" ) {
	echo htmlentities(open_file("games/list"));
}
else {
	$rs = mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='games_list'");
	if( $rs && $data = mysql_fetch_assoc($rs) ) {
		echo html_entity_decode(stripslashes($data['value']));
	}
	else {
		// Si ca existe pas dans la base, on force a aller le chercher sur le serveur
		Header("Location: index.php?file=$file&nuked_nude=api/get_games&force_update=true&html=$html");
	}	
}

	
?>
