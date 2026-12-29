<?php
using('model/PcfgSubmenu', EXT_MODEL);

class PcfgSubmenus extends ArrayListDatabase 
{
	
  function PcfgSubmenus()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('sm.`id`, sm.`label`, sm.`description`, sm.`order`, sm.`id_menu` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_SUBMENU.' sm ');
    $this->buffer->append('ORDER BY sm.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('sm.`order` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgSubmenu();
	    	$coll->setId($result->id);
	    	$coll->setLabel($result->label);
	    	$coll->setDescription($result->description);
	    	$coll->setOrder($result->order);
	    	$coll->setIdMenu($result->id_menu);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function loadFromMenu($id_menu, $orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('sm.`id`, sm.`label`, sm.`description`, sm.`order`, sm.`id_menu` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_SUBMENU.' sm');
    $this->buffer->append('WHERE ');
    $this->buffer->append('sm.`id_menu` = :id_menu: ');
    $this->buffer->append('ORDER BY sm.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('sm.`order` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_PCFG->prepare($this->buffer->toString());
    $smtp->bindParam(':id_menu:', $id_menu);
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgSubmenu();
	    	$coll->setId($result->id);
	    	$coll->setLabel($result->label);
	    	$coll->setDescription($result->description);
	    	$coll->setOrder($result->order);
	    	$coll->setIdMenu($result->id_menu);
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