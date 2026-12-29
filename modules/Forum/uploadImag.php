<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
			<script type="text/javascript" src = "http://www.imageshack.us/scripts/common/common.js" ></script>
			<script type="text/javascript" src="http://www.imageshack.us/scripts/tooltips/fxtooltips.js"></script>
			<script type="text/javascript" src="http://www.imageshack.us/scripts/yui/YAHOO.js"></script>
			<script type="text/javascript" src="http://www.imageshack.us/scripts/yui/connection.js"></script>
		</head>


<body cstyle="font-size: 12px;font-family: Tahoma, Verdana, sans-serif;text-decoration: none;margin: 0;"><div align="center" style="margin-top: 15px;"><img src="../Forum/images/imageshack.png" /></div>
		<div style="margin-top: 15px; margin-left: 20px;"><form method="post" action="http://load.imageshack.us/" enctype="multipart/form-data" target="_self" onsubmit="return checkemail()" id="upform">
		<script type="text/javascript" src="/scripts/common/magicbutton.js"></script>

<table align="center" cellspacing="0" cellpadding="0" border="0" style="width:100%">
		<tr>
			<td align="center" colspan="3" nowrap="NOWRAP"> 
				<input type="radio" id="toggle0" name="uploadtype" class="checkbox" onclick="toggleuploadmode(0)" checked> <a href="#" onclick="toggleuploadmode(0)" title="Upload an image">Image</a> 
				<input type="radio" id="toggle1" name="uploadtype" class="checkbox" onclick="toggleuploadmode(1)"> <a href="#" onclick="toggleuploadmode(1)" title="Transload an image from a url">URL</a>  
				<input type="radio" id="toggle3" name="uploadtype" class="checkbox" onclick="toggleuploadmode(3)"> <a href="#" onclick="toggleuploadmode(3)" title="Upload multiple images">Multiploader</a>
				<input type="radio" id="toggle5" name="uploadtype" class="checkbox" onclick="toggleuploadmode(5)"> <a href="#" onclick="toggleuploadmode(5)" title="Envoyer un fichier à un ami"  href="#">File&nbsp;Exchange</a>
			</td>
		</tr>
		
		<tr>
			<td colspan="3" nowrap="NOWRAP">
	<div align="center" id="upfile">
				<input type="file" name="fileupload" size="50" style="height:20px;" onchange="showoptions(this)" id="fileupload"/>
	</div>
	<div id="upurl" style="display: none"><input type="text" id="fileupload" value="Coller le lien de l'image ici" style="color: #888;height:20px"
	onfocus="focusfield(this)" name="url" size="50">
	</div>
	<div id="upvideo" style="display: none">
				<input type="text" value="" disabled="DISABLED" size="50" style="height:20px"/>&nbsp;<script type="text/javascript">_magic_button('height:20px;width:70px;background-color:#cccccc;')</script>
	</div>
	<div id="upflash" style="display: none">
		<embed src="http://www.imageshack.us/uploader.swf" 
        quality="high" 
        bgcolor="$bgcolor2" 
        width="386" 
        height="70" 
        name="uploader" 
        id="uploader" 
        align="middle" 
        allowScriptAccess="sameDomain" 
        type="application/x-shockwave-flash" 
        pluginspage="http://www.macromedia.com/go/getflashplayer"
        flashvars="maxAllowedFileSize=13145728"/>
	</div>
			</td>
		</tr>
		
		
		<tr>
			<td align="center" colspan="3" style="padding:0;margin:0">
    <div id="pipebytes" style="display:none;padding:0;margin:0">
            <br/><br/>
            <iframe id="fpb" src="javascript:void(0)" style="width:385px;height:220px;border:none" scrolling="no" frameborder="0" hspace="0" vspace="0"></iframe>
    </div>
			</td>
		</tr>

		<tr>
			<td colspan="3">
<table id="regtags">
		<tr id="autoreg" >
			<td><p>Email:</p></td>
			<td width="2">&nbsp;</td>
			<td><input type="text" name="email" id="email" size="30" maxlength="100"/></td>
		</tr>
		<tr id="autoregdesc" >
			<td>&nbsp;</td>
			<td width="2">&nbsp;</td>
			<td nowrap="NOWRAP">
				<p><i>Entrez votre adresse email pour vous inscrire à l'upload<br />(Puis vérifiez vos e-mails pour votre enregistrement).</i></p>
			</td>
		</tr>
</table>
			</td>
		</tr>
</table>


				<input type="hidden" name="MAX_FILE_SIZE" value="13145728">
				<input type="hidden" name="refer" value="http://reg.imageshack.us/content.php?page=rules">
				<input type="hidden" name="brand" value="">

<div id="resizeoptions" style="padding-top: 5px; ">
				<input type="checkbox" name="optimage" id="optimage" value="1"  onclick="optsize.disabled=!this.checked"> Redimensionner l'image? 
					<select name="optsize" id="optsize">
						<option value="100x100" >100x75 (Avatar)</option>
						<option value="150x150" >150x112 (Vignette)</option>
						<option value="320x320" selected>320x240 (Pour les sites et les mails)</option>
						<option value="640x640" >640x480 (Pour les forums)</option>
						<option value="800x800" >800x600 (Moniteur 15")</option>
						<option value="1024x1024" >1024x768 (Moniteur 17")</option>
						<option value="1280x1280" >1280x1024 (Moniteur 19")</option>
						<option value="1600x1600" >1600x1200 (Moniteur 21")</option>
						<option value="resample" >Optimiser sans redimensionner</option>
					</select><br />


				<input type="checkbox" name="rembar" id="rembar" value="1" >Supprimer la barre taille / résolution de la vignette?
</div>

<div id="filetypeerror" style="display: none"> <b style="color: red;">Merci de sélectionner seulement un type de fichiers supporté:</b><br /></div>
						<p id="filetypeallowed">Fichiers autorisés: <b>Jpg, jpeg, png, gif, bmp, tif, tiff, swf</b> < <b>1.5 megabytes</b>.</p>
						<br/>
						<span id="butan_wrap">
				<div align="center"><input id="butan" style="width:135px;border:2px solid #FF6600" type="submit" value="Envoyer" /></div>
				<input id="swfbutan" style="width:135px;display:none;border:2px solid #FF6600" type="button" value="Start Upload!" onclick="uploadstart()"/>
    
</form>

<script type="text/javascript">
    toggleuploadmode(0);
</script>


      <script type="text/javascript">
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
			document.write('<scr'+'ipt type="text/ja'+'vasc'+'ript" src="'+p_ct_url+'"></scr'+'ipt>');
	</script>

</div></div>
</body>
</html>
