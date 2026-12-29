<?php
//-------------------------------------------------------------------------//
//  Nuked-KlaN - PHP Portal                                                //
//  http://www.nuked-klan.org                                              //
//-------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify   //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.         //
//-------------------------------------------------------------------------//

if (!defined("INDEX_CHECK"))
{
	die ("<center>You cannot open this page directly</center>");
}

global $nuked, $language;
include("modules/Userbox/lang/".$language.".lang.php");

opentable();

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 
$ModName = basename(dirname(__FILE__));
$level_admin = admin_mod($ModName);
if ($visiteur >= $level_admin && $level_admin > -1)
{

    function select_user()
    {
        global $nuked;

        $sql = mysql_query("SELECT id, pseudo, niveau FROM " . USER_TABLE . " WHERE niveau > 0 ORDER BY niveau DESC,date ,pseudo");
        while (list($id_user, $pseudo, $niveau) = mysql_fetch_array($sql))
        {
	    	$pseudo = stripslashes($pseudo);
            echo "<option value=\"" . $id_user . "\">" . $pseudo . " ( " . $niveau . " )</option>\n";
        } 
    } 

	function main()
	{
		global $user;
		
		echo "<form method=\"post\" action=\"index.php?file=Userbox&amp;page=admin&amp;op=send_message\" onsubmit=\"backslash('mess_pv');BBcode_close('mess_pv');\">\n"
		. "<table width=\"50%\" cellspacing=\"1\" cellpadding=\"1\" border=\"0\" style=\"margin-left:auto; margin-right:auto; text-align: center;\">\n"
		. "  <tr>\n"
		. "    <td align=\"center\">\n"
		. "<script type=\"text/javascript\">\n"
		. "function showorhide(faire, id) { \n"
		. "	if (faire == 10) {\n"
		. "		faire = 'block';\n"
		. "	} else {\n"
		. "		faire = 'none';\n"
		. "	}\n"
		. "	if (document.getElementById) { // DOM3 = IE5, NS6\n"
		. "			document.getElementById(id).style.display = faire;\n"
		. "	} else { \n"
		. "		if (document.layers) {	// Netscape 4\n"
		. "				document.id.display = faire;\n"
		. "		} else { // IE 4\n"
		. "				document.all.id.style.display = faire;\n"
		. "		}\n"
		. "	}\n"
		. "}\n"
		. "</script>\n<h3>"._MASSMP."</h3></td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"left\"><b>" . _AUTHOR . " :</b> " . $user[2] . "</td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"left\"><b>"._USERFOR."</b> : <select name=\"niveau\" onchange=\"javascript:showorhide(this.value, 'perso');\">\n"
		. "      <option value=\"0\">"._ALLMEMBERS."</option>\n"
		. "      <option value=\"1\">"._SITEMEMBERS."</option>\n"
		. "      <option value=\"11\">"._TEAMMEMBERS."</option>\n"
		. "      <option value=\"2\">"._NIVOMEMBERS."2)</option>\n"
		. "      <option value=\"3\">"._NIVOMEMBERS."3)</option>\n"
		. "      <option value=\"4\">"._NIVOMEMBERS."4)</option>\n"
		. "      <option value=\"5\">"._NIVOMEMBERS."5)</option>\n"
		. "      <option value=\"6\">"._NIVOMEMBERS."6)</option>\n"
		. "      <option value=\"7\">"._NIVOMEMBERS."7)</option>\n"
		. "      <option value=\"8\">"._NIVOMEMBERS."8)</option>\n"
		. "      <option value=\"9\">"._ADMINMEMBERS."</option>\n"
		. "      <option value=\"10\">"._PERSONALISE."</option></select>\n"
		. "    </td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"left\"><div id=\"perso\" style=\"display:none;position:relative;\">"
		. "      <table>\n<tr>\n<td><b>"._PERSONALISE."</b> : <br />"._AIDE."</td><td align=\"left\"><select name=\"user_for[]\" size=\"8\" multiple=\"multiple\">\n";
		select_user();
		echo "</select>\n</td>\n</tr>\n</table></div></td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"left\"><b>"._SUBJECT."</b> : <input type=\"text\" name=\"subject\" maxlength=\"100\" size=\"55\" /></td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"center\">\n";
		
        buttonBB("mess_pv");

        echo "    </td>\n  </tr>\n  <tr>\n    <td align=\"center\">\n";

        smiley("mess_pv");
		
		echo "    </td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td align=\"left\"><b>"._USERMESS." :</b><br /><textarea id=\"mess_pv\" name=\"corps\" cols=\"65\" rows=\"15\"></textarea></td>\n"
		. "  </tr>\n"
		. "  <tr>\n"
		. "    <td colspan=\"2\" align=\"center\"><br /><input type=\"submit\" value=\""._SEND."\" />&nbsp;<input type=\"button\" value=\"" . _CANCEL . "\" onclick=\"javascript:history.back()\" /></td>\n"
		. "  </tr>\n"
		. "</table>\n</form>\n"
		. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>"._BACK."</b></a> ]</div><br />";
	}
	
    function send_message($subject, $corps, $niveau, $user_for)
    {
        global $user, $nuked;

		$nbselect=count($user_for);
        if ($subject == "" || $corps == "" || $niveau == 10 && $nbselect == 0)
        {
            echo "<br /><br /><div style=\"text-align: center;\">" . _EMPTYFIELD . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
        } else
        {
			if ($niveau==10)
			{
				for($i=0;$i<$nbselect;$i++)
				{
					make_mp($subject, $corps, $user_for[$i], $user[0]);
				}
			} else
			{
				if ($niveau==0)
				{
					$sql=mysql_query("SELECT id FROM $nuked[prefix]"._users."");
				}
				if ($niveau>0&&$niveau<10)
				{
					$sql=mysql_query("SELECT id FROM $nuked[prefix]"._users." WHERE niveau='" . $niveau . "'");
				}
				if ($niveau==11)
				{
					$sql=mysql_query("SELECT id FROM $nuked[prefix]"._users." WHERE team>0");
				}
				if ($niveau==9)
				{
					$sql=mysql_query("SELECT id FROM $nuked[prefix]"._users." WHERE niveau='9'");
				}
				while (list($id) = mysql_fetch_array($sql))
				{
					make_mp($subject, $corps, $id, $user[0]);
				}
			}
			echo "<br /><br /><div style=\"text-align: center;\">" . _MESSSEND . "</div><br /><br />";
			redirect("index.php?file=Userbox&page=admin", 2);
        } 
    }
	
	function make_mp($titre, $message, $user_for, $user_from)
	{
		$date = time();
		$titre = addslashes($titre);
		$message = addslashes($message);
		$user_for = addslashes($user_for);
		$titre = htmlentities($titre);
		$message = htmlentities($message);
		$sql = mysql_query("INSERT INTO " . USERBOX_TABLE . " ( `mid` , `user_from` , `user_for` , `titre` , `message` , `date` , `status` ) VALUES ( '' , '" . $user_from . "' , '" . $user_for . "' , '" . $titre . "' , '" . $message . "' , '" . $date . "' , '0' )");
	}
	
	switch($op)
	{
		case"send_message":
			send_message($subject,$corps,$niveau,$user_for);
			break;

		default:
        	main();
			break;
	}
	
} else if ($level_admin == -1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} else if ($visiteur > 1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} else
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
}  

closetable();

?>
