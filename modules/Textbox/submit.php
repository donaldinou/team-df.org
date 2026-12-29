<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $user, $auteur, $texte, $nuked, $language, $user_ip, $cookie_captcha;
translate("modules/Textbox/lang/" . $language . ".lang.php");
if(!function_exists('crypt_captcha')) include("Includes/nkCaptcha.php");

// On determine si le captcha est actif ou non
if (_NKCAPTCHA == "off") $captcha = 0;
else if (_NKCAPTCHA == "auto" && $user[1] > 0)  $captcha = 0;
else if (_NKCAPTCHA == "auto" && isset($_COOKIE[$cookie_captcha])) $captcha = 0;
else $captcha = 1;

if ($user)
{
    $visiteur = $user[1];
} 
else
{
    $visiteur = 0;
} 

$level_access = nivo_mod("Textbox");

if ($_SERVER['HTTP_REFERER'])
{
    $redirection = $_SERVER['HTTP_REFERER'];
}
else
{
    $redirection = "index.php";
}


if ($visiteur >= $level_access && $level_access > -1)
{
    opentable();

    if ($captcha == 1 && $_POST['code_confirm'] != crypt_captcha($_POST['code']))
	{
		echo "<br /><br /><div style=\"text-align: center;\">" . _BADCODECONFIRM . "<br /><br /><a href=\"javascript:history.back()\">[ <b>" . _BACK . "</b> ]</a></div><br /><br />";
		closetable();
		footer();
		exit();
    } 

    if ($user)
    {
        $pseudo = $user[2];
    } 
    else
    {
        $auteur = htmlentities($auteur, ENT_QUOTES);
        $auteur = verif_pseudo($auteur);

        if ($auteur == "error1")
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _PSEUDOFAILDED . "</div><br /><br />";
            redirect($redirection, 2);
            closetable();
            footer();
            exit();

        } 
        else if ($auteur == "error2")
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _RESERVNICK . "</div><br /><br />";
            redirect($redirection, 2);
            closetable();
            footer();
            exit();
        } 
        else if ($auteur == "error3")
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _BANNEDNICK . "</div><br /><br />";
            redirect($redirection, 2);
            closetable();
            footer();
            exit();
        } 
        else
        {
            $pseudo = $auteur;
        } 
    } 

    $sql2 = mysql_query("SELECT auteur, ip, date FROM " . TEXTBOX_TABLE . " ORDER BY id DESC LIMIT 0, 1");
    list($author, $flood_ip, $flood_date) = mysql_fetch_array($sql2);

    $anti_flood = $flood_date + 60;

    $date = time();

    $texte = addslashes($texte);
    $pseudo = addslashes($pseudo);

    if ($user_ip == $flood_ip && $date < $anti_flood && $visiteur == 0)
    {
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOFLOOD . "</div><br /><br />";
        redirect($redirection, 2);
    } 

    else if ($texte != "")
    {
        $sql = mysql_query("INSERT INTO " . TEXTBOX_TABLE . " ( `id` , `auteur` , `ip` , `texte` , `date` ) VALUES ( '' , '" . $pseudo . "' ,'" . $user_ip . "' , '" . $texte . "' , '" . $date . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _SHOUTSUCCES . "</div><br /><br />";
        redirect($redirection, 2);      
    } 

    else
    {
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOTEXT . "</div><br /><br />";
        redirect($redirection, 2); 
    } 
} 
else
{
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "</div><br /><br />";
        redirect($redirection, 2);
} 

closetable();

?>