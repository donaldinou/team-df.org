<?php
using('model/Game', EXT_MODEL);

class Games extends ArrayListDatabase 
{
	
  function Games()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id', $OrderDir='ASC')
  {
    global $PDO_NUKED;
    
    $this->buffer->clean('SELECT ');
    $this->buffer->append('g.`id`, ');
    $this->buffer->append('g.`name`, ');
    $this->buffer->append('g.`titre`, ');
    $this->buffer->append('g.`icon`, ');
    $this->buffer->append('g.`pref_1`, ');
    $this->buffer->append('g.`pref_2`, ');
    $this->buffer->append('g.`pref_3`, ');
    $this->buffer->append('g.`pref_4`, ');
    $this->buffer->append('g.`pref_5`, ');
    $this->buffer->append('FROM ');
    $this->buffer->append(GAMES_TABLE.' g ');
    $this->buffer->append('ORDER BY g.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('g.`id` ASC');
    $this->buffer->append(';');
    	
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
	    	$coll = new Game();
	    	$coll->setId($result->id);
        $coll->setName($result->name);
        $coll->setTitre($result->titre);
        $coll->setIcon($result->icon);
        $coll->setPref1($result->pref_1);
        $coll->setPref2($result->pref_2);
        $coll->setPref3($result->pref_3);
        $coll->setPref4($result->pref_4);
        $coll->setPref5($result->pref_5);
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
  
  function getGame($id)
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