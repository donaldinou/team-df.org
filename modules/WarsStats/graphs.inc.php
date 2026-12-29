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

// Test dans le cas de tentative d'ouverture du fichier direct sans passer par le index.php de NK
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
}

// RÈcupËre les variables globales
global $nuked, $language, $user, $ws_conf;

// Appel librairies jpgraph
if ( $ws_conf['graph_mode'] == "jpgraph" ) {
	include ("lib/jpgraph.php");
	include ("lib/jpgraph_pie.php");
	include ("lib/jpgraph_pie3d.php");
	include ("lib/jpgraph_line.php");
	include ("lib/jpgraph_bar.php");
	include ("lib/jpgraph_canvas.php");
	include ("lib/jpgraph_canvtools.php");
} else if ( $ws_conf['graph_mode'] == "ofc" ) {
	include_once( 'ofc-library/open-flash-chart.php' );
}

// RÈcupËre les fichiers de traduction
translate("modules/WarsStats/lang/" . $language . ".lang.php");

function show_etat($etat)
{
    global $theme;

    if ($etat < 1)
    {
        $width = 1;
    }
    else
    {
        $width = $etat;
    }
    if (is_file("themes/" . $theme . "/images/bar.gif"))
    {
        $img = "themes/" . $theme . "/images/bar.gif";
    }
    else
    {
        $img = "modules/Stats/images/bar.gif";
    }

    $ret = "<table  width=\"100%\" border=\"0\"  cellspacing=\"0\" cellpadding=\"0\"><tr><td>\n"
    . "<table width=\"" . $width . "%\" border=\"0\"  cellspacing=\"0\" cellpadding=\"0\">\n"
    . "<tr><td style=\"width: " . $width . "%;height: 10px;background-image: url(" . $img . ");\"></td></tr>\n"
    ."</table></td></tr></table>\n";

    return $ret;
}

function no_accents ( $chaine ) {
	$tofind = "¿¡¬√ƒ≈‡·‚„‰Â“”‘’÷ÿÚÛÙıˆ¯»… ÀËÈÍÎ«ÁÃÕŒœÏÌÓÔŸ⁄€‹˘˙˚¸ˇ—Ò";
	$replac = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
	return(strtr($chaine,$tofind,$replac));
}

