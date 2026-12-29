<?php 
require_once(dirname(__FILE__).'/../config/config.php');

$coloroflink = $arrayOfColor[$current_color];
$nb=nbvisiteur();
if($nb[0]>1){$s0="s";}
if($nb[1]>1){$s1="s";}
if($nb[2]>1){$s2="s";}


$sql=mysql_query("SELECT mid FROM $nuked[prefix]"._userbox." WHERE user_for='$user[2]' AND status=0");
$nb_mess=mysql_num_rows($sql);
list($mid) = mysql_fetch_array($sql);

if($nb_mess>0){
$mess=""._YOUVE." <a href=\"index.php?file=Userbox&amp;op=show_message&amp;mid=$mid\">($nb_mess)</a> new private message";
}else{
$mess=""._YOUVE." <a href=\"index.php?file=Userbox\">($nb_mess)</a> nouveau message dans votre bo&#xEE;te";}

if (!$user){
$theuser = "<form action=\"index.php?file=User&amp;nuked_nude=index&amp;op=login\" method=\"post\" style=\"padding: 0px; margin: 0px;\">
	<table cellspacing=\"0\" cellpadding=\"0\" style=\"width: 100%;\">
		<tr>
			<td style=\"width: 65%;text-align: center;\">
				<input type=\"text\" name=\"pseudo\" value=\"Login\" style=\"font-size: 10px;padding-right: 5px;\" />
						<input type=\"password\" name=\"pass\"  value=\"Pass-Word\" style=\"font-size: 10px;padding-right: 5px;\"  />
						<input type=\"submit\" value=\"OK\" style=\"width:49px;font-size:10px;\" />
						</td>
			<td style=\"text-align: left;width:35%;\"><strong><a href=\"index.php?file=User&amp;op=reg_screen\" style=\"font-size: 9px;color:$coloroflink;\">ENREGISTREZ VOUS !</a></strong> - <a href=\"index.php?file=User&amp;op=oubli_pass\" style=\"font-size: 9px;\">Pass perdu?</a></td>
		</tr>
	</table>
</form>";

}else{

$theuser = "<div style=\"padding-left:20px;\">  "._WELCOME." <b>$user[2]</b>  | <a href=\"index.php?file=User\" style=\"color:$coloroflink;font-weight:bold;\">Acc&#xE9;der &#xE0; votre compte</a> | <a href=\"index.php?file=Admin\">Administration</a> | <a href=\"index.php?file=User&amp;nuked_nude=index&amp;op=logout\">"._LOGOUT."</a></div>";
}
	
echo"	<table cellspacing=\"0\" cellpadding=\"0\" style=\"width:100%;\">
			<tr>
				<td style=\"width:100%;\">$theuser</td>
			</tr>
			</table>"; ?>