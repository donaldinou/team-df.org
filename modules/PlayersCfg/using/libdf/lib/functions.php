<?php
/**
 * @author ALOY - SELHA
 * @since 19 nov. 2008
 * 
 * @name manquant
 * @package package_name
 * 
 * @description
 * @todo TODO
 */

function checkIndexInUri()
{
  if (!defined('INDEX_CHECK'))
  {
    die ('<div style="text-align: center;">You cannot open this page directly</div>');
  }
}

function checkModInUri($name)
{
  $modName = basename(PATH_ROOT);
  if ($modName != $name)
  {
    die ('<div style="text-align: center;">There is an error in the URI request of the '. $modName .' module</div>');
  }
}

function isUserAccess()
{
  $return = false;
  if (MOD_ACC_CURR >= MOD_ACC_USER && MOD_ACC_USER >= 0)
  {
    $return = true;
  }
  return $return;
}

function isAdminAccess()
{
  $return = false;
  if (MOD_ACC_CURR >= MOD_ACC_ADM && MOD_ACC_ADM >= 0)
  {
    $return = true;
  }
  return $return;
}

/**
 * Deprecated
 */ 
function callMethod()
{
  $op = (isset($_GET['op'])) ? htmlentities($_GET['op']) : MOD_DEF_OP;
  include_once(PATH_FILES.MOD_HTML_HEAD.EXT_HTML);
  if (function_exists($op))
  {
    call_user_func($op);
    include_once(PATH_FILES.$op.EXT_HTML);
  }
  else
  {
    call_user_func(MOD_DEF_OP);
    include_once(PATH_FILES.MOD_DEF_OP.EXT_HTML);
  }
  include_once(PATH_FILES.MOD_HTML_FOOT.EXT_HTML);
}

function callOperation(&$controller)
{
  $op = (isset($_GET['op'])) ? htmlentities($_GET['op']) : MOD_DEF_OP;
  $args = getAuthUrlParameters(MOD_NAME);
  $class_name = MOD_NAME.'Controller';
  using('controllers/'.MOD_NAME, EXT_CONTROLLER);
  if (class_exists($class_name))
  {
    $controller = new $class_name();
    if ($controller->getLayout() == 'admin')
    {
      $op = 'admin_'.$op;
    }
    if (!method_exists($controller, $op))
    {
      $op = MOD_DEF_OP;
    }
    $controller->head();
    call_user_func_array(array(&$controller, $op), $args);
    $controller->foot();
  }
  include_once(PATH_FILES.PATH_VIEW_FLD.MOD_HTML_HEAD.EXT_HTML);
  include_once(PATH_FILES.PATH_VIEW_FLD.$op.EXT_HTML);
  include_once(PATH_FILES.PATH_VIEW_FLD.MOD_HTML_FOOT.EXT_HTML);
}

/**
 * Get authorized actions in url
 * only for a mod
 * exception for $_FILES variable 
 */ 
function getAuthUrlParameters($modName='')
{
  $_SUBMIT = array();
  if (isGet())
  {
    $_SUBMIT = array_merge($_SUBMIT, _getAuthUrlParameters($modName, 'GET'));
  }
  if (isPost())
  {
    $_SUBMIT = array_merge($_SUBMIT, _getAuthUrlParameters($modName, 'POST'));
  }
  if (isFiles())
  {
    $_SUBMIT = array_merge($_SUBMIT, _getAuthUrlParameters('', 'FILES'));
  }
  return $_SUBMIT;
}

function _getAuthUrlParameters($modName, $method='GET')
{
  $_METHOD = array();
  $_NOTAUTH = array('file', 'op', 'page');
  $return = array();
  
  switch ($method) 
  {
    case 'GET':
      $_METHOD = $_GET;
      break;
    case 'POST':
      $_METHOD = $_POST;
      break;
    case 'FILES':
      $_METHOD = $_FILES;
      break;
    default:
      $_METHOD = $_GET; 
    	break;
  }
  
  foreach ($_METHOD as $k => $v)
  {
    if (in_array($k, $_NOTAUTH))
    {
      continue;
    }
    if (!empty($modName))
    {
      if ($k != $modName)
      {
         continue;
      }
      if (isset($v) && !empty($v) && sizeof($v>0))
      {
        foreach($v as $kmod => $vmod)
        {
          $return[$kmod] = $vmod;
        }
        break;
      }
    }
    else
    {
      $return[$k] = $v;
    }
  }
  return $return;
}

