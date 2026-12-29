<?php
using('collection/PcfgMenus', EXT_CLASS);
using('collection/PcfgSubmenus', EXT_CLASS);
using('collection/PcfgCommands', EXT_CLASS);
using('collection/PcfgCommandsPlayers', EXT_CLASS);
using('collection/Users', EXT_CLASS);
using('collection/Games', EXT_CLASS);

class PlayersCfgController extends MetaController
{
  var $activeTab;
  var $pcfgMenus;
  var $pcfgSubMenus;
  var $pcfgCommands;
  var $users;
  var $games;
  
  function PlayersCfgController()
  {
    MetaController::MetaController();
    
    $this->activeTab = '';
    $this->pcfgMenus = new PcfgMenus();
    $this->pcfgSubmenus = new PcfgSubmenus();
    $this->pcfgCommands = new PcfgCommands();
    $this->users = new Users();
    $this->games = new Games();
  }
  
  function head()
  {
    MetaController::head();
    
  }
  
  function foot()
  {
    MetaController::foot();
  }
  
  function main()
  {
    $this->users->load();
    $this->title = _MEMBERS_LIST;
  }
  
  function admin_main()
  {
    $this->users->load();
    $this->title = _MEMBERS_LIST;
  }
  
  function view($playerId)
  {
   
    $playerId = htmlentities($playerId);
    $player = new User();
    
    if (!$player->load($playerId))
    {
       echo 'joueur absent';
       redirect_df('index.php?file=PlayersCfg&op=main', 2);
    }
    
    $this->pcfgMenus->load();
    $this->pcfgSubmenus->load('id_menu', 'ASC');
    $this->pcfgCommands->load('id_submenu', 'ASC');
    $this->games->load();
    
    $commandsPlayers = new PcfgCommandsPlayers();
    $commandsPlayers->loadPlayer($player->getId());
    $playerCommands = new PcfgCommands();
    
    foreach($this->pcfgCommands->getCollection() as $kele => $element)
    {
      foreach ($commandsPlayers->getCollection() as $kobject => $object) 
      {
        if ($element->getId() == $object->getIdCommand())
        {
          $element->setValue($object->getValue());
          break;
        }
      }
      $playerCommands->add($element);
    }
    
    $this->title = _VIEW_CONFIG_OF.' '.$player->getPseudo();
    if ((MOD_USER_CURR == $player->getId()) || (MOD_ACC_CURR>=MOD_ACC_ADM))
    {
       $this->title .= '<span style="float: right; text-align: right; padding-right: 3px;">'.
                          '<a href="javascript:void(0);" onclick="javascript:hideShow(\'upload_playercfg_container\');">'.
                            '['._UPLOAD.']'.
                          '</a>'.
                       '</span>';
       $this->title .= '<span style="float: right; text-align: right; padding-right: 3px;">'.
                          '<a href="index.php?file='.MOD_NAME.'&op=edit&PlayersCfg[player]='.$player->getId().'">'.
                            '['._EDIT.']'.
                          '</a>'.
                       '</span>';
    }
    
    $this->datas['player'] = $player;
    $this->datas['player_commands'] = $playerCommands->getCollection();
  }
  
  function edit($playerId)
  {
    global $user;

    $playerId = htmlentities($playerId);
    $player = new User();
    
    if (!$player->load($playerId))
    {
       redirect_df('index.php?file=PlayersCfg&op=main', 2);
    }
    $this->title = _EDIT_CONFIG_OF.' '.$player->getPseudo();
    
    if ((MOD_USER_CURR == $player->getId()) || (MOD_ACC_CURR>=MOD_ACC_ADM))
    {
       $this->title .= '<span style="float: right; text-align: right; padding-right: 3px;">'.
                          '<a href="index.php?file='.MOD_NAME.'&op=edit&PlayersCfg[player]='.$player->getId().'">'.
                            '['._EDIT.']'.
                          '</a>'.
                       '</span>';
       $this->title .= '<span style="float: right; text-align: right; padding-right: 3px;">'.
                          '<a href="javascript:void(0);" onclick="javascript:hideShow(\'upload_playercfg_container\');">'.
                            '['._UPLOAD.']'.
                          '</a>'.
                       '</span>';
    }
    
    $this->datas['player'] = $player;
  }
  
  function admin_edit($playerId)
  {
    $this->edit($playerId);
  }
  
