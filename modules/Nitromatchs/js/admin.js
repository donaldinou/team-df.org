$(document).ready(init_admin);
var old_div;
function init_admin() {
 	$('#container-5').tabs(1,{remote:true, fxSlide: true, fxFade: true, fxSpeed:'fast', onShow:createCallback()});
	$('#container-5').triggerTab(1)
	$('#dlg_wait').jqm({overlay: 0});
};

function createCallback(type,div,hidd) {
	return function(type,div,hidd) {
		if( div.id == "remote-tab-1" )
			member_init();
		if( div.id == "remote-tab-2" )
			team_init();
		if( div.id == "remote-tab-3" )
			init_nk();
		if( div.id == "remote-tab-4" )
			init_maint();

	};
};


function showDlg(title, txt) {
	$('#span_title').html(title);
	$('#div_content').html(txt);
	$('#dlg_wait').jqmShow();
};

function hideDlg() {
	$('#dlg_wait').jqmHide();
	$('#span_title').html('');
	$('#div_content').html('');
};



/*
* Gestion du compte MatchMonitor
*/

function member_init() {
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_ADMIN_MEMBER_LOADING']);
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=members_show", data: {}, dataType: 'xml', success:function(data){member_get_show(data);}});
};

function member_get_show(data) {
	hideDlg();
	if( $("response/msg", data).text() == "_OK" ) {

		$('#div_member').html("<br/><br/>");
		var str = "";
		str += "<table width='90%' align='center' border='0'>";
		str += "<tr id='tr_login'><td align='right' width='50%'><b>"+ _t['_INSTALL_2_LOGIN'] + "</b> : </td><td id='td_login'>"+ $("response/member/login",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_LANGUAGE'] + "</b> : </td><td id='td_language'>"+ $("response/member/language",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_TIMEZONE'] + "</b> : </td><td id='td_time_zone'>"+ $("response/member/timezone",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_DATEFORMAT'] + "</b> : </td><td id='td_date_format'>"+ $("response/member/dateformat",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_TIMEFORMAT'] + "</b> : </td><td id='td_time_format'>"+ $("response/member/timeformat",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'>"+ _t['_INSTALL_2_NICKNAME'] + " : </td><td id='td_nickname'>"+ $("response/member/nickname",data).text() +"</td></tr>";
		str += "<tr><td align='right' width='50%'>"+ _t['_INSTALL_2_EMAIL'] + " : </td><td id='td_email'>"+ $("response/member/email",data).text() +"</td></tr>";
		str += "<tr><td colspan='2'>&nbsp;</td></tr>";
		str += "<tr id='tr_buttons'><td align='center'><input type='button' id='member_update' value='" + _t['_ADMIN_MEMBER_UPDATE'] + "' /></td><td align='center'><input type='button' id='member_delete' value='" + _t['_ADMIN_MEMBER_DELETE'] + "' /></td>";
		str += "</table>";
		$('#div_member').html(str);
		$('#member_delete').click(member_delete_confirm);
		$('#member_update').click(member_update_form);
		
	}
	else {
		$('#div_member').html("<p><b>" + _t['_ADMIN_MEMBER_ERROR'] + "</b></p><p align='center'>"+ $("response/error",data).text() +"</p>");
	}
};


function member_delete_confirm() {
	showDlg(_t['_ADMIN_MEMBER_DELETE_TITLE'],'<p>'+ _t['_ADMIN_MEMBER_DELETE_TXT'] + "</p><div align='center'><a href='javascript:hideDlg();'>" + _t['_ADMIN_OOPS'] + "</a><br/><a href='javascript:member_send_delete();'>" + _t['_ADMIN_MEMBER_DELETE'] + "</a></div>");
};

function member_send_delete() {
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_ADMIN_MEMBER_DELETE_LOADING']);
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=members_destroy", data: {confirm: "1"}, dataType: 'xml', success:function(data){member_get_delete(data);}});
};

function member_get_delete(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_ADMIN_MEMBER_DELETE_TITLE'], _t['_ADMIN_MEMBER_DELETE_SUCCESS'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:hideDlg();>"+_t['_NM_CONTINUE'] + "</a></div>");
		
	}
	else {
		var txt = "<p>"+_t['_ADMIN_MEMBER_DELETE_FAIL']+"</p>";
		var i = 1;
		$("response/error",data).each( function() {
			txt = txt + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>";
			i++;
		});
		showDlg(_t['_ADMIN_MEMBER_DELETE_TITLE'], txt + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS']+"</a></div>" );
	}
};

function member_update_form() {	
	old_div = $('#div_member').html();
	var old_language = $('#td_language').html();
	var old_time_zone = $('#td_time_zone').html();
	$('#td_language').html("<img src='modules/"+ModName+"/images/loader.gif' width='50' height='12' alt='Loading' />");
	$('#td_time_zone').html("<img src='modules/"+ModName+"/images/loader.gif' width='50' height='12' alt='Loading' />");
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=get_languages", data: {}, dataType: 'xml', success:function(data){
		if($("response/msg",data).text() == "_OK" ) {
			var sel = "<select id='language' name='language'>";
			sel += "<option value='-1'>"+_t['_INSTALL_2_LANGUAGE']+"</option>";
			$("response/list/language",data).each(function() {
				if( old_language == $("name", this).text() )
					sel += "<option value='"+$("id", this).text()+"' selected>"+$("name", this).text()+"</option>";
				else
					sel += "<option value='"+$("id", this).text()+"'>"+$("name", this).text()+"</option>";
			});
			sel += "</select>";
			$('#td_language').html(sel);
		}
	}});
		
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=get_time_zone", data: {}, dataType: 'xml', success:function(data){
		if($("response/msg",data).text() == "_OK" ) {
		var sel = "<select id='time_zone' name='time_zone'>";
		sel += "<option value='-1'>"+_t['_INSTALL_2_TIMEZONE']+"</option>";
		$("response/list/timezone",data).each(function() {
			if( old_time_zone == $("value", this).text() )
				sel += "<option value='"+$("name", this).text()+"' selected>"+$("value", this).text()+"</option>";
			else
				sel += "<option value='"+$("name", this).text()+"'>"+$("value", this).text()+"</option>";
		});
		
		sel += "</select>";
		$('#td_time_zone').html(sel+"<span id='img_timezone' style='vertical-align:middle;'></span>");
	}
	}});
	
	
	$('#tr_login').after("<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_PASSWORDCONF'] + "</b> : </td><td><input type='password' name='password_new_confirmation' id='password_new_confirmation' size='12' /></td></tr>");
	$('#tr_login').after("<tr><td align='right' width='50%'><b>"+ _t['_INSTALL_2_PASSWORD'] + "</b> : </td><td><input type='password' name='password_new' id='password_new' size='12' /></td></tr>");
	
	old_date_format = $('#td_date_format').html();
	str_df = '<select name="date_format" id="date_format">'
	if( old_date_format == "Continental" )
		str_df += '<option value="Continental" selected>Continental - Jour/Mois/Annee</option>';
	else
		str_df += '<option value="Continental">Continental - Jour/Mois/Annee</option>';
		
	if( old_date_format == "English" )
		str_df += '<option value="English" selected>Anglais - Mois/Jour/Annee</option>';
	else
		str_df += '<option value="English">Anglais - Mois/Jour/Annee</option>';
	if( old_date_format == "Unicode")
		str_df += '<option value="Unicode" selected>Unicode - Annee/Mois/Jour</option>';
	else
		str_df += '<option value="Unicode">Unicode - Annee/Mois/Jour</option>';
	str_df += '</select>';
	$('#td_date_format').html(str_df);
	
	old_time_format = $('#td_time_format').html();
	str_tf = '<select name="time_format" id="time_format">';
	if( old_time_format.indexOf("24h") > -1 )
		str_tf += '<option value="24h" selected>24h</option><option value="12h">12h AM/PM</option>';
	else
		str_tf += '<option value="24h">24h</option><option value="12h" selected>12h AM/PM</option>';
	str_tf += '</select>'
	$('#td_time_format').html(str_tf);
	
	$('#td_nickname').html("<input type='text' name='nickname' id='nickname' size='12' value=\""+ $('#td_nickname').html() +"\"/>");
	
	$('#td_email').html("<input type='text' name='email' id='email' size='12' value=\""+ $('#td_email').html() +"\"/>");
	
	$('#tr_buttons').html("<td align='center'><input type='button' value='" + _t['_ADMIN_MEMBER_UPDATE'] + "' id='member_send_update'/></td><td align='center'><input type='button' value='" + _t['_NM_CANCEL'] + "' id='member_cancel_update'/></td>");
	$('#member_cancel_update').click(member_cancel_update);
	$('#member_send_update').click(member_send_update);
};