function noEntrance()
{
  $buffer = new StringBuilder();
  ob_start();
    $buffer->append('<br/><br/>');
    $buffer->append('<div style="text-align: center;">');
      $buffer->append('<span>');
        $buffer->append(_NOENTRANCE);
      $buffer->append('</span>');
      $buffer->append('<br/><br/>');
      $buffer->append('<a href="javascript:history.back()"');
        $buffer->append('<span style="font-weight: bold;">');
        $buffer->append(_BACK);
        $buffer->append('</span>');
      $buffer->append('</a>');
      $buffer->append('<br/><br/>');
    $buffer->append('</div>');
    echo $buffer->toString();
  ob_end_flush();
}

function adminEntrance()
{
  $buffer = new StringBuilder();
  ob_start();
    $buffer->append('<br/><br/>');
    $buffer->append('<div style="text-align: center;">');
      $buffer->append('<span>');
        $buffer->append(_ZONEADMIN);
      $buffer->append('</span>');
      $buffer->append('<br/><br/>');
      $buffer->append('<a href="javascript:history.back()"');
        $buffer->append('<span style="font-weight: bold;">');
        $buffer->append(_BACK);
        $buffer->append('</span>');
      $buffer->append('</a>');
      $buffer->append('<br/><br/>');
    $buffer->append('</div>');
    echo $buffer->toString();
  ob_end_flush();
}

function userEntrance()
{
  $buffer = new StringBuilder();
  ob_start();
    $buffer->append('<br/><br/>');
    $buffer->append('<div style="text-align: center;">');
      $buffer->append('<span>');
        $buffer->append(_USERENTRANCE);
      $buffer->append('</span>');
      $buffer->append('<br/><br/>');
      $buffer->append('<a href="index.php?file=User&amp;op=login_screen"');
        $buffer->append('<span style="font-weight: bold;">');
        $buffer->append(_LOGINUSER);
        $buffer->append('</span>');
      $buffer->append('</a>');
      $buffer->append(' | ');
      $buffer->append('<a href="index.php?file=User&amp;op=reg_screen"');
        $buffer->append('<span style="font-weight: bold;">');
        $buffer->append(_REGISTERUSER);
        $buffer->append('</span>');
      $buffer->append('</a>');
      $buffer->append('<br/><br/>');
    $buffer->append('</div>');
    echo $buffer->toString();
  ob_end_flush();
}

function moduleOff()
{
  $buffer = new StringBuilder();
  ob_start();
    $buffer->append('<br/><br/>');
    $buffer->append('<div style="text-align: center;">');
      $buffer->append('<span>');
        $buffer->append(_MODULEOFF);
      $buffer->append('</span>');
      $buffer->append('<br/><br/>');
      $buffer->append('<a href="javascript:history.back()"');
        $buffer->append('<span style="font-weight: bold;">');
        $buffer->append(_BACK);
        $buffer->append('</span>');
      $buffer->append('</a>');
      $buffer->append('<br/><br/>');
    $buffer->append('</div>');
    echo $buffer->toString();
  ob_end_flush();
}

function convert_var($string)
{
	$string = htmlentities($string);
	return $string;
}

function convert_SqlVar($var, $type='VARCHAR')
{
	switch ( $type ) {
		case 'VARCHAR':
			$var = htmlentities($var);
			break;
			
		default:
			break;
	}
	return $var;
}

function include_langs($files)
{
	if (is_array($files) && sizeof($files)>0)
	{
		foreach ($files as $fkey => $file) 
		{
			include_lang($file);
		}
	}
	else
	{
		include_lang($files);
	}
}

function include_lang($file)
{
	$path_file = PATH_LANG.'/'.$file.EXT_LANG;
	if (file_exists($path_file) && is_file($path_file))
	{
		require_once($path_file);
	}
}

function include_help($name)
{
	if(file_exists(PATH_HELP.LANG.'/'.$name.EXT_HELP) && is_file(PATH_HELP.LANG.'/'.$name.EXT_HELP))
	{
		include_once(PATH_HELP.LANG.'/'.$name.EXT_HELP);
	}
	else
	{
		echo 'Le fichier d\'aide '.$name.' n\'existe pas et ne sera pas affich&eacute;.';
	}
}

function include_js($js_files)
{
	$html_code = '';
	if (is_array($js_files) && !empty($js_files) && sizeof($js_files)>0)
	{
		foreach ( $js_files as $js_key => $js_file ) {
			$html_code .= _include_js($js_file) . "\n";
		}
	}
	else
	{
		$html_code = _include_js($js_files);
	}
	return $html_code;
}

function include_css($css_files)
{
	$html_code = '';
	if (is_array($css_files) && !empty($css_files) && sizeof($css_files)>0)
	{
		foreach ( $css_files as $js_key => $css_file ) {
			$html_code .= _include_css($css_file) . "\n";
		}
	}
	else
	{
		$html_code = _include_js($css_files);
	}
	return $html_code;
}

