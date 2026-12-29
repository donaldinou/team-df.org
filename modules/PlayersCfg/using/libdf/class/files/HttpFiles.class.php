<?php

if (!isset($MAX_FILE_SIZE))
{
  $MAX_FILE_SIZE = 1000000000000;
}

class HttpFiles
{
  var $name;
  var $mime_type;
  var $type;
  var $tmp_name;
  var $error;
  var $size;
  
  var $_tmp_directory;
  
  // $content
  // $path
  
  function HttpFiles()
  {
    $this->name           = '';
    $this->mime_type      = '';
    $this->type           = '';
    $this->tmp_name       = '';
    $this->error          = 0;
    $this->size           = 0;
    
    $this->_tmp_directory = sys_get_temp_dir();
  }
  
  function _HttpFiles()
  {
    unlink($this->tmp_name);
    
    $this->name           = null;
    $this->mime_type      = null;
    $this->type           = null;
    $this->tmp_name       = null;
    $this->error          = null;
    $this->size           = null;
  }
  
  function _setError()
  {
    global $MAX_FILE_SIZE;
	
    $upload_max_filesize = ini_get('upload_max_filesize');
    if (!is_numeric($upload_max_filesize))
    {
      $upload_max_filesize = filesizeToInt($upload_max_filesize);
    }
    if (intval($this->size) > intval($upload_max_filesize))
    {
      $this->error = 1;
    }
    else if (intval($this->size) > intval($MAX_FILE_SIZE))
    {
      $this->error = 2;
    }
    else if (empty($this->size))
    {
      $this->error = 4;
    }
    else if (!$this->_tmp_directory)
    {
      $this->error = 6;
    }
  }
  
  /**
   * Ecrit le contenu de l'objet dans le fichier temporaire
   */     
  function _write($content)
  {
    $return = false;
    $this->error = 3;
    
    $handle   = fopen($this->tmp_name, 'w');
    if ($handle)
    {
      $content  = fwrite($handle, $content);
      fclose($handle);
      if ($content)
      {
        $this->error = 0;
        $return = strlen($content);
      }
    }
    return $return;
  }
  
  /**
   * lit le contenu de l'objet
   */     
  function _read()
  {
    $return = false;
    $this->error = 3;
    
    $handle   = fopen($this->name, 'r');
    if ($handle)
    {
      $content  = fread($handle, $this->size);
      fclose($handle);
      if ($content)
      {
        $this->error = 0;
        $return = $content;
      }
    }
    return $return;
  }
  
  /**
   * Ouvre un fichier pour le transformer en $_FILES
   */     
  function open($file, $prefix='')
  {
    if (is_file($file) && is_readable($file))
    {
      $this->name             = $file;
      $this->mime_type        = mime_content_type($file);
      $this->type             = filetype($file);
      $this->tmp_name         = (!empty($this->_tmp_directory)) ? tempnam($this->_tmp_directory, $prefix) : '';
      $this->size             = filesize($file);
      $this->_setError();
    }
    else
    {
      $this->error = 3;
    }
    if ($this->error === 0)
    {
      $content = $this->_read();
      $this->_write($content);
    }
    
    return $this->error;
  }
  
  /**
   * Creer un objet $_FILES à partir d'un nom et d'un contenu stream 
   */     
  function openStream($filename, $stream, $prefix='')
  {
      $this->name             = $filename;
      $this->mime_type        = mime_content_type($filename);
      $this->type = substr(strrchr($filename, '.'), 1);
      $this->tmp_name         = (!empty($this->_tmp_directory)) ? tempnam($this->_tmp_directory, $prefix) : '';
      if ($this->_write($stream))
      {
        $this->size             = filesize($this->tmp_name);
        $this->type             = filetype($this->tmp_name);
        $this->_setError();
      }
      
      return $this->error;
  }
  
  function toArray()
  {
    return array (
                    'name'      => $this->name,
                    'type'      => $this->mime_type,
                    'tmp_name'  => $this->tmp_name,
                    'error'     => $this->error,
                    'size'      => $this->size
            );
  }
  
  function close()
  {
    $this->_HttpFiles();
  }
  
  function getName()
  {
    return $this->name;
  }
  
  function getMimeType()
  {
    return $this->type;
  }
  
  function getType()
  {
    return $this->type;
  }
  
  function getTmpName()
  {
    return $this->tmp_name;
  }
  
  function getError()
  {
    return $this->error;
  }
  
  function getSize()
  {
    return $this->size;
  }
  
  function setName($value)
  {
    if (is_string($value) && !empty($value))
    {
      $this->name = $value;
    }
  }
  
  function setMimeType($value)
  {
    if (is_string($value) && !empty($value))
    {
      $this->type = $value;
    }
  }
  
  function setType($value)
  {
    if (is_string($value) && !empty($value))
    {
      $this->type = $value;
    }
  }
  
  function setTmpName($value)
  {
    if (is_string($value) && !empty($value))
    {
      $this->tmp_name = $value;
    }
  }
  
  function setError($value)
  {
    if (is_numeric($value) && !empty($value))
    {
      $this->error = $value;
    }
  }
  
  function setSize($value)
  {
    if (is_numeric($value) && !empty($value))
    {
      $this->size = $value;
    }
  }
}
?>