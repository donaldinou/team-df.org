<?php
session_start();

if (!isset($_SESSION['History']) || !isset($_SESSION['History']['current']) || !isset($_SESSION['History']['value']))
{
	$_SESSION['History']['value'] = array();
	$_SESSION['History']['current'] = 0; 
}

class History
{
	var $ISJAVASCRIPT = true;
	function ISJAVASCRIPT() { $vars = get_class_vars(__CLASS__); return $vars[strtoupper(__FUNCTION__)]; }
	
	function add($url='')
	{
		$return = false;
		$url = (!empty($url)) ? (htmlentities($url)) : (History::_parseUri());
		if (!strpos('#¤¤¤his[', $url) && !strpos(']¤¤¤#', $url))
		{
  		$his_key = $_SESSION['History']['current'];
      if (empty($_SESSION['History']['current']))
      {
        end($_SESSION['History']['value']);
        $his_key = key($_SESSION['History']['value']);
      }
      if ($his_key == 0)
      {
        $return = $_SESSION['History']['value'][$his_key] = $url.'#¤¤¤his['.$his_key.']¤¤¤#';
      }
      else if ($_SESSION['History']['value'][$his_key] != $url)
  		{
        $_SESSION['History']['current'] = $his_key++;
        $return = $_SESSION['History']['value'][$his_key] = $url.'#¤¤¤his['.$his_key.']¤¤¤#';
        array_splice($_SESSION['History']['value'], $his_key);
      }
      else
      {
        $return = false;
      }
    }
    else
    {
      $pattern = '#¤¤¤his\[(\d+)\]¤¤¤#$';
      $matches = array();
      $index = preg_match($pattern, $url, $matches);
      History::_goTo($index);
    }
		return $return;
	}
	
	function _goTo($index)
	{
    if (is_numeric($index))
    {
      $_SESSION['history']['current'] = intval($index);
    }
  }
	
