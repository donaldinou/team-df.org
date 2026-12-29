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

if (eregi("partner.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 
// Pour que le block suivent les regles d'un block "cote" mettre $active = 1
// Pour que le block suivent les regles d'un block "centre" mettre $active = 0
$active = 1;

if($active == 1)
{

	global $nuked, $user;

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

		echo"	<table border=\"0\" width=\"100%\">\n";
		echo"<tr>\n";
		echo"<td>\n";

		echo"" . $start . "";

		$sql8 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = '0'" . $random . " ");
		while(list($id, $code, $affichage) = mysql_fetch_array($sql8))
		{

			if($j < $image_cote)
			{

				$j++;

				echo"	<div align=\"center\">" . $code . "</div>";
				echo"	<br />";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}
		}

		echo"" . $end . "";

		echo"</td>\n";
		echo"</tr>\n";
		echo"</table>\n";

		echo"	&nbsp;<a href=\"index.php?file=X-tra_partner\">Proposer</a>\n";

		if ($user[1] == 9)
		{	

			echo"	(<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . $nb_propos . "</a>)\n";

		}

		echo"	&nbsp;- <a href=\"index.php?file=X-tra_partner&op=see_all_partner\">Voir tous</a>\n";

	}
	else //Blocks centres
	{

		global $nuked, $user;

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

		echo"" . $start . "";
		echo"<div align=\"center\">";

		$sql4 = mysql_query("SELECT id, code, affichage FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' " . $random . " ");
		while(list($id, $code, $affichage) = mysql_fetch_array($sql4))
		{

			if($j < $image_centre)
			{

				$j++;

				echo"" . $code . "&nbsp;";

				$affiche = $affichage + 1;

				$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");

			}
		}
		echo"" . $end . "";

		$sql_nb_propos = mysql_query("SELECT proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'");
		$nb_propos = mysql_num_rows($sql_nb_propos);

		echo"	<br />&nbsp;<a href=\"index.php?file=X-tra_partner\">Proposer</a>\n";

		if ($user[1] == 9)
		{	

			echo"	(<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . $nb_propos . "</a>)\n";

		}

		echo"	&nbsp;- <a href=\"index.php?file=X-tra_partner&op=see_all_partner\">Voir tous</a>\n";

	}

?>