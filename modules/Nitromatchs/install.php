<?php
// -------------------------------------------------------------------------//
// NitroMatchs Module written by SekYo                                       //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
/*
NitroMatchs 1.0 - 05/06/2007 - SekYo
Script d'installation du module
Etape 0 : (Optionnel) en cas de réinstallation, effacement de la table précédente
Etape 1 : Vérification de la version de PHP et que le serveur est accessible
Etape 2 : Création d'un compte GoMatch
Etape 3 : Création d'une team
Etape 4 : Synchronisation
*/

if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $language, $user, $nuked, $file;
translate("modules/$file/lang/" . $language . ".lang.php");

include_once("modules/$file/libs/divers.php");

function test_php() {
	if( version_compare(phpversion(), "4.0.0", ">=") )
	{
		// Version 4 ou plus
		echo "_OK";
		return;
	}
	echo "_ERROR";
}

function test_socket() {
	$fp = false;
	$file = "http://".SERVEUR."/core/members/test_online";
	$limit = 10;
	$timeout = 20;
	$host = parse_url($file);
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
			if( strpos($buf, "_OK") !== false)
			{
				echo "_OK";
				return;
			}
		}
		fclose($fp);
	}
	echo "_ERROR";
}


function step0_clean() {
	global $nuked;
	// On efface la table précédente si elle existe
	$rs = mysql_query("DROP TABLE IF EXISTS " . $nuked['prefix'] . "_nitromatchs");
}

function step1_check() {
	global $file;

	
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/install.js\"></script>\n"
        ."<div align='center'><font size='+1'><b>"._INSTALL_1_TITLE."</b></font><br/><br/>\n"
	."<div align='justify' style='margin:3px;'><p>"._INSTALL_1_DETAILS."</p></div>\n"
        ."<input type='button' id='nextButton' value='"._NM_NEXT."'/></div><br/>\n";
	// On passe la traduction au Javacript
	echo "<script type=\"text/javascript\">\n"
	."var ModName = \"$file\";"
	."var _t = Array();"
	."_t['_NM_CONTINUE'] = \""._NM_CONTINUE."\";"
	."_t['_INSTALL_1_OK']=\""._INSTALL_1_OK."\";"
	."_t['_INSTALL_ERR_PHP']=\""._INSTALL_1_ERRPHP."\";"
	."_t['_INSTALL_ERR_SOCK']=\""._INSTALL_1_ERRSOCK."\";"
	."$(document).ready(step1_init);"
	."</script>\n";

        echo "<div id='table_test' style='height:150px;display:none'>"
	."<table align='center' width='80%' border='0'>\n"
        ."<tr><td align='right' width='50%'><b>\n"
	._INSTALL_1_TXTPHP."</b></td><td width='50%' align='center' valign='middle' id='img_php'><img src='modules/$file/images/loader.gif' width='50' height='12' alt='Loading' /></td></tr>\n"
        ."<tr><td align='right' width='50%'><b>\n"
	._INSTALL_1_TXTFOPEN."</b></td><td width='50%' align='center' valign='middle' id='img_fopen'><img src='modules/$file/images/loader.gif' width='50' height='12' alt='Loading' /></td></tr><tr><td colspan='2'>&nbsp;</td></tr>\n"
        ."</table>"

	."<div id='div_errors' style='display:none;'><table><tr><td valign='middle'><img src='modules/$file/images/warning.gif' width='32' height='32' alt='Warning' /><td id='td_errors'></td></tr></table></div>"
	."<div id='div_continue' align='center' style='display:none;'></div>"
        ."</div>";


    return;
}

