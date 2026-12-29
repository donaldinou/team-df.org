<table style="width: 100%;" cellpadding="3" cellspacing="3">
<?php
	
	$niveau = ($user) ? $user[1] : 0; $where = '';

	for ($i=0; $i<=3; $i++) {
	
		$dl = mysql_query ("SELECT id,titre,type FROM $nuked[prefix]_downloads WHERE $niveau >= level ORDER BY id DESC LIMIT $i,1");
		list ($id,$titre,$type) = mysql_fetch_row($dl);
		
		$dl_cat = mysql_query ("SELECT titre FROM $nuked[prefix]_downloads_cat WHERE cid='$type'");
		list ($cat) = mysql_fetch_row ($dl_cat);
		
		$titre = stripslashes($titre); $titre = (strlen($titre) > 35) ? substr($titre,0,35) . "..." : $titre;
		$titre = "<a href='?file=Download&amp;op=description&amp;dl_id=$id' style='font-size:9px;color:#000000;'>$titre</a>";
		
		if (empty ($cat)) { $cat = "Aucune"; $type = 0; }
		
		if (!empty ($id)) {
			
			echo '<tr><td><div style="padding-left:35px;text-align:left;\">' . $titre . '</div></td>
				</tr>';	
		}
	}
?>
</table>