function member_cancel_update() {
	$('#div_member').html(old_div);
	$('#member_delete').click(member_delete_confirm);
	$('#member_update').click(member_update_form);
};

function member_send_update() {
	var opt = {};
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_ADMIN_MEMBER_UPDATE_LOADING'])
	opt["password_new"] = $('#password_new').val();
	opt["password_new_confirmation"] = $('#password_new_confirmation').val();
	opt["date_format"] = $('#date_format').val();
	opt["time_format"] = $('#time_format').val();
	opt["nickname"] = $('#nickname').val();
	opt["time_zone"] = $('#time_zone').val();
	opt["email"] = $('#email').val();
	opt["language"] = $('#language').val();
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=admin&op=members_update', data: opt, dataType: 'xml', success:function(data){member_get_update(data);}});
};

function member_get_update(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_ADMIN_MEMBER_UPDATE'], _t['_ADMIN_MEMBER_UPDATE_SUCCESS'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:member_init();\">"+_t['_NM_CONTINUE'] + "</a></div>");
		
	}
	else {
		var txt = "";
		var i = 1;
		txt += "<p>" + _t['_ADMIN_MEMBER_UPDATE_FAIL'] + "</p>";
		$("response/error",data).each( function() {
			txt = txt + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>";
			i++;
		});
		showDlg(_t['_ADMIN_MEMBER_UPDATE'], txt + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS']+"</a></div>" );
	}	
};


