<?php
using('model/PcfgCommand', EXT_MODEL);

class PcfgCommands extends ArrayListDatabase 
{
	
  function PcfgCommands()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('c.`id`, c.`label`, c.`value`, c.`description`, c.`order`, c.`id_submenu` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_COMMAND.' c ');
    $this->buffer->append('ORDER BY c.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('c.`order` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgCommand();
	    	$coll->setId($result->id);
	    	$coll->setLabel($result->label);
	    	$coll->setValue($result->value);
	    	$coll->setDescription($result->description);
	    	$coll->setOrder($result->order);
	    	$coll->setIdSubmenu($result->id_submenu);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function loadFromSubmenu($id_submenu, $orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('c.`id`, c.`label`, c.`value`, c.`description`, c.`order`, c.`id_submenu` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_COMMAND.' c ');
    $this->buffer->append('WHERE ');
    $this->buffer->append('c.`id_submenu` = :id_submenu: ');
    $this->buffer->append('ORDER BY c.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('c.`order` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_PCFG->prepare($this->buffer->toString());
    $smtp->bindParam(':id_submenu:', $id_submenu);
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgCommand();
	    	$coll->setId($result->id);
	    	$coll->setLabel($result->label);
	    	$coll->setValue($result->value);
	    	$coll->setDescription($result->description);
	    	$coll->setOrder($result->order);
	    	$coll->setIdSubmenu($result->id_submenu);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
}
?>