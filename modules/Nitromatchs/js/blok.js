/*
blok.js
Javascript concernant le bloc Nitromatchs :
- Vérification de la synchro
- Vérification de la version
*/
$(document).ready(init_blok);

function init_blok() {
	go_sync();
	go_msgs();
};


function go_sync() {
	if ( nm_do_sync == true )	// On fait la synchro que si y a besoin
	{
		$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/members/get_update", data: {}, dataType: 'xml', success:function(data){
			if($("response/msg", data).text() != "_OK") 
			{
			//	$('#div_get_update').html("<p>Vous devez <b><a href='index.php?file="+ModName+"&page=admin#remote-tab-4'>synchroniser votre Plugin</a></b><p>");
			//	$('#div_get_update').show();
				setTimeout(function(){$('#div_get_update').fadeOut('slow');}, 2000);
			}
			else
			{
				$('#div_get_update').html("Plugin synchronisé");
				setTimeout(function(){$('#div_get_update').fadeOut('slow');}, 2000);
			}
		}} );
	}
};

function go_msgs() {
	if ( nm_do_sync == true )	// On fait la synchro que si y a besoin
	{
		$.ajax({type:'POST', url:"index.php?file="+ModName+"&nuked_nude=api/msgs/msgs_get_update", data: {}, dataType: 'xml', success:function(data){
			if( $("response/msg", data).text() == "_OK" )
			{
				if( $("response/result", data).text() == "0")
				{
					$('#div_msgs_get_update').html("Vous n'avez pas de <a href='index.php?file="+ModName+"#remote-tab-3'>nouveaux messages</a>");
				}
				else
				{
					$('#div_msgs_get_update').html("<p>Vous avez <a href='index.php?file="+ModName+"#remote-tab-3'>"+$("response/result", data).text()+" Message(s).</a><p>");
				}
				
				$('#div_msgs_get_update').show();
			}
			else
			{
								
				$('#div_msgs_get_update').html("");
			}
		}} );
	}
};
