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
Page principale
*/
if (!defined("INDEX_CHECK"))
{
    die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
} 

global $language, $user, $nuked, $file;
translate("modules/$file/lang/" . $language . ".lang.php");

include_once("modules/$file/libs/divers.php");
 ?>
	
        
<?php



function echo_menu()
{
	global $language,$tab_prefs,$file;
	
	echo_css();
	echo "<script type=\"text/javascript\" src=\"modules/$file/js/jquery.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/lang/$language.lang.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqModal.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/jqDnR.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/datePicker.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/tabs.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/mypopup.js\"></script>\n"
	."<script type=\"text/javascript\" src=\"modules/$file/js/main.js\"></script>\n";
	// On passe au javascript le nom du module
	echo "<script type=\"text/javascript\">var ModName = \"$file\"</script>";
	

	echo "<script type=\"text/javascript\">
		var tab_selected = '".$tab_prefs['def_tab']."';
		var def_server = '".$tab_prefs['def_server']."';
	</script>";
	
	echo "<div style=\"text-align: center;\"><h3>" . _NITROMATCHS_TITLE . "</h3></div>\n";
	
	echo "<div id='container-5'>
            <ul>
		
                <li><a href=\"index.php?file=$file&nuked_nude=search\">"._SEARCH_TITLE."</a></li>
                <li><a href=\"index.php?file=$file&nuked_nude=gestion\">"._GESTION_TITLE."</a></li>
                <li><a href=\"index.php?file=$file&nuked_nude=msgs\">"._MSGS_TITLE."</a></li>
                <li><a href=\"index.php?file=$file&nuked_nude=news\">"._NEWS_TITLE."</a></li>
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
opentable();

if ( check_level() == true )
{
	if ( $NM_ONLINE == true )
	{
		switch($op)
		{
			default:
				load_prefs();
				echo_menu();
				break;	
		}
	}
	else
	{
		echo "<div style=\"text-align: center;\"><h3>" . _NITROMATCHS_TITLE . "</h3></div>\n";
		echo "<p>"._NM_OFFLINE." "._NM_OFFLINE_INFOS.".</p>";
	}
}
closetable();

?>

