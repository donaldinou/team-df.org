<?php

if (!class_exists('Fileinfo'))
{
  define('FILEINFO_NONE',           0); // (entier) Aucun traitement spécial. 
  define('FILEINFO_SYMLINK',        1); // (entier) Suit les symlinks. 
  define('FILEINFO_MIME',           2); // (entier) Retourne une chaîne de caractères mime, au lieu d'une description textuelle. 
  define('FILEINFO_COMPRESS',       3); // (entier) Décompresse les fichiers compressés. 
  define('FILEINFO_DEVICES',        4); // (entier) Regarde les contenus des blocs ou les dispositifs spéciaux de caractères. 
  define('FILEINFO_CONTINUE',       5); // (entier) Retourne toutes les données trouvées, pas seulement la première. 
  define('FILEINFO_PRESERVE_ATIME', 6); // (entier) Si possible, conserve le temps d'accès au fichier original. 
  define('FILEINFO_RAW',            7); // (entier) Ne traduit pas les caractères non imprimables en représentation octale \ooo. 
  
  class Fileinfo
  {
    var $options;
    var $magic; //magic_open
    
    /**
     * Mapping between file extension and MIME type.
     *
     * @internal The array is sorted alphabetically by value and with primary
     *  extension first. Be careful about not adding duplicate keys - PHP
     *  silently ignores duplicates. The following command can be used for
     *  checking for duplicates:
     *    grep "=> '" Extension.php | cut -d\' -f2 | sort | uniq -d
     *  application/octet-stream is generally used as fallback when no other
     *  MIME-type can be found, but the array does not contain a lot of such
     *  unknown extension. One entry exists, though, to allow detection of
     *  file extension for this MIME-type.
     *
     * @var array
     */
    var $mime_array = array (
                              'ez'        => 'application/andrew-inset',
                              'atom'      => 'application/atom+xml',
                              'jar'       => 'application/java-archive',
                              'hqx'       => 'application/mac-binhex40',
                              'cpt'       => 'application/mac-compactpro',
                              'mathml'    => 'application/mathml+xml',
                              'doc'       => 'application/msword',
                              'dat'       => 'application/octet-stream',
                              'oda'       => 'application/oda',
                              'ogg'       => 'application/ogg',
                              'pdf'       => 'application/pdf',
                              'ai'        => 'application/postscript',
                              'eps'       => 'application/postscript',
                              'ps'        => 'application/postscript',
                              'rdf'       => 'application/rdf+xml',
                              'rss'       => 'application/rss+xml',
                              'smi'       => 'application/smil',
                              'smil'      => 'application/smil',
                              'gram'      => 'application/srgs',
                              'grxml'     => 'application/srgs+xml',
                              'kml'       => 'application/vnd.google-earth.kml+xml',
                              'kmz'       => 'application/vnd.google-earth.kmz',
                              'mif'       => 'application/vnd.mif',
                              'xul'       => 'application/vnd.mozilla.xul+xml',
                              'xls'       => 'application/vnd.ms-excel',
                              'xlb'       => 'application/vnd.ms-excel',
                              'xlt'       => 'application/vnd.ms-excel',
                              'xlam'      => 'application/vnd.ms-excel.addin.macroEnabled.12',
                              'xlsb'      => 'application/vnd.ms-excel.sheet.binary.macroEnabled.12',
                              'xlsm'      => 'application/vnd.ms-excel.sheet.macroEnabled.12',
                              'xltm'      => 'application/vnd.ms-excel.template.macroEnabled.12',
                              'docm'      => 'application/vnd.ms-word.document.macroEnabled.12',
                              'dotm'      => 'application/vnd.ms-word.template.macroEnabled.12',
                              'ppam'      => 'application/vnd.ms-powerpoint.addin.macroEnabled.12',
                              'pptm'      => 'application/vnd.ms-powerpoint.presentation.macroEnabled.12',
                              'ppsm'      => 'application/vnd.ms-powerpoint.slideshow.macroEnabled.12',
                              'potm'      => 'application/vnd.ms-powerpoint.template.macroEnabled.12',
                              'ppt'       => 'application/vnd.ms-powerpoint',
                              'pps'       => 'application/vnd.ms-powerpoint',
                              'odc'       => 'application/vnd.oasis.opendocument.chart',
                              'odb'       => 'application/vnd.oasis.opendocument.database',
                              'odf'       => 'application/vnd.oasis.opendocument.formula',
                              'odg'       => 'application/vnd.oasis.opendocument.graphics',
                              'otg'       => 'application/vnd.oasis.opendocument.graphics-template',
                              'odi'       => 'application/vnd.oasis.opendocument.image',
                              'odp'       => 'application/vnd.oasis.opendocument.presentation',
                              'otp'       => 'application/vnd.oasis.opendocument.presentation-template',
                              'ods'       => 'application/vnd.oasis.opendocument.spreadsheet',
                              'ots'       => 'application/vnd.oasis.opendocument.spreadsheet-template',
                              'odt'       => 'application/vnd.oasis.opendocument.text',
                              'odm'       => 'application/vnd.oasis.opendocument.text-master',
                              'ott'       => 'application/vnd.oasis.opendocument.text-template',
                              'oth'       => 'application/vnd.oasis.opendocument.text-web',
                              'potx'      => 'application/vnd.openxmlformats-officedocument.presentationml.template',
                              'ppsx'      => 'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
                              'pptx'      => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                              'xlsx'      => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                              'xltx'      => 'application/vnd.openxmlformats-officedocument.spreadsheetml.template',
                              'docx'      => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                              'dotx'      => 'application/vnd.openxmlformats-officedocument.wordprocessingml.template',
                              'vsd'       => 'application/vnd.visio',
                              'wbxml'     => 'application/vnd.wap.wbxml',
                              'wmlc'      => 'application/vnd.wap.wmlc',
                              'wmlsc'     => 'application/vnd.wap.wmlscriptc',
                              'vxml'      => 'application/voicexml+xml',
                              'bcpio'     => 'application/x-bcpio',
                              'vcd'       => 'application/x-cdlink',
                              'pgn'       => 'application/x-chess-pgn',
                              'cpio'      => 'application/x-cpio',
                              'csh'       => 'application/x-csh',
                              'dcr'       => 'application/x-director',
                              'dir'       => 'application/x-director',
                              'dxr'       => 'application/x-director',
                              'dvi'       => 'application/x-dvi',
                              'spl'       => 'application/x-futuresplash',
                              'tgz'       => 'application/x-gtar',
                              'gtar'      => 'application/x-gtar',
                              'hdf'       => 'application/x-hdf',
                              'js'        => 'application/x-javascript',
                              'skp'       => 'application/x-koan',
                              'skd'       => 'application/x-koan',
                              'skt'       => 'application/x-koan',
                              'skm'       => 'application/x-koan',
                              'latex'     => 'application/x-latex',
                              'nc'        => 'application/x-netcdf',
                              'cdf'       => 'application/x-netcdf',
                              'sh'        => 'application/x-sh',
                              'shar'      => 'application/x-shar',
                              'swf'       => 'application/x-shockwave-flash',
                              'sit'       => 'application/x-stuffit',
                              'sv4cpio'   => 'application/x-sv4cpio',
                              'sv4crc'    => 'application/x-sv4crc',
                              'tar'       => 'application/x-tar',
                              'tcl'       => 'application/x-tcl',
                              'tex'       => 'application/x-tex',
                              'texinfo'   => 'application/x-texinfo',
                              'texi'      => 'application/x-texinfo',
                              't'         => 'application/x-troff',
                              'tr'        => 'application/x-troff',
                              'roff'      => 'application/x-troff',
                              'man'       => 'application/x-troff-man',
                              'me'        => 'application/x-troff-me',
                              'ms'        => 'application/x-troff-ms',
                              'ustar'     => 'application/x-ustar',
                              'src'       => 'application/x-wais-source',
                              'xhtml'     => 'application/xhtml+xml',
                              'xht'       => 'application/xhtml+xml',
                              'xslt'      => 'application/xslt+xml',
                              'xml'       => 'application/xml',
                              'xsl'       => 'application/xml',
                              'dtd'       => 'application/xml-dtd',
                              'zip'       => 'application/zip',
                              'au'        => 'audio/basic',
                              'snd'       => 'audio/basic',
                              'mid'       => 'audio/midi',
                              'midi'      => 'audio/midi',
                              'kar'       => 'audio/midi',
                              'mpga'      => 'audio/mpeg',
                              'mp2'       => 'audio/mpeg',
                              'mp3'       => 'audio/mpeg',
                              'aif'       => 'audio/x-aiff',
                              'aiff'      => 'audio/x-aiff',
                              'aifc'      => 'audio/x-aiff',
                              'm3u'       => 'audio/x-mpegurl',
                              'wma'       => 'audio/x-ms-wma',
                              'wax'       => 'audio/x-ms-wax',
                              'ram'       => 'audio/x-pn-realaudio',
                              'ra'        => 'audio/x-pn-realaudio',
                              'rm'        => 'application/vnd.rn-realmedia',
                              'wav'       => 'audio/x-wav',
                              'pdb'       => 'chemical/x-pdb',
                              'xyz'       => 'chemical/x-xyz',
                              'bmp'       => 'image/bmp',
                              'cgm'       => 'image/cgm',
                              'gif'       => 'image/gif',
                              'ief'       => 'image/ief',
                              'jpeg'      => 'image/jpeg',
                              'jpg'       => 'image/jpeg',
                              'jpe'       => 'image/jpeg',
                              'png'       => 'image/png',
                              'svg'       => 'image/svg+xml',
                              'tiff'      => 'image/tiff',
                              'tif'       => 'image/tiff',
                              'djvu'      => 'image/vnd.djvu',
                              'djv'       => 'image/vnd.djvu',
                              'wbmp'      => 'image/vnd.wap.wbmp',
                              'ras'       => 'image/x-cmu-raster',
                              'ico'       => 'image/x-icon',
                              'pnm'       => 'image/x-portable-anymap',
                              'pbm'       => 'image/x-portable-bitmap',
                              'pgm'       => 'image/x-portable-graymap',
                              'ppm'       => 'image/x-portable-pixmap',
                              'rgb'       => 'image/x-rgb',
                              'xbm'       => 'image/x-xbitmap',
                              'psd'       => 'image/x-photoshop',
                              'xpm'       => 'image/x-xpixmap',
                              'xwd'       => 'image/x-xwindowdump',
                              'eml'       => 'message/rfc822',
                              'igs'       => 'model/iges',
                              'iges'      => 'model/iges',
                              'msh'       => 'model/mesh',
                              'mesh'      => 'model/mesh',
                              'silo'      => 'model/mesh',
                              'wrl'       => 'model/vrml',
                              'vrml'      => 'model/vrml',
                              'ics'       => 'text/calendar',
                              'ifb'       => 'text/calendar',
                              'css'       => 'text/css',
                              'csv'       => 'text/csv',
                              'html'      => 'text/html',
                              'htm'       => 'text/html',
                              'txt'       => 'text/plain',
                              'asc'       => 'text/plain',
                              'rtx'       => 'text/richtext',
                              'rtf'       => 'text/rtf',
                              'sgml'      => 'text/sgml',
                              'sgm'       => 'text/sgml',
                              'tsv'       => 'text/tab-separated-values',
                              'wml'       => 'text/vnd.wap.wml',
                              'wmls'      => 'text/vnd.wap.wmlscript',
                              'etx'       => 'text/x-setext',
                              'mpeg'      => 'video/mpeg',
                              'mpg'       => 'video/mpeg',
                              'mpe'       => 'video/mpeg',
                              'qt'        => 'video/quicktime',
                              'mov'       => 'video/quicktime',
                              'mxu'       => 'video/vnd.mpegurl',
                              'm4u'       => 'video/vnd.mpegurl',
                              'flv'       => 'video/x-flv',
                              'asf'       => 'video/x-ms-asf',
                              'asx'       => 'video/x-ms-asf',
                              'wmv'       => 'video/x-ms-wmv',
                              'wm'        => 'video/x-ms-wm',
                              'wmx'       => 'video/x-ms-wmx',
                              'avi'       => 'video/x-msvideo',
                              'ogv'       => 'video/ogg',
                              'movie'     => 'video/x-sgi-movie',
                              'ice'       => 'x-conference/x-cooltalk',
                            );
    
    //$finfo    = finfo_open(FILEINFO_MIME);
    //    $mimetype = finfo_file($finfo, $filename);
    //    finfo_close($finfo);
    //    return $mimetype;
    
    /**
     * @desc Constructor
     * @see finfo_open     
     */         
    function Fileinfo($options=FILEINFO_NONE, $magic_file=null)
    {
      $this->options = $options;
      $this->magic = $magic_file;
      
    }
    
    /**
     *@desc Destructor
     */         
    function _Fileinfo()
    {
      
    }
    
    /**
     * @desc Retourne des informations à propos une chaîne de caractères tampon
     *      resource $finfo  Ressource Fileinfo retournée par finfo_open(). 
     *      string $string= NULL  Contenu d'un fichier à être vérifié. 
     *      [, int $options= FILEINFO_NONE  Une ou une union de plusieurs constantes Fileinfo. 
     *      [, resource $context= NULL  ]]  
     * @return String Retourne une description textuelle de l'argument string  ou FALSE si une erreur s'est produite.         
     */         
    function buffer($finfo, $string=null, $options= FILEINFO_NONE,$context=null)
    {
      $this->_buffer($string, $options, $context);
    }
    
    /**
     * @desc use by finfo_buffer    
     * @access private
     * @return string     
     */         
    function _buffer($string=null, $options=FILEINFO_NONE, $context=null)
    {
      return '';
    }
    
    /**
     * @desc Ferme une ressource fileinfo
     * resource $finfo Ressource Fileinfo retournée par finfo_open(). 
     * Cette fonction retourne TRUE en cas de succès, FALSE en cas d'échec.           
     */         
    function close($finfo)
    {
      $this->_Fileinfo();
      return true;
    }
    
    /**
     * @desc Retourne des informations à propos d'un fichier
     * resource $finfo Ressource Fileinfo retournée par finfo_open(). 
     * string $file_name Nom d'un fichier à être vérifié. 
     * int $options Une ou une union de plusieurs constantes Fileinfo. 
     * resource $context Pour une description de contexts, référez-vous à <a href="http://fr3.php.net/manual/fr/ref.stream.php">Fonctions sur les flux.</a>  
     * @return string Retourne une description textuelle du contenu de l'argument filename  ou FALSE si une erreur s'est produite.                       
     */         
    function file($finfo, $file_name=null, $options=FILEINFO_NONE, $context=null)
    {
      $return = false;
      switch ($finfo) 
      {
        default:
          $return = $this->_File($file_name, $options, $context);
        	break;
      }
      if (empty($return))
      {
        $return = false;
      }
      
      return $return;
    }
    
    /**
     * @desc used by finfo_file    
     * @access private    
     * @return string      
     */         
    function _file($file_name=null, $options=FILEINFO_NONE, $context=null)
    {
      if (!file_exists($file_name)) 
      {
        // doesn't exist
      }

      if (!is_readable($file_name)) 
      {
        // pas lisable
      }
      
      if (empty($file_name))
      {
        // pas de fichier
        return '';
      }
      
      $extension = substr(strrchr($file_name, '.'), 1);
      if (empty($extension))
      {
        // no extension
        return '';
      }
      
      if (!array_key_exists($extension, $this->mime_array))
      {
        // extension non autorisé
        return '';
      }
      
      return $this->mime_array[$extension];
    }
    
    /**
     * @desc Crée une nouvelle ressource fileinfo
     * int $options Une ou une union de plusieurs constantes Fileinfo.
     * string $magic_file Nom de fichier d'une base de données magique, normalement quelque chose comme /path/to/magic.mime. 
     *      Si non spécifié, la variable d'environnement MAGIC est utilisée. 
     *      Si cette variable n'est pas fixée non plus, /usr/share/misc/magic est utilisé. 
     *      L'extension .mime et/ou .mgc est ajoutée si approprié.    
     * Retourne une ressource de base de données magique en cas de succès ou FALSE en cas d'échec.              
     */         
    function open($options=FILEINFO_NONE, $magic_file=null)
    {
      $this->Fileinfo($options, $magic_file);
      return $this;
    }
    
    /**
     * @desc Fixe des options de configuration libmagic
     * resource $finfo Ressource Fileinfo retournée par finfo_open(). 
     * int $options Une ou une union de plusieurs constantes Fileinfo.
     * Cette fonction retourne TRUE en cas de succès, FALSE en cas d'échec.                 
     */         
    function set_flags($finfo, $options)
    {
      
    }
    
    /**
     * @desc used by fino_set_flags
     * @acces private     
     */         
    function _set_flags($options)
    {
      return true;
    }
    
    /*function get_mime_type($filename,$mimePath = '../etc')
    {
       $fileext = substr(strrchr($filename, '.'), 1);
       if (empty($fileext)) return (false);
       $regex = "/^([\w\+\-\.\/]+)\s+(\w+\s)*($fileext\s)/i";
       $lines = file("$mimePath/mime.types", FILE_IGNORE_NEW_LINES);
       foreach($lines as $line) {
          if (substr($line, 0, 1) == '#') continue; // skip comments
          if (!preg_match($regex, $line, $matches)) continue; // no match to the extension
          return ($matches[1]);
       }
       return (false);  // no match at all
    }*/
    
    /*function get_mime_array($mimePath = '../etc')
    {
       $regex = "/([\w\+\-\.\/]+)\t+([\w\s]+)/i";
       $lines = file("$mimePath/mime.types", FILE_IGNORE_NEW_LINES);
       foreach($lines as $line) {
          if (substr($line, 0, 1) == '#') continue; // skip comments
          if (!preg_match($regex, $line, $matches)) continue; // skip mime types w/o any extensions
          $mime = $matches[1];
          $extensions = explode(" ", $matches[2]);
          foreach($extensions as $ext) $mimeArray[trim($ext)] = $mime;
       }
       return ($mimeArray);
    }*/
  }

}

?>