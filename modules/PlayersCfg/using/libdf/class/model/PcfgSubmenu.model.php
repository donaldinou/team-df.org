<?php

class PcfgSubmenu extends MetaModel
{
  var $id;
  var $label;
  var $description;
  var $order;
  var $id_menu;
  
  function PcfgSubmenu()
  {
    MetaModel::MetaModel();
  
    $this->id = 0;
    $this->label = '';
    $this->description = '';
    $this->order = 0;
    $this->id_menu = 0;    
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
  
  function getDescription()
  {
    return $this->description;
  }
  
  function getOrder()
  {
    return $this->order;
  }
  
  function getIdMenu()
  {
    return $this->id_menu;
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
  
  function setIdMenu($value)
  {
    if(is_numeric($value))
    {
      $this->id_menu = $value;
    }
  }
  
}

?>