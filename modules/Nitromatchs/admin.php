<?php
// -------------------------------------------------------------------------//
// NitroMatchs Module written by SekYo                                      //
// -------------------------------------------------------------------------//
// Nuked-KlaN - PHP Portal                                                  //
// http://www.nuked-klan.org                                                //
// -------------------------------------------------------------------------//
// This program is free software. you can redistribute it and/or modify     //
// it under the terms of the GNU General Public License as published by     //
// the Free Software Foundation; either version 2 of the License.           //
// -------------------------------------------------------------------------//
/*
Administration du module
*/
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $language, $user, $nuked;
translate("modules/Nitromatchs/lang/" . $language . ".lang.php");

include_once("libs/divers.php");


	

function echo_menu() {
	global $language,$file;

	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/lang/$language.lang.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jqModal.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jqDnR.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/tabs.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/tooltip.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/admin.js\"></script>\n";
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/sync.js\"></script>\n";
	// On passe au javascript le nom du module
	echo "<script type=\"text/javascript\">var ModName = \"$file\"</script>";
	echo_css();
	
	echo "<a href=\"#\" onclick=\"javascript:window.open('modules/$file/help/" . $language . ".html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMIN_TITLE . "</h3></div>\n";
	
	echo "<div id=\"container-5\">
            <ul>
                <li><a href=\"index.php?file=$file&nuked_nude=admin&op=member\">"._ADMIN_MEMBER_TITLE."</a></li>
                <li><a href=\"index.php?file=$file&nuked_nude=admin&op=teams\">"._ADMIN_TEAM_TITLE."</a></li>
		<li><a href=\"index.php?file=$file&nuked_nude=admin&op=nk\">"._ADMIN_NK_TITLE."</a></li>
		<li><a href=\"index.php?file=$file&nuked_nude=admin&op=reinstall\">"._ADMIN_MAINT_TITLE."</a></li>
            </ul>
        </div>";
        
       	echo "<div class='jqmAlert' id='dlg_wait'><div id='ex3b' class='jqmAlertWindow'>
    		<div class='jqmAlertTitle clearfix'><img src='modules/$file/images/waiting.gif' alt='loading' />&nbsp;
    		<span id='span_title'></span>
  		</div>
   		<div id='div_content' class='jqmAlertContent' style='text-align:justify;'>
  		</div>
  		</div>
	     </div>";
 
}

if ( check_admin() == true )
{
	if ( $NM_ONLINE == true )
	{
		switch($op)
		{
			/* On inclue ici les fichiers d'admin pour éviter que NK ferme la session admin a chaque page != admin.php appelée */
			case "member":
				include "admin/member.php";
				break;
			case "members_show":
				include "api/members/show.php";
				break;
			case "members_destroy":
				include "api/members/destroy.php";
				break;
			case "get_languages":
				include "api/get_languages.php";
				break;
			case "get_time_zone":
				include "api/get_time_zone.php";
				break;
			case "members_update":
				include "api/members/update.php";
				break;
				
				
			case "teams":
				include "admin/teams.php";
				break;
			case "teams_mylist":
				include "api/teams/mylist.php";
				break;
			case "teams_show":
				include "api/teams/show.php";
				break;
			case "teams_destroy":
				include "api/teams/destroy.php";
				break;
			case "get_countries":
				include "api/get_countries.php";
				break;
			case "teams_create":
				include "api/teams/create.php";
				break;
			case "teams_update":
				include "api/teams/update.php";
				break;
			
			case "nk":
				include "admin/nk.php";
				break;
			case "reinstall":
				include "admin/reinstall.php";
				break;
			
			default:
				opentable();
				echo_menu();
				closetable();
				break;	
		}
	}
	else
	{
		opentable();
		echo "<div style=\"text-align: center;\"><h3>" . _NITROMATCHS_TITLE . "</h3></div>\n";
		echo "<p>"._NM_OFFLINE." "._NM_OFFLINE_INFOS.".</p>";
		closetable();
	}
}


?>