  function upload($playerId, $configFile, $userconfigFile, $menuFile, $additionalFile)
  {
    $this->title = 'successfully up';
    
    if (isPost())
    {
      $playerId = htmlentities($playerId);
      $player = new User();
      if (!$player->load($playerId))
      {
         redirect_df('index.php?file=PlayersCfg&op=main', 2);
      }
      
      if ((MOD_USER_CURR == $player->getId()) || (MOD_ACC_CURR>=MOD_ACC_ADM))
      {
         // parse fichier
         
         // transform le tout en zip
         // contenu du fichier
         ///*
         $fp = fopen($configFile['tmp_name'], 'r');
         $content = fread($fp, filesize($configFile['tmp_name']));
         fclose ($fp);
         
         $zip = new ZipFile();
         $zip->addfile($content, $configFile['name']);
         
         $archive = new HttpFiles();
         $archive->_tmp_directory = '/tmp/';
         $archive->openStream($player->getPseudo().'.zip', $zip->file(), 'php');
         $file = $archive->toArray();
         //*/
         //$file = $configFile;
         /*
         $_FILES[$player->getPseudo()] = $file;
         $GLOBALS['HTTP_POST_FILES'][$player->getPseudo()] = $file;
         $GLOBALS[$player->getPseudo().'_name'] = $file['name'];
         $GLOBALS[$player->getPseudo().'_type'] = $file['type'];
         $GLOBALS[$player->getPseudo().''] = $file['tmp_name'];
         $GLOBALS[$player->getPseudo().'_size'] = $file['size'];
         */
         
         echo mime_content_type($file['tmp_name']);
         
         $handle = new Upload($file['tmp_name'], 'fr_FR');
         $handle->file_new_name_body = $file['name'];
         $handle->file_new_name_ext = 'zip';
         $handle->file_auto_rename = false;
         if ($handle->uploaded) 
         {
            $handle->Process('upload/PlayersCfg/');
            // we check if everything went OK
            if ($handle->processed) 
            {
                // everything was fine !
                echo '<fieldset>';
                echo '  <legend>file uploaded with success</legend>';
                echo '  <p>' . round(filesize($handle->file_dst_pathname)/256)/4 . 'KB</p>';
                echo '  link to the file just uploaded: <a href="upload/PlayersCfg/' . $handle->file_dst_name . '">' . $handle->file_dst_name . '</a>';
                echo '</fieldset>';
                $handle->clean();
            } 
            else 
            {
                // one error occured
                echo '<fieldset>';
                echo '  <legend>file not uploaded to the wanted location</legend>';
                echo '  Error: ' . $handle->error . '';
                echo '</fieldset>';
            }
         }
         else
         {
            // if we're here, the upload file failed for some reasons
            // i.e. the server didn't receive the file
            echo '<fieldset>';
            echo '  <legend>file not uploaded on the server</legend>';
            echo '  Error: ' . $handle->error . '';
            echo '</fieldset>';
         }
         
         $archive->close();
      }
    }
    else
    {
      // TODO exit;
    }
  }
  
  function delete($playerId)
  {
    if (!empty($playerId))
    {
      if (isPost())
      {
        $playerId = htmlentities($playerId);
        $commands_players = new PcfgCommandsPlayers();
        if (!$commands_players->loadPlayer($playerId))
        {
          redirect_df('index.php?file=PlayersCfg&op=main', 2);
        }
        
        if ((MOD_USER_CURR == $playerId) || (MOD_ACC_CURR>=MOD_ACC_ADM))
        {
          if ($commands_players->deletePlayer($id))
          {
            //
          }
        }
      }
    }
    else
    {
      redirect_df('index.php?file='.MOD_NAME.'&op=main', 2);
    }
  }
  
  function admin_delete($playerId)
  {
    $this->delete($playerId);
  }
  
  function getPcfgMenus()
  {
    return $this->pcfgMenus;
  }
  
  function getPcfgSubMenus()
  {
    return $this->pcfgSubmenus;
  }
  
  function getPcfgCommands()
  {
    return $this->pcfgCommands;
  }
  
  function getUsers()
  {
    return $this->users;
  }
  
  function getGames()
  {
    return $this->users;
  }
  
  function displayPcfgMenu()
 	{
 		ob_start();
	 		$this->buffer->clean('');
	 		$this->buffer->append('<ul id="pcfgMenuTabs" class="dfTabs">');
	 		foreach ( $this->pcfgMenus->getCollection() as $kele => $element ) 
      {
					if ($element->getLabel == 1)
					{
            $this->activeTab = 'activ';
          }
          $this->buffer->append('<li class="'.$this->activeTab.'">');
					$this->buffer->append('<a href="#menu'.$element->getId().'Container" class="" rel="#default" rev="menu'.$element->getId().'Container">');
          $this->buffer->append($element->getLabel());
          $this->buffer->append('</a>');
          $this->buffer->append('</li>');
			}
			$this->buffer->append('</ul>');
			echo $this->buffer->toString();
 		ob_end_flush();
 	}
}

?>