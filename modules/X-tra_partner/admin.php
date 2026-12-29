<?PHP
// -------------------------------------------------------------------------//
// Module X-tra Partner V1.0 pour Nuked-klan 1.7.x et SP4.x                 //
// Par : )V(AGE                                                             //
// http://www.frenchparadise.net - http://wwwfrenchparadize.com             //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

/////////////////////////////////////////////////////////
// La variable ci-dessous sert en cas d'erreurs        //
// Veuillez remplacer                                  //
// $degog = 0;                                         //
// par                                                 //
// $debog = 1;                                         //
// pour vérifier que les variables sont bien transmises//
//=====================================================//
//=====================================================//
// The variable below is useful in the event of errors //
// Please replace                                      //
// $degog = 0;                                         //
// by                                                  //
// $debog = 1;                                         //
// to check that transmitted variables                 //
/////////////////////////////////////////////////////////

$debog = 0;

global $nuked, $language;
translate("modules/X-tra_partner/lang/" . $language . ".lang.php");

$copyright = "<div align=\"right\"><a href=\"http://nk.gamez.solexine.fr/index.php?file=Forum&page=viewtopic&forum_id=24&thread_id=25587\" target=\"_blank\">" . _XBUGSUGGEST . "</a></div><br /><div align=\"right\">" . _XMODULEBY . " <a href=\"http://www.frenchparadise.net\" target=\"_blank\">)V(AGE</a> " . _XFOR . " <a href=\"http://www.nuked-klan.org\" target=\"_blank\">Nuked-Klan.org</a></div>";

opentable();

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 

