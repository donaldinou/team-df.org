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
translate("modules/Sections/lang/" . $language . ".lang.php");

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
    function main()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $p, $orderby;

        $nb_max = 30;

        $sql3 = mysql_query("SELECT artid FROM " . SECTIONS_TABLE);
        $nb_art = mysql_num_rows($sql3);

        if (!$p) $p = 1;
        $start = $p * $nb_max - $nb_max;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_art(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEART . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Sections&page=admin&op=del&art_id='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\">" . _NAVART . "<b> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=add\">" . _ADDART . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n";

        if ($orderby == "date")
        {
            $order_by = "S.artid DESC";
        } 
        else if ($orderby == "name")
        {
            $order_by = "S.title";
        } 
        else if ($orderby == "author")
        {
            $order_by = "S.autor";
        } 
        else if ($orderby == "cat")
        {
            $order_by = "SC.secname, SC.parentid";
        } 
        else
        {
            $order_by = "S.artid DESC";
        } 

        echo "<table width=\"100%\" cellpadding=\"2\" cellspacing=\"0\" border=\"0\">\n"
	. "<tr><td align=\"right\">" . _ORDERBY . " : ";

        if ($orderby == "date" || !$orderby)
        {
            echo "<b>" . _DATE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Sections&amp;page=admin&amp;orderby=date\">" . _DATE . "</a> | ";
        } 

        if ($orderby == "name")
        {
            echo "<b>" . _TITLE . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Sections&amp;page=admin&amp;orderby=name\">" . _TITLE . "</a> | ";
        } 
        
	if ($orderby == "author")
        {
            echo "<b>" . _AUTHOR . "</b> | ";
        } 
        else
        {
            echo "<a href=\"index.php?file=Sections&amp;page=admin&amp;orderby=author\">" . _AUTHOR . "</a> | ";
        } 

        if ($orderby == "cat")
        {
            echo "<b>" . _CAT . "</b>";
        } 
        else
        {
            echo "<a href=\"index.php?file=Sections&amp;page=admin&amp;orderby=cat\">" . _CAT . "</a>";
        } 

        echo "&nbsp;</td></tr></table>\n";

        if ($nb_art > $nb_max)
        {
            echo "<div>";
            $url = "index.php?file=Sections&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_art, $nb_max, $url);
            echo "</div>\n";
        } 

        echo "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _TITLE . "</b></td>\n"
	. "<td style=\"width: 25%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	. "<td style=\"width: 20%;\" align=\"center\"><b>" . _AUTHOR . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT S.artid, S.title, S.autor, S.autor_id, S.secid, S.date, SC.parentid, SC.secname FROM " . SECTIONS_TABLE . " AS S LEFT JOIN " . SECTIONS_CAT_TABLE . " AS SC ON SC.secid = S.secid ORDER BY " . $order_by . " LIMIT " . $start . ", " . $nb_max);
        while (list($art_id, $titre, $autor, $autor_id, $cat, $date, $parentid, $namecat) = mysql_fetch_row($sql))
        {
            $titre = stripslashes($titre);
            $namecat = stripslashes($namecat);

            if ($date) $date = strftime("%x", $date);
		
            if($autor!="")
            {
                $autor = stripslashes($autor);
            }
            else
            {
                $autor = "N/A";
            }

            if ($autor_id != "")
            {
               $sql4 = mysql_query("SELECT pseudo FROM " . USER_TABLE . " WHERE id = '" . $autor_id . "'");
               $test = mysql_num_rows($sql4);
            }

            if ($autor_id != "" && $test > 0)
            {
                list($auteur) = mysql_fetch_array($sql4);
                $auteur = stripslashes($auteur);
            } 
            else
            {
                $auteur = $autor;
            } 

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

            if ($cat == 0)
            {
                $categorie = _NONE;
            } 
            else if ($parentid == 0)
            {
                $categorie = htmlentities($namecat);
            } 
            else
            {
                $sql3 = mysql_query("SELECT secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $parentid . "'");
                list($parentcat) = mysql_fetch_array($sql3);
                $parentcat = stripslashes($parentcat);
                $categorie = $parentcat . "->" . $namecat;
                $categorie = htmlentities($categorie);
            } 

            if (strlen($titre) > 25)
            {
                $title = "<span style=\"cursor: hand\" title=\"" . htmlentities($titre) . "\">" . htmlentities(substr($titre, 0, 25)) . "...</span>";
            } 
            else
            {
                $title = htmlentities($titre);
            } 

            echo "<tr style=\"background: " . $bg . ";\">\n"
            . "<td style=\"width: 25%;\">" . $title . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $categorie . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $date . "</td>\n"
            . "<td style=\"width: 20%;\" align=\"center\">" . $auteur . "</td>\n"
            . "<td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Sections&amp;page=admin&amp;op=edit&amp;art_id=" . $art_id . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\" title=\"" . _EDITTHISART . "\" /></a></td>\n"
            . "<td style=\"width: 10%;\" align=\"center\"><a href=\"javascript:del_art('" . addslashes($titre) . "', '" . $art_id . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISART . "\" /></a></td></tr>\n";
        } 

        if ($nb_art == 0)
        {
            echo "<tr><td colspan=\"6\" align=\"center\">" . _NOARTINDB . "</td></tr>\n";
        }

        echo "</table>\n";

        if ($nb_art > $nb_max)
        {
            echo "<div>";
            $url = "index.php?file=Sections&amp;page=admin&amp;orderby=" . $orderby;
            number($nb_art, $nb_max, $url);
            echo "</div>\n";
        } 

        echo "<br /><div style=\"text-align: center;\">[ <a href=\"index.php?file=Admin\"><b>" . _BACK . "</b></a> ]</div><br />";
    } 

    function add()
    {
        global $language;

        echo"<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function preview(){\n"
	. "\n"	
	. "ns4 = (document.layers) ? true : false;\n"
	. "ie4 = (document.all) ? true : false;\n"
	. "\n"
	. "if(document.getElementById('art_bbcodeoff').checked) {\n"
	. "var bbcodeoff=1;}else{var bbcodeoff=0;}\n"
	. "\n"
	. "if(document.getElementById('art_smileyoff').checked) {\n"
	. "var smileyoff=1;}else{var smileyoff=0;}\n"
	. "\n"
 	. "var texte=document.getElementById('art_texte').value;\n"
	. "texte = texte.replace(/\\\/g,'\\\\\\\');\n"
	. "texte = texte.replace(/\+/g,'_PLUS_');\n"
	. "texte = texte.replace(/script/g,'s\\\cript');\n"
	. "texte = texte.replace(/union/g,'un\\\ion');\n"
	. "texte = texte.replace(/load_file/g,'l\\\oad_file');\n"
	. "texte = texte.replace(/outfile/g,'o\\\utfile');\n"
	. "texte = texte.replace(/document.cookie/g,'d\\\ocument.cookie');\n"
	. "texte = texte.replace(/onmouse/g,'on\\\mouse');\n"
	. "texte = texte.replace(/iframe/g,'i\\\frame');\n"
	. "texte = texte.replace(/applet/g,'a\\\pplet');\n"
	. "texte = texte.replace(/<meta/g,'<\\\meta');\n"
	. "texte = texte.replace(/<style/g,'<\\\style');\n"
	. "texte = texte.replace(/<form/g,'<\\\form');\n"
	. "texte = texte.replace(/<img/g,'<\\\img');\n"
	. "texte = texte.replace(/<body/g,'<\\\body');\n"
	. "texte = texte.replace(/<link/g,'<\\\link');\n"
	. "var text1 = escape(texte);\n"
 	. "\n"
	. "if(ie4)\n"
	. "{\n"
	. "var text2 = text1.replace(/\\r/g,'<br />');\n"
	. "}\n"
	. "else\n"
	. "{\n"
	. "var text2 = text1.replace(/\\n/g,'<br />');\n"
	. "}\n"
	. "\n"
	. "var titre=document.getElementById('art_titre').value;\n"
	. "titre = titre.replace(/script/g,'s\\\cript');\n"
	. "titre = titre.replace(/union/g,'un\\\ion');\n"
	. "titre = titre.replace(/load_file/g,'l\\\oad_file');\n"
	. "titre = titre.replace(/outfile/g,'o\\\utfile');\n"
	. "titre = titre.replace(/document.cookie/g,'d\\\ocument.cookie');\n"
	. "titre = titre.replace(/onmouse/g,'on\\\mouse');\n"
	. "titre = titre.replace(/iframe/g,'i\\\frame');\n"
	. "titre = titre.replace(/applet/g,'a\\\pplet');\n"
	. "titre = titre.replace(/<meta/g,'<\\\meta');\n"
	. "titre = titre.replace(/<style/g,'<\\\style');\n"
	. "titre = titre.replace(/<form/g,'<\\\form');\n"
	. "titre = titre.replace(/<img/g,'<\\\img');\n"
	. "titre = titre.replace(/<body/g,'<\\\body');\n"
	. "titre = titre.replace(/<link/g,'<\\\link');\n"
	. "var title = escape(titre);\n"
	. "\n"
	. "window.open('index.php?file=Sections&nuked_nude=admin&op=preview&texte='+ text2 +'&titre='+ title +'&bbcodeoff='+ bbcodeoff +'&smileyoff='+ smileyoff,'preview','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=550,height=300,top=30,left=0');\n"
	. "return(false)\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Sections&amp;page=admin\">" . _NAVART . "</a> | "
	. "</b>" . _ADDART . "<b> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Sections&amp;page=admin&amp;op=do_add\" onsubmit=\"backslash('art_texte');BBcode_close('art_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b>&nbsp;<input id=\"art_titre\" type=\"text\" name=\"titre\" maxlength=\"100\" size=\"45\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\">\n";

        select_art_cat();

        echo "</select></td></tr><tr><td align=\"center\">\n";

        buttonBB("art_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("art_texte");

        echo "</td></tr><tr><td><b>" . _TEXT . " :</b><br /><textarea id=\"art_texte\" name=\"texte\" cols=\"70\" rows=\"15\" onselect=\"storeCaret('art_texte');\" onclick=\"storeCaret('art_texte');\" onkeyup=\"storeCaret('art_texte');\"></textarea></td></tr>\n"
	. "<tr><td><input id=\"art_bbcodeoff\" class=\"checkbox\" type=\"checkbox\" name=\"bbcodeoff\" value=\"1\" />&nbsp;" . _BBCODEOFF . "<br />\n"
	. "<input id=\"art_smileyoff\" class=\"checkbox\" type=\"checkbox\" name=\"smileyoff\" value=\"1\" />&nbsp;" . _SMILEYOFF . "</td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><small>" . _PAGEBREAK . "</small></div>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"Submit\" value=\"" . _ADDART . "\" />"
	. "&nbsp;<input type=\"button\" name=\"apercu\"  value=\"" . _PREVIEW . "\" onclick=\"preview();\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function do_add($titre, $texte, $cat, $bbcodeoff, $smileyoff)
    {
        global $nuked, $user;

        $titre = addslashes($titre);
        $texte = addslashes($texte);
        $date = time();
        $auteur = $user[2];
	$auteur_id = $user[0];

        $sql = mysql_query("INSERT INTO " . SECTIONS_TABLE . " ( `artid` , `secid` , `title` , `content` , `autor` , `autor_id`, `counter` , `bbcodeoff` , `smileyoff`, `date`) VALUES ( '' , '" . $cat . "' , '" . $titre . "' , '" . $texte . "' , '" . $auteur . "' , '" . $auteur_id . "' , '' , '" . $bbcodeoff . "' , '" . $smileyoff . "' , '" . $date . "' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _ARTADD . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin", 2);
    } 

    function edit($art_id)
    {
        global $nuked, $language;

        echo"<script type=\"text/javascript\">\n"
	. "<!--\n"
	. "\n"
	. "function preview(){\n"
	. "\n"	
	. "ns4 = (document.layers) ? true : false;\n"
	. "ie4 = (document.all) ? true : false;\n"
	. "\n"
	. "if(document.getElementById('art_bbcodeoff').checked) {\n"
	. "var bbcodeoff=1;}else{var bbcodeoff=0;}\n"
	. "\n"
	. "if(document.getElementById('art_smileyoff').checked) {\n"
	. "var smileyoff=1;}else{var smileyoff=0;}\n"
	. "\n"
 	. "var texte=document.getElementById('art_texte').value;\n"
	. "texte = texte.replace(/\\\/g,'\\\\\\\');\n"
	. "texte = texte.replace(/\+/g,'_PLUS_');\n"
	. "texte = texte.replace(/script/g,'s\\\cript');\n"
	. "texte = texte.replace(/union/g,'un\\\ion');\n"
	. "texte = texte.replace(/load_file/g,'l\\\oad_file');\n"
	. "texte = texte.replace(/outfile/g,'o\\\utfile');\n"
	. "texte = texte.replace(/document.cookie/g,'d\\\ocument.cookie');\n"
	. "texte = texte.replace(/onmouse/g,'on\\\mouse');\n"
	. "texte = texte.replace(/iframe/g,'i\\\frame');\n"
	. "texte = texte.replace(/applet/g,'a\\\pplet');\n"
	. "texte = texte.replace(/<meta/g,'<\\\meta');\n"
	. "texte = texte.replace(/<style/g,'<\\\style');\n"
	. "texte = texte.replace(/<form/g,'<\\\form');\n"
	. "texte = texte.replace(/<img/g,'<\\\img');\n"
	. "texte = texte.replace(/<body/g,'<\\\body');\n"
	. "texte = texte.replace(/<link/g,'<\\\link');\n"
	. "var text1 = escape(texte);\n"
 	. "\n"
	. "if(ie4)\n"
	. "{\n"
	. "var text2 = text1.replace(/\\r/g,'<br />');\n"
	. "}\n"
	. "else\n"
	. "{\n"
	. "var text2 = text1.replace(/\\n/g,'<br />');\n"
	. "}\n"
	. "\n"
	. "var titre=document.getElementById('art_titre').value;\n"
	. "titre = titre.replace(/script/g,'s\\\cript');\n"
	. "titre = titre.replace(/union/g,'un\\\ion');\n"
	. "titre = titre.replace(/load_file/g,'l\\\oad_file');\n"
	. "titre = titre.replace(/outfile/g,'o\\\utfile');\n"
	. "titre = titre.replace(/document.cookie/g,'d\\\ocument.cookie');\n"
	. "titre = titre.replace(/onmouse/g,'on\\\mouse');\n"
	. "titre = titre.replace(/iframe/g,'i\\\frame');\n"
	. "titre = titre.replace(/applet/g,'a\\\pplet');\n"
	. "titre = titre.replace(/<meta/g,'<\\\meta');\n"
	. "titre = titre.replace(/<style/g,'<\\\style');\n"
	. "titre = titre.replace(/<form/g,'<\\\form');\n"
	. "titre = titre.replace(/<img/g,'<\\\img');\n"
	. "titre = titre.replace(/<body/g,'<\\\body');\n"
	. "titre = titre.replace(/<link/g,'<\\\link');\n"
	. "var title = escape(titre);\n"
	. "\n"
	. "window.open('index.php?file=Sections&nuked_nude=admin&op=preview&texte='+ text2 +'&titre='+ title +'&bbcodeoff='+ bbcodeoff +'&smileyoff='+ smileyoff,'preview','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=550,height=300,top=30,left=0');\n"
	. "return(false)\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        $sql = mysql_query("SELECT title, content, secid, bbcodeoff, smileyoff FROM " . SECTIONS_TABLE . " WHERE artid = '" . $art_id . "'");
        list($titre, $texte, $cat, $bbcodeoff, $smileyoff) = mysql_fetch_array($sql);
        $titre = stripslashes($titre);
        $texte = stripslashes($texte);
        $titre = htmlentities($titre);
        $texte = htmlentities($texte);

        if ($bbcodeoff == 1)
        {
            $checked = "checked=\"checked\"";
        } 
	else
	{
            $checked = "";
	}

        if ($smileyoff == 1)
        {
            $checked0 = "checked=\"checked\"";
        }
	else
	{
            $checked0 = "";
	}
	
	if ($cat == 0 || !$cat)
	{
            $cid = 0;
            $categorie = _NONE;
	}
	else
	{
            $cid = $cat;
            $sql2 = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $cat . "'");
            list($cid, $categorie) = mysql_fetch_array($sql2);
            $categorie = stripslashes($categorie);
            $categorie = htmlentities($categorie);
	}
        
        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Sections&amp;page=admin&amp;op=do_edit\" onsubmit=\"backslash('art_texte');BBcode_close('art_texte');\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"2\">\n"
	. "<tr><td><b>" . _TITLE . " :</b>&nbsp;<input id=\"art_titre\" type=\"text\" name=\"titre\" maxlength=\"100\" size=\"45\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CAT . " :</b> <select name=\"cat\"><option value=\"" . $cid . "\">" . $categorie . "</option>\n";

        select_art_cat();

        echo "</select></td></tr><tr><td align=\"center\">\n";

        buttonBB("art_texte");

        echo "</td></tr><tr><td align=\"center\">\n";

        smiley("art_texte");

        echo "</td></tr><tr><td><b>" . _TEXT . " :</b><br /><textarea id=\"art_texte\" name=\"texte\" cols=\"70\" rows=\"15\" onselect=\"storeCaret('art_texte');\" onclick=\"storeCaret('art_texte');\" onkeyup=\"storeCaret('art_texte');\">" . $texte . "</textarea></td></tr>\n"
	. "<tr><td><input id=\"art_bbcodeoff\" class=\"checkbox\" type=\"checkbox\" name=\"bbcodeoff\" value=\"1\" " . $checked . " />&nbsp;" . _BBCODEOFF . "<br />\n"
	. "<input id=\"art_smileyoff\" class=\"checkbox\" type=\"checkbox\" name=\"smileyoff\" value=\"1\" " . $checked0 . " />&nbsp;" . _SMILEYOFF . "</td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"art_id\" value=\"" . $art_id . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><small>" . _PAGEBREAK . "</small></div>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"Submit\" value=\"" . _MODIFTHISART . "\" />"
	. "&nbsp;<input type=\"button\" name=\"apercu\"  value=\"" . _PREVIEW . "\" onclick=\"preview();\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 


    function do_edit($art_id, $titre, $texte, $cat, $bbcodeoff, $smileyoff)
    {
        global $nuked;

        $titre = addslashes($titre);
        $texte = addslashes($texte);

        $upd = mysql_query("UPDATE " . SECTIONS_TABLE . " SET secid = '" . $cat . "', title = '" . $titre . "', content = '" . $texte . "', bbcodeoff = '" . $bbcodeoff . "', smileyoff = '" . $smileyoff. "' WHERE artid = '" . $art_id . "'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _ARTMODIF . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin", 2);
    } 

    function del($art_id)
    {
        global $nuked;

        $del = mysql_query("DELETE FROM " . SECTIONS_TABLE . " WHERE artid = '" . $art_id . "'");
        $del_com = mysql_query("DELETE FROM " . COMMENT_TABLE . " WHERE im_id = '" . $art_id . "' AND module = 'Sections'");
        $del_vote = mysql_query("DELETE FROM " . VOTE_TABLE . " WHERE vid = '" . $art_id . "' AND module = 'Sections'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _ARTDEL . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin", 2);
    } 

    function main_cat()
    {
        global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

        echo"<script type=\"text/javascript\">\n"
	."<!--\n"
	."\n"
	. "function del_cat(titre, id)\n"
	. "{\n"
	. "if (confirm('" . _DELETEART . " '+titre+' ! " . _CONFIRM . "'))\n"
	. "{document.location.href = 'index.php?file=Sections&page=admin&op=del_cat&cid='+id;}\n"
	. "}\n"
    	. "\n"
	. "// -->\n"
	. "</script>\n";

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Sections&amp;page=admin\">" . _NAVART . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=add\">" . _ADDART . "</a> | "
	. "</b>" . _CATMANAGEMENT . "<b> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_pref\">" . _PREFS . "</a></b></div><br />\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"80%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	. "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CAT . "</b></td>\n"
	. "<td style=\"width: 35%;\" align=\"center\"><b>" . _CATPARENT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _POSITION . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _EDIT . "</b></td>\n"
	. "<td style=\"width: 10%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

        $sql = mysql_query("SELECT secid, secname, parentid, position FROM " . SECTIONS_CAT_TABLE . " ORDER BY parentid, position");
        $nbcat = mysql_num_rows($sql);
        if ($nbcat > 0)
        {
            while (list($cid, $titre, $parentid, $position) = mysql_fetch_row($sql))
            {
                $titre = stripslashes($titre);
                $titre = htmlentities($titre);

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

                echo "<tr style=\"background: " . $bg . ";\">\n"
                . "<td style=\"width: 35%;\" align=\"center\">" . $titre . "</td>\n"
                . "<td style=\"width: 35%;\" align=\"center\">\n";

                if ($parentid > 0)
                {
                    $sql2 = mysql_query("SELECT secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $parentid . "'");
                    list($pnomcat) = mysql_fetch_array($sql2);
                    $pnomcat = stripslashes($pnomcat);
                    $pnomcat = htmlentities($pnomcat);

                    echo "<i>" . $pnomcat . "</i>";
                } 
                else
                {
                    echo _NONE;
                } 

                echo "</td><td style=\"width: 10%;\" align=\"center\">\n"
                . "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=down\" title=\"" . _MOVEDOWN . "\">&lt;</a>"
                . "&nbsp;" . $position . "&nbsp;<a href=\"index.php?file=Sections&amp;page=admin&amp;op=modif_position&amp;cid=" . $cid . "&amp;method=up\" title=\"" . _MOVEUP . "\">&gt;</a></td>\n"
                . "<td style=\"width: 10%;\" align=\"center\"><a href=\"index.php?file=Sections&amp;page=admin&amp;op=edit_cat&amp;cid=" . $cid . "\"><img style=\"border: 0;\" src=\"images/edit.gif\" alt=\"\"  title=\"" . _EDITTHISCAT . "\" /></a></td>\n"
                . "<td style=\"width: 10%;\" align=\"center\"><a href=\"javascript:del_cat('" . addslashes($titre) . "', '" . $cid . "');\"><img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a></td></tr>\n";
            } 
        } 
        else
	{
            echo "<tr><td align=\"center\" colspan=\"5\">" . _NONE . "&nbsp;" . _CAT . "&nbsp;" . _INDATABASE . "</td></tr>\n";
	}

        echo "</table><div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin&amp;op=add_cat\"><b>" . _ADDCAT . "</b></a> ]</div>\n"
	 . "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />\n";
    } 

    function add_cat()
    {
        global $language, $nuked;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Sections&amp;page=admin&amp;op=send_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\"><option value=\"0\">" . _NONE . "</option>\n";

        $sql = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " where parentid = 0 ORDER BY position, secname");
        while (list($secid, $nomcat) = mysql_fetch_array($sql))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            echo "<option value=\"" . $secid . "\">" . $nomcat . "</option>\n";
        } 

        echo "</select></td></tr>\n"
        . "<tr><td><b>" . _POSITION . " :</b> <input type=\"text\" name=\"position\" size=\"2\" value=\"0\" /></td></tr>\n"
        . "<tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\"></textarea></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"send\" value=\"" . _CREATECAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function send_cat($parentid, $titre, $description, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("INSERT INTO " . SECTIONS_CAT_TABLE . " ( `parentid` , `secname` , `description`, `position` ) VALUES ( '" . $parentid . "' , '" . $titre . "' , '" . $description. "' , '" . $position ."' )");
        echo "<br /><br /><div style=\"text-align: center;\">" . _CATADD . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin&op=main_cat", 2);
    } 

    function edit_cat($cid)
    {
        global $nuked, $language;

        $sql = mysql_query("SELECT secname, parentid, description, position FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $cid . "'");
        list($titre, $parentid, $description, $position) = mysql_fetch_array($sql);
        $titres = stripslashes($secname);
        $description = stripslashes($description);

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<form method=\"post\" action=\"index.php?file=Sections&amp;page=admin&amp;op=modif_cat\">\n"
	. "<table  style=\"margin-left: auto;margin-right: auto;text-align: left;\">\n"
	. "<tr><td><b>" . _TITLE . " :</b> <input type=\"text\" name=\"titre\" size=\"30\" value=\"" . $titre . "\" /></td></tr>\n"
	. "<tr><td><b>" . _CATPARENT . " :</b> <select name=\"parentid\">\n";

        if ($parentid > 0)
        {
            $sql2 = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $parentid . "'");
            list($pcid, $pnomcat) = mysql_fetch_array($sql2);
            $pnomcat = stripslashes($pnomcat);
            $pnomcat = htmlentities($pnomcat);

            echo "<option value=\"" . $pcid . "\">" . $pnomcat . "</option>\n";
        } 

        echo "<option value=\"0\">" . _NONE . "</option>\n";

        $sql3 = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, secname");
        while (list($catid, $nomcat) = mysql_fetch_array($sql3))
        {
            $nomcat = stripslashes($nomcat);
            $nomcat = htmlentities($nomcat);

            if ($nomcat != $secname)
            {
                echo "<option value=\"" . $catid . "\">" . $nomcat . "</option>\n";
            } 

        } 

        echo "</select></td></tr>\n"
        . "<tr><td><b>" . _POSITION . " :</b> <input type=\"text\" name=\"position\" size=\"2\" value=\"" . $position . "\" /></td></tr>\n"
        . "<tr><td><b>" . _DESCR . " :</b></td></tr>\n"
	. "<tr><td align=\"center\"><textarea name=\"description\" cols=\"60\" rows=\"10\">" . $description . "</textarea></td></tr>\n"
	. "<tr><td>&nbsp;<input type=\"hidden\" name=\"cid\" value=\"" . $cid . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><input type=\"submit\" name=\"send\" value=\"" . _MODIFTHISCAT . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_cat\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function modif_cat($cid, $parentid, $titre, $description, $position)
    {
        global $nuked;

        $titre = addslashes($titre);
        $description = addslashes($description);

        $sql = mysql_query("UPDATE " . SECTIONS_CAT_TABLE . " SET parentid = '" . $parentid . "', secname = '" . $titre . "', description = '" . $description. "', position = '" . $position . "' WHERE secid = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin&op=main_cat", 2);
    } 

    function select_art_cat()
    {
        global $nuked;

        echo "<option value=\"0\">* " . _NONE . "</option>\n";

        $sql = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " WHERE parentid = 0 ORDER BY position, secname");
        while (list($secid, $secname) = mysql_fetch_array($sql))
        {
            $secname = stripslashes($secname);
            $secname = htmlentities($secname);

            echo "<option value=\"" . $secid . "\">* " . $secname . "</option>\n";

            $sql2 = mysql_query("SELECT secid, secname FROM " . SECTIONS_CAT_TABLE . " WHERE parentid = '" . $secid . "' ORDER BY position, secname");
            while (list($s_secid, $s_titre) = mysql_fetch_array($sql2))
            {
                $s_titre = stripslashes($s_titre);
                $s_titre = htmlentities($s_titre);

                echo "<option value=\"" . $s_secid . "\">&nbsp;&nbsp;&nbsp;" . $s_titre . "</option>\n";
            } 
        } 
    } 

    function del_cat($cid)
    {
        global $nuked;

        $sql = mysql_query("DELETE FROM " . SECTIONS_CAT_TABLE . " WHERE secid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . SECTIONS_CAT_TABLE . " SET parentid = 0 WHERE parentid = '" . $cid . "'");
        $sql = mysql_query("UPDATE " . SECTIONS_TABLE . " SET secid = 0 WHERE secid = '" . $cid . "'");

        echo "<br /><br /><div style=\"text-align: center;\">" . _CATDEL . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin&op=main_cat", 2);
    } 

    function main_pref()
    {
        global $nuked, $language;

        echo "<a href=\"#\" onclick=\"javascript:window.open('help/" . $language . "/Sections.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	. "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a><div style=\"text-align: center;\"><h3>" . _ADMINSECTIONS . "</h3></div>\n"	
	. "<div style=\"text-align: center;\"><b><a href=\"index.php?file=Sections&amp;page=admin\">" . _NAVART . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=add\">" . _ADDART . "</a> | "
	. "<a href=\"index.php?file=Sections&amp;page=admin&amp;op=main_cat\">" . _CATMANAGEMENT . "</a> | "
	. "</b>" . _PREFS . "</div><br />\n"
	. "<form method=\"post\" action=\"index.php?file=Sections&amp;page=admin&amp;op=change_pref\">\n"
	. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" border=\"0\" cellspacing=\"0\" cellpadding=\"3\">\n"
	. "<tr><td colspan=\"2\" align=\"center\"><big>" . _PREFS . "</big></td></tr>\n"
	. "<tr><td>" . _SECTIONSPG . " :</td><td><input type=\"text\" name=\"max_sections\" size=\"2\" value=\"" . $nuked['max_sections'] . "\" /></td></tr></table>\n"
	. "<div style=\"text-align: center;\"><br /><input type=\"submit\" name=\"Submit\" value=\"" . _SEND . "\" /></div>\n"
	. "<div style=\"text-align: center;\"><br />[ <a href=\"index.php?file=Sections&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div></form><br />\n";
    } 

    function change_pref($max_sections)
    {
        global $nuked;

        $upd = mysql_query("UPDATE " . CONFIG_TABLE . " SET value = '" . $max_sections . "' WHERE name = 'max_sections'");
        echo "<br /><br /><div style=\"text-align: center;\">" . _PREFUPDATED . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin", 2);
    } 

    function modif_position($cid, $method)
    {
        global $nuked;

        if ($method == "up") $upd = mysql_query("UPDATE " . SECTIONS_CAT_TABLE . " SET position = position - 1 WHERE secid = '" . $cid . "'");
        else if ($method == "down") $upd = mysql_query("UPDATE " . SECTIONS_CAT_TABLE . " SET position = position + 1 WHERE secid = '" . $cid . "'");

	echo"<br /><br /><div style=\"text-align: center;\">" . _CATMODIF . "</div><br /><br />";
        redirect("index.php?file=Sections&page=admin&op=main_cat", 2);
    } 

    function preview()
    {
        global $nuked, $theme, $bgcolor3, $bgcolor2, $texte, $titre, $bbcodeoff, $smileyoff;

        echo "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Strict//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd\">\n"
        . "<html xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr\">\n"
        . "<head><title>" . _PREVIEW  . "</title>\n"
        . "<meta http-equiv=\"Content-Type\" content=\"text/html; charset=iso-8859-1\" />\n"
        . "<meta http-equiv=\"content-style-type\" content=\"text/css\" />\n"
        . "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" /></head>\n"
        . "<body style=\"background: " . $bgcolor2 . ";\">\n";

        if ($texte != "")
        {

            $texte = str_replace("<br />", "\n", $texte);
            $texte = str_replace("_PLUS_", "+", $texte);
            $texte = stripslashes($texte);

            if ($bbcodeoff == 0)
            {
                $texte = htmlentities($texte);
                $texte = BBcode($texte);
            } 
            else
            {
                $texte = htmlentities($texte, ENT_NOQUOTES);

                $texte = eregi_replace("&lt;", "<", $texte);
                $texte = eregi_replace("&gt;", ">", $texte);
            }

            if ($smileyoff == 0)
            {
                $texte = icon($texte);
            } 

            $texte = str_replace("(--pagebreak--)", _PAGEB, $texte);
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);


        echo "<table width=\"100%\" cellspacing=\"3\" cellpadding=\"3\" border=\"0\">\n"
	. "<tr><td align=\"center\" style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\">&nbsp;<big><b>" . $titre . "</b></big>&nbsp;</td></tr>\n"
	. "<tr><td style=\"border: 1px dashed " . $bgcolor3 . ";\">" . $texte . "</td></tr><tr><td>&nbsp;</td></tr></table>\n";
        } 
        else
        {
            echo "<div style=\"text-align: center;\"><br /><br /><b>" . _NOTEXTPREVIEW . "</b><br /><br /></div>\n";
        } 
        echo "<div style=\"text-align: center;\"><br /><a href=\"#\" onclick=\"javascript:window.close()\"><b>" . _CLOSEWINDOW . "</b></a><br /></div></body></html>";
    } 

    switch ($op)
    {
        case "main":
            opentable(); 
            main();
            closetable();
            break;

        case "add":
            opentable(); 
            add();
            closetable();
            break;

        case "do_add":
            opentable(); 
            do_add($titre, $texte, $cat, $bbcodeoff, $smileyoff);
            closetable();
            break;

        case "edit":
            opentable(); 
            edit($art_id);
            closetable();
            break;

        case "do_edit":
            opentable(); 
            do_edit($art_id, $titre, $texte, $cat, $bbcodeoff, $smileyoff);
            closetable();
            break;

        case "del":
            opentable(); 
            del($art_id);
            closetable();
            break;

        case "send_cat":
            opentable(); 
            send_cat($parentid, $titre, $description, $position);
            closetable();
            break;

        case "add_cat":
            opentable(); 
            add_cat();
            closetable();
            break;

        case "main_cat":
            opentable(); 
            main_cat();
            closetable();
            break;

        case "edit_cat":
            opentable(); 
            edit_cat($cid);
            closetable();
            break;

        case "modif_cat":
            opentable(); 
            modif_cat($cid, $parentid, $titre, $description, $position);
            closetable();
            break;

        case "del_cat":
            opentable(); 
            del_cat($cid);
            closetable();
            break;

        case "main_pref":
            opentable(); 
            main_pref();
            closetable();
            break;

        case "change_pref":
            opentable(); 
            change_pref($max_sections);
            closetable();
            break;

        case "modif_position":
            opentable(); 
            modif_position($cid, $method);
            closetable();
            break;

        case "preview":
            preview();
            break;

        default:
            opentable();
            main();
            closetable();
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