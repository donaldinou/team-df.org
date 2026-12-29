<?php

/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
get_countries.php
Récupère du serveur MatchMonitor ou de la table nuked_nitromatchs la liste des pays
*/

if ( isset($_GET['html']) && $_GET['html'] == "true" ) {
	$html = "true";
	header("Content-Type:text/html; charset=iso-8859-1");
}
else {
	$html = "false";
	header("Content-Type: text/xml");
}
	
	
global $user,$file;
include_once("modules/$file/libs/lib_xml.php");


if ( isset($_GET['force_update']) && $_GET['force_update'] == "true" ) {
	echo open_file("countries/list");
}
else {
	$rs = mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='countries_list'");
	if( $rs && $data = mysql_fetch_assoc($rs) ) {
		echo stripslashes($data['value']);
	}
	else {
		// Si ca existe pas dans la base, on force a aller le chercher sur le serveur
		Header("Location: index.php?file=$file&nuked_nude=api/get_countries&force_update=true&html=$html");
	}	
}

?>
