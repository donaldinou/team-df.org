<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
/*
* Nitromatchs Blok page by SekYo
*/

if (eregi("blok.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
}

global $nuked, $language, $user,$domain, $NM_ONLINE, $file;
translate("modules/Nitromatchs/lang/" . $language . ".lang.php");
include_once("modules/Nitromatchs/libs/divers.php");


// On check si l'user a le niveau ou si le module n'a pas ete installé dans ce dernier cas, on affiche le lien vers l'installation
$rs_install = @mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='install_end' AND value='1'");
if ( check_level(false, "Nitromatchs") == true || ! ($rs_install && mysql_num_rows($rs_install) > 0) )
{
	if( $NM_ONLINE == true )
	{
	
		
		
		if( $rs_install && mysql_num_rows($rs_install) > 0 )
		{
			$rs_lastcheck = @mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='last_check'");
			// Si y a pas de synchro OU si la synchro a plus d'un jour
			echo "<script language='javascript' type='text/javascript'>
					var nm_do_sync = false;
			</script>";
		
			if( ! ( mysql_num_rows($rs_lastcheck) > 0 )|| ( ($data = mysql_fetch_assoc($rs_lastcheck) ) && ( mktime() - $data['value'] ) > 0 * 10 ) )
			{
				mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('last_check', '".mktime()."')");
				echo "<script language='javascript' type='text/javascript'>
						var nm_do_sync = true;
				</script>";
				// On passe au javascript le nom du module
				echo "<script type=\"text/javascript\">var ModName = 'Nitromatchs';</script>";
				echo "<script type=\"text/javascript\" src=\"modules/Nitromatchs/js/jquery.js\"></script>\n";
				echo "<script type=\"text/javascript\" src=\"modules/Nitromatchs/js/blok.js\"></script>\n";
				echo "<div id='div_get_update' align='center'>Vérification de la synchronisation...</div>";
				echo "<div id='div_msgs_get_update' align='center'>Vérification des nouveaux messages...</div>";
			}
			else
			{
				echo "<p align='center'>Pas de nouveaux messages</p>";
			}
			echo "<p align='center'><a href='index.php?file=Nitromatchs#remote-tab-1'>Chercher un Match</a></p>";
			echo "<p align='center'><a href='index.php?file=Nitromatchs#remote-tab-2'>Gérer mes Matchs</a></p>";
		}
		else
		{
			echo "<div align='center'>Vous n'avez pas installé le module NitroMatchs<br/><br/><a href='index.php?file=Nitromatchs&page=install'>Installer NitroMatchs</a></div>";
		}
	}
	else
		echo "<p align='center'>"._NM_OFFLINE."<br/>"._NM_OFFLINE_INFOS.".</p>";
}
?>