function step2_create_login() {
	global $language, $file;

       	echo_css();
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqModal.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqDnR.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/tooltip.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/install.js\"></script>\n";
	
	// On passe au javascript les traductions
	echo "<script type=\"text/javascript\">"
	."var ModName = \"$file\";"
	."var _t = Array();
	
        _t['_INSTALL_ERR_LOGINSHORT']=\""._INSTALL_2_LOGINSHORT."\";
        _t['_INSTALL_ERR_PASSWORDSHORT']=\""._INSTALL_2_PASSWORDSHORT."\";
        _t['_INSTALL_ERR_EMAILNOTVALID']=\""._INSTALL_2_EMAILNOTVALID."\";
        _t['_INSTALL_ERR_NOTIMEZONE']=\""._INSTALL_2_NOTIMEZONE."\";
        _t['_INSTALL_ERR_NODATEFORMAT']=\""._INSTALL_2_NODATEFORMAT."\";
	_t['_INSTALL_ERR_NOTIMEFORMAT']=\""._INSTALL_2_NOTIMEFORMAT."\";
    	_t['_INSTALL_2_CREER']=\""._INSTALL_2_CREER."\";
    	_t['_INSTALL_2_DEJA_CREER']=\""._INSTALL_2_DEJA_CREER."\";
	_t['_INSTALL_ERR_NOLANGUAGE']=\""._INSTALL_2_NOLANGUAGE."\";
	_t['_INSTALL_2_WAIT_AUTH']=\""._INSTALL_2_WAIT_AUTH."\";
	_t['_NM_PLEASE_WAIT']=\""._NM_PLEASE_WAIT."\";
	_t['_NM_CONTINUE']=\""._NM_CONTINUE."\";
	_t['_NM_ERROR']=\""._NM_ERROR."\";
	_t['_NM_CORRECT_ERRORS']=\""._NM_CORRECT_ERRORS."\";
	_t['_INSTALL_2_AUTH_SUCCESS']=\""._INSTALL_2_AUTH_SUCCESS."\";
	_t['_INSTALL_2_AUTH_SUCCESS_TXT']=\""._INSTALL_2_AUTH_SUCCESS_TXT."\";
	_t['_INSTALL_2_AUTH_FAIL']=\""._INSTALL_2_AUTH_FAIL."\";
	_t['_INSTALL_2_AUTH_FAIL_TXT']=\""._INSTALL_2_AUTH_FAIL_TXT."\";
	_t['_INSTALL_2_TIMEZONE']=\""._INSTALL_2_TIMEZONE."\";
	_t['_INSTALL_2_LANGUAGE']=\""._INSTALL_2_LANGUAGE."\";
	_t['_INSTALL_ERR_NICKNAMESHORT']=\""._INSTALL_2_NICKNAMESHORT."\";
	_t['_INSTALL_2_WAIT_CREATE']=\""._INSTALL_2_WAIT_CREATE."\";
	_t['_INSTALL_2_CREATE_SUCCESS']=\""._INSTALL_2_CREATE_SUCCESS."\";
	_t['_INSTALL_2_CREATE_SUCCESS_TXT']=\""._INSTALL_2_CREATE_SUCCESS_TXT."\";
	_t['_INSTALL_2_CREATE_FAIL']=\""._INSTALL_2_CREATE_FAIL."\";
	$(document).ready(step2_init);
        </script>";

	echo "<div align='center'><font size='+1'><b>"._INSTALL_2_TITLE."</b></font><br/><br/></div>
	      <div align='justify' style='margin:3px;'><p>"._INSTALL_2_DETAILS."</p></div>\n";


	echo "<div align='center' id='div_switch'><a href='javascript:step2_show_auth();'>"._INSTALL_2_DEJA_CREER."</a></div><br/>";
	echo "<form method='post' id='form_auth' action='index.php?file=Nitromatchs&page=install&op=3'>";
	echo "<table width='100%' border='0' align='center' id='table_auth' style='display:none'>\n";
	echo "<tr>\n";
	echo "<td align='right' width='50%'><b>"._INSTALL_2_LOGIN." :</b></td>\n";
	echo "<td><input type='text' size='12' name='login' id='login'/></td>\n";
	echo "</tr><tr>\n";
	echo "<td align='right' width='50%'><b>"._INSTALL_2_PASSWORD." : </b></td>\n";
	echo "<td><input type='text' size='12' name='password' id='password'/></td>\n";
	echo "</tr>\n";
	echo "<tr><td colspan='2' align='center'><input type='button' id='authButton' value='"._NM_NEXT."'/></td></tr>";
	echo "</table></form>";
	echo "<div id='div_errors' style='display:none;'><table><tr><td valign='middle'><img src='modules/$file/images/warning.gif' width='32' height='32' alt='Warning' /><td id='td_errors'></td></tr></table></div>";
	echo "<form method='post' id='form_create' action='index.php?file=Nitromatchs&page=install&op=3'>";
	echo "<table width='100%' border='0' align='center' id='table_adduser'>\n";
	echo "<tr title='"._INSTALL_2_LOGIN_TOOLTIP."' id='tr_login'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_LOGIN." :</b></td>\n";
	echo "<td><input type='text' size='12' name='login' id='login_create'/><span id='img_login' style='vertical-align:middle;'></span></td>\n";
	echo "</tr><tr title='"._INSTALL_2_PASSWORD_TOOLTIP."' id='tr_password'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_PASSWORD." : </b></td>\n";
	echo "<td><input type='text' size='12' name='password' id='password_create'/><span id='img_password' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>\n";
	echo "<tr title='"._INSTALL_2_LANGUAGE_TOOLTIP."'  id='tr_language' >\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_LANGUAGE." : </b></td>\n";
	echo "<td id='td_language'><select size='1' name='language' id='language'><option value='-1'>"._INSTALL_2_LANGUAGE."</option></select><span id='img_language' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>\n";
	echo "<tr title='"._INSTALL_2_TIMEZONE_TOOLTIP."'  id='tr_time_zone'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_TIMEZONE." : </b></td>\n";
	echo "<td id='td_time_zone'><select size='1' name='time_zone' id='time_zone'><option value='-1'>"._INSTALL_2_TIMEZONE."</option></select><span id='img_timezone' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>";
	echo "<tr title='"._INSTALL_2_DATEFORMAT_TOOLTIP."' id='tr_date_format'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_DATEFORMAT." : </b></td>\n";
	echo "<td id='df'><select size='1' name='date_format' id='date_format'><option value='-1'>"._INSTALL_2_DATEFORMAT."</option><option value='Unicode'>"._INSTALL_2_DATEFORMAT_UNICODE."</option><option value='Continental'>"._INSTALL_2_DATEFORMAT_CONTINENTAL."</option><option value='English'>"._INSTALL_2_DATEFORMAT_ANGLAIS."</option></select><span id='img_dateformat' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>";
	echo "<tr title='"._INSTALL_2_TIMEFORMAT_TOOLTIP."' id='tr_time_format'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_2_TIMEFORMAT." : </b></td>\n";
	echo "<td id='tf'><select size='1' name='time_format' id='time_format'><option value='-1'>"._INSTALL_2_TIMEFORMAT."</option><option value='24h'>"._INSTALL_2_TIMEFORMAT_24."</option><option value='12h'>"._INSTALL_2_TIMEFORMAT_12."</option></select><span id='img_timeformat' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>";
	echo "<tr title='"._INSTALL_2_NICKNAME_TOOLTIP."' id='tr_nickname'>\n";
	echo "<td align='right' width='40%'>"._INSTALL_2_NICKNAME." :</td>\n";
	echo "<td><input type='text' size='12' name='nickname' id='nickname'/><span id='img_nickname' style='vertical-align:middle;'></span></td>\n";
	echo "</tr>\n";
	echo "<tr title='"._INSTALL_2_EMAIL_TOOLTIP."' id='tr_email'>\n";
	echo "<td align='right' width='40%'>"._INSTALL_2_EMAIL." : </td>\n";
	echo "<td ><input type='text' name='email' id='email' value='' size='40'/><span id='img_email' style='vertical-align:middle;'></span></td>\n";
	echo "<tr>\n";
	echo "<td colspan='2'>&nbsp;</td>\n";
	echo "</tr><tr>\n";
	echo "<td align='center' colspan='2'><input type='button' id='nextButton' value='"._NM_NEXT."'/></td>\n";
	echo "</tr>\n";
	echo "</table></form>";

	echo "<div class='jqmAlert' id='dlg_wait'><div id='ex3b' class='jqmAlertWindow'>
    		<div class='jqmAlertTitle clearfix'><img src='modules/$file/images/waiting.gif' alt='loading' />
    		<span id='span_title'>"._NM_PLEASE_WAIT."</span>
  		</div>
   		<div id='div_content' class='jqmAlertContent' style='text-align:justify;'>
  		<p>"._INSTALL_2_LOADING."</p></div>
  		</div>
	     </div>";
	
}



