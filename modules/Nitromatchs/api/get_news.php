<?php
/*
API NitroMatchs 1.0 - 06/06/2007 - SekYo
news_list.php
Récupère du serveur MatchMonitor les 10 dernières news
*/
header("Content-Type: text/xml");
global $file;
include_once("modules/$file/libs/lib_xml.php");

$_POST['nb_news'] = 10;

echo post_file("news/list", $_POST);
?>
