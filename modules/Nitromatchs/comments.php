<?php
global $file, $language, $theme, $bgcolor3;
include_once("modules/$file/libs/divers.php");
?>
<html>
	<head><meta/><title></title>
	<script type="text/javascript" src="modules/<?= $file ?>/js/jquery.js"></script>
	<script type="text/javascript" src="modules/<?= $file ?>/lang/<?= $language ?>.lang.js"></script>
	<?php
	echo "<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/" . $theme . "/style.css\" />";
	echo_css();
	?>
	<script type="text/javascript">
	function send_req() {
		opt = {};
		opt['id'] = <?= $_GET['id'] ?>;
		$.ajax({type:'POST', url:'index.php?file=<?= $file ?>&nuked_nude=api/matches/list_comments', data: opt, dataType: 'xml', success:function(data){get_comm(data);}});
	}
	
	function get_comm(data) {
		var str_pop = "";
		if( $("response/msg", data).text() == "_OK") {
			if( $("response/list/comment", data).length > 0 ) {
				str_pop += "";
				$("response/list/comment", data).each(function(){
					str_pop += "<p><b>"+ $("author",this).text() +"</b>  <i>"+_t['_NM_DATE_PREFIX'] + " "+ $("date",this).text() +"</i><br/>" +$("text",this).text()+ "<br/><hr height='1' width='80%'/></p>";
				});
				
			}
			else {
				str_pop += "<p align='center'>"+_t['_POPUP_MATCH_COMM_NO'] +"</p>";
			}
		}
		else {
			str_pop += "<p align='center'>"+_t['_POPUP_MATCH_COMM_FAIL'] +"</p>";
		};
		$('#div_comments').html(str_pop);
	}
	$(document).ready(send_req);
	</script>
	</head><body style="background-color:<?= $bgcolor3 ?>;"><div id='div_comments'>Loading...</div></body>
</html>