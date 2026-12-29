<?php 
// -------------------------------------------------------------------------//
// Module Fiche créé par St3f pour All-Zone.eu     //
// http://www.all-zone.eu                                              //
// Contact: stef@all-zone.eu or donald_duck@team-df.org                     //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

/**
 * @author : Corrected by Donald_Duck of [*DF*] team
 * @version 1.8.2
 * @description : Administration
 * @todo : 
 */

if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $user, $language;
translate("modules/Fiche/lang/" . $language . ".lang.php");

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
function index()
{

global $nuked;
opentable();
$sql = mysql_query("SELECT nb_players, mode, esl_activ, datastodisplay, affine, filter FROM $nuked[prefix]"._fiche_admin." ");
        list($nb_players, $mode, $esl_activ, $datastodisplay, $affine, $filter) = mysql_fetch_array($sql);
		

		if ($mode == "dm")
	{ 
            $checked8 = "checked=\"checked\"";
	}
        else if ($mode == "flags")
	{ 
            $checked9 = "checked=\"checked\"";
	}
        else
	{ 
            $checked8 = "";
            $checked9 = "";
	}
	


        if ($esl_activ == "oui")
	{ 
            $checked10 = "checked=\"checked\"";
	}
        else if ($esl_activ == "non")
	{ 
            $checked11 = "checked=\"checked\"";
	}
        else
	{ 
            $checked10 = "";
            $checked11 = "";
	}
	 echo "<a href=\"#\" onclick=\"javascript:window.open('help/french/fiche.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
    . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	. "<form method=\"post\" action=\"index.php?file=Fiche&amp;page=admin&amp;op=add\" enctype=\"multipart/form-data\" onsubmit=\"return verifchamps();\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"1\" cellpadding=\"2\">\n"
    . "<div style=\"text-align: center;\"><h3>" . _FICHE . "</h3></div>\n<br>"	
           . "<td style=\"width: 30%;\" align=\"left\"><b>" . _NB . "   </b></td><td style=\"width: 70%;\" align=\"left\">"
           . "<select name=\"nb_players\">"
		   . "<option value=\"" . $nb_players . "\" selected=\"selected\">" . $nb_players . "</option>"
               . "<option value=\"6\">6</option>"
               . "<option value=\"7\">7</option>"
               . "<option value=\"8\">8</option>"
               . "<option value=\"9\">9</option>"
               . "<option value=\"10\">10</option>"
               . "<option value=\"11\">11</option>"
               . "<option value=\"12\">12</option>"
               . "<option value=\"13\">13</option>"
               . "<option value=\"14\">14</option>"
               . "<option value=\"15\">15</option>"			
               . "<option value=\"16\">16</option>"
               . "<option value=\"17\">17</option>"
               . "<option value=\"18\">18</option>"
               . "<option value=\"19\">19</option>"
               . "<option value=\"20\">20</option>"					   
          . "</select>"
   . "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _ESLACTIV . " :</b></td><td style=\"width: 70%;\" align=\"left\"><input type=\"radio\" class=\"checkbox\" name=\"esl_activ\" value=\"oui\" " . $checked10 . " /> " . _OUI . " <input type=\"radio\" class=\"checkbox\" name=\"esl_activ\" value=\"non\" " . $checked11 . " /> " . _NON . "</td></tr>\n"
	. "<tr><td style=\"width: 30%;\" align=\"left\"><b> " . _TYPE . " :</b></td><td style=\"width: 70%;\" align=\"left\"><input type=\"radio\" class=\"checkbox\" name=\"mode\" value=\"dm\" " . $checked8 . " /> " . _DEATHMATCH . " <input type=\"radio\" class=\"checkbox\" name=\"mode\" value=\"flags\" " . $checked9 . " /> " . _FLAGS . "</td></tr>\n"
	. "<tr><td colspan=\"2\">&nbsp;</td></tr>";
  
  // NOTA edit by Donald
  $checked_affine = '';
  if ($affine == 'true') {
    $checked_affine = 'checked="checked"';
  }
  
  $datastodisplay = unserialize($datastodisplay);
  if (!empty($datastodisplay) && sizeof($datastodisplay)>0) {
    $datasChecked01 = (in_array('pseudo', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked02 = (in_array('kill', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked03 = (in_array('dead', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked04 = (in_array('ratio', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked05 = (in_array('percent_ratio', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked06 = (in_array('war_win', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked07 = (in_array('war_lost', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked08 = (in_array('war_ratio', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked09 = (in_array('percent_war', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked10 = (in_array('count_war', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked11 = (in_array('flags', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked12 = (in_array('assists', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked13 = (in_array('war_draw', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked14 = (in_array('point', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked15 = (in_array('count_mvp', $datastodisplay)) ? 'checked="checked"' : '';
    $datasChecked16 = (in_array('count_lvp', $datastodisplay)) ? 'checked="checked"' : '';
  }
  else {
    $datasChecked01 = '';
    $datasChecked02 = '';
    $datasChecked03 = '';
    $datasChecked04 = '';
    $datasChecked05 = '';
    $datasChecked06 = '';
    $datasChecked07 = '';
    $datasChecked08 = '';
    $datasChecked09 = '';
    $datasChecked10 = '';
    $datasChecked11 = '';
    $datasChecked12 = '';
    $datasChecked13 = '';
    $datasChecked14 = '';
    $datasChecked15 = '';
    $datasChecked16 = '';
  }
  
  echo '<tr><td colspan="2"><fieldset><legend>'._RANKINGPARAMETER.'</legend>';
    echo  '<table><tr><td valign="top">'._DATASTODISPLAY.'&nbsp;</td>'.
            '<td><input type="checkbox" name="datastodisplay[]" id="datas_pseudo" value="pseudo" '.$datasChecked01.'/><label for="datas_pseudo">'._NICK.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_kill" value="kill" '.$datasChecked02.'/><label for="datas_kill">'._KILL.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_dead" value="dead" '.$datasChecked03.'/><label for="datas_dead">'._DEAD.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_ratio" value="ratio" '.$datasChecked04.'/><label for="datas_ratio">'._RATIO.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_percentratio" value="percent_ratio" '.$datasChecked05.'/><label for="datas_percentratio">'._PERCENTRATIO.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_warwin" value="war_win" '.$datasChecked06.'/><label for="datas_warwin">'._WARWIN.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_warlost" value="war_lost" '.$datasChecked07.'/><label for="datas_warlost">'._WARLOST.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_wardraw" value="war_draw" '.$datasChecked13.'/><label for="datas_wardraw">'._WARDRAW.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_warratio" value="war_ratio" '.$datasChecked08.'/><label for="datas_warratio">'._WARRATIO.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_percentwar" value="percent_war" '.$datasChecked09.'/><label for="datas_percentwar">'._PERCENTWARS.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_countwar" value="count_war" '.$datasChecked10.'/><label for="datas_countwar">'._WAR.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_countmvp" value="count_mvp" '.$datasChecked15.'/><label for="datas_countmvp">'._MVP.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_countlvp" value="count_lvp" '.$datasChecked16.'/><label for="datas_countlvp">'._LVP.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_point" value="point" '.$datasChecked14.'/><label for="datas_point">'._COUNTPOINTS.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_flags" value="flags" '.$datasChecked11.'/><label for="datas_flag">'._FLAGS.'</label><br/>'.
              '<input type="checkbox" name="datastodisplay[]" id="datas_assists" value="assists" '.$datasChecked12.'/><label for="datas_assists">'._ASSISTS.'</label><br/>'.
            '</td></tr>'.
            '<tr><td>'._DEFAULTFILTER.'</td>'.
            '<td>'.
              '<select name="filter">'.
                '<option value="pseudo"';if ($filter == 'pseudo') echo ' selected="selected"'; echo '>'._NICK.'</option>'.
                '<option value="kill"';if ($filter == 'kill') echo ' selected="selected"'; echo '>'._KILL.'</option>'.
                '<option value="dead"';if ($filter == 'dead') echo ' selected="selected"'; echo '>'._DEAD.'</option>'.
                '<option value="ratio"';if ($filter == 'ratio') echo ' selected="selected"'; echo '>'._RATIO.'</option>'.
                '<option value="percent_ratio"';if ($filter == 'percent_ratio') echo ' selected="selected"'; echo '>'._PERCENTRATIO.'</option>'.
                '<option value="war_win"';if ($filter == 'war_win') echo ' selected="selected"'; echo '>'._WARWIN.'</option>'.
                '<option value="war_lost"';if ($filter == 'war_lost') echo ' selected="selected"'; echo '>'._WARLOST.'</option>'.
                '<option value="war_draw"';if ($filter == 'war_draw') echo ' selected="selected"'; echo '>'._WARDRAW.'</option>'.
                '<option value="war_ratio"';if ($filter == 'war_ratio') echo ' selected="selected"'; echo '>'._WARRATIO.'</option>'.
                '<option value="percent_war"';if ($filter == 'percent_war') echo ' selected="selected"'; echo '>'._PERCENTWARS.'</option>'.
                '<option value="count_war"';if ($filter == 'count_war') echo ' selected="selected"'; echo '>'._WAR.'</option>'.
                '<option value="count_mvp"';if ($filter == 'count_mvp') echo ' selected="selected"'; echo '>'._COUNTMVP.'</option>'.
                '<option value="count_lvp"';if ($filter == 'count_lvp') echo ' selected="selected"'; echo '>'._COUNTLVP.'</option>'.
                '<option value="point"';if ($filter == 'point') echo ' selected="selected"'; echo '>'._POINTS.'</option>'.
                '<option value="flags"';if ($filter == 'flags') echo ' selected="selected"'; echo '>'._FLAGS.'</option>'.
                '<option value="assists"';if ($filter == 'assists') echo ' selected="selected"'; echo '>'._ASSISTS.'</option>'.
              '</select>'.
            '</td></tr>'.
            '<tr><td>'._OTHERS.'</td>'.
            '<td><input type="checkbox" name="affine" value="true" id="affine" '.$checked_affine.'/><label for="affine">'._AFFINERATIO.'</label></td></tr>';
  echo '</fieldset></td></tr></table>';
  //
  
  echo "<tr><td colspan=\"2\" align=\"center\"><input type=\"submit\" name=\"Submit\" value=\"" . _MODIF . "\" /></td></tr></table></form>\n";
	
	
	 echo "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />";
     closetable();
	 }

function add($nb_players, $mode, $esl_activ, $datastodisplay, $filter, $affine)
{

global $nuked;

$datastodisplay = serialize($datastodisplay);
if ($affine != 'true') {
  $affine == 'false';
}


$sql1 = mysql_query("SELECT nb_players, mode, esl_activ, datastodisplay, filter, affine FROM $nuked[prefix]"._fiche_admin." ");
        list($old_nb_players, $old_mode, $old_esl_activ, $old_datastodisplay, $old_filter, $old_affine) = mysql_fetch_array($sql1);
	
	
  if($nb_players != $old_nb_players)
  {
    $upd1 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET nb_players = '" . $nb_players . "' ");
  }
  if($mode != $old_mode)
  {
    $upd2 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET mode = '" . $mode . "' ");
  }
  if($esl_activ != $old_esl_activ)
  {
    $upd3 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET esl_activ = '" . $esl_activ . "' ");
  }
  if($datastodisplay != $old_datastodisplay) {
    $upd4 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET datastodisplay = '" . $datastodisplay . "' ");
  }
  if($filter != $old_filter) {
    $upd5 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET filter = '" . $filter . "' ");
  }
  if($affine != $old_affine) {
    $upd6 = mysql_query("UPDATE $nuked[prefix]"._fiche_admin." SET affine = '" . $affine . "' ");
  }	

			redirect("index.php?file=Fiche&page=admin", 0);
}

switch ($op)
    {
        case "index":
            index();
            break;

        case "add":
            add($nb_players, $mode, $esl_activ, $datastodisplay, $filter, $affine);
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
