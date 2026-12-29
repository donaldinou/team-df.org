<?PHP

// -------------------------------------------------------------------------//
// Module X-tra Partner V1.0 pour Nuked-klan 1.7.x et SP4.x                 //
// Par : )V(AGE                                                             //
// http://www.frenchparadise.net - http://frenchparadize.com                //
// -------------------------------------------------------------------------//
// Module X-tra Partner V1.0 for Nuked-klan 1.7.x and SP4.x                 //
// by : )V(AGE                                                              //
// http://www.frenchparadise.net - http://frenchparadize.com                //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//


$copyright = "<a href=\"http://nk.gamez.solexine.fr/index.php?file=Forum&page=viewtopic&forum_id=24&thread_id=25587\" target=\"_blank\">" . _XBUGSUGGEST . "</a> <a href=\"http://www.frenchparadise.net\" target=\"_blank\">)V(AGE</a> " . _XFOR . " <a href=\"http://www.nuked-klan.org\" target=\"_blank\">Nuked-Klan.org</a>";

$version = "1.0";

global $language;
translate("modules/X-tra_partner/lang/" . $language . ".lang.php");

function see_all_partner ()

{

	opentable();

	global $nuked, $bgcolor1, $bgcolor2, $bgcolor3, $copyright; // Intégration des variables NK utilisées dans cette fonction

	$sql_all_partner = mysql_query("SELECT nom, code FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = '0'"); // Requête pour le calcul du nombre de sponsor ET la récupération des noms et codes de chacun des partenaires qui NE SONT PAS en attente de validation.
	$nb_partner = mysql_num_rows($sql_all_partner); // Calcul du nombre de partenaire

	$active_p = mysql_query("SELECT titre FROM " . $nuked['prefix'] . "_block WHERE type = 'partner' AND active > '0'");
	list($act_partner) = mysql_fetch_row($active_p);

	$act_partner = stripslashes($act_partner);

	echo"	<p><br />\n"
			."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
			."<strong><a href=\"index.php?file=X-tra_partner&op=see_all_partner\">" . _XSEEALL . " " . $act_partner . "</a>\n";

	$sql_active_s = mysql_query("SELECT titre FROM " . $nuked['prefix'] . "_block WHERE type = 'sponsor' AND active > '0'");
	list($act_sponsor) = mysql_fetch_array($sql_active_s);

	if($act_sponsor != "")
	{

		$act_sponsor = stripslashes($act_sponsor);

		echo	" - \n"
				."<a href=\"index.php?file=X-tra_partner&op=see_all_sponsor\">" . _XSEEALL . " " . $act_sponsor . "</a>\n";

	}

	echo	" - \n"
			."<a href=\"index.php?file=X-tra_partner&op=propose\">" . _XPROPOSEPARTNER . "</a></strong></p>\n"
			."<p><h4>" . _XTHE . " " . $act_partner . "</h4></p></div>\n"
			."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  			."<tr style=\"background: " . $bgcolor3 . ";\">\n"
					."<td width=\"50%\"><div align=\"center\"><strong>" . XNAME . "</strong></div></td>\n"
					."<td><div align=\"center\"><strong>" . _XPIC . "</strong></div></td>\n"
				."</tr>\n";

			if($nb_partner == 0) // Si il n'y aucun sponsor
			{

				echo"	<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td colspan=\"2\"><div align=\"center\">" . _XNO . " " . $act_partner . ".</div></td>\n"
				."</tr>\n";

			}
			else // Si le nombre de sponsor n'est pas égal à 0
			{

				while(list($nom, $code) = mysql_fetch_array($sql_all_partner)) // Boucle pour la génération dynamique du tableau des partenaires
				{

					////////////////////////////////////////////////////////////////////////
					// Début du script pour "colorer" dynamiquement les lignes du tableau //
					//////////////////////////////////////////////////////////////////////////////////

					if ($j == 0) // Si $j est strictement égal à 0
					{

						$bg = $bgcolor1;
						$j++; // $j++ égal $j+$j
					} 
					else // Si $j n'est pas égal à 0
					{

   		             	$bg = $bgcolor2;
   	    	         	$j = 0; // $j est réinitialisé à 0

           		 	} 

					////////////////////////////////////////////////////////////////////////////////
					// Fin du script pour "colorer" dynamiquement les lignes du tableau //
					//////////////////////////////////////////////////////////////////////

					echo	"<tr style=\"background: " . $bg . ";\">\n"
						."<td><div align=\"left\">" . $nom . "</div></td>\n"
						."<td><div align=\"center\">" . $code . "</div></td>\n"
					."</tr>\n";

				} // Fin de la boucle. Tant qu'il y a un partenaire la boucle continuera
			}
			echo"	</table>\n";

			echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";
			echo"	<br /><br /><br /><br /><div align=\"right\">" . $copyright . "</div>\n";

	closetable();

}

