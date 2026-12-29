<?php
/*
NitroMatchs 1.0 - 14/06/2007 - SekYo
divers.php
Différentes fonctions utilitaires
*/

include_once("define.php");

$NM_ONLINE = false;
// Test si le serveur est online et positionne le $NM_ONLINE a true ou false
function test_online()
{
	
	global $NM_ONLINE,$nuked;
	$rs = mysql_query("SELECT * FROM ".$nuked['prefix']."_nitromatchs WHERE name='last_test_online'");
	if( $rs && ($data = mysql_fetch_assoc($rs) ) )
	{
		// Si le serveur était ONline, on vérifie de quand date la dernière vérification
		if( $data['value'] != "OFFLINE" ) {
			// Si la dernière verification date de moins de 5 min et que le serv était ONline, on stop
			if( $data['value'] + 5 * 60 > mktime() ) {
				$NM_ONLINE =  true;
				return;
			}
		}
	}
	$file = "http://".SERVEUR."/core/members/test_online";
	$limit = 10;
	$timeout = 10;
	$host = parse_url($file);
    	// On essaye via fsockopen
	if ($fp = @fsockopen($host['host'], $host['port'], $errno, $errstr, $timeout))
    	{
		$request = "GET " . $file . " HTTP/1.0\r\n";
		$request .= "HOST: " . $host['host'] . "\r\n\r\n";
		fputs($fp, $request);
	}

	if( $fp )
 	{
		while( $buf = fgets($fp, 1000) )
	    	{
		    if( strpos($buf, "_OK") !== false)	// On a reçu le flag, serveur ONline, on met à jour la date du dernier test online
		    {
			    $NM_ONLINE =  true;
			    mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('last_test_online', '".mktime()."')");
			    return;
		    }
	    }
	    fclose($fp);
    	}
	$NM_ONLINE =  false;
	mysql_query("REPLACE INTO ".$nuked['prefix']."_nitromatchs VALUES('last_test_online', 'OFFLINE')");

}
test_online();	

// Charge les préférences liées à NK à partir de la base _nitromatchs
$tab_prefs = Array();
function load_prefs()
{
	global $tab_prefs, $nuked;
	$rs = mysql_query("SELECT * FROM ".$nuked['prefix']."_nitromatchs");
	while ( $data = @mysql_fetch_assoc($rs))
	{
		switch( $data['name'])
		{
			case "autoadd_match":
				if( $data['value'] == '1' )
					$tab_prefs['autoadd_match'] = true;
				else
					$tab_prefs['autoadd_match'] = false;
				break;
			case "server":
				$tab_prefs['def_server'] = $data['value'];
				break;
			case "def_tab":
				$tab_prefs['def_tab'] = $data['value'];
				break;
			case "liste_games":
				$tab_prefs['liste_games'] = stripslashes($data['value']);
				break;
		}
	}
}



// Renvoie true si le visiteur a le niveau requis pour utiliser le module
function check_level($disp = true, $name = "")
{
	global $user, $file;
	if ( $name == "" )
		$mod = $file;
	else
		$mod = $name;
	
	if (!$user)
		$visiteur = 0;
	else
		$visiteur = $user[1];
	
	$level_access = nivo_mod($mod);

	if ($visiteur >= $level_access && $level_access > -1)
		return true;
	else
	{
		if( $disp == true )
			echo "<p><b>Vous n'avez pas le droit d'utiliser cette page.</b></p>";
		return false;
	}
	
}

// Renvoie true si le visiteur a le niveau requis pour administrer le module
function check_admin()
{
	global $user,$file;
	if (!$user)
		$visiteur = 0;
	else
		$visiteur = $user[1];
	$level_access = admin_mod($file);
	if ($visiteur >= $level_access && $level_access > -1)
		return true;
	else
	{
		if( $disp == true )
			echo "<p><b>Vous n'avez pas le droit d'utiliser cette page.</b></p>";
		return false;
	}
}

// Rajoute le login/password du compte MatchMonitor dans la variable POST, SI le visiteur a le niveau d'accès suffisant
function add_ident($min_level = "admin")
{
	
	global $_POST, $nuked;
	if( $min_level == "user" )
	{
		if (check_level(false) == true )
		{
			$rs = mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='login' OR name='password' ORDER BY name");
			if( $rs )
			{
				if( $dt = mysql_fetch_assoc($rs) )
					$login = $dt['value'];
				if ( $dt = mysql_fetch_assoc($rs) )
					$password = $dt['value'];
				$_POST['login'] = urlencode(utf8_encode($login));
				$_POST['password'] = urlencode(utf8_encode($password));
			}
		}
	}
	else
	{
		if (check_admin(false) == true )
		{
			$rs = mysql_query("SELECT value FROM ".$nuked['prefix']."_nitromatchs WHERE name='login' OR name='password' ORDER BY name");
			if( $rs )
			{
				if( $dt = mysql_fetch_assoc($rs) )
					$login = $dt['value'];
				if ( $dt = mysql_fetch_assoc($rs) )
					$password = $dt['value'];
				$_POST['login'] = urlencode(utf8_encode($login));
				$_POST['password'] = urlencode(utf8_encode($password));
			}
		}
	}
}

// Insère les valeurs des couleurs pour les jTip/Boites de dialogues
function echo_css()
{
	global $bgcolor1, $bgcolor2, $bgcolor3;
	echo "<link rel=\"stylesheet\" href=\"modules/Nitromatchs/nitromatchs.css\" type=\"text/css\" media=\"print, projection, screen\" />"
	."<!-- Additional IE/Win specific style sheet (Conditional Comments) -->
	<!--[if lte IE 7]>
	<link rel=\"stylesheet\" href=\"modules/Nitromatchs/jquery.tabs-ie.css\" type=\"text/css\" media=\"projection, screen\">
	<![endif]-->";
	echo 	"<style type=\"text/css\" media=\"screen, projection\">"
		.".tabs-nav a {
			border: 1px solid $bgcolor3;
			border-bottom: 0;
		}
		.tabs-nav .tabs-selected a, .tabs-nav .tabs-selected a:hover {
			background: $bgcolor1;
			border-bottom: 0;
		}
		.tabs-nav a:hover, .tabs-nav a:focus, .tabs-nav a:active, .tabs-container {
			background: $bgcolor1;
			border: 1px solid $bgcolor3;    
		}
		/*.tabs-container {
			border-top: 1px solid $bgcolor1;
			background: $bgcolor2; 
		}*/
		div.jqmAlertWindow, .div.jqmAlertWindow, .jqmAlertTitle, div.jqmAlertContent {
			background: $bgcolor3;
		}
		div.jqmAlertContent {
			border:1px dotted $bgcolor1;
		}
	
	
		
		.mypopup {
			border: 1px solid $bgcolor1;
			background-color: $bgcolor3;
			opacity: 0.90;
			padding: 5px;
		}
		
		#tooltip {
			border: 1px solid $bgcolor1;
			background-color: $bgcolor3;
			opacity: 0.90;
			padding: 5px;
			max-width: 500px;
		}"
		."</style>";
}
?>