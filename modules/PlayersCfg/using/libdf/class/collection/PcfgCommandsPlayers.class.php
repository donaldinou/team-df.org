<?php
using('model/PcfgCommandPlayers', EXT_MODEL);

class PcfgCommandsPlayers extends ArrayListDatabase 
{
	
  function PcfgCommandsPlayers()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id_player', $OrderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('pcp.`id_player`, pcp.`id_command`, pcp.`value` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
    $this->buffer->append('ORDER BY pcp.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('pcp.`id_command` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgCommandPlayers();
	    	$coll->setIdPlayer($result->id_player);
	    	$coll->setIdCommand($result->id_command);
	    	$coll->setValue($result->value);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function loadCommand($id_command, $orderBy='id_player', $OrderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('pcp.`id_player`, pcp.`id_command`, pcp.`value` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
    $this->buffer->append('WHERE ');
    $this->buffer->append('pcp.`id_command` = :id_command: ');
    $this->buffer->append('ORDER BY pcp.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('pcp.`id_command` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    $smtp->bindParam(':id_command:', $id_command);
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgCommandPlayers();
	    	$coll->setIdPlayer($result->id_player);
	    	$coll->setIdCommand($result->id_command);
	    	$coll->setValue($result->value);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function loadPlayer($id_player, $orderBy='id_player', $OrderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('pcp.`id_player`, pcp.`id_command`, pcp.`value` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
    $this->buffer->append('WHERE ');
    $this->buffer->append('pcp.`id_player` = :id_player: ');
    $this->buffer->append('ORDER BY pcp.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('pcp.`id_command` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    $smtp->bindParam(':id_player:', $id_player);
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgCommandPlayers();
	    	$coll->setIdPlayer($result->id_player);
	    	$coll->setIdCommand($result->id_command);
	    	$coll->setValue($result->value);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function delete()
  {
    global $PDO_NUKED;
    
    if (!empty($this->collection) && is_array($this->collection) && sizeof($this->collection)>0 )
    {
      $this->buffer->clean('DELETE ');
      $this->buffer->append('pcp.`id_player`, pcp.`id_command`, pcp.`value` ');
      $this->buffer->append('FROM ');
      $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
      $this->buffer->append('WHERE ');
      $this->buffer->append('pcp.`id_player` = :id_player: ');
      $this->buffer->append('ORDER BY pcp.`');
      $this->buffer->append($orderBy.'` '.$orderDir.', ');
      $this->buffer->append('pcp.`id_command` ASC');
      $this->buffer->append(';');
      
      $smtp = $PDO_NUKED->prepare($this->buffer->toString());
      $smtp->bindParam(':id_player:', $id_player);
      if($smtp->execute()) 
  		{
  		  
  		}
    }
  }
  
  function deletePlayer($id_player)
  {
    global $PDO_NUKED;
    
    $this->buffer->clean('DELETE ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
    $this->buffer->append('WHERE ');
    $this->buffer->append('pcp.`id_player` = :id_player: ');
    $this->buffer->append(';');
    
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    $smtp->bindParam(':id_player:', $id_player);
    if($smtp->execute()) 
  	{
  		  
  	}
  }
  
  function deleteCommand($id_command)
  {
    global $PDO_NUKED;
    
    $this->buffer->clean('DELETE ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_CMDPLAYS.' pcp ');
    $this->buffer->append('WHERE ');
    $this->buffer->append('pcp.`id_command` = :id_command: ');
    $this->buffer->append(';');
    
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    $smtp->bindParam(':id_player:', $id_player);
    if($smtp->execute()) 
  	{
  		  
  	}
  }
}
?>