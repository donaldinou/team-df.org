$(document).ready(init);

function init() {

	$('#container-5').tabs(parseInt(tab_selected),{remote:true, fxSlide: true, fxFade: true, fxSpeed:'fast', onShow:createCallback()});
	$('#dlg_wait').jqm({overlay: 0});

};

function createCallback(type,div,hidd) {
	return function(type,div,hidd) {
		if( div.id == "remote-tab-1" )
                    search_init();
		if( div.id == "remote-tab-2" )
                    manage_init();
                if( div.id == "remote-tab-3" )
                    msgs_get_list();
                if( div.id == "remote-tab-4" )
                    news_get_list();

	};
};





function showDlg(title, txt) {


	$('#span_title').html(title);
	$('#div_content').html(txt);
	$('#dlg_wait').jqmShow();
};

function hideDlg() {
	$('div', '#dlg_wait').css("max-width", "400px");
	$('#dlg_wait').jqmHide();
	$('#span_title').html('');
	$('#div_content').html('');
};

function showWaitMsg(txt, cible) {
	$('#'+cible).html("<div align='center'><i>"+txt+"</i><br/><br/><img src='modules/"+ModName+"/images/loader.gif'></div>");
};

/*
* Onglet 4
* Affichage des dernieres news
*/
function news_get_list() {

	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/get_news', data: {}, dataType: 'xml', success:function(data) {
		if( $("response/msg", data).text() == "_OK" ) {
			if( $("response/list/news", data).length == 0 ) {
				$('#div_news_list').html("<p><b>" + _t['_NEWS_NO'] + "</b></p>");
			}
			else {
				$('#div_news_list').html("<br/><br/>");
				var i=0;
				$("response/list/news", data).each(function() {
					$('#div_news_list').append("<table width='100%'><tr><td><b>"+ $("title",this).text() +"</b> <i>"+ $("date", this).text() +"</i></td><td align='right'><a href='javascript:news_show("+i+");'>"+ _t['_NM_DISPLAY'] +"</a></td></tr><tr  id='tr_news_"+i+"' style='display:none;'><td colspan='2'>"+ $("text", this).text() +"</td></table><hr width='100%' size='1'/>");
					i++;
				});
			}
		
		}
		else {
			$('#div_news_list').html("<p><b>" + _t['_NEWS_ERROR'] + "</b></p>");
		}
	}});
};

function news_show(news_id) {
	$('#tr_news_'+news_id).show();
};

/*
* Onglet 3
* Gestion des messages
*/

function msgs_get_list() {
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/msgs/list', data: {}, dataType: 'xml', success:function(data) {
		if( $("response/msg", data).text() == "_OK" ) {
			if( $("response/list/msg", data).length == 0 ) {
				$('#div_msgs_list').html("<p><b>" + _t['_MSGS_NO'] + "</b></p>");
			}
			else {
				
				var i=0;
				var str = "<br/><br/>";
				$("response/list/msg", data).each(function() {
					str += "<table width='100%'><tr><td><b>"+ $("title",this).text() +"</b> <i>"+ $("date", this).text() +"</i></td><td align='right'><a href='javascript:msgs_show("+$("id",this).text()+");' id='a_show_"+$("id",this).text()+"'>"+ _t['_NM_DISPLAY'] +"</a><a href='javascript:msgs_del("+$("id",this).text()+");' id='a_del_"+$("id",this).text()+"' style='display:none;'>"+ _t['_NM_DEL'] +"</a></td></tr><tr id='tr_txt_"+$("id",this).text()+"' style='display:none;'><td colspan='2'>"+ $("text", this).text() +"</td></table><hr width='100%' size='1'/>";
					
					
				});
				$('#div_msgs_list').html(str);
			}
		
		}
		else {
			$('#div_msgs_list').html("<p><b>" + _t['_MSGS_ERROR'] + "</b></p>");
		}
	}});
};


function msgs_show(id) {
	$("#a_del_"+id).show();
	$("#tr_txt_"+id).show();
	$("#a_show_"+id).hide();
};

function msgs_del(id) {
	var opt = {};
	opt['id'] = id;
	opt['confirm'] = 1;
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/msgs/destroy", data: opt, dataType: 'xml', success:function(data){msgs_get_list();}});
};


/*
* Onglet 1
* Recherche d'un match
*/


function search_init() {
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/members/get_date_format", data: {}, dataType: 'xml', success:function(data){
		if($("response/msg",data).text() == "_OK" ) {
			if($("response/dateformat",data).text() == "%Y/%m/%d")
				$.datePicker.setDateFormat('ymd','/');
			else if ($("response/dateformat",data).text() == "%m/%d/%Y")
				$.datePicker.setDateFormat('mdy','/');
			else 
				$.datePicker.setDateFormat('dmy','/');
		}
		else 
			$.datePicker.setDateFormat('ymd','/');
		 $('#date').datePicker();
	}} );
	
	$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/get_games", data: {}, dataType: 'xml', success:function(data) {
		var str = "<select id='game_id' name='game_id'>";
		$("response/list/game",data).each(function() {
			str += "<option value='"+ $("id", this).text() +"'>"+ $("name",this).text() +"</option>";
		});
		str += "</select>";
		$('#td_game').html(str);
		$('#game_id').change(search_reload_filters);
		$('#game_id').change(search_send_results);
		search_send_results();
	}});
	
	$('#date').change(search_send_results);
	$('#heure').change(search_send_results);
	$('#bton_match_save').click(search_match_create_confirm);
	$("input[@name='serv']").click(reload_info_serv);
};

