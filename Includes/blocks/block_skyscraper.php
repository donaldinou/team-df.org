<?PHP

// -------------------------------------------------------------------------//
// Module X-tra Partner V1.0 pour Nuked-klan 1.7.x et SP4.x                 //
// Par : )V(AGE                                                             //
// http://www.frenchparadise.net - http://frenchparadize.com                //
// -------------------------------------------------------------------------//
// Block Skysrapper du module X-tra Partner V1.0                            //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//

if (eregi("block_skyscraper.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $language;
translate("modules/X-tra_partner/lang/" . $language . ".lang.php");

function affich_block_skyscraper ($blok)
{

global $nuked;

	$sql = mysql_query("SELECT active FROM " . BLOCK_TABLE . " WHERE bid = '" . $blok['bid'] . "'");
	list($active) = mysql_fetch_array($sql);

	$sql_rotate = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'rotate'");
	list($rotate) = mysql_fetch_array($sql_rotate);

	if ($active == 1 || $active == 2) //blocks cotes
	{
		$blok['content'] .= "<table border=\"0\" width=\"100%\">\n";
		$blok['content'] .= "<tr>\n";
		$blok['content'] .= "<td>\n";

		if ($rotate = 1)
		{
			$sql_timer = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'timer'");
			list($timer) = mysql_fetch_array($sql_timer);

			$sql_swidth = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'swidth'");
			list($swidth) = mysql_fetch_array($sql_swidth);

			$sql_sheight = mysql_query("SELECT value FROM " . $nuked['prefix']  . "_xtra_partner_config WHERE name = 'sheigth'");
			list($sheight) = mysql_fetch_array($sql_sheight);

			for($nb=1;$nb<=5;$nb++)
			{
				$sql8 = mysql_query("SELECT id, code, affichage FROM ".$nuked['prefix']."_xtra_partner WHERE categorie = '3' ORDER BY rand() LIMIT 1");
				while(list($id, $code, $affichage) = mysql_fetch_array($sql8))
				{
					$affiche = $affichage + 1;

					if ($nb == 1)
					{
						$id1 = $id;
						$code1 = urlencode($code);
						$carac_code = strlen($code1);

						$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");
					}
					elseif ($nb == 2)
					{
						$id2 = $id;
						$code2 = urlencode($code);

						$carac_code = strlen($code1) + strlen($code2);
						if ($carac_code > 1900)
						{
							$id2 = '';
							$code2 = '';
						}
						else
						{
							$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");
						}
					}
					elseif ($nb == 3)
					{
						$id3 = $id;
						$code3 = urlencode($code);

						$carac_code = strlen($code1) + strlen($code2) + strlen($code3);
						if ($carac_code > 1900)
						{
							$id3 = '';
							$code3 = '';
						}
						else
						{
							$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");
						}
					}
					elseif ($nb == 4)
					{
						$id4 = $id;
						$code4 = urlencode($code);

						$carac_code = strlen($code1) + strlen($code2) + strlen($code3) + strlen($code4);
						if ($carac_code > 1900)
						{
							$id4 = '';
							$code4 = '';
						}
						else
						{
							$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");
						}
					}
					elseif ($nb == 5)
					{
						$id5 = $id;
						$code5 = urlencode($code);

						$carac_code = strlen($code1) + strlen($code2) + strlen($code3) + strlen($code4) + strlen($code5);
						if ($carac_code > 1900)
						{
							$id5 = '';
							$code5 = '';
						}
						else
						{
							$upd = mysql_query("UPDATE " . $nuked['prefix']  . "_xtra_partner SET affichage = " . $affiche . " WHERE id = " . $id . "");
						}
					}
				}
			}
			$blok['content'] .= "<div style=\"text-align: center;\"><iframe src=\"Includes/blocks/FRsky.php?active=" . $active . "&amp;t=" . $timer . "&amp;id1=" . $id1 . "&amp;code1=" . $code1 . "&amp;id2=" . $id2 . "&amp;code2=" . $code2 . "&amp;id3=" . $id3 . "&amp;code3=" . $code3 . "&amp;id4=" . $id4 . "&amp;code4=" . $code4 . "&amp;id5=" . $id5 . "&amp;code5=" . $code5 . "\" name=\"xtra_skyscrapper\" height=\"" . $sheight . "\" width=\"" . $swidth . "\" scrolling=\"no\" frameborder=\"0\" allowtransparency=\"true\"> \n"
				."	" . _XSORRYNAVIGATOR . ".\n"
			."	</iframe></div>\n";
		}
		else
		{
			$timer = 60*60*24; // Un jour en seconde

			$blok['content'] .= "<div style=\"text-align: center;\"><iframe src=\"Includes/blocks/FRsky.php?active=" . $active . "&amp;t=" . $timer . "&amp;id1=" . $id1 . "&amp;code1=" . $code1 . "&amp;id2=" . $id2 . "&amp;code2=" . $code2 . "&amp;id3=" . $id3 . "&amp;code3=" . $code3 . "&amp;id4=" . $id4 . "&amp;code4=" . $code4 . "&amp;id5=" . $id5 . "&amp;code5=" . $code5 . "\" name=\"xtra_skyscrapper\" height=\"" . $sheight . "\" width=\"" . $swidth . "\" scrolling=\"no\" frameborder=\"0\" allowtransparency=\"true\"> \n"
				."	" . _XSORRYNAVIGATOR . ".\n"
			."	</iframe></div>\n";
		}

		$blok['content'] .= " </td>\n";
		$blok['content'] .= "</tr>\n";
		$blok['content'] .= "</table>\n";

	    return $blok;
	}
}

function edit_block_skyscraper ($bid)
{

    global $nuked, $language;

    $sql = mysql_query("SELECT active, position, titre, module, content, type, nivo, page FROM " . BLOCK_TABLE . " WHERE bid = '" . $bid . "'");
    list($active, $position, $titre, $modul, $content, $type, $nivo, $pages) = mysql_fetch_array($sql);
    $titre = stripslashes($titre);
    $titre = htmlentities($titre);

    if ($active == 1) $checked1 = "selected=\"selected\"";
    else if ($active == 2) $checked2 = "selected=\"selected\"";
//	else if ($active == 3) $checked3 = "selected=\"selected\"";
//    else if ($active == 4) $checked4 = "selected=\"selected\"";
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
//    . "<option value=\"3\" " . $checked3 . ">" . _CENTERBLOCK . "</option>\n"
//    . "<option value=\"4\" " . $checked4 . ">" . _FOOTERBLOCK . "</option>\n"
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