<?php
	echo "
	<table style=\"margin-left:auto;margin-right:auto;width:100%;border:0px;\" cellspacing=\"3\" cellpadding=\"3\">";
		for ( $j = 1; $j <= 4; $j++ )
		{
		$b = $j - 1;
		$sql = mysql_query("SELECT titre, id, forum_id FROM " . $nuked['prefix'] . "_forums_threads ORDER BY id DESC LIMIT " . $b . ", " . $j . "");
		list ( $titre, $id, $forum_id ) = mysql_fetch_row($sql);
		if ( strlen($titre) > 33 ) 
		{ $titre = substr($titre, 0, 33)."..."; }
		echo "
		<tr>
			<td style=\"width:100%;height:10px;padding-left:35px;\"><a href=\"index.php?file=Forum&amp;page=viewtopic&amp;forum_id=" . $forum_id . "&amp;thread_id=" . $id . "\" style=\"font-size:9px;color:#000000;\">" . $titre . "</a>
			</td>
		</tr>";
		}
	echo "
	</table>";
?>