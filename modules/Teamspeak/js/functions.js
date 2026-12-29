<?php
// JavaScript Document
/**
 * Nuked-KlaN - PHP Portal 
 * http://www.nuked-klan.org   
 * ----------------------------------------------------------------------
 * @copyright : This program is free software. you can redistribute it and/or modify 
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License.
 * ----------------------------------------------------------------------
 * @name : Teamspeak Module
 * @author : Idea of GoOmY and speed. Remade by Donald_Duck
 * @version 4.2.1 
 * @description : See who's connected on teamspeak
 * @todo :
 */
 
 /**
  * Added in version 4.2.1
  */
?>
<script type="text/javascript">
  function empty(chaine) {
    if (chaine=="" || chaine==0 || chaine=="0" || chaine==null || chaine==false || chaine.valueOf==0)	
      return true;
    else
      return false;
  }
  
  function changeDisplayedServer(value) {
    var redirect = ' index.php?file=Teamspeak&id=' + value.toString();
    document.location.href = redirect;
  }
</script>
