<?php

// Security
if (preg_match('/constants.ini.php/', $_SERVER['PHP_SELF']))
{
  header('HTTP/1.0 404 Not Found');
	header('Status: 404 Not Found');
	exit;
}

##
# Temp var
##
$basename = basename($_SERVER['REQUEST_URI'], '.php');
parse_str($basename, $basename_out);

##
# global var
##
global $language;
global $nuked;
global $user;
global $global;
global $db_prefix;

##
# Global Style var
##
global $bgcolor1;
global $bgcolor2;
global $bgcolor3;

##
# Modifiable vars
##
$path_extra      = 'modules/PlayersCfg/';  // this must be the parent path of using folder
$default_page    = 'index';                // this must be an existing view action
$default_action  = 'main';                 // this must be an existing function from the associated controller

##
# Global constants
##
define('MOD_PRE',       'pcfg');
define('MOD_NAME',      'PlayersCfg');
define('PCFG_VERSION',  '0.0.1');
define('DEBUG',         '1');
define('LANG',          $language);
define('MOD_DEF_PAGE',  $default_page);
define('MOD_DEF_OP',    $default_action);
define('MOD_USER_CURR', (!empty($user)) ? $user[0] : null);
define('MOD_ACC_USER',  intval(nivo_mod(MOD_NAME)));
define('MOD_ACC_ADM',   intval(admin_mod(MOD_NAME)));
define('MOD_ACC_CURR',  (!empty($user)) ? intval($user[1]) : 0);
define('DB_HOST',       $global['db_host']);
define('DB_NAME',       $global['db_name']);
define('DB_USER',       $global['db_user']);
define('DB_PASS',       $global['db_pass']);
define('DB_PREFIX',     $db_prefix);
define('G_MOD_PREFIX',  DB_PREFIX.'_'.MOD_PRE.'_');

##
# Tables variable
##
define('PCFG_MENU',     'menu');
define('PCFG_SUBMENU',  'submenu');
define('PCFG_COMMAND',  'command');
define('PCFG_CMDPLAYS', 'commandplayers');

##
# Path constants
##
define('PATH_MODULES',  'modules/');
define('PATH_VIEW_FLD', (isset($basename_out['page']) && !empty($basename_out['page'])) ? $basename_out['page'].'/' : MOD_DEF_PAGE.'/');
define('PATH_CURR_MOD', PATH_MODULES.MOD_NAME.'/');
define('PATH_ROOT',     realpath(dirname(__FILE__).'/../').'/');
define('PATH_LANG',     PATH_ROOT.'lang/');
define('PATH_HELP',     PATH_ROOT.'help/');
define('PATH_HTML',     PATH_ROOT.'html/');
define('PATH_PHTML',    PATH_CURR_MOD.'html/');
  define('PATH_FILES',  PATH_HTML.'files/');
  define('PATH_IMG',    PATH_HTML.'img/');
  define('PATH_CSS',    PATH_HTML.'css/');
  define('PATH_JS',     PATH_HTML.'js/');
  define('PATH_DOCS',   PATH_HTML.'docs/');
define('PATH_SQL',      PATH_ROOT.'sql/');
define('PATH_ETC',      PATH_ROOT.'etc/');

##
# LibDF parameter
##
define('PATH_USING',    $path_extra.'using/');
define('PATH_LIBDF',    PATH_USING.'libdf/');
  define('PATH_CLASS',  PATH_LIBDF.'class/');
 	define('PATH_LIB',    PATH_LIBDF.'lib/');
	define('PATH_HELPER', PATH_LIBDF.'helper/');
	define('PATH_LHTML',  PATH_LIBDF.'html/');
	define('PATH_PLHTML', $path_extra.'using/libdf/html/');
    define('PATH_LJS',  PATH_LHTML.'js/');
    define('PATH_LCSS', PATH_LHTML.'css/');
    define('PATH_LIMG', PATH_LHTML.'img/');
define('LIBDF',         'libdf.lib.php');

##
# Extension constants
##
define('EXT_CSS',         '.css');
define('EXT_JS',          '.js');
define('EXT_HTML',        '.html.php');
define('EXT_CLASS',       '.class.php');
define('EXT_MODEL',       '.model.php');
define('EXT_CONTROLLER',  '.controller.php');
define('EXT_LANG',        '.lang.php');
define('EXT_HELP',        '.help.php');
define('EXT_INI',         '.ini.php');

##
# Pages annexes statiques
##
define('MOD_HTML_HEAD', 'header');
define('MOD_HTML_FOOT', 'footer');
?>
