function myPopup(id, myurl, opt, func, msg, size) {
	// Si l'event existe pas, on l'ajoute
	if( $("*").index( $('#mypopup_'+id)[0] ) == -1 ) {
		div = $("<div class='mypopup' id='mypopup_"+id+"'></div>");
		var myleft = getAbsoluteLeft(id) + getElementWidth(id) + 5;
		var mytop = getAbsoluteTop(id) + 2;
		myleft+='px';
		mytop +='px';
		div.css({zIndex:50, position:'absolute', width:size+'px' ,left:myleft, top:mytop});
		div.appendTo('body');
		div.html(msg);
		//div.show();
		$.ajax({type:'POST', url:myurl, data: opt, dataType: 'xml', success:function(data){
			div.css({width:size+'px'});
			div.html(func(data));
			div.css({width:size+'px'});
		}});
	}
	else
		$('#mypopup_'+id).toggle();
};


// Functions from the JTip Plugin for JQuery ( By Cody Lindley (http://www.codylindley.com) )
function getElementWidth(objectId) {
	x = document.getElementById(objectId);
	return x.offsetWidth;
}

function getAbsoluteLeft(objectId) {
	// Get an object left position from the upper left viewport corner
	o = document.getElementById(objectId)
	oLeft = o.offsetLeft            // Get left position from the parent object
	while(o.offsetParent!=null) {   // Parse the parent hierarchy up to the document element
		oParent = o.offsetParent    // Get parent object reference
		oLeft += oParent.offsetLeft // Add parent left position
		o = oParent
	}
	return oLeft
}

function getAbsoluteTop(objectId) {
	// Get an object top position from the upper left viewport corner
	o = document.getElementById(objectId);
	oTop = 0;
	if(o.offsetParent) {
	  o = o.offsetParent;
	}
	while(o) { // Parse the parent hierarchy up to the document element
		oTop += o.offsetTop; // Add parent top position
		o = o.offsetParent;
	}
	return oTop
}