<?php

global $nuked, $file, $language, $user, $bgcolor3, $bgcolor2;
translate("modules/News/lang/" . $language . ".lang.php");


$sql2 = mysql_query("SELECT active FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
list($active) = mysql_fetch_array($sql2);

$day = time();

    echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;width:100%; padding-top:0px;border:0px;\" cellspacing=\"3\" cellpadding=\"3\">\n";

    $sql = mysql_query("SELECT id, titre, date, auteur, auteur_id FROM " . NEWS_TABLE . " WHERE " . $day . " >= date ORDER BY date DESC LIMIT 0, 4");
    while (list($news_id, $titre, $date, $autor, $autor_id) = mysql_fetch_array($sql))
    {
        $date = strftime("%x %H:%M", $date);
        $titre = stripslashes($titre);
        $titre = htmlentities($titre);
        $autor = stripslashes($autor);

		if ( strlen($titre) > 30 ) 
		{ $titre = substr($titre, 0, 30)."..."; }

            if ($autor_id != "")
            {
            $sql2 = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
            list($auteur) = mysql_fetch_array($sql2);
            $auteur = stripslashes($auteur);
            } 
            else
            {
                $auteur = $autor;
            } 

  echo "<tr><td style=\"padding-left:35px;\">&nbsp;<a href=\"index.php?file=News&amp;op=index_comment&amp;news_id=" . $news_id . "\" style=\"font-size:9px;color:#000000;\">" . $titre . "</a></td>\n"
	. "</tr>\n";
    } 
    echo "</table>\n";
?>