$ModName = basename(dirname(__FILE__));
$level_admin = admin_mod($ModName);
if ($visiteur >= $level_admin && $level_admin > -1)
{

	function partner ()

	{

//	opentable();

		global $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $debog, $nuked;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function delfile(proposition, id, nom)\n"
	. "{\n"
	. "if (confirm('" . _XBESURE . " '+nom+'?'))\n"
	. "{document.location.href = 'index.php?file=X-tra_partner&page=admin&op=delete&proposition='+proposition+'&pid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";



		echo"	<p><br />\n"
				."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
				."<strong><a href=\"index.php?file=X-tra_partner&page=admin&op=partner\">" . _XPARTNERS . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . _XADDPARTNER . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=config\">" . _XPREF . "</a></strong></p>\n"
				."<p><div align=\"center\"><h4>" . _XPARTNERS . "</h4></p></div>\n"
				."<p><div align=\"center\"><h5>" . _XPARTNERS . "</h5></div></p>\n"
					."<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
						."<tr style=\"background: " . $bgcolor3 . ";\">\n"
							."<td width=\"5%\"><div align=\"center\"><strong>#</strong></div></td>\n"
							."<td width=\"10%\"><div align=\"center\"><strong>" . _XDATE . "</strong></div></td>\n"
							."<td width=\"35%\"><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
							."<td><div align=\"center\"><strong>" . _XPIC . "</strong></div></td>\n"
							."<td width=\"10%\"><div align=\"center\"><strong>" . _XSHOW . "</strong></div></td>\n"
					    	."<td width=\"5%\"><div align=\"center\"><strong>" . _XEDIT . "</strong></div></td>\n"
					    	."<td width=\"5%\"><div align=\"center\"><strong>" . _XDEL . "</strong></div></td>\n"
						."</tr>\n";

		$sql_nb_partner = mysql_query("SELECT id, date, nom, categorie, code, affichage, pseudo, proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '0' AND proposition = 0");
		$nb_partner = mysql_num_rows($sql_nb_partner);
	
		if ($nb_partner == 0)
		{

				echo"	<tr>\n"
							."<td colspan=\"7\"><div align=\"center\">" . _XNOPARTNER . "</div></td>\n"
						."</tr>\n";

		}
		else
		{

			$pid = 0;
			while(list($id, $date, $nom, $categorie, $code, $affichage, $pseudo, $proposition) = mysql_fetch_array($sql_nb_partner))
			{

				$pid++;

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
								."<td valign=\"middle\"><div align=\"center\">" . $pid . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $date . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $nom . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $affichage . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=edit&id=" . $id ."\"><img src=\"images/edit.gif\" border=\"0\" /></a></div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"javascript:delfile('" . $proposition . "', '" . $id . "', '" . $nom . "');\"><img src=\"images/del.gif\" border=\"0\" /></a></div></td>\n"
							."</tr>\n";

			}
		}

		echo	"</table>\n";
			
		echo	"<p><div align=\"center\"><h5>" . _XSPONSORS . "</h5></div></p>\n"
				."<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td width=\"5%\"><div align=\"center\"><strong>#</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XDATE . "</strong></div></td>\n"
						."<td width=\"35%\"><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
						."<td><div align=\"center\"><strong>Image</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XSHOW . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XEDIT . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XDEL . "</strong></div></td>\n"
					."</tr>\n";
	
		$sql_nb_sponsor = mysql_query("SELECT id, date, nom, categorie, code, affichage, pseudo, proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '1'");
		$nb_sponsor = mysql_num_rows($sql_nb_sponsor);
	
		if ($nb_sponsor == 0)
		{

				echo"	<tr>\n"
							."<td colspan=\"7\"><div align=\"center\">" . _XNOSPONSOR . "</div></td>\n"
						."</tr>\n";

		}
		else
		{

			$pid = 0;
			while(list($id, $date, $nom, $categorie, $code, $affichage, $pseudo, $proposition) = mysql_fetch_array($sql_nb_sponsor))
			{

			$pid++;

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
								."<td valign=\"middle\"><div align=\"center\">" . $pid . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $date . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $nom . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $affichage . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=edit&id=" . $id ."\"><img src=\"images/edit.gif\" border=\"0\" /></a></div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"javascript:delfile('" . $proposition . "', '" . $id . "', '" . $nom . "');\"><img src=\"images/del.gif\" border=\"0\" /></a></div></td>\n"
							."</tr>\n";

			}
		}
				echo	"</table>\n";

		echo	"<p><div align=\"center\"><h5>" . _XBANNERS . "</h5></div></p>\n"
				."<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td width=\"5%\"><div align=\"center\"><strong>#</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XDATE . "</strong></div></td>\n"
						."<td width=\"35%\"><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
//						."<td><div align=\"center\"><strong>Image</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XSHOW . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XEDIT . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XDEL . "</strong></div></td>\n"
					."</tr>\n";
	
		$sql_nb_banniere = mysql_query("SELECT id, date, nom, categorie, code, affichage, pseudo, proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '2'");
		$nb_banniere = mysql_num_rows($sql_nb_banniere);

		if ($nb_banniere == 0)
		{

				echo"	<tr>\n"
							."<td colspan=\"7\"><div align=\"center\">" . _XNOBANNER . "</div></td>\n"
						."</tr>\n";

		}
		else
		{

			$pid = 0;
			while(list($id, $date, $nom, $categorie, $code, $affichage, $pseudo, $proposition) = mysql_fetch_array($sql_nb_banniere))
			{

			$pid++;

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
								."<td valign=\"middle\"><div align=\"center\">" . $pid . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $date . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $nom . "</div></td>\n"
//								."<td valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $affichage . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=edit&id=" . $id ."\"><img src=\"images/edit.gif\" border=\"0\" /></a></div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"javascript:delfile('" . $proposition . "', '" . $id . "', '" . $nom . "');\"><img src=\"images/del.gif\" border=\"0\" /></a></div></td>\n"
							."</tr>\n"
							."<tr style=\"background: " . $bg . ";\">\n"
								."<td colspan=\"6\" valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
							."</tr>\n";
			}
		}
			echo	"</table>\n";

		echo	"<p><div align=\"center\"><h5>" . _XSKYCRAPPERS . "</h5></div></p>\n"
				."<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td width=\"5%\"><div align=\"center\"><strong>#</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XDATE . "</strong></div></td>\n"
						."<td width=\"35%\"><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
						."<td><div align=\"center\"><strong>Image</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XSHOW . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XEDIT . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XDEL . "</strong></div></td>\n"
					."</tr>\n";
	
		$sql_nb_skyscraper = mysql_query("SELECT id, date, nom, categorie, code, affichage, pseudo, proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE categorie = '3'");
		$nb_skyscraper = mysql_num_rows($sql_nb_skyscraper);
	
		if ($nb_skyscraper == 0)
		{

				echo"	<tr>\n"
							."<td colspan=\"7\"><div align=\"center\">" . _XNOSKYCRAPER . "</div></td>\n"
						."</tr>\n";

		}
		else
		{

			$pid = 0;
			while(list($id, $date, $nom, $categorie, $code, $affichage, $pseudo, $proposition) = mysql_fetch_array($sql_nb_skyscraper))
			{

			$pid++;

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
								."<td valign=\"middle\"><div align=\"center\">" . $pid . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $date . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $nom . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\">" . $affichage . "</div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=edit&id=" . $id ."\"><img src=\"images/edit.gif\" border=\"0\" /></a></div></td>\n"
								."<td valign=\"middle\"><div align=\"center\"><a href=\"javascript:delfile('" . $proposition . "', '" . $id . "', '" . $nom . "');\"><img src=\"images/del.gif\" border=\"0\" /></a></div></td>\n"
							."</tr>\n";

			}
		}

			echo	"</table>\n";
			echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";

		echo"	<p>&nbsp;</p>\n";
		echo"	<br /><br /><br /><br />" . $copyright . "\n";

//		closetable();
	}


	function add_partner ()
	{

//		opentable();
	
		global $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $debog, $nuked;

		$sql_nb_proposition = mysql_query("SELECT proposition FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'");
		$nb_proposition = mysql_num_rows($sql_nb_proposition);


		echo"	<p><br />\n"
				."<div align=\"center\"><h3><strong>" ._XXTRAPARTNER . "</strong></h3><br />\n"
				."<strong><a href=\"index.php?file=X-tra_partner&page=admin&op=partner\">" . _XPARTNERS . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . _XADDPARTNER . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=config\">" . _XPREF . "</a></strong></p>\n"
				."<p><h4>" . _XADDPARTNER . "</h4></p></div>\n"
				."<form id=\"formulaire\" name=\"formulaire\" method=\"post\" action=\"index.php?file=X-tra_partner&page=admin&op=do_add\">\n"
				."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  				."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\"><div align=\"left\"><strong>" . _XNAME . " : </strong></div></td>\n"
						."<td><input name=\"nom\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><div align=\"left\"><strong>" . _XCAT . " : </strong></div></td>\n"
						."<td><select name=\"categorie\">\n"
							."<option value=\"0\">" . _XPARTNERS . "</option>\n"
							."<option value=\"1\">" . _XSPONSORS . "</option>\n"
							."<option value=\"2\">" . _XBANNERS . "</option>\n"
							."<option value=\"3\">" . _XSKYCRAPPERS . "</option>\n"
						."</select></td>\n"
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
						."<td colspan=\"2\"><div align=\"center\"><input type=\"button\" name=\"generate\" value=\"" . _XGENERATE . "\" size=\"200\" onclick=\"AddScript();\"/></div></td>\n"
					."</tr>\n";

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
document.formulaire.code.value = '<a href="' +Script +'" target="_blank"><img src="' +Script2 +'" alt="' +Script3 +'" border="0" /></a>';
document.formulaire.text1.value = '';
}
</script>

<?PHP

					echo"<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\" valign=\"top\"><strong>" . _XCODE . " :</strong> <br /><br />" . _XIFYOURCODE . "</td>\n"
						."<td><textarea name=\"code\" cols=\"40\" rows=\"10\"></textarea></td>\n"
					."</tr>\n";

		echo"	<tr style=\"background: " . $bgcolor3 . ";\">\n"
				."<td colspan=\"2\"><div align=\"center\">\n"
				."<input type=\"hidden\" name=\"op\" value=\"do_add\">\n"
				."<input type=\"submit\" name=\"Submit2\" value=\"" . _XSEND . "\" />\n"
				."</div></td>\n"
				."<tr>\n"
				."</form>\n"
				."</table>\n"
				."<p><div align=\"center\"><h4>" . _XPROPOSE . " (" . $nb_proposition . ")</h4></div></p>\n";

		echo"	<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td width=\"5%\"><div align=\"center\"><strong>#</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XDATE . "</strong></div></td>\n"
						."<td><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
						."<td width=\"10%\"><div align=\"center\"><strong>" . _XNICK . "</strong></div></td>\n"
						."<td width=\"20%\"><div align=\"center\"><strong>" . _XPIC . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XACCEPT . "</strong></div></td>\n"
						."<td width=\"5%\"><div align=\"center\"><strong>" . _XDEL . "</strong>.</div></td>\n"
					."</tr>\n";
		
			if($nb_proposition > 0)
			{

				$id = 0;
				$sql_proposition = mysql_query("SELECT id, date, nom, code, pseudo FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition = '1'");
				while (list($pid, $date, $nom, $code, $pseudo) = mysql_fetch_array($sql_proposition))
				{
			
					$id++;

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
						."<td valign=\"middle\">" . $id . "</td>\n"
						."<td valign=\"middle\">" . $date . "</td>\n"
						."<td valign=\"middle\">" . $nom . "</td>\n"
						."<td valign=\"middle\">" . $pseudo . "</td>\n"
						."<td valign=\"middle\"><div align=\"center\">" . $code . "</div></td>\n"
						."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=accept&pid=" . $pid ."\"><img src=\"images/valid.gif\" border=\"0\" /></a></div></td>\n"
						."<td valign=\"middle\"><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=delete&pid=" . $pid ."\"><img src=\"images/del.gif\" border=\"0\" /></a></div></td>\n"
					."</tr>\n";

				}
			}
		    else
   			{

				echo "<tr><td align=\"center\" colspan=\"7\">" . _XNOPROPOSE . "</td></tr>\n";

   			}
			echo	"</table>\n";
			echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";

		echo"	<p align=\"center\">&nbsp;</p>\n";
		echo"	<br /><br /><br /><br />" . $copyright . "\n";

//		closetable();

	}

	function do_add ($nom, $categorie, $code, $user)

	{

//		opentable();

		global $nuked;

		if($nom == "")
		{

			$avert_1 = "" . _XAVERTI1 . " !";
			$error_1 = 1;

		}
		else
		{

			$error_1 = 0;

		}
	
		if($code == "")
		{

			$avert_2 = "" . _XAVERTI2 . " !";
			$error_2 = 1;

		}
		else
		{

			$error_2 = 0;

		}

		$sql_verif_nom = mysql_query("SELECT nom FROM " . $nuked['prefix']  . "_xtra_partner WHERE nom = '" . $nom ."'");
		$verif_nom = mysql_num_rows($sql_verif_nom);
	
		if ($verif_nom >= 1)
		{

			$avert_3 = "" . _XAVERTI3 . " !";
			$error_3 = 1;

		}
		else
		{

			$error_3 = 0;

		}
	
		$sql_verif_code = mysql_query("SELECT code FROM " . $nuked['prefix']  . "_xtra_partner WHERE code = '" . $code ."'");
		$verif_code = mysql_num_rows($sql_verif_code);
	
		if ($verif_code >= 1)
		{

			$avert_4 = "" . _XAVERTI4 . " !";
			$error_4 = 1;
	
		}
		else
		{
	
			$error_4 = 0;

		}

		$verif_error = $error_1 + $error_2 + $error_3 + $error_4;
	
		if($verif_error != 0)
		{

			echo"	<br /><br /><div align=\"center\"><h3>" . _XERROR . " ! (" . $verif_error . ")</h3></div>\n"
					."<br />\n";

			if($error_1 == 1)
			{

				echo"<br /><div align=\"center\">" . $avert_1 . "</div>\n";

			}
				
			if($error_2 == 1)
			{

				echo"<br /><div align=\"center\">" . $avert_2 . "</div>\n";

			}

			if($error_3 == 1)
			{

				echo"<br /><div align=\"center\">" . $avert_3 . "</div>\n";

			}

			if($error_4 == 1)
			{

				echo"<br /><div align=\"center\">" . $avert_4 . "</div>\n";

			}

			echo"	<br /><br />\n"
					."<div align=\"center\">" . _XPLZMODIFY . "</div><br />\n"
					."<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

		}
		else
		{

			$date = date("d/m/y");
	
			$upd0 = mysql_query("INSERT INTO " . $nuked['prefix']  . "_xtra_partner ( `id` , `date` , `nom` , `categorie` , `code` , `affichage` , `pseudo` , `proposition` ) VALUES ( '' , '" . $date . "' , '" . $nom . "' , '" . $categorie . "' , '" . $code . "' , '' , '" . $user[2] . "' , '0' )");

			$code = stripslashes($code);

			if($categorie == 0)
			{

				$partner = "" . _XNEWPARTNER . "";

			}
			elseif($categorie == 1)
			{

				$partner = "" ._XNEWSPONSOR . "";

			}
			elseif($categorie == 2)
			{

				$partner = "" ._XNEWBANNER . "";

			}
			else
			{

				$partner = "" ._XNEWSKYSCRAPER . "";

			}
		
			echo"	<div align=\"center\"><h3>" . _XADDSUCCESS . " " . $partner . "</h3></div>\n"
					."<br /><br /><div align=\"center\">" . $code . "</div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=add_partner", 2);

		}

			$date = date("d/m/y");

		if($debog == 1)
		{

			echo"	date : " . $date . "<br />\n";
			echo"	nom : " . $nom . "<br />\n";
			echo"	categorie : " . $categorie . "<br />\n";
			echo"	image (code) : " . $code . "<br />\n";
			echo"	pseudo : " . $user[2] . "<br />\n";
			echo"	erreur : " . $verif_error . "<br />\n";

		}