/*
* Gestion des teams
*/


function team_init() {
	showDlg(_t['_NM_PLEASE_WAIT'],_t['_ADMIN_TEAM_LOADING']);
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=teams_mylist", data: {}, dataType: 'xml', success:function(data){team_get_mylist(data);}});
};

function team_get_mylist(data) {
	hideDlg();
	if( $("response/msg", data).text() == "_OK" ) {
		if( $("response/list/team",data).length > 0 ) {
			var str = "<br/>";
			$("response/list/team",data).each(function() {
				str += "<table width='100%' id='table_team_"+ $('id', this).text() +"'><tr><td align='center' width='100%'><b id='b_team_name_"+$('id', this).text() +"'>"+ $('name', this).text() +"</b></td><td><a id='a_team_show_"+ $('id', this).text() +"' href=\"javascript:team_send_show('"+ $('id', this).text() +"');\">"+ _t['_NM_DISPLAY'] +"</a></td></tr></table>";
			});
		}
		else {
			var str = "<p>" + _t['_ADMIN_TEAM_NO'] + "</p>";
		}
		
		str += "<br/><div align='center'><a href='javascript:team_create_form();'><b>"+ _t['_ADMIN_TEAM_CREATE'] +"</b></a></div>";
		$('#div_team').html(str);

	}
	else {
		$('#div_team').html("<p><b>" + _t['_ADMIN_TEAM_ERROR'] + "</b></p><p align='center'>"+ $("response/error",data).text() +"</p>");
	}
};