function search_reload_filters() {
	id = $('#game_id').val();
	if ( id != '-1' ) {
		showDlg(_t['_NM_PLEASE_WAIT'], _t['_SEARCH_OPT_LOADING']);
		
		$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/get_gameprefs", data: {id: id}, dataType: 'xml', success:function(data) {
			if( $("response/msg",data).text() == "_OK" ) {
				if( $("response/list/filter", data).length > 0 ) {
					var str = "<table width='90%' border='0' align='center'>";
					$("response/list/filter", data).each(function()  {
						str += "<tr><td width='40%' align='right'>"+ $("name", this).text() +" : </td>";
						str += "<td align='left'><select class='gamepref' size='1' id='"+ $("id", this).text() +"'>";
						str += "<option value='-1'>"+_t['_SEARCH_OPT_DONTCARE'] +"</option>";
						$("values/value",this).each(function() {
							str += "<option value='"+ $(this).text() +"'>"+ $(this).text() +"</option>";
						});
						str += "</select></td></tr>";
					});
					str += "</table>";
					$('#div_gameprefs').html(str);
					$('.gamepref').change(search_send_results);
				}
				else {
					var str = "<b>"+ _t['_SEARCH_OPT_NO'] +"</b>";
					$('#div_gameprefs').html(str);
				}
			}
			else {
				var str = "<b>"+ _t['_SEARCH_OPT_ERROR'] +"</b>";
				$('#div_gameprefs').html(str);
			}
			
			hideDlg();
		}});
		
	}
};

function search_send_results() {
	var opt = {};
	$('#div_results').html(_t['_NM_PLEASE_WAIT']);
	$('.gamepref').each(function(i) {
		opt['gp['+this.id+']'] = this.value;
	});
	opt["date"] = $('#date').val();
	opt["hour"] = $('#heure').val();
	opt["game_id"] = $('#game_id').val();
	
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/search', data: opt, dataType: 'xml', success:function(data){search_get_results(data);}});
};

function search_get_results(data) {
	if( $("response/msg",data).text() == "_OK" ) {
		str = "<table width='100%' align='center' border='0'>";
		
		if( $("response/list/match",data).length > 0 )
		{
			str += "<tr><th align='center'><b>"+ _t['_NM_DATE'] +"</b></th><th align='center'><b>"+ _t['_NM_GAME'] +"</b></th><th align='center'><b>"+ _t['_NM_TEAM'] +"</b></th><th>"+ _t['_NM_SERVER'] +"</th><th align='center'><b>&nbsp;</b></th>";
			$("response/list/match",data).each(function() {
				
				if ( $("team/url", this).text() == '' ) {
					team_url = '#';
					team_id = "teamnolink"+$("id", this).text();
				}
				else {
					team_url = $("team/url", this).text();
					team_id = "team"+$("id", this).text();
				}
			
				str += "<tr><td align='center'><a href=\"javascript:popup_send_show_match("+$("id:first", this).text()+", 'search');\" id='search_match_"+$("id:first", this).text()+"' class='mylink'>"+$("date", this).text()+"</a></td>";
				
				str += "<td align='center'>"+$("game/name", this).text()+"</td>";
				
				str += "<td align='center'><a href=\"javascript:popup_send_show_team("+$("id:first", this).text()+","+$("team/id", this).text()+", 'search');\" id='search_match_"+$("id:first", this).text()+"_team_"+$("team/id", this).text()+"' class='mylink'>"+$("team/name", this).text()+"</a></td>";
				
				if ( $("server", this).text() == "true" ) {
					str+= "<td align='center'><img src='modules/"+ModName+"/images/rond_vert.png' alt='"+ _t['_NM_SERVER'] +" ON' title='"+ _t['_NM_SERVER'] +" ON'/></td>";
					flag_serv = true;
				}
				else {
					str+= "<td align='center'><img src='modules/"+ModName+"/images/rond_rouge.png' alt='"+ _t['_NM_SERVER'] +" OFF' title='"+ _t['_NM_SERVER'] +" OFF'/></td>";
					flag_serv = false;
				}
				str += "<td align='center'><a href='javascript:search_match_accept_confirm("+$("id:first", this).text()+",\""+$("team/name", this).text()+"\", \""+$("date", this).text()+"\", "+flag_serv+");'>"+ _t['_SEARCH_MATCH_ACCEPT'] +"</a></td></tr>";
			});
			str += "</table>";
			$('#div_results').html(str);
			JT_init();
		}
		else {
			$('#div_results').html("<p><b>"+ _t['_SEARCH_RESULT_NO'] +"</b></p>");
		}
		
	}
	else {
		$('#div_results').html("<p><b>"+ _t['_SEARCH_RESULT_ERROR'] +"</b></p>");
	}
};

