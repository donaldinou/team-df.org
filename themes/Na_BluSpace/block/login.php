<?php

/*
*************************************************
** Theme nk-arts - Nuked-KlaN b1.7
** Na_BluSpace 
**
** Design par Gigoss & Code par -[sniper]-
** 
** http://www.nk-arts.org
** http://www.nuked-klan.org
*************************************************
*/

?>

<table style="width: 275px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:17px;">
  <td style=" width: 275px;">
  </td>
 </tr>
 <tr style="height:35px;">
  <td style=" width: 275px;" align="right" valign="top">

<?php
 if(!$user)
 {
?>

<table style="width: 275px;" border="0" cellpadding="0" cellspacing="0">
<form action="index.php?file=User&amp;nuked_nude=index&amp;op=login" method="post">
 <tr style="height:35px;">
  <td style="width:200px;">
  
<table style="width:200px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:35px;">
  <td style="width:42px;">
  </td>
  <td style="width:151px;">
  
<table style="width:151px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:2px;">
  <td style="width:151px;">
  </td>
 </tr>
 <tr style="height:14px;">
  <td style="width:151px;">
  
<table style="width:151px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:14px;">
  <td style="width:119px;" valign="top">   
   <input onFocus="this.value=''" type="text" name="pseudo" value="Pseudo" style="font-size:10px; text-align:right; color:#3f608b; border:none; width:100%; height:12px; background:transparent;" />
  </td>
  <td style="width:32px;">
  </td>
 </tr>
</table>
  
  </td>
 </tr>
 <tr style="height:5px;">
  <td style="width:151px;">
  </td>
 </tr>
 <tr style="height:14px;">
  <td style="width:151px;">
  
<table style="width:151px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:14px;">
  <td style="width:32px;">
  </td>
  <td style="width:119px;" valign="top">   
   <input onFocus="this.value=''" type="password" name="pass" value="Password" style="font-size:10px; text-align:right; color:#3f608b; border:none; width:100%; height:12px; background:transparent;" />
  </td>
 </tr>
</table>
  
  </td>
 </tr>
</table>

  </td>
  <td style="width:7px;">
  </td>
 </tr>
</table>

  </td>
  <td style="width:72px;">
   <input type="submit" value="" style="border:none; width:72px; height:35px; background:transparent;" />
  </td>
  <td style="width:3px;">
  </td>
 </tr>
 
</form>
</table>

<?php
 }
 
 else
 {
 
  $sql = mysql_query("SELECT mid FROM " . USERBOX_TABLE . " WHERE user_for = '" . $user[0] . "' AND status = 1");
  $nb_mess_lu = mysql_num_rows($sql);
	
   if($user[5] == "")
   {
    $msg = "vous n'avez pas de message";
   }

   elseif($user[5] == 1)
   {
    $msg = "vous avez <a href=\"index.php?file=Userbox\">" . $user[5] . "</a> message";
   }

   else
   {
    $msg = "vous avez <a href=\"index.php?file=Userbox\">" . $user[5] . "</a> messages";
   }
   
   if($user[1] >= $level_membre)
   {
    $aff_admin = " - <a href=\"index.php?file=Admin\">Administration</a>";
   }
   
   else
   {
    $aff_admin = "";
   }
   
?>

<table style="width:80%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:80%;" align="center">
   <?php echo _WELCOME; ?> <b> <?php echo $user[2]; ?></b>,<br /> <?php echo $msg; ?><br /> [<a href="index.php?file=User&amp;nuked_nude=index&amp;op=logout" title="Déconnection"><span style="color:#FF0000;">x</span></a>] - <a href="index.php?file=User">Compte</a><?php echo $aff_admin; ?>
  </td>
 </tr>
</table>

<?php
 }
?>
  </td>
 </tr>
 <tr style="height:15px;">
  <td style=" width: 275px;">
  </td>
 </tr>
</table>
<map name="inscription" id="inscription"><area shape="rect" coords="6,4,75,10" href="index.php?file=User&amp;op=reg_screen" />
<area shape="rect" coords="80,4,139,10" href="#" /></map>