class warsstats{
	// Fonction affichage du graph rÈpartition des jeux jouÈs dans la team
	//
	// GRAPH 1
	//
	function jeux($sel_date_start, $sel_date_end) {
		global $nuked, $language, $ws_conf;

		// Initialise les array pour les donnÈes et la lÈgende		
		$data = array();
		$legends = array();
	
		// Si filtre sur date de dÈbut et date de fin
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

                                $sql = mysql_query("SELECT COUNT(a.warid), b.name FROM " . WARS_TABLE . " a, " . GAMES_TABLE . " b 
							WHERE a.etat = 1 AND a.date_an = " . $annee_en_cours . " AND a.date_mois = " . $mois_en_cours . " AND a.game=b.id 
							GROUP BY a.game ORDER BY 1 DESC");
                                $timestamp_start = strtotime("+1 month", $timestamp_start);
				
				while ( $row = mysql_fetch_array($sql) ) {
					if (in_array (stripslashes($row[1]), $legends)) {
						$key = array_search($row[1], $legends);
						$data[$key] = $data[$key] + $row[0];
					} else {
						$data[] = intval($row[0]);
						$legends[] = stripslashes($row[1]);
					}
				}
                        }

			$subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);
		} else {
			$sql = mysql_query("SELECT COUNT(a.warid), b.name FROM " . WARS_TABLE . " a, " . GAMES_TABLE . " b WHERE a.etat=1 AND a.game=b.id GROUP BY a.game ORDER BY 1 DESC");
			while ( $row = mysql_fetch_array($sql) ) {
				$data[] = intval($row[0]);
				$legends[] = stripslashes($row[1]);
			}
		}

		$nb_key = count ( $data );

		if ( $nb_key > $ws_conf['limit_graph_jeux'] ) {
			for ($i = $ws_conf['limit_graph_jeux'] ; $i < $nb_key ; $i++) {
				$nb_other = $nb_other + $data[$i];
			}

			for ($i = 0 ; $i < $ws_conf['limit_graph_jeux'] ; $i++) {
				$data_graph[] = $data[$i];
				$legends_graph[] = $legends[$i];
			}
			$data_graph[] = $nb_other;
			$legends_graph[] = _OTHER;
		} else { 
			$data_graph = $data;
			$legends_graph = $legends;
		}

		if ( $ws_conf['graph_mode'] == "jpgraph" ) {
		        // Create the Pie Graph.
       			$graph = new PieGraph(500,400,"auto");
        		$graph->SetShadow();
	        	$graph->SetFrame(false);

       			// Mets le graph en transparent
        		$graph->img->setTransparent("#FFFFFF");

		        // Set A title for the plot
        		$graph->title->Set(_GRAPH . " : " . _TITREGRAPH1);
	       		$graph->title->SetColor($ws_conf['color_title']);

		        if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }

		        $graph->legend->Pos(0.1,0.8);
		        $graph->legend->SetColumns($ws_conf['legend_graph_jeux']);

		        // Create 3D pie plot
        		$p1 = new PiePlot3d($data_graph);
		       	$p1->SetTheme("sand");
		       	$p1->SetCenter(0.5,0.40);
	        	$p1->SetSize(200);
	        	$p1->SetLabelPos(0.6);
		       	$p1->ExplodeSlice(0,40);
	       		$p1->ExplodeSlice(1,20);
		        $p1->ExplodeSlice(2,30);
        		$p1->ExplodeSlice(3,40);

		        // Display the slice values
		       	$p1->value->SetColor("black");

	        	// Add colored edges to the 3D pie
	        	// NOTE: You can't have exploded slices with edges!
		        $p1->SetEdge("navy");
        		$p1->SetLegends($legends_graph);

			$graph->img->SetImgFormat('png');
		        $graph->Add($p1);
        		$graph->Stroke("modules/WarsStats/images/jeux.png");

			$ret = array(graph => "modules/WarsStats/images/jeux.png", data => $data, legende => $legends, subtitle => $subtitle);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
			// Traitement des datas
			foreach ( $data_graph as $data_pie ) {
				$data_api .= $data_pie.",";
			}
			$data_api = substr($data_api, 0 , -1);

			// Traitement de la legends
			foreach ( $legends_graph as $legends_pie ) {
				$legends_pie = str_replace(" ", "+", $legends_pie);
				$legends_api .= $legends_pie."|";
			}
			$legends_api = substr($legends_api, 0 , -1);				

			$titre = no_accents(_GRAPH . " : " . _TITREGRAPH1);
			$titre = str_replace(" ", "+", $titre);
			$titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

			$link_graph = "http://chart.apis.google.com/chart?chs=500x200&cht=p3&chco=0000ff&chd=t:".$data_api."&chl=".$legends_api."".$titre;

			$ret = array(graph => $link_graph, data => $data, legende => $legends, subtitle => $subtitle);
		} else if ( $ws_conf['graph_mode'] == "ofc" ) {
			$repertoire = "modules/WarsStats/images";
			$fichier = $repertoire."/graph_jeux.php";
			if (is_writable($repertoire)) {
				$g = new graph();
				$g->pie(60,'#505050','#000000');
				$g->pie_values( $data, $legends );
				$g->pie_slice_colours( array('#d01f3c','#356aa0','#C79810') );
				$g->set_tool_tip( '#val#%' );
				$titre = no_accents(_GRAPH . " : " . _TITREGRAPH1);
				$g->title( $titre, '{font-size:18px; color: '. $ws_conf['color_title']. '}' );
				//$link_graph = $g->render();

				$f = fopen($fichier,'w+');
				fwrite($f,$g->render());
				fclose($f);
			} 
			$ret = array(graph => "images/graph_jeux.php", data => $data, legende => $legends, subtitle => $subtitle);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph1";
			$file_data = $repertoire."/graph1_data.txt";
			$file_settings_tpl = $repertoire."/graph1_settings.tpl";
			$file_settings = $repertoire."/graph1_settings.xml";
			
			if (is_writable($repertoire)) {
				// Traitement du fichier de data
				$j = 0;
				foreach ( $legends_graph as $key=>$val ) {
					if ( !$j ) { $contenu .= $val.";".$data_graph[$key].";true\n"; $j++; }
					else $contenu .= $val.";".$data_graph[$key]."\n";
				}				

				if ( $f = fopen ($file_data, 'w') ) {
					fwrite ($f, $contenu);
					fclose ($f);
				} else echo _FDATA_NOT_WRITABLE;

				// Traitement des settings
				if ( copy($file_settings_tpl, $file_settings) ) {
					// Couleur texte
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					// Labels
					$contenu .= "<labels>\n";
					// Titre
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH1) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $subtitle ) {
						$contenu .= "<label>\n<x>40</x>\n<y>360</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";			
					}

					// Fin Labels
					$contenu .= "</labels>\n";
					// Fin
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);

						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data => $data, legende => $legends, subtitle => $subtitle);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
		return $ret;
	}

	// Graphique les matchs jouÈs
	//
	// GRAPH 2
	//
	function matchs_joues($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		if ( $ws_conf['color_title'] == "" )  $ws_conf['color_title'] = "#000000";

		
	        if ( $sel_game != "no") {
                	$filtre = "AND game='".$sel_game."'";
	                $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
        	        list($sel_nom_game) = mysql_fetch_array($sql);
	        }

	        // Recherche de la date du premier match
		if ($sel_date_start AND $sel_date_end) {
        		$timestamp_start = $sel_date_start;
		        $timestamp_actuelle = $sel_date_end;
			$subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);
		} else {
	        	$sql = mysql_query("SELECT date_jour,date_mois,date_an FROM ". WARS_TABLE ." WHERE etat=1 ORDER BY date_an,date_mois,date_jour ASC LIMIT 0,1");
		        $premier_match = mysql_fetch_array($sql);
        		$timestamp_start = mktime(0,0,0,$premier_match[date_mois],1,$premier_match[date_an]);
		        $timestamp_actuelle = mktime(0,0,0,date("m"),1,date("Y"));
		}

	        $i = 0;

        	while($timestamp_start <= $timestamp_actuelle) {
	                $mois_en_cours = strftime("%m",$timestamp_start);
        	        $annee_en_cours = strftime("%Y",$timestamp_start);
                	$mois_legende = strftime("%b",$timestamp_start);
	                $annee_legende = strftime("%y",$timestamp_start);

        	        $sql=mysql_query("SELECT warid FROM ". WARS_TABLE ." WHERE etat=1 AND date_an='".$annee_en_cours."' AND date_mois='".$mois_en_cours."' ".$filtre);

	                $legende[$i] = $mois_legende." ".$annee_legende;
        	        $data[$i] = mysql_num_rows($sql);

                	// Rajoute 1 mois ‡ la date de dÈpart... et ainsi de suite
	                $timestamp_start = strtotime("+1 month", $timestamp_start);
        	        // IncrÈmente $i
                	$i++;
	        }

		if ( $ws_conf['graph_mode'] == "jpgraph" ) {
	        	$graph = new Graph(500,400);
		        $graph->img->SetMargin(40,40,40,60);
	        	$graph->SetMarginColor('white');
	        	$graph->SetScale("textlin");

		        $graph->SetFrame(false);
        		$graph->xgrid->Show();
		        $graph->SetBox();

		        // Mets le graph en transparent
        		$graph->img->setTransparent("#FFFFFF");
			$graph->title->Set(_GRAPH . " : " .  _TITREGRAPH2);
			$graph->title->SetColor($ws_conf['color_title']);

	        	if ( $sel_game != "no" ) { 
				$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game); $graph->subtitle->SetColor($ws_conf['color_title']); 
				if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
			} else { 
				if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
			}

		        $graph->xaxis->SetTickLabels($legende);
        		$graph->xaxis->SetLabelAngle(90);
		        $graph->xgrid->Show();
        		$graph->xgrid->SetLineStyle('dashed');
	        	$graph->xgrid->SetColor('gray');

		        $graph->yaxis->title->Set(_LEGENDGRAPH);
        		$graph->ygrid->SetLineStyle('dashed');
	        	$graph->ygrid->SetFill(true,'#DDDDDD@0.25','#BBBBBB@0.75');
	        	$graph->ygrid->SetColor('gray');

		        $p1 = new LinePlot($data);
        		$p1->SetColor("blue");
		        $p1->SetCenter();
		        $p1->SetWeight(0);
	        	$p1->SetFillGradient('darkblue','lightblue');

	        	$graph->Add($p1);

        	        $graph->Stroke("modules/WarsStats/images/matchs_joues.png");
			$ret = array(graph => "modules/WarsStats/images/matchs_joues.png", data => $data, legende => $legende, subtitle => $subtitle);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
                        // Traitement des datas
                        foreach ( $data as $data_pie ) {
				if ( $data_pie > $data_max ) $data_max = $data_pie;
                        }
			$multiple = 100 / $data_max;
                        foreach ( $data as $data_pie ) {
				$data_pie = $data_pie * $multiple;
                                $data_api .= $data_pie.",";
                        }	
                        $data_api = substr($data_api, 0 , -1);

			$nb_key = count($legende);
			$cal_legende = ceil($nb_key/10);
			$j = 0;
                        // Traitement de la legends
                        foreach ( $legende as $legends_pie ) {
                                $legends_pie = str_replace(" ", "+", $legends_pie);
				$legends_pie = no_accents($legends_pie);

                                if ( $nb_key <= 10 ) $legends_api .= "|".$legends_pie;
                                else {
                                        if ( !$j ) { $legends_api .= "|".$legends_pie; $j++; }
					else if ( $j < $cal_legende ) { $legends_api .= "|"; $j++; }
                                        else  { $legends_api .= "|"; $j=0; }
                                }
                        }
                        //$legends_api = substr($legends_api, 0 , -1);

                        $titre = no_accents(_GRAPH . " : " . _TITREGRAPH2);
                        $titre = str_replace(" ", "+", $titre);
                        $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

                        $link_graph = "http://chart.apis.google.com/chart?chs=500x400&cht=lc&chm=B,76A4FB,0,0,0&chxt=x,y&chg=".$multiple.",100&chxr=1,0,".$data_max."&chxl=0:" . $legends_api . "&chd=t:" . $data_api . "&chco=0000ff". $titre;
			$ret = array(graph => $link_graph, data => $data, legende => $legende, subtitle => $subtitle);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph2";
                        $file_data = $repertoire."/graph2_data.txt";
                        $file_settings_tpl = $repertoire."/graph2_settings.tpl";
                        $file_settings = $repertoire."/graph2_settings.xml";

			if (is_writable($repertoire)) {
				foreach ( $legende as $key=>$val ) {
					$contenu .= no_accents($val).";".$data[$key]."\n";
				}

                                if ( $f = fopen ($file_data, 'w') ) {
                                        fwrite ($f, $contenu);
                                        fclose ($f);
                                } else echo _FDATA_NOT_WRITABLE;

				if ( copy($file_settings_tpl, $file_settings) ) {
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					$contenu .= "<labels>\n";
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH2) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $sel_game != "no" ) { 
						$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>380</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
						}
					} else {
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";			
						}
					}

					$contenu .= "</labels>\n";
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);
						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data => $data, legende => $legende, subtitle => $subtitle);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
		return $ret;
	}

	//
	// GRAPH 3
	//
	function matchs_details($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		if ( $ws_conf['color_title'] == "" )  $ws_conf['color_title'] = "#000000";

	        if ( $sel_game != "no" )
        	{
                	$filtre = "AND game='".$sel_game."'";

	                $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
        	        list($sel_nom_game) = mysql_fetch_array($sql);
	        }

                if ($sel_date_start AND $sel_date_end) {
                        $timestamp_start = $sel_date_start;
                        $timestamp_actuelle = $sel_date_end;
                        $subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);
                } else {
		        // Recherche de la date du premier match
		        $sql = mysql_query("SELECT date_jour,date_mois,date_an FROM " . WARS_TABLE . " WHERE etat=1 ORDER BY date_an,date_mois,date_jour ASC LIMIT 0,1");
        		$premier_match = mysql_fetch_array($sql);

		        $timestamp_start = mktime(0,0,0,$premier_match[date_mois],1,$premier_match[date_an]);
        		$timestamp_actuelle = mktime(0,0,0,date("m"),1,date("Y"));
		}

	        $i = 0;

        	while($timestamp_start <= $timestamp_actuelle)
	        {
        	        $mois_en_cours = strftime("%m",$timestamp_start);
                	$annee_en_cours = strftime("%Y",$timestamp_start);
	                $mois_legende = strftime("%b",$timestamp_start);
        	        $annee_legende = strftime("%y",$timestamp_start);

                	$sql=mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND date_an='".$annee_en_cours."' AND date_mois='".$mois_en_cours."' ".$filtre);
	                $nb = mysql_num_rows($sql);

        	        $legende[$i] = $mois_legende." ".$annee_legende;

                	if ($nb == 0) { $data_g[$i] = 0; $data_n[$i] = 0; $data_p[$i] = 0; }
	                else
        	        {
                	       $sql_vic = mysql_query("SELECT count(warid) FROM " . WARS_TABLE . " WHERE etat=1 AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." AND (score_team > score_adv) ".$filtre." GROUP BY date_an,date_mois");
	                       $row_vic= mysql_fetch_row($sql_vic);
        	               if($row_vic[0] == NULL) $row_vic[0]=0;
                	       $data_g[$i] = $row_vic[0];

	                       $sql_def = mysql_query("SELECT count(warid) FROM " . WARS_TABLE . " WHERE etat=1 AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." AND (score_team < score_adv) ".$filtre." GROUP BY date_an,date_mois");
        	               $row_def= mysql_fetch_row($sql_def);
                	       if($row_def[0] == NULL) $row_def[0]=0;
	                       $data_p[$i] = $row_def[0];

        	               $sql_nul = mysql_query("SELECT count(warid) FROM " . WARS_TABLE . " WHERE etat=1 AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." AND (score_team = score_adv) ".$filtre." GROUP BY date_an,date_mois");
	                       $row_nul= mysql_fetch_row($sql_nul);
        	               if($row_nul[0] == NULL) $row_nul[0]=0;
        	               $data_n[$i] = $row_nul[0];
	                }
                	// Rajoute 1 mois ‡ la date de dÈpart... et ainsi de suite
	                $timestamp_start = strtotime("+1 month", $timestamp_start);
        	        // IncrÈmente $i
                	$i++;
	        }

        	// Create the graph. These two calls are always required
		if ( $ws_conf['graph_mode'] == "jpgraph" ) {
		        $graph = new Graph(500,400,"auto");
        		$graph->SetScale("textlin");
	        	$graph->SetFrame(false);
		        $graph->SetBox();
		        $graph->xgrid->Show();

	        	// Mets le graph en transparent
		        $graph->img->setTransparent("#FFFFFF");

			$graph->title->Set(_GRAPH . " : " . _TITREGRAPH3);
			$graph->title->SetColor($ws_conf['color_title']);

		        if ( $sel_game != "no" ) { 
				$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game); $graph->subtitle->SetColor($ws_conf['color_title']); 
				if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
			} else { 
				if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
			}

		        $graph->img->SetMargin(40,40,40,60);
		        $graph->SetMarginColor('white');

	        	// Create the bar plots
		        $b1plot = new BarPlot($data_p);
		        $b1plot->SetFillColor("red");

        		$b2plot = new BarPlot($data_n);
		        $b2plot->SetFillColor("lightblue");

		        $b3plot = new BarPlot($data_g);
        		$b3plot->SetFillColor("lightgreen");

		        $b3plot->SetLegend(_WIN);
        		$b1plot->SetLegend(_LOST);
	        	$b2plot->SetLegend(_DRAW);

	        	// Create the grouped bar plot
		        $gbplot = new AccBarPlot(array($b1plot,$b2plot,$b3plot));

	        	// ...and add it to the graPH
	        	$graph->Add($gbplot);

		        $graph->yaxis->title->Set(_LEGENDGRAPH);
        		$graph->ygrid->SetLineStyle('dashed');
		        $graph->ygrid->SetFill(true,'#DDDDDD@0.5','#BBBBBB@0.5');
        		$graph->ygrid->SetColor('gray');

		        $graph->xaxis->SetTickLabels($legende);
        		$graph->xaxis->SetLabelAngle(90);
	        	$graph->xgrid->Show();
	        	$graph->xgrid->SetLineStyle('dashed');
		        $graph->xgrid->SetColor('gray');

        		$graph->legend->Pos(0.72,0.12);

		        // Display the graph
        	        $graph->Stroke("modules/WarsStats/images/matchs_details.png");
			$legende_plot = array(_WIN, _DRAW, _LOST);
	                $ret = array(graph => "modules/WarsStats/images/matchs_details.png", data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
                        // Traitement des datas
			$nb_key = count ( $legende );
			for ( $i = 0 ; $i < $nb_key ; $i++ ) {
				$data_tmp = $data_g[$i] + $data_n[$i] + $data_p[$i];
				if ( $data_tmp > $data_max ) $data_max = $data_tmp;
			}
			$multiple = 100 / $data_max;

                        foreach ( $data_g as $data_tmp ) {
                                $data_tmp = $data_tmp * $multiple;
                                $data_api_g .= $data_tmp.",";
                        }       
                        $data_api_g = substr($data_api_g, 0 , -1);

                        foreach ( $data_n as $data_tmp ) {
                                $data_tmp = $data_tmp * $multiple;
                                $data_api_n .= $data_tmp.",";
                        }       
                        $data_api_n = substr($data_api_n, 0 , -1);

                        foreach ( $data_p as $data_tmp ) {
                                $data_tmp = $data_tmp * $multiple;
                                $data_api_p .= $data_tmp.",";
                        }       
                        $data_api_p = substr($data_api_p, 0 , -1);
			$data_graph = "&chd=t:".$data_api_p."|".$data_api_n."|".$data_api_g;

                        $cal_legende = ceil($nb_key/10);
                        $j = 0;
                        // Traitement de la legends
                        foreach ( $legende as $legends_pie ) {
                                $legends_pie = str_replace(" ", "+", $legends_pie);
                                $legends_pie = no_accents($legends_pie);

                                if ( $nb_key <= 10 ) $legends_api .= "|".$legends_pie;
                                else {
                                        if ( !$j ) { $legends_api .= "|".$legends_pie; $j++; }
                                        else if ( $j < $cal_legende ) { $legends_api .= "|"; $j++; }
                                        else  { $legends_api .= "|"; $j=0; }
                                }
                        }
			$legends_api = "&chxl=0:".$legends_api;

                        $titre = no_accents(_GRAPH . " : " . _TITREGRAPH3);
                        $titre = str_replace(" ", "+", $titre);
                        $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

			$p_legende = no_accents(_LOST."|"._DRAW."|"._WIN);
			$p_legende = "&chdl=".$p_legende;

			$taille_col = floor(290/$nb_key);

			$link_graph = "http://chart.apis.google.com/chart?chs=500x400&cht=bvs&chbh=".$taille_col."".$data_graph."&chco=FF0000,76A4FB,80C65A&chxt=x,y&chxr=1,0,".$data_max."&chg=".$multiple.",100".$legends_api."".$titre."".$p_legende;
	                $ret = array(graph => $link_graph, data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph3";
                        $file_data = $repertoire."/graph3_data.txt";
                        $file_settings_tpl = $repertoire."/graph3_settings.tpl";
                        $file_settings = $repertoire."/graph3_settings.xml";

			if (is_writable($repertoire)) {
				$nb_key = count ( $legende );
				$cal_legende = ceil($nb_key/10);
				$j = 0;

				foreach ( $legende as $key=>$val ) {
					if ( $nb_key <= 10 ) $contenu .= no_accents($val).";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n";
					else {
						if ( !$j ) { $contenu .= no_accents($val).";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j++; }
						else if ( $j < $cal_legende ) { $contenu .= ";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j++; }
						else { $contenu .= ";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j=0; }
					}
				}

                                if ( $f = fopen ($file_data, 'w') ) {
                                        fwrite ($f, $contenu);
                                        fclose ($f);
                                } else echo _FDATA_NOT_WRITABLE;

				if ( copy($file_settings_tpl, $file_settings) ) {
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					$contenu .= "<labels>\n";
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH3) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $sel_game != "no" ) { 
						$contenu .= "<label>\n<x></x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";
						if ( $subtitle ) {
							$contenu .= "<label>\n<x></x>\n<y>380</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
						}
					} else {
						if ( $subtitle ) {
							$contenu .= "<label>\n<x></x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";			
						}
					}

					$contenu .= "</labels>\n";
					$contenu .= "<graphs>\n";
					$contenu .= "<graph gid=\"0\">\n";
					$contenu .= "<title>".no_accents(_LOST)."</title>\n";
					$contenu .= "<gradient_fill_colors>#FFFFFF, #FF0000</gradient_fill_colors>\n";
					$contenu .= "<color>#FF0000</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "<graph gid=\"1\">\n";
					$contenu .= "<title>".no_accents(_DRAW)."</title>\n";
					$contenu .= "<gradient_fill_colors>#FFFFFF, #76A4FB</gradient_fill_colors>\n";
					$contenu .= "<color>#76A4FB</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "<graph gid=\"2\">\n";
					$contenu .= "<title>".no_accents(_WIN)."</title>\n";
					$contenu .= "<gradient_fill_colors>#FFFFFF, #80C65A</gradient_fill_colors>\n";
					$contenu .= "<color>#80C65A</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "</graphs>\n";
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);
						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
                return $ret;
	}

	//
	// GRAPH 4
	//
	function matchs_vicnuldef($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		if ( $ws_conf['color_title'] == "" )  $ws_conf['color_title'] = "#000000";
                $data = array();
                $legende = array();
		$legend_color = array();

	        if ( $sel_game != "no" )
        	{
                	$filtre = "AND game='".$sel_game."'";

	                $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
        	        list($sel_nom_game) = mysql_fetch_array($sql);
	        }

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
					
				// Cas des victoires
		                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team > score_adv) AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." " . $filtre);
        		        $nb1 = mysql_num_rows($sql);
				if ( $nb1 > 0 ) {
					if (in_array (_WIN, $legende)) {
						$key = array_search(_WIN, $legende);
						$data[$key] = $data[$key] + $nb1;
					} else {
						$legende[] = _WIN;
						$legend_color[] = "lightgreen";
						$key = array_search(_WIN, $legende);
						$data[$key] = $nb1;
					}
				}

		                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team = score_adv) AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." " . $filtre);
        		        $nb2 = mysql_num_rows($sql);
				if ( $nb2 > 0 ) {
					if (in_array (_DRAW, $legende)) {
						$key = array_search(_DRAW, $legende);
						$data[$key] = $data[$key] + $nb2;
					} else {
						$legende[] = _DRAW;
						$legend_color[] = "lightblue";
						$key = array_search(_DRAW, $legende);
						$data[$key] = $nb2;
					}
				}

		                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team < score_adv) AND date_an=".$annee_en_cours." AND date_mois=".$mois_en_cours." " . $filtre);
        		        $nb3 = mysql_num_rows($sql);
				if ( $nb3 > 0 ) {
					if (in_array (_LOST, $legende)) {
						$key = array_search(_LOST, $legende);
						$data[$key] = $data[$key] + $nb3;
					} else {
						$legende[] = _LOST;
						$legend_color[] = "red";
						$key = array_search(_LOST, $legende);
						$data[$key] = $nb3;
					}
				}

                                $timestamp_start = strtotime("+1 month", $timestamp_start);
                        }

                        $subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);
                } else {
	                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team > score_adv) ".$filtre);
        	        $nb1 = mysql_num_rows($sql);
                	if ( $nb1 > 0 ) {
                        	$data[] = $nb1;
	                        $legende[] = _WIN;
        	                $legend_color[] = "lightgreen";
                	}

	                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team = score_adv) ".$filtre);
        	        $nb2 = mysql_num_rows($sql);
                	if ( $nb2 > 0 ) {
                        	$data[] = $nb2;
	                        $legende[] = _DRAW;
        	                $legend_color[] = "lightblue";
                	}

	                $sql = mysql_query("SELECT warid FROM " . WARS_TABLE . " WHERE etat=1 AND (score_team < score_adv) ".$filtre);
        	        $nb3 = mysql_num_rows($sql);
                	if ( $nb3 > 0 ) {
                        	$data[] = $nb3;
	                        $legende[] = _LOST;
        	                $legend_color[] = "red";
	                }
		}

		if ($data) {
			if ( $ws_conf['graph_mode'] == "jpgraph" ) {
		        	// Create the Pie Graph.
       				$graph = new PieGraph(500,400,"auto");
	        		$graph->SetShadow();
		       		$graph->SetFrame(false);

			        // Mets le graph en transparent
	        		$graph->img->setTransparent("#FFFFFF");

		        	// Set A title for the plot
			        $graph->title->Set(_GRAPH . " : " . _TITREGRAPH4);
		        	$graph->title->SetColor($ws_conf['color_title']);

			        if ( $sel_game != "no" ) { 
					$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game);  $graph->subtitle->SetColor($ws_conf['color_title']); 
					if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
				} else { 
					if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
				}

		        	$graph->legend->Pos(0.1,0.8);
			        $graph->legend->SetColumns(3);

			        // Create 3D pie plot
			        $p1 = new PiePlot3d($data);
	        		$p1->SetCenter(0.5,0.45);
			        $p1->SetSize(200);
			        $p1->SetLabelPos(0.6);

			        // Display the slice values
		        	$p1->value->SetColor("black");

		        	// Add colored edges to the 3D pie
			        // NOTE: You can't have exploded slices with edges!
			        $p1->SetEdge("navy");
	        		$p1->SetLegends($legende);
			        $p1->SetSliceColors($legend_color);
	
			        $graph->Add($p1);
	        		$graph->Stroke("modules/WarsStats/images/matchs_vicnuldef.png");
				$ret = array(graph => "modules/WarsStats/images/matchs_vicnuldef.png", data => $data, legende => $legende, subtitle => $subtitle);
                        } else if ( $ws_conf['graph_mode'] == "api_google" ) {
                                // Traitement des datas
                                foreach ( $data as $data_pie ) {
                                        $data_api .= $data_pie.",";
                                }
                                $data_api = substr($data_api, 0 , -1);

                                // Traitement de la legends
                                foreach ( $legende as $legends_pie ) {
					$legends_pie = no_accents($legends_pie);
                                        $legends_pie = str_replace(" ", "+", $legends_pie);
                                        $legends_api .= $legends_pie."|";
                                }
                                $legends_api = substr($legends_api, 0 , -1);

                                $titre = no_accents(_GRAPH . " : " . _TITREGRAPH4);
                                $titre = str_replace(" ", "+", $titre);
                                $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

                                $link_graph = "http://chart.apis.google.com/chart?chs=500x300&cht=p&chco=0000ff&chd=t:".$data_api."&chl=".$legends_api."".$titre."&chco=80C65A,76A4FB,FF0000";
                                $ret = array(graph => $link_graph, data => $data, legende => $legende, subtitle => $subtitle);
			} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
				$repertoire = "modules/WarsStats/images/amcharts/graph4";
				$file_data = $repertoire."/graph4_data.txt";
				$file_settings_tpl = $repertoire."/graph4_settings.tpl";
				$file_settings = $repertoire."/graph4_settings.xml";
			
				if (is_writable($repertoire)) {
					// Traitement du fichier de data
					if ( $legende[0] ) $contenu = no_accents($legende[0]).";".$data[0].";;#80C65A\n";
					if ( $legende[1] ) $contenu .= no_accents($legende[1]).";".$data[1].";true;#76A4FB\n";
					if ( $legende[2] ) $contenu .= no_accents($legende[2]).";".$data[2].";true;#FF0000\n";

					if ( $f = fopen ($file_data, 'w') ) {
						fwrite ($f, $contenu);
						fclose ($f);
					} else echo _FDATA_NOT_WRITABLE;

					// Traitement des settings
					if ( copy($file_settings_tpl, $file_settings) ) {
						// Couleur texte
						$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
						// Labels
						$contenu .= "<labels>\n";
						// Titre
						$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH4) . "</b>]]>\n</text>\n";
						$contenu .= "</label>\n";

						if ( $sel_game != "no" ) { 
							$contenu .= "<label>\n<x>45</x>\n<y>350</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
							if ( $subtitle ) {
								$contenu .= "<label>\n<x>45</x>\n<y>360</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
								$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
							 	$contenu .= "</label>\n";
							}
						} else {
							if ( $subtitle ) {
								$contenu .= "<label>\n<x>45</x>\n<y>350</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
								$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
							 	$contenu .= "</label>\n";			
							}
						}

						// Fin Labels
						$contenu .= "</labels>\n";
						// Fin
						$contenu .= "</settings>\n";
	
						if ( $f = fopen ($file_settings, 'a+') ) {
							fwrite ($f, $contenu);
							fclose ($f);

							$ret = array(graph_data => $file_data, graph_settings => $file_settings, data => $data, legende => $legende, subtitle => $subtitle);
						} else echo _FSET_NOT_WRITE;
					} else echo _FSET_NOT_COPY;
				} else echo _REP_NOT_WRITABLE;
			}
		} else {
                       	echo "<br /><div style=\"text-align: center; color: " . $ws_conf['color_title'] . ";\"><big><b>" . _TITREGRAPH4 . "</b></big></div>\n"
	                . "<div style=\"text-align: center; color: " . $ws_conf['color_title'] . "; font-size: 10px;\">" . _FILTRE . " : " . $sel_nom_game . "</div>\n"
        	        . "<br /><div style=\"text-align: center;\">" . _NODATA . "</div><br />\n";
		}
		return $ret;
	}	

	//
	// GRAPH 5
	//
	function matchs_daysofweek($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		$data = array(0,0,0,0,0,0,0);
		$legende = array(_SUNDAY, _MONDAY, _TUESDAY, _WENESDAY, _THRUSDAY, _FRIDAY, _SATURDAY);

                if ( $sel_game != "no" )
                {
                        $filtre = "AND game='".$sel_game."'";

                        $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
                        list($sel_nom_game) = mysql_fetch_array($sql);
                }

		if ($sel_date_start AND $sel_date_end) {
			$sel_date_start_bck = $sel_date_start;
			while($sel_date_start <= $sel_date_end) {
				$mois_en_cours = strftime("%m",$sel_date_start);
				$annee_en_cours = strftime("%Y",$sel_date_start);
				
			 	$sql = mysql_query("SELECT date_an, date_jour, date_mois FROM " . WARS_TABLE . " WHERE etat = 1 AND date_an='".$annee_en_cours."' AND date_mois='".$mois_en_cours."' " .$filtre);
				while ( list( $date_an, $date_jour, $date_mois ) = mysql_fetch_array($sql) ) {
					$timestamp = mktime(0,0,0,$date_mois,$date_jour,$date_an);
					$data[date("w", $timestamp)]++;
				}

				$sel_date_start = strtotime("+1 month", $sel_date_start);
			}
                        $subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start_bck) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);		
		} else {
			$sql = mysql_query("SELECT date_an, date_jour, date_mois FROM " . WARS_TABLE . " WHERE etat = 1 " .$filtre);
			while ( list( $date_an, $date_jour, $date_mois ) = mysql_fetch_array($sql) ) {
				$timestamp = mktime(0,0,0,$date_mois,$date_jour,$date_an);
				$data[date("w", $timestamp)]++;
			}
		}

		if ( $ws_conf['graph_mode'] == "jpgraph" ) {
	                $graph = new Graph(500,400,"auto");
        	        $graph->SetScale("textlin");
                	$graph->SetFrame(false);
	                $graph->SetBox();
        	        $graph->xgrid->Show();

			$graph->img->setTransparent("#FFFFFF");

	                $graph->title->Set(_GRAPH . " : " . _TITREGRAPH5);
        	        $graph->title->SetColor($ws_conf['color_title']);

			        if ( $sel_game != "no" ) { 
					$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game);  $graph->subtitle->SetColor($ws_conf['color_title']); 
					if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
				} else { 
					if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
				}

	                $graph->img->SetMargin(40,40,40,60);
        	        $graph->SetMarginColor('white');

			$bplot = new BarPlot($data);
			$graph->Add($bplot);

        	        $graph->yaxis->title->Set(_LEGENDGRAPH);
                	$graph->ygrid->SetLineStyle('dashed');
	                $graph->ygrid->SetFill(true,'#DDDDDD@0.5','#BBBBBB@0.5');
        	        $graph->ygrid->SetColor('gray');

                	$graph->xaxis->SetTickLabels($legende);
	                $graph->xaxis->SetLabelAngle(90);
        	        $graph->xgrid->Show();
                	$graph->xgrid->SetLineStyle('dashed');
	                $graph->xgrid->SetColor('gray');

			$graph->Stroke("modules/WarsStats/images/matchs_daysofweek.png");

			$ret = array(graph => "modules/WarsStats/images/matchs_daysofweek.png", data => $data, legende => $legende, subtitle=> $subtitle);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
                        // Traitement des datas
                        foreach ( $data as $data_tmp ) {
				if ( $data_tmp > $data_max ) $data_max = $data_tmp;
                        }
			$multiple = 100 / $data_max;

                        foreach ( $data as $data_tmp ) {
                                $data_tmp = $data_tmp * $multiple;
                                $data_api .= $data_tmp.",";
                        }       
                        $data_api = substr($data_api, 0 , -1);
			$data_graph = "&chd=t:".$data_api;

			foreach ( $legende as $legends_tmp ) {
                                $legends_tmp = str_replace(" ", "+", $legends_tmp);
                                $legends_tmp = no_accents($legends_tmp);
				$legends_api .= "|".$legends_tmp;
			}
			$legends_api = "&chxl=0:".$legends_api;

                        $titre = no_accents(_GRAPH . " : " . _TITREGRAPH5);
                        $titre = str_replace(" ", "+", $titre);
                        $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

			$taille_x = 100/7;
			$taille_col = ( $multiple / 100 );
			$link_graph = "http://chart.apis.google.com/chart?chs=500x400&cht=bvs&chbh=62".$data_graph."&chco=76A4FB&chxt=x,y&chxr=1,0,".$data_max."&chg=".$taille_x.",100".$legends_api."".$titre;
			$ret = array(graph => $link_graph, data => $data, legende => $legende, subtitle=> $subtitle);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph5";
                        $file_data = $repertoire."/graph5_data.txt";
                        $file_settings_tpl = $repertoire."/graph5_settings.tpl";
                        $file_settings = $repertoire."/graph5_settings.xml";

			if (is_writable($repertoire)) {
				foreach ( $legende as $key=>$val ) {
					$contenu .= no_accents($val).";".$data[$key]."\n";
				}

                                if ( $f = fopen ($file_data, 'w') ) {
                                        fwrite ($f, $contenu);
                                        fclose ($f);
                                } else echo _FDATA_NOT_WRITABLE;

				if ( copy($file_settings_tpl, $file_settings) ) {
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					$contenu .= "<labels>\n";
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH5) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $sel_game != "no" ) { 
						$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>380</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
						}
					} else {
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";			
						}
					}

					$contenu .= "</labels>\n";
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);
						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data => $data, legende => $legende, subtitle => $subtitle);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
		return $ret;
	}

	//
	// GRAPH 6
	//
	function matchs_hours($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		$data = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
		$legende = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23);
		$tag_heure = array("h", "H");

                if ( $sel_game != "no" )
                {
                        $filtre = "AND game='".$sel_game."'";

                        $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
                        list($sel_nom_game) = mysql_fetch_array($sql);
                }

		if ($sel_date_start AND $sel_date_end) {
			$sel_date_start_bck = $sel_date_start;
			while($sel_date_start <= $sel_date_end) {
				$mois_en_cours = strftime("%m",$sel_date_start);
				$annee_en_cours = strftime("%Y",$sel_date_start);
				
			 	$sql = mysql_query("SELECT heure FROM " . WARS_TABLE . " WHERE etat = 1 AND date_an='".$annee_en_cours."' AND date_mois='".$mois_en_cours."' " .$filtre);
				while ( list( $heure ) = mysql_fetch_array($sql) ) {
					$heure = str_replace($tag_heure, ":", $heure);
					$hour = explode(":", $heure);
					$hour[0] = intval($hour[0]);
					$data[$hour[0]]++;
				}

				$sel_date_start = strtotime("+1 month", $sel_date_start);
			}
                        $subtitle = _FROM . " " . strftime("%B %Y", $sel_date_start_bck) . " " . _TO . " " . strftime("%B %Y", $sel_date_end);		
		} else {
			$sql = mysql_query("SELECT heure FROM " . WARS_TABLE . " WHERE etat = 1 " .$filtre);
			while ( list( $heure ) = mysql_fetch_array($sql) ) {
				$heure = str_replace($tag_heure, ":", $heure);
				$hour = explode(":", $heure);
				$hour[0] = intval($hour[0]);
				$data[$hour[0]]++;
			}
		}

                if ( $ws_conf['graph_mode'] == "jpgraph" ) {
			$graph = new Graph(500,400,"auto");
	                $graph->SetScale("textlin");
        	        $graph->SetFrame(false);
                	$graph->SetBox();
	                $graph->xgrid->Show();

			$graph->img->setTransparent("#FFFFFF");

                	$graph->title->Set(_GRAPH . " : " . _TITREGRAPH6);
	                $graph->title->SetColor($ws_conf['color_title']);

		        if ( $sel_game != "no" ) { 
				$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game);  $graph->subtitle->SetColor($ws_conf['color_title']); 
				if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
			} else { 
				if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
			}

	                $graph->img->SetMargin(40,40,40,60);
        	        $graph->SetMarginColor('white');

			$bplot = new BarPlot($data);
			$graph->Add($bplot);

        	        $graph->yaxis->title->Set(_LEGENDGRAPH);
                	$graph->ygrid->SetLineStyle('dashed');
	                $graph->ygrid->SetFill(true,'#DDDDDD@0.5','#BBBBBB@0.5');
        	        $graph->ygrid->SetColor('gray');

                	$graph->xaxis->SetTickLabels($legende);
	                $graph->xgrid->Show();
        	        $graph->xgrid->SetLineStyle('dashed');
                	$graph->xgrid->SetColor('gray');

			$graph->Stroke("modules/WarsStats/images/matchs_hours.png");

			$ret = array(graph => "modules/WarsStats/images/matchs_hours.png", data => $data, legende => $legende, subtitle=> $subtitle);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
                        // Traitement des datas
                        foreach ( $data as $data_tmp ) {
				if ( $data_tmp > $data_max ) $data_max = $data_tmp;
                        }
			$multiple = 100 / $data_max;

                        foreach ( $data as $data_tmp ) {
                                $data_tmp = $data_tmp * $multiple;
                                $data_api .= $data_tmp.",";
                        }       
                        $data_api = substr($data_api, 0 , -1);
			$data_graph = "&chd=t:".$data_api;

			foreach ( $legende as $legends_tmp ) {
                                $legends_tmp = str_replace(" ", "+", $legends_tmp);
                                $legends_tmp = no_accents($legends_tmp);
				$legends_api .= "|".$legends_tmp;
			}
			$legends_api = "&chxl=0:".$legends_api;

                        $titre = no_accents(_GRAPH . " : " . _TITREGRAPH6);
                        $titre = str_replace(" ", "+", $titre);
                        $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

			$taille_x = 100/12;
			$link_graph = "http://chart.apis.google.com/chart?chs=500x400&cht=bvs&chbh=15".$data_graph."&chco=76A4FB&chxt=x,y&chxr=1,0,".$data_max."&chg=".$taille_x.",100".$legends_api."".$titre;
			$ret = array(graph => $link_graph, data => $data, legende => $legende, subtitle=> $subtitle);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph6";
                        $file_data = $repertoire."/graph6_data.txt";
                        $file_settings_tpl = $repertoire."/graph6_settings.tpl";
                        $file_settings = $repertoire."/graph6_settings.xml";

			if (is_writable($repertoire)) {
				foreach ( $legende as $key=>$val ) {
					$contenu .= no_accents($val).";".$data[$key]."\n";
				}

                                if ( $f = fopen ($file_data, 'w') ) {
                                        fwrite ($f, $contenu);
                                        fclose ($f);
                                } else echo _FDATA_NOT_WRITABLE;

				if ( copy($file_settings_tpl, $file_settings) ) {
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					$contenu .= "<labels>\n";
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH6) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $sel_game != "no" ) { 
						$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>380</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
						}
					} else {
						if ( $subtitle ) {
							$contenu .= "<label>\n<x>25</x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align></align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";			
						}
					}

					$contenu .= "</labels>\n";
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);
						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data => $data, legende => $legende, subtitle => $subtitle);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
		return $ret;
	}

	//
	// GRAPH 7
	//
	function matchs_vicnuldef_an($sel_game, $sel_date_start, $sel_date_end) {
		global $nuked, $ws_conf;

		if ( $ws_conf['color_title'] == "" )  $ws_conf['color_title'] = "#000000";
		$legende_plot = array(_WIN,_DRAW,_LOST);

		if ( $sel_game != "no" ) {
                        $filtre = "AND game='".$sel_game."'";

                        $sql = mysql_query("SELECT name FROM " . GAMES_TABLE . " WHERE id=".$sel_game);
                        list($sel_nom_game) = mysql_fetch_array($sql);		
		}

		$sql = mysql_query("SELECT date_an, SUM(score_team > score_adv) AS vic, SUM(score_team = score_adv) AS nul, SUM(score_team < score_adv) AS def FROM " . WARS_TABLE . " WHERE etat = 1 " . $filtre . " GROUP BY date_an ORDER BY 1 ASC");

		while($row = mysql_fetch_array($sql)) {
			$legende[]=$row['date_an'];
			$data_g[]=$row['vic'];
			$data_n[]=$row['nul'];
			$data_p[]=$row['def'];
		}

		if ( $ws_conf['graph_mode'] == "jpgraph" ) {
			$nb_key = count ( $legende );
			
			for ( $i = 0 ; $i <  $nb_key ; $i++ ) {
				$data_total = $data_g[$i] + $data_n[$i] + $data_p[$i];
				$data_g_jp[] = ($data_g[$i] * 100 ) / $data_total;
				$data_n_jp[] = ($data_n[$i] * 100 ) / $data_total;
				$data_p_jp[] = ($data_p[$i] * 100 ) / $data_total;
			}

		        $graph = new Graph(500,400,"auto");
        		$graph->SetScale("textlin");
	        	$graph->SetFrame(false);
		        $graph->SetBox();
		        $graph->xgrid->Show();

	        	// Mets le graph en transparent
		        $graph->img->setTransparent("#FFFFFF");

			$graph->title->Set(_GRAPH . " : " . _TITREGRAPH7);
			$graph->title->SetColor($ws_conf['color_title']);

		        if ( $sel_game != "no" ) { 
				$graph->subtitle->Set(_FILTRE . ': '.$sel_nom_game); $graph->subtitle->SetColor($ws_conf['color_title']); 
				if ( $subtitle ) { $graph->subsubtitle->Set($subtitle);  $graph->subsubtitle->SetColor($ws_conf['color_title']); }
			} else { 
				if ( $subtitle ) { $graph->subtitle->Set($subtitle);  $graph->subtitle->SetColor($ws_conf['color_title']); }
			}

		        $graph->img->SetMargin(40,40,40,60);
		        $graph->SetMarginColor('white');

	        	// Create the bar plots
		        $b1plot = new BarPlot($data_p_jp);
		        $b1plot->SetFillColor("red");

        		$b2plot = new BarPlot($data_n_jp);
		        $b2plot->SetFillColor("lightblue");

		        $b3plot = new BarPlot($data_g_jp);
        		$b3plot->SetFillColor("lightgreen");

		        $b3plot->SetLegend(_WIN);
        		$b1plot->SetLegend(_LOST);
	        	$b2plot->SetLegend(_DRAW);

	        	// Create the grouped bar plot
		        $gbplot = new AccBarPlot(array($b1plot,$b2plot,$b3plot));

	        	// ...and add it to the graPH
	        	$graph->Add($gbplot);

		        $graph->yaxis->title->Set(_LEGENDGRAPH);
        		$graph->ygrid->SetLineStyle('dashed');
		        $graph->ygrid->SetFill(true,'#DDDDDD@0.5','#BBBBBB@0.5');
        		$graph->ygrid->SetColor('gray');

		        $graph->xaxis->SetTickLabels($legende);
        		$graph->xaxis->SetLabelAngle(90);
	        	$graph->xgrid->Show();
	        	$graph->xgrid->SetLineStyle('dashed');
		        $graph->xgrid->SetColor('gray');

        		$graph->legend->Pos(0.72,0.12);

		        // Display the graph
        	        $graph->Stroke("modules/WarsStats/images/matchs_vicnuldef_an.png");
			$legende_plot = array(_WIN, _DRAW, _LOST);
	                $ret = array(graph => "modules/WarsStats/images/matchs_vicnuldef_an.png", data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
		} else if ( $ws_conf['graph_mode'] == "api_google" ) {
			$nb_key = count ( $legende );
			
			for ( $i = 0 ; $i <  $nb_key ; $i++ ) {
				$data_total = $data_g[$i] + $data_n[$i] + $data_p[$i];
				$data_api_g_tmp[] = ($data_g[$i] * 100 ) / $data_total;
				$data_api_n_tmp[] = ($data_n[$i] * 100 ) / $data_total;
				$data_api_p_tmp[] = ($data_p[$i] * 100 ) / $data_total;
			}

			foreach ( $data_api_g_tmp as $data_tmp ) { $data_api_g .= $data_tmp.","; }
			foreach ( $data_api_n_tmp as $data_tmp ) { $data_api_n .= $data_tmp.","; }
			foreach ( $data_api_p_tmp as $data_tmp ) { $data_api_p .= $data_tmp.","; }

			$data_api_g = substr($data_api_g, 0 , -1);
			$data_api_n = substr($data_api_n, 0 , -1);
			$data_api_p = substr($data_api_p, 0 , -1);

                        $data_graph = "&chd=t:".$data_api_p."|".$data_api_n."|".$data_api_g;

                        $cal_legende = ceil($nb_key/10);
                        $j = 0;
                        // Traitement de la legends
                        foreach ( $legende as $legends_pie ) {
                                $legends_pie = str_replace(" ", "+", $legends_pie);
                                $legends_pie = no_accents($legends_pie);

                                if ( $nb_key <= 10 ) $legends_api .= "|".$legends_pie;
                                else {
                                        if ( !$j ) { $legends_api .= "|".$legends_pie; $j++; }
                                        else if ( $j < $cal_legende ) { $legends_api .= "|"; $j++; }
                                        else  { $legends_api .= "|"; $j=0; }
                                }
                        }
                        $legends_api = "&chxl=0:".$legends_api;

                        $titre = no_accents(_GRAPH . " : " . _TITREGRAPH7);
                        $titre = str_replace(" ", "+", $titre);
                        $titre = "&chtt=".$titre."&chts=".substr($ws_conf['color_title'],1);

                        $p_legende = no_accents(_LOST."|"._DRAW."|"._WIN);
                        $p_legende = "&chdl=".$p_legende;

                        $taille_col = floor(290/$nb_key);
			$link_graph = "http://chart.apis.google.com/chart?chs=500x400&cht=bvs&chbh=".$taille_col."".$data_graph."&chco=FF0000,76A4FB,80C65A&chxt=x,y&chxr=1,0,".$data_max."&chg=".$multiple.",100".$legends_api."".$titre."".$p_legende;
			$ret = array(graph => $link_graph, data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
		} else if ( $ws_conf['graph_mode'] == "amcharts" ) {
			$repertoire = "modules/WarsStats/images/amcharts/graph7";
                        $file_data = $repertoire."/graph7_data.txt";
                        $file_settings_tpl = $repertoire."/graph7_settings.tpl";
                        $file_settings = $repertoire."/graph7_settings.xml";

			if (is_writable($repertoire)) {
				$nb_key = count ( $legende );
				$cal_legende = ceil($nb_key/10);
				$j = 0;

				foreach ( $legende as $key=>$val ) {
					if ( $nb_key <= 10 ) $contenu .= no_accents($val).";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n";
					else {
						if ( !$j ) { $contenu .= no_accents($val).";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j++; }
						else if ( $j < $cal_legende ) { $contenu .= ";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j++; }
						else { $contenu .= ";".$data_p[$key].";".$data_n[$key].";".$data_g[$key]."\n"; $j=0; }
					}
				}

                                if ( $f = fopen ($file_data, 'w') ) {
                                        fwrite ($f, $contenu);
                                        fclose ($f);
                                } else echo _FDATA_NOT_WRITABLE;

				if ( copy($file_settings_tpl, $file_settings) ) {
					$contenu = "<text_color>" . $ws_conf['color_title'] . "</text_color>\n";
					$contenu .= "<labels>\n";
					$contenu .= "<label>\n<x>0</x>\n<y>20</y>\n<rotate>false</rotate>\n<width></width>\n<align>center</align>\n<text_color></text_color>\n<text_size>13</text_size>\n";
					$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_GRAPH . " : " . _TITREGRAPH7) . "</b>]]>\n</text>\n";
					$contenu .= "</label>\n";

					if ( $sel_game != "no" ) { 
						$contenu .= "<label>\n<x></x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
						$contenu .= "<text>\n<![CDATA[<b>" . no_accents(_FILTRE . " : " . $sel_nom_game) . "</b>]]>\n</text>\n";
					 	$contenu .= "</label>\n";
						if ( $subtitle ) {
							$contenu .= "<label>\n<x></x>\n<y>380</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";
						}
					} else {
						if ( $subtitle ) {
							$contenu .= "<label>\n<x></x>\n<y>370</y>\n<rotate>false</rotate>\n<width></width>\n<align>right</align>\n<text_color></text_color>\n<text_size>10</text_size>\n";
							$contenu .= "<text>\n<![CDATA[<b>" . no_accents($subtitle) . "</b>]]>\n</text>\n";
						 	$contenu .= "</label>\n";			
						}
					}

					$contenu .= "</labels>\n";
					$contenu .= "<graphs>\n";
					$contenu .= "<graph gid=\"0\">\n";
					$contenu .= "<title>".no_accents(_LOST)."</title>\n";
					$contenu .= "<color>#FF0000</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "<graph gid=\"1\">\n";
					$contenu .= "<title>".no_accents(_DRAW)."</title>\n";
					$contenu .= "<color>#76A4FB</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "<graph gid=\"2\">\n";
					$contenu .= "<title>".no_accents(_WIN)."</title>\n";
					$contenu .= "<color>#80C65A</color>\n";
					$contenu .= "</graph>\n";
					$contenu .= "</graphs>\n";
					$contenu .= "</settings>\n";

					if ( $f = fopen ($file_settings, 'a+') ) {
						fwrite ($f, $contenu);
						fclose ($f);
						$ret = array(graph_data => $file_data, graph_settings => $file_settings, data1 => $data_g, data2 => $data_n, data3 => $data_p, legende => $legende, subtitle => $subtitle, lplot => $legende_plot);
					} else echo _FSET_NOT_WRITE;
				} else echo _FSET_NOT_COPY;
			} else echo _REP_NOT_WRITABLE;
		}
		return $ret;
	}
}

class tableau{
	function affichage($data, $legende, $titre, $filtre, $width ) {
		global $nuked, $bgcolor1, $bgcolor2, $bgcolor3, $ws_conf;
		if ($data) {
	                $ret = "<div style=\"text-align: center; color: " . $ws_conf['color_title'] . ";\"><big><b>" . _TAB . " : " . $titre . "</b></big></div>\n"
        	        . "<div style=\"text-align: center; color: " . $ws_conf['color_title'] . "; font-size: 10px;\">" . $filtre . "</div><br />\n";

	  		$ret .=	"<center><table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";color: " . $ws_conf['color_title'] . ";\" width=\"" . $width . "\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
			.	"<tr style=\"background: " . $bgcolor3 . ";\">\n"
			. 	"<td style=\"width: 15%;\" align=\"center\"><b>&nbsp;</b></td>\n"
			.	"<td style=\"width: 25%;\" align=\"center\"><b>" . _VALEUR . "</b>\n"
			. 	"<td style=\"width: 60%;\">\n"
			.	"<table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">\n"
			. 	"<tr><td style=\"width: 25%;\">&nbsp;<b>0%</b></td>\n"
			. 	"<td style=\"width: 25%;\"><b>25%</b></td>\n"
			. 	"<td style=\"width: 25%;\"><b>50%</b></td>\n"
			.	"<td style=\"width: 25%;\"><b>75%</b></td>\n"
			. 	"<td style=\"width: 25%;\"><b>100%</b>&nbsp;</td></tr></table></td></tr>\n";
	
			$total = array_sum($data);

			foreach ($legende as $key=>$val) {
				$etat = ($data[$key] * 100) / $total;
				$pourcent = round($etat);

				if (!$i) { $bg = $bgcolor2; $i++; }
				else { $bg = $bgcolor1; $i = 0; }

				$ret .=	"<tr style=\"background: " . $bg . ";\">\n"
				.	"<td style=\"width: 15%;\" align=\"center\"><b>" . $val . "</b></td>\n"
				.	"<td style=\"width: 25%;\" align=\"center\"><b>" . $data[$key] . " ( " . $pourcent . "% )</b></td>\n"
				.	"<td style=\"width: 60%;\">\n";

				$ret .= show_etat($etat);

				$ret .= "</tr>";
			}
			$ret .= "</table></center><br /><br />";
		} else echo "<div style=\"text-align: center;\">" . _NODATA . "</div><br />\n";
		return $ret;
	}

	function aff_3_data( $data1, $data2, $data3, $legende, $titre, $filtre, $bplot, $width ) {
		global $nuked, $bgcolor1, $bgcolor2, $bgcolor3, $ws_conf;
		
		if ( $data1 AND $data2 AND $data3 ) {
	                $ret = "<div style=\"text-align: center; color: " . $ws_conf['color_title'] . ";\"><big><b>" . _TAB . " : " . $titre . "</b></big></div>\n"
                	. "<div style=\"text-align: center; color: " . $ws_conf['color_title'] . "; font-size: 10px;\">" . $filtre . "</div><br />\n";

			$ret .=	"<center><table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";color: " . $ws_conf['color_title'] . ";\" width=\"" . $width . "\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
			.	"<tr style=\"background: " . $bgcolor3 . ";\">\n"
			. 	"<td style=\"width: 15%;\" align=\"center\"><b>&nbsp;</b></td>\n"
			.	"<td style=\"width: 28%;\" align=\"center\"><b>" . $bplot[0] . "</b></td>\n"
			.	"<td style=\"width: 28%;\" align=\"center\"><b>" . $bplot[1] . "</b></td>\n"
			.	"<td style=\"width: 28%;\" align=\"center\"><b>" . $bplot[2] . "</b></td></tr>\n";

        	        foreach ($legende as $key=>$val) {
	                        if (!$i) { $bg = $bgcolor2; $i++; }
                        	else { $bg = $bgcolor1; $i = 0; }

                	        $ret .= "<tr style=\"background: " . $bg . ";\">\n"
        	                .       "<td style=\"width: 15%;\" align=\"center\"><b>" . $val . "</b></td>\n"
	                        .       "<td style=\"width: 28%;\" align=\"center\"><b>" . $data1[$key] . "</b></td>\n"
                        	.       "<td style=\"width: 28%;\" align=\"center\"><b>" . $data2[$key] . "</b></td>\n"
                	        .       "<td style=\"width: 28%;\" align=\"center\"><b>" . $data3[$key] . "</b></td>\n"
        	                .       "</tr>";
	                }
                	$ret .= "</table></center><br /><br />";
		} else echo "<div style=\"text-align: center;\">" . _NODATA . "</div><br />\n";
		return $ret;
	}
}
?> 
