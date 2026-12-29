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

if (!defined("INDEX_CHECK")) {
         die ("You cannot open this page directly");
     }

global $nuked, $user, $language;
include("modules/Intro/lang/". $language .".lang.php");

$ModName = basename( dirname( __FILE__ ) );
if ($user[1]>=admin_mod($ModName)){

opentable();


function main()
{
global $nuked, $language, $bgcolor3, $bgcolor2, $bgcolor1; 
echo"
 	 <script language=\"javascript\">
	 function test(titre,id)
	 {
	 if (confirm('". _DELINTRO ." '+titre+' ! ". _CONFIRM ."'))
	 {document.location.href = 'index.php?file=Intro&page=admin&op=del_intro&id='+id;}
	 }
	 </script>";
	
echo"
      <div><H3>". _ADMININTRO ."</h3></div>
	  <div>
	  <b>[ <a href=\"index.php?file=Intro&amp;page=admin&amp;op=add_intro\">". _ADDINTRO ."</a> ]</b></div><br />
	  <table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\"
	  width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td align=\"center\"><b>". _NOMTHEME ."</b></td>\n"
	. "<td align=\"center\"><b>". _INTRO ."</b></td>\n"
	. "<td align=\"center\"><b>". _EDIT ."</b></td>\n"
	. "<td align=\"center\"><b>"._DEL."</b></td></tr>\n";
	
$sql=mysql_query("SELECT id, theme, titre FROM $nuked[prefix]". _intro ."");
while (list($id,$theme,$titre) = mysql_fetch_row($sql)) {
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
echo"
	   <tr style=\"background: " . $bg . ";\">\n" 
	. "<td align=\"center\" ><b>". $theme ."</b></td>\n"
	. "<td align=\"center\" ><b>". $titre ."</b></td>\n"
	. "<td align=\"center\" ><b>\n"
	. "<a href=\"index.php?file=Intro&amp;page=admin&amp;op=edit_intro&amp;id=". $id ."\"
	   style=\"text-decoration:none\" title=\"". _EDITTHISINTRO ."\">\n"
	. "<img src=\"images/edit.gif\" border=\"0\"></a></b></td>\n"
	. "<td align=\"center\">\n"
	. "<a href=\"javascript:test('". $theme ."','". $id ."');\" style=\"text-decoration:none\"
     	title=\"". _DELTHISINTRO ."\">\n"
	. "<img src=\"images/del.gif\" border=\"0\"></a></td></tr>\n";
}

echo"	</table><br /><div><a href=\"index.php?file=Admin\">[<b>". _BACK ."</b>]</a></div><br />\n";

}

function theme()
{
global $nuked;
$dossier = opendir('themes');
while ($file = readdir($dossier))
{
 if ($file != '.' && $file != '..' && $file != 'CVS' && !ereg("[.]",$file)){
 if ($file== $theme){$checked="selected";}
 else{$checked="";}
   echo"<option value=\"". $file ."\">". $file ."</option>";
  }
}
 closedir($dossier);
}


function add_intro()
{
global $nuked, $language, $bgcolor3; 

echo"
       <br /><br /><table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\"><tr>\n" 
	. "<form method=\"post\" action=\"index.php?file=Intro&amp;page=admin&amp;op=do_add\">\n"
	. "<input type=\"hidden\" name=\"file\" value=\"Intro\">\n"
	. "<input type=\"hidden\" name=\"page\" value=\"admin\">\n"
	. "<td align=\"center\"><b>". _THEME ."</b><select name=\"theme\">\n";
	
	theme();

echo"
       </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>". _TITRE ." </b>\n"
    . "<input type=\"text\" name=\"titre\" size=\"15\" ></td>\n"
	. "</tr><tr><td align=\"center\"><b>". _CODEINTRO ."</b><br />\n"
	. "<textarea name=\"intro\" cols=\"80\" rows=\"20\"></textarea></td>\n"
	. "</tr></table>\n";
echo"
      
	   <div><br />\n"
	. "<input type=\"hidden\" name=\"op\" value=\"do_add\">\n"
	. "<input type=\"submit\" name=\"add_intro\" value=\"". _ADDTHISINTRO ."\"></div></form>\n"
	. "<br /><div><a href=\"index.php?file=Intro&amp;page=admin\">[<b>". _BACK ."</b>]</a></div>\n";
}

function do_add($theme,$titre,$intro)
{
global $nuked;
$theme=$_POST['theme'];
$intro=AddSlashes($intro);
$titre=AddSlashes($titre);

$sql=mysql_query("INSERT INTO $nuked[prefix]". _intro ." VALUES ('". $id ."','". $theme ."','". $titre ."','". $intro ."')");
echo"<br /><div>". _INTROADD ."</div><br />\n"; 
redirect("index.php?file=Intro&page=admin",2);
}

function edit_intro($id)
{
global $nuked, $language, $bgcolor3; 
$sql=mysql_query("SELECT theme,titre,intro FROM $nuked[prefix]". _intro ." WHERE id='". $id ."'");
list($theme,$titre,$intro) = mysql_fetch_array($sql);
$intro=stripslashes($intro);
$titre=stripslashes($titre);
echo"
       <br /><br /><table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\"><tr>\n" 
	. "<form method=\"post\" action=\"index.php?file=Intro&amp;page=admin&amp;op=modif_intro\">\n"
	. "<input type=\"hidden\" name=\"file\" value=\"Intro\">\n"
	. "<input type=\"hidden\" name=\"page\" value=\"admin\">\n"
	. "<td align=\"center\"><b>"._THEME."</b><select name=\"theme\">\n";
	  $dossier = opendir('themes');
      while ($file = readdir($dossier))
        {
        if ($file != '.' && $file != '..' && $file != 'CVS' && !ereg("[.]",$file)){
	    if ($file== $theme){$checked="selected";}
	    else{$checked="";}
	    echo"<option value=\"". $file ."\" ". $checked .">" .$file ."</option>\n";
		}
        }
        closedir($dossier);

echo"
       </select>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>". _TITRE ."</b>\n"
    . "<input type=\"text\" name=\"titre\" size=\"15\" value=\"". $titre ."\"></td>\n"
	. "</tr><tr><td align=\"center\"><b>". _CODEINTRO ."</b><br />\n"
	. "<textarea name=\"intro\" cols=\"80\" rows=20\">". $intro ."</textarea></td>\n"
	. "</tr></table>\n";
echo"	
	   <div><br />\n"
	. "<input type=\"hidden\" name=\"id\" value=\"". $id ."\">\n"
	. "<input type=\"hidden\" name=\"op\" value=\"modif_intro\">\n"
	. "<input type=\"submit\" name=\"modif\" value=\"". _MODIFTHISINTRO ."\"></div></form>\n"
	. "<br /><div><a href=\"index.php?file=Intro&amp;page=admin\">[<b>"._BACK."</b>]</a></div>\n";
}

function modif_intro($id,$theme,$titre,$intro)
{
global $nuked;
$theme=$_POST['theme'];
$intro=AddSlashes($intro);
$titre=AddSlashes($titre);
$sql=mysql_query("UPDATE $nuked[prefix]". _intro ." SET theme='". $theme ."', titre='" .$titre ."', intro='". $intro ."' WHERE id ='". $id ."'");
echo"<br /><div>"._INTROMODIF."</div><br />\n";
redirect("index.php?file=Intro&page=admin&op=main_cat",2);
}

function del_intro($id)
{
global $nuked;

$sql=mysql_query("DELETE FROM $nuked[prefix]"._intro." WHERE id='". $id ."'");
echo"<br /><div>"._INTRODELETE."</div><br />\n";
redirect("index.php?file=Intro&page=admin",2);
}
switch($op)
 {
	case "add_intro":
	add_intro();
	break;
	
	case "do_add":
	do_add($theme,$titre,$intro);
	break;
	
	case "edit_intro":
	edit_intro($id);
	break;
	
	case "modif_intro":
	modif_intro($id,$theme,$titre,$intro);
	break;
	
	case "del_intro":
	del_intro($id);
	break;
	
    default:
    main();
	break;
}

closetable();	
	}else if($user[1] > 1){ opentable();echo"<br />". _NOENTRANCE ."<br />";closetable();}
	else{opentable();echo "<br />". _ZONEADMIN ."<br />";closetable();}


	
?>