//		closetable();

	}

	function edit ($id)
	{

//		opentable();

		global $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $debog, $nuked;

		$sql_edit = mysql_query("SELECT id, nom, code, categorie FROM " . $nuked['prefix']  . "_xtra_partner WHERE id = '" . $id . "'");
		list($id, $nom, $code, $categorie) = mysql_fetch_array($sql_edit);

		if($categorie == 0)
		{

			$cat = "" . _XOFPARTNER . " :";

		}
		elseif($categorie == 1)
		{

			$cat = "" . _XOFSPONSOR . " :";

		}
		elseif($categorie == 2)
		{

			$cat = "" . _XOFBANNER . " :";

		}
		else
		{

			$cat = "" . _XOFSKYSCRAPER . " :";

		}

		echo"	<p><br />\n"
				."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
				."<strong><a href=\"index.php?file=X-tra_partner&page=admin&op=partner\">" . _XPARTNERS . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . _XADDPARTNER . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=config\">" . _XPREF . "</a></strong></p>\n"
				."<p><h4>" . _XEDITION . " " . $cat . " " . $nom . "</h4></p></div>\n"
				."<form id=\"formulaire\" name=\"formulaire\" method=\"post\" action=\"index.php?file=X-tra_partner&page=admin&op=do_edit\">\n"
				."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  				."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\"><div align=\"left\"><strong>" . _XNAME . " : </strong></div></td>\n"
						."<td><input name=\"nom\" type=\"text\" maxlength=\"255\" value=\"" . $nom . "\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><div align=\"left\"><strong>" . _XCAT . " : </strong></div></td>\n"
						."<td><select name=\"categorie\">\n";
							if($categorie == 0){$checked = "selected";}else{$checked = "";}
							echo	"<option value=\"0\" " . $checked . ">" . _XPARTNERS . "</option>\n";
							if($categorie == 1){$checked = "selected";}else{$checked = "";}
							echo	"<option value=\"1\" " . $checked . ">" . _XSPONSORS . "</option>\n";
							if($categorie == 2){$checked = "selected";}else{$checked = "";}
							echo	"<option value=\"2\" " . $checked . ">" . _XBANNERS . "</option>\n";
							if($categorie == 3){$checked = "selected";}else{$checked = "";}
							echo	"<option value=\"3\" " . $checked . ">" . _XSKYCRAPPERS . "</option>\n"
						."</select></td>\n"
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
						."<td colspan=\"2\"><div align=\"center\"><input type=\"button\" name=\"generate\" value=\"" . _XGENERATE . "\" size=\"200\" onclick=\"AddScript();\"/></div></td>\n"
					."</tr>\n";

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
document.formulaire.code.value = '<a href="' +Script +'" target="_blank"><img src="' +Script2 +'" alt="' +Script3 +'" border="0" /></a>';
document.formulaire.text1.value = '';
}
</script>

