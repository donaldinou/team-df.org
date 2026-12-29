<?php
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


if (!defined("INDEX_CHECK")) {
         die ("<div style=\"text-align: center;\">You cannot open this page directly</div>");
     }

global $nuked, $language, $user;
include("modules/Cotisation/lang/". $language .".lang.php");	

$sql=mysql_query("SELECT pseudo FROM $nuked[prefix]". _cotisation ." WHERE pseudo='". $user[0] ."'");
$reponse = mysql_num_rows($sql);

if(!$user){$visiteur="0";}
else{$visiteur=$user[1];}

$ModName = basename( dirname( __FILE__ ) );
if ($visiteur >= nivo_mod($ModName) || $reponse != 0){

 opentable();


  function index()
   {
     global $user, $bgcolor3, $bgcolor2, $bgcolor1, $bgcolor4, $nuked, $language;

     $sql5 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='rec_mod'");
     list($rec_mod) = mysql_fetch_row($sql5);
	 $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='unit_money'");
     list($unit_money) = mysql_fetch_row($sql6);

     echo  "<div style=\"text-align:right;\">". _CONTMESS ."&nbsp;:&nbsp;";

     if($rec_mod == "rec_pm")
      {
        echo "<a href=\"index.php?file=Cotisation&amp;op=contact&amp;cotisant=". $user[2] ."&amp;mode=1\"><b>". _PM ."</b></a>\n";
      }
     if($rec_mod == "rec_mail")
      {
        echo "<a href=\"index.php?file=Cotisation&amp;op=contact&amp;cotisant=". $user[2] ."&amp;mode=2\"><b>". _MAIL ."</b></a>\n";
      }
     if($rec_mod == "rec_pm_and_mail")
      {
        echo "<a href=\"index.php?file=Cotisation&amp;op=contact&amp;cotisant=". $user[2] ."&amp;mode=1\"><b>". _PM ."</b></a>\n"
           . " / <a href=\"index.php?file=Cotisation&amp;op=contact&amp;cotisant=". $user[2] ."&amp;mode=2\"><b>". _MAIL ."</b></a>\n";
      }
 
     echo  "</div>\n";

     $sql = mysql_query("SELECT cid,somme,periode,titre,description,temps FROM $nuked[prefix]". _cotisation_cat ." ORDER BY cid");
	 $count_coti = mysql_num_rows($sql);
     while (list($cid,$somme,$periode,$titre,$description,$temps) = mysql_fetch_row($sql))
	  {
        $sql2 = mysql_query("SELECT sid, verse, pseudo, restsolde,  cat FROM $nuked[prefix]". _cotisation ." WHERE cat='". $cid ."' ORDER BY sid");
        $count = mysql_num_rows($sql2);
        $description = BBcode($description);
        $titre = stripslashes($titre);
        $description = stripslashes($description);
        $cotilist = "";

       //changer le chiffre du mois en nom.//
       $y1 = date ('y',$temps-(3600*24*30*$periode-1));
       $y2 = date ('y',$temps);
	   if( $periode != 1){$mois1 = date ('n',$temps-(3600*24*30*($periode-1)));}
	   else {$mois1 = date ('n',$temps-(3600*24*30*$periode));}
       $mois2 = date ('n',$temps);


       if($language=="french")
        {
          $nom = array('','Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet','Août','Septembre','Octobre','Novembre','Décembre');
        }
       else
        {
          $nom = array('','January', 'February','Mars', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
        }
  
        $nom_mois1 = $nom[$mois1];
        $nom_mois2 = $nom[$mois2];

        echo  "<br />\n"
            . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\" align=\"center\">\n"
	        . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	        . "<td align=\"center\">\n"
	        . "<big><b>". _COT ." ". $titre ."</b></big>\n"
			. "</td></tr>\n";
			
	     if ( $count!=0)//s'il y a un ou des cotisants//
	     {
	       $coti_membre = $somme / $count;
		   
	       if($language == "french")
	        {
	          $somme = number_format($somme, 2, ',', ' ');
	          $coti_membre = number_format($coti_membre, 2, ',', ' ');
	        }
	       else
	        {
	          $somme = number_format($somme, 2, '.', ' ');
	          $coti_membre = number_format($coti_membre, 2, '.', ' ');
	        }
	   
            echo " <tr><td>&nbsp;". _COTIIS ." <b>\n";
			
	        if($periode == 1)
	         {
	           echo $nom_mois1 ."/". $y2;
	         }
	        else
	         {
	           if($y1==$y2)//si l'annee du 1er mois est egale au 2em//
	            {
	              echo $nom_mois1 ."/". $nom_mois2 ."/". $y2;
	            }
	           else//sinon//
	            {
	              echo $nom_mois1 ."/". $y1. "-". $nom_mois2 ."/". $y2;
	            }
	          }
	
              echo  "</b> ". _IS ." : <b>". $somme ."&nbsp;". $unit_money ."</b>.<br />\n"
	              . "&nbsp;". _COTICOTIS ." : <b>". $coti_membre ."&nbsp;". $unit_money ."</b>.</td></tr>";
	
	         if ($description!="")
	          {
	             echo "<tr>\n"
		            . "<td align=\"left\"><b>&nbsp;". _DESCR ." :</b>&nbsp;&nbsp;". $description ."</td></tr>\n";
	          }
			  
	         echo " <tr><td>\n";
	     }
	    else
	     {
	       echo " <tr><td>\n";
	      } 
	
	$test=0;
	
  	while (list($sid, $verse, $pseudo, $rest_solde, $cat) = mysql_fetch_row($sql2))
	 {
		$test++;
	    $cotilist[] = array($pseudo, $verse, $rest_solde);
	 }

     if($test <> 0)
	  {
        echo "<table style=\"border: 1px solid " . $bgcolor3 . ";\" align=\"center\" cellspacing=\"1\"	   cellpadding=\"0\" width=\"100%\"><tr style=\"background: " . $bgcolor3 . ";\">\n"
	       . "<td align=\"center\"><b>". _PSEUDO ."</b></td>\n"
	       . "<td align=\"center\"><b>". _APAYER ."</b></td>\n"
	       . "<td align=\"center\"><b>". _RESTSOLDE ."</b></td>\n"
	       . "<td align=\"center\"><b>". _COT ."</b></td>\n"
	       . "</tr>\n";
	
     	for ($i = 0; $i <= sizeof($cotilist)-1; $i++) 
	     {
	       $pseudo = "" .$cotilist[$i][0]. "";
	       $verse = "" .$cotilist[$i][1]. "";
	       $rest_solde = "" .$cotilist[$i][2]. "";
      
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
	  
           $sqlname = mysql_query("SELECT pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
	       list($name) = mysql_fetch_array($sqlname);
		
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
		
	       echo "<tr style=\"background: " . $bg . ";\">\n"
	          . "<td align=\"center\">". $name ."</td>\n"
	          . "<td align=\"center\">". $verse ."&nbsp;". $unit_money ."</td>\n"
	          . "<td align=\"center\">".$rest_solde ."&nbsp;". $unit_money ."</td>\n"
              . "<td align=\"center\">". $titre ."</td></tr>\n";
	
          }
	
   echo " </table></td></tr><tr><td>\n";
   $fichier = eregi_replace(" ", "_", $titre);
   $filename = "modules/Cotisation/sauvegarde/". $fichier .".html";
   
   if(file_exists($filename))//verifier  s'il y a une sauvegarde des donnees.//
       {
	     echo "<table style=\"background: " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\"><tr>\n"
            . "<td align=\"center\">\n"
			. "| <a href=\"". $filename ."\">Archives</a> |</td>\n"
            . "</tr></table>\n";
       }
	   
    echo "</td></tr></table><br />\n";

     }
    else
     {
       echo "<table align=\"center\" width=\"100%\"><tr>\n"
          . "<td><div style=\"text-align: center;\"><b>". _NOCOTIS ."</b></div>\n"
          . "</td></tr></table></td></tr></table><br />\n";
	 }

   }
   if ($count_coti == 0)
    {
       echo "<br /><br /><table align=\"center\" width=\"100%\"><tr>\n"
          . "<td><div style=\"text-align: center;\"><b>". _NOCOTISATION ."</b></div>\n"
          . "</td></tr></table><br />\n";
	}
			

  }	

  function contact($cotisant,$mode)
   {
     global $nuked;


     $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='pseudo'");
     list($pseudo) = mysql_fetch_row($sql6);
     $sqlname = mysql_query("SELECT id,pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
     list($id,$name) = mysql_fetch_array($sqlname);
     $sql7 = mysql_query("SELECT mail FROM $nuked[prefix]". _users ." WHERE id='". $id ."'");
     list($mail) = mysql_fetch_row($sql7);

	 echo "<script type=\"text/javascript\">\n"
	    . "<!--\n"
	    . "\n"
	    . "function verifchamps()\n"
	    . "{\n"
	    . "if (document.getElementById('ns_sujet').value.length == 0)\n"
	    . "{\n"
	    . "alert('". _NOSUBJECT ."');\n"
	    . "return false;\n"
	    . "}\n"
	    . "if (document.getElementById('ns_corps').value.length == 0)\n"
	    . "{\n"
	    . "alert('". _NOTEXTMAIL ."');\n"
	    . "return false;\n"
	    . "}\n"
	    . "return true;\n"
	    . "}\n"
	    . "\n"
	    . "// -->\n"
	    . "</script>\n";

	echo "<br /><form method=\"post\" action=\"index.php?file=Cotisation&amp;op=sendmail\" onsubmit=\"return verifchamps()\">\n"
	   . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;\" cellspacing=\"1\" cellpadding=\"3\" border=\"0\">\n"
	   . "<tr><td align=\"center\"><big><b>". _CONTACT ."</b></big>\n"
	   . "<br /><br />". _CONTACTFORM ."</td></tr>\n"
	   . "<tr><td>&nbsp;</td></tr><tr><td><b>". _YNICK ." : </b>&nbsp;". $name ."</td></tr>\n"
	   . "<tr><td><b>" . _YSUBJECT . " : </b>&nbsp;\n"
	   . "<input id=\"ns_sujet\" type=\"text\" name=\"sujet\" value=\"\" size=\"36\" /></td></tr>\n"
	   . "<tr><td>&nbsp;</td></tr><tr><td><b>". _YCOMMENT ." : </b>\n"
	   . "<br /><textarea id=\"ns_corps\" name=\"corps\" cols=\"60\" rows=\"12\"></textarea></td></tr>\n"
       . "<input type=\"hidden\" name=\"mail\" value=\"". $mail ."\" />\n"
	   . "<input type=\"hidden\" name=\"nom\" value=\"". $cotisant ."\" />\n"
 	   . "<input type=\"hidden\" name=\"mode\" value=\"". $mode ."\" />\n"
	   . "<tr><td align=\"center\"><br />\n"
	   . "<input type=\"submit\" class=\"bouton\" value=\"". _SEND ."\" /></td></tr></table></form><br />\n";
   }
	
  function sendmail($nom, $mail, $sujet, $corps, $mode)
    {
	  global $nuked, $user, $user_ip;

      $time = time();
      $date = strftime("%x %H:%M", $time);
    	
      $nom = trim($nom);
	  $mail = trim($mail);
	  $sujet = trim($sujet);

	  $subjet = stripslashes($sujet) . ", " . $date;
	  $corp = stripslashes($corps) . "\r\n\r\n\r\n" . $nuked['name'] . " - " . $nuked['slogan'];
	  $from = "From: " . $nom . " <" . $mail . ">\r\nReply-To: " . $mail;
		
      $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='mail'");
      list($for) = mysql_fetch_row($sql6);
	    
	  $name = htmlentities($nom, ENT_QUOTES);
	  $email = htmlentities($mail, ENT_QUOTES);
	  $subject = htmlentities($sujet, ENT_QUOTES);
	  $text = htmlentities($corps, ENT_QUOTES);
		 
	  if($mode == 2)
	   {
	     mail($for, $subjet, $corp, $from);
		 
		$add = mysql_query("INSERT INTO $nuked[prefix]" . _cotisation_mess . " VALUES ( '' , '". $subject ."', '". $text ."', '". $email ."', '". $name ."', 'email', '". $user_ip ."', '". $time ."' )");
       }
	  else
	   {
		 $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='pseudo'");
         list($user_for) = mysql_fetch_row($sql6);
		  
		 $sql = mysql_query("INSERT INTO " . USERBOX_TABLE . " ( `mid` , `user_from` , `user_for` , `titre` , `message` , `date` , `status` ) VALUES ( '' , '". $user[0] ."', '". $user_for ."', '". $subject ."', '". $text ."', '". $time ."', '0')");
		   
		 $add = mysql_query("INSERT INTO $nuked[prefix]" . _cotisation_mess . " VALUES ( '', '". $subject ."', '". $text ."', '". $email ."', '". $name ."', 'pm', '". $user_ip ."', '". $time ."')"); 
       }        
	    
     echo "<br /><br /><div style=\"text-align: center;\">". _SENDCMAIL ."</div><br /><br />";
     redirect("index.php?file=Cotisation", 3);
    	
  }
	
  switch($op)
   {
     case"contact":
	 contact($cotisant,$mode);
	 break;
	
	 case"sendmail":
	 sendmail($nom, $mail, $sujet, $corps, $mode);
	 break;

   	 default :
	 index();
	 break;
   }  

  closetable();
 }
else if(nivo_mod($ModName)==1 && $visiteur==0)
 {
  opentable();
  
  echo "<br /><br /><div style=\"text-align: center;\">". _USERENTRANCE ."<br /><br />\n"
	 . "<a href=\"index.php?file=User&amp;op=login_screen\"><b>". _LOGINUSER ."</b></a> |\n" 
	 . "<a href=\"index.php?file=User&amp;op=reg_screen\"><b>". _REGISTERUSER ."</b></a>\n"
	 . "<br /><br /></div>\n";
	 
  closetable();
	
 }
else
 {
   opentable();
   
   echo "<br /><br /><div style=\"text-align: center;\">". _NOENTRANCE ."<br /><br />\n"
	  . "<a href=\"javascript:history.back()\"><b>". _BACK ."</b></a><br /><br /></div>\n";
   
   closetable();
 }
 
?>