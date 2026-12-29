<?php
mb_internal_encoding("UTF-8");

/**
 * cookie.class.php
 * 
 * @desc Manage cookie class
 * 
 * Created on 7 May. 09
 * 
 * @author ALOY for Selha
 * @version 1.0
 * @todo bugfix multicookies and serialisation
 */ 

define('_COOK_SERIALIZE_APPEND_CHAR', '_¤¤¤S¤¤¤_');

/**
 * @desc Manage php cookie
 * @name Cookie
 * @namespace using
 * @package class.misc
 * @final
 */
class Cookie
{
    /**
     * @desc the name of the cookie
     * @access private     
     */         
    var $name;
    /**
     * @desc the value of the cookie (cookie is on the client computer)
     * @access private     
     */
    var $value;
    /**
     * @desc time during the cookie is alive
     * @access private          
     */
    var $expire;
    /**
     * @desc the path of your cookie
     * @access private     
     */
    var $path;
    /**
     * @desc the domain of the cookie
     * @access private     
     */
    var $domain;
    /**
     * @desc if the cookie may secure (https)
     * @access private     
     */
    var $secure;
    /**
     * @desc if the cookie is only enable on http
     * @access private     
     */
    var $httponly;
    /**
     * @desc if the cookie need to be serialize (single cookie)
     * @access private     
     */
    var $serialize;
    
	/**
	 * @desc constructor
	 * @access public
	 * @return 
	 * @param object $name[optional]
	 * @param object $value[optional]
	 * @param object $expire[optional]
	 * @param object $path[optional]
	 * @param object $domain[optional]
	 * @param object $secure[optional]
	 * @param object $httponly[optional]
	 * @param object $serialize[optional]
	 */
    function Cookie($name='', $value='', $expire=0, $path='', $domain='', $secure=false, $httponly=false, $serialize=false)
    {
        $this->name = $name;
        $this->value = $value;
        $this->expire = $expire;
        $this->path = $path;
        $this->domain = $domain;
        $this->secure = $secure;
        $this->httponly = $httponly;
        $this->serialize = $serialize;
		
		$this->init();
    }
    
	/**
	 * @desc initialise components
	 * @access private
	 * @return 
	 */
    function init()
    {
        $arrayOfElements = array();
        // BUGFIX: when you create a cookie and serialize it after
        $serializedName = $this->name . _COOK_SERIALIZE_APPEND_CHAR;
        //
        if ($this->serialize && !isset($_COOKIE[$serializedName]))
        {
            foreach ($_COOKIE as $name => $value)
            {
                if (strstr($name, $this->name) !== false) // check if the cookie is really set by the application
                { 
                    $subname = substr($name, strlen($this->name));
                    $arrayOfElements[$subname] = $value;
                    $this->delete($name);
                }
            }
            $this->setCookie($arrayOfElements);
        }
        else if (!$this->serialize && isset($_COOKIE[$serializedName]))
        {
            $arrayOfElements = unserialize($_COOKIE[$serializedName]);
            $this->delete($serializedName);
            $this->setCookie($arrayOfElements);
        }
		else
		{
			$arrayOfElements = array(
										'name'		=>	$this->name,
										'value'		=>	$this->value,
										'expire'	=>	$this->expire,
										'path'		=>	$this->path,
										'domain'	=>	$this->domain,
										'secure'	=>	$this->secure,
										'httponly'	=>	$this->httponly,
									);
			$this->setCookie();
		}
    }
    
	/**
	 * @desc set a cookie
	 * @access public
	 * @return 
	 * @param object $elements[optional]
	 */
    function setCookie($elements=array())
    {
        $return = false;
        if (!headers_sent())
        {
            if ($this->serialize)
            {
                $items = serialize($elements);
                $name = $this->name . _COOK_SERIALIZE_APPEND_CHAR;
                $_COOKIE[$name] = $items;
                $return = setcookie($name, $items, time()+$this->expire, $this->path, $this->domain, $this->secure, $this->httponly);
            }
            else
            {
                $timestamp = time() + $this->expire;
                if (is_array($elements) && !empty($elements) && sizeof($elements)>0)
                {
                  foreach ($elements as $name => $value)
                  {
                      $name = $this->name . '_' . $name;
                      $_COOKIE[$name] = $value;
                      $return = setcookie($name, $value, $timestamp, $this->path, $this->domain, $this->secure, $this->httponly);
                      if (!$return)
                      {
                          break;
                      }
                  }
                }
                else
                {
                    $_COOKIE[$this->name] = $this->value;
					$return = setcookie($this->name, $this->value, time() + $this->expire, $this->path, $this->domain, $this->secure, $this->httponly);
                }
            }
        }
        return $return;
    }
    
