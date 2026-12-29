<?php
//------------------------------------------------------------------------------------------//
// Module Intro                                                                                           //
//  powered by Makia                                                                                  //
//  http://www.team-ami.com                                                                       //
//  for http://www.nuked-klan.org                                                              //
//-----------------------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify    //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.             //
//----------------------------------------------------------------------------------------//

include("nuked.php");
global $nuked,$language;


$theme = trim($theme);

$sql=mysql_query("SELECT intro FROM $nuked[prefix]". _intro ." WHERE theme='". $theme ."' ORDER BY id");
$count=mysql_num_rows($sql);
  if($count!=0)
    {
     list($intro) = mysql_fetch_row($sql);
     $intro=stripslashes($intro);
      echo" ". $intro ."\n";
     
	} 
	     
  else
    {
	 $sql=mysql_query("SELECT intro FROM $nuked[prefix]". _intro ." WHERE titre='defaut' ORDER BY id");
	 list($intro)= mysql_fetch_row($sql);
	 $intro=stripslashes($intro);
      echo" ". $intro ."\n";
    }

?>