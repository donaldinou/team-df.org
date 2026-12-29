<?php

class Game extends MetaModel
{
  var $id;
  var $name;
  var $titre;
  var $icon;
  var $pref_1;
  var $pref_2;
  var $pref_3;
  var $pref_4;
  var $pref_5;
  
  function PcfgMenu()
  {
    MetaModel::MetaModel();
  
    $this->id     = 0;
    $this->name   = '';
    $this->titre  = '';
    $this->icon   = '';
    $this->pref_1 = '';
    $this->pref_2 = '';
    $this->pref_3 = '';
    $this->pref_4 = '';
    $this->pref_5 = '';
  }
  
  function load($id=0)
  {
    MetaModel::MetaModel();
    global $PDO_NUKED;
    $return = true;
    
    $id = (empty($id)) ? $this->id : $id;
    
    if (!empty($id))
    {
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
      $this->buffer->append('WHERE g.`id` = :id: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':id:', $id);
      if($stmt->execute()) 
  		{
  	    while($result = $stmt->fetch(PDO_FETCH_OBJ))
  	    {
  	    	$this->id     = $result->id;
          $this->name   = $result->name;
          $this->titre  = $result->titre;
          $this->icon   = $result->icon;
          $this->pref_1 = $result->pref_1;
          $this->pref_2 = $result->pref_2;
          $this->pref_3 = $result->pref_3;
          $this->pref_4 = $result->pref_4;
          $this->pref_5 = $result->pref_5;
  	    }
  	    $stmt->closeCursor();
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
  
  function delete($id=0)
  {
    MetaModel::delete();
    
    global $PDO_NUKED;
    $return = true;
    $id = (empty($id)) ? $this->id : $id;
    
    if (!empty($id))
    {
      $this->buffer->clean('DELETE ');
      $this->buffer->append('FROM ');
      $this->buffer->append(GAMES_TABLE.' g ');
      $this->buffer->append('WHERE g.`id` = :id: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':id:', $id);
      if(!$stmt->execute()) 
  		{
  	    $return = true;
  		}
  		else
  		{
        $return = false;
  		}
    }
    
    return $return;
  }
  
  function getId()
  {
    return $this->id;
  }
  
  function getName()
  {
    return $this->name;
  }
    
  function getTitre()
  {
    return $this->titre;
  }
    
  function getIcon()
  {
    return $this->icon;
  }
    
  function getPref1()
  {
    return $this->pref_1;
  }
    
  function getPref2()
  {
    return $this->pref_2;
  }
    
  function getPref3()
  {
    return $this->pref_3;
  }
    
  function getPref4()
  {
    return $this->pref_4;
  }
    
  function getPref5()
  {
    return $this->pref_5;
  }
  
  function setId($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->id = $value;
    }
  }
  
  function setName($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->name = $value;
    }
  }
  
  function setTitre($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->titre = $value;
    }
  }
  
  function setIcon($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->icon = $value;
    }
  }
  
  function setPref1($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pref_1 = $value;
    }
  }
  
  function setPref2($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pref_2 = $value;
    }
  }
  
  function setPref3($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pref_3 = $value;
    }
  }
  
  function setPref4($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pref_4 = $value;
    }
  }
    
  function setPref5($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pref_5 = $value;
    }
  }
  
}
?>