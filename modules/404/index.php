<?php
//-------------------------------------------------------------------------//
//  Nuked-KlaN - PHP Portal                                                //
//  http://www.nuked-klan.org                                              //
//-------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify   //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.         //
//-------------------------------------------------------------------------//

if (!defined("INDEX_CHECK")) 
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
}

global $nuked, $language;
translate("modules/404/lang/" . $language . ".lang.php");

opentable();

echo "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" width=\"90%\" cellspacing=\"1\" cellpadding=\"1\" border=\"0\"><tr>\n"
. "<td><br /><div style=\"text-align: center;\"><big><b>" . $nuked['name'] . "</b></big></div><br />\n"
. _NOEXIST . "<br /><br /><div style=\"text-align: center;\"><a href=\"javascript:history.back()\"><b>"._BACK."</b></a></div></td></tr></table><br />\n";

closetable();

?>
