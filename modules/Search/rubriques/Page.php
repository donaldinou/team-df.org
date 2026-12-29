<?php 
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
if (eregi("Page.php", $_SERVER['PHP_SELF']))
{
    die ("You cannot open this page directly");
} 

global $nuked, $user;

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 

$and = "";


if ($autor != "" && $main != "")
{
    $and .= "";
}
else if ($autor != "")
{
    $and .= " id = 0 ";
}


if ($searchtype == "matchexact" && $main != "")
{
    $and .= "(titre LIKE '%" . $main . "%' OR content LIKE '%" . $main . "%')";
} 
else if ($main != "")
{
    $sep = "";
    $and .= "(";
    for($i = 0; $i < count($search); $i++)
    {
        $and .= $sep . "(titre LIKE '%" . $search[$i] . "%' OR content LIKE '%" . $search[$i] . "%')";
        if ($searchtype == "matchor") $sep = " OR ";
        else $sep = " AND ";
    } 
    $and .= ")";
} 

$req = "SELECT id, titre FROM " . PAGE_TABLE . " WHERE niveau <= '" . $visiteur . "' AND " . $and . " ORDER BY id DESC";
$sql_dl = mysql_query($req);

$nb_dl = mysql_num_rows($sql_dl);

if ($nb_dl > 0)
{
    while (list($dl_id, $dl_titre) = mysql_fetch_array($sql_dl))
    {
        $dl_titre = stripslashes($dl_titre);
        $dl_titre = htmlentities($dl_titre);

        $tab['module'][] = $modname;
        $tab['title'][] = "<b>" . $dl_titre . "</b>";
        $tab['link'][] = "index.php?file=Page&amp;name=" . $dl_titre;
    } 
} 

?>
