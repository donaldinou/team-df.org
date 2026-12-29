<?php

class ArrayList {
	
	var $collection;
	
  function ArrayList()
  {
   	$this->collection = array();
  }
    
  function getCollection()
  {
   	return $this->collection;
  }
    
  function add($object)
  {
   	if (is_a($object, $this->_getCollectionName()) || $this->isEmpty())
    {
      array_push($this->collection, $object);
    }
  }
    
  function clear()
  {
    $this->collection = array();	
  }
  
  function firstElement()
  {
    reset($this->collection);
    return $this->currentElement();
  }
  
  function lastElement()
  {
    end($this->collection);
    return $this->currentElement();
  }
  
  function currentElement()
  {
    return current($this->collection);
  }
  
  function get($index)
  {
    if (isset($this->collection[$index]))
    {
      return $this->collection[$index];
    }
  }
  
  function getElementAt()
  {
    //Returns the component at the specified index.  get()
    $this->get($index);
  }
  
  function set($index, $object)
  {
    if (is_numeric($index) && is_a($object, $this->_getCollectionName()))
    {
      $this->collection[$index] = $object;
    }
  }
  
  function setElementAt($object, $index)
  {
    $this->set($index, $object);
  }
  
  function replace($element, $object)
  {
    if (is_a($object, $this->_getCollectionName()))
    {
      //$this->collection[$index] = $object;
    }
  }
  
  function indexOf($object, $index=0)
  {
    //Returns the index of the first occurrence of the specified element in this vector
  }
  
  function insertElementAt($object, $index)
  {
    // met a jour les index
  }
  
  function isEmpty()
  {
    $return = true;
    if (!empty($this->collection) && is_array($this->collection) && sizeof($this->collection)>0)
    {
      $return = false;
    }
    return $return;
  }
  
  function isExist($object)
  {
    // element exist?
    if (is_a($object, $this->_getCollectionName()))
    {
      // array search ou ... etc..
    }
  }
  
  function remove()
  {
    //
  }
  
  function removeAt()
  {
    //
  }
	
	function count()
	{
		return sizeof($this->collection);
	}
	
	function capacity()
	{
		$this->count();
	}
	
	function _getCollectionName()
	{
    $return = null;
    if (!$this->isEmpty())
    {
      $return = get_class($this->collection[0]);
    }
    return $return;
  }
}
?>