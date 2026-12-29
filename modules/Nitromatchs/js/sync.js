
function launch_sync(event) {
	$('#go_sync').hide('fast');
	div = $('#sync');
	$('#'+event.data.cible).html("<a href='"+event.data.url+"'>Continuer</a>");
	div.html(_t['_SYNC_BEGIN'] + "<br/>");
	div.html(div.html() + _t['_SYNC_BEGIN_COUNTRIES'] + "<br/>");
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/get_countries&force_update=true&html=true', dataType: 'html', data:{}, success:function(data){
		
		div.html(div.html() + _t['_SYNC_SAVE_COUNTRIES'] + "<br/>");
		
		$.post("index.php?file="+ModName+"&nuked_nude=admin/sync_countries", { pays: data } , function(data)	{
			if( data.indexOf("_OK")  > -1  )
				div.html(div.html() + "<b>"+_t['_SYNC_COUNTRIES_SUCCESS']+"</b><br/>");
			else
				div.html(div.html() + _t['_SYNC_COUNTRIES_FAIL']+"<br/>");
			check_end_sync(event.data.url, event.data.cible);
		});
		
	}});
		
	div.html(div.html() + _t['_SYNC_BEGIN_GAMES'] + "<br/>");
	$.ajax({type:'POST', url:'index.php?file='+ModName+'&nuked_nude=api/get_games&force_update=true&html=true', dataType: 'html', data:{}, success:function(data){
		div.html(div.html() + _t['_SYNC_SAVE_GAMES'] + "<br/>");
		
		$.post("index.php?file="+ModName+"&nuked_nude=admin/sync_games", { games: data } , function(data)	{
			if( data.indexOf("_OK") > -1 )
				div.html(div.html() + "<b>"+_t['_SYNC_GAMES_SUCCESS']+"</b><br/>");
			else
				div.html(div.html() + _t['_SYNC_GAMES_FAIL']+"<br/>");
		});
	}});

};

function check_end_sync(url, cible) {
	//$('#'+cible).html("<a href='"+url+"'>Continuer</a>");
};

