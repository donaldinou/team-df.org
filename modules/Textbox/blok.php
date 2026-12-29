<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("blok.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $nuked, $theme, $language, $bgcolor1, $bgcolor2, $bgcolor3, $user, $cookie_captcha;
translate("modules/Textbox/lang/" . $language . ".lang.php");
include("modules/Textbox/config.php");

// Inclusion système Captcha
include_once("Includes/nkCaptcha.php");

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

$sql2 = mysql_query("SELECT active FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
list($active) = mysql_fetch_array($sql2);

if ($active == 3 || $active == 4)
{
    $width = $mbox_width;
    $height = $mbox_height;
    $max_chars = $max_mstring;
    $mess_max = $max_mtexte;
    $pseudo_max = $max_mpseudo;

}
else
{
    $width = $box_width;
    $height = $box_height;
    $max_chars = $max_string;
    $mess_max = $max_texte;
    $pseudo_max = $max_pseudo;
}

echo "<script type=\"text/javascript\">\n"
. "<!--\n"
. "\n"
."function trim(string)\n"
."{"
."return string.replace(/(^\s*)|(\s*$)/g,'');"
."}\n"
. "\n"
. "function eff(){\n"
. "if (document.getElementById('textbox_texte').value == '" . _YOURMESS . "')\n"
. "{\n"
. "document.getElementById('textbox_texte').value='';\n"
. "}\n"
. "}\n"
. "\n"
. "function verifchampstexte()\n"
. "{\n"
. "if (trim(document.getElementById('textbox_auteur').value) == \"\")\n"
. "{\n"
. "alert('" . _NONICKNAME . "');\n"
. "return false;\n"
. "}\n"
. "if (document.getElementById('textbox_auteur').value == '" . _NICKNAME . "')\n" 
. "{\n"
. "alert('" . _NONICKNAME . "');\n"
. "return false;\n"
. "}\n"
. "if (trim(document.getElementById('textbox_texte').value) == \"\")\n"
. "{\n"
. "alert('" . _NOTEXT . "');\n"
. "return false;\n"
. "}\n"
. "if (document.getElementById('textbox_texte').value == '" . _YOURMESS . "')\n"
. "{\n"
. "alert('" . _NOTEXT . "');\n"
. "return false;\n"
. "}\n"
. "return true;\n"
. "}\n"
. "\n"
. "// -->\n"
. "</script>\n";

echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"98%\" cellspacing=\"1\" cellpadding=\"2\"><tr><td>\n"
. "<div id=\"textbox\" style=\"width: " . $width . "; height: " . $height . "; overflow: auto;\">\n"
. "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"0\">\n";

$sql = mysql_query("SELECT auteur, ip, texte, date FROM " . TEXTBOX_TABLE . " ORDER BY id DESC LIMIT 0, 20");
while (list($auteur, $ip, $texte, $date) = mysql_fetch_array($sql))
{
    $texte = stripslashes($texte);
    if (strlen($texte) > $mess_max) $texte = substr($texte, 0, $mess_max) . "...";

    if ($language == "french")
    {
	$date = strftime("%d/%m/%y %H:%M", $date);
    } 
    else
    {
	$date = strftime("%m/%d/%y %H:%M", $date);
    } 
	
    $block_text = "";

    $text = explode(' ', $texte);
    for($i = 0;$i < count($text);$i++)
    {
		$text[$i] = " " . $text[$i];
		if (strlen($text[$i]) > $max_chars && !eregi("http:", $text[$i]) && !eregi("www\.", $text[$i]) && !eregi("@", $text[$i]) && !eregi("ftp\.", $text[$i])) 
        {
            $text[$i] = "<span title=\"" . htmlentities($text[$i], ENT_NOQUOTES) . "\">" . htmlentities(substr($text[$i], 0, $max_chars), ENT_NOQUOTES) . "...</span>";
		}
        else $text[$i] = htmlentities($text[$i], ENT_NOQUOTES);
        $block_text .= $text[$i];
    }

    if (strlen($auteur) > $pseudo_max) $auteur = "<span title=\"" . nk_CSS($auteur) . "\">" . nk_CSS(substr($auteur, 0, $pseudo_max)) . "...</span>";

	$block_text = nk_CSS($block_text);
    $block_text = trunc_hyperlink($block_text);
	$block_text = icon($block_text);

    if ($active == 3 || $active == 4)
    {
	echo "<tr><td style=\"width: 100%;\"><b>" . $auteur . "</b></td></tr>\n"
	. "<tr><td style=\"width: 100%;\">". $date . "<br />" . $block_text . "<hr style=\"height: 1px;\" /></td></tr>\n";
    } 
    else
    {
	echo "<tr><td><b>" . $auteur . "</b></td></tr><tr><td>" . $date . "<br />" . $block_text . "<hr style=\"height: 1px;\" /></td></tr>\n";
    } 

} 
    echo "</table></div></td></tr></table>\n";

if ($active == 3 || $active == 4)
{
    if ($visiteur >= nivo_mod("Textbox"))
    {
        echo "<form action=\"index.php?file=Textbox&amp;page=submit\" method=\"post\" onsubmit=\"return verifchampstexte();\"><div style=\"text-align: center;\">\n";

        if (!$user)
        {
            echo "<input id=\"textbox_auteur\" type=\"text\" name=\"auteur\" size=\"40\" maxlength=\"100\" value=\"" . _NICKNAME . "\" onclick=\"this.value=''\" /><br />\n";
        } 
        else
        {
            echo "<input id=\"textbox_auteur\" type=\"hidden\" name=\"auteur\" value=\"" . $user[2] . "\" />\n";
        } 

        echo "<input id=\"textbox_texte\" type=\"text\" name=\"texte\" size=\"50\" value=\"" . _YOURMESS . "\" onclick=\"eff();\" />\n"
	. "<br /><input type=\"submit\" value=\"" . _SEND . "\" />&nbsp;<br /><br />\n"
	. "<a href=\"#\" onclick=\"javascript:window.open('index.php?file=Textbox&amp;nuked_nude=index&amp;op=smilies&amp;textarea=textbox_texte','smilies','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=200,height=350,top=100,left=470');return(false)\">\n"
	. "<b>" . _SMILEY . "</b></a></div><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Textbox\">" . _SEEARCHIVES . "</a> ]</div></form><br />\n";
    } 
} 
else
{
    if ($visiteur >= nivo_mod("Textbox"))
    {
        echo"<form action=\"index.php?file=Textbox&amp;page=submit\" method=\"post\" onsubmit=\"return verifchampstexte();\"><div style=\"text-align: center;\">\n";

        if (!$user)
        {
            echo "<input id=\"textbox_auteur\" type=\"text\" name=\"auteur\" size=\"20\" maxlength=\"100\" value=\"" . _NICKNAME . "\" onclick=\"this.value=''\" /><br />\n";
        } 
        else
        {
            echo "<input id=\"textbox_auteur\" type=\"hidden\" name=\"auteur\" value=\"" . $user[2] . "\" />\n";
        } 

        echo "<input id=\"textbox_texte\" type=\"text\" name=\"texte\" size=\"25\" value=\"" . _YOURMESS . "\" onclick=\"eff()\" /><br />\n";

	if ($captcha == 1) create_captcha(0);

	echo "<input type=\"submit\" value=\"" . _SEND . "\" /><br /><br />\n"
	. "<a href=\"#\" onclick=\"javascript:window.open('index.php?file=Textbox&amp;nuked_nude=index&amp;op=smilies&amp;textarea=textbox_texte','smilies','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=200,height=350,top=100,left=470');return(false)\">\n"
	. "<b>" . _SMILEY . "</b></a></div><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Textbox\">" . _SEEARCHIVES . "</a> ]</div></form><br />\n";
    } 
} 

?>