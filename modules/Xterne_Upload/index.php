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

global $nuked, $language, $user, $bgcolor2;
translate("modules/Xterne_Upload/lang/" . $language . ".lang.php");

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
    compteur("Xterne_Upload");

    function index()
	    {
        global $nuked;

		
		echo "<head>
			<script type=\"text/javascript\" src = \"http://www.imageshack.us/scripts/common/common.js\" ></script>
			<script type=\"text/javascript\" src=\"http://www.imageshack.us/scripts/tooltips/fxtooltips.js\"></script>
			<script type=\"text/javascript\" src=\"http://www.imageshack.us/scripts/yui/YAHOO.js\"></script>
			<script type=\"text/javascript\" src=\"http://www.imageshack.us/scripts/yui/connection.js\"></script>
			<script type=\"text/javascript\" src=\"modules/Xterne_Upload/js/" . $language . ".js\"></script>
		</head>\n";


echo "<body><div style=\"text-align: center; margin-bottom: 15px;\"><big><b>" . _XUPLOAD . "</b></big></div>
<div align=\"center\"><img src=\"modules/Xterne_Upload/images/casimages.png\" /></div><br /><br />
<div style=\"margin-left: 20px; margin-top: 15px;\">- " . _FILES . ": Jpeg, Gif, Png<br/>
- " . _PORNOIMG . "<br />
- " . _SIZENOLIMIT . "<br /><br />
<div align=\"center\"><form align=\"center\" name=\"module\" action=\"http://www.casimages.com/upload.php\" target=\"_blank\" method=\"post\" enctype=\"multipart/form-data\">
<input name=\"image\" size=\"50\" type=\"file\"> 
<input value=\"" . _SEND . "\" onclick=\"this.form.submit();this.value='" . _PATIENT . "'\" type=\"submit\">
<input name=\"module\" value=\"oui\" type=\"hidden\">
</form></div>
<p>" . _AVISF . "</p></div>\n";

echo "<hr>\n";

echo "<div align=\"center\" style=\"margin-top: 15px;\"><img src=\"modules/Xterne_Upload/images/imageshack.png\" /></div>
		<div style=\"margin-top: 15px; margin-left: 20px;\"><form method=\"post\" action=\"http://load.imageshack.us/\" enctype=\"multipart/form-data\" target=\"_blank\" onsubmit=\"return checkemail()\" id=\"upform\">
		<script type=\"text/javascript\" src=\"/scripts/common/magicbutton.js\"></script>

<table cellspacing=\"0\" cellpadding=\"0\" border=\"0\" style=\"width:100%\">
		<tr>
			<td colspan=\"3\" nowrap=\"NOWRAP\"> 
				<input type=\"radio\" id=\"toggle0\" name=\"uploadtype\" class=\"checkbox\" onclick=\"toggleuploadmode(0)\"> <a href=\"#\" onclick=\"toggleuploadmode(0)\" title=\"Upload an image\" checked>Image</a> 
				<input type=\"radio\" id=\"toggle1\" name=\"uploadtype\" class=\"checkbox\" onclick=\"toggleuploadmode(1)\"> <a href=\"#\" onclick=\"toggleuploadmode(1)\" title=\"Transload an image from a url\">URL</a>  
				<input type=\"radio\" id=\"toggle3\" name=\"uploadtype\" class=\"checkbox\" onclick=\"toggleuploadmode(3)\"> <a href=\"#\" onclick=\"toggleuploadmode(3)\" title=\"Upload multiple images\">Multiploader</a>
				<input type=\"radio\" id=\"toggle5\" name=\"uploadtype\" class=\"checkbox\" onclick=\"toggleuploadmode(5);\"> <a href=\"#\" title=\"" . SENDFILE . "\" onclick=\"toggleuploadmode(5);\" href=\"#\">File&nbsp;Exchange</a>
			</td>
		</tr>
		
		<tr>
			<td colspan=\"3\" nowrap=\"NOWRAP\">
	<div id=\"upfile\">
				<input type=\"file\" name=\"fileupload\" size=\"50\" style=\"height:20px;\" onchange=\"showoptions(this)\" id=\"fileupload\"/>
	</div>
	<div id=\"upurl\" style=\"display: none\"><input type=\"text\" id=\"fileupload\" value=\"Coller le lien de l'image ici\" style=\"color: #888;height:20px\"
	onfocus=\"focusfield(this)\" name=\"url\" size=\"50\">
	</div>
	<div id=\"upflash\" style=\"display: none\">
		<embed src=\"http://www.imageshack.us/uploader.swf\" 
        quality=\"high\" 
        bgcolor=\"$bgcolor2\" 
        width=\"386\" 
        height=\"70\" 
        name=\"uploader\" 
        id=\"uploader\" 
        align=\"middle\" 
        allowScriptAccess=\"sameDomain\" 
        type=\"application/x-shockwave-flash\" 
        pluginspage=\"http://www.macromedia.com/go/getflashplayer\"
        flashvars=\"maxAllowedFileSize=13145728\"/>
	</div>
			</td>
		</tr>
		
		
		<tr>
			<td align=\"center\" colspan=\"3\" style=\"padding:0;margin:0\">
    <div id=\"pipebytes\" style=\"display:none;padding:0;margin:0\">
            <br/><br/>
            <iframe id=\"fpb\" src=\"javascript:void(0)\" style=\"width:385px;height:220px;border:none\" scrolling=\"no\" frameborder=\"0\" hspace=\"0\" vspace=\"0\"></iframe>
    </div>
			</td>
		</tr>

		<tr>
			<td colspan=\"3\">
<table id=\"regtags\">
		<tr id=\"autoreg\" >
			<td><p>" . _EMAIL . ":</p></td>
			<td width=\"2\">&nbsp;</td>
			<td><input type=\"text\" name=\"email\" id=\"email\" size=\"30\" maxlength=\"100\"/></td>
		</tr>
		<tr id=\"autoregdesc\" >
			<td>&nbsp;</td>
			<td width=\"2\">&nbsp;</td>
			<td nowrap=\"NOWRAP\">
				<p><i>" . _TYPEEMAIL . "<br />(" . _VERIFEMAIL . ").</i></p>
			</td>
		</tr>
</table>
			</td>
		</tr>
</table>


				<input type=\"hidden\" name=\"MAX_FILE_SIZE\" value=\"13145728\">
				<input type=\"hidden\" name=\"refer\" value=\"http://reg.imageshack.us/content.php?page=rules\">
				<input type=\"hidden\" name=\"brand\" value=\"\">

<div id=\"resizeoptions\" style=\"padding-top: 5px; \">
				<input type=\"checkbox\" name=\"optimage\" id=\"optimage\" value=\"1\"  onclick=\"optsize.disabled=!this.checked\"> " . _RESIZEIMG . "? 
					<select name=\"optsize\" id=\"optsize\">
						<option value=\"100x100\" >100x75 (Avatar)</option>
						<option value=\"150x150\" >150x112 (" . _VIGNETTE . ")</option>
						<option value=\"320x320\" selected>320x240 (" . _SITEANDMAIL . ")</option>
						<option value=\"640x640\" >640x480 (" . _FORUMMESS . ")</option>
						<option value=\"800x800\" >800x600 (" . _MONITOR15 . ")</option>
						<option value=\"1024x1024\" >1024x768 (" . _MONITOR17 . ")</option>
						<option value=\"1280x1280\" >1280x1024 (" . _MONITOR19 . ")</option>
						<option value=\"1600x1600\" >1600x1200 (" . _MONITOR21 . ")</option>
						<option value=\"resample\" >" . _OPTIWITHOUTSIZE . "</option>
					</select><br />


				<input type=\"checkbox\" name=\"rembar\" id=\"rembar\" value=\"1\" > " . _REMOVESIZE . "
</div>

<div id=\"filetypeerror\" style=\"display: none\"> <b style=\"color: red;\">" . _ONLYONE . ":</b><br /></div>
						<p id=\"filetypeallowed\">" . _FILES . ": <b>Jpg, jpeg, png, gif, bmp, tif, tiff, swf</b> < <b>1.5 megabytes</b>.</p>
						<br/>
						<span id=\"butan_wrap\">
				<div align=\"center\"><input id=\"butan\" style=\"width:135px;border:2px solid #FF6600\" type=\"submit\" value=\"" . _SEND . "\" /></div>
				<input id=\"swfbutan\" style=\"width:135px;display:none;border:2px solid #FF6600\" type=\"button\" value=\"Start Upload!\" onclick=\"uploadstart()\"/>
    
</form>


      <script type=\"text/javascript\">
			var p_ct_aid  = 'imageshack';var p_ct_tmpl = 'upload2';
			var p_ct_url  = 'http://pmsrvr.com/click/display';
			function p_ct_rc(n) {
			n = 'p_ct_' + n + '=';var ca = document.cookie.split(';');
			for(var i=0;i < ca.length;i++) {
			var c = ca[i];while (c.charAt(0)==' ') c = c.substring(1,c.length);
			if (c.indexOf(n) == 0) return c.substring(n.length,c.length);
			}return '';
			}
			p_ct_url+='?pid='+p_ct_aid;p_ct_url+='&tmpl='+p_ct_tmpl;
			p_ct_url+='&seen='+p_ct_rc('seen');p_ct_url+='&click='+p_ct_rc('click');
			p_ct_url+='&rnd='+Math.floor(Math.random()*100000000);;
			document.write('<scr'+'ipt type=\"text/ja'+'vasc'+'ript\" src=\"'+p_ct_url+'\"></scr'+'ipt>');
	</script>

<p>" . _AVISF . "</p></div></div></body>\n";

		}
		
		    switch ($op)
    {
        case"index":
            index();
            break;

        case"form":
            form();
            break;

        default:
            index();
            break;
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