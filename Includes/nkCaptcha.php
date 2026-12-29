<?php
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

//fonction captcha (auto | on | off)
define("_NKCAPTCHA","auto");

function create_captcha($style)
{
    mt_srand ((double)microtime()*1000000);
    $max_number = 1000000;
    $random_code = mt_rand(0, $max_number);

    if ($style == 1)
    {
		echo "<tr><td>&nbsp;</td></tr><tr><td><b>" . _SECURITYCODE . " :</b>";

		if (@extension_loaded('gd')) echo "&nbsp;<img src=\"captcha.php?code=" . $random_code . "\" alt=\"\" title=\"" . _SECURITYCODE . "\" />";
		else echo "&nbsp;<big><i>" . crypt_captcha($random_code) . "</i></big>";

		echo "</td></tr><tr><td><b>" . _TYPESECCODE . " :</b>&nbsp;<input type=\"text\" name=\"code_confirm\" size=\"7\" maxlength=\"6\" /></td></tr>\n"
		. "<tr><td>&nbsp;<input type=\"hidden\" name=\"code\" value=\"" . $random_code . "\" /></td></tr>\n";

    }
    else if ($style == 2)
    {
		echo "<tr><td colspan=\"2\">&nbsp;</td></tr><tr><td><b>" . _SECURITYCODE . " :</b></td><td>";

		if (@extension_loaded('gd')) echo "<img src=\"captcha.php?code=" . $random_code . "\" alt=\"\" title=\"" . _SECURITYCODE . "\" />";
		else echo "<big><i>" . crypt_captcha($random_code) . "</i></big>";

		echo "</td></tr><tr><td><b>" . _TYPESECCODE . " :</b></td><td><input type=\"text\" name=\"code_confirm\" size=\"6\" maxlength=\"5\" /></td></tr>\n"
		. "<tr><td colspan=\"2\">&nbsp;<input type=\"hidden\" name=\"code\" value=\"" . $random_code . "\" /></td></tr>\n";
    }
    else
    {
		echo "<br />";
		if (@extension_loaded('gd')) echo "<img src=\"captcha.php?code=" . $random_code . "\" alt=\"\" title=\"" . _SECURITYCODE . "\" />";
		else echo "<big><i>" . crypt_captcha($random_code) . "</i></big>";
		echo "<br />" . _TYPESECCODE . " : <br /><input type=\"text\" name=\"code_confirm\" size=\"7\" maxlength=\"6\" /><input type=\"hidden\" name=\"code\" value=\"" . $random_code . "\" /><br /><br />";	
    }	
	return($random_code);
}


function crypt_captcha($code)
{
    $temp_code = hexdec(md5($_SERVER['REMOTE_ADDR'] . $code));
    $confirm_code = substr($temp_code, 2, 5);
    return($confirm_code);	
}


?>