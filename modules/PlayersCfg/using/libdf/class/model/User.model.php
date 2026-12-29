<?php
using('model/Game', EXT_MODEL);
using('collection/Teams', EXT_CLASS);

class User extends MetaModel
{
  var $id;
  var $team1;
  var $team2;
  var $team3;
  var $team4;
  var $team5;
  var $team6;
  var $rang;
  var $ordre;
  var $pseudo;
  var $mail;
  var $email;
  var $icq;
  var $msn;
  var $aim;
  var $yim;
  var $url;
  var $pass;
  var $login;
  var $niveau;
  var $date;
  var $avatar;
  var $signature;
  var $user_theme;
  var $user_langue;
  var $game_id;
  var $country;
  var $count;
  
  var $game;
  var $teams;
  
  function User()
  {
    MetaModel::MetaModel();
  
    $this->id           = 0;
    $this->team1         = 0;
    $this->team2        = 0;
    $this->team3        = 0;
    $this->team4        = 0;
    $this->team5        = 0;
    $this->team6        = 0;
    $this->rang         = '';
    $this->ordre        = '';
    $this->pseudo       = '';
    $this->mail         = '';
    $this->email        = '';
    $this->icq          = '';
    $this->msn          = '';
    $this->aim          = '';
    $this->yim          = '';
    $this->url          = '';
    $this->pass         = '';
    $this->login        = '';
    $this->niveau       = '';
    $this->date         = '';
    $this->avatar       = '';
    $this->signature    = '';
    $this->user_theme   = '';
    $this->user_langue  = '';
    $this->game         = '';
    $this->country      = '';
    $this->count        = 0;
    
    $this->game         = new Game();
    $this->teams        = new Teams();
  }
  
  function load($id=0)
  {
    MetaModel::MetaModel();
    global $PDO_NUKED;
    $return = true;
    
    $id = (empty($id)) ? $this->id : $id;
    
    if (!empty($id))
    {
      $this->buffer->clean('SELECT ');
      $this->buffer->append('u.`id`, ');
      $this->buffer->append('u.`team`, ');
      $this->buffer->append('u.`team2`, ');
      $this->buffer->append('u.`team3`, ');
      $this->buffer->append('u.`team4`, ');
      $this->buffer->append('u.`team5`, ');
      $this->buffer->append('u.`team6`, ');
      $this->buffer->append('u.`rang`, ');
      $this->buffer->append('u.`ordre`, ');
      $this->buffer->append('u.`pseudo`, ');
      $this->buffer->append('u.`mail`, ');
      $this->buffer->append('u.`email`, ');
      $this->buffer->append('u.`icq`, ');
      $this->buffer->append('u.`msn`, ');
      $this->buffer->append('u.`aim`, ');
      $this->buffer->append('u.`yim`, ');
      $this->buffer->append('u.`url`, ');
      $this->buffer->append('u.`pass`, ');
      $this->buffer->append('u.`login`, ');
      $this->buffer->append('u.`niveau`, ');
      $this->buffer->append('u.`date`, ');
      $this->buffer->append('u.`avatar`, ');
      $this->buffer->append('u.`signature`, ');
      $this->buffer->append('u.`user_theme`, ');
      $this->buffer->append('u.`user_langue`, ');
      $this->buffer->append('u.`game`, ');
      $this->buffer->append('u.`country`, ');
      $this->buffer->append('u.`count` ');
      $this->buffer->append('FROM ');
      $this->buffer->append(USER_TABLE.' u ');
      $this->buffer->append('WHERE u.`id` = :id: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':id:', $id);
      if($stmt->execute()) 
  		{
  	    while($result = $stmt->fetch(PDO_FETCH_OBJ))
  	    {
  	    	$this->id           = $result->id;
          $this->team1         = $result->team;
          $this->team2        = $result->team2;
          $this->team3        = $result->team3;
          $this->team4        = $result->team4;
          $this->team5        = $result->team5;
          $this->team6        = $result->team6;
          $this->rang         = $result->rang;
          $this->ordre        = $result->ordre;
          $this->pseudo       = $result->pseudo;
          $this->mail         = $result->mail;
          $this->email        = $result->email;
          $this->icq          = $result->icq;
          $this->msn          = $result->msn;
          $this->aim          = $result->aim;
          $this->yim          = $result->yim;
          $this->url          = $result->url;
          $this->pass         = $result->pass;
          $this->login        = $result->login;
          $this->niveau       = $result->niveau;
          $this->date         = $result->date;
          $this->avatar       = $result->avatar;
          $this->signature    = $result->signature;
          $this->user_theme   = $result->user_theme;
          $this->user_langue  = $result->user_langue;
          $this->game_id      = $result->game;
          $this->country      = $result->country;
          $this->count        = $result->count;
  	    }
  	    $stmt->closeCursor();
  	    if ($this->levelAssociation > 0)
  	    {
          $this->game->load($this->game_id);
        }
  		}
  		else
  		{
          $return = false;
  		}
    }
    
    return $return;
  }
  
  function insert()
  {
    MetaModel::insert();
    
    // put here the code 
  }
  
  function update()
  {
    MetaModel::update();
    
    // put here the code 
  }
  
  function delete($id=0)
  {
    MetaModel::delete();
    
    global $PDO_NUKED;
    $return = true;
    $id = (empty($id)) ? $this->id : $id;
    
    if (!empty($id))
    {
      $this->buffer->clean('DELETE ');
      $this->buffer->append('FROM ');
      $this->buffer->append(USER_TABLE.' u ');
      $this->buffer->append('WHERE u.`id` = :id: ');
      $this->buffer->append(';');
      	
      $stmt = $PDO_NUKED->prepare($this->buffer->toString());
      $stmt->bindParam(':id:', $id);
      if(!$stmt->execute()) 
  		{
  	    $return = true;
  		}
  		else
  		{
        $return = false;
  		}
    }
    
    return $return;
  }
  
  function getId()
  {
    return $this->id;
  }
  
  function getTeam1()
  {
    return $this->team1;
  }
    
  function getTeam2()
  {
    return $this->team2;
  }
    
  function getTeam3()
  {
    return $this->team3;
  }
    
  function getTeam4()
  {
    return $this->team4;
  }
    
  function getTeam5()
  {
    return $this->team5;
  }
    
  function getTeam6()
  {
    return $this->team6;
  }
    
  function getRang()
  {
    return $this->rang;
  }
    
  function getOrdre()
  {
    return $this->ordre;
  }
    
  function getPseudo()
  {
    return $this->pseudo;
  }
    
  function getMail()
  {
    return $this->mail;
  }
    
  function getEmail()
  {
    return $this->email;
  }
    
  function getIcq()
  {
    return $this->icq;
  }
  
  function getMsn()
  {
    return $this->msn;
  }
    
  function getAim()
  {
    return $this->aim;
  }
    
  function getYim()
  {
    return $this->yim;
  }
    
  function getUrl()
  {
    return $this->url;
  }
    
  function getPass()
  {
    return $this->pass;
  }
    
  function getLogin()
  {
    return $this->login;
  }
    
  function getNiveau()
  {
    return $this->niveau;
  }
    
  function getDate()
  {
    return $this->date;
  }
    
  function getAvatar()
  {
    return $this->avatar;
  }
    
  function getSignature()
  {
    return $this->signature;
  }
    
  function getUserTheme()
  {
    return $this->user_theme;
  }
    
  function getUserLangue()
  {
    return $this->user_langue;
  }
    
  function getGameId()
  {
    return $this->game_id;
  } 
   
  function getCountry()
  {
    return $this->country;
  }
    
  function getCount()
  {
    return $this->count;
  }
  
  function getGame()
  {
    return $this->game;
  }
  
  function getTeams()
  {
    return $this->teams;
  }
  
  function setId($value)
  {
    if(is_string($value))
    {
      $this->id = $value;
    }
  }
  
  function setTeam1($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team1 = $value;
    }
  }
  
