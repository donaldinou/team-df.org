<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("nkSessions.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

$lifetime = $nuked['sess_days_limit'] * 86400;
$timesession = $nuked['sess_inactivemins'] * 60;
$time = time();
$timelimit = $time + $lifetime;
$sessionlimit = $time + $timesession;

$cookie_session = $nuked['cookiename'] . "_sess_id"; 
$cookie_theme = $nuked['cookiename'] . "_user_theme";
$cookie_langue = $nuked['cookiename'] . "_user_langue";
$cookie_visit = $nuked['cookiename'] . "_last_visit";
$cookie_admin = $nuked['cookiename'] . "_admin_session";
$cookie_forum = $nuked['cookiename'] . "_forum_read";

// Création d'un cookie captcha
$cookie_captcha = $nuked['cookiename'] . "_captcha";
setcookie($cookie_captcha, 1);

if (isset($_COOKIE[$cookie_theme]) && $_COOKIE[$cookie_theme] != "") $user_theme = $_COOKIE[$cookie_theme];
if (isset($_COOKIE[$cookie_langue]) && $_COOKIE[$cookie_langue] != "") $user_langue = $_COOKIE[$cookie_langue];

if ($_SERVER['HTTP_CLIENT_IP']) $uip = $_SERVER['HTTP_CLIENT_IP'];
else if ($_SERVER['HTTP_X_FORWARDED_FOR']) $uip = $_SERVER['HTTP_X_FORWARDED_FOR'];
else if ($_SERVER['REMOTE_ADDR']) $uip = $_SERVER['REMOTE_ADDR']; 
if (isset($uip) && $uip != "" && ereg("^(((25[0-5]|2[0-4][0-9]|1[0-9]{2}|[1-9]{1}[0-9]|[1-9])\.){1}((25[0-5]|2[0-4][0-9]|[1]{1}[0-9]{2}|[1-9]{1}[0-9]|[0-9])\.){2}((25[0-5]|2[0-4][0-9]|[1]{1}[0-9]{2}|[1-9]{1}[0-9]|[0-9]){1}))$", $uip)) $user_ip = $uip; 
else $user_ip = '';

function secure()
{
    global $nuked, $user_ip, $time, $cookie_visit, $cookie_session, $cookie_forum, $sessionlimit, $timesession, $timelimit, $thread_id, $file;

	$id_user = '';
	$user_type = 0;
	$user_name = '';
	$last_visite = 0; 
	$nb_mess = 0;
	
    if (isset($_COOKIE[$cookie_session]) && $_COOKIE[$cookie_session] != "")
    {
        $id_de_session = $_COOKIE[$cookie_session];
        
    }
    else
    {
        $id_de_session = "";
    }
	
    $encode_ip = base64_encode($user_ip);

    if ($id_de_session != "")
    {
        $sql = mysql_query("SELECT user_id, last_used FROM " . SESSIONS_TABLE . " WHERE id = '" . $id_de_session . "'");
        $secu_user = mysql_num_rows($sql);
        list($id_user, $last_used) = mysql_fetch_array($sql);

        $sql2 = mysql_query("SELECT niveau, pseudo FROM " . USER_TABLE . " WHERE id = '" . $id_user . "'");
        list($user_type, $user_name) = mysql_fetch_array($sql2);

        $last_visite = $last_used;
        
        $upd = mysql_query("UPDATE " . SESSIONS_TABLE . " SET ip = '', date = '" . $time . "' WHERE id = '" . $id_de_session . "'");
		
		if (isset($file) && isset($thread_id) && $file=='Forum' && is_numeric($thread_id) && $thread_id>0 && $secu_user>0)
		{
			$select_thread = "SELECT MAX(id) FROM " . FORUM_MESSAGES_TABLE . " WHERE date > " . $last_used . " AND thread_id = " . $thread_id . " ";
			$sql_thread = mysql_query($select_thread);
			list($max_mess_id) = @mysql_fetch_array($sql_thread);
			
			if ($max_mess_id > 0)
			{
				if (isset($_COOKIE[$cookie_forum]) && $_COOKIE[$cookie_forum] != "")
				{
					$id_read_forum = $_COOKIE[$cookie_forum];
					if (eregi("[^0-9,]", $id_read_forum)) $id_read_forum = "";
					$table_read_forum = explode(',',$id_read_forum);
					if (!in_array($max_mess_id,$table_read_forum)) setcookie($cookie_forum, $id_read_forum.",".$max_mess_id, $timelimit);
				}
				else setcookie($cookie_forum, $max_mess_id, $timelimit);
			}
		}
    } 
    else if ($user_ip != "" && $user_ip != "127.0.0.1" && $nuked['sess_inactivemins'] > 0)
    {
        $sql = mysql_query("SELECT id, user_id, last_used FROM " . SESSIONS_TABLE . " WHERE ip = '" . $encode_ip . "' AND  date > " . $time . " - " . $timesession . "");
        $secu_user = mysql_num_rows($sql);
        list($id_de_session, $id_user, $last_used) = mysql_fetch_array($sql);

        $sql2 = mysql_query("SELECT niveau, pseudo FROM " . USER_TABLE . " WHERE id = '" . $id_user . "'");
        list($user_type, $user_name) = mysql_fetch_array($sql2);
        $last_visite = $last_used;

        $upd = mysql_query("UPDATE " . SESSIONS_TABLE . " SET date = '" . $time . "' WHERE id = '" . $id_de_session . "'");
    } 
    else
    {
        $secu_user = 0;
    }	

    if ($secu_user == 1)
    {
		$sql_mess = mysql_query("SELECT * FROM " . USERBOX_TABLE . " WHERE user_for = '" . $id_user . "' AND status = 0");
		$nb_mess = mysql_num_rows($sql_mess);
	    $user = array($id_user, $user_type, $user_name, $user_ip, $last_visite, $nb_mess);
    } 
    else
    {
        $user = array();
    } 	
    return $user;
} 


function admin_check()
{
    global $user, $cookie_admin;

    if (isset($_COOKIE[$cookie_admin]) && $_COOKIE[$cookie_admin] == $user[0]) $session_admin = 1;
    else  $session_admin = 0;

    return $session_admin;
}


function session_check()
{
    global $nuked, $user_ip, $cookie_session, $time, $timesession;

    $encode_ip = base64_encode($user_ip);

    if (isset($_COOKIE[$cookie_session]) && $_COOKIE[$cookie_session] != "")
    {
		$session = 1;						
    }
    else if ($user_ip != "" && $user_ip != "127.0.0.1" && $nuked['sess_inactivemins'] > 0)
    {
        $sql = mysql_query("SELECT id FROM " . SESSIONS_TABLE . " WHERE ip = '" . $encode_ip . "' AND date > " . $time . " - " .$timesession . "");
        $session_true = mysql_num_rows($sql);
        if ($session_true > 0)
        {
            $session = 1;
        } 
    } 
    else
    {
        $id_de_session = "";
        $session = 0;
    } 
    return $session;
} 

// initialise avec les microsecondes
function make_seed()
{
  list($usec, $sec) = explode(' ', microtime());
  return (float) $sec + ((float) $usec * 100000);
}

function init_cookie()
{
	$test = setcookie($cookie_session, "");
    setcookie($cookie_userid, "");
    setcookie($cookie_theme, "");
    setcookie($cookie_langue, "");
    setcookie($cookie_forum, "");
	
	return($test);
}

function session_new($userid, $remember_me)
{
    global $nuked, $cookie_session, $cookie_userid, $cookie_theme, $cookie_langue, $cookie_forum, $user_ip, $timelimit, $sessionlimit, $time;
	
    $session_id = "";
	$test = "";
	$upd = "";
	$ins = "";
    $taille = 20;
    $lettres = "abCdefGhijklmNopqrstUvwXyz0123456789";
    srand(make_seed());

    for ($i = 0;$i < $taille;$i++)
    {
        $session_id .= substr($lettres, (rand() % (strlen($lettres))), 1);
    } 

    $encode_ip = base64_encode($user_ip); 
	
	$test = init_cookie();

    $upd = mysql_query("UPDATE " . SESSIONS_TABLE . " SET `id` = '" . $session_id . "', last_used = date, `date` =  '" . $time . "', `ip` = '" . $encode_ip . "' WHERE user_id = '" . $userid . "'");
    $nbu = mysql_affected_rows();
    if ($nbu == 0) $ins = mysql_query("INSERT INTO " . SESSIONS_TABLE . " ( `id` , `user_id` , `date` , `ip` , `vars` ) VALUES( '" . $session_id . "' , '" . $userid . "' , '" . $time . "' , '" . $encode_ip . "', '' )");
	if ($upd !== FALSE && $ins !== FALSE) {
		if ($remember_me == "ok") $test = setcookie($cookie_session, $session_id, $timelimit);
	    else $test = setcookie($cookie_session, $session_id);
	}
} 

?>