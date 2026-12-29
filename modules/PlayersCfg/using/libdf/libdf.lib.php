<?php

 # require etc
 require_once(PATH_LIBDF.'ini/libdf'.EXT_INI);
 require_once(PATH_LIB.'functions.php');
 ####
 
 # using class
 using('controllers/Meta',              EXT_CONTROLLER);
 using('model/Meta',                    EXT_MODEL);
 using('database/PDO',                  EXT_CLASS);
 using('collection/arrayList',          EXT_CLASS);
 using('collection/arrayListDatabase',  EXT_CLASS);
 using('string/StringBuilder',          EXT_CLASS);
 using('pagination/Paginated',          EXT_CLASS);
 using('files/Upload',                  EXT_CLASS);
 using('files/HttpFiles',               EXT_CLASS);
 using('files/Fileinfo',                EXT_CLASS);
 using('zip/ZipFile',                   EXT_CLASS);
 using('history/History',               EXT_CLASS);
 ####

?>