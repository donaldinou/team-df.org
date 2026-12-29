// JavaScript Document
function checkWarsData() {
  var ret = false;
  var mvp_player = document.getElementById('mvp_player').value;
  var lvp_player = document.getElementById('lvp_player').value;
  
  // playerslist
  var player1 = document.getElementById('player1').value;
  var player2 = document.getElementById('player2').value;
  var player3 = document.getElementById('player3').value;
  var player4 = document.getElementById('player4').value;
  var player5 = document.getElementById('player5').value;
  var player6 = document.getElementById('player6').value;
  //
  
  // get supplement players
  var player7 = '';
  if (document.getElementById('player7')) {
    player7 = document.getElementById('player7').value;
  }
  var player8 = '';
  if (document.getElementById('player8')) {
    player8 = document.getElementById('player8').value;
  }
  var player9 = '';
  if (document.getElementById('player9')) {
    player9 = document.getElementById('player9').value;
  }
  var player10 = '';
  if (document.getElementById('player10')) {
    player10 = document.getElementById('player10').value;
  }
  var player11 = '';
  if (document.getElementById('player11')) {
    player11 = document.getElementById('player11').value;
  }
  var player12 = '';
  if (document.getElementById('player12')) {
    player12 = document.getElementById('player12').value;
  }
  var player13 = '';
  if (document.getElementById('player13')) {
    player13 = document.getElementById('player13').value;
  }
  var player14 = '';
  if (document.getElementById('player14')) {
    player14 = document.getElementById('player14').value;
  }
  var player15 = '';
  if (document.getElementById('player15')) {
    player15 = document.getElementById('player15').value;
  }
  var player16 = '';
  if (document.getElementById('player16')) {
    player16 = document.getElementById('player16').value;
  }
  var player17 = '';
  if (document.getElementById('player17')) {
    player17 = document.getElementById('player17').value;
  }
  var player18 = '';
  if (document.getElementById('player18')) {
    player18 = document.getElementById('player18').value;
  }
  var player19 = '';
  if (document.getElementById('player19')) {
    player19 = document.getElementById('player19').value;
  }
  var player20 = '';
  if (document.getElementById('player20')) {
    player20 = document.getElementById('player20').value;
  }
  //
  
  var msgAlert = '';
  
  if (mvp_player != '' || lvp_player != '') {
    if (mvp_player == lvp_player) {
      msgAlert += '- Le joueur et le boulet du match sont identiques!\n';
    }
    
    if (mvp_player!= '' && mvp_player!=player1 && mvp_player!=player2 && mvp_player!=player3 &&
        mvp_player!=player4 && mvp_player!=player5 && mvp_player!=player6) {
      if ((player7!='' && mvp_player==player7)   || (player8!='' && mvp_player==player8)   ||
          (player9!='' && mvp_player==player9)   || (player10!='' && mvp_player==player10) ||
          (player11!='' && mvp_player==player11) || (player12!='' && mvp_player==player12) ||
          (player13!='' && mvp_player==player13) || (player14!='' && mvp_player==player14) ||
          (player15!='' && mvp_player==player15) || (player16!='' && mvp_player==player16) ||
          (player17!='' && mvp_player==player17) || (player18!='' && mvp_player==player18) ||
          (player19!='' && mvp_player==player19) || (player20!='' && mvp_player==player20)) {
        msgAlert += '';
      }
      else {
        msgAlert += '- Le joueur du match n\'a pas participé au match!\n';
      }
    }
    
    if (lvp_player!= '' && lvp_player!=player1 && lvp_player!=player2 && lvp_player!=player3 &&
        lvp_player!=player4 && lvp_player!=player5 && lvp_player!=player6) {
      if ((player7!='' && lvp_player==player7)   || (player8!='' && lvp_player==player8)   ||
          (player9!='' && lvp_player==player9)   || (player10!='' && lvp_player==player10) ||
          (player11!='' && lvp_player==player11) || (player12!='' && lvp_player==player12) ||
          (player13!='' && lvp_player==player13) || (player14!='' && lvp_player==player14) ||
          (player15!='' && lvp_player==player15) || (player16!='' && lvp_player==player16) ||
          (player17!='' && lvp_player==player17) || (player18!='' && lvp_player==player18) ||
          (player19!='' && lvp_player==player19) || (player20!='' && lvp_player==player20)) {
        msgAlert += '';
      }
      else {
        msgAlert += '- Le boulet du match n\'a pas participé au match!\n';
      }
    }
  }
  else {
    ret = true;
  }
  
  if (msgAlert == '') {
    ret = true;
  }
  else {
    alert(msgAlert);
  }
  
  return ret;
}


/**
 *
 */ 
function checkPollData() {
  var ret = false;
  var mvp_player = '';
  if (document.getElementById('mvp_player')) {
    mvp_player = document.getElementById('mvp_player').value;
  }
  var lvp_player = '';
  if (document.getElementById('lvp_player')) {
    lvp_player = document.getElementById('lvp_player').value;
  }
  
  var msgAlert = '';
  
  if (mvp_player != '' || lvp_player != '') {
    if (mvp_player == lvp_player) {
      msgAlert += '- Le joueur et le boulet du match sont identiques!\n';
    }
  }
  else {
    msgAlert += '- Vous n\avez sélectionné aucun joueur ou boulet du match\n';
  }
  
  if (msgAlert == '') {
    ret = true;
  }
  else {
    alert(msgAlert);
  }
  
  return ret;
}