function see_all_sponsor ()

{

	opentable();

	global $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $nuked;

	$sql_nb_sponsor = mysql_query("SELECT id FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '1'");
	$nb_sponsor = mysql_num_rows($sql_nb_sponsor);

	$active_p = mysql_query("SELECT titre FROM " . $nuked['prefix'] . "_block WHERE type = 'partner' AND active > '0'");
	list($act_partner) = mysql_fetch_row($active_p);

	$act_partner = stripslashes($act_partner);

	echo"	<p><br />\n"
			."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
			."<strong><a href=\"index.php?file=X-tra_partner&op=see_all_partner\">" . _XSEEALL . " " . $act_partner . "</a>\n";

	$sql_active_s = mysql_query("SELECT titre FROM " . $nuked['prefix'] . "_block WHERE type = 'sponsor' AND active > '0'");
	list($act_sponsor) = mysql_fetch_array($sql_active_s);

	if($act_sponsor != "")
	{

		$act_sponsor = stripslashes($act_sponsor);

		echo	" - \n"
				."<a href=\"index.php?file=X-tra_partner&op=see_all_sponsor\">" . _XSEEALL . " " . $act_sponsor . "</a>\n";

	}

		echo	" - \n"
			."<a href=\"index.php?file=X-tra_partner&op=propose\">" . _XPROPOSEPARTNER . "</a></strong></p>\n"
			."<p><h4>" . _XTHE . " " . $act_sponsor . "</h4></p></div>\n"
			."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  			."<tr style=\"background: " . $bgcolor3 . ";\">\n"
					."<td width=\"50%\"><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
					."<td><div align=\"center\"><strong>" . _XPIC . "</strong></div></td>\n"
				."</tr>\n";

			if($nb_sponsor == 0)
			{

				echo"	<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td colspan=\"2\"><div align=\"center\">" . _XNO . " " . $act_sponsor . ".</div></td>\n"
				."</tr>\n";

			}	
			else
			{

				$sql_all_sponsor = mysql_query("SELECT nom, code FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '1' AND proposition = '0'");
				while(list($nom, $code) = mysql_fetch_array($sql_all_sponsor))
				{

					if ($j == 0)
					{

						$bg = $bgcolor1;
						$j++;

					} 
					else
					{

   		             	$bg = $bgcolor2;
   	    	         	$j = 0;

           		 	} 

					echo	"<tr style=\"background: " . $bg . ";\">\n"
						."<td><div align=\"left\">" . $nom . "</div></td>\n"
						."<td><div align=\"center\">" . $code . "</div></td>\n"
					."</tr>\n";

				}
			}
			echo"	</table>\n";

			echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";
			echo"	<br /><br /><br /><br /><div align=\"right\">" . $copyright . "</div>\n";

	closetable();

}

function propose ()