function _include_js($js_file)
{
	$html_code = '';
	$path_file = PATH_JS.strval($js_file).EXT_JS;
	if (file_exists($path_file) && is_file($path_file))
	{
		$html_code = '<script type="text/javascript" src="'.PATH_PHTML.'js/'.$js_file.EXT_JS.'"></script>';
	}
	else
	{
    $path_file = PATH_LJS.strval($js_file).EXT_JS;
    if (file_exists($path_file) && is_file($path_file))
  	{
  		$html_code = '<script type="text/javascript" src="'.PATH_PLHTML.'js/'.$js_file.EXT_JS.'"></script>';
  	}
  }
	return $html_code;
}

function _include_css($css_file)
{
	$html_code = '';
	$path_file = PATH_CSS.$css_file.EXT_CSS;
	if (file_exists($path_file) && is_file($path_file))
	{
		$html_code = '<link href="'.PATH_PHTML.'css/'.$css_file.EXT_CSS.'" rel="stylesheet" type="text/css" />';
	}
	else
	{
    $path_file = PATH_LCSS.$css_file.EXT_CSS;
    if (file_exists($path_file) && is_file($path_file))
  	{
  		$html_code = '<link href="'.PATH_PLHTML.'css/'.$css_file.EXT_CSS.'" rel="stylesheet" type="text/css" />';
  	}
  }
	return $html_code;
}

function include_favicon($favicon_file, $extension)
{
	$ext = '.'.$extension;
	$html_code = '';
	$path_file = PATH_FAVICON.strval($favicon_file).$ext;
	if (file_exists($path_file) && is_file($path_file))
	{
		switch ( $extension ) {
			case 'jpg':
				$html_code = '<link rel="icon" type="image/jpg" href="webroot/favicon/'.$favicon_file.$ext.'" />';
				$html_code .= "\n".'<!--[if IE]><link rel="shortcut icon" type="image/jpg" href='.PATH_CURR_MOD.'"favicon/'.$favicon_file.$ext.'" /><![endif]-->
';
				break;
			case 'gif':
				$html_code = '<link rel="icon" type="image/gif" href="webroot/favicon/'.$favicon_file.$ext.'" />';
				$html_code .= "\n".'<!--[if IE]><link rel="shortcut icon" type="image/gif" href='.PATH_CURR_MOD.'"favicon/'.$favicon_file.$ext.'" /><![endif]-->
';
				break;
			case 'png':
				$html_code = '<link rel="icon" type="image/png" href="webroot/favicon/'.$favicon_file.$ext.'" />';
				$html_code .= "\n".'<!--[if IE]><link rel="shortcut icon" type="image/png" href='.PATH_CURR_MOD.'"favicon/'.$favicon_file.$ext.'" /><![endif]-->
';
				break;
			case 'ico':
				$html_code = '<link rel="icon" type="image/x-icon" href="webroot/favicon/'.$favicon_file.$ext.'" />';
				$html_code .= "\n".'<!--[if IE]><link rel="shortcut icon" type="image/x-icon" href='.PATH_CURR_MOD.'"favicon/'.$favicon_file.$ext.'" /><![endif]-->
';
				break;
			default:
				break;
		}
	}
	return $html_code;
}

function isPost()
{
	$return = false;
	if (isset($_POST)&& !empty($_POST) && sizeof($_POST)>0)
 	{
 		$return = true;
 	}
 	return $return;
}

function isGet()
{
	$return = false;
	if (isset($_GET)&& !empty($_GET) && sizeof($_GET)>0)
 	{
 		$return = true;
 	}
 	return $return;
}

function isFiles()
{
	$return = false;
	if (isset($_FILES)&& !empty($_FILES) && sizeof($_FILES)>0)
 	{
 		$return = true;
 	}
 	return $return;
}

function using($library, $type='.class.php')
{
	if (file_exists(PATH_CLASS.$library.$type) && is_file(PATH_CLASS.$library.$type))
	{
		return require_once(PATH_CLASS.$library.$type);
	}
	else
	{
		// TODO class de gestion d'erreur
		echo 'La librarie '. $library . ' est manquante!';
		return false;
	}
}

/**
 * 
 * @deprecated
 * @return 
 * @param object $helper
 */
function addHelper($helper)
{
	if (file_exists(PATH_HELPER.$helper.EXT_HTML) && is_file(PATH_HELPER.$helper.EXT_HTML))
	{
		require_once(PATH_HELPER.$helper.EXT_HTML);
	}
	else
	{
		// TODO class de gestion d'erreur
		echo 'L\'helper '. $helper . ' est inexistant!';
	}
}

