<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $user, $language;
translate("modules/Admin/lang/" . $language . ".lang.php");

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 

if ($visiteur == 9)
{
    function main()
    {
        opentable();

        echo "<br /><br /><div style=\"text-align: center;\"><h3>" . _ADMINMYSQL . "</h3></div>\n"
	. "<form method=\"post\" action=\"index.php?file=Admin&amp;page=mysql&amp;op=upgrade_db\" enctype=\"multipart/form-data\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"1\" cellpadding=\"2\" border=\"0\">\n"
	. "<tr><td><b>" . _EXECUTESQL . "</b><br /><textarea cols=\"65\" rows=\"15\" name=\"upgrade\"></textarea></td></tr>\n"
	. "<tr><td><b>" . _MYSQLFILE . "</b><br /><input type=\"file\" name=\"fichier_sql\" size=\"50\" /></td></tr>\n"
	. "<tr><td align=\"center\"><input type=\"submit\" value=\"" . _SEND . "\" /></td></tr>\n"
	. "<tr><td>&nbsp;</td></tr>\n"
	. "<tr><td align=\"center\"><b>" . _DATABASE . " :</b> <select onchange=\"if (this.selectedIndex != 0) document.location = this.options[this.selectedIndex].value;\">\n"
	. "<option value=\"0\">" . _ACTION . "</option>\n"
	. "<option value=\"index.php?file=Admin&amp;nuked_nude=mysql&amp;op=save_db\">" . _SAVEDB . "</option>\n"
	. "<option value=\"index.php?file=Admin&amp;page=mysql&amp;op=optimise\">" . _OPTIMIZEDB . "</option>\n"
	. "</select></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div></form><br />";

        closetable();
    } 

    function save_db()
    {
        global $global;

        require("modules/Admin/class/iam_backup.php");

        $host = $global['db_host'];
        $base = $global['db_name'];
        $login = $global['db_user'];
        $password = $global['db_pass'];

        $backup = new iam_backup($host, $base, $login, $password, false, true, false);
        $backup->perform_backup();
    } 

    function optimise()
    {
        global $nuked, $global, $bgcolor1, $bgcolor2, $bgcolor3;

        /**
        */
        /* Optimize your database                                                      */
        /*                                                                             */
        /* Copyright (c) 2001 by Xavier JULIE (webmaster@securite-internet.org         */
        /* http://www.securite-internet.org                                            */
        /* Adapted and modified for nuked-klan By Specops (specops57@hotmail.com)      */
        /* And MaStErPsX (masterpsx@numericable.fr) 				       */
        /* 									       */
        /**
        */

        opentable();

        echo "<br /><br /><div style=\"text-align: center;\"><h3>" . _ADMINMYSQL . "</h3></div>\n"
	. "<div style=\"text-align: center;\"><br />" . _OPTIMIZEDATABASE . " : <b>" . $global['db_name'] . "</b></div>\n"
	. "<br /><table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _TABLE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _SIZE . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _STATUT . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _SPACESAVED . "</b></td></tr>\n";

        $db_clean = $global[db_name];
        $tot_data = 0;
        $tot_idx = 0;
        $tot_all = 0;
        $local_query = "SHOW TABLE STATUS FROM " . $global['db_name'];
        $result = mysql_query($local_query);
        if (mysql_num_rows($result))
        {
            while ($row = mysql_fetch_array($result))
            {
                $tot_data = $row['Data_length'];
                $tot_idx = $row['Index_length'];
                $total = $tot_data + $tot_idx;
                $total = $total / 1024 ;
                $total = round ($total, 3);
                $gain = $row['Data_free'];
                $gain = $gain / 1024 ;
                $total_gain += $gain;
                $gain = round ($gain, 3);
                $local_query = "OPTIMIZE TABLE " . $row[0];
                $resultat = mysql_query($local_query);

                if ($j == 0)
                {
                    $bg = $bgcolor2;
                    $j++;
                } 
                else
                {
                    $bg = $bgcolor1;
                    $j = 0;
                } 

                if ($gain == 0) $statut = _NOOPTIMIZE;
		else $statut = "<b>" . _OPTIMIZE . "</b>";
	
		echo "<tr style=\"background: " . $bg . ";\">\n"
		. "<td style=\"width: 35%;\">" . $row[0] . "</td>\n"
		. "<td style=\"width: 20%;\" align=\"center\">" . $total . " Kb</td>\n"
		. "<td style=\"width: 25%;\" align=\"center\">" . $statut . "</td>\n"
		. "<td style=\"width: 20%;\" align=\"center\">" . $gain . " Kb</td></tr>\n"; 
            } 
        } 
        echo "</table><br />";

        $total_gain = round ($total_gain, 3);

        echo "<div style=\"text-align: center;\"><br /><b>" . _TOTAL . "</b> : " . $total_gain . " Kb</div>\n"
    	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Admin&amp;page=mysql\"><b>" . _BACK . "</b></a> ]</div><br />\n";

        closetable();
    } 

    function upgrade_db($upgrade)
    {
	$run = @get_magic_quotes_runtime();
	@set_magic_quotes_runtime(0);
	if (isset($_FILES['fichier_sql']) && $_FILES['fichier_sql']['tmp_name'] != "") $query = trim(@fread(@fopen($_FILES['fichier_sql']['tmp_name'], 'r'), $_FILES['fichier_sql']['size']));
	else $query = $upgrade;
	@set_magic_quotes_runtime($run);

	$pieces = split_sql($query);

	for ($i=0; $i<count($pieces); $i++) 
	{
	    if(!empty($pieces[$i]) && $pieces[$i] != "#") @mysql_query($pieces[$i]);
	}

        opentable();
        echo "<br /><br /><div style=\"text-align: center;\">" . _SQLSEND . "</div><br /><br />";
        closetable();
        redirect("index.php?file=Admin&page=mysql", 2);
    } 

    function split_sql($sql) 
    {
        $sql = trim($sql);
        $sql = ereg_replace("\n#[^\n]*\n", "", $sql);

        $buffer = array();
        $ret = array();
        $in_string = false;

        for ($i = 0; $i < strlen($sql) - 1; $i++) 
        { 
	    if ($in_string) 
	    {
	        if (($sql[$i] == $in_string) && ($buffer[1] != "\\")) $in_string = false; 
	    } 
	    else 
	    { 
	        if ( $sql[$i] == ";" )
	        { 
		    $ret[] = substr($sql, 0, $i); 
		    $sql = substr($sql, $i + 1); 
		    $i = 0; 
	        }

	        if (($sql[$i] == "\"" || $sql[$i] == "'") && (!isset($buffer[1]) || $buffer[1] != "\\" )) $in_string = $sql[$i]; 
	    } 

	    $buffer[1] = $sql[$i];
        }

        if (!empty($sql)) $ret[] = $sql;
        return($ret); 
    }

    switch ($op)
    {
        case "save_db":
            save_db();
            break;

        case "optimise":
            optimise();
            break;

        case "upgrade_db":
            upgrade_db($upgrade);
            break;

        default:
            main();
            break;
    } 

} 
else if ($visiteur > 1)
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 
else
{
    opentable();
    echo "<br /><br /><div style=\"text-align: center;\">" . _ZONEADMIN . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
    closetable();
} 

?>