  function setTeam2($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team2 = $value;
    }
  }
  
  function setTeam3($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team3 = $value;
    }
  }
  
  function setTeam4($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team4 = $value;
    }
  }
  
  function setTeam5($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team5 = $value;
    }
  }
  
  function setTeam6($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->team6 = $value;
    }
  }
  
  function setRang($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->rang = $value;
    }
  }
    
  function setOrdre($value)
  {
    if(is_numeric($value))
    {
      $this->ordre = $value;
    }
  }
    
  function setPseudo($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pseudo = $value;
    }
  }
    
  function setMail($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->mail = $value;
    }
  }
    
  function setEmail($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->email = $value;
    }
  }
    
  function setIcq($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->icq = $value;
    }
  }
  
  function setMsn($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->msn = $value;
    }
  }
    
  function setAim($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->aim = $value;
    }
  }
    
  function setYim($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->yim = $value;
    }
  }
    
  function setUrl($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->url = $value;
    }
  }
    
  function setPass($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->pass = $value;
    }
  }
    
  function setLogin($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->login = $value;
    }
  }
    
  function setNiveau($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->niveau = $value;
    }
  }
    
  function setDate($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->date = $value;
    }
  }
    
  function setAvatar($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->avatar = $value;
    }
  }
    
  function setSignature($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->signature = $value;
    }
  }
    
  function setUserTheme($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->user_theme = $value;
    }
  }
    
  function setUserLangue($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->user_langue = $value;
    }
  }
    
  function setGameId($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->game_id = $value;
    }
  } 
   
  function setCountry($value)
  {
    if(is_string($value) && !empty($value))
    {
      $this->country = $value;
    }
  }
    
  function setCount($value)
  {
    if(is_numeric($value) && !empty($value))
    {
      $this->count = $value;
    }
  }
  
  function setGame($value)
  {
    if(is_a($value, 'Game'))
    {
      $this->game = $value;
    }
  }
  
  function setTeams($value)
  {
    if(is_a($value, 'Teams'))
    {
      $this->teams = $value;
    }
  }
  
}
?>