{

	opentable();

	global $bgcolor1, $bgcolor2, $bgcolor3, $user, $nuked, $copyright; // Intégration des variables NK utilisées dans cette fonction

	$sql_nb_proposition = mysql_query("SELECT proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'"); // Requête allant chercher les champs ou "proposition" est égal à 1
	$nb_proposition = mysql_num_rows($sql_nb_proposition); // Addition du nombre de champs "proposition" égal à 1
	
	$sql_my_code = mysql_query("SELECT code FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = '2'");
	list($my_code) = mysql_fetch_array($sql_my_code);

////////////////////////////////////////
// Début de vérification du proposant //
//////////////////////////////////////////////////

	if($user[2] != "") // Si le proposant EST un membre
	{

		$pseudo = $user[2]; // $pseudo contient le nom du membre
		$name = "value=\"" . $pseudo . "\" readonly"; // Intégration de "$pseudo" dans la balise "value=" dans la variable "$name" suivit de "readonly", interdisant ainsi sa modification

	}
	else //Si le proposant n'est pas un membre
	{

		$name = "value=\"\""; // Intégration d'une balise "value=" VIDE et sans "readonly" dans la variable "$name"

	}

////////////////////////////////////////////////
// Fin de vérification du proposant //
//////////////////////////////////////

	echo"	<p><br />\n"
			."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
			."<strong><a href=\"index.php?file=X-tra_partner&op=see_all_partner\">" . _XSEEALLPARTNERS . "</a>\n"
			." - \n"
			."<a href=\"index.php?file=X-tra_partner&op=see_all_sponsor\">" . _XSEEALLSPONSORS . "</a>\n"
			." - \n"
			."<a href=\"index.php?file=X-tra_partner&op=propose\">" . _XPROPOSEPARTNER . "</a></strong></p>\n"
			."<p><h4>" . _XPROPOSEPARTNER . "</h4></p></div>\n";
			
	echo"	<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  			."<tr style=\"background: " . $bgcolor3 . ";\">\n"
					."<td width=\"50%\"><div align=\"center\"><strong>" . _XPARTNERCONDITIONS . "</strong></div></td>\n"
				."</tr>\n"
  	  			."<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td width=\"50%\"><div align=\"left\">" . _XCONDITIONS . "</div><br /><br />\n";
						echo"	<table width=\"100%\" border=\"0\" align=\"center\">\n"
								."<tr>\n"
								    ."<td>\n";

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

      						echo"	<strong>" . _XLINK . "</strong><br />\n"
      								."<form name=\"formulaire00\">\n"
    	    						."<div align=\"center\">\n"
	          						."<textarea name=\"texte\" cols=\"50\" rows=\"5\" readonly>" . $my_code . "</textarea>\n"
          							."<br />\n"
          							."<input type=button value=\"" . _XCOPY . "\" onClick=\"copy2Clipboard(document.formulaire.texte)\">\n"
      								."</form>\n"
									."$my_code<br />\n"
									."<span id=\"textespan\">" . _XTHISCODE . "</span><br />\n"
          						."</div></td>\n"
							."</tr>\n"
						."</table>\n"
					."</td>\n"
				."</tr>\n"
			."</table>\n";

	echo"	<form id=\"formulaire\" name=\"formulaire\" method=\"post\" action=\"index.php?file=X-tra_partner&op=do_propose\">\n"
			."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  			."<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td width=\"50%\"><div align=\"left\"><strong>" . _XNAMEOF . " : </strong></div></td>\n"
					."<td><input name=\"nom\" type=\"text\" maxlength=\"255\" /></td>\n"
				."</tr>\n"
  	  			."<tr style=\"background: " . $bgcolor2 . ";\">\n"
					."<td width=\"50%\"><div align=\"left\"><strong>" . _XNICK . " : </strong></div></td>\n"
					."<td><input name=\"pseudo\" type=\"text\" maxlength=\"255\" " . $name . "/></td>\n"
				."</tr>\n"
				."<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td width=\"50%\"><strong>" . _XURL . " : </strong></td>\n"
					."<td><input name=\"url\" type=\"text\" maxlength=\"255\" /></td>\n"
				."</tr>\n"
				."<tr style=\"background: " . $bgcolor2 . ";\">\n"
					."<td><strong>" . _XPICURL . " : </strong></td>\n"
					."<td><input name=\"image\" type=\"text\" maxlength=\"255\" /></td>\n"
				."</tr>\n"
				."<tr style=\"background: " . $bgcolor3 . ";\">\n"
					."<td colspan=\"2\"><div align=\"center\"><input type=\"button\" name=\"generate\" value=\"" . _XGENERATE . "\" onclick=\"AddScript();\"/></div></td>\n"
				."</tr>\n";

/////////////////////////////////////////////////////////////////////////////////////////////////////////
// Fermeture de la balise PHP pour insérer plus simplement le javascript de génération du "code image" //
// Début du javascript																				   //
///////////////////////////////////////////////////////////////////////////////////////////////////////////////////
?>

<script type="text/javascript">
function AddScript() { 
var Script = document.formulaire.url.value;
var Script2 = document.formulaire.image.value;
var Script3 = document.formulaire.nom.value;
if(document.formulaire.code.value!= ''){
var Script4 = document.formulaire.code.value + '\n';
}else{
var Script4=''
}
document.formulaire.code.value = '<a href="' +Script +'"  target="_blank"><img src="' +Script2 +'" alt="' +Script3 +'" border="0" width="88" height="31"/></a>';
document.formulaire.text1.value = '';
}
</script>

<?PHP
/////////////////////////////////////////////////////////////////
// Ouverture de la balise PHP pour continuer le code //
// Fin du javascript								 //
///////////////////////////////////////////////////////

				echo"<tr style=\"background: " . $bgcolor1 . ";\">\n"
					."<td width=\"50%\" valign=\"top\"><strong>" . _XCODE . " :</strong> <br /><br /></td>\n"
					."<td><textarea name=\"code\" cols=\"40\" rows=\"10\" readonly></textarea></td>\n"
				."</tr>\n";

		$pseudoip = "" . $pseudo . " - " . $user[3] . ""; // Intégration du pseudo ainsi que de l'ip ($user[3]) du proposant dans "$pseudoip"

	echo"	<tr style=\"background: " . $bgcolor3 . ";\">\n"
			."<td colspan=\"2\"><div align=\"center\">\n"
			."<input type=\"hidden\" name=\"pseudoip\" value=\"" . $pseudoip . "\">\n"
			."<input type=\"hidden\" name=\"op\" value=\"do_propose\">\n"
			."<input type=\"submit\" name=\"Submit2\" value=\"" . _XSEND . "\" />\n"
			."</div></td>\n"
			."<tr>\n"
			."</form>\n"
			."</table>\n";

	echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";
	echo"	<br /><br /><br /><br /><div align=\"right\">" . $copyright . "</div>\n";

	closetable();

}


