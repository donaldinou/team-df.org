<?php
echo "
<table width=\"100%\" border=\"0\" cellspacing=\"3\" cellpadding=\"3\">";
for($i = 1; $i <= 4; $i++) 
{
	$a=$i-1;
	$sql=mysql_query("SELECT pseudo, date FROM " . $nuked['prefix'] . "_users ORDER BY date DESC LIMIT " . $a . "," . $i ." ");
	list($pseudo, $id)=mysql_fetch_row($sql);
	
	if ( strlen($pseudo) > 12 ) 
    { $pseudo = substr($pseudo, 0, 12)."..."; }
	
	echo "<tr>
			<td width=\"100%\" style=\"padding-left:5px;color:#000000;\">"; if($pseudo != "") { echo "<a href=\"?file=Members&op=detail&autor=" . $pseudo . "\" style=\"padding-left:5px;color:#c7e520;font-weight:bold;\" >$pseudo</a> -  ". date('d/m/Y', $id); } echo "
			</td>
		</tr>";
}
echo "</table>";
?>