function step3_create_table() {
	global $nuked;
	if( isset($_GET['nocreate']) && $_GET['nocreate'] == "1") 
		return true; 
	
	if ( ! isset($_POST['login']) || empty($_POST['login']) ) {
		echo _INSTALL_3_NOLOGIN;
		return false;
	}
	
	if ( ! isset($_POST['password']) || empty($_POST['password'] ) ) {
		echo _INSTALL_3_NOPASSWORD;
		return false;
	}
	// On efface la table précédente si elle existe
	$rs = mysql_query("DROP TABLE IF EXISTS " . $nuked['prefix'] . "_nitromatchs");
	
	if( ! $rs ) {
		echo $nuked['prefix'] . "_nitromatchs : "._INSTALL_3_NODEL;
		return false;
	}
	
	// On créé la nouvelle table
	$sql_create = "CREATE TABLE `".$nuked['prefix']. "_nitromatchs` (
			`name` VARCHAR( 100 ) NOT NULL ,
			`value` TEXT NOT NULL ,
			PRIMARY KEY ( `name` )
			) TYPE = MYISAM ;";

	$rs = mysql_query($sql_create);
	
	if( ! $rs ) {
		echo $nuked['prefix'] . "_nitromatchs : "._INSTALL_3_NOCREATE."<p>".mysql_error()."</p>";
		return false;
	}
	
	$rs_supr = mysql_query("DELETE FROM " .$nuked['prefix']. "_modules WHERE nom='Nitromatchs'");
	
	mysql_query("INSERT INTO " .$nuked['prefix']. "_modules (id, nom, niveau, admin) VALUES ('', 'Nitromatchs', 5, 9);");

	mysql_query("INSERT INTO ".$nuked['prefix']. "_nitromatchs VALUES('autoadd_match', '1')");
	mysql_query("INSERT INTO ".$nuked['prefix']. "_nitromatchs VALUES('login', '".addslashes($_POST["login"])."')");
	mysql_query("INSERT INTO ".$nuked['prefix']. "_nitromatchs VALUES('password', '".addslashes($_POST["password"])."')");
	return true;
}