/**
 * 
 * @return 
 * @param object $param[optional]
 * @param object $ext[optional]
 */
function badUri($param='', $ext='')
{
	$redirect = false;
	if (!empty($param) && !empty($ext))
	{
		if (eregi($param.$ext, $_SERVER['PHP_SELF']))
		{
			$redirect = true;
		}
	}
	elseif (!defined('_DEFAULT_PAGE'))
	{
		$redirect = true;
	}
	
	if ($redirect)
	{
		header("HTTP/1.0 404 Not Found");
		header('Status: 404 Not Found');
		exit;
	}
}

/**
 * 
 * @return 
 * @param object $url
 * @param object $timer[optional]
 * @param object $stop[optional] stop the execution page to set the redirection
 */
function redirect_df($url, $timer=0, $stop=true)
{
    if (!headers_sent())
	{
        if (!empty($timer))
		{
			header('Refresh: '.$timer.'; url='.$url.'');
		}
		else
		{
			header('Location: '.$url);
		}
		if ($stop)
		{
			exit;
		}
    }
	else
	{
        ob_start();
			echo '<script type="text/javascript">';
	        echo '	setTimeout("window.location.href = '.$url.';", '.$timer.');';
	        echo '</script>';
	        echo '<noscript>';
	        echo '	<meta http-equiv="refresh" content="'.$timer.';url='.$url.'" />';
	        echo '</noscript>';
		ob_end_flush();
		if ($stop)
		{
			exit;
		}
    }
}

/**
 * 
 * @return 
 * @param object $setOn[optional]
 */
function SSL($setter='off')
{
	$header = 'http://';
	if($_SERVER['HTTPS'] != 'on') //TODO change this
	{
       $header = 'https://';
    }
	
	$url = $header.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
    redirect($url);
}

/**
 * 
 * @return 
 * @param object $date
 * @param object $split[optional]
 * @param object $isHours[optional]
 */
function dateEnToFr($date, $split='-', $isHours=false)
{
	$split = split($split, $date); 
	$annee = $split[0]; 
	$mois = $split[1]; 
	$jour = $split[2];
	$return = $jour.'/'.$mois.'/'.$annee;
	if ($isHours)
	{
		$split = split('[ :]', $jour);
		if (isset($split[1]) && isset($split[2]) && isset($split[3]))
		{
			$jour = $split[0];
			$heures = $split[1];
			$minutes = $split[2];
			$secondes = $split[3];
			$return = $annee.'-/'.$mois.'/'.$jour.' '.$heures.':'.$minutes.':'.$secondes;
		}
		else
		{
			if ($return == date('d/m/Y'))
			{
				$return = date('d/m/Y H:i:s');
			}
		}
	}
	return $return;
}

/**
 * 
 * @return 
 * @param object $date
 * @param object $split[optional]
 * @param object $isHours[optional]
 */
function dateFrToEn($date, $split='/', $isHours=false)
{
	$split = split($split, $date); 
	$day = $split[0]; 
	$month = $split[1]; 
	$years = $split[2]; 
	$return = $years.'-'.$month.'-'.$day;
	if ($isHours)
	{
		$split = split('[ :]', $years);
		if (isset($split[1]) && isset($split[2]) && isset($split[3]))
		{
			$years = $split[0];
			$hours = $split[1];
			$minutes = $split[2];
			$seconds = $split[3];
			$return = $years.'-'.$month.'-'.$day.' '.$hours.':'.$minutes.':'.$seconds;
		}
		else
		{
			if ($return == date('Y-m-d'))
			{
				$return = date('Y-m-d H:i:s');
			}
		}
	}
	return $return;
}

/**
 * Check if the var is a boolean
 * @return 
 * @param object $bool
 */
function isBoolean($bool)
{
	$return = false;
	$bool = trim(strtolower($bool));
	if ($bool || $bool == 'true' || $bool == 'o')
	{
		$return = true;
	}
	return $return;
}

function strtobool($string)
{
  $return = false;
  $trueValues = array('1', 'true');
  if (in_array(strval($string), $trueValues))
  {
    $return = true;
  }
  return $return;
}

/**
 * convert a size (in octet) to a filesize string (xx Mo)
 */ 
function intToFilesize($size)
{
  $size = intval($size);
  if ($size >= 1073741824) 
	{
		$size = round($size / 1073741824 * 100) / 100 . 'G';
	}
	elseif ($size >= 1048576) 
	{
		$size = round($size / 1048576 * 100) / 100 . 'M';
	}
	elseif ($size >= 1024) 
	{
		$size = round($size / 1024 * 100) / 100 . 'K';
	}
	else 
	{
		$size = $size . 'o';
	} 
	return $size;
	//pow(10, $decimales)
}

