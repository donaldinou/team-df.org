<?php

if( !class_exists( 'MetaModel' ) )
{ 
	class MetaModel
	{
		var $buffer;
		var $levelAssociation;
		
		function MetaModel()
		{
			$this->buffer = new StringBuilder();
			$this->levelAssociation = 0;
		}
		
		function load()
		{
      
    }
    
    function insert()
    {
    
    }
    
    function update()
    {
    
    }
    
    function delete()
    {
    
    }
    
    function getLevelAssociation()
    {
      return $this->levelAssociation;
    }
	}
}
?>