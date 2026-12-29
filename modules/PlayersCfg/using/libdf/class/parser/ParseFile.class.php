<?php
mb_internal_encoding("UTF-8");

/**
 * @todo read and write
 */ 
class ParseFile()
{
  var $buffer;
  var $file;
  var $path;
    
  /**
   * @desc Constructeur de la classe
   * @param String $file Nom du fichier
   * @param String $path Chemin du fichier  
	 * @return void
	 * @since 1.0 - 9 août 09
	 * @access public
	 */
  function ParseFile($file='', $path='') 
  {
    if (!file_exists($path.$file) || !is_file($path.$file)) 
    {
      return false;
		}
		$this->file = $file;
		$this->path = $path;
		$this->buffer = '';
  }
  
  function load()
  {
    $this->buffer = file($this->path.$this->file, FILE_USE_INCLUDE_PATH | 
                                                  FILE_IGNORE_NEW_LINES | 
                                                  FILE_SKIP_EMPTY_LINES |
                                                  FILE_TEXT);
    if (!$this->buffer)
    {
      return false;
    }
  }
}
?>