function do_propose ($nom, $pseudo, $pseudoip, $code, $version)

{

	opentable();

	global $nuked;

////////////////////////////////////
// Début vérification des données //
//////////////////////////////////////////////

	if($code == "") // Si "$code" EST vide
	{

		$avert_0 = "" . _XAVERTI12 . " !";
		$error_0 = 1;

	}
	else // Si "$code" N'EST PAS vide
	{

		$error_0 = 0;

	}
	
	if($nom == "") // Si "$nom" EST vide
	{

		$avert_1 = "" . _XAVERTI1 . " !";
		$error_1 = 1;

	}
	else  // Si "$nom" N'EST PAS vide
	{

		$error_1 = 0;

	}

	$verif_error = $error_0 + $error_1; // Addition des erreurs

////////////////////////////////////////////
// Fin vérification des données //
//////////////////////////////////

///////////////////////////
// Affichage du résultat //
/////////////////////////////////////

	if($verif_error != 0) // Si "$verif_error" N'EST PAS EGAL à 0 
	{

		echo"	<div align=\"center\"><h3>" . _XERROR . " ! (" . $verif_error . ")</h3></div>\n";

		if($error_0 != 0) // Si "$error_0" N'EST PAS EGAL à 0
		{

			echo"	<br /><br />" . $avert_0 . "\n";

		}

		if($error_1 != 0) // Si "$error_1" N'EST PAS EGAL à 0
		{

			echo"	<br /><br />" . $avert_1 . "\n";

		}

		echo"	<br /><br />\n"
				."<div align=\"center\">" . _XPLZMODIFY . "</div><br />\n"
				."<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=X-tra_partner\"><b>" . _BACK . "</b></a> ]</div><br />\n";

	}
	else // Si "$verif_error" EST egal à 0
	{

		$date = date("d/m/y");

		$upd0 = mysql_query("INSERT INTO " . $nuked['prefix']  . "_xtra_partner ( `id` , `date` , `nom` , `categorie` , `code` , `affichage` , `pseudo` , `proposition` ) VALUES ( '' , '" . $date . "' , '" . $nom . "' , '0' , '" . $code . "' , '' , '" . $pseudoip . "' , '1' )"); // Insertion des infos données par le proposant

		echo"	<div align=\"center\"><h3>" . _XADDSUCESSPARTNER . "</h3></div>\n"
				."<br /><br /><div align=\"center\">" . $code . "</div>\n";
				redirect("index.php?file=X-tra_partner", 5);

	}

	$sql_mail = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'mail'"); // Requête allant chercher le champs "mail"
	list($mail) = mysql_fetch_array($sql_mail); // On met le résultat dans la variable $mail

	if ($mail == "on") // Si $mail est STRICTEMENT égal a 'on'
	{

		$sql_averti = mysql_query("SELECT value FROM " . $nuked['prefix'] . "_xtra_partner_config WHERE name = 'averti'");
		list($averti) = mysql_fetch_array($sql_averti);
		
		if ($averti == $nuked['mail'])
		{

			$date2 = strftime("%x %H:%M", $date); 

			$subject = "" . _XPROPOSEOFPARTNER . "";
			$corps = $pseudoip . " " . _XDOPROPOSE . "\r\n" . $nuked['url'] . "/index.php?file=X-tra_partner&page=admin&op=add_partner\r\n\r\n" . $nuked['name'] . " - " . $nuked['slogan'];
			$from = "From: " . $nuked['name'] . " <" . $nuked['mail'] . ">\r\nReply-To: " . $nuked['mail'];

			$subject = @html_entity_decode($subject);
			$corps = @html_entity_decode($corps);
			$from = @html_entity_decode($from);	

			mail($nuked['mail'], $subject, $corps, $from);

		}
		else
		{

			$sql_averti = mysql_query("SELECT value FROM " . $nuked['prefix'] . "_xtra_partner_config WHERE name = 'averti'");
			list($averti) = mysql_fetch_array($sql_averti);

			$sql_nb_member = mysql_query("SELECT id FROM " . $nuked['prefix'] . "_users WHERE id = '" . $averti . "'");
			$nb_member = mysql_num_rows($sql_nb_member);

			if($nb_member >= 1)
			{
			
				$sql_member = mysql_query("SELECT mail FROM " . $nuked['prefix'] . "_users WHERE id = '" . $averti . "'");
				list($mail) = mysql_fetch_array($sql_member);

				$date2 = strftime("%x %H:%M", $date); 

				$subject = "" . _XPROPOSEOFPARTNER . "";
				$corps = $pseudoip . " " . _XDOPROPOSE . "\r\n" . $nuked['url'] . "/index.php?file=X-tra_partner&page=admin&op=add_partner\r\n\r\n" . $nuked['name'] . " - " . $nuked['slogan'];
				$from = "From: " . $nuked['name'] . " <" . $mail . ">\r\nReply-To: " . $mail;

				$subject = @html_entity_decode($subject);
				$corps = @html_entity_decode($corps);
				$from = @html_entity_decode($from);	

				mail($mail, $subject, $corps, $from);
			
			}
			else
			{

				$date2 = strftime("%x %H:%M", $date); 

				$subject = "" . _XPROPOSEOFPARTNER . "";
				$corps = $pseudoip . " " . _XDOPROPOSE . "\r\n" . $nuked['url'] . "/index.php?file=X-tra_partner&page=admin&op=add_partner\r\n\r\n\r\n\r\n" . _XIMPORTANTENOTE . " " . $version . ".\r\n\r\n" . $nuked['name'] . " - " . $nuked['slogan'];
				$from = "From: " . $nuked['name'] . " <" . $nuked['mail'] . ">\r\nReply-To: " . $nuked['mail'];

				$subject = @html_entity_decode($subject);
				$corps = @html_entity_decode($corps);
				$from = @html_entity_decode($from);	

				mail($nuked['mail'], $subject, $corps, $from);

			}
		}
	} 

///////////////////////////////////////////
// Fin affichage des résultats //
/////////////////////////////////

////////////////////////////////////////////////////////////////////////////////////////
// Script de vérification des données transmises, à n'activer qu'en cas de problème ! //
//////////////////////////////////////////////////////////////////////////////////////////////////
															//
//		$date = date("d/m/y");								// Génère la date du jour !
//		echo"	date : " . $date . "<br />\n";				// Affiche la date du jour !
//		echo"	nom : " . $pseudoip . "<br />\n";			// Affiche le pseudo et l'ip de la personne
//		echo"	categorie : " . $categorie . "<br />\n";	// Affiche la catégorie (doit être = à 1
//		echo"	image (code) : " . $code . "<br />\n";		// Affiche l'image
//		echo"	mail : " . $mail . "<br />\n";				// Affiche le mail 'on' ou 'off'
//		echo"	pseudo : " . $user[2] . "<br />\n";			// Affiche le pseudo (si membre seulement)
//		echo"	erreur : " . $verif_error . "<br />\n";		// Affiche le nombre d'erreur
//		echo"	nb_member : " . $nb_member . "";			// Affiche le nombre de membre
//////////////////////////////////////////////////////////////////////////////////////////////////
// Script de vérification des données transmises, à n'activer qu'en cas de problème ! //
////////////////////////////////////////////////////////////////////////////////////////

	closetable();

}

switch($op)

{	

	case "see_all_partner":
		see_all_partner ();
		break;

	case "see_all_sponsor":
		see_all_sponsor ();
		break;

	case "propose":
        propose ();
       	break;

	case "do_propose":
		do_propose($nom, $pseudo, $pseudoip, $code, $version);
		break;

	default:
       	propose ();
		break;

}

?>