function team_send_show(team_id) {
	showDlg(_t['NM_PLEASE_WAIT'], _t['_ADMIN_TEAM_SHOW_LOADING'] );
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=teams_show", data: {id: team_id}, dataType: 'xml', success:function(data){team_get_show(data);}});
};

function team_get_show(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		hideDlg();
		id = $("response/team/id", data).text();
		$('#a_team_show_'+id).hide();
		var str = "<table width='100%'>";
		str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_TAG'] + " : </td><td width='50%' id='td_team_tag_"+ id +"'>" + $("response/team/tag", data).text() + "</td></tr>";
		str += "<tr><td width='50%' align='right'>"+ _t['_NM_COUNTRY'] + " : </td><td width='50%' id='td_team_country_"+ id +"'>" + $("response/team/country", data).text() + "</td></tr>";
		str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_IRC'] + " : </td><td width='50%' id='td_team_irc_"+ id +"'>" + $("response/team/irc", data).text() + "</td></tr>";
		str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_URL'] + " : </td><td width='50%' id='td_team_url_"+ id +"'>" + $("response/team/url", data).text() + "</td></tr>";
		str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_LOGO'] + " : </td><td width='50%' id='td_team_logo_"+ id +"'>" + $("response/team/logo", data).text() + "</td></tr>";
		str += "<tr><td width='50%' align='right'>"+ _t['_NM_EMAIL'] + " : </td><td width='50%' id='td_team_email_"+ id +"'>" + $("response/team/email", data).text() + "</td></tr>";
		
		str += "<tr><td colspan='2'>&nbsp;</td></tr>";
		
		str += "<tr><td align='center'><input type='button' value='" + _t['_ADMIN_TEAM_UPDATE'] + "' id='team_update_form_"+id+"'/></td><td align='center'><input type='button' value='" + _t['_ADMIN_TEAM_DELETE'] + "' id='team_delete_confirm_"+id+"'/></td></tr>"
		
		
		str += "</table><hr width='100%' size='1'/><br/>";
		$('#table_team_'+id).after(str);
		$("#team_delete_confirm_"+id).bind("click", {team_id: id, team_name: $("response/team/name", data).text() }, team_delete_confirm);
		$("#team_update_form_"+id).bind("click", {team_id: id }, team_update_form);

	}
	else {
		showDlg(_t['_ADMIN_TEAM_TITLE'], _t['_ADMIN_TEAM_SHOW_ERROR'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:hideDlg();\">"+_t['_NM_CONTINUE'] + "</a></div>");
	}
};

function team_delete_confirm(event) {
	showDlg(_t['_ADMIN_TEAM_DELETE_TITLE'] + " " + event.data.team_name,'<p>'+ _t['_ADMIN_TEAM_DELETE_TXT'] + "</p><div align='center'><a href='javascript:hideDlg();'>" + _t['_ADMIN_OOPS'] + "</a><br/><a href=\"javascript:team_send_delete('"+ event.data.team_id +"');\">" + _t['_ADMIN_TEAM_DELETE'] + "</a></div>");
};

function team_send_delete(team_id) {
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_ADMIN_TEAM_DELETE_LOADING']);
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=teams_destroy", data: {confirm: "1", id: team_id}, dataType: 'xml', success:function(data){team_get_delete(data);}});
};

function team_get_delete(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_ADMIN_TEAM_DELETE_TITLE'], _t['_ADMIN_TEAM_DELETE_SUCCESS'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:hideDlg();team_init()>"+_t['_NM_CONTINUE'] + "</a></div>");
		
	}
	else {
		var txt = "<p>"+_t['_ADMIN_TEAM_DELETE_FAIL']+"</p>";
		var i = 1;
		$("response/error",data).each( function() {
			txt = txt + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>";
			i++;
		});
		showDlg(_t['_ADMIN_TEAM_DELETE_TITLE'], txt + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS']+"</a></div>" );
	}
};