/**
* Retourne la taille plus l'unité arrondie
*
* @param mixed $bytes taille en octets
* @param string $format formatage (http://www.php.net/manual/fr/function.sprintf.php)
* @param string $lang indique la langue des unités de taille
* @return string chaine de caractères formatées
*/
function formatSize($bytes,$format = '%.2f',$lang = 'en')
{
    static $units = array(
    'fr' => array(
    'o',
    'Ko',
    'Mo',
    'Go',
    'To'
    ),
    'en' => array(
    'B',
    'KB',
    'MB',
    'GB',
    'TB'
    ));
    $translatedUnits = &$units[$lang];
    if(isset($translatedUnits) === false)
    {
        $translatedUnits = &$units['en'];
    }
    $b = (double)$bytes;
    /*On gére le cas des tailles de fichier négatives*/
    if($b > 0)
    {
        $e = (int)(log($b,1024));
        /**Si on a pas l'unité on retourne en To*/
        if(isset($translatedUnits[$e]) === false)
        {
            $e = 4;
        }
        $b = $b/pow(1024,$e);
    }
    else
    {
        $b = 0;
        $e = 0;
    }
    return sprintf($format.' %s',$b,$translatedUnits[$e]);
}

/**
 * convert a size (in octet) to a filesize string (xx Mo)
 */ 
function filesizeToInt($size)
{
  // regexp is not optimize
  $int_size = intval($size);
  $unit     = substr(strval($size), strlen(strval($int_size)));

  switch ($unit) 
  {
    case 'o':
      $size = $int_size;
      break;
      
    case 'K':
      $size = round($int_size*1024);
      break;
      
    case 'M':
      $size = round($int_size*1048576);
      break;
      
    case 'G':
      $size = round($int_size*1073741824);
      break;
      
    default:
    	break;
  }
	return $size;
}

/**
 * based on a valid extension image
 */ 
function getImgName($path)
{
  $return = '';
  $arrayOfExt = array(
                        0   => 'gif',
                        1   => 'jpg',
                        2   => 'jpeg',
                        3   => 'png',
                        4   => 'bmp', 
                );
  $partsPath = pathinfo($path);
  if (in_array($partsPath['extension'], $arrayOfExt))
  {
    $return = substr($partsPath['basename'], 0, (-1)*strlen('.'.$partsPath['extension']));
  }
  return $return;
}

if (!function_exists('http_build_query')) {
    function http_build_query($data, $prefix='', $sep='', $key='')
    {
        $return = array();
        foreach ((array)$data as $k => $v)
        {
            if (is_int($k) && $prefix != null)
            {
                $k = urlencode($prefix . $k);
            }
            if ((!empty($key)) || ($key === 0))  $k = $key.'['.urlencode($k).']';
            if (is_array($v) || is_object($v))
            {
                array_push($ret, http_build_query($v, '', $sep, $k));
            }
            else
            {
                array_push($ret, $k.'='.urlencode($v));
            }
        }
        if (empty($sep))
        {
           $sep = ini_get('arg_separator.output');
        }
        return implode($sep, $ret);
    }
}

if (!function_exists('mime_content_type')) 
{
    function mime_content_type($filename) 
    {
        $finfo = new FileInfo(FILEINFO_MIME);
        $mimetype = $finfo->file($finfo, $filename);
        $finfo->close($finfo);
        return $mimetype;
    }
}

if ( !function_exists('sys_get_temp_dir') )
{
    function sys_get_temp_dir()
    {
        $return = false;
        $upload_tmp_dir = ini_get('upload_tmp_dir');
		
        if ( !empty($_ENV['TMP']) )
        {
            $return = realpath( $_ENV['TMP'] );
        }
        else if ( !empty($_ENV['TMPDIR']) )
        {
            $return = realpath( $_ENV['TMPDIR'] );
        }
        else if ( !empty($_ENV['TEMP']) )
        {
            $return = realpath( $_ENV['TEMP'] );
        }
        else if ( !empty($upload_tmp_dir))
        {
            $return = realpath($upload_tmp_dir);
        }
        else
        {
            $temp_file = tempnam(md5(uniqid(rand(), true)), '');
            if ($temp_file)
            {
                $temp_dir = realpath(dirname($temp_file));
                unlink($temp_file);
                $return = $temp_dir;
            }
            else
            {
                $return = false;
            }
        }
        return $return;
    }
}

?>