<?PHP

					echo"<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\" valign=\"top\"><strong>" . _XCODE . " :</strong> <br /><br />" . _XIFYOURCODE . "</td>\n"
						."<td><textarea name=\"code\" cols=\"40\" rows=\"10\">" . $code . "</textarea></td>\n"
					."</tr>\n";

		echo"	<tr style=\"background: " . $bgcolor3 . ";\">\n"
				."<td colspan=\"2\"><div align=\"center\">\n"
				."<input type=\"hidden\" name=\"id\" value=\"" . $id . "\" />\n"
				."<input type=\"hidden\" name=\"op\" value=\"do_edit\" />\n"
				."<input type=\"submit\" name=\"Submit2\" value=\"" . _XSEND . "\" />\n"
				."</div></td>\n"
				."<tr>\n"
				."</form>\n"
				."</table>\n";
		echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";
		echo"	<br /><br /><br /><br />" . $copyright . "\n";

//		closetable();

	}

	function do_edit ($id, $nom, $categorie, $code)
	{

//		opentable();

		global $nuked;

		if($nom == "")
		{

			$averti_1 = "" . _XAVERTI11 . " !";
			$error_1 = 1;

		}
		else
		{

			$error_1 = 0;

		}
	
		if($code == "")
		{

			$averti_2 = "" . _XAVERTI12 . " !";
			$error_2 = 1;

		}
		else
		{

			$error_2 = 0;

		}

		$verif_error = $error_1 + $error_2;
	
		if($verif_error != 0)
		{

			echo"	<br /><br /><div align=\"center\"><h3>" . _XERROR . " ! (" . $verif_error . ")</h3></div>\n"
					."<br />\n";

			if($error_1 == 1)
			{

				echo"<br /><div align=\"center\">" . $averti_1 . "</div>\n";

			}
				
			if($error_2 == 1)
			{

				echo"<br /><div align=\"center\">" . $averti_2 . "</div>\n";

			}

				echo"	<br /><br />\n"
					."<div align=\"center\">" . _XPLZMODIFY . "</div><br />\n"
					."<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=X-tra_partner&page=admin&op=edit\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

		}
		else
		{

    	    $upd0 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET nom = '$nom' WHERE id = '$id'");
	        $upd1 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET categorie = '$categorie' WHERE id = '$id'");
    	    $upd2 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET code = '$code' WHERE id = '$id'");
			$upd3 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET proposition = '0' WHERE id = '$pid'");

			$code = stripslashes($code);

			if($categorie == 0)
			{

				$partner = "" . _XPARTNER . "";

			}
			elseif($categorie == 1)
			{

				$partner = "" . _XSPONSOR . "";

			}
			elseif($categorie == 2)
			{

				$partner = "" . _XBANNER . "";

			}
			else
			{

				$partner = "" . _XSKYSCRAPER . "";

			}
		
			echo"	<div align=\"center\"><h3>" . _EDITSUCCESS . " " . $partner . "</h3></div>\n"
					."<br /><br /><div align=\"center\">" . $code . "</div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=partner", 5);

			if($debog == 1)
			{

				echo"	<br /><br />nom : " . $nom . "<br />\n";
				echo"	id : " . $id . "<br />\n";
				echo"	categorie : " . $categorie . "<br />\n";
				echo"	image (code) : " . $code . "<br />\n";
				echo"	erreur : " . $verif_error . "<br />\n";

			}

		}
	
//		closetable();
	
	}


	function accept ($pid)

	{

//		opentable();

		global $debog, $nuked;

		if($debog == 1)
		{

			echo" pid : " . $pid . "\n";

		}

		$upd0 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET proposition = '0' WHERE id = '$pid'");

		echo"	<div align=\"center\"><h3>" . _XACCEPTSUCCESSPROPOSE . "</h3></div>\n";
				redirect("index.php?file=X-tra_partner&page=admin&op=add_partner", 2);

//		closetable();
	
	}

	function delete ($pid, $proposition)

	{

//		opentable();

		global $debog, $nuked;

		if($debog == 1)
		{

			echo" pid : " . $pid . "<br />\n";
			echo" proposition : " . $proposition . "\n";

		}

		if($proposition == 0)
		{

			$upd0 = mysql_query("DELETE FROM " . $nuked['prefix']  . "_xtra_partner WHERE id = '$pid'");

			echo"	<div align=\"center\"><h3>" . _XSUPSUCCESS . " !</h3></div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=partner", 2);

		}
		else
		{

			$upd0 = mysql_query("DELETE FROM " . $nuked['prefix']  . "_xtra_partner WHERE id = '$pid'");

			echo"	<div align=\"center\"><h3>" . _XSUPSUCCESSPROPOSE . "</h3></div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=add_partner", 2);

		}

