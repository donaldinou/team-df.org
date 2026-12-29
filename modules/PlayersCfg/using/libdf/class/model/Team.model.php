<?php
using('model/Game', EXT_MODEL);

class Team extends MetaModel
{
  var $cid;
  var $titre;
  var $tag;
  var $tag2;
  var $ordre;
  var $game_id;
  
  var $game;
  
  function PcfgMenu()
  {
    MetaModel::MetaModel();
  
    $this->cid      = 0;
    $this->titre    = '';
    $this->tag      = '';
    $this->tag2     = '';
    $this->ordre    = 0;
    $this->game_id  = 0;
    
    $this->game     = new Game();
  }
  
  function load($cid=0)
  {
    MetaModel::MetaModel();
    global $PDO_NUKED;
    $return = true;
    
    $cid = (empty($cid)) ? $this->cid : $cid;
    
    if (!empty($id))
    {
      $this->buffer->clean('SELECT ');
      $this->buffer->append('t.`cid`, ');
      $this->buffer->append('t.`titre`, ');
      $this->buffer->append('t.`tag`, ');
      $this->buffer->append('t.`tag2`, ');
      $this->buffer->append('t.`ordre`, ');
      $this->buffer->append('t.`game`, ');
      $this->buffer->append('FROM ');
      $this->buffer->append(TEAM_TABLE.' t ');
      $this->buffer->append('WHERE t.`cid` = :cid: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':cid:', $cid);
      if($stmt->execute()) 
  		{
  	    while($result = $stmt->fetch(PDO_FETCH_OBJ))
  	    {
  	    	$this->id       = $result->id;
          $this->titre    = $result->titre;
          $this->tag      = $result->tag;
          $this->tag2     = $result->tag2;
          $this->ordre    = $result->ordre;
          $this->game_id  = $result->game;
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
  
  function delete($cid=0)
  {
    MetaModel::delete();
    
    global $PDO_NUKED;
    $return = true;
    $id = (empty($id)) ? $this->id : $id;
    
    if (!empty($id))
    {
      $this->buffer->clean('DELETE ');
      $this->buffer->append('FROM ');
      $this->buffer->append(TEAM_TABLE.' t ');
      $this->buffer->append('WHERE t.`cid` = :cid: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':cid:', $cid);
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
  
  function getCid()
  {
    return $this->id;
  }
  
  function getTitre()
  {
    return $this->titre;
  }
    
  function getTag()
  {
    return $this->tag;
  }
    
  function getTag2()
  {
    return $this->icon;
  }
    
  function getOrdre()
  {
    return $this->ordre;
  }
    
  function getGameId()
  {
    return $this->game_id;
  }
    
  function getGame()
  {
    return $this->game;
  }
  
  function setCid($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->cid = $value;
    }
  }
  
  function setTitre($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->titre = $value;
    }
  }
  
  function setTag($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->tag = $value;
    }
  }
  
  function setTag2($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->tag2 = $value;
    }
  }
  
  function setOrdre($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->ordre = $value;
    }
  }
  
  function setGameId($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->game_id = $value;
    }
  }
  
  function setGame($value)
  {
    if(is_a($value, 'Game'))
    {
      $this->game = $value;
    }
  }
  
}
?>