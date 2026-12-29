<?php
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
// Auteur: XFrX NickyFR	(www.euroxsquad.com				    //
// -------------------------------------------------------------------------//
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
}

global $nuked, $language, $user;
translate("modules/WarsStats/lang/" . $language . ".lang.php");

// Récupere la conf du module
define("WARSSTATS_TABLE", $nuked['prefix']."_matchstats");
$sql_conf = mysql_query("SELECT name, value FROM " . WARSSTATS_TABLE);
while ($row = mysql_fetch_array($sql_conf)) { 
	$ws_conf[$row['name']] = $row['value']; 
}

// TEST DEV
if ( $_GET['aff'] ) $ws_conf["affichage"] = $_GET['aff'];
if ( $_GET['lib'] ) $ws_conf["graph_mode"] = $_GET['lib'];
//

if ( $ws_conf['graph_mode'] == "amcharts" ) echo "<script type=\"text/javascript\" src=\"modules/WarsStats/lib/amcharts/swfobject.js\"></script>\n";

if (!$user) $visiteur = 0;
else $visiteur = $user[1]; 

$ModName = basename(dirname(__FILE__));
$level_access = nivo_mod($ModName);
if ($visiteur >= $level_access && $level_access > -1)
{
	function style_info() {
		global $bgcolor3, $bgcolor2, $ws_conf;
?>

<style type="text/css">
a.info {
   position: relative;
}
a.info span {
   display: none; /* on masque l'infobulle */
}
a.info:hover {
   background: none;
   z-index: 500; /* on définit une valeur pour l'ordre d'affichage */
}
a.info:hover span {
   display: inline; /* on affiche l'infobulle */
   position: absolute;

   white-space: nowrap; /* on change la valeur de la propriété white-space pour qu'il n'y ait pas de retour à la ligne non-désiré */

   top: 30px; /* on positionne notre infobulle */
   left: -400px;

   background: <?php echo $bgcolor2; ?>;

   padding: 3px;

   border: 1px solid <?php echo $bgcolor3; ?>;
   border-left: 8px solid <?php echo $bgcolor3; ?>;
}

.shadetabs{
padding: 3px 0;
margin-left: 0;
margin-top: 1px;
margin-bottom: 0;
font: bold 12px Verdana;
list-style-type: none;
text-align: left; /*set to left, center, or right to align the menu as desired*/
}

.shadetabs li{
display: inline;
margin: 0;
}

.shadetabs li a{
text-decoration: none;
position: relative;
z-index: 1;
padding: 3px 7px;
margin-right: 3px;
border: 1px solid #FFFFFF;
color: #2d2b2b;
background: white url(modules/WarsStats/images/shade.gif) top left repeat-x;
}

.shadetabs li a:visited{
color: #2d2b2b;
}

.shadetabs li a:hover{
text-decoration: underline;
color: #2d2b2b;
}

.shadetabs li a.selected{ /*selected main tab style */
position: relative;
top: 3px;
}

.shadetabs li a.selected{ /*selected main tab style */
background-image: url(modules/WarsStats/images/shadeactive.gif);
border-bottom-color: white;
}

.shadetabs li a.selected:hover{ /*selected main tab style */
text-decoration: none;
}

.tabcontent{
display:none;
}

@media print {
.tabcontent {
display:block !important;
}
}
</style> 

<?php
	}

	function copyright()
	{
        	echo "<br /><br /><span class=copyright><center>(c) <a href=\"mailto:nickyfr@euroxsquad.com\">XFrX NickyFR</a> - <a href=\"http://www.euroxsquad.com\">www.euroxsquad.com</a><br />Attention page optimisée pour Firefox.</center></span><br />";
	}

	function index() {
		global $nuked, $theme, $language, $ws_conf;
		compteur("WarsStats");

		opentable();

		$sel_id_game = $_POST['id_game'];
		$sel_date_start = $_POST['date_start'];
		$sel_date_end = $_POST['date_end'];
		
		if ( $sel_date_start AND $sel_date_end ) {
	                $mois_sel_start = strftime("%m",$sel_date_start);
       		        $annee_sel_start = strftime("%Y",$sel_date_start);
               		$mois_sel_end = strftime("%m",$sel_date_end);
	                $annee_sel_end = strftime("%Y",$sel_date_end);

			$timestamp_start = mktime(0,0,0,$mois_sel_start,1,$annee_sel_start);			
			$timestamp_end = mktime(0,0,0,$mois_sel_end,1,$annee_sel_end);			

                       	while($timestamp_start <= $timestamp_end) {
				$mois_en_cours = strftime("%m", $timestamp_start);
				$annee_en_cours = strftime("%Y", $timestamp_start);

				$sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1 AND date_an = " . $annee_en_cours . " AND date_mois = " . $mois_en_cours);
				$nb_matchs = $nb_matchs + mysql_num_rows($sql);
                       	        $timestamp_start = strtotime("+1 month", $timestamp_start);
                        }		
		}
		else {
			$sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat = 1");
        		$nb_matchs = mysql_num_rows($sql);
		}
		
		if ( $nb_matchs > 0 ) {
			include("graphs.inc.php");
			style_info();
			$graph=new warsstats;
			$tab=new tableau;
			
			echo "<br /><div style=\"text-align: center;\"><big><b>" . _TITRE . " - " . $nuked['name'] . "</b></big></div>\n";
			
			if ( $ws_conf['filtre'] == "on" ) {
				debut_cadre("75%");
					if ( $sel_id_game == "no" || !$sel_id_game ) { $checked1 = "Selected"; $sel_id_game = "no"; }
			
					echo "<form method=\"post\" action=\"index.php?file=WarsStats\">\n"
					. "<div style=\"text-align: center;\"><b><u>" . _FILTREJEUX . " :</u></b>&nbsp;&nbsp;"
					. "<select name=\"id_game\">\n"
					. "<option value=\"no\" " . $checked1 . ">" . _TOUS . "</option>\n";

					$sql_game = mysql_query("SELECT id, name FROM " . GAMES_TABLE . " ORDER BY name");
					while (list($gid, $name) = mysql_fetch_array($sql_game)) {
						$name = stripslashes($name);
						$name = htmlentities($name);

						if ( $sel_id_game == $gid ) $checked2 = "Selected";
						else  $checked2 = "";

						echo "<option value=\"" . $gid . "\" " . $checked2 . ">" . $name . "</option>\n";
					}
	
					echo "</select><br /><br />";

					$sql_1st = mysql_query("SELECT date_jour,date_mois,date_an FROM ". WARS_TABLE ." WHERE etat=1 ORDER BY date_an ASC, date_mois ASC, date_jour ASC LIMIT 0,1");
					$premier_match = mysql_fetch_array($sql_1st);
					$timestamp_start = mktime(0,0,0,$premier_match[date_mois],1,$premier_match[date_an]);
					
					$sql_last = mysql_query("SELECT date_jour,date_mois,date_an FROM ". WARS_TABLE ." WHERE etat=1 ORDER BY date_an DESC, date_mois DESC, date_jour DESC LIMIT 0,1");
					$dernier_match = mysql_fetch_array($sql_last);
					$timestamp_end = mktime(0,0,0,$dernier_match[date_mois],1,$dernier_match[date_an]);

					$timestamp_start_bck = $timestamp_start;

					echo "<div style=\"text-align: center;\"><b><u>" . _FILTREDATE . " :</u></b>&nbsp;&nbsp;" . _FROM . "&nbsp;&nbsp;"
					.    "<select name=\"date_start\">\n";
					while($timestamp_start <= $timestamp_end) {
						if ( $timestamp_start == $sel_date_start ) $checked3 = "Selected";
						else $checked3 = "";

						echo "<option value=\"" . $timestamp_start  . "\" " . $checked3 . ">" . strftime("%b %y", $timestamp_start) . "</option>\n";
						$timestamp_start = strtotime("+1 month", $timestamp_start);
					}
					echo "</select>&nbsp;" . _TO . "&nbsp;";					
					
					$timestamp_start = $timestamp_start_bck;
					echo "<select name=\"date_end\">\n";
					while($timestamp_start <= $timestamp_end) {
                                                if ( $timestamp_end == $sel_date_end ) $checked4 = "Selected";
                                                else $checked4 = "";

						echo "<option value=\"" . $timestamp_end  . "\" " . $checked4 . ">" . strftime("%b %y", $timestamp_end) . "</option>\n";
						$timestamp_end = strtotime("-1 month", $timestamp_end);
					}
					echo "</select><br /><br />";					

					echo "</div><div style=\"text-align: right;\"><input type=\"submit\" value=\"" . _SEND . "\" /></form></div>\n";
				fin_cadre();
			}

			echo "<br />";

			// Test dans le cas d'affichage en mode graph+tableau et graph+tableau(icone)
			//
			// GRAPH 1
			//
			if ( $ws_conf['affichage'] != "tab_ajax" ) {
				if ( $ws_conf['graph_jeux'] == "on" OR $ws_conf['tab_jeux'] == "on" ) {
					$graph1 = $graph->jeux($sel_date_start, $sel_date_end);
					if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_jeux'] == "on" ) echo "<center><img src=" . $graph1['graph'] . "></center>";
                                               	} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
							if ( $ws_conf['graph_jeux'] == "on" ) {
	                                                        echo    "<center><div id=\"flash_graph1\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
        	                                                .       "<script type=\"text/javascript\">\n"
                	                                        .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
                        	                                .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                	                        .       "so.addVariable(\"settings_file\", escape(\"" . $graph1['graph_settings'] . "\"));\n"
                                        	                .       "so.addVariable(\"data_file\", escape(\"" . $graph1['graph_data'] . "\"));\n"
                                                	        .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                        	.       "so.write(\"flash_graph1\");"
	                                                        .       "</script><br />\n";
							}
                                                }
						if ( $ws_conf['tab_jeux'] == "on") echo $tab->affichage($graph1['data'], $graph1['legende'], _TITREGRAPH1, $graph1['subtitle'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt = $tab->affichage($graph1['data'], $graph1['legende'], _TITREGRAPH1, $graph1['subtitle'], "90%");
					 	if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph1['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td>\n";
        	                                        echo    "<center><div id=\"flash_graph1\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	                                                .       "<script type=\"text/javascript\">\n"
                                                	.       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
                                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph1['graph_settings'] . "\"));\n"
                        	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph1['graph_data'] . "\"));\n"
                	                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                        .       "so.write(\"flash_graph1\");"
	                                                .       "</script><br /></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 2
				//
				if ( $ws_conf['graph_matchs_joues'] == "on" OR $ws_conf['tab_matchs_joues'] == "on" ) {
					$graph2 = $graph->matchs_joues($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_joues'] == "on" ) echo "<center><img src=" . $graph2['graph'] . "></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
        	                                        if ( $ws_conf['graph_matchs_joues'] == "on" ) {
								echo    "<center><div id=\"flash_graph2\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
		                                                .       "<script type=\"text/javascript\">\n"
        	                                        	.       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amline.swf\", \"amline\", \"500\", \"400\", \"8\");\n"
                	                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	        	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph2['graph_settings'] . "\"));\n"
                        		                        .       "so.addVariable(\"data_file\", escape(\"" . $graph2['graph_data'] . "\"));\n"
                	                	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                	        .       "so.write(\"flash_graph2\");"
	                                                	.       "</script><br />";
							}
						}
						if ( $ws_conf['tab_matchs_joues'] == "on" ) echo $tab->affichage($graph2['data'], $graph2['legende'], _TITREGRAPH2, $graph2['subtitle'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt = $tab->affichage($graph2['data'], $graph2['legende'], _TITREGRAPH2, $graph2['subtitle'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph2['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td>\n";
        	                                        echo    "<center><div id=\"flash_graph2\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	                                                .       "<script type=\"text/javascript\">\n"
                                                	.       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amline.swf\", \"amline\", \"500\", \"400\", \"8\");\n"
                                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph2['graph_settings'] . "\"));\n"
                        	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph2['graph_data'] . "\"));\n"
                	                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                        .       "so.write(\"flash_graph2\");"
	                                                .       "</script><br /></td>\n"						
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 3
				//
				if ( $ws_conf['graph_matchs_details'] == "on" OR $ws_conf['tab_matchs_details'] == "on" ) {
					$graph3 = $graph->matchs_details($sel_id_game, $sel_date_start, $sel_date_end);
				 	if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_details'] == "on" ) echo "<center><img src=" . $graph3['graph'] . "></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        if ( $ws_conf['graph_matchs_details'] == "on" ) {
								echo    "<center><div id=\"flash_graph3\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	                                                        .       "<script type=\"text/javascript\">\n"
        	                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                	                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph3['graph_settings'] . "\"));\n"
                                	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph3['graph_data'] . "\"));\n"
                                        	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                	        .       "so.write(\"flash_graph3\");"
                                                        	.       "</script><br />";
							}
						}
						if ( $ws_conf['tab_matchs_details'] == "on" ) echo $tab->aff_3_data($graph3['data1'], $graph3['data2'], $graph3['data3'], $graph3['legende'], _TITREGRAPH3, $graph3['subtitle'], $graph3['lplot'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt = $tab->aff_3_data($graph3['data1'], $graph3['data2'], $graph3['data3'], $graph3['legende'], _TITREGRAPH3, $graph3['subtitle'], $graph3['lplot'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph3['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        echo 	"<center><table><tr style=\"vertical-align: top;\"><td>\n";
                                                        echo    "<center><div id=\"flash_graph3\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                        .       "<script type=\"text/javascript\">\n"
                                                        .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                        .       "so.addVariable(\"settings_file\", escape(\"" . $graph3['graph_settings'] . "\"));\n"
                                                        .       "so.addVariable(\"data_file\", escape(\"" . $graph3['graph_data'] . "\"));\n"
                                                        .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                        .       "so.write(\"flash_graph3\");"
                                                        .       "</script><br /></td>\n"
                                                        . 	"<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 4
				//
				if ( $ws_conf['graph_matchs_vicnuldef'] == "on" OR $ws_conf['tab_matchs_vicnuldef'] == "on" ) {
					$graph4 = $graph->matchs_vicnuldef($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_vicnuldef'] == "on" ) echo "<center><img src=" . $graph4['graph'] . "></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        if ( $ws_conf['graph_matchs_vicnuldef'] == "on" ) {
								echo    "<center><div id=\"flash_graph4\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	                                                        .       "<script type=\"text/javascript\">\n"
        	                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
                	                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph4['graph_settings'] . "\"));\n"
                                	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph4['graph_data'] . "\"));\n"
                                        	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                	        .       "so.write(\"flash_graph4\");"
                                                        	.       "</script><br />\n";
							}
						}
						if ( $ws_conf['tab_matchs_vicnuldef'] == "on" ) echo $tab->affichage($graph4['data'], $graph4['legende'], _TITREGRAPH4, $graph4['subtitle'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt =  $tab->affichage($graph4['data'], $graph4['legende'], _TITREGRAPH4, $graph4['subtitle'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph4['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}  else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        echo 	"<center><table><tr style=\"vertical-align: top;\"><td>\n";
                                                        echo    "<center><div id=\"flash_graph4\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                        .       "<script type=\"text/javascript\">\n"
                                                        .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
                                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                        .       "so.addVariable(\"settings_file\", escape(\"" . $graph4['graph_settings'] . "\"));\n"
                                                        .       "so.addVariable(\"data_file\", escape(\"" . $graph4['graph_data'] . "\"));\n"
                                                        .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                        .       "so.write(\"flash_graph4\");"
                                                        .       "</script><br /></td>\n"
                                                        . "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 5
				//
				if ( $ws_conf['graph_matchs_daysofweek'] == "on" OR $ws_conf['tab_matchs_daysofweek'] == "on" ) {
					$graph5 = $graph->matchs_daysofweek($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_daysofweek'] == "on" ) echo "<center><img src=" . $graph5['graph'] . "></center>";
						}  else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                	                                if ( $ws_conf['graph_matchs_daysofweek'] == "on" ) {
								echo    "<center><div id=\"flash_graph5\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	        	                                        .       "<script type=\"text/javascript\">\n"
		                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                	                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	        	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph5['graph_settings'] . "\"));\n"
                        		                        .       "so.addVariable(\"data_file\", escape(\"" . $graph5['graph_data'] . "\"));\n"
                	                	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                	        .       "so.write(\"flash_graph5\");"
	                                                	.       "</script><br />";
							}
						}
						if ( $ws_conf['tab_matchs_daysofweek'] == "on" ) echo $tab->affichage($graph5['data'], $graph5['legende'], _TITREGRAPH5, $graph5['subtitle'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt =  $tab->affichage($graph5['data'], $graph5['legende'], _TITREGRAPH5, $graph5['subtitle'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph5['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}  else if ( $ws_conf['graph_mode'] == "amcharts" ) {
							echo 	"<center><table><tr style=\"vertical-align: top;\"><td>\n";
                	                                echo    "<center><div id=\"flash_graph5\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
        	                                        .       "<script type=\"text/javascript\">\n"
	                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph5['graph_settings'] . "\"));\n"
                        	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph5['graph_data'] . "\"));\n"
                	                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                        .       "so.write(\"flash_graph5\");"
	                                                .       "</script><br /></td>\n"
							. 	"<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 6
				//
				if ( $ws_conf['graph_matchs_hours'] == "on" OR $ws_conf['tab_matchs_hours'] == "on" ) {
					$graph6 = $graph->matchs_hours($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_hours'] == "on" ) echo "<center><img src=" . $graph6['graph'] . "></center>";
						}  else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                	                                if ( $ws_conf['graph_matchs_hours'] == "on" ) {
								echo    "<center><div id=\"flash_graph6\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	        	                                        .       "<script type=\"text/javascript\">\n"
		                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                	                        	        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	        	                .       "so.addVariable(\"settings_file\", escape(\"" . $graph6['graph_settings'] . "\"));\n"
                        		                        .       "so.addVariable(\"data_file\", escape(\"" . $graph6['graph_data'] . "\"));\n"
                	                	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
        	                                	        .       "so.write(\"flash_graph6\");"
	                                                	.       "</script><br />";
							}
						}
						if ( $ws_conf['tab_matchs_hours'] == "on" ) echo $tab->affichage($graph6['data'], $graph6['legende'], _TITREGRAPH6, $graph6['subtitle'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt =  $tab->affichage($graph6['data'], $graph6['legende'], _TITREGRAPH6, $graph6['subtitle'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
	                	                        echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph6['graph'] . "></td>\n"
        	                	                . "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
                                                }  else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        echo    "<center><table><tr style=\"vertical-align: top;\"><td>\n";
                                                        echo    "<center><div id=\"flash_graph6\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                        .       "<script type=\"text/javascript\">\n"
                                                        .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                        .       "so.addVariable(\"settings_file\", escape(\"" . $graph6['graph_settings'] . "\"));\n"
                                                        .       "so.addVariable(\"data_file\", escape(\"" . $graph6['graph_data'] . "\"));\n"
                                                        .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                        .       "so.write(\"flash_graph6\");"
                                                        .       "</script><br /></td>\n"
							.       "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}						
					}					
					echo "<hr size=5 width=75% align=center><br />";
				}
				//
				// GRAPH 7
				//
				if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" OR $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) {
					$graph7 = $graph->matchs_vicnuldef_an($sel_id_game, $sel_date_start, $sel_date_end);
				 	if ( $ws_conf['affichage'] == "graph_tab" ) {
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" ) echo "<center><img src=" . $graph7['graph'] . "></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" ) {
								echo    "<center><div id=\"flash_graph7\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
	                                                        .       "<script type=\"text/javascript\">\n"
        	                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                	                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                        	                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph7['graph_settings'] . "\"));\n"
                                	                        .       "so.addVariable(\"data_file\", escape(\"" . $graph7['graph_data'] . "\"));\n"
                                        	                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                	        .       "so.write(\"flash_graph7\");"
                                                        	.       "</script><br />";
							}
						}
						if ( $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) echo $tab->aff_3_data($graph7['data1'], $graph7['data2'], $graph7['data3'], $graph7['legende'], _TITREGRAPH7, $graph7['subtitle'], $graph7['lplot'], "50%");
					} elseif ( $ws_conf['affichage'] == "graph_tab_icon" ) {
						$txt = $tab->aff_3_data($graph7['data1'], $graph7['data2'], $graph7['data3'], $graph7['legende'], _TITREGRAPH7, $graph7['subtitle'], $graph7['lplot'], "90%");
						if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
							echo "<center><table><tr style=\"vertical-align: top;\"><td><img src=" . $graph7['graph'] . "></td>\n"
							. "<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                        echo 	"<center><table><tr style=\"vertical-align: top;\"><td>\n";
                                                        echo    "<center><div id=\"flash_graph7\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                        .       "<script type=\"text/javascript\">\n"
                                                        .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                        .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                        .       "so.addVariable(\"settings_file\", escape(\"" . $graph7['graph_settings'] . "\"));\n"
                                                        .       "so.addVariable(\"data_file\", escape(\"" . $graph7['graph_data'] . "\"));\n"
                                                        .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                        .       "so.write(\"flash_graph7\");"
                                                        .       "</script><br /></td>\n"
                                                        . 	"<td><a href=\"#\" class=\"info\"><img src=\"images/bb_code.gif\" border=\"0\"><span>" . $txt . "</span></a></td></tr></table></center>";
						}
					}
					echo "<hr size=5 width=75% align=center><br />";
				}
			} else {
				echo    "<script type=\"text/javascript\" src=\"modules/WarsStats/ajaxtabs/tabcontent.js\">\n</script>\n";

				echo 	"<ul id=\"wstabs\" class=\"shadetabs\">\n";
				if ( $ws_conf['graph_jeux'] == "on" OR $ws_conf['tab_jeux'] == "on" ) echo "<li><a href=\"#\" rel=\"graph1\" class=\"selected\">Graph 1</a></li>\n";
				if ( $ws_conf['graph_matchs_joues'] == "on" OR $ws_conf['tab_matchs_joues'] == "on" ) echo "<li><a href=\"#\" rel=\"graph2\">Graph 2</a></li>\n";
				if ( $ws_conf['graph_matchs_details'] == "on" OR $ws_conf['tab_matchs_details'] == "on" ) echo "<li><a href=\"#\" rel=\"graph3\">Graph 3</a></li>\n";
				if ( $ws_conf['graph_matchs_vicnuldef'] == "on" OR $ws_conf['tab_matchs_vicnuldef'] == "on" ) echo "<li><a href=\"#\" rel=\"graph4\">Graph 4</a></li>\n";
				if ( $ws_conf['graph_matchs_daysofweek'] == "on" OR $ws_conf['tab_matchs_daysofweek'] == "on" ) echo "<li><a href=\"#\" rel=\"graph5\">Graph 5</a></li>\n";
				if ( $ws_conf['graph_matchs_hours'] == "on" OR $ws_conf['tab_matchs_hours'] == "on" ) echo "<li><a href=\"#\" rel=\"graph6\">Graph 6</a></li>\n";
				if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" OR $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) echo "<li><a href=\"#\" rel=\"graph7\">Graph 7</a></li>\n";
				echo	"</ul>\n";

				echo "<div style=\"border:1px solid white; width:97%; margin-bottom: 1em; padding: 10px\">";

				//
				// GRAPH 1
				//
				echo "<div id=\"graph1\" class=\"tabcontent\">";
				if ( $ws_conf['graph_jeux'] == "on" OR $ws_conf['tab_jeux'] == "on" ) {
					$graph1 = $graph->jeux($sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_jeux'] == "on" ) echo "<center><img src=" . $graph1['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
						if ( $ws_conf['graph_jeux'] == "on" ) echo	"<center><div id=\"flash_graph1\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
						.	"<script type=\"text/javascript\">\n"
						.	"var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
						.	"so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
						.	"so.addVariable(\"settings_file\", escape(\"" . $graph1['graph_settings'] . "\"));\n"
						.	"so.addVariable(\"data_file\", escape(\"" . $graph1['graph_data'] . "\"));\n"
						.	"so.addVariable(\"preloader_color\", \"#999999\");\n"
						.	"so.write(\"flash_graph1\");"
						.	"</script><br />";
					}
					if ( $ws_conf['tab_jeux'] == "on") echo $tab->affichage($graph1['data'], $graph1['legende'], _TITREGRAPH1, $graph1['subtitle'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 2
				//
				echo "<div id=\"graph2\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_joues'] == "on" OR $ws_conf['tab_matchs_joues'] == "on" ) {
					$graph2 = $graph->matchs_joues($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_joues'] == "on" ) echo "<center><img src=" . $graph2['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
						 if ( $ws_conf['graph_matchs_joues'] == "on" ) echo	"<center><div id=\"flash_graph2\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
						.	"<script type=\"text/javascript\">\n"
						.	"var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amline.swf\", \"amline\", \"500\", \"400\", \"8\");\n"
						.	"so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
						.	"so.addVariable(\"settings_file\", escape(\"" . $graph2['graph_settings'] . "\"));\n"
						.	"so.addVariable(\"data_file\", escape(\"" . $graph2['graph_data'] . "\"));\n"
						.	"so.addVariable(\"preloader_color\", \"#999999\");\n"
						.	"so.write(\"flash_graph2\");"
						.	"</script><br />";
					}
					if ( $ws_conf['tab_matchs_joues'] == "on" ) echo $tab->affichage($graph2['data'], $graph2['legende'], _TITREGRAPH2, $graph2['subtitle'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 3
				//
				echo "<div id=\"graph3\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_details'] == "on" OR $ws_conf['tab_matchs_details'] == "on" ) {
					$graph3 = $graph->matchs_details($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_details'] == "on" ) echo "<center><img src=" . $graph3['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
						if ( $ws_conf['graph_matchs_details'] == "on" ) echo	"<center><div id=\"flash_graph3\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
						.	"<script type=\"text/javascript\">\n"
						.	"var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
						.	"so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
						.	"so.addVariable(\"settings_file\", escape(\"" . $graph3['graph_settings'] . "\"));\n"
						.	"so.addVariable(\"data_file\", escape(\"" . $graph3['graph_data'] . "\"));\n"
						.	"so.addVariable(\"preloader_color\", \"#999999\");\n"
						.	"so.write(\"flash_graph3\");"
						.	"</script><br />";
					}
					if ( $ws_conf['tab_matchs_details'] == "on" ) echo $tab->aff_3_data($graph3['data1'], $graph3['data2'], $graph3['data3'], $graph3['legende'], _TITREGRAPH3, $graph3['subtitle'], $graph3['lplot'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 4
				//
				echo "<div id=\"graph4\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_vicnuldef'] == "on" OR $ws_conf['tab_matchs_vicnuldef'] == "on" ) {
					$graph4 = $graph->matchs_vicnuldef($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_vicnuldef'] == "on" ) echo "<center><img src=" . $graph4['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
						if ( $ws_conf['graph_matchs_vicnuldef'] == "on" ) echo	"<center><div id=\"flash_graph4\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
						.	"<script type=\"text/javascript\">\n"
						.	"var so = new SWFObject(\"modules/WarsStats/lib/amcharts/ampie.swf\", \"ampie\", \"500\", \"400\", \"8\");\n"
						.	"so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
						.	"so.addVariable(\"settings_file\", escape(\"" . $graph4['graph_settings'] . "\"));\n"
						.	"so.addVariable(\"data_file\", escape(\"" . $graph4['graph_data'] . "\"));\n"
						.	"so.addVariable(\"preloader_color\", \"#999999\");\n"
						.	"so.write(\"flash_graph4\");"
						.	"</script><br />";
					}
					if ( $ws_conf['tab_matchs_vicnuldef'] == "on" ) echo $tab->affichage($graph4['data'], $graph4['legende'], _TITREGRAPH4, $graph4['subtitle'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 5
				//
				echo "<div id=\"graph5\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_daysofweek'] == "on" OR $ws_conf['tab_matchs_daysofweek'] == "on" ) {
					$graph5 = $graph->matchs_daysofweek($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_daysofweek'] == "on" ) echo "<center><img src=" . $graph5['graph'] . "></center>";
                                        } else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                if ( $ws_conf['graph_matchs_daysofweek'] == "on" ) echo    "<center><div id=\"flash_graph5\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                .       "<script type=\"text/javascript\">\n"
                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph5['graph_settings'] . "\"));\n"
                                                .       "so.addVariable(\"data_file\", escape(\"" . $graph5['graph_data'] . "\"));\n"
                                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                .       "so.write(\"flash_graph5\");"
                                                .       "</script><br />";
                                        }
					if ( $ws_conf['tab_matchs_daysofweek'] == "on" ) echo $tab->affichage($graph5['data'], $graph5['legende'], _TITREGRAPH5, $graph5['subtitle'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 6
				//
				echo "<div id=\"graph6\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_hours'] == "on" OR $ws_conf['tab_matchs_hours'] == "on" ) {
					$graph6 = $graph->matchs_hours($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_hours'] == "on" ) echo "<center><img src=" . $graph6['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                if ( $ws_conf['graph_matchs_hours'] == "on" ) echo    "<center><div id=\"flash_graph6\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                .       "<script type=\"text/javascript\">\n"
                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph6['graph_settings'] . "\"));\n"
                                                .       "so.addVariable(\"data_file\", escape(\"" . $graph6['graph_data'] . "\"));\n"
                                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                .       "so.write(\"flash_graph6\");"
                                                .       "</script><br />";
					}
					if ( $ws_conf['tab_matchs_hours'] == "on" ) echo $tab->affichage($graph6['data'], $graph6['legende'], _TITREGRAPH6, $graph6['subtitle'], "50%");
				}
				echo "</div>";

				//
				// GRAPH 7
				//
				echo "<div id=\"graph7\" class=\"tabcontent\">";
				if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" OR $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) {
					$graph7 = $graph->matchs_vicnuldef_an($sel_id_game, $sel_date_start, $sel_date_end);
					if ( $ws_conf['graph_mode'] == "jpgraph" OR $ws_conf['graph_mode'] == "api_google" ) {
						if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" ) echo "<center><img src=" . $graph7['graph'] . "></center>";
					} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
                                                if ( $ws_conf['graph_matchs_vicnuldef_an'] == "on" ) echo    "<center><div id=\"flash_graph7\">\n<strong>" . _UPGRADE_FLASH_PLAYER . "</strong></div></center>\n"
                                                .       "<script type=\"text/javascript\">\n"
                                                .       "var so = new SWFObject(\"modules/WarsStats/lib/amcharts/amcolumn.swf\", \"amcolumn\", \"500\", \"400\", \"8\");\n"
                                                .       "so.addVariable(\"path\", \"modules/WarsStats/lib/amcharts/\");\n"
                                                .       "so.addVariable(\"settings_file\", escape(\"" . $graph7['graph_settings'] . "\"));\n"
                                                .       "so.addVariable(\"data_file\", escape(\"" . $graph7['graph_data'] . "\"));\n"
                                                .       "so.addVariable(\"preloader_color\", \"#999999\");\n"
                                                .       "so.write(\"flash_graph7\");"
                                                .       "</script><br />";
					}
					if ( $ws_conf['tab_matchs_vicnuldef_an'] == "on" ) echo $tab->aff_3_data($graph7['data1'], $graph7['data2'], $graph7['data3'], $graph7['legende'], _TITREGRAPH7, $graph7['subtitle'], $graph7['lplot'], "50%");
				}
				echo "</div>";

				echo "</div>";

				echo "<script type=\"text/javascript\">\n";
				echo "var countries=new ddtabcontent(\"wstabs\")\n";
				echo "countries.setpersist(true)\n";
				echo "countries.setselectedClassTarget(\"link\")\n";
				echo "countries.init()\n";
				echo "</script>\n";
			}
		}
		else {
            		echo "<br /><div style=\"text-align: center;\"><big><b>" . _TITRE . " - " . $nuked['name'] . "</b></big></div>\n"
            		. "<br /><div style=\"text-align: center;\">" . _NOMATCH . "</div><br />\n";

			if ( $ws_conf['filtre'] == "on" ) {
				debut_cadre("75%");
					if ( $sel_id_game == "no" || !$sel_id_game ) { $checked1 = "Selected"; $sel_id_game = "no"; }
			
					echo "<form method=\"post\" action=\"index.php?file=WarsStats\">\n"
					. "<div style=\"text-align: center;\"><b><u>" . _FILTREJEUX . " :</u></b>&nbsp;&nbsp;"
					. "<select name=\"id_game\">\n"
					. "<option value=\"no\" " . $checked1 . ">" . _TOUS . "</option>\n";

					$sql_game = mysql_query("SELECT id, name FROM " . GAMES_TABLE . " ORDER BY name");
					while (list($gid, $name) = mysql_fetch_array($sql_game)) {
						$name = stripslashes($name);
						$name = htmlentities($name);

						if ( $sel_id_game == $gid ) $checked2 = "Selected";
						else  $checked2 = "";

						echo "<option value=\"" . $gid . "\" " . $checked2 . ">" . $name . "</option>\n";
					}
	
					echo "</select><br /><br />";

					$sql_1st = mysql_query("SELECT date_jour,date_mois,date_an FROM ". WARS_TABLE ." WHERE etat=1 ORDER BY date_an ASC, date_mois ASC, date_jour ASC LIMIT 0,1");
					$premier_match = mysql_fetch_array($sql_1st);
					$timestamp_start = mktime(0,0,0,$premier_match[date_mois],1,$premier_match[date_an]);
					
					$sql_last = mysql_query("SELECT date_jour,date_mois,date_an FROM ". WARS_TABLE ." WHERE etat=1 ORDER BY date_an DESC, date_mois DESC, date_jour DESC LIMIT 0,1");
					$dernier_match = mysql_fetch_array($sql_last);
					$timestamp_end = mktime(0,0,0,$dernier_match[date_mois],1,$dernier_match[date_an]);

					$timestamp_start_bck = $timestamp_start;

					echo "<div style=\"text-align: center;\"><b><u>" . _FILTREDATE . " :</u></b>&nbsp;&nbsp;" . _FROM . "&nbsp;&nbsp;"
					.    "<select name=\"date_start\">\n";
					while($timestamp_start <= $timestamp_end) {
						if ( $timestamp_start == $sel_date_start ) $checked3 = "Selected";
						else $checked3 = "";

						echo "<option value=\"" . $timestamp_start  . "\" " . $checked3 . ">" . strftime("%b %y", $timestamp_start) . "</option>\n";
						$timestamp_start = strtotime("+1 month", $timestamp_start);
					}
					echo "</select>&nbsp;" . _TO . "&nbsp;";					
					
					$timestamp_start = $timestamp_start_bck;
					echo "<select name=\"date_end\">\n";
					while($timestamp_start <= $timestamp_end) {
                                                if ( $timestamp_end == $sel_date_end ) $checked4 = "Selected";
                                                else $checked4 = "";

						echo "<option value=\"" . $timestamp_end  . "\" " . $checked4 . ">" . strftime("%b %y", $timestamp_end) . "</option>\n";
						$timestamp_end = strtotime("-1 month", $timestamp_end);
					}
					echo "</select><br /><br />";					

					echo "</div><div style=\"text-align: right;\"><input type=\"submit\" value=\"" . _SEND . "\" /></form></div>\n";
				fin_cadre();
			}
		}
		copyright();
		closetable();
	}

	function debut_cadre($largeur)
	{
		global $bgcolor3, $bgcolor2;

    		echo "<center><br /><table style=\"background: " . $bgcolor3 . ";\" width=\"" . $largeur . "\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\"><tr><td>\n"
     		. "<table style=\"background: " . $bgcolor2 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"8\"><tr><td>\n";
	}

	function fin_cadre()
	{
		echo "</td></tr></table></td></tr></table><br /></center>\n";
	}

	switch ($op) {
        	case "index":
	            index();
        	    break;

	        default:
	            index();
        	    break;
	} 
} 
else if ($level_access == -1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a><br /><br /></div>";
    closetable();
} 
else if ($level_access == 1 && $visiteur == 0)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | <a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b><br /><br /></div>";
    closetable();
} 
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a><br /><br /></div>";
    closetable();
}
?>

