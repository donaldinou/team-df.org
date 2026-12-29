<?php
using('model/User', EXT_MODEL);

class Users extends ArrayListDatabase 
{
	
  function Users()
	{
    ArrayListDatabase::ArrayListDatabase();
  }
    
  function load($orderBy='id', $orderDir='ASC')
  {
    global $PDO_NUKED;$this->levelAssociation = 1;
    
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
    if ($this->levelAssociation>0)
    {
      $this->buffer->append(', g.`id` as _gametable_id, ');
      $this->buffer->append('g.`name` as _gametable_name, ');
      $this->buffer->append('g.`titre` as _gametable_titre, ');
      $this->buffer->append('g.`icon` as _gametable_icon, ');
      $this->buffer->append('g.`pref_1` as _gametable_pref_1, ');
      $this->buffer->append('g.`pref_2` as _gametable_pref_2, ');
      $this->buffer->append('g.`pref_3` as _gametable_pref_3, ');
      $this->buffer->append('g.`pref_4` as _gametable_pref_4, ');
      $this->buffer->append('g.`pref_5` as _gametable_pref_5, ');
      $this->buffer->append('t1.`cid` as _teamtable1_cid, ');
      $this->buffer->append('t1.`titre` as _teamtable1_titre, ');
      $this->buffer->append('t1.`tag` as _teamtable1_tag, ');
      $this->buffer->append('t1.`tag2` as _teamtable1_tag2, ');
      $this->buffer->append('t1.`ordre` as _teamtable1_ordre, ');
      $this->buffer->append('t1.`game` as _teamtable1_game, ');
      $this->buffer->append('t2.`cid` as _teamtable2_cid, ');
      $this->buffer->append('t2.`titre` as _teamtable2_titre, ');
      $this->buffer->append('t2.`tag` as _teamtable2_tag, ');
      $this->buffer->append('t2.`tag2` as _teamtable2_tag2, ');
      $this->buffer->append('t2.`ordre` as _teamtable2_ordre, ');
      $this->buffer->append('t2.`game` as _teamtable2_game, ');
      $this->buffer->append('t3.`cid` as _teamtable3_cid, ');
      $this->buffer->append('t3.`titre` as _teamtable3_titre, ');
      $this->buffer->append('t3.`tag` as _teamtable3_tag, ');
      $this->buffer->append('t3.`tag2` as _teamtable3_tag2, ');
      $this->buffer->append('t3.`ordre` as _teamtable3_ordre, ');
      $this->buffer->append('t3.`game` as _teamtable3_game, ');  
      $this->buffer->append('t4.`cid` as _teamtable4_cid, ');
      $this->buffer->append('t4.`titre` as _teamtable4_titre, ');
      $this->buffer->append('t4.`tag` as _teamtable4_tag, ');
      $this->buffer->append('t4.`tag2` as _teamtable4_tag2, ');
      $this->buffer->append('t4.`ordre` as _teamtable4_ordre, ');
      $this->buffer->append('t4.`game` as _teamtable4_game, ');
      $this->buffer->append('t5.`cid` as _teamtable5_cid, ');
      $this->buffer->append('t5.`titre` as _teamtable5_titre, ');
      $this->buffer->append('t5.`tag` as _teamtable5_tag, ');
      $this->buffer->append('t5.`tag2` as _teamtable5_tag2, ');
      $this->buffer->append('t5.`ordre` as _teamtable5_ordre, ');
      $this->buffer->append('t5.`game` as _teamtable5_game, ');
      $this->buffer->append('t6.`cid` as _teamtable6_cid, ');
      $this->buffer->append('t6.`titre` as _teamtable6_titre, ');
      $this->buffer->append('t6.`tag` as _teamtable6_tag, ');
      $this->buffer->append('t6.`tag2` as _teamtable6_tag2, ');
      $this->buffer->append('t6.`ordre` as _teamtable6_ordre, ');
      $this->buffer->append('t6.`game` as _teamtable6_game ');
    }
    $this->buffer->append('FROM ');
    $this->buffer->append(USER_TABLE.' u ');
    if ($this->levelAssociation>0)
    {
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(GAMES_TABLE . ' g ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`game` = g.`id` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t1 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team` = t1.`cid` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t2 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team2` = t2.`cid` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t3 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team3` = t3.`cid` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t4 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team4` = t4.`cid` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t5 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team5` = t5.`cid` ');
      $this->buffer->append('LEFT JOIN ');
      $this->buffer->append(TEAM_TABLE . ' t6 ');
      $this->buffer->append('ON ');
      $this->buffer->append('u.`team6` = t6.`cid` ');
    }
    $this->buffer->append('ORDER BY u.`');
    $this->buffer->append($orderBy.'` '.$orderDir.', ');
    $this->buffer->append('u.`ordre` ASC');
    $this->buffer->append(';');
    
    $smtp = $PDO_NUKED->prepare($this->buffer->toString());
    if($smtp->execute()) 
		{
	    while($result = $smtp->fetch(PDO_FETCH_OBJ))
	    {
        $coll = new User();
	    	$coll->setId($result->id);
        $coll->setTeam1($result->team);
        $coll->setTeam2($result->team2);
        $coll->setTeam3($result->team3);
        $coll->setTeam4($result->team4);
        $coll->setTeam5($result->team5);
        $coll->setTeam6($result->team6);
        $coll->setRang($result->rang);
        $coll->setOrdre($result->ordre);
        $coll->setPseudo($result->pseudo);
        $coll->setMail($result->mail);
        $coll->setEmail($result->email);
        $coll->setIcq($result->icq);
        $coll->setMsn($result->msn);
        $coll->setAim($result->aim);
        $coll->setYim($result->yim);
        $coll->setUrl($result->url);
        $coll->setPass($result->pass);
        $coll->setLogin($result->login);
        $coll->setNiveau($result->niveau);
        $coll->setDate($result->date);
        $coll->setAvatar($result->avatar);
        $coll->setSignature($result->signature);
        $coll->setUserTheme($result->user_theme);
        $coll->setUserLangue($result->user_langue);
        $coll->setGameId($result->game);
        $coll->setCountry($result->country);
        $coll->setCount($result->count);
        if ($this->levelAssociation>0)
        {
          $coll->game->setId($result->_gametable_id);
          $coll->game->setName($result->_gametable_name);
          $coll->game->setTitre($result->_gametable_titre);
          $coll->game->setIcon($result->_gametable_icon);
          $coll->game->setPref1($result->_gametable_pref_1);
          $coll->game->setPref2($result->_gametable_pref_2);
          $coll->game->setPref3($result->_gametable_pref_3);
          $coll->game->setPref4($result->_gametable_pref_4);
          $coll->game->setPref5($result->_gametable_pref_5);
          $team1 = new Team();
          $team2 = new Team();
          $team3 = new Team();
          $team4 = new Team();
          $team5 = new Team();
          $team6 = new Team();
          $team1->setCid($result->_teamtable1_cid);
          $team1->setTitre($result->_teamtable1_titre);
          $team1->setTag($result->_teamtable1_tag);
          $team1->setTag2($result->_teamtable1_tag2);
          $team1->setOrdre($result->_teamtable1_ordre);
          $team1->setGameId($result->_teamtable1_game);
          $team2->setCid($result->_teamtable2_cid);
          $team2->setTitre($result->_teamtable2_titre);
          $team2->setTag($result->_teamtable2_tag);
          $team2->setTag2($result->_teamtable2_tag2);
          $team2->setOrdre($result->_teamtable2_ordre);
          $team2->setGameId($result->_teamtable2_game);
          $team3->setCid($result->_teamtable3_cid);
          $team3->setTitre($result->_teamtable3_titre);
          $team3->setTag($result->_teamtable3_tag);
          $team3->setTag2($result->_teamtable3_tag2);
          $team3->setOrdre($result->_teamtable3_ordre);
          $team3->setGameId($result->_teamtable3_game);
          $team4->setCid($result->_teamtable4_cid);
          $team4->setTitre($result->_teamtable4_titre);
          $team4->setTag($result->_teamtable4_tag);
          $team4->setTag2($result->_teamtable4_tag2);
          $team4->setOrdre($result->_teamtable4_ordre);
          $team4->setGameId($result->_teamtable4_game);
          $team5->setCid($result->_teamtable5_cid);
          $team5->setTitre($result->_teamtable5_titre);
          $team5->setTag($result->_teamtable5_tag);
          $team5->setTag2($result->_teamtable5_tag2);
          $team5->setOrdre($result->_teamtable5_ordre);
          $team5->setGameId($result->_teamtable5_game);
          $team6->setCid($result->_teamtable6_cid);
          $team6->setTitre($result->_teamtable6_titre);
          $team6->setTag($result->_teamtable6_tag);
          $team6->setTag2($result->_teamtable6_tag2);
          $team6->setOrdre($result->_teamtable6_ordre);
          $team6->setGameId($result->_teamtable6_game);
          $coll->teams->add($team1);
          $coll->teams->add($team2);
          $coll->teams->add($team3);
          $coll->teams->add($team4);
          $coll->teams->add($team5);
          $coll->teams->add($team6);
        }
	    	$this->collection[] = $coll;
	    }
		}
		else
		{
			//TODO
		}
    	
    return $this->collection;
  }
}
?>