function search_match_accept_confirm(id, team, date, server) {
	if ( server == true )
		str_serv = "<input type='hidden' size='1' id='server' value='' />";
	else
		str_serv = _t['_SEARCH_MATCH_ACCEPT_SERVIP'] +" :<br/><input type='text' size='21' id='server' value='"+def_server+"' /><br/>"+ _t['_NM_PASSWORD'] + " : <br/><input type='text' size='12' id='server_password' value='' /><br/><br/>";
	
	showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], "<p align='center'>"+ _t['_NM_PLEASE_WAIT'] +"</p>");
			
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/teams/mylist', data:{xml:'true'}, dataType: 'xml', success:function(data){
		
		if( $("response/msg", data).text() == "_OK" ) {
			if( $("response/list/team", data).length > 0 ) {
				str_team = _t['_SEARCH_MATCH_ADD_CHOOSETEAM'] + "<br/>"+ _t['_NM_TEAM'] +" : <select id='team' size='1'>";
				$("response/list/team",data).each(function() {
					str_team += "<option value='"+$("id",this).text()+"'>"+$("name",this).text()+"</option>";
				});
				
				str_team += "</select>";
				showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'],"<p>"+ _t['_SEARCH_MATCH_ACCEPT_CONFIRM1'] + " "+ date+ " "+ _t['_SEARCH_MATCH_ACCEPT_CONFIRM2'] +" "+ team +" ?</p><p align='center'>"+str_team+"</p><p align='center'>"+str_serv+"<p align='center'><a href='javascript:search_match_send_accept("+id+");'>"+ _t['_NM_YES'] +"</a><br/><a href='javascript:hideDlg();'>"+ _t['_NM_NO'] +"</a></p>");
			}
			else {
				showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], "<p>"+ _t['_SEARCH_MATCH_ADD_NOTEAM'] +"</p><p align='center'><a href='index.php?file="+ModName+"&page=admin#remote-tab-2'>"+ _t['_ADMIN_TEAM_CREATE'] +"</a><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
			}
				
		}
		else {
		
			showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], "<p>"+ _t['_ADMIN_TEAM_ERROR'] +"</p><p align='center'><b>"+$('response/error',data).text()+"</b><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
		}
	}});
	
};

function search_match_send_accept(id) {
	opt = {};
	opt['id'] = id;
	opt['team'] = $('#team').val();
	opt['server'] = $('#server').val();
	opt['server_password'] = $('#server_password').val();
	showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_SEARCH_MATCH_ACCEPT_LOADING']);
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/accept', data:opt, dataType: 'xml', success:function(data){search_match_get_accept(data);}});
};

function search_match_get_accept(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_SEARCH_MATCH_ACCEPT_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
	}
	else {
		showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_SEARCH_MATCH_ACCEPT_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};


function search_match_create_confirm() {
	
	if( $('#date').val().length < 4  || $('#heure').val() == "-1"  ) {
		showDlg(_t['_SEARCH_MATCH_ADD'], "<p>"+ _t['_SEARCH_MATCH_ADD_ERRORDATE'] +"</p><p align='center'><a href='javascript:hideDlg();'>"+ _t['_NM_CORRECT_ERRORS'] +"</a></p>");
		return;
	}
	if ( $('#game_id').val() == "-1" ) {
		showDlg(_t['_SEARCH_MATCH_ADD'], "<p>"+ _t['_SEARCH_MATCH_ADD_ERRORGAME'] +"</p><p align='center'><a href='javascript:hideDlg();'>"+ _t['_NM_CORRECT_ERRORS'] +"</a></p>");
		return;
	}
	showDlg(_t['_SEARCH_MATCH_ADD'], "<p align='center'>"+ _t['_NM_PLEASE_WAIT'] +"</p>");
	
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/teams/mylist', data:{xml:'true'}, dataType: 'xml', success:function(data){
		
		if( $("response/msg", data).text() == "_OK" ) {
			if( $("response/list/team", data).length > 0 ) {
				str_team = _t['_SEARCH_MATCH_ADD_CHOOSETEAM'] + "<br/>"+ _t['_NM_TEAM'] +" : <select id='team' size='1'>";
				$("response/list/team",data).each(function() {
					str_team += "<option value='"+$("id",this).text()+"'>"+$("name",this).text()+"</option>";
				});
				showDlg(_t['_SEARCH_MATCH_ADD'], "<div align='center' id='div_team'></div><p align='center'><a href='javascript:search_match_send_create();'>"+ _t['_NM_CONTINUE'] +"</a><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
				str_team += "</select>";
				$('#div_team').html(str_team);
			}
			else {
				showDlg(_t['_SEARCH_MATCH_ADD'], "<p>"+ _t['_SEARCH_MATCH_ADD_NOTEAM'] +"</p><p align='center'><a href='index.php?file="+ModName+"&page=admin#remote-tab-2'>"+ _t['_ADMIN_TEAM_CREATE'] +"</a><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
			}
				
		}
		else {
		
			showDlg(_t['_SEARCH_MATCH_ADD'], "<p>"+ _t['_ADMIN_TEAM_ERROR'] +"</p><p align='center'><b>"+$('response/error',data).text()+"</b><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
		}
	}});
	
	
};