function step3_create_team() {
	global $nuked, $language, $file;
	$rs_search = mysql_query("SELECT tag, titre FROM ".$nuked['prefix']."_team ORDER BY ordre");
	if( $rs_search && ($data = mysql_fetch_assoc($rs_search))) {
		$name = $data['titre'];
		$tag = $data['tag'];
	}
	else {
		$name = "";
		$tag = "";
	}

       	echo_css();
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqModal.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqDnR.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/tooltip.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/install.js\"></script>\n";
	
	// On passe au javascript les traductions
	echo "<script type=\"text/javascript\">"
	."var ModName = \"$file\";"
	."var _t = Array();
	_t['_NM_PLEASE_WAIT']=\""._NM_PLEASE_WAIT."\";
	_t['_NM_CONTINUE']=\""._NM_CONTINUE."\";
	_t['_NM_ERROR']=\""._NM_ERROR."\";
	_t['_NM_CORRECT_ERRORS']=\""._NM_CORRECT_ERRORS."\";
	_t['_NM_COUNTRY']=\""._NM_COUNTRY."\";
	_t['_INSTALL_ERR_NAMESHORT']=\""._INSTALL_3_NAMESHORT."\";
        _t['_INSTALL_ERR_EMAILNOTVALID']=\""._INSTALL_2_EMAILNOTVALID."\";
        _t['_INSTALL_ERR_NOCOUNTRY']=\""._INSTALL_3_NOCOUNTRY."\";
        _t['_INSTALL_3_WAIT_CREATE']=\""._INSTALL_3_WAIT_CREATE."\";
        _t['_INSTALL_3_CREATE_SUCCESS']=\""._INSTALL_3_CREATE_SUCCESS."\";
        _t['_INSTALL_3_CREATE_SUCCESS_TXT']=\""._INSTALL_3_CREATE_SUCCESS_TXT."\";
        _t['_INSTALL_3_CREATE_FAIL']=\""._INSTALL_3_CREATE_FAIL."\";
	$(document).ready(step3_init);
        </script>";

	echo "<div align='center'><font size='+1'><b>"._INSTALL_3_TITLE."</b></font><br/><br/></div>
	      <div align='justify' style='margin:3px;'><p>"._INSTALL_3_DETAILS."</p></div>\n";
      	echo "<div align='center' id='infos'><a href='index.php?file=$file&page=install&op=4'>"._INSTALL_3_DEJA_CREER."</a></div><br/>";
	echo "<div id='div_errors' style='display:none;'><table><tr><td valign='middle'><img src='modules/$file/images/warning.gif' width='32' height='32' alt='Warning' /><td id='td_errors'></td></tr></table></div>";
	echo "<form method='post' id='form_create' action='index.php?file=$file&page=install&op=4'>";
	echo "<table width='90%' align='center' border='0'>";
	echo "<tr title='"._INSTALL_3_NAME_TOOLTIP."' id='tr_name'>\n";
	echo "<td align='right' width='40%'><b>"._INSTALL_3_NAME." : </b></td>\n";
	echo "<td><input type='text' name='name' id='name' value='$name' size='12'/><span id='img_name'></span></td>\n";
	echo "</tr>\n";
	echo "<tr title='"._INSTALL_3_TAG_TOOLTIP."' id='tr_tag'>\n";
	echo "<td align='right' width='40%'>"._INSTALL_3_TAG." : </td>\n";
	echo "<td><input type='text' name='tag' id='tag' value='$tag' size='8'/><span id='img_tag'></span></td>\n";
	echo "</tr><tr>\n";
	echo "<td align='right' width='40%'><b>"._NM_COUNTRY." : </b></td>\n";
	echo "<td id='td_country'><select name='country' id='country'><option value='-1'>"._NM_COUNTRY."</option></select></td>\n";
	echo "</tr><tr>\n";
	echo "<td align='right' width='40%'>"._INSTALL_3_IRC." : </td>\n";
	echo "<td><input type='text' name='irc' id='irc' value='' size='20'/></td>\n";
	echo "</tr><tr>\n";
	echo "<td align='right' width='40%'>"._INSTALL_3_URL." : </td>\n";
	echo "<td><input type='text' name='url' id='url' value='http://".$_SERVER['SERVER_NAME']."' size='20'/></td>\n";
	echo "</tr><tr title='"._INSTALL_3_LOGO_TOOLTIP."' id='tr_logo'>\n";
	echo "<td align='right' width='40%'>"._INSTALL_3_LOGO." : </td>\n";
	echo "<td><input type='text' name='logo' id='logo' value='' size='20'/></td>\n";
	echo "</tr><tr title='"._INSTALL_3_EMAIL_TOOLTIP."' id='tr_email'>\n";
	echo "<td align='right' width='40%'>"._NM_EMAIL." : </td>\n";
	echo "<td><input type='text' name='email' id='email' value='' size='20'/><span id='img_email'></span></td>\n";
	echo "</tr><tr>\n";
	echo "<td align='center' colspan='2'>&nbsp;</td>\n";
	echo "</tr><tr>\n";
	echo "<td align='center' colspan='2'><input type='button' id='nextButton' value='"._NM_CONTINUE."'/></td>\n";
	echo "</tr>\n";
	
	echo "</table></form>";
	echo "<div class='jqmAlert' id='dlg_wait'><div id='ex3b' class='jqmAlertWindow'>
    		<div class='jqmAlertTitle clearfix'><img src='modules/$file/images/waiting.gif' alt='loading' />
    		<span id='span_title'>"._NM_PLEASE_WAIT."</span>
  		</div>
   		<div id='div_content' class='jqmAlertContent' style='text-align:justify;'>
  		<p>"._INSTALL_3_WAIT."</p></div>
  		</div>
	     </div>";

}

