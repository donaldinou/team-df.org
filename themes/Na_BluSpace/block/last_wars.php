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
<table style="width:366px;" border="0" cellpadding="0" cellspacing="0">
	<tr style="height:40px;">
		<td style="width:366px;" colspan="5"></td>
	</tr>
<?php
 
 $sql = mysql_query("SELECT warid, type, team, adversaire, url_adv, pays_adv, date_jour, date_mois, date_an, heure, score_team, score_adv FROM " . $nuked['prefix'] . "_match WHERE etat = '1' ORDER BY date_an DESC, date_mois DESC, date_jour DESC, heure DESC LIMIT 0, 4");
 
$compteur = 0;

while (list($warid, $type, $team, $adversaire, $url_adv, $pays_adv, $date_jour, $date_mois, $date_an, $heure, $score_team, $score_adv) = mysql_fetch_array($sql))
{
list ($pays, $ext) = split ('[.]', $pays_adv);

	$adversaire = stripslashes($adversaire);
	
	if ($score_team > $score_adv) $class = "win";	
	if ($score_team == $score_adv) $class = "draw";
	if ($score_team < $score_adv) $class = "loss";
	
	if (strlen($adversaire) > 8) $adversaire = substr($adversaire, 0, 8) . "...";

	if ($type != "") {$tipe = "" . $type . "";}
	else {$tipe = "n.a";}
	
	if ($url_adv != "") {$lien = "<a href=\"" . $url_adv . "\" onclick=\"window.open(this.href); return false;\">" . $adversaire . "</a>";}
	else {$lien = "" . $adversaire . "";}
?>
 <tr style="height:24px;">
  <td style="width:28px;">
  </td>
  <td style="width:33px;" valign="middle">
  <a href="index.php?file=Wars&amp;op=detail&amp;war_id=<?php echo $warid; ?>">
<img class="image" src="themes/Na_BluSpace/images/block/voir.png" border="0" alt="" title="Rapport" />
	</a>
  </td>
  <td style="width:8px;">
  </td>
  <td style="width:280px;">
  
<table style="width:280px;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:30px;">
   <img class="image" src="images/flags/<?php echo $pays_adv; ?>" alt="" title="<?php echo $pays; ?>" />
  </td>
  <td style="width:80px; text-align:left;">
   &nbsp;<?php echo $lien; ?>
  </td>
  <td style="width:80px; text-align:center;">
   <em><?php echo $tipe; ?></em>
  </td>
  <td style="width:90px; text-align:center;" class="<?php echo $class; ?>">
	<?php echo $score_team; ?>&nbsp;-&nbsp;<?php echo $score_adv; ?>&nbsp;
  </td>
 </tr>
</table>

  </td>
  <td style="width:17px;">
  </td>
 </tr>
 <tr style="height:1px;">
  <td style="width:366px;" colspan="5">
  </td>
 </tr>

<?php	
	$compteur++;
}

if ($compteur == 4);
else
{
	$na = 1;
	$nbre_na = 4 - $compteur;
	while ($na <= $nbre_na)
	{
		$na++;
?>
 <tr style="height:24px;">
  <td style="width:28px;">
  </td>
  <td style="width:33px;">
  </td>
  <td style="width:8px;">
  </td>
  <td style="width:280px;">
  
<table style="width:280px;" border="0" cellpadding="0" cellspacing="0">
	<tr>
		<td style="width:20px; text-align:center;">&#8362;</td>
		<td style="width:260px; text-align:left;" colspan="2"><em>&nbsp;pas&nbsp;dispo</em></td>
    </tr>
</table>

  </td>
  <td style="width:17px;">
  </td>
 </tr>
 <tr style="height:1px;">
  <td style="width:366px;" colspan="5">
  </td>
 </tr>

<?php
	}
}
?>

</table>