	/**
	 * @desc get a cookie
	 * @access public
	 * @return 
	 * @param object $element[optional]
	 */
    function getCookie($element='')
    {
        $return = null;
		if (empty($element))
		{
			$element = $this->name;
		}
        if ($this->serialize)
        {
            $name = $this->name . _COOK_SERIALIZE_APPEND_CHAR;
            if (isset($_COOKIE[$name]))
            {
                $cookie = unserialize($_COOKIE[$name]);
                if (isset($cookie[$element]))
                {
                    $return = $cookie[$element];
                }
            }
        }
        else
        {
            $name = $this->name . '_' . $element;
            if (isset($_COOKIE[$name]))
            {
                $return = $_COOKIE[$name];
            }
        }
        return $return;
    }
    
	/**
	 * @desc clear all cookie
	 * @access public
	 * @return 
	 * @param object $isTotal[optional]
	 */
    function clear($isTotal=false)
    {
        $return = false;
        if (!headers_sent())
        {
            foreach ($_COOKIE as $name => $value)
            {
                if (strstr($name, $this->name) !== false)
                {
                    $_COOKIE[$name] = null;
                    $this->delete($name, $isTotal);
                }
			}
        }
        return $return;
    }
    
	/**
	 * @desc delete single cookie
	 * @access public
	 * @return 
	 * @param object $name
	 * @param object $isTotal[optional]
	 * @param object $path[optional]
	 * @param object $domain[optional]
	 */
    function delete($name, $isTotal=false, $path='', $domain='')
    {
        if (empty($name))
		{
			$name = $this->name;
		}
		if (empty($path))
		{
			$path = $this->path;
		}
		if (empty($domain))
		{
			$domain = $this->domain;
		}
		setcookie($name, '', time()-3600, $path, $domain);
        if ($isTotal)
        {
            unset($_COOKIE[$name]);
        }
    }
    
    
	/**
	 * @desc delete() function alias
	 * @access public
	 * @return 
	 * @param object $name
	 * @param object $isTotal[optional]
	 * @param object $path[optional]
	 * @param object $domain[optional]
	 */
    function del($name, $isTotal=false, $path='', $domain='')
    {
        $this->delete($name, $isTotal, $path, $domain);
    }
    
	/**
	 * @desc return the name
	 * @access public
	 * @return 
	 */
    function getName()
    {
        return $this->name;
    }
    
	/**
	 * @desc return the value
	 * @access public
	 * @return 
	 */
    function getValue()
    {
        return $this->value;
    }
    
	/**
	 * @desc return the expiration time
	 * @access public
	 * @return 
	 */
    function getExpire()
    {
        return $this->expire;
    }
    
	/**
	 * @desc return the path
	 * @access public
	 * @return 
	 */
    function getPath()
    {
        return $this->path;
    }
    
	/**
	 * @desc return the domain
	 * @access public
	 * @return 
	 */
    function getDomain()
    {
        return $this->domain;
    }
    
	/**
	 * @desc return the secure
	 * @access public
	 * @return 
	 */
    function getSecure()
    {
        return $this->secure;
    }
    
	/**
	 * @desc return the httponly
	 * @access public
	 * @return 
	 */
    function getHttpOnly()
    {
        return $this->httponly;
    }
    
	/**
	 * @desc return the serialize
	 * @access public
	 * @return 
	 */
    function getSerialize()
    {
        return $this->serialize;
    }
    
	/**
	 * @desc set the name
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setName($value)
    {
        if (is_string($value) && !empty($value))
        {
            $this->name = $value;
        }
    }
    
	/**
	 * @desc set the value
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setValue($value)
    {
        if (is_string($value) && !empty($value))
        {
            $this->value = $value;
        }
    }
    
	/**
	 * @desc set the expiration time
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setExpire($value)
    {
        if (is_numeric($value))
        {
            $this->expire = $value;
        }
    }
    
	/**
	 * @desc set the path
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setPath($value)
    {
        if (is_string($value) && !empty($value))
        {
            $this->path = $value;
        }
    }
    
	/**
	 * @desc set the domain
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setDomain($value)
    {
        if (is_string($value) && !empty($value))
        {
            $this->domain = $value;
        }
    }
    
	/**
	 * @desc set the secure value
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setSecure($value)
    {
        if (is_bool($value))
        {
            $this->secure = $value;
        }
    }
    
	/**
	 * @desc set the httponly value
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setHttpOnly($value)
    {
        if (is_bool($value))
        {
            $this->httponly = $value;
        }
    }
    
	/**
	 * @desc set the serialize value
	 * @access public
	 * @return 
	 * @param object $value
	 */
    function setSerialize($value)
    {
        if (is_bool($value))
        {
            $this->serialize = $value;
        }
    }
}
?>
