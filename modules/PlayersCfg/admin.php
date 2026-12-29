<?php
/**
 * @desc      This plugins is set to upload your config file to your nuked
 * @author    donald_duck <donald_duck@team-df.org>
 * @version   0.0.1
 * @since     Tue, Aug 11th 2009
 * @license   GPL v2
 * @package   PlayerCfg
 * @todo
 */

 // require files
 error_reporting(-1);
 require_once(dirname(__FILE__).'/ini/constants.ini.php');
 require_once(PATH_LIBDF.LIBDF);

 // pre-requires
 checkIndexInUri();
 checkModInUri(MOD_NAME);
 include_langs(LANG);

 // module index var
 $controller = '';

 // begin
 opentable();
 if (MOD_ACC_USER == -1 || MOD_ACC_ADM == -1)
 {
    moduleOff();
 }
 else if (MOD_ACC_ADM == 1 && MOD_ACC_CURR == 0)
 {
    adminEntrance();
 }
 else if (isUserAccess())
 {
    global $PDO_NUKED;
    $connexionString_NUKED = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.'';
    $PDO_NUKED = &new PDO($connexionString_NUKED, DB_USER, DB_PASS);
    $PDO_NUKED->setAttribute(PDO_ATTR_PERSISTENT, true);

    callOperation($controller);

    //$PDO_PCFG->close();
 }
 else
 {
    noEntrance();
 }
 closetable();
 // end
?>