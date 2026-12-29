<?php
class ArrayListDatabase extends ArrayList 
{
  var $buffer;
  var $levelAssociation;
  
  function ArrayListDatabase()
  {
    $this->buffer = new StringBuilder();
    $this->levelAssociation = 0;
    ArrayList::ArrayList();
  }
  
  function getLevelAssociation()
  {
    return $this->levelAssociation;
  }
}

?>