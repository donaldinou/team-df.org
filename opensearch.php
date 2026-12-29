<?php
//-------------------------------------------------------------------------//
//  Nuked-KlaN - PHP Portal                                                //
//  http://www.nuked-klan.org                                              //
//-------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify   //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.         //
//-------------------------------------------------------------------------//

include("./nuked.php");
include ("./Includes/constants.php");

$sitename = @html_entity_decode($nuked['name']);
$sitedesc = @html_entity_decode($nuked['slogan']);
$sitename = eregi_replace("&amp;", "&", $sitename);
$sitedesc = eregi_replace("&amp;", "&", $sitedesc);
$sitename = htmlspecialchars($sitename);
$sitedesc = htmlspecialchars($sitedesc);

header("Content-Type: text/xml");
echo'<?xml version="1.0"?>'
.'<OpenSearchDescription xmlns="http://a9.com/-/spec/opensearch/1.1/">'
.'<ShortName>' . $sitename . '</ShortName>'
.'<Description>' . $sitedesc . '</Description>'
.'<Image height="16" width="16" type="image/x-icon">' . $nuked['url'] . '/favicon.ico</Image>'
.'<Url type="text/html" method="get" template="' . $nuked['url'] . '/index.php?file=Search&amp;op=mod_search&amp;main={searchTerms}"/>'
.'</OpenSearchDescription>';

?>