<?php
using('model/PcfgMenu', EXT_MODEL);

class PcfgMenus extends ArrayListDatabase 
{
	
  function PcfgMenus()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;
    	
    $this->buffer->clean('SELECT ');
    $this->buffer->append('m.`id`, m.`label`, m.`description`, m.`order` ');
    $this->buffer->append('FROM ');
    $this->buffer->append(G_MOD_PREFIX.PCFG_MENU.' m ');
    $this->buffer->append('ORDER BY m.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('m.`order` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new PcfgMenu();
	    	$coll->setId($result->id);
	    	$coll->setLabel($result->label);
	    	$coll->setDescription($result->description);
	    	$coll->setOrder($result->order);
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