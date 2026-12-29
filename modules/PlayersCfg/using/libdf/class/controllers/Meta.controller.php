<?php

if( !class_exists( 'MetaController' ) )
{ 
  class MetaController {
  
    var $buffer;
    var $title;
    var $layout;
    var $datas; // to set particular datas in a view
    
    function MetaController() 
    {
      $this->buffer = new StringBuilder();
      $this->title = '';
      $this->layout = MOD_DEF_PAGE;
      $this->datas = array();
    }
    
    function head()
    {
    
    }
    
    function foot()
    {
      
    }
    
    function getTitle()
    {
      return $this->title;
    }
    
    function setTitle($value)
    {
      if (is_string($value) && !empty($value))
      {
        $this->title = $value;
      }
    }
    
    function getLayout()
    {
      return $this->layout;
    }
    
    function getDatas()
    {
      return $this->datas;
    }
    
    function setDatas($value)
    {
      if (is_array($this->datas))
      {
        $this->datas = $value;
      }
    }
      
    function getSubmitVar($name, $class='', $method='POST')
    {
  		$_SUBMITED = array();
  		$return = '';
  		
  		if ($method != 'POST')
  		{
  			if (isGet())
  			{
  				$_SUBMITED = $_GET;
  			}
  		}
  		else
  		{
  			if (isPost())
  			{
  				$_SUBMITED = $_POST;
  			}
  		}
  		
  		if (!empty($class))
  		{
    		if (isset($_SUBMITED[$class]) && !empty($_SUBMITED[$class]) && sizeof($_SUBMITED[$class])>0
    				&& isset($_SUBMITED[$class][$name]) && !empty($_SUBMITED[$class][$name]))
    		{
    			$return = $_SUBMITED[$class][$name];
    		}
    	}
    	else
    	{
        if (isset($_SUBMITED[$name]) && !empty($_SUBMITED[$name]))
        {
          $return = $_SUBMITED[$name];
        }
      }
  		
  		return $return;
  	}
  }
}
?>