<?php

class PcfgCommandPlayers extends MetaModel
{
  var $id_player;
  var $id_command;
  var $value;
  
  function PcfgCommandPlayers()
  {
    MetaModel::MetaModel();
  
    $this->id_player = '';
    $this->id_command = 0;
    $this->value = '';
  }
  
  function load($id_player=0, $id_command=0)
  {
    MetaModel::MetaModel();
    
    global $PDO_NUKED;
    $return = true;
    
    $id_player = (empty($id_player)) ? $this->id_player : $id_player;
    $id_command = (empty($id_command)) ? $this->id_command : $id_command;
    
    if (!empty($id_player) && !empty($id_command))
    {
      $this->buffer->clean('SELECT ');
      $this->buffer->append('pcp.`id_player`, ');
      $this->buffer->append('pcp.`id_command`, ');
      $this->buffer->append('pcp.`value`, ');
      $this->buffer->append('FROM ');
      $this->buffer->append(USER_TABLE.' pcp ');
      $this->buffer->append('WHERE pcp.`id_player` = :id_player: ');
      $this->buffer->append('AND pcp.`id_command` = :id_command: ');
      $this->buffer->append(';');
      	
      $smtp = $PDO_NUKED->prepare($this->buffer->toString());
      $smtp->bindParam(':id_player:', $id_player);
      $smtp->bindParam(':id_command:', $id_command);
      if($smtp->execute()) 
  		{
  	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
  	    {
  	    	$this->id_player    = $result->id_player;
          $this->id_command   = $result->id_command;
          $this->value        = $result->value;
  	    }
  		}
  		else
  		{
          $return = false;
  		}
    }
    
    return $return;
  }
  
  function insert()
  {
    MetaModel::insert();
    
    // put here the code 
  }
  
  function update()
  {
    MetaModel::update();
    
    // put here the code 
  }
  
  function delete()
  {
    MetaModel::delete();
    
    // put here the code 
  }
  
  function getIdPlayer()
  {
    return $this->id_player;
  }
  
  function getIdCommand()
  {
    return $this->id_command;
  }
  
  function getValue()
  {
    return $this->value;
  }
  
  function setIdPlayer($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->id_player = $value;
    }
  }
  
  function setIdCommand($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->id_command = $value;
    }
  }
  
  function setValue($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->value = $value;
    }
  }
  
}

?>