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

global $user, $language, $do, $nuked, $forum_id, $thread_id, $mess_id, $cookie_captcha, $random_code;

translate("modules/Forum/lang/" . $language . ".lang.php");
include("modules/Forum/template.php");

// Inclusion système Captcha
include_once("Includes/nkCaptcha.php");

// On determine si le captcha est actif ou non
if (_NKCAPTCHA == "off") $captcha = 0;
else if (_NKCAPTCHA == "auto" && $user[1] > 0)  $captcha = 0;
else if (_NKCAPTCHA == "auto" && isset($_COOKIE[$cookie_captcha])) $captcha = 0;
else $captcha = 1;

opentable();

if (!$user)
{
    $visiteur = 0;
} 
else
{
    $visiteur = $user[1];
} 
$ModName = basename(dirname(__FILE__));
$level_access = nivo_mod($ModName);
if ($visiteur >= $level_access && $level_access > -1)
{
    echo"<script type=\"text/javascript\">\n"
    . "<!--\n"
    . "\n"
    . "function preview(){\n"
    . "\n"	
    . "ns4 = (document.layers) ? true : false;\n"
    . "ie4 = (document.all) ? true : false;\n"
    . "\n"
    . "if(document.getElementById('forum_bbcodeoff').checked) {\n"
    . "var bbcodeoff=1;}else{var bbcodeoff=0;}\n"
    . "\n"
    . "if(document.getElementById('forum_smileyoff').checked) {\n"
    . "var smileyoff=1;}else{var smileyoff=0;}\n"
    . "\n"
    . "if(document.getElementById('forum_sign') && document.getElementById('forum_sign').checked) {\n"
    . "var usersig=1;}else{var usersig=0;}\n"
    . "\n"
    . "if(document.getElementById('forum_css') && document.getElementById('forum_css').checked) {\n"
    . "var css=1;}else{var css=0;}\n"
    . "\n"
    . "var texte=document.getElementById('forum_texte').value;\n"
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
    . "var titre=document.getElementById('forum_titre').value;\n"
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
    . "window.open('index.php?file=Forum&nuked_nude=index&op=preview&texte='+ text2 +'&titre='+ title +'&usersig='+ usersig +'&bbcodeoff='+ bbcodeoff +'&smileyoff='+ smileyoff +'&css='+ css,'preview','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=550,height=300,top=30,left=0');\n"
    . "return(false)\n"
    . "}\n"
    . "\n"
    . "// -->\n"
    . "</script>\n";

	echo "<script type=\"text/javascript\" src=\"bbcode.js\"></script>\n";


    $sql = mysql_query("SELECT nom,level_poll FROM " . FORUM_TABLE . " WHERE " . $visiteur . " >= niveau AND id = '" . $forum_id . "'");
    $level_ok = mysql_num_rows($sql);

    if ($level_ok == 0)
    {
        echo "<br /><br /><div style=\"text-align: center;\">" . _NOACCESSFORUM . "</div><br /><br />";
    } 
    else
    {
        list($nom, $level_poll) = mysql_fetch_array($sql);

        $result = mysql_query("SELECT moderateurs FROM " . FORUM_TABLE . " WHERE " . $visiteur . " >= niveau AND id = '" . $forum_id . "'");
        list($modos) = mysql_fetch_array($result);

        if ($user && $modos != "" && ereg($user[0], $modos))
        {
            $administrator = 1;
        } 
        else
        {
            $administrator = 0;
        } 

        if ($do == "edit" || $do == "quote")
        {
            $result = mysql_query("SELECT txt, titre, auteur, bbcodeoff, smileyoff, cssoff, usersig, emailnotify FROM " . FORUM_MESSAGES_TABLE . " WHERE id = '" . $mess_id . "' AND forum_id = '" . $forum_id . "'");
            list($e_txt, $e_titre, $author, $bbcodeoff, $smileyoff, $css, $usersig, $emailnotify) = mysql_fetch_array($result);
            $e_txt = stripslashes($e_txt);
            $e_titre = stripslashes($e_titre);

            $e_txt = htmlentities($e_txt);
            $e_titre = htmlentities($e_titre);
        } 

        if ($thread_id != "")
        {
            $action = "index.php?file=Forum&amp;op=reply";
            $action_name = _POSTREPLY;
        } 
        else if ($do == "edit")
        {
            $action = "index.php?file=Forum&amp;op=edit";
            $action_name = _POSTEDIT;
        } 
        else
        {
            $action = "index.php?file=Forum&amp;op=post";
            $action_name = _POSTNEWTOPIC;
        } 
        
        echo "<br /><form method=\"post\" action=\"" . $action . "\" enctype=\"multipart/form-data\" onsubmit=\"backslash('forum_texte');BBcode_close('forum_texte');\">\n"
	. "<table width=\"100%\" cellspacing=\"0\" cellpadding=\"4\" border=\"0\">\n" 
	. "<tr><td valign=\"bottom\"><a href=\"index.php?file=Forum\"><b>" . _INDEXFORUM . "</b></a> -&gt; <a href=\"index.php?file=Forum&amp;page=viewforum&amp;forum_id=" . $forum_id . "\"><b>" . $nom . "</b></a></td></tr></table>\n"
	. "<table style=\"background: " . $color3 . ";\" width=\"100%\" cellspacing=\"1\" cellpadding=\"4\" border=\"0\">\n"
	. "<tr " . $background . "><td colspan=\"2\" align=\"center\"><b>" . $action_name . "</b></td></tr>\n"
	. "<tr><td style=\"width: 25%;background: " . $color1 . ";\"><big><b>" . _PSEUDO . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">";

        if ($do == "edit")
        {
            echo $author;
	}
        else if ($user[2] != "")
        {
            echo $user[2] . "&nbsp;[<a href=\"index.php?file=User&amp;nuked_nude=index&amp;op=logout\">" . _FLOGOUT . "</a>]"
            . "<input type=\"hidden\" name=\"auteur\" value=\"" . $user[2] . "\" />";
        } 
        else
        {
            echo "<input type=\"text\" name=\"auteur\" size=\"35\"  maxlength=\"35\" />"
            . "&nbsp;[<a href=\"index.php?file=User&amp;op=login_screen\">" . _FLOGIN . "</a>]</td></tr>\n";
        } 

        echo "<tr><td style=\"width: 25%;background: " . $color1 . ";\"><big><b>" . _TITLE . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">";

        if ($thread_id != "")
        {
            $sql1 = mysql_query("SELECT titre, annonce FROM " . FORUM_THREADS_TABLE . " WHERE id = '" . $thread_id . "' AND forum_id = '" . $forum_id . "'");
            list($titre, $annonce) = mysql_fetch_array($sql1);
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);
            $re_titre = "RE : " . $titre;

            echo "<input id=\"forum_titre\" type=\"text\" size=\"70\"  maxlength=\"70\" name=\"titre\" value=\"" . $re_titre . "\" />";
        } 
        else if ($do == "edit")
        {
            echo "<input id=\"forum_titre\" type=\"text\" size=\"70\"  maxlength=\"70\" name=\"titre\" value=\"" . $e_titre . "\" />";
        } 
        else
        {
            echo "<input id=\"forum_titre\" size=\"70\"  maxlength=\"70\" type=\"text\" name=\"titre\" />";
        } 

        if ($do == "edit")
        {
            echo "<input type=\"hidden\" name=\"author\" value=\"" . $author . "\" />";
        } 

        echo "</td></tr><tr><td style=\"width: 25%;background: " . $color1 . ";\" valign=\"top\"><big><b>" . _MESSAGE . "</b></big><br /><br />\n"
		. "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"0\" cellpadding=\"5\" border=\"0\">\n"
		. "<tr><td align=\"center\" colspan=\"4\"><b>" . _SMILEY . "</b></td></tr><tr>\n"; 

        $i = 0;
        $sql_smile = mysql_query("SELECT code, url, name FROM " . SMILIES_TABLE . " ORDER BY id LIMIT 0, 20");
        while (list($code, $url, $name) = mysql_fetch_array($sql_smile))
        {
            $name = stripslashes($name);
            $name = htmlentities($name);
            $nb_smiley = mysql_num_rows($sql_smile);
            $i++;
            if ($i == 5)
            {
                echo "</tr><tr>";
                $i = 1;
            } 
            echo "<td valign=\"bottom\" align=\"center\"><a href=\"javascript:insertAtCaret('forum_texte', '" . $code . "','')\"><img style=\"border: 0;\" src=\"images/icones/" . $url . "\" alt=\"\" title=\"" . $name . "\" /></a></td>\n";
        } 

        echo "</tr><tr><td align=\"center\" valign=\"top\" colspan=\"5\">[ <a href=\"#\" onclick=\"javascript:window.open('index.php?file=Textbox&amp;nuked_nude=index&amp;op=smilies&amp;textarea=forum_texte','popup','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=200,height=350');return(false)\">" . _MORESMILIES . "</a> ]</td></tr>\n"
		. "</table></td><td style=\"width: 75%;background: " . $color2 . ";\">";

        buttonBB("forum_texte");

        if ($do == "edit")
        {
            $ftexte = $e_txt;
        } 
        else if ($do == "quote")
        {
            $ftexte = "[quote=" . $author . "]" . $e_txt . " [/quote]";
        } 

        echo "<br /><br /><textarea id=\"forum_texte\" name=\"texte\" cols=\"70\" rows=\"15\" onselect=\"storeCaret('forum_texte');\" onclick=\"storeCaret('forum_texte');\" onkeyup=\"storeCaret('forum_texte');\">" . $ftexte . "</textarea>";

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

        if ($do == "edit" && $usersig == 1)
        {
            $checked1 = "checked=\"checked\"";
        } 
        else if ($do == "edit" && $usersig == 0)
        {
            $checked1 = "";
        } 
        else
        {
            $checked1 = "checked=\"checked\"";
        } 

        if ($emailnotify == 1)
        {
            $checked2 = "checked=\"checked\"";
        } 
		else
		{
	            $checked2 = "";
		}

        if ($annonce == 1)
        {
            $checked3 = "checked=\"checked\"";
        } 
		else
		{
	            $checked3 = "";	
		}

        if ($css == 1)
        {
            $checked4 = "checked=\"checked\"";
        } 
		else
		{
	            $checked4 = "";	
		}

        echo "<br /></td></tr><tr><td style=\"width: 25%;background: " . $color1 . ";\" valign=\"top\"><big><b>" . _OPTIONS . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">"
		. "<input id=\"forum_bbcodeoff\" type=\"checkbox\" class=\"checkbox\" name=\"bbcodeoff\" value=\"1\" " . $checked . " />&nbsp;" . _BBCODEOFF . "<br />\n"
		. "<input id=\"forum_smileyoff\" type=\"checkbox\" class=\"checkbox\" name=\"smileyoff\" value=\"1\" " . $checked0 . " />&nbsp;" . _SMILEYOFF . "<br />\n";

        if ($user[1] >= admin_mod("Forum") || $administrator == 1)
        {
            echo "<input id=\"forum_css\" type=\"checkbox\" class=\"checkbox\" name=\"css\" value=\"1\" " . $checked4 . " />&nbsp;" . _CSSOFF . "<br />\n";
        } 

        if ($visiteur > 0)
        {
            echo "<input id=\"forum_sign\" type=\"checkbox\" class=\"checkbox\" name=\"usersig\" value=\"1\" " . $checked1 . " />&nbsp;" . _USERSIGN . "<br />\n"
            . "<input type=\"checkbox\" class=\"checkbox\" name=\"emailnotify\" value=\"1\" " . $checked2 . " />&nbsp;" . _EMAILNOTIFY . "<br />\n";
        } 

        if ($do == "edit")
		{
			if ($force_edit_message == 'on') $checked5 = 'checked=\"checked\"';
			else $checked5 = '';
			if ($user[1] >= admin_mod("Forum") || $administrator == 1) $forced5 = '';
			else 
			{
				$forced5 = 'disabled=\"disabled\"';
				echo "<input type=\"hidden\" name=\"edit_text\" value=\"1\" />\n";
			}
            echo "<input type=\"checkbox\" class=\"checkbox\" name=\"edit_text\" value=\"1\" " . $checked5 . " " . $forced5 . " />&nbsp;" . _EDITTEXT . "\n";
		}

        if ($thread_id != "" || $do == "edit")
        {
            echo "<br />";
        } 
        else
        {

            if ($user[1] >= admin_mod("Forum") || $administrator == 1)
            {
                echo "<input type=\"checkbox\" class=\"checkbox\" name=\"annonce\" value=\"1\" " . $checked3 . " />&nbsp;" . _ANNONCE . "<br />\n";
            } 

        } 

        if ($visiteur < $level_poll || $thread_id != "" || $do == "edit")
        {
            echo "<br />";
        } 
        else
        {
            echo "</td></tr><tr><td style=\"width: 25%;background: " . $color1 . ";\" valign=\"top\"><big><b>" . _SURVEY . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">"
            . "<input type=\"checkbox\" class=\"checkbox\" name=\"survey\" value=\"1\">&nbsp;" . _POSTSURVEY . "<br />\n"
            . "<input type=\"text\" name=\"survey_field\" size=\"2\" value=\"4\">&nbsp;" . _SURVEYFIELD . "&nbsp;(" . _MAX . " : " . $nuked['forum_field_max'] . ")";
        } 

        if ($visiteur >= $nuked['forum_file_level'] && $nuked['forum_file'] == "on" && $nuked['forum_file_maxsize'] > 0 && $do != "edit")
        {
            if ($nuked['forum_file_maxsize'] >= 1000)
            {
                $max_size = $nuked['forum_file_maxsize'] * 1000;
                $maxfile = $nuked['forum_file_maxsize'] / 1000;
                $maxfilesize = $maxfile . "&nbsp;" . _MO;
            } 
            else
            {
                $maxfilesize = $nuked['forum_file_maxsize'] . "&nbsp;" . _KO;
            } 

            echo "</td></tr><tr><td style=\"width: 25%;background: " . $color1 . ";\" valign=\"top\"><big><b>" . _ATTACHFILE . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">"
            . "<input type=\"file\" name=\"fichiernom\" size=\"30\" />&nbsp;(" . _MAXFILESIZE . " : " . $maxfilesize . ")\n"
            . "<input type=\"hidden\" name=\"MAX_FILE_SIZE\" value=\"" . $max_size . "\" />";
        } 

        echo "</td></tr>\n";

		if ($captcha == 1)
		{
	            echo "<tr><td style=\"width: 25%;background: " . $color1 . ";\" valign=\"top\"><big><b>" . _SECURITYCODE . "</b></big></td><td style=\"width: 75%;background: " . $color2 . ";\">";

	            $random_code = create_captcha(0);

	            echo "<br /><input type=\"text\" name=\"code_confirm\" size=\"7\" maxlength=\"6\" />&nbsp;" . _TYPESECCODE . "<input type=\"hidden\" name=\"code\" value=\"" . $random_code . "\" /></tr>\n";
		}

		echo" <tr><td style=\"background: " . $color2 . ";\" colspan=\"2\" align=\"center\">"
		. "<input type=\"submit\" value=\"" . _SEND . "\" />&nbsp;<input type=\"button\" name=\"cancel\"  value=\"" . _PREVIEW . "\" onclick=\"preview();\" />\n"
		. "<input type=\"hidden\" name=\"forum_id\" value=\"" . $forum_id . "\" />\n"
		. "<input type=\"hidden\" name=\"thread_id\" value=\"" . $thread_id . "\" />\n"
		. "<input type=\"hidden\" name=\"mess_id\" value=\"" . $mess_id . "\" />\n"
		. "</td></tr></table></form>\n";

        if ($thread_id != "")
        {
            echo "<div style=\"margin-left: auto;margin-right: auto;text-align: left;width: 100%; height: 200px; overflow: auto;\">\n"
            . "<table style=\"background: " . $color3 . ";\" cellspacing=\"1\" cellpadding=\"4\" width=\"96%\" border=\"0\">\n";

            $sql2 = mysql_query("SELECT txt, auteur, date, bbcodeoff, smileyoff, cssoff FROM " . FORUM_MESSAGES_TABLE . " WHERE thread_id = '" . $thread_id . "' AND forum_id = '" . $forum_id . "' ORDER BY date DESC");
            while (list($txt, $auteur, $date, $bbcodeoff, $smileyoff, $css) = mysql_fetch_row($sql2))
            {
                $date = strftime("%x %H:%M", $date);
                $tmpcnt++ % 2 == 1 ? $color = $color1 : $color = $color2;
                $txt = stripslashes($txt);
                $auteur = nk_CSS($auteur);

                if ($bbcodeoff == 0)
                {
                    $txt = htmlentities($txt);
                } 
                else
                {
                    $txt = htmlentities($txt, ENT_NOQUOTES);
                    $txt = eregi_replace("&lt;", "<", $txt);
                    $txt = eregi_replace("&gt;", ">", $txt);
                }

                if ($css == 0)
                {
                    $txt = nk_CSS($txt);
                } 

                if ($bbcodeoff == 0) $txt = BBcode($txt, $img_width, $imgClic);
                if ($smileyoff == 0) $txt = icon($txt);

                echo "<tr style=\"background: " . $color . ";\"><td style=\"width: 20%;\" valign=\"top\"><b>" . $auteur . "</b></td><td style=\"width: 80%;\"><img src=\"images/posticon.gif\" alt=\"\" />" . _POSTEDON . "&nbsp;" . $date . "<br /><br />" . $txt . "<br /><br /></td></tr>\n";
            } 

            echo "</table></div><br />\n";
        } 
    } 

} 
else if ($level_access == -1)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _MODULEOFF . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 
else if ($level_access == 1 && $visiteur == 0)
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _USERENTRANCE . "<br /><br /><b><a href=\"index.php?file=User&amp;op=login_screen\">" . _LOGINUSER . "</a> | <a href=\"index.php?file=User&amp;op=reg_screen\">" . _REGISTERUSER . "</a></b></div><br /><br />";
} 
else
{
    echo "<br /><br /><div style=\"text-align: center;\">" . _NOENTRANCE . "<br /><br /><a href=\"javascript:history.back()\"><b>" . _BACK . "</b></a></div><br /><br />";
} 

closetable();

?>