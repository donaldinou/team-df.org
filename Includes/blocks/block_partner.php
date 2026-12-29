<?PHP

// -------------------------------------------------------------------------//
// Module X-tra Partner V1.0 pour Nuked-klan 1.7.x et SP4.x                 //
// Par : )V(AGE                                                             //
// http://www.frenchparadise.net - http://frenchparadize.com                //
// -------------------------------------------------------------------------//
// Block Partenaire du module X-tra Partner V1.0                            //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

if (eregi("block_partner.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $language;
translate("modules/X-tra_partner/lang/" . $language . ".lang.php");

///////////////////////////////////////////////////////////////////////////////
// Si le textarea est trop petit ou trop grand par rapport à la largeur de   //
// vos blocks cotés, veuillez modifier la valeur de la variable $cols en	 //
// conséquence. Par défaut cette valeur est de '25'							 //
// --------------------------------------------------------------------------//
// If textarea is too small or too big please modify value of $cols.		 //
// This value is '25' by default.											 //
///////////////////////////////////////////////////////////////////////////////



//translate("modules/Forum/lang/" . $language . ".lang.php");

function affich_block_partner ($blok)
{

	global $nuked, $user;

	$cols = 25;

	$sql = mysql_query("SELECT active FROM " . BLOCK_TABLE . " WHERE bid = '" . $blok['bid'] . "'");
	list($active) = mysql_fetch_array($sql);

	if ($active == 1 || $active == 2) //blocks cotes
	{

		$sql1 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'alea' ");
		list($alea) = mysql_fetch_array($sql1);
//		echo"	alea = " . $alea . "";
//		echo"	<br />";

		if($alea == "on")
		{

			$random = "ORDER BY rand()";

		}
		else
		{

			$random = "";

		}

		$sql2 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'defil_cote'");
		list($defil_cote) = mysql_fetch_array($sql2);
//		echo"	defil_cote = " . $defil_cote . "";
//		echo"	<br />";

		$sql3 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'defil_centre'");
		list($defil_centre) = mysql_fetch_array($sql3);
//		echo"	defil_centre = " . $defil_centre . "";
//		echo"	<br />";

		$sql4 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'image_cote'");
		list($image_cote) = mysql_fetch_array($sql4);
//		echo"	image_cote = " . $image_cote . "";
//		echo"	<br />";

		$sql6 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'hauteur'");
		list($hauteur) = mysql_fetch_array($sql6);
//		echo"	hauteur = " . $hauteur . "";
//		echo"	<br />";

		$sql7 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'vitesse'");
		list($vitesse) = mysql_fetch_array($sql7);
//		echo"	vitesse = " . $vitesse . "";
//		echo"	<br />";

		$sql8 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'navigateur'");
		list($navigateur) = mysql_fetch_array($sql8);
//		echo"	navigateur = " . $navigateur . "";
//		echo"	<br />";

		$sql_nb_propos = mysql_query("SELECT proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'");
		$nb_propos = mysql_num_rows($sql_nb_propos);

		$sql_codepartner = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'codepartner'");
		list($codepartner) = mysql_fetch_array($sql_codepartner);

		if($navigateur != 0)
		{

			if (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE') !== FALSE) 
			{

				// Si utilisateur utilise IE

			}
			else
			{// Si utilisateur n'utilise PAS IE
	
			$defil_cote = 4;
			$defil_centre = 4;

			}
		}

		if($defil_cote == 0)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"left\" loop=\"0\" scrollamount=\"" . $vitesse . "\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_cote == 1)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"right\" loop=\"0\" scrollamount=\"" . $vitesse . "\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_cote == 2)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"down\" loop=\"0\" scrollamount=\"" . $vitesse . "\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_cote == 3)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"up\" loop=\"0\" scrollamount=\"" . $vitesse . "\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		else
		{

			$start = "";
			$end = "";

		}

		$sql7 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'mail'");
		list($mail) = mysql_fetch_array($sql7);
//		echo"	mail = " . $mail . "";
//		echo"	<br />";

		$blok['content'] .= "	<table border=\"0\" width=\"100%\">\n";
		$blok['content'] .= "<tr>\n";
		$blok['content'] .= "<td>\n";

		$blok['content'] .= "" . $start . "";

		$sql8 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = '0'" . $random . " ");
		while(list($id, $code, $affichage) = mysql_fetch_array($sql8))
		{

			if($j < $image_cote)
			{

				$j++;

				$blok['content'] .= "	<div align=\"center\">" . $code . "</div>";
				$blok['content'] .= "	<br />";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}
		}

		$blok['content'] .= "" . $end . "";
		$blok['content'] .= "</td>\n";
		$blok['content'] .= "</tr>\n";
		$blok['content'] .= "</table>\n";

		if($codepartner != 1)
		{

			$blok['content'] .= "	&nbsp;<div align=\"center\"><a href=\"index.php?file=X-tra_partner\">" . _XTOPROPOSE . "</a>\n";

			if ($user[1] == 9)
			{	

				$blok['content'] .= "	(<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . $nb_propos . "</a>)\n";

			}
		}
		else
		{

			$sql_my_code = mysql_query("SELECT code FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = '2'");
			list($my_code) = mysql_fetch_array($sql_my_code);

				$blok['content'] .= "	<table width=\"100%\" border=\"0\" align=\"center\">\n";
					$blok['content'] .= "	<tr>\n";
						$blok['content'] .= "	<td>\n";

?>

<script type="text/javascript">
 function copy2Clipboard(obj)
   {
     var textRange = document.body.createTextRange();
     textRange.moveToElementText(obj);
     textRange.execCommand("Copy");
   }
</script>

<?PHP

					$blok['content'] .= "	<form name=\"formulaire00\">\n";
					$blok['content'] .= "	<strong>" . _CREATELINK . "</strong>\n";
						$blok['content'] .= "	<div align=\"center\">\n";
						$blok['content'] .= "	<textarea name=\"texte\" cols=\"" . $cols . "\" rows=\"5\" readonly>" . $my_code . "</textarea>\n";
//						$blok['content'] .= "	<input type=button value=\"" . _XCOPYTHISCODE . "\" onClick=\"copy2Clipboard(document.formulaire.texte)\">\n";
						$blok['content'] .= "	</form>\n";
						$blok['content'] .= "	" . $my_code . "\n";
						$blok['content'] .= "	</div></td>\n";
					$blok['content'] .= "	</tr>\n";
				$blok['content'] .= "	</table>\n";

			$blok['content'] .= "	<div align=\"center\"><a href=\"index.php?file=X-tra_partner\">" . _XTOPROPOSE . "</a>\n";

			if ($user[1] == 9)
			{

				$blok['content'] .= "	&nbsp;(<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . $nb_propos . "</a>)\n";

			}

		}

		$blok['content'] .= "	&nbsp;- <a href=\"index.php?file=X-tra_partner&op=see_all_partner\">" . _XSEEALLB . "</a></div>\n";

	    return $blok;

	}
	else //Blocks centres
	{

		$sql1 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'alea' ");
		list($alea) = mysql_fetch_array($sql1);

		if($alea == "on")
		{

			$random = "ORDER BY rand()";

		}
		else
		{

			$random = "";

		}

//		echo"	alea = " . $alea . "";
//		echo"	<br />";

		$sql2 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'defil_centre'");
		list($defil_centre) = mysql_fetch_array($sql2);
//		echo"	defil_centre = " . $defil_centre . "";
//		echo"	<br />";
	
		if($defil_centre == 0)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"left\" loop=\"0\" scrollamount=\"5\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_centre == 1)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"right\" loop=\"0\" scrollamount=\"5\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_centre == 2)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"down\" loop=\"0\" scrollamount=\"5\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		elseif($defil_centre == 3)
		{

			$start = "<marquee behavior=\"scroll\" height=\"" . $hauteur . "\" direction=\"up\" loop=\"0\" scrollamount=\"5\" scrolldelay= \"10\" onmouseover=\"this.stop()\" onmouseout=\"this.start()\">";
			$end = "</marquee>";

		}
		else
		{

			$start = "";
			$end = "";

		}

	
		$sql3 = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'image_centre'");
		list($image_centre) = mysql_fetch_array($sql3);
//		echo"	image_centre = " . $image_centre . "";
//		echo"	<br />";

		$blok['content'] .= "" . $start . "";
		$blok['content'] .= "<div align=\"center\">";

		$sql4 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' " . $random . " ");
		while(list($id, $code, $affichage) = mysql_fetch_array($sql4))
		{

			if($j < $image_centre)
			{

				$j++;

				$blok['content'] .= "" . $code . "&nbsp;";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}
		}
		$blok['content'] .= "" . $end . "";

		$sql_nb_propos = mysql_query("SELECT proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'");
		$nb_propos = mysql_num_rows($sql_nb_propos);

		$blok['content'] .= "	<br /><div align=\"center\">&nbsp;<a href=\"index.php?file=X-tra_partner\">" . _XTOPROPOSE . "</a>\n";

		if ($user[1] == 9)
		{	

			$blok['content'] .= "	(<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . $nb_propos . "</a>)\n";

		}

		$blok['content'] .= "	&nbsp;- <a href=\"index.php?file=X-tra_partner&op=see_all_partner\">" . _XSEEALLB . "</a></div>\n";

    	return $blok;

	}
}

