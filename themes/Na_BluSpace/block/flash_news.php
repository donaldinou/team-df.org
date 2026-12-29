<?php

/*
*************************************************
** Theme nk-arts - Nuked-KlaN b1.7
** Na_Blueycss 
**
** Design par Gigoss & Code par -[sniper]-
** 
** http://www.nk-arts.org
** http://www.nuked-klan.org
*************************************************
*/

?>

<table style="width:951px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:40px">
  <td style="width:169px">
  </td>
  <td style="width:780px">
  
<table style="width:780px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:14px">
  <td style="width:780px">
  </td>
 </tr>
 <tr style="height:15px">
  <td style="width:780px">
   <MARQUEE behavior="scroll" align="center" direction="left" width="100%" height="100%" scrollamount="1.2" scrolldelay="1" onmouseover='this.stop()' onmouseout='this.start()'>
   
<?php
 $sql = mysql_query("SELECT id, cat, titre, date FROM " . $nuked['prefix'] . "_news ORDER BY date DESC LIMIT 0, 4"); 
 $compteur = 0;

 while (list($id, $cat, $titre, $date) = mysql_fetch_array($sql))
 {
   if (strlen($titre) > 40) $titre = substr($titre, 0, 40) . "...";
   
?>
<b> [<a href="index.php?file=News&amp;op=index_comment&amp;news_id=<?php echo $id; ?>"><?php echo $titre; ?></a>] <?php //echo $aff_bare; ?></b>

<?php  	
 $compteur++;
 }
 
if ($compteur == 0)
{
?>
   Pas de news...
<?php
}
?>
   </MARQUEE> 
  </td>
 </tr>
 <tr style="height:11px">
  <td style="width:780px">
  </td>
 </tr>
</table>  
  
  </td>
  <td style="width:2px">
  </td>
 </tr>
</table>