	function _parseUri()
	{
		global $nuked;
		$url = new StringBuilder();
		$uri_format = 0;
		
		if (!empty($_SERVER['REQUEST_URI']))
		{
			$uri_format += 10;
		}
		else
		{
			if (!empty($_SERVER['QUERY_STRING']))
			{
				$uri_format += 1;
			}
			else if (!empty($_SERVER['argv']) && !empty($_SERVER['argv'][0]))
			{
				$uri_format += 2;
			}
			if (!empty($_SERVER['PHP_SELF']))
			{
				$uri_format += 20;
			}
			else if (!empty($_SERVER['SCRIPT_NAME']))
			{
				$uri_format += 30;
			}
			else if (!empty($_SERVER['SCRIPT_URL']))
			{
				$uri_format += 40;
			}
		}
		if (!empty($_SERVER['HTTP_HOST']))
		{
			$pos = strpos($_SERVER['HTTP_HOST'], $nuked['url']);
			if ($pos !== false && $pos<8)
			{
				$uri_format += 100;
			}
		}
		else if (!empty($_SERVER['SERVER_NAME']))
		{
			$pos = strpos($_SERVER['SERVER_NAME'], $nuked['url']);
			if ($pos !== false && $pos<8)
			{
				$uri_format += 200;
			}
		}
		if (($uri_format > 0) && ($uri_format < 100))
		{
			$uri_format += 300;
		}
		if (History::ISJAVASCRIPT() && empty($uri_format))
		{
			$uri_format = 1000;
		}
		
		if ((strpos('https', $_SERVER['SERVER_PROTOCOL']) !== false) || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] == 'on'))
		{
			$url->append('https://');
		}
		else
		{
			$url->append('http://');
		}
		switch ($uri_format) 
		{
			case 0:
				$url->clean(''); 
				break;
			case 100:
				$url->append($_SERVER['HTTP_HOST']);
				break;
			case 101:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['QUERY_STRING']);
				break;
			case 102:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['argv'][0]);
				break;
			case 110:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']);
				break;
			case 120:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF']);
				break;
			case 121:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'].$_SERVER['QUERY_STRING']);
				break;
			case 122:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['PHP_SELF'].$_SERVER['argv'][0]);
				break;
			case 130:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_NAME']);
				break;
			case 131:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_NAME'].$_SERVER['QUERY_STRING']);
				break;
			case 132:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_NAME'].$_SERVER['argv'][0]);
				break;
			case 140:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL']);
				break;
			case 141:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL'].$_SERVER['QUERY_STRING']);
				break;
			case 142:
				$url->append($_SERVER['HTTP_HOST'].$_SERVER['SCRIPT_URL'].$_SERVER['argv'][0]);
				break;
			case 200:
				$url->append($_SERVER['SERVER_NAME']);
				break;
			case 201:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['QUERY_STRING']);
				break;
			case 202:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['argv'][0]);
				break;
			case 210:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']);
				break;
			case 220:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['PHP_SELF']);
				break;
			case 221:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['PHP_SELF'].$_SERVER['QUERY_STRING']);
				break;
			case 222:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['PHP_SELF'].$_SERVER['argv'][0]);
				break;
			case 230:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME']);
				break;
			case 231:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME'].$_SERVER['QUERY_STRING']);
				break;
			case 232:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_NAME'].$_SERVER['argv'][0]);
				break;
			case 240:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_URL']);
				break;
			case 241:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_URL'].$_SERVER['QUERY_STRING']);
				break;
			case 242:
				$url->append($_SERVER['SERVER_NAME'].$_SERVER['SCRIPT_URL'].$_SERVER['argv'][0]);
				break;
			case 301:
				$url->clean($nuked['url'].$_SERVER['QUERY_STRING']);
				break;
			case 302:
				$url->clean($nuked['url'].$_SERVER['argv'][0]);
				break;
			case 310:
				$url->clean($nuked['url'].$_SERVER['REQUEST_URI']);
				break;
			case 320:
				$url->clean($nuked['url'].$_SERVER['PHP_SELF']);
				break;
			case 321:
				$url->clean($nuked['url'].$_SERVER['PHP_SELF'].$_SERVER['QUERY_STRING']);
				break;
			case 322:
				$url->clean($nuked['url'].$_SERVER['PHP_SELF'].$_SERVER['argv'][0]);
				break;
			case 330:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_NAME']);
				break;
			case 331:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_NAME'].$_SERVER['QUERY_STRING']);
				break;
			case 332:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_NAME'].$_SERVER['argv'][0]);
				break;
			case 340:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_URL']);
				break;
			case 341:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_URL'].$_SERVER['QUERY_STRING']);
				break;
			case 342:
				$url->clean($nuked['url'].$_SERVER['SCRIPT_URL'].$_SERVER['argv'][0]);
				break;
			default:
        $url->clean('javascript:history.back();');
				break;
		}
		
		return $url->toString();
	}
	
	/**
	 * Nombre de pages visitées
	 */
	function length()
	{
		return sizeof($_SESSION['History']['value']);
	}
	
	/**
	 * Aller à la page précédente
	 */
	function back()
	{
		if (!(History::isEmptyHistory()))
		{
			$current = $_SESSION['History']['current'];
      $_SESSION['History']['value'][$current];
      return prev($_SESSION['History']['value']);
		}
	}
	
	/**
	 * Aller à la page suivante
	 */
	function forward()
	{
		if (!(History::isEmptyHistory()))
		{
			$current = $_SESSION['History']['current'];
      $_SESSION['History']['value'][$current];
      return next($_SESSION['History']['value']);
		}
	}
	
	/**
	 * Passer à une URI dans l'historique
	 */
	function go($index)
	{
		$current = $_SESSION['History']['current'];
		$_SESSION['History']['value'][$current];
    $offset = key($_SESSION['History']['value']);
		$offset += intval($index);
		if (isset($_SESSION['History']['value'][$offset]))
		{
			return $_SESSION['History']['value'][$offset];
		}
	}
	
	function isEmptyHistory()
	{
		$return = true;
		if (!empty($_SESSION['History']['value']) && is_array($_SESSION['History']['value']) && sizeof($_SESSION['History']['value'])>0)
		{
			$return = false;
		}
		return $return;
	}
	
}

//add to helper
History::add();

?>