function team_create_form() {	

	var str = "<table width='90%'>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_NAME'] +" : </td><td><input type='text' name='name' id='name' size='12' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_TAG'] +" : </td><td><input type='text' name='name' id='tag' size='12' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_NM_COUNTRY'] +" : </td><td id='td_country'><img src='modules/"+ModName+"/images/loader.gif' width='50' height='12' alt='Loading' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_IRC'] +" : </td><td><input type='text' name='irc' id='irc' size='30' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_URL'] +" : </td><td><input type='text' name='url' id='url' size='30' value='http://' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_LOGO'] +" : </td><td><input type='text' name='logo' id='logo' size='30' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_NM_EMAIL'] +" : </td><td><input type='text' name='logo' id='email' size='30' /></td></tr>";
	str += "<tr><td colspan='2'>&nbsp;</td></tr>";
	
	str += "<tr><td align='center'><input type='button' value='" + _t['_ADMIN_TEAM_CREATE'] + "' id='team_send_create'/></td><td align='center'><input type='button' value='" + _t['_NM_CANCEL'] + "' id='team_cancel_create'/></td></tr>"
			
	str += "</table>";
	$('#div_team').html(str);
	
	$('#team_cancel_create').click(team_init);
	$('#team_send_create').click(team_send_create);
	
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=get_countries", data: {}, dataType: 'xml', success:function(data){
		if( $("response/msg",data).text() == "_OK" ) {
			var sel = "<select id='country' name='country'>";
			sel += "<option value='-1'>"+_t['_NM_COUNTRY']+"</option>";
			$("response/list/country",data).each(function() {
				sel += "<option value='"+$("id", this).text()+"'>"+$("name", this).text()+"</option>";
			});
		
		sel += "</select>";
		$('#td_country').html(sel+"<span id='img_country' style='vertical-align:middle;'></span>");
	}
	}});
};

function team_send_create() {
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_INSTALL_3_WAIT_CREATE']);
	var opt = {};
	opt['name'] = $('#name').val();
	opt['tag'] = $('#tag').val();
	opt['country'] =$('#country').val();
	opt['irc'] = $('#irc').val();
	opt['url'] = $('#url').val();
	opt['logo'] = $('#logo').val();
	opt['email'] = $('#email').val();

	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=admin&op=teams_create', data: opt, dataType: 'xml', success:function(data){team_get_create(data);}});
};

function team_get_create(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_INSTALL_3_CREATE_SUCCESS'], _t['_INSTALL_3_CREATE_SUCCESS_TXT'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:team_init();\">"+_t['_NM_CONTINUE'] + "</a></div>");
		
	}
	else {
		var txt = "";
		var i = 1;
		$("response/error",data).each( function() {
			txt = txt + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>";
			i++;
		});
		showDlg(_t['_INSTALL_3_CREATE_FAIL'], txt + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS']+"</a></div>" );
	}
};


