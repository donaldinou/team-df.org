<?php

class PcfgCommand extends MetaModel
{
  var $id;
  var $label;
  var $value;
  var $description;
  var $order;
  var $id_submenu;
  
  function PcfgCommand()
  {
    MetaModel::MetaModel();
  
    $this->id = 0;
    $this->label = '';
    $this->value = '';
    $this->description = '';
    $this->order = 0;
    $this->id_submenu = 0;    
  }
  
  function load($id=0)
  {
    MetaModel::MetaModel();
    
    // put here the code (if $id not null)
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
  
  function getId()
  {
    return $this->id;
  }
  
  function getLabel()
  {
    return $this->label;
  }
  
  function getValue()
  {
    return $this->value;
  }
  
  function getDescription()
  {
    return $this->description;
  }
  
  function getOrder()
  {
    return $this->order;
  }
  
  function getIdSubmenu()
  {
    return $this->id_submenu;
  }
  
  function setId($value)
  {
    if(is_numeric($value))
    {
      $this->id = $value;
    }
  }
  
  function setLabel($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->label = $value;
    }
  }
  
  function setValue($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->value = $value;
    }
  }
  
  function setDescription($value)
  {
    if(is_string($value))
    {
      $this->description = $value;
    }
  }
  
  function setOrder($value)
  {
    if(is_numeric($value))
    {
      $this->order = $value;
    }
  }
  
  function setIdSubmenu($value)
  {
    if(is_numeric($value))
    {
      $this->id_submenu = $value;
    }
  }
  
}

?>