function step4_sync() {
	global $nuked, $language, $file;
	
       	echo_css();
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/sync.js\"></script>\n";
	
	// On passe au javascript les traductions
	echo "<script type=\"text/javascript\">"
	."var ModName = \"$file\";"
	."var _t = Array();
	_t['_SYNC_BEGIN']=\""._SYNC_BEGIN."\";
	_t['_SYNC_BEGIN_COUNTRIES']=\""._SYNC_BEGIN_COUNTRIES."\";
	_t['_SYNC_SAVE_COUNTRIES']=\""._SYNC_SAVE_COUNTRIES."\";
	_t['_SYNC_COUNTRIES_SUCCESS']=\""._SYNC_COUNTRIES_SUCCESS."\";
	_t['_SYNC_COUNTRIES_FAIL']=\""._SYNC_COUNTRIES_FAIL."\";
	_t['_SYNC_BEGIN_GAMES']=\""._SYNC_BEGIN_GAMES."\";
	_t['_SYNC_SAVE_GAMES']=\""._SYNC_SAVE_GAMES."\";
	_t['_SYNC_GAMES_SUCCESS']=\""._SYNC_GAMES_SUCCESS."\";
	_t['_SYNC_GAMES_FAIL']=\""._SYNC_GAMES_FAIL."\";</script>";
	
	echo '<script type="text/javascript">$(document).ready( function() { $("#go_sync").bind("click", {url:"index.php?file='.$file.'&page=install&op=5", cible:"div_sync_end"}, launch_sync);});</script>';
	
	
	echo "<div align='center'><font size='+1'><b>"._INSTALL_4_TITLE."</b></font><br/><br/></div>
		<div align='justify' style='margin:3px;'><p>"._ADMIN_MAINT_SYNC_TITLE_DETAILS."</p></div>\n";
	echo "<br/><div align='center'><input type='button' id='go_sync' value='"._NM_CONTINUE."'/></div><br/>";
	echo "<div id='sync'></div><br/>";
	echo "<div id='div_sync_end'>&nbsp;</div><br/>";
}

