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

if($float_text == "gauche")
{
 $float_text_aff = "left";
}
elseif($float_text == "droite")
{
 $float_text_aff = "right";
}
else
{
 $float_text_aff = "center";
}
?>

<table style="width:365px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:25px;">
  <td style="width:365px;" colspan="3">
  </td>
 </tr>
 <tr style="height:108px;">
  <td style="width:14px;">
  </td>
  <td style="width:345px;" align="<?php echo $float_text_aff; ?>">
   <?php echo $infos; ?>
  </td>
  <td style="width:16px;">
  </td>
 </tr> 
</table>