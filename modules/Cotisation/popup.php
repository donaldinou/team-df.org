<?
//--------------------------------------------------------------------------//
//  Module cotisation  v2                                                            //
//  For nuked-klan                                                                        //
//  http://www.nuked-klan.org                                                   //
//  By Makia                                                                                //
//  http://www.genese-graph                                                    //
//--------------------------------------------------------------------------------------------//
//  This program is free software. you can redistribute it and/or modify   //
//  it under the terms of the GNU General Public License as published by   //
//  the Free Software Foundation; either version 2 of the License.             //
//-------------------------------------------------------------------------------------------//


//calcule de la periode

global $nuked, $user, $bgcolor1, $bgcolor2, $bgcolor3;

$sql = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='fonctione'");
list($fonctione) = mysql_fetch_row($sql);

$sql1 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='alerte'");
list($alert) = mysql_fetch_row($sql1);

$sql2 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='unit_money'");
list($unit_money) = mysql_fetch_row($sql2);
	
$sql3 = mysql_query("SELECT value FROM $nuked[prefix]". _config ." WHERE name='langue'");
list($language) = mysql_fetch_row($sql3);	

include("modules/Cotisation/lang/". $language .".lang.php");

$sql4=mysql_query("SELECT cid, jour_prel, titre, somme, periode, temps FROM $nuked[prefix]". _cotisation_cat ." ORDER BY cid");
while (list($cid, $jour_prel, $titre, $somme, $periode, $temps) = mysql_fetch_row($sql4)){

 $date_prel = date('m',$temps);
 $date_jour = date('j');
 $date_mois = date('m');

 if($jour_prel == ""){$jour_prel = 28;}

  //si fin periode faire sauvegarde et prelevement	
 if($fonctione == "auto")
  {
    if($date_jour >= $jour_prel && $date_mois >= $date_prel)
     {
       $sql6=mysql_query("SELECT sid, verse, pseudo, restsolde,  cat FROM $nuked[prefix]"._cotisation." WHERE cat='". $cid ."' ORDER BY sid");
  
       $count = mysql_num_rows($sql6);
       $mois1 = date ('m/Y',$temps-(3600*24*30*($periode-1)));
       $mois2 = date ('m/Y',$temps);
  
       if($mois1==$mois2){$mois = $mois1;}
       else{$mois = $mois1. _TOS . $mois2;}
  
       $time = time();
       $sauvg = date ('d/m/y',$time);
       $heure = date('H\hi\ms\s', $time);
       $fichier = eregi_replace(" ", "_", $titre);
	   $a = "¿¡¬√ƒ≈‡·‚„‰Â“”‘’÷ÿÚÛÙıˆ¯»… ÀËÈÍÎ«ÁÃÕŒœÏÌÓÔŸ⁄€‹˘˙˚¸ˇ—Ò";
       $b = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
       $fichier = strtr($fichier, $a, $b);
       $fichier = strtolower($fichier); 

	   
       if($count!=0)
	    {
	      $coti_membre = $somme/$count;
	  	  
	      if($language =="french")
           {
             $verse= number_format($verse, 2, ',', ' ');
             $rest_solde= number_format($rest_solde, 2, ',', ' ');
           }
          else 
           {
             $somme= number_format($somme, 2, '.', ' ');
             $coti_membre= number_format($coti_membre, 2, '.', ' ');
           }
	   
	      $coti = "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\" align=\"center\">\n"
	            . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	            . "<td align=\"center\">\n"
			    .  _CONTRI . $titre . _OF . $mois . _SAVAUTO ."\n"
			    .  $sauvg . _TO . $heure .".<br />\n"
	            .  _THECONTRI . $somme ."&nbsp;". $unit_money ."". _FORLONG . $periode . _MONTHS ."\n"
			    .  _THEREARE . $count . _CONTRIB ."(s),". _ISTO  . $coti_membre ."&nbsp;". $unit_money ."\n"
			    . "". _BYCOTI ."</td>\n"
	            . "</tr><tr><td><table align=\"center\" width=\"100%\" cellspacing=\1\" cellpadding=\"0\">\n"
			    . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	            . "<td style=\"width: 30%;\" align=\"center\"><b>". _PSEUDO ."</b></td>\n"
	            . "<td style=\"width: 30%;\" align=\"center\"><b>". _APAYER ."</b></td>\n"
	            . "<td style=\"width: 40%;\" align=\"center\"><b>". _RESTSOLDE ."</b></td>\n"
	            . "</tr></table></td></tr>\n";
	
          $monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	      fgets($monfichier);
	      fputs($monfichier,$coti);
	      fclose($monfichier);
	    }
	else
	{
	  if($language =="french")
       {
         $verse= number_format($verse, 2, ',', ' ');
         $rest_solde= number_format($rest_solde, 2, ',', ' ');
       }
      else 
       {
         $somme= number_format($somme, 2, '.', ' ');
         $coti_membre= number_format($coti_membre, 2, '.', ' ');
       }
	
	 $coti =  "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\" align=\"center\">\n"
	        . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	        . "<td align=\"center\">\n"
			.  _CONTRI . $titre . _OF . $mois . _SAVAUTO ."\n"
			.  $sauvg . _TO . $heure .".<br />\n"
	        .  _THECONTRI . $somme ."&nbsp;". $unit_money ."". _FORLONG . $periode . _MONTHS ."\n"
			.  _THEREARE . $count . _CONTRIB ."(s).</td>\n"
	        . "</tr><tr><td><table align=\"center\" width=\"100%\" cellspacing=\1\" cellpadding=\"0\">\n"
	        . "<tr><td align=\"center\"><b>". _NOCOTI ."</b></td>\n"
	        . " </tr></table></td></tr>\n";
			
	$monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	fgets($monfichier);
	fputs($monfichier, $coti);
	}
	while (list($sid,$verse,$pseudo, $rest_solde, $cat) = mysql_fetch_row($sql6)) {
      $sqlname = mysql_query("SELECT pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
	  list($name) = mysql_fetch_array($sqlname);
	  
	  if($language == "french")
       {
         $verse = number_format($verse, 2, ',', ' ');
         $rest_solde = number_format($rest_solde, 2, ',', ' ');
       }
      else 
       {
         $verse = number_format($verse, 2, '.', ' ');
         $rest_solde = number_format($rest_solde, 2, '.', ' ');
       }
	   
	  if ($j == 0)
        {
          $bg = $bgcolor2;
          $j++;
        } 
      else
        {
           $bg = $bgcolor1;
           $j = 0;
        } 
     $info =  "<tr style=\"background: " . $bg . ";\">\n"
	         . "<td><table  align=\"center\" width=\"100%\" cellspacing=\"1\" cellpadding=\"0\"><tr>\n"
	         . "<td style=\"width: 30%;\" align=\"center\"><b>". $name ."</b></td>\n"
	         . "<td style=\"width: 30%;\" align=\"center\"><b>". $verse ."</b>&nbsp;". $unit_money ."</td>\n"
	         . "<td style=\"width: 40%;\" align=\"center\"><b>". $rest_solde ."</b>&nbsp;\n"
			 . "". $unit_money ."</td>\n"
	         . "</tr></table></td></tr>\n";
			 
	 $monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	 fgets($monfichier);
	 fputs($monfichier,$info);
	 fclose($monfichier);
	 
	 if($count!=0)
      {
         $rest_solde=($rest_solde-($somme/$count));
         $prelever = mysql_query("UPDATE $nuked[prefix]". _cotisation ." SET restsolde='". $rest_solde ."' WHERE sid ='". $sid ."'");
	  }
		
	}
	
	$monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	fgets($monfichier);
	fputs($monfichier,"</table><br />");
	fclose($monfichier);
	
	if ($date_jour >= $jour_prel && $date_mois >= $date_prel)
     {
	  if($periode != 1){$nb = 1;}
	  
	  $temps2 = time();
	  $periode = $periode - $nb;
	  $periode = 2592000 * $periode;
	  $temps2 = $temps2 + $periode;
	   	  
	  $news_date = mysql_query("UPDATE $nuked[prefix]". _cotisation_cat ." SET temps='". $temps2 ."' WHERE cid ='". $cid ."'");
     }
	}
	
   } 
	
}

$test = 0;
//verifier si la personne connecte est dans les cotisants et si sont solde est nul ou negatif

$sql = mysql_query("SELECT  user_id FROM $nuked[prefix]". _nbconnecte ." WHERE username='". $user[2] ."' ORDER BY date ");
while (list($user_id) = mysql_fetch_array($sql))
 {
   $sql2 = mysql_query("SELECT sid, verse, pseudo, restsolde, cat FROM $nuked[prefix]". _cotisation ." WHERE  pseudo='". $user_id ."' AND restsolde<=0 ORDER BY sid");
   while (list($sid, $verse, $pseudo, $rest_solde, $cat) = mysql_fetch_row($sql2))
	{
	  $test++;
	  $cotilist[] = array($pseudo);
	}
	
	for ($i = 0; $i <= sizeof($cotilist)-1; $i++) 
	 {
	   $pseudo = "". $cotilist[$i][0] ."";
	 }
	//afficher l'alerte
    if( $test != 0)
     {	
       if($test>1)
        {
          $t = _TES;
          $s = _S;
          $l = _LES;
        }
       else
        {
          $t = _TON;
          $s = "";
          $l = _LA;
        }
       $text = _CHECK . $t . _COMPTE . $s . _FOR . $l . _COT . $s ;
	
       if(!isset($_COOKIE['alerte']))
        {		
          $sql8 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='alerte'");
          list($alerte) = mysql_fetch_row($sql8);	

          if($alerte == "alert")
           {
             echo "<script type=\"text/javascript\">\n"
	            . "function alerte()\n"
	            . "{\n"
	            . "alert('". $text ."');\n"
	            . "document.location.href = 'index.php?file=Cotisation';\n"
	            . "}\n"
                . "</script>\n";
	 
             echo "<script type=\"text/javascript\">alerte();</script>\n";	 
           }
          else
           {
             $sql9 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='send_mod'");
             list($send) = mysql_fetch_row($sql9);
			 
             $time = time();
             $date = strftime("%x %H:%M", $time);
             
			 if($send == "send_pm")
              {
                $sql10 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='pseudo'");
                list($name) = mysql_fetch_row($sql10);
	 
	            $sql11 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='text_mail'");
                list($text_mail) = mysql_fetch_row($sql11);
	 
	            $text = $text ."<br /><br />". $text_mail; 
	 	 
	            $sqlpm = mysql_query("INSERT INTO " . USERBOX_TABLE . " ( `mid` , `user_from` , `user_for` , `titre` , `message` , `date` , `status` ) VALUES ( '', '". $name ."', '". $pseudo ."', '". _COT . $s ."', '". $text ."', '". $time ."', '0')"); 
              }
             else
              {  
                $sql10 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='pseudo'");
                list($name) = mysql_fetch_row($sql10);
	 
	            $sqlnom = mysql_query("SELECT pseudo FROM $nuked[prefix]". _users ." WHERE id='". $name ."'");
	            list($nom) = mysql_fetch_array($sqlnom);
	 
	            $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='mail'");
                list($mail) = mysql_fetch_row($sql6);
	 
	            $sql11 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='text_mail'");
                list($text_mail) = mysql_fetch_row($sql11);
	 
	            $sqlname = mysql_query("SELECT mail FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
	            list($for) = mysql_fetch_array($sqlname);
					 
                $subjet = stripslashes($sujet) . ", " . $date;
	            $corp = stripslashes($text) ."\r\n\r\n\r\n". stripslashes($text_mail) ."\r\n\r\n\r\n" . $nuked['name'] . " - " . $nuked['slogan'];
	            $from = "From: " . $nom . " <" . $mail . ">\r\nReply-To: " . $mail;
	
                mail($for, "" . _COT . $s . "", $corp, $from);	
              }
           } 

$sql7 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='nb_jour'");
list($nb_jour) = mysql_fetch_row($sql7);

setcookie('alerte', 1, time()+(86400*$nb_jour),'/');  
}
}
}

?>