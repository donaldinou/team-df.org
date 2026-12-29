<?php
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
// Auteur: XFrX NickyFR (www.euroxsquad.com)                                //
// -------------------------------------------------------------------------//
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
}

global $user, $language;
translate("modules/WarsStats/lang/" . $language . ".lang.php");
define("WARSSTATS_TABLE", $nuked['prefix']."_matchstats");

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
	function main() {
		global $nuked, $language;

		$color_list = array("#FFFFF0","#000000","#FF0000","#00FF00","#0000FF","#FF8000");

		opentable();

		echo "<div style=\"text-align: center;\"><h3>" . _ADMINTITRE . "</h3></div>\n";

                $sql_conf = mysql_query("SELECT name, value FROM " . WARSSTATS_TABLE);
                while ($row = mysql_fetch_array($sql_conf)) { 
	                $ws_conf[$row['name']] = $row['value']; 
                }

		if ( $ws_conf['graph_jeux'] == "on" ) $checked1 = "checked=\"checked\"";
		else $checked1 = "";
		if ( $ws_conf['graph_matchs_joues'] == "on" ) $checked2 = "checked=\"checked\"";
		else $checked2 = "";
		if ( $ws_conf['graph_matchs_details'] == "on" ) $checked3 = "checked=\"checked\"";
		else $checked3 = "";
		if ( $ws_conf['graph_matchs_vicnuldef'] == "on" ) $checked4 = "checked=\"checked\"";
		else $checked4 = "";
		if ( $ws_conf['tab_jeux'] == "on" ) $checked6 = "checked=\"checked\"";
		else $checked6 = "";
		if ( $ws_conf['tab_matchs_joues'] == "on" ) $checked7 = "checked=\"checked\"";
		else $checked7 = "";
		if ( $ws_conf['tab_matchs_details'] == "on" ) $checked8 = "checked=\"checked\"";
		else $checked8 = "";
		if ( $ws_conf['tab_matchs_vicnuldef'] == "on" ) $checked9 = "checked=\"checked\"";
		else $checked9 = "";
		if ( $ws_conf['filtre'] == "on" ) $checked5 = "checked=\"checked\"";
		else $checked5 = "";
		if ( $ws_conf['graph_matchs_daysofweek'] == "on" ) $checked10 = "checked=\"checked\"";
		else $checked10 = "";
		if ( $ws_conf['graph_matchs_hours'] == "on" ) $checked11 = "checked=\"checked\"";
		else $checked11 = "";
		if ( $ws_conf['tab_matchs_daysofweek'] == "on" ) $checked12 = "checked=\"checked\"";
		else $checked12 = "";
		if ( $ws_conf['tab_matchs_hours'] == "on" ) $checked13 = "checked=\"checked\"";
		else $checked13 = "";
		if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" ) $checked14 = "checked=\"checked\"";
		else $checked14 = "";
		if ( $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) $checked15 = "checked=\"checked\"";
		else $checked15 = "";


		
		echo "<form method=\"post\" action=\"index.php?file=WarsStats&amp;page=admin&amp;op=edit\">\n"

		. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
		. "<tr style=\"vertical-align: top;\"><td>";

		// Colonne de droite		
			echo	"<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
			.	"<tr><td colspan=\"2\"><big><b>" . _GRAPH . "</b></big></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH1 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_jeux\" value=\"on\" " . $checked1 . " /></td></tr>\n"
			. 	"<tr><td><img src=\"modules/WarsStats/images/tree-W_E.gif\">" . _LIMITE . " :</td><td><select name=\"limit_graph_jeux\">\n";

			if ( $ws_conf['limit_graph_jeux'] == 0 ) $checked_limit = "Selected";
			else $checked_limit = "";

			echo	"<option value=\"0\" " . $checked_limit . ">0</option>\n";

			for ( $i = 1 ; $i < 10 ; $i++ ) {
				if ( $i == $ws_conf['limit_graph_jeux'] ) $checked_limit = "Selected";
				else $checked_limit = "";

				echo    "<option value=\"" . $i . "\" " . $checked_limit . ">" . $i  . "</option>\n";
			}

			echo 	"</td></tr>\n"
			. 	"<tr><td><img src=\"modules/WarsStats/images/tree-W_L.gif\">" . _LEGENDE_COLONNE . " :</td><td><select name=\"legend_graph_jeux\">\n";

			for ( $i = 1 ; $i <= 5 ; $i++ ) {
				if ( $i == $ws_conf['legend_graph_jeux'] ) $checked_legend = "Selected";
				else $checked_legend = "";

				echo    "<option value=\"" . $i . "\" " . $checked_legend . ">" . $i  . "</option>\n";
			}

			echo 	"</td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH2 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_joues\" value=\"on\" " . $checked2 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH3 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_details\" value=\"on\" " . $checked3 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH4 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_vicnuldef\" value=\"on\" " . $checked4 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH5 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_daysofweek\" value=\"on\" " . $checked10 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH6 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_hours\" value=\"on\" " . $checked11 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH7 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"graph_matchs_vicnuldef_an\" value=\"on\" " . $checked14 . " /></td></tr>\n"
			.	"</table>";
		echo "</td><td>\n";

		// Colonne de gauche
			echo	"<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
			.	"<tr><td colspan=\"2\"><big><b>" . _TAB . "</b></big></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH1 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_jeux\" value=\"on\" " . $checked6 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH2 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_joues\" value=\"on\" " . $checked7 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH3 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_details\" value=\"on\" " . $checked8 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH4 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_vicnuldef\" value=\"on\" " . $checked9 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH5 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_daysofweek\" value=\"on\" " . $checked12 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH6 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_hours\" value=\"on\" " . $checked13 . " /></td></tr>\n"
			. 	"<tr><td>" . _TITREGRAPH7 . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"tab_matchs_vicnuldef_an\" value=\"on\" " . $checked15 . " /></td></tr>\n"
			.	"</table>";
		
		echo "</td></tr><tr><td colspan=\"2\">\n";

		// Colonne du centre
		echo	"<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
		.	"<tr><td colspan=\"2\"><big><b>" . _GENERAL . "</b></big></td></tr>\n"
		. 	"<tr><td>" . _AFF_FILTRE . " :</td><td><input class=\"checkbox\" type=\"checkbox\" name=\"filtre\" value=\"on\" " . $checked5 . " /></td></tr>\n"
		. 	"<tr><td>" . _TITRE_COULEUR . " :</td><td><select name=\"color_title\">\n";

		foreach ( $color_list as $color ) {
			if ( $color == $ws_conf['color_title'] ) $checked = "Selected";
			else  $checked = "";
			
			if ( $color == "#000000" ) $style = "style=\"background-color: $color; color: #FFFFFF;\"";
			else $style = "style=\"background-color: " . $color . ";\"";

			echo "<option value=\"$color\" " . $checked . " " . $style . ">" . $color  . "</option>\n";
		}

		if ( $ws_conf['affichage'] == "graph_tab" ) $checked_aff1 = "Selected";
		elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) $checked_aff2 = "Selected";
		elseif ( $ws_conf['affichage'] == "tab_ajax" ) $checked_aff3 = "Selected";

		echo "</select></td></tr>\n"
		. "<tr><td>" . _TYPE_AFFICHAGE . " :</td><td><select name=\"affichage\">\n"
		. "<option value=\"graph_tab\" " . $checked_aff1 . ">" . _CLASSIC . "</option>\n"
		. "<option value=\"graph_tab_icon\" " . $checked_aff2 . ">" . _TABICON . "</option>\n"
		. "<option value=\"tab_ajax\" " . $checked_aff3 . ">" . _TABAJAX . "</option>\n";

		if ( $ws_conf['graph_mode'] == "jpgraph" ) $checked_mode1 = "Selected";
                elseif ( $ws_conf['graph_mode'] == "api_google" ) $checked_mode2 = "Selected";
                elseif ( $ws_conf['graph_mode'] == "amcharts" ) $checked_mode3 = "Selected";

		echo "</select></td></tr>\n"
		. "<tr><td>" . _GRAPH_MODE . " :</td><td><select name=\"graph_mode\">\n"
		. "<option value=\"jpgraph\" " . $checked_mode1 . ">" . _JPGRAPH . "</option>\n"
		. "<option value=\"api_google\" " . $checked_mode2 . ">" . _APIGOOGLE . "</option>\n"
		. "<option value=\"amcharts\" " . $checked_mode3 . ">" . _AMCHARTS . "</option></select>\n";

		echo "</table></td></tr></table>\n";

		echo "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"ok\" value=\"" . _MODIF . "\" /></div>\n"
		. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
		closetable();
	}

	function edit()
	{
		if ($_POST['graph_jeux'] != "on") $_POST['graph_jeux'] = "off";
                if ($_POST['graph_matchs_joues'] != "on") $_POST['graph_matchs_joues'] = "off";
                if ($_POST['graph_matchs_details'] != "on") $_POST['graph_matchs_details'] = "off";
                if ($_POST['graph_matchs_vicnuldef'] != "on") $_POST['graph_matchs_vicnuldef'] = "off";
                if ($_POST['graph_matchs_daysofweek'] != "on") $_POST['graph_matchs_daysofweek'] = "off";
                if ($_POST['graph_matchs_hours'] != "on") $_POST['graph_matchs_hours'] = "off";
                if ($_POST['graph_matchs_vicnuldef_an'] != "on") $_POST['graph_matchs_vicnuldef_an'] = "off";

		if ($_POST['tab_jeux'] != "on") $_POST['tab_jeux'] = "off";
                if ($_POST['tab_matchs_joues'] != "on") $_POST['tab_matchs_joues'] = "off";
                if ($_POST['tab_matchs_details'] != "on") $_POST['tab_matchs_details'] = "off";
                if ($_POST['tab_matchs_vicnuldef'] != "on") $_POST['tab_matchs_vicnuldef'] = "off";
                if ($_POST['tab_matchs_daysofweek'] != "on") $_POST['tab_matchs_daysofweek'] = "off";
                if ($_POST['tab_matchs_hours'] != "on") $_POST['tab_matchs_hours'] = "off";
                if ($_POST['tab_matchs_vicnuldef_an'] != "on") $_POST['tab_matchs_vicnuldef_an'] = "off";

		$sql = mysql_query("SELECT name, value  FROM " . WARSSTATS_TABLE);
		while (list($config_name, $config_value) = mysql_fetch_array($sql))
		{
			$default_config[$config_name] = $config_value;
			$new_value = (isset($_POST[$config_name])) ? $_POST[$config_name] : $default_config[$config_name];
			$upd = mysql_query("UPDATE " . WARSSTATS_TABLE . " SET value = '" . $new_value . "' WHERE name = '" . $config_name . "'");
		}

	        opentable();
        	echo "<br /><br /><div style=\"text-align: center;\">" . _CONFIGSAVE . "</div><br /><br />";
	        redirect("index.php?file=WarsStats&page=admin", 2);
        	closetable();
	}

 	switch ($op) {
		case "main":
			main();
			break;
		case "edit":
			edit();
			break;
        	default:
        		main();
           	 	break;
	}
}
else if ($level_admin == -1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
}
else if ($visiteur > 1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></div></a><br /><br />";
    closetable();
}
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
}

?>