function search_match_send_create() {
	var opt = {};
	$('.gamepref').each(function(i)	{
		opt['gp['+this.id+']'] = this.value;
	});
	opt["date"] = $('#date').val();
	opt["hour"] = $('#heure').val();
	opt["game_id"] = $('#game_id').val();
	opt["team_id"] = $('#team').val();
	if ( $("input:radio")[0].checked == true ) {
		opt['server_ip'] = $('#server_ip').val();
		opt['server_password'] = $('#server_password').val();
	}
	else
		opt['server_ip'] = "";

	showDlg(_t['_SEARCH_MATCH_ADD'], _t['_SEARCH_MATCH_ADD_LOADING']);
	
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/create', data:opt, dataType: 'xml', success:function(data){search_match_get_create(data);}} );
};

function search_match_get_create(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_SEARCH_MATCH_ADD'], _t['_SEARCH_MATCH_ADD_SUCCES'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
		$('#date').val("");
		$('#game').val("-1");
		$('#heure').val("-1");
		search_reload_filters();
		$('.gamepref').each(function(i) {
			this.selectedIndex = 0;
		});
		search_get_results();
	}
	else {
		showDlg(_t['_SEARCH_MATCH_ADD'], _t['_SEARCH_MATCH_ADD_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};


/*
* Onglet 2
* Gestion des Matchs
*/

function manage_init() {
	showWaitMsg(_t['_MANAGE_LOADING'] , 'div_mymatch');
	showWaitMsg(_t['_MANAGE_LOADING'] , 'div_other');
	manage_send_mymatch();
	manage_send_other();
};


function manage_send_mymatch() {
	str_mymatch = '';
	str_mymatch = "<table width='100%' border='0'><tr><td colspan='2'><div class='gestion_title'>"+ _t['_MANAGE_MYMATCH_TITLE'] +"</div></td></tr>";
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/mylist', data: {}, dataType: 'xml', success:function(data){manage_get_mymatch(data);}});
}
// Affiche la liste des matchs
function manage_get_mymatch(data) {
	if( $("response/msg", data).text() == "_OK" ) {
	
		if( $("response/list/match",data).length > 0 ) {
		// Pour chaque match
		$("response/list/match", data).each(function()
		{

			match_id = $('id:first', this).text();
			str_mymatch += "<td><b>"+ _t['_NM_MATCH'] +" "+ _t['_NM_DATE_PREFIX'] +" <i><a href=\"javascript:popup_send_show_match("+match_id+",'mymatch');\" id='mymatch_match_"+match_id+"'>"+$("date:first", this).text()+"</a></i></b>";
			if( $('server:first', this).text().length == 0 ) {
				str_mymatch += " ( "+ _t['_NM_SERVER'] +" OFF ) ";
				match_serv = false;
			}
			else {
				str_mymatch += " (  "+ _t['_NM_SERVER'] +" ON : " + $('server:first', this).text() + ", " + _t['_NM_PASSWORD'] + " : <b>" + $('server_password:first', this).text() + "</b>)";
				match_serv = true;
			}
			
			str_mymatch += "</td><td align='right'><a  href='javascript:manage_cancel_match_confirm("+match_id+", \""+$('date', this).text()+"\");'>"+ _t['_NM_CANCEL'] +"</a></td></tr>";
			
			if( $("offers/offer", this).length == 0 ) {
				
				str_mymatch+= "<tr><td colspan='2' style='padding-top:3px;'><img class='gestion_img' src='modules/"+ModName+"/images/moins.png'>"+ _t['_MANAGE_NO_OFFERS'] +"</td></tr>";
			}
			else {
				
				match_status = "";
				match_status = $('status', this).text();
				disp_div = "visible";
				img = "moins"
				str_expand =""
				if( match_status == "WAIT_OPP" ) {
					img = "plus";
					disp_div = "none";
					str_expand = "<a href='javascript:manage_switch_answer("+match_id+");'><img id='img_rep"+match_id+"' class='gestion_img' border='0' src='modules/"+ModName+"/images/"+img+".png'>"+_t['_NM_THERE_ARE']+" "+$("offers/offer", this).length+" "+_t['_NM_ANSWERS']+".</a>";
				}
				if ( match_status == "WAIT_DATE" ) {
					str_expand = "<img id='img_rep"+$('id', this).text()+"' class='gestion_img' border='0' src='modules/"+ModName+"/images/"+img+".png'>"+_t['_NM_PENDING'];
				}
				if ( match_status == "WAIT_VAL" ) {
					str_expand = "<img id='img_rep"+$('id', this).text()+"' class='gestion_img' border='0' src='modules/Nitromatchs/images/"+img+".png'>"+ _t['_NM_PLAYED'];
				}
				str_mymatch+= "<tr><td colspan='2' style='padding-top:3px;'>"+str_expand+"<div style='display:"+disp_div+";padding-left:15px;' id='div_rep"+match_id+"'>";
				$("offers/offer", this).each(function()	{
					if( match_status == "WAIT_OPP" ) {
						str_mymatch += "<a href='javascript:manage_accept_offer_confirm("+match_id+","+$('id:first', this).text()+", \""+$('team/name', this).text()+"\");'>"+ _t['_SEARCH_MATCH_ACCEPT']+"</a> - ";
					}
					if( match_status == "WAIT_VAL" ) {
						str_mymatch += "<a href='javascript:manage_valid_confirm("+match_id+", \""+$('team/name', this).text()+"\");'>"+_t['_NM_VALID']+"</a> - ";
					}
					
					
					str_mymatch += "<a href=\"javascript:popup_send_show_team("+$("id:first", this).text()+","+$("team/id", this).text()+", 'mymatch');\" id='mymatch_match_"+$("id:first", this).text()+"_team_"+$("team/id", this).text()+"' class='mylink'>"+$("team/name", this).text()+"</a>";
					
					if ( match_serv == false) {
						if( $('server', this).text().length == 0 )
							str_mymatch += ", <b>"+ _t['_NM_SERVER'] +" OFF</b>";
						else
						{
							str_mymatch += ", <b>"+ _t['_NM_SERVER'] +" ON</b>";
							if ( match_status == "WAIT_DATE" )
								str_mymatch += " : " + $('server', this).text() + ", " + _t['_NM_PASSWORD'] + " : <b>" + $('server_password', this).text() + "</b>";
						}
					}
					str_mymatch += "<br/>";
				});
				str_mymatch += "</div></td></tr>";
			} // Fin si il y a des reponses
		});// Fin pour chaque match
		}
		else {
			str_mymatch += "<tr><td colspan='2' align='center'>Vous n'avez pas de matchs en cours.</td></tr>";
		}
	
	}else {
		str_mymatch += "<tr><td colspan='2'><div class='gestion_msg'>"+$('error',data).text()+"</div></td></tr>";
	}
	str_mymatch += "</table>";
	$('#div_mymatch').html(str_mymatch);	
};

function manage_switch_answer(id) {
	if( $('#div_rep'+id).is(":hidden") ) {
		$('#div_rep'+id).show();
		$('#img_rep'+id).attr("src", "modules/"+ModName+"/images/moins.png");
	}
	else {
		$('#div_rep'+id).hide();
		$('#img_rep'+id).attr("src", "modules/"+ModName+"/images/plus.png");
	}
};

function manage_accept_offer_confirm(id, rep, name) {
	showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'],"<p>"+_t['_MANAGE_OFFER_ACCEPT1']+" "+name+" ?</p><div align='center'><a href='javascript:hideDlg();'>"+_t['_NM_NO']+"</a><br/><a href='javascript:manage_send_accept_offer("+id+", "+rep+");'>"+_t['_NM_YES']+"</a></div>");
};
function manage_send_accept_offer(id, rep) {
	opt = {};
	opt['id'] = rep;
	showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_MANAGE_OFFER_LOADING']);
	
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/confirm', data: {id: rep}, dataType: 'xml', success:function(data){manage_get_accept_offer(data);}});

};
function manage_get_accept_offer(data) {

	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_MANAGE_OFFER_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
		manage_init();
	}
	else {
		showDlg(_t['_SEARCH_MATCH_ACCEPT_TITLE'], _t['_MANAGE_OFFER_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}

};

function manage_valid_confirm( id, name) {
	str = "<p>"+ _t['_MANAGE_VALID1'] + " "+name+", "+_t['_MANAGE_VALID2']+" : </p><p align='center'><select id='level' name='level'><option value='-1' >"+_t['_NM_LEVEL']+"</option><option value='1' >"+_t['_POPUP_MATCH_NBLOW']+"</option><option value='2' >"+_t['_POPUP_MATCH_NBMID']+"</option><option value='3' >"+_t['_POPUP_MATCH_NBHIGH']+"</option></select></p>";
	str += "<p>"+_t['_MANAGE_VALID3']+" : </p><p align='center'><select id='fairplay' name='fairplay'><option value='-1' >"+_t['_POPUP_MATCH_NBFAIRPLAY']+"</option><option value='0' >0 - "+_t['_MANAGE_VALID_FP0']+"</option><option value='1' >1 - "+_t['_MANAGE_VALID_FP1'] +"</option><option value='2'>2 - "+_t['_MANAGE_VALID_FP2'] +"</option><option value='3' >3 - "+_t['_MANAGE_VALID_FP3'] +"</option><option value='4' >4 - "+_t['_MANAGE_VALID_FP4'] +"</option></select></p>";
	str += "<p align='center'><a href='javascript:manage_send_valid("+id+");'>"+_t['_NM_VALID']+"</a><br/><a href='javascript:hideDlg();'>"+_t['_NM_CANCEL']+"</a></p>";
	showDlg(_t['_MANAGE_VALID_TITLE'],str);
};
function manage_send_valid(id) {
	opt = {};
	opt['id'] = id;
	opt['fairplay'] = $('#fairplay').val();
	opt['level'] = $('#level').val();
	showDlg(_t['_MANAGE_VALID_TITLE'], _t['_MANAGE_VALID_LOADING']);
	
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/valider', data:opt, dataType: 'xml', success:function(data){manage_get_valid(data)}});	
};

function manage_get_valid(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_MANAGE_VALID_TITLE'], _t['_MANAGE_VALID_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
		manage_init();
	}
	else {
		showDlg(_t['_MANAGE_VALID_TITLE'], _t['_MANAGE_VALID_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};

function manage_cancel_match_confirm(id, date) {
	showDlg(_t['_MANAGE_CANCELMATCH_TITLE'],"<p>"+_t['_MANAGE_CANCELMATCH1']+" "+date+" ?</p><div align='center'><a href='javascript:hideDlg();'>"+_t['_ADMIN_OOPS']+"</a><br/><a href='javascript:manage_send_cancel_match("+id+");'>"+_t['_NM_CONTINUE']+"</a></div>");
};
function manage_send_cancel_match(id, date, conf) {

	opt = {};
	opt['id'] = id;
	opt['confirm'] = 1;
		
	showDlg(_t['_MANAGE_CANCELMATCH_TITLE'], _t['_MANAGE_CANCELMATCH_LOADIND']);
		
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/destroy', data:opt, dataType: 'xml', success:function(data){manage_get_cancel_match(data)}});	
};
function manage_get_cancel_match(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_MANAGE_CANCELMATCH_TITLE'], _t['_MANAGE_CANCELMATCH_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
		manage_init();
	}
	else {
		showDlg(_t['_MANAGE_CANCELMATCH_TITLE'], _t['_MANAGE_CANCELMATCH_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};

function manage_send_other() {
	str_other = "";
	str_other = "<table width='100%' border='0'><tr><td colspan='2'><div class='gestion_title'>"+_t['_MANAGE_OTHER_TITLE']+"</div></td></tr>";
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/list', data: {}, dataType: 'xml', success:function(data){manage_get_other(data);}});

};

function manage_get_other(data) {
	if( $("response/msg", data).text() == "_OK") {
		if( $("response/list/match",data).length > 0 ) {
		// Pour chaque match
		$("response/list/match", data).each(function() { 

			str_other += "<td><b>"+ _t['_NM_MATCH'] +" "+ _t['_NM_DATE_PREFIX'] +" <i><a href=\"javascript:popup_send_show_match("+$("matchid", this).text()+",'other');\" id='other_match_"+$("matchid", this).text()+"'>"+$("date", this).text()+"</a></i></b> "+_t['_MANAGE_VERSUSTEAM'] + " ";
			
			str_other += "<a href=\"javascript:popup_send_show_team("+$("matchid", this).text()+","+$("team/id", this).text()+", 'other');\" id='other_match_"+$("matchid", this).text()+"_team_"+$("team/id", this).text()+"' class='mylink'>"+$("team/name", this).text()+"</a></td>";

			if( $('status', this).text() == "WAIT_OPP") {
				str_other += "</td><td align='right'><a  href='javascript:manage_cancel_offer_confirm("+$('offerid', this).text()+", \""+$('date', this).text()+"\");'>"+_t['_NM_CANCEL']+"</a></td></tr><tr><td colspan='2' style='padding-top:3px;'>";
				str_other += "<img class='gestion_img' border='0' src='modules/"+ModName+"/images/moins.png'>"+_t['_MATCH_WAIT_CONF'];
			}
			if( $('status', this).text() == "WAIT_DATE") {
				
				str_other += "</td><td align='right'><a  href=\"javascript:manage_cancel_match_confirm("+$('matchid', this).text()+", '"+$('date', this).text()+"');\">"+_t['_NM_CANCEL']+"</a></td></tr><tr><td colspan='2' style='padding-top:3px;'>";
				str_other += "<img class='gestion_img' border='0' src='modules/"+ModName+"/images/moins.png' alt='Moins'>"+_t['_NM_PENDING'];
				if ( $('server', this).text().length > 0 ) {
					str_other += " ( "+_t['_NM_SERVER']+" ON : " + $('server', this).text() + ", " + _t['_NM_PASSWORD'] + " : <b>" + $('server_password', this).text() + "</b> )";
				}
			}
			if( $('status', this).text() == "WAIT_VAL") {

				str_other += "</td><td align='right'><a href='javascript:manage_valid_confirm("+$('matchid', this).text()+", \""+$('team/name', this).text()+"\", 0);'>"+_t['_NM_VALID']+"</a></td></tr><tr><td colspan='2' style='padding-top:3px;'>";
				str_other += "<tr><td colspan='2' style='padding-top:3px;'><img class='gestion_img' border='0' src='modules/"+ModName+"/images/moins.png'>" +_t['_MATCH_WAIT_VAL'];
			}
			
			str_other += "</td></tr>";
			
		});
		}
		else {
			str_other += "<tr><td colspan='2' align='center'>Vous n'avez repondu a aucune proposition de match</td></tr>";
		}
	} // Si ya une erreur
	else {
		str_other += "<tr><td colspan='2'><div class='gestion_msg'>"+$('error',data).text()+"</div></td></tr>";
	}
	
	$('#div_other').html(str_other);

};


function manage_cancel_offer_confirm(id, date) {
	showDlg(_t['_MANAGE_CANCELOFFER_TITLE'],"<p>"+ _t['_MANAGE_CANCELOFFER'] +" "+date+" ? </p><div align='center'><a href='javascript:hideDlg();'>"+_t['_ADMIN_OOPS']+"</a><br/><a href='javascript:manage_send_cancel_offer("+id+");'>"+_t['_NM_CONTINUE']+"</a></div>");
};
function manage_send_cancel_offer(id) {
	opt = {};
	opt['id'] = id;
	opt['confirm'] = 1;
	showDlg(_t['_MANAGE_CANCELOFFER_TITLE'], _t['_MANAGE_CANCELOFFER_LOADING']);
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/destroy_offer', data: opt, dataType: 'xml', success:function(data){manage_get_cancel_offer(data);}});
};
function manage_get_cancel_offer(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_MANAGE_CANCELOFFER_TITLE'], _t['_MANAGE_CANCELOFFER_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
		manage_init();
	}
	else {
		showDlg(_t['_MANAGE_CANCELOFFER_TITLE'], _t['_MANAGE_CANCELOFFER_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};

/*
* Les fonctions gerant les popups permettant d'afficher le detail d'un match ou d'une team
*/

function popup_send_show_match(match_id, prefix) {
	var opt = {id: match_id};
	myPopup(prefix+'_match_'+match_id, 'index.php?file='+ModName+'&nuked_nude=api/matches/popup', opt, popup_get_show_match, _t['_NM_PLEASE_WAIT'], 250);
}

function popup_get_show_match(data) {
	if( $("response/msg",data).text() == "_OK") {
		var str = "<table width='250' border='0'>";
		
		str += "<tr><td colspan='2' align='center'><b>"+$("response/match/game/name",data).text()+"</b></td></tr>";
		str += "<tr><td colspan='2' align='right'>"+ _t['_NM_MATCH'] +" "+ _t['_NM_DATE_PREFIX'] +" <b>"+$("response/match/date",data).text()+"</b></td></tr>";
		
		if( $("response/match/server",data).text() == "false" )
			str += "<tr><td colspan='2' align='right'>"+ _t['_POPUP_MATCH_SERV_NOTAVAILABLE'] +"</td></tr>";
		else
			str += "<tr><td colspan='2' align='right'>"+ _t['_POPUP_MATCH_SERV_AVAILABLE'] +"</td></tr>";
		
		str += "<tr><td colspan='2'>&nbsp;</td></tr>";
		
		if( $("response/match/filters/filter",data).length > 0 ) {
			$("response/match/filters/filter",data).each(function() {
				str += "<tr><td width='55%' align='right'>"+$("name", this).text()+" : </td><td><b>"+$("value", this).text()+"</b></td></tr>";
			});
		}
		else
			str += "<tr><td colspan='2' align='center'>"+ _t['_POPUP_MATCH_NOFILTER'] +"</td></tr>";
		
		str += "<tr><td colspan='2'>&nbsp;</td></tr>";
		str += "<tr><td colspan='2' align='center'><a href=\"javascript:popup_match_send_comm("+$("response/match/id:first",data).text()+");\">"+$("response/match/nbcomments", data).text() +" "+ _t['_POPUP_MATCH_COMM'] +"</a></td></tr>";
		str += "<tr><td colspan='2' align='center'><a href='javascript:popup_match_add_comm_form("+$("response/match/id:first",data).text()+");'>"+ _t['_POPUP_MATCH_ADDCOMM'] +"</td></tr>";
		str += "</table>";
		return str;
	}
	else {
		return _t['_SEARCH_MATCH_NOTFOUND'];
	}
};

function popup_match_send_comm(match_id) {
	opt = {};	
	opt['id'] = match_id;
	$('div', '#dlg_wait').css("max-width", "800px");
	showDlg(_t['_POPUP_MATCH_COMM'], "<iframe src='index.php?file="+ModName+"&nuked_nude=comments&id="+match_id+"' frameborder='0'  width='100%' height='250'></iframe><p align='center'><a href='javascript:hideDlg();'>"+_t['_NM_CONTINUE'] +"</a></p>");
}
	
function popup_send_show_team(match_id,team_id,prefix) {
	var opt = {id: team_id};
	myPopup(prefix+'_match_'+match_id+'_team_'+team_id, 'index.php?file='+ModName+'&nuked_nude=api/teams/show', opt, popup_get_show_team, _t['_NM_PLEASE_WAIT'], 200);
};

function popup_get_show_team(data) {
	if( $("response/msg",data).text() == "_OK") {
		var str = "<table border='0' width='200'>";
		str += "<tr><td colspan='2' align='center'><b>"+  $("response/team/name",data).text() +"</b></td></tr>";
		str += "<tr><td width='60' align='right'>"+ _t['_INSTALL_3_TAG'] +" : </td><td>"+ $("response/team/tag",data).text() +"</td></tr>";
		str += "<tr><td width='60' align='right'>"+ _t['_NM_COUNTRY'] +" : </td><td>"+ $("response/team/country",data).text() +"</td></tr>";
		str += "<tr><td width='60' align='right'>"+ _t['_INSTALL_3_IRC'] +" : </td><td>"+ $("response/team/irc",data).text() +"</td></tr>";
		
		if( $("response/team/url",data).text().length > 0 && $("response/team/url",data).text() != "http://" )
			str += "<tr><td colspan='2' align='center'><a href='"+ $("response/team/url",data).text() +"' target='_blank'><b>"+ $("response/team/url",data).text() +"</b></a></td></tr>";
		str += "<tr><td colspan='2'>&nbsp;</td></tr>";
		
		str += "<tr><td colspan='2' align='center'><b>"+ $("response/team/nbmatch",data).text() +" "+ _t['_POPUP_MATCH_NBPLAY'] +"</b></td></tr>";
		str += "<tr><td colspan='2' align='center'><b>"+ _t['_POPUP_MATCH_NBFAIRPLAY'] +" : "+ $("response/team/nbfairplay",data).text() +"</b></td></tr>";
		
		str += "</table><table border='0' width='200'>";
		str += "<tr><td align='right' width='180'>"+ _t['_POPUP_MATCH_NBLOW'] +" : </td><td>"+ $("response/team/nblow",data).text() +"</td</tr>";
		str += "<tr><td align='right' width='180'>"+ _t['_POPUP_MATCH_NBMID'] +" : </td><td>"+ $("response/team/nbmid",data).text() +"</td</tr>";
		str += "<tr><td align='right' style='width:180px;'>"+ _t['_POPUP_MATCH_NBHIGH'] +" : </td><td>"+ $("response/team/nbhigh",data).text() +"</td></tr>";
		
		str += "</table>";
		return str;
	}
	else {
		return _t['_SEARCH_TEAM_NOTFOUND'];
	}
};

function popup_match_add_comm_form(match_id) {
	showDlg(_t['_POPUP_MATCH_ADDCOMM'], "<p align='center'><textarea cols='50' rows='6' name='com_text' id='com_text'></textarea></p><p align='center'><a href='javascript:popup_match_send_add_comm("+match_id+");'>"+ _t['_POPUP_MATCH_ADDCOMM'] + "</a><br/><a href='javascript:hideDlg();'>"+ _t['_NM_CANCEL'] +"</a></p>");
};

function popup_match_send_add_comm(match_id) {
	opt = {};
	opt['id'] = match_id;
	opt['text'] = $('#com_text').val();
	showDlg(_t['_POPUP_MATCH_ADDCOMM'], _t['_POPUP_MATCH_ADDCOMM_LOADING']);
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/matches/create_comment', data: opt, dataType: 'xml', success:function(data){popup_match_get_add_comm(data);}});
};
function popup_match_get_add_comm(data) {
	if($("response/msg", data).text() == "_OK" ) {
		showDlg(_t['_POPUP_MATCH_ADDCOMM'], _t['_POPUP_MATCH_ADDCOMM_SUCCESS'] +"<br/><div style='text-align:center;'><a href='javascript:hideDlg();'>"+ _t['_NM_CONTINUE'] +"</a></div>");
	}
	else {
		showDlg(_t['_POPUP_MATCH_ADDCOMM'], _t['_POPUP_MATCH_ADDCOMM_FAIL'] +" :<br/>");
		var i = 1;
		$("response/error",data).each( function() {
			$('#div_content').html($('#div_content').html() + "<p>"+ _t['_NM_ERROR'] +" #" + i + " : " + $(this).text() + "</p>");
			i++;
		});
		$('#div_content').html($('#div_content').html() + "<div style='text-align:center;'><a href='javascript:hideDlg()'>"+_t['_NM_CORRECT_ERRORS'] +"</a></div>");
	}
};


 function reload_info_serv() {
	$("input[@name='serv']:checked").val() == 0 ? $("#info_serv").show('slow') : $("#info_serv").hide('slow');
	$("input[@name='serv']:checked").val() == 0 ? $("#ip_serv").hide('slow') : $("#ip_serv").show('slow');
};