function team_update_form(event) {
	var id = event.data.team_id;
	var str = "<table width='90%'>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_NAME'] +" : </td><td><input type='text' name='name' id='name' size='12' value=\""+ $('#b_team_name_'+id).html() +"\"/></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_TAG'] +" : </td><td><input type='text' name='name' id='tag' size='12' value=\""+ $('#td_team_tag_'+id).html() +"\"//></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_NM_COUNTRY'] +" : </td><td id='td_team_country'><img src='modules/"+ModName+"/images/loader.gif' width='50' height='12' alt='Loading' /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_IRC'] +" : </td><td><input type='text' name='irc' id='irc' size='30' value='"+ $('#td_team_irc_'+id).html() +"'//></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_URL'] +" : </td><td><input type='text' name='url' id='url' size='30' value='"+ $('#td_team_url_'+id).html() +"'/ /></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_INSTALL_3_LOGO'] +" : </td><td><input type='text' name='logo' id='logo' size='30' value='"+ $('#td_team_logo_'+id).html() +"'//></td></tr>";
	str += "<tr><td width='50%' align='right'>"+ _t['_NM_EMAIL'] +" : </td><td><input type='text' name='logo' id='email' size='30' value='"+ $('#td_team_email_'+id).html() +"'//></td></tr>";
	str += "<tr><td colspan='2'>&nbsp;</td></tr>";
	
	str += "<tr><td align='center'><input type='button' value='" + _t['_ADMIN_TEAM_UPDATE'] + "' id='team_send_update'/></td><td align='center'><input type='button' value='" + _t['_NM_CANCEL'] + "' id='team_cancel_udpate'/></td></tr>"
	

			
	str += "</table>";
	var old_country = $('#td_team_country_'+id).html()
	$('#div_team').html(str);
	$('#team_cancel_udpate').click(team_init);
	$('#team_send_update').bind('click', {team_id: id}, team_send_update);
	
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=admin&op=get_countries", data: {}, dataType: 'xml', success:function(data){
		if($("response/msg",data).text() == "_OK" ) {
		var sel = "<select id='country' name='country'>";
		sel += "<option value='-1'>"+_t['_NM_COUNTRY']+"</option>";
		$("response/list/country",data).each(function() {
			if( old_country == $("name", this).text() )
				sel += "<option value='"+$("id", this).text()+"' selected>"+$("name", this).text()+"</option>";
			else
				sel += "<option value='"+$("id", this).text()+"'>"+$("name", this).text()+"</option>";
		});
		
		sel += "</select>";
		$('#td_team_country').html(sel);
	}
	}});
};

function team_send_update(event) {
	showDlg(_t['_NM_PLEASE_WAIT'], _t['_ADMIN_TEAM_UPDATE_LOADING']);
	var opt = {};
	opt['id'] = event.data.team_id;
	opt['name'] = $('#name').val();
	opt['tag'] = $('#tag').val();
	opt['country'] =$('#country').val();
	opt['irc'] = $('#irc').val();
	opt['url'] = $('#url').val();
	opt['logo'] = $('#logo').val();
	opt['email'] = $('#email').val();

	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=admin&op=teams_update', data: opt, dataType: 'xml', success:function(data){team_get_update(data);}});
};

function team_get_update(data) {
	if( $("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_ADMIN_TEAM_UPDATE'], _t['_ADMIN_TEAM_UPDATE_SUCCESS'] + "<br/><div style=\"text-align:center;\"><a href=\"javascript:team_init();\">"+_t['_NM_CONTINUE'] + "</a></div>");
		
	}
	else {
		var txt = "";
		var i = 1;
		txt += "<p>" + _t['_ADMIN_TEAM_UPDATE_FAIL'] + "</p>";
		$("response/error",data).each( function() {
			txt = txt + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>";
			i++;
		});
		showDlg(_t['_ADMIN_TEAM_UPDATE'], txt + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS']+"</a></div>" );
	}	
};

/*
* Gestion des options NK
*/

function init_nk() {
	$('#tr_defserver').Tooltip({  track: false,  delay: 0 });
	$('#tr_deftab').Tooltip({  track: false,  delay: 0 });
	$('#nk_save').click(nk_send_prefs);
};

function nk_send_prefs() {
	var opt = {};
	showDlg(_t['NM_PLEASE_WAIT'], _t['_ADMIN_NK_LOADING']);
	//opt['autoadd'] = $('#autoadd')[0].checked;
	opt['server'] = $('#server').val();
	opt['def_tab'] = $('#def_tab').val();
	$.post("index.php?file="+ModName+"&nuked_nude=admin/nk&op=save", opt , function(data){ showDlg( _t['_ADMIN_NK_SAVE'], _t['_ADMIN_NK_SAVE_TXT'] + "<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>"); } );
};

function init_maint() {
	$('#go_sync').click(launch_sync);
};


