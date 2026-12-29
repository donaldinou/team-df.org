<?php
using('model/Team', EXT_MODEL);

class Teams extends ArrayListDatabase 
{
	
  function Teams()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='cid', $OrderDir='ASC')
  {
    global $PDO_NUKED;
    
    $this->buffer->clean('SELECT ');
    $this->buffer->append('t.`cid`, ');
    $this->buffer->append('t.`titre`, ');
    $this->buffer->append('t.`tag`, ');
    $this->buffer->append('t.`tag2`, ');
    $this->buffer->append('t.`ordre`, ');
    $this->buffer->append('t.`game`, ');
    $this->buffer->append('FROM ');
    $this->buffer->append(TEAM_TABLE.' t ');
    $this->buffer->append('ORDER BY t.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('g.`ordre` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new Team();
	    	$coll->setCid($result->cid);
        $coll->setTitre($result->titre);
        $coll->setTag($result->tag);
        $coll->setTag($result->tag2);
        $coll->setOrdre($result->ordre);
        $coll->setGame($result->game);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function getTeam($id)
  {
    $return = null;
    foreach ($this->collection as $kele => $element)
    {
      if ($id == $element->getId())
      {
        $return = $element;
        break;
      }
    }
    return $return;
  }
}
?>