<?php
/*
lib_xml.php
Fonctions permettant de gerer les fichiers renvoyepar le serveur GoMatch
*/

// Ouvre un fichier distant via fsockopen et retourne le contenu dans une chaine

include_once("define.php");
function open_file($file)
{
	$timeout = 10;
	$url = SERVEUR."/core/$file";
	$host = parse_url($url);

	// via fsockopen
	if ($fp = @fsockopen($host['host'], $host['port'], $errno, $errstr, $timeout))
	{
		$request = "GET /core/" . $file . " HTTP/1.0\r\n";
		$request .= "HOST: " . $host['host'] . "\r\n\r\n";
		fputs($fp, $request);
	}
	else
	{
		return "_ERROR";
	}
    

	$propre = false;
	$xml = "";
	while ( $data = @fgets($fp, 65536))
	{
	
		/* Bidouille pour enlever les headers de la requete avant le "<? xml version..." */
		if( ! $propre )
		{
			if( ($pos = strpos($data, "<?xml") ) === FALSE )
			{
				continue;
			}
			else
			{	
				$data = substr($data, $pos );
				$xml .= $data;
				$propre = true;
			}
		}
		else
		{
			$xml .= $data;
		}
	}
	@fclose($fp);
	return $xml;
}

// Ouvre un fichier distant via fsockopen en envoyant des donnees POST et retourne le contenu dans une chaine
function post_file($file, $args)
{
	$timeout = 10;
	$url = SERVEUR."/core/$file";
	$host = parse_url($url);


	$str = "";
	foreach($args as $key => $value) {
		if( is_array($value) == true ) { // Si dans le $_GET ou $_POST y a un tableau, on decompose le sous tableau
			foreach($value as $subkey => $subvalue) {
				$str .= $key."[$subkey]=".stripslashes($subvalue)."&";
			}
		}
		else
			$str .= $key."=".stripslashes($value)."&";
	}
	$str = substr($str, 0, -1);
	
	// via fsockopen
	if ($fp = @fsockopen($host['host'], $host['port'], $errno, $errstr, $timeout))
	{
		$message  = "POST /core/$file HTTP/1.0\r\n";
		$message .= "Content-type: application/x-www-form-urlencoded\r\n";
		$message .= "Content-length: ".strlen( $str )."\r\n";
		$message .= "\r\n";
		$message .= $str."\r\n";
		fputs($fp, $message);
	}
	else
	{
		return "_ERROR";
	}
    
		
	$propre = false;
	$xml = "";
	while ( $data = @fgets($fp, 65536))
	{
		/* Bidouille merdique pour enlever les headers de la requete avant le "<?xml version..." */
		if( ! $propre )
		{
			if( ($pos = strpos($data, "<?xml") ) === FALSE )
			{
				continue;
			}
			else
			{	
				$data = substr($data, $pos );
				$xml .= $data;
				$propre = true;
			}
		}
		else
		{
			$xml .= $data;
		}
	}
	@fclose($fp);
	return $xml;
}
?>