function edit_block_partner($bid)
{

    global $nuked, $language;

    $sql = mysql_query("SELECT active, position, titre, module, content, type, nivo, page FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
    list($active, $position, $titre, $modul, $content, $type, $nivo, $pages) = mysql_fetch_array($sql);
    $titre = stripslashes($titre);
    $titre = htmlentities($titre);

    if ($active == 1) $checked1 = "selected=\"selected\"";
    else if ($active == 2) $checked2 = "selected=\"selected\"";
	else if ($active == 3) $checked3 = "selected=\"selected\"";
    else if ($active == 4) $checked4 = "selected=\"selected\"";
	else $checked0 = "selected=\"selected\"";

    echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/block.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
    . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINBLOCK . "</h3></div>\n"
    . "<form method=\"post\" action=\"index.php?file=Admin&amp;page=block&amp;op=modif_block\">\n"
    . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"2\" border=\"0\">\n"
    . "<tr><td><b>" . _TITLE . "</b></td><td><b>" . _BLOCK . "</b></td><td><b>" . _POSITION . "</b></td><td><b>" . _LEVEL . "</b></td></tr>\n"
    . "<tr><td align=\"center\"><input type=\"text\" name=\"titre\" size=\"40\" value=\"" . $titre . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"active\">\n"
    . "<option value=\"1\" " . $checked1 . ">" . _LEFT . "</option>\n"
    . "<option value=\"2\" " . $checked2 . ">" . _RIGHT . "</option>\n"
    . "<option value=\"3\" " . $checked3 . ">" . _CENTERBLOCK . "</option>\n"
    . "<option value=\"4\" " . $checked4 . ">" . _FOOTERBLOCK . "</option>\n"
    . "<option value=\"0\" " . $checked0 . ">" . _OFF . "</option></select></td>\n"
    . "<td align=\"center\"><input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td>\n"
    . "<td align=\"center\"><select name=\"nivo\"><option>" . $nivo . "</option>\n"
    . "<option>0</option>\n"
    . "<option>1</option>\n"
    . "<option>2</option>\n"
    . "<option>3</option>\n"
    . "<option>4</option>\n"
    . "<option>5</option>\n"
    . "<option>6</option>\n"
    . "<option>7</option>\n"
    . "<option>8</option>\n"
    . "<option>9</option></select></td></tr><tr><td colspan=\"4\">&nbsp;</td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><b>" . _PAGESELECT . " :</b></td></tr><tr><td colspan=\"4\">&nbsp;</td></tr>\n"
    . "<tr><td colspan=\"4\" align=\"center\"><select name=\"pages[]\" size=\"8\" multiple=\"multiple\">\n";

    select_mod2($pages);

    echo "</select></td></tr><tr><td colspan=\"4\" align=\"center\"><br />\n"
    . "<input type=\"hidden\" name=\"type\" value=\"" . $type . "\" />\n"
    . "<input type=\"hidden\" name=\"bid\" value=\"" . $bid . "\" />\n"
    . "<input type=\"submit\" name=\"send\" value=\"" . _MODIFBLOCK . "\" />\n"
    . "</td></tr></table>"
    . "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=block\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

} 
?>