//		closetable();

	}

	function mailing ()

	{

		global $nuked;

		echo"	 <select name=\"averti\">\n";

		$sql_averti = mysql_query("SELECT value FROM " . $nuked['prefix'] . "_xtra_partner_config WHERE name = 'averti'");
		list($averti) = mysql_fetch_array($sql_averti);

		if($nuked['mail'] != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
		echo	"<option value=\"" . $nuked['mail'] . "\" $checked>" . _XWEBSITEMAIL . "</option>\n";

		echo	"<option>-- " . _XADMINSLEVEL . " 9 --</option>\n";

		$sql_mailing9 = mysql_query("SELECT id, pseudo FROM " . $nuked['prefix']  . "_users WHERE niveau = 9");
		while(list($id, $pseudo) = mysql_fetch_array($sql_mailing9))
		{

			if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
			echo	"<option value=\"" . $id . "\" $checked>$pseudo</option>\n";

		}

		$sql_mailing8 = mysql_query("SELECT id, pseudo WHERE niveau = 8");
		list($nb_pseudo8) = mysql_num_rows($sql_mailing8);

		if($nb_pseudo8 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 8 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing8))
			{

				if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		$sql_mailing7 = mysql_query("SELECT id, pseudo WHERE niveau = 7");
		list($nb_pseudo7) = mysql_num_rows($sql_mailing8);

		if($nb_pseudo7 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 7 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing7))
			{

				if($id != averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		$sql_mailing6 = mysql_query("SELECT id, pseudo WHERE niveau = 6");
		list($nb_pseudo6) = mysql_num_rows($sql_mailing6);

		if($nb_pseudo6 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 6 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing6))
			{

				if($id != averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>\$pseudo</option>\n";

			}
		}

		$sql_mailing5 = mysql_query("SELECT id, pseudo WHERE niveau = 5");
		list($nb_pseudo5) = mysql_num_rows($sql_mailing5);

		if($nb_pseudo5 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 5 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing5))
			{

				if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		$sql_mailing4 = mysql_query("SELECT id, pseudo WHERE niveau = 4");
		list($nb_pseudo4) = mysql_num_rows($sql_mailing4);

		if($nb_pseudo4 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 4 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing4))
			{

				if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		$sql_mailing3 = mysql_query("SELECT id, pseudo WHERE niveau = 3");
		list($nb_pseudo3) = mysql_num_rows($sql_mailing3);

		if($nb_pseudo3 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 3 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing3))
			{

				if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		$sql_mailing2 = mysql_query("SELECT id, pseudo WHERE niveau = 2");
		list($nb_pseudo2) = mysql_num_rows($sql_mailing2);

		if($nb_pseudo2 >= 1)
		{

			echo	"<option>-- " . _XMEMBERSLEVEL . " 2 --</option>\n";

			while(list($id, $pseudo) = mysql_fetch_array($sql_mailing2))
			{

				if($id != $averti){$checked = "";}else{$checked = "selected=\"selected\"";}
				echo	"<option value=\"" . $mailing . "\" $checked>$pseudo</option>\n";

			}
		}

		echo	"</select>\n";

	}

	function config ()

	{

//		opentable();
		global $nuked, $user, $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $debog;

		$sql_alea = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'alea'");
		list($alea) = mysql_fetch_array($sql_alea);
	
		if($alea != on)
		{

			$alea = "";

		}
		else
		{

			$alea = "checked";

		}

		$sql_defil_cote = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'defil_cote'");
		list($defil_cote) = mysql_fetch_array($sql_defil_cote);

		$sql_defil_centre = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'defil_centre'");
		list($defil_centre) = mysql_fetch_array($sql_defil_centre);

		$sql_image_cote = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'image_cote'");
		list($image_cote) = mysql_fetch_array($sql_image_cote);

		$sql_image_centre = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'image_centre'");
		list($image_centre) = mysql_fetch_array($sql_image_centre);

		$sql_hauteur = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'hauteur'");
		list($hauteur) = mysql_fetch_array($sql_hauteur);

		$sql_rotate = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'rotate'");
		list($rotate) = mysql_fetch_array($sql_rotate);

		$sql_bwidth = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'bwidth'");
		list($bwidth) = mysql_fetch_array($sql_bwidth);

		$sql_bheight = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'bheigth'");
		list($bheight) = mysql_fetch_array($sql_bheight);

		$sql_swidth = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'swidth'");
		list($swidth) = mysql_fetch_array($sql_swidth);

		$sql_sheight = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'sheigth'");
		list($sheight) = mysql_fetch_array($sql_sheight);

		if($rotate != 1)
		{

			$rotate = "";

		}
		else
		{

			$rotate = "checked";

		}

		$sql_timer = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'timer'");
		list($timer) = mysql_fetch_array($sql_timer);

		$sql_mail = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'mail'");
		list($mail) = mysql_fetch_array($sql_mail);

		if($mail != on)
		{

			$mail = "";

		}
		else
		{

			$mail = "checked";

		}

		$sql_vitesse = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'vitesse'");
		list($vitesse) = mysql_fetch_array($sql_vitesse);

		$sql_navigateur = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'navigateur'");
		list($navigateur) = mysql_fetch_array($sql_navigateur);

		if($navigateur != 1)
		{

			$navigateur = "";

		}
		else
		{

			$navigateur = "checked";

		}
		
		$sql_codepartner = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'codepartner'");
		list($codepartner) = mysql_fetch_array($sql_codepartner);


		if($codepartner != 1)
		{

			$codepartner = "";

		}
		else
		{

			$codepartner = "checked";

		}

		$sql_averti = mysql_query("SELECT value FROM " . $nuked['prefix'] . "_xtra_partner_config WHERE name = 'averti'");
		list($averti) = mysql_fetch_array($sql_averti);
// ATTENTION LA REQUETE UTILISEE CI-DESSUS N'EST PAS CELLE UTILISEE PAR LE SCRIPT, LA VERITABLE REQUETE SE TROUVE DANS LA FONCTION MAILING () 

		if($debog == 1)
		{

			echo"	alea : " . $alea . "<br />\n";
			echo"	defil_cote : " . $defil_cote . "<br />\n";
			echo"	defil_centre : " . $defil_centre . "<br />\n";
			echo"	image_cote : " . $image_cote . "<br />\n";
			echo"	image_centre : " . $image_centre . "<br />\n";
			echo"	hauteur : " . $hauteur . "<br />\n";	
			echo"	mail : " . $mail . "<br />\n";
			echo"	navigateur = " . $navigateur . "<br />\n";
			echo"	vitesse : " . $vitesse . "<br />\n";
			echo"	averti : " . $averti . "<br />\n";
			echo"	rotate : " . $rotate . "<br />\n";
			echo"	timer : " . $timer . "<br />\n";	

		}	
	
		echo"	<p><br />\n"
				."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
				."<strong><a href=\"index.php?file=X-tra_partner&page=admin&op=partner\">" . _XPARTNERS . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . _XADDPARTNER . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=update\">" . _XPREF . "</a></strong></p>\n"
				."<p><h4>" . _XPREF . "</h4></p></div>\n"
				."<form id=\"form2\" method=\"post\" action=\"index.php?file=X-tra_partner&page=admin&op=update_config\" enctype=\"multipart/form-data\">\n"
				."<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td><div align=\"center\"><strong>" . _XNAME . "</strong></div></td>\n"
						."<td><div align=\"center\"><strong>" . _XVALUE . "</strong></div></td>\n"
					."</tr>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XBEPREVENTBYMAIL . " : </strong></td>\n"

						."<td><input type=\"checkbox\" name=\"mail\" class=\"checkbox\" value=\"on\"" . $mail . " />&nbsp;\n";

						mailing();

					echo" </td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XRANDOMCHOICE . " : </strong></td>\n"
						."<td width=\"50%\"><input type=\"checkbox\" name=\"alea\" class=\"checkbox\" value=\"on\"" . $alea . " /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><p><strong>" . _XDEFILTYPE1 . " : </strong></p></td>\n"
						."<td><select name=\"defil_cote\">\n";

							if($defil_cote == "0"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"0\" $checked>" . _XRIGHT2LEFT . "</option>\n";
							if($defil_cote == "1"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"1\" $checked>" . _XLEFT2RIGHT. "</option>\n";
							if($defil_cote == "2"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"2\" $checked>" . _XUP2DOWN. "</option>\n";
							if($defil_cote == "3"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"3\" $checked>" . _XDOWN2UP. "</option>\n";
							if($defil_cote == "4"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"4\" $checked>" . _XNONE . "</option>\n";

						echo	"</select>\n"
						."</td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XDEFILTYPE2 . " : </strong></td>\n"
						."<td><select name=\"defil_centre\">\n";

							if($defil_centre == "0"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"0\" $checked>" . _XRIGHT2LEFT . "</option>\n";
							if($defil_centre == "1"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"1\" $checked>" . _XLEFT2RIGHT . "</option>\n";
							if($defil_centre == "2"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"2\" $checked>" . _XUP2DOWN . "</option>\n";
							if($defil_centre == "3"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"3\" $checked>" . _XDOWN2UP . "</option>\n";
							if($defil_centre == "4"){$checked = "selected=\"selected\"";}else{$checked = "";}
							echo	"<option value=\"4\" $checked>" . _XNONE . "</option>\n";

						echo	"</select></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XNBPICTYPE1 . " : </strong></td>\n"
						."<td><input name=\"image_cote\" type=\"text\" size=\"3\" maxlength=\"3\" value=\"" . $image_cote . "\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XNBPICTYPE2 . " : </strong></td>\n"
						."<td><input name=\"image_centre\" type=\"text\" size=\"3\" maxlength=\"3\" value=\"" . $image_centre . "\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XHEIGHTBLOCK . " : </strong></td>\n"
						."<td><input name=\"hauteur\" type=\"text\" size=\"3\" maxlength=\"3\" value=\"" . $hauteur . "\" />&nbsp;pixels</td>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XGEAR . " : </strong></td>\n"
						."<td><input name=\"vitesse\" type=\"text\" size=\"3\" maxlength=\"3\" value=\"" . $vitesse . "\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XDEFIL . " : </strong></td>\n"
						."<td><input type=\"checkbox\" name=\"navigateur\" class=\"checkbox\" value=\"on\"" . $navigateur . " /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XSHOWCODE . " : </strong></td>\n"
						."<td><input type=\"checkbox\" name=\"codepartner\" class=\"checkbox\" value=\"on\"" . $codepartner . " /></td>\n"
					."</tr>\n"


					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XACTIVEROTATE . " : </strong></td>\n"
						."<td><input type=\"checkbox\" name=\"rotate\" class=\"checkbox\" value=\"on\"" . $rotate . " /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XTIMEROTATE . " : </strong></td>\n"
						."<td><input name=\"timer\" type=\"text\" size=\"3\" maxlength=\"3\" value=\"" . $timer . "\" /> " . _XSECONDES . "</td>\n"
					."</tr>\n"

					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XHEIGHTFRAME1 . " : </strong></td>\n"
						."<td><input type=\"text\" name=\"bheight\" size=\"3\" maxlength=\"4\" value=\"" . $bheight . "\" />&nbsp;pixels</td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XWIDTHFRAME1 . " : </strong></td>\n"
						."<td><input type=\"text\" name=\"bwidth\" size=\"3\" maxlength=\"4\" value=\"" . $bwidth . "\" />&nbsp;pixels</td>\n"
					."</tr>\n"


					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XHEIGHTFRAME2 . " : </strong></td>\n"
						."<td><input type=\"text\" name=\"sheight\" size=\"3\" maxlength=\"4\" value=\"" . $sheight . "\" />&nbsp;pixels</td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td><strong>" . _XWIDTHFRAME2 . " : </strong></td>\n"
						."<td><input type=\"text\" name=\"swidth\" size=\"3\" maxlength=\"4\" value=\"" . $swidth . "\" />&nbsp;" . _XPIXELS . "</td>\n"
					."</tr>\n"
				."</table>\n";

		echo"	<p align=\"center\">\n"
				."<input type=\"hidden\" name=\"op\" value=\"update_config\">\n"
				."<input type=\"submit\" name=\"Submit\" value=\"" . _XSEND . "\" />\n"
				."</p>\n"
				."</form>\n";

		echo"	<p><br />\n"
				."</p>\n"
				."<p align=\"left\">\n"
				."</p>\n";

		if($alea != on)
		{

			$alea = off;

		}
		else
		{

			$alea = on;

		}

		if($mail != on)
		{

			$mail = off;

		}
		else
		{

			$mail = on;

		}

	$sql_my_pic = mysql_query("SELECT id, code FROM " . $nuked['prefix']  . "_xtra_partner WHERE proposition ='2'");
	list($id, $my_pic) = mysql_fetch_array($sql_my_pic);

			if($my_pic != "")
			{

				echo	"<div align=\"center\"><h4>" . _XMODIFYMYPIC ."</h4></div>\n"
						."<input type=\"hidden\" name=\"id\" value=\"" . $id . "\" />\n"
					."<div align=\"center\"><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
			  	  			."<tr style=\"background: " . $bgcolor1 . ";\">\n"
								."<td width=\"50%\"><div align=\"left\"><strong>" . _XACTUALPIC . " : </strong></div></td>\n"
								."<td><div align=\"center\">" . $my_pic . "</div></td>\n"
								."<td><div align=\"center\"><a href=\"index.php?file=X-tra_partner&page=admin&op=my_pic_edit&id=" . $id . "\">" . _XEDIT . "</a></div></td>\n"
							."</tr>\n"
						."</table>\n";

			}
			else
			{

			echo	"<form id=\"formulaire\" name=\"modif\" method=\"post\" action=\"index.php?file=X-tra_partner&page=admin&op=modif_image\">\n"
				."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  				."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\"><div align=\"left\"><strong>" . _XNAME . " : </strong></div></td>\n"
						."<td><input name=\"nom\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td width=\"50%\"><strong>" . _XURL . " : </strong></td>\n"
						."<td><input name=\"url\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XPICURL . " : </strong></td>\n"
						."<td><input name=\"image\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td colspan=\"2\"><div align=\"center\"><input type=\"button\" name=\"generate\" value=\"" . _XGENERATE . "\" size=\"200\" onclick=\"AddScript();\"/></div></td>\n"
					."</tr>\n";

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
document.formulaire.code.value = '<a href="' +Script +'"><img src="' +Script2 +'" alt="' +Script3 +'" border="0" /></a>';
document.formulaire.text1.value = '';
}
</script>

<?PHP

					echo"<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\" valign=\"top\"><strong>" . _XCODE . " :</strong> <br /><br />" . _XIFYOURCODE . "</td>\n"
						."<td><textarea name=\"code\" cols=\"40\" rows=\"10\"></textarea></td>\n"
					."</tr>\n";

		echo"	<tr style=\"background: " . $bgcolor3 . ";\">\n"
				."<td colspan=\"2\"><div align=\"center\">\n"
				."<input type=\"hidden\" name=\"op\" value=\"modif_image\">\n"
				."<input type=\"submit\" name=\"Submit3\" value=\"" . _XSEND . "\" />\n"
				."</div></td>\n"
				."<tr>\n"
				."</form>\n"
				."</table>\n";

			}

		echo	"<div style=\"text-align: center;\"><br />[ <a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a> ]</div><br />\n";
		echo"	<br /><br /><br /><br />" . $copyright . "\n";

//		closetable();

	}


	function modif_image($nom, $code, $user)

	{

//		opentable();

		global $nuked;

		if($nom == "")
		{

			$avert_0 = "" . _XAVERTI21 . " !";
			$error_0 = 1;

		}
		else
		{

			$error_0 = 0;

		}
	
		if($code == "")
		{

			$avert_1 = "" . _XAVERTI22 . " !";
			$error_1 = 1;

		}
		else
		{

			$error_1 = 0;

		}
	
		$verif_error = $error_0 + $error_1;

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
					."<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=X-tra_partner&page=admin&op=config\"><b>" . _BACK . "</b></a> ]</div><br />\n";

		}
		else // Si "$verif_error" EST egal à 0
		{

			$date = date("d/m/y");

			$code = stripslashes($code);

			$upd0 = mysql_query("INSERT INTO " . $nuked['prefix']  . "_xtra_partner ( `id` , `date` , `nom` , `categorie` , `code` , `affichage` , `pseudo` , `proposition` ) VALUES ( '' , '" . $date . "' , '" . $nom . "' , '0' , '" . $code . "' , '' , '" . $user[2] . "' , '2' )"); // Insertion des infos données par le proposant

			echo"	<div align=\"center\"><h3>Votre image a été créée avec succés.</h3></div>\n"
					."<br /><br /><div align=\"center\">" . $code . "</div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=config", 5);

		}

//		closetable();

	}

	function my_pic_edit ($id)
	{

//		opentable();

		global $bgcolor1, $bgcolor2, $bgcolor3, $copyright, $debog, $nuked;

		$sql_edit = mysql_query("SELECT id, nom, code FROM " . $nuked['prefix']  . "_xtra_partner WHERE id = '" . $id . "'");
		list($id, $nom, $code) = mysql_fetch_array($sql_edit);
	
		echo"	<p><br />\n"
				."<div align=\"center\"><h3><strong>" . _XXTRAPARTNER . "</strong></h3><br />\n"
				."<strong><a href=\"index.php?file=X-tra_partner&page=admin&op=partner\">" . _XPARTNERS . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=add_partner\">" . _XADDPARTNER . "</a>\n"
				." - \n"
				."<a href=\"index.php?file=X-tra_partner&page=admin&op=config\">" . _XPREF . "s</a></strong></p>\n"
				."<p><h4>" . _XEDITMYPIC . " : " . $nom . "</h4></p></div>\n"
				."<form id=\"formulaire\" name=\"formulaire\" method=\"post\" action=\"index.php?file=X-tra_partner&page=admin&op=my_pic_do_edit\">\n"
				."<p><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . "; border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" cellpadding=\"2\" cellspacing=\"1\">\n"
  	  				."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\"><div align=\"left\"><strong>" . _XNAME . " : </strong></div></td>\n"
						."<td><input name=\"nom\" type=\"text\" maxlength=\"255\" value=\"" . $nom . "\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor2 . ";\">\n"
						."<td width=\"50%\"><strong>" . _XURL . " : </strong></td>\n"
						."<td><input name=\"url\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td><strong>" . _XPICURL . " : </strong></td>\n"
						."<td><input name=\"image\" type=\"text\" maxlength=\"255\" /></td>\n"
					."</tr>\n"
					."<tr style=\"background: " . $bgcolor3 . ";\">\n"
						."<td colspan=\"2\"><div align=\"center\"><input type=\"button\" name=\"generate\" value=\"" . _XGENERATE . "\" size=\"200\" onclick=\"AddScript();\"/></div></td>\n"
					."</tr>\n";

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
document.formulaire.code.value = '<a href="' +Script +'"><img src="' +Script2 +'" alt="' +Script3 +'" border="0" /></a>';
document.formulaire.text1.value = '';
}
</script>

<?PHP

					echo"<tr style=\"background: " . $bgcolor1 . ";\">\n"
						."<td width=\"50%\" valign=\"top\"><strong>" . _XCODE . " :</strong> <br /><br />" . _XIFYOURCODE . "</td>\n"
						."<td><textarea name=\"code\" cols=\"40\" rows=\"10\">" . $code . "</textarea></td>\n"
					."</tr>\n";

		echo"	<tr style=\"background: " . $bgcolor3 . ";\">\n"
				."<td colspan=\"2\"><div align=\"center\">\n"
				."<input type=\"hidden\" name=\"id\" value=\"" . $id . "\" />\n"
				."<input type=\"hidden\" name=\"op\" value=\"my_pic_do_edit\" />\n"
				."<input type=\"submit\" name=\"Submit2\" value=\"" . _XSEND . "\" />\n"
				."</div></td>\n"
				."<tr>\n"
				."</form>\n"
				."</table>\n";
		echo"	<br /><br /><br /><br />" . $copyright . "\n";
	
//		closetable();
	
	}

	function my_pic_do_edit($id, $nom, $code)

	{
	
//		opentable();

		global $nuked;

		if($nom == "")
		{

			$averti_1 = "" . _XAVERTI21 . " !";
			$error_1 = 1;

		}
		else
		{

			$error_1 = 0;

		}
	
		if($code == "")
		{

			$averti_2 = "" . _XAVERTI22 . " !";
			$error_2 = 1;

		}
		else
		{

			$error_2 = 0;

		}

		$verif_error = $error_1 + $error_2;
	
		if($verif_error != 0)
		{

			echo"	<br /><br /><div align=\"center\"><h3>" . _XERROR . " ! (" . $verif_error . ")</h3></div>\n"
					."<br />\n";

			if($error_1 == 1)
			{

				echo"<br /><div align=\"center\">" . $averti_1 . "</div>\n";

			}
				
			if($error_2 == 1)
			{

				echo"<br /><div align=\"center\">" . $averti_2 . "</div>\n";

			}

				echo"	<br /><br />\n"
					."<div align=\"center\">" . _XPLZMODIFY . "r</div><br />\n"
					."<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=X-tra_partner&page=admin&op=my_pic_edit\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";

		}
		else
		{

	        $upd0 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET nom = '$nom' WHERE id = '$id'");
    	    $upd1 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET code = '$code' WHERE id = '$id'");

			$code = stripslashes($code);

			echo"	<div align=\"center\"><h3>" . _XEDITSUCCESSMYPIC . "</h3></div>\n"
					."<br /><br /><div align=\"center\">" . $code . "</div>\n";
					redirect("index.php?file=X-tra_partner&page=admin&op=config", 5);

			if($debog == 1 )
			{
				echo"	<br /><br />nom : " . $nom . "<br />\n";
				echo"	id : " . $id . "<br />\n";
				echo"	categorie : " . $categorie . "<br />\n";
				echo"	image (code) : " . $code . "<br />\n";
				echo"	erreur : " . $verif_error . "<br />\n";
			}
	}
	
//		closetable();

	}

	function update_config ($alea, $defil_cote, $defil_centre, $image_cote, $image_centre, $hauteur, $mail, $vitesse, $navigateur, $codepartner, $averti, $rotate, $timer, $debog, $bheight, $bwidth, $sheight, $swidth)
	{

//		opentable();

		global $nuked;

		if($hauteur <= '49')
		{

			$hauteur = '50';
			$avert_0 = "" . _XHEIGTH2SMALL . "<br /><br /><br />";
			$error_0 = 1;

		}
		else
		{

			$hauteur = $hauteur;
			$error_0 = 0;

		}

		if($vitesse == '0')
		{

			$vitesse = '1';
			$avert_1 = "" . _XGEAR2SMALL . "<br /><br /><br />";
			$error_1 = 1;

		}
		else
		{

			$vitesse = $vitesse;
			$error_1 = 1;

		}

		if($navigateur != on)
		{

			$navigateur = 0;

		}
		else
		{

			$navigateur = 1;

		}

		if($codepartner != on)
		{

			$codepartner = 0;

		}
		else
		{

			$codepartner = 1;

		}

		if($rotate != on)
		{

			$rotate = 0;

		}
		else
		{

			$rotate = 1;

		}

		if($timer <= '14')
		{

			$timer = '15';
			$avert_2 = "" . _XROTATE2SMALL . "<br /><br /><br />";
			$error_2 = 0;

		}
		else
		{

			$timer = $timer;
			$error_2 = 1;

		}


		$upd0 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$alea' WHERE name = 'alea'");
		$upd1 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$defil_cote' WHERE name = 'defil_cote'");
		$upd2 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$defil_centre' WHERE name = 'defil_centre'");
		$upd3 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$image_cote' WHERE name = 'image_cote'");
		$upd4 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$image_centre' WHERE name = 'image_centre'");
		$upd5 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$hauteur' WHERE name = 'hauteur'");
		$upd6 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$mail' WHERE name = 'mail'");
		$upd7 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$vitesse' WHERE name = 'vitesse'");
		$upd8 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$navigateur' WHERE name = 'navigateur'");
		$upd9 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$codepartner' WHERE name = 'codepartner'");
		$upd10 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$averti' WHERE name = 'averti'");
		$upd11 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$rotate' WHERE name = 'rotate'");
		$upd12 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$timer' WHERE name = 'timer'");
		$upd13 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$bheight' WHERE name = 'bheigth'");
		$upd14 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$bwidth' WHERE name = 'bwidth'");
		$upd15 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$sheight' WHERE name = 'sheigth'");
		$upd16 = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner_config SET value = '$swidth' WHERE name = 'swidth'");

		$verif_error = $error_0 + $error_1 + $error_2;

		if($verif_error != 0)
		{

			$time = 10;

		}
		else 
		{

			$time = 2;

		}

		if($debog == 1)
		{

			echo" aleatoire : " . $alea . "<br />";
			echo" defil_cote : " . $defil_cote . "<br />";
			echo" defil_centre : " . $defil_centre . "<br />";
			echo" image_cote : " . $image_cote . "<br />";
			echo" image_centre : " . $image_centre . "<br />";
			echo" hauteur : " . $hauteur . "<br />";
			echo" mail : " . $mail . "<br />";
			echo" vitesse : " . $vitesse . "<br />";
			echo" averti : " . $averti . "<br />";
			echo" rotate : " . $rotate . "<br />";
			echo" timer : " . $timer . "<br />";

		}

		echo"	<div align=\"center\">" . $avert_0 . "" . $avert_1 . "" . $avert_2 . "" . _XEDITSUCCESSPREF . "</div>\n";
		redirect("index.php?file=X-tra_partner&page=admin&op=config", $time);

//		closetable();

	}

	switch($op)

	{	

		case "partner":
        	partner ($user);
    	   	break;

		case "add_partner":
        	add_partner ();
    	   	break;

		case "do_add":
			do_add ($nom, $categorie, $code, $user);
			break;

		case "edit":
			edit ($id);
			break;

		case "do_edit":
			do_edit ($id, $nom, $categorie, $code);
			break;

		case "accept":
			accept ($pid);
			break;

		case "delete":
		delete ($pid, $proposition);
			break;

		case "config":
        config ();
    	   	break;

		case "modif_image":
			modif_image($nom, $code, $user);
			break;

		case"my_pic_edit":
			my_pic_edit ($id);
			break;

		case"my_pic_do_edit":
			my_pic_do_edit ($id, $nom, $code);
			break;

		case "update_config":
			update_config($alea, $defil_cote, $defil_centre, $image_cote, $image_centre, $hauteur, $mail, $vitesse, $navigateur, $codepartner, $averti, $rotate, $timer, $debog, $bheight, $bwidth, $sheight, $swidth);
			break;

		default:
       		partner ($user);
			break;

	}
} 
else if ($level_admin == -1)
{

	echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";

} 
else if ($visiteur > 1)
{

    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";

} 
else
{

    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";

}  

closetable();

?>