function step5_end() {
	global $file,$nuked;
	mysql_query("INSERT INTO ".$nuked['prefix']. "_nitromatchs VALUES('install_end', '1')");
	echo "<div align='center'><font size='+1'><b>"._INSTALL_5_TITLE."</b></font><br/><br/>
	      <div align='justify' style='margin:3px;'><p>"._INSTALL_5_DETAILS."</p></div>\n";
      redirect("index.php?file=$file", 10);
}


if (!$user)
	$visiteur = 0;
else
	$visiteur = $user[1];
	
if( $visiteur > 8 )
{
	switch($op)
	{
		case "php":
			test_php();
			break;
		case "socket":
			test_socket();
			break;
		case "2":
			opentable();
			step2_create_login();
			closetable();
			break;
		case "3":
			opentable();
			if (step3_create_table() != true )
				break;
			step3_create_team();
			closetable();
			break;
		case "4":
			opentable();
			step4_sync();
			closetable();
			break;
		case "5":
			opentable();
			step5_end();
			closetable();
			break;
		case "reinstall":
			step0_clean();
		case "1":
		default:
			opentable();
			step1_check();
			closetable();
			break;
	}
}
else {
	opentable();
	echo "<p>Vous devez être admin niveau 9 pour installer ce module.</p>";
	closetable();
}


?>
