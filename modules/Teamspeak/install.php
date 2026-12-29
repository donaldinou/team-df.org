<?php
//-------------------------------------------------------------------------//
//  Nuked-KlaN - PHP Portal                                                //
//  http://www.nuked-klan.org                                              //
//-------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify   //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.         //
//-------------------------------------------------------------------------//
//	Fichier		: Module Team Speak 2									   //
//	Copyright	: (C) 2005 Clan 17eC									   //
//	Email		: speeed@17ec.net										   //
//	Site Web	: http://www.17ec.net									   //
//																		   //
//  Module de conection team speak 2 by speed               	           //
//	Module 100% gratuit pour conseil ou modif speed@17ec.net               //
//-------------------------------------------------------------------------//

if (is_file('nuked.php')){include('nuked.php');}
else{die('install.php must be near nuked.php');}


function style()
{
echo"<!DOCTYPE HTML PUBLIC \"-//W3C//DTD HTML 4.0 Transitional//EN\">
<html>
<head><title>Nuked-KlaN 1.6</title>
<style>
H3{color:#666666;font-size:18px;font-weight:bold;font-family:Arial, verdana, Sans serif;line-height:0px;}
a:link,a:visited,a:hover,a:active{color:#666666;font-size:12px;font-weight:bold;font-family:Arial, verdana, Sans serif;}
BODY{background-color:#CCCCCC;color:#333333;font-family:arial,verdana, sans serif;}
INPUT{background-color:#999999;color:#FFFFFF;border: solid 1 rgb( 0 0 0);}
SELECT{background-color:#999999;color:#FFFFFF;border: solid 1 rgb( 0 0 0);}
.barre{width:1px;background-color:white;align:left;}
</style>
</head>
<body bgcolor=\"#CCCCCC\" topmargin=\"30\" marginheight=\"30\" leftmargin=\"20\" marginwidth=\"20\"><a name=\"top\">&nbsp;</a>";
}



function index(){

style();

echo"	<br><center><img src=\"http://rvs.17ec.net/ban.gif\"><br><b>Do you want install Nuked Teamspeak ?</b><br><br>
	<input type=\"button\" name=\"yes\" onclick=\"document.location.href='install.php?op=update';\" value=\"Confirm\">
	<input type=\"button\" name=\"No\" onclick=\"document.location.href='install.php?op=nan';\" value=\"Cancel\">
	</center>";

}



function update()
{
global $nuked;

style();

$sql = "DROP TABLE IF EXISTS $nuked[prefix]"._ts."";
$req=mysql_query($sql);

$sql="CREATE TABLE $nuked[prefix]"._ts."(
  id int(1) NOT NULL auto_increment,
  tsip varchar(40) NOT NULL default '0',
  tspass varchar(40) NOT NULL default '',
  tscom varchar(255) NOT NULL default '',
  PRIMARY KEY  (id)
) TYPE=MyISAM;";
	$req=mysql_query($sql);


$sql=mysql_query("SELECT nom FROM $nuked[prefix]"._modules." WHERE nom='Teamspeak'");
$test=mysql_num_rows($sql);
if($test==0){
$sql=mysql_query("INSERT INTO $nuked[prefix]"._modules." (id, nom, niveau, admin) VALUES ('', 'Teamspeak', 0, 9);");
}

echo"	<center><br><br><b>Nuked Faqs installed successfully.<br>Remove install.php from your FTP.</b><br><br></center>";
	redirect('index.php',2);
}



function nan(){

style();

echo"<center><br><b>Install canceled...<br><br></center>";
redirect('index.php',2);
}



switch($op){
	case"index":
	index();
	break;

	case"update":
	update();
	break;

	case"nan":
	nan();
	break;

	default:
	index();
	break;
}


?>
