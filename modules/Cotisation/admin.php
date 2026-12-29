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

global $nuked, $user, $language, $fonctione;
include("modules/Cotisation/lang/".$language.".lang.php");

$ModName = basename( dirname( __FILE__ ) );

if ($user[1] >= admin_mod($ModName)){

opentable();

$sql = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='fonctione'");
list($fonctione) = mysql_fetch_row($sql);

$sql1 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='alerte'");
list($alert) = mysql_fetch_row($sql1);

$sql2 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='unit_money'");
list($unit_money) = mysql_fetch_row($sql2);

  if ($fonctione == "" && $alert == ""  && $op != "preference" && $op != "do_preference")
    { 
     echo "<br /><div style=\"text-align: center;\">\n"
        . "". _MESDEPREFER ."\n"
	    . "<br /></div>\n";
 
     redirect("index.php?file=Cotisation&page=admin&op=preference",10);
    }

  else
    { 
     function main_cotisation() //Affichage de la gestion des cotisations
      {
         global $nuked, $language, $bgcolor3, $bgcolor2, $bgcolor1, $fonctione, $query, $orderby, $unit_money;

         echo  "<script language=\"javascript\">\n"
	         . "function test(titre,id)\n"
             . "{\n"
	         . "if (confirm('". _DELETECOTI ." '+titre+' ! ". _CONFIRM ."'))\n"
	         . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=del_cotisation&cid='+id;}\n"
	         . "}</script>\n";
	
         echo  "<script language=\"javascript\">\n"
	         . "function prelever(titre,id)\n"
	         . "{\n"
	         . "if (confirm('". _DELETECOTI ." '+titre+' ! ". _CONFIRM ."'))\n"
	         . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=prelever&cid='+id;}\n"
	         . "}</script>\n";
	
         echo  "<script language=\"javascript\">\n"
	         . "function sauvegarder(titre,id)\n"
	         . "{\n"
	         . "if (confirm('". _DELETECOTI ." '+titre+' ! ". _CONFIRM ."'))\n"
	         . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=do_sauvegarde&cid='+id;}\n"
	         . "}</script>\n";	
	
         echo  "<script type=\"text/javascript\">\n"
	         . "<!--\n"
	         . "\n"
	         . "function setCheckboxes(checkbox, nbcheck, do_check)\n"
	         . "{\n"
	         . "for (var i = 0; i < nbcheck; i++)\n"
	         . "{\n"
	         . "cbox = checkbox + i;\n"
	         . "document.getElementById(cbox).checked = do_check;\n"
	         . "}\n"
	         . "return true;\n"
             . "}\n"
	         . "\n"
	         . "// -->\n"
	         . "</script>\n";	
	
         echo  "<script language=\"JavaScript\">\n"
             . "<!--\n"
             . "function Choixpage(numpage){\n"
             . "if(numpage==1){\n"
			 . "document.form.action=\"index.php?file=Cotisation&page=admin&op=do_sauvegarde\";}\n"
             . "if(numpage==2){\n"
			 . "document.form.action=\"index.php?file=Cotisation&page=admin&op=prelever_cot\";}\n"
             . "document.form.submit();}\n"
             . "//-->\n"
             . "</script>\n";	
	
         echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language ."/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	         . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	         . "<div style=\"text-align: center;\">\n" 
             . "<H3>". _ADMINCOTISATION ."</h3></div>\n"
	         . "<div style=\"text-align: center;\">\n"
             . "<a href=\"index.php?file=Cotisation&amp;page=admin\">\n"
	         . "<b>". _INDEX ."</b></a>\n"
	         . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisant\">\n"
	         . "<b>". _ADDCOTISANT ."</b></a>\n"
	         . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisation\">\n"
	         . "<b>". _ADDCAT ."</b></a> |\n" 
	         . "". _CATMANAGEMENT ."\n"
	         . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\">\n"
	         . "<b>". _MESSMANAGEMENT ."</b></a>\n"
	         . "|<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=preference\">\n"
	         . "<b>". _MANAGEMENT ."</b></a>\n"
             . "</div><br />\n";
	
	     if ($orderby == "somme")
          {
            $order_by = "somme DESC";
          } 
         else if ($orderby == "periode")
          {
            $order_by = "periode DESC";
          } 
         else
          {
            $order_by = "titre";
          } 

         echo "<div style=\"text-align: right;\">" . _ORDERBY . " :\n";

         if ($orderby == "titre" || !$orderby)
          {
            echo "<b>" . _COT . "</b> | ";
          } 
         else
          {
            echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation&amp;orderby=titre\">" . _COT . "</a> | ";
          } 

         if ($orderby == "somme")
          {
            echo "<b>" . _SOMME . "</b> | ";
          } 
         else
          {
            echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation&amp;orderby=somme\">" . _SOMME . "</a> | ";
          } 

		 if ($orderby == "periode")
          {
            echo "<b>" . _PERIODE . "</b>";
          } 
         else
          {
            echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation&amp;orderby=periode\">" . _PERIODE . "</a>";
          } 

         echo  "</div>\n"
	         . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	         . "<form name=\"form\" method=\"post\">\n"
             . "<tr style=\"background: " . $bgcolor3 . ";\">\n";
	
         if($fonctione == "manuel"){echo "<td align=\"center\"></td>\n";}
	
         echo  "<td align=\"center\"><b>". _COT ."</b></td>\n"
         	 . "<td align=\"center\"><b>". _SOMME ."</b></td>\n"
	         . "<td align=\"center\"><b>". _PERIODE ."". _MONTH ."</b></td>\n"
	         . "<td align=\"center\"><b>". _COTIMEMBRE ."</b></td>\n"
	         . "<td align=\"center\"><b>". _COTMEMBRE ."</b></td>\n"
	         . "<td align=\"center\"><b>". _EDIT ."</b></td>\n"
	         . "<td align=\"center\"><b>". _DEL ."</b></td></tr>\n";
	     $i = 0;
	     $sql = mysql_query("SELECT cid, titre, somme, periode FROM $nuked[prefix]". _cotisation_cat ." ORDER BY ". $order_by ."");
	     $nb_coti=mysql_num_rows($sql);
		 
         if($nb_coti == 0)
	      {
	        echo "</table><table align=\"center\"><tr><td align=\"center\"><b>". _NOCOTISATION ."<b></td></tr>";
	      }
	     else
	      {
	         while (list($cid, $titre,$somme,$periode) = mysql_fetch_row($sql)){
	         $titre = stripslashes($titre);
	         $sql2 = mysql_query("SELECT sid, verse, pseudo, restsolde,  cat FROM $nuked[prefix]". _cotisation ." WHERE cat='". $cid ."' ORDER BY sid");
         	 $count=mysql_num_rows($sql2);//calculer le nombre de cotisant
	
           	 if ($count != 0)
	          {
	            $coti_membre = $somme/$count;
	          }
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
             echo "<tr style=\"background: " . $bg . ";\">\n";
	   
	         if($fonctione == "manuel")
	          {
	             echo "<td>\n"
	               . "<input id=\"box" . $i . "\" type=\"checkbox\" class=\"checkbox\" name=\"count_cid[]\" value=\"" . $cid . "\" /></td>\n";
		      }
	
             echo  "<td align=\"center\">". $titre ."</td>\n"
                 . "<td align=\"center\">". $somme ."&nbsp;". $unit_money ."</td>\n"
                 . "<td align=\"center\">". $periode ."</td>\n"
                 . "<td align=\"center\">". $count ."</td>\n";
	
             if($count!=0)//si nombre de cotisant plus grand que 0 affiche la cotisatim/membre
	          {
	             echo "<td align=\"center\">". $coti_membre ."&nbsp;". $unit_money ."</td>\n";
              } 
	         else
	          {
	             echo "<td align=\"center\">". _NONE ."</td>\n";
	          }
	
             echo  "<td align=\"center\">\n"
	             . "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=edit_cotisation&amp;cid=$cid\" style=\"text-decoration:none\" title=\"". _EDITTHISCAT ."\">\n"
	             . "<img src=\"images/edit.gif\" border=\"0\" alt=\"\" title=\"". _EDITTHISCAT ."\" />\n"
				 . "</a></td>\n"
	             . "<td align=\"center\">\n"
				 . "<a href=\"javascript:test('". addslashes($titre) ."','". $cid ."');\" style=\"text-decoration:none\" title=\"". _DELTHISCAT ."\">\n"
	             . "<img src=\"images/del.gif\" border=\"0\" alt=\"\" title=\"" . _DELTHISCAT . "\" /></a>\n"
				 . "</td></tr>\n";
	         $i++;
	        }
        }    	
  	
     echo "</table><br />\n";

     if($fonctione == "manuel")
      {	   
         if ($nb_coti > 1)
          {
            echo "<div style=\"text-align: left;\">&nbsp;<img src=\"images/flech_coch.gif\" alt=\"\" />\n"
               . "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $nb_coti . "', true);\">\n"
			   . "". _CHECKALL ."</a> /\n" 
               . "<a href=\"#\" onclick=\"setCheckboxes('box', '" . $nb_coti . "', false);\">\n"
			   . "". _UNCHECKALL ."</a><br /></div>\n";
	      } 
	   
	echo "<div style=\"text-align: center;\"><br />\n";

    if ($nb_coti > 0)
        {
          echo  "<input name=\"button1\" type=\"button\" onClick =\"javascript:Choixpage(1)\" value=\"" . _SAUVDONNE . "\" />\n"
              . "<input name=\"button2\" type=\"button\" onClick =\"javascript:Choixpage(2)\" value=\"" . _PREVCOTI . "\" />\n";
        }	   
      }
     echo  "<br /><br />\n"
	     . "<div style=\"text-align: center;\">[<a href=\"index.php?file=Cotisation&amp;page=admin\">\n"
	     . "<b>". _BACK ."</b>\n"
	     . "</a>]</div><br />\n";

	}


  function add_cotisation()//ajouter une cotisation
    {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $fonctione, $unit_money;
			
     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language ."/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<H3>". _ADMINCOTISATION ."</h3></div><br />\n"
	     . "<div style=\"text-align: center;\">\n"
         . "<a href=\"index.php?file=Cotisation&amp;page=admin\">\n"
	     . "<b>". _INDEX ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisant\">\n"
	     . "<b>". _ADDCOTISANT ."</b></a>\n"
	     . "| \n"
	     . "". _ADDCAT ." \n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
     	 . "<b>". _CATMANAGEMENT ."</b></a>\n"
		 . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\">\n"
	     . "<b>". _MESSMANAGEMENT ."</b></a>\n"
	     . "|<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=preference\">\n"
	     . "<b>". _MANAGEMENT ."</b></a>\n"
         . "</div><br />\n" 
	     . "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=send_cotisation\">\n"
	     . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"98%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 150px;\">". _DESCR ."</td>\n"
	     . "<td>". _VALUE ."</td></tr>\n"
      	 . "<tr><td ><b>". _TITLE ." : </b></td>\n"
	     . "<td><input type=\"text\" id=\"coti_titre\" name=\"titre\" size=\"20\" /></td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _SOMME ." : </b></td>\n"
	     . "<td><input type=\"text\" id=\"coti_somme\" name=\"somme\" size=\"7\" />&nbsp;". $unit_money ."\n"
		 . "</td></tr>\n"
	     . "<tr><td><b>". _PERIODE ." : </b></td>\n"
	     . "<td><select id=\"coti_periode\" name=\"periode\">\n";
	 
	 for ($i = 1; $i < 13; $i++)
	  {
	     echo "<option value=\"". $i ."\">". $i ."</option>\n";
      }
	
     echo  "</select> ". _MONTHS ."</td></tr>\n";
	
	 if($fonctione == "auto")
  	  {
	     echo "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DAYOFCOTI ." : </b></td>\n"
	        . "<td><select id=\"coti_periode_jour\" name=\"jour_prel\">\n";
	     for ($i = 1; $i < 29; $i++)
	      {
	        echo "<option value=\"". $i ."\">". $i ."</option>\n";
          }
	     echo "</select> ". _DAY ."</td></tr><tr>\n";
	  }
	 else
	  { 
	     echo  "<tr style=\"background: " . $bgcolor1 . ";\">\n";
	  }
	
     echo  "<td valign=\"top\"><b>". _DESCR ." :</b></td><td>\n"
	     . "<textarea id=\"coti_description\" name=\"description\" cols=\"60\" rows=\"10\">\n"
	     . "</textarea></td></tr></table>\n"
	     . "<div style=\"text-align: center;\"><br />\n"
	     . "<input type=\"submit\" value=\"". _CREATECAT ."\" /></div></form>\n"
	     . "<br /><br /><div style=\"text-align: center;\">\n"
	     . "[<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
		 . "<b>". _BACK ."</b></a>]\n"
	     . "</div><br />\n";
    }

  function send_cotisation($titre,$somme,$periode,$jour_prel,$description)//enregistrer la cotisation dans la BDD
    {
     global $nuked;
     $somme = eregi_replace(",", ".", $somme);
     $description=AddSlashes($description);
     $titre=AddSlashes($titre);

     if($periode != 1){$nb = 1;}
	 $temps = time();
	 $period = $periode - $nb;
	 $period = 2592000 * $period;
	 $temps = $temps + $period;

     $sql = mysql_query("INSERT INTO $nuked[prefix]"._cotisation_cat." VALUES ('". $cid ."','". $jour_prel ."','". $titre ."','". $somme ."','". $periode ."','". $temps ."','". $description ."')");

     echo  "<br /><div style=\"text-align: center;\">". _CATADD ."</div><br />\n"; 
     redirect("index.php?file=Cotisation&page=admin&op=main_cotisation",2);
    }

  function edit_cotisation($cid)//editer la cotisation
    {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $fonctione, $unit_money;

     $sql=mysql_query("SELECT titre, somme, periode, jour_prel, description FROM $nuked[prefix]". _cotisation_cat ." WHERE cid='". $cid ."'");
     list($titre, $somme, $periode, $jour_prel, $description) = mysql_fetch_array($sql);
     $titre=stripslashes($titre);
     $description=stripslashes($description);
     $old_titre = $titre;
 
     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language .   "/Cotisation.html','Help','toolbar=0, location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	    . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	    . "<div style=\"text-align: center;\"><H3>". _ADMINCOTISATION ."</h3></div><br />\n"
	    . "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=modif_cotisation\">\n"
	    . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"98%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 150px;\">". _DESCR ."</td>\n"
	    . "<td>". _VALUE ."</td></tr>\n"
	    . "<tr><td ><b>". _TITLE ." : </b></td>\n"
	    . "<td><input type=\"text\" id=\"coti_titre\" name=\"titre\" size=\"20\" value=\"". $titre ."\" />\n"
	    . "</td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _SOMME ." : </b></td>\n"
	    . "<td><input type=\"text\" id=\"coti_somme\" name=\"somme\" size=\"7\" value=\"". $somme ."\" />\n"
	    . "&nbsp;". $unit_money ."</td></tr>\n"
	    . "<tr><td><b>". _PERIODE ." : </b></td>\n"
	    . "<td><select id=\"coti_periode\" name=\"periode\">\n"
	    . "<option value=\"". $periode ."\">". $periode ."</option>\n";
	
     for ($i = 1; $i < 13; $i++)
	  {
	    echo "<option value=\"". $i ."\">". $i ."</option>\n";
      }
	
     echo  "</select> ". _MONTHS ."</td></tr>\n";
	
	 if($fonctione == "auto")
	  {
	     echo  "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DAYOFCOTI ." : </b></td>\n"
	         . "<td><select id=\"coti_periode_jour\" name=\"jour_prel\">\n"
		     . "<option value=\"". $jour_prel ."\">". $jour_prel ."</option>\n";
	     for ($i = 1; $i < 29; $i++)
	      {
	         echo  "<option value=\"". $i ."\">". $i ."</option>\n";
          }
	     echo  "</select> ". _DAY ."</td></tr><tr>\n";
	  }
	 else
	  { 
	     echo  "<tr style=\"background: ". $bgcolor1 .";\">\n";
	  }
	
     echo  "<td valign=\"top\"><b>". _DESCR ." :</b></td><td>\n"
	     . "<textarea id=\"coti_description\" name=\"description\" cols=\"60\" rows=\"10\">\n"
	     . "".  $description ."</textarea></td></tr></table>\n"
	     . "<input type=\"hidden\" name=\"cid\" value=\"". $cid ."\" />\n"
	     . "<input type=\"hidden\" name=\"old_titre\" value=\"". $old_titre ."\" />\n"
	     . "<div style=\"text-align: center;\"><br />\n"
	     . "<input type=\"submit\" value=\"". _MODIFTHISCAT ."\" /></form>\n"
	     . "<br /><br /><div style=\"text-align: center;\">\n"
	     . "[<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
	     . "<b>". _BACK ."</b></a>]</div><br />\n";
    }



  function modif_cotisation($cid,$titre,$somme,$periode,$jour_prel,$description,$old_titre)//enregistrer les modifictations
    {
     global $nuked;

     $old_titre = eregi_replace(" ", "_", $old_titre);
     $fichier = eregi_replace(" ", "_", $titre);
     $filename = "modules/Cotisation/sauvegarde/". $old_titre .".html";
     if(file_exists($filename) && $old_titre != $fichier)
      {
	    rename($filename, "modules/Cotisation/sauvegarde/". $fichier .".html");
      }

     $description = AddSlashes($description);
     $titre = AddSlashes($titre);

     $somme = eregi_replace(",", ".", $somme);

     if($jour_prel != "")
      {
        $sql = mysql_query("UPDATE $nuked[prefix]". _cotisation_cat ." SET titre='". $titre ."', somme='". $somme ."', periode='". $periode ."', description='". $description ."', jour_prel='". $jour_prel ."' WHERE cid ='". $cid ."'");
      }
     else
      {
        $sql = mysql_query("UPDATE $nuked[prefix]". _cotisation_cat ." SET titre='". $titre ."', somme='". $somme ."', periode='". $periode ."', description='". $description ."' WHERE cid ='". $cid ."'");
      }
	  
     echo "<br /><div style=\"text-align: center;\">". _CATMODIF ."</div><br />\n";
     redirect("index.php?file=Cotisation&page=admin&op=main_cotisation",2);
    }



  function select_coti_cat()//choisir la cotisation 
    {
     global $nuked;

     $sql=mysql_query("SELECT cid, titre FROM $nuked[prefix]". _cotisation_cat ."");
     while (list($cid, $titre) = mysql_fetch_row($sql)) 
	 {
      $titre = stripslashes($titre);
      echo "<option value=\"". $cid ."\">". $titre ."</option>\n";
	 }
    }

  function select_cotisant()//choisir les cotisant
    {
     global $nuked;

     
	   $sql = mysql_query("SELECT cid, titre FROM $nuked[prefix]". _team ."");
	 
     
       while (list($team_id, $titre) = mysql_fetch_array($sql))
        {
            $titre = stripslashes($titre);
            $titre = htmlentities($titre);

            echo "<option value=\"0\">* Team " . $titre . "</option>\n";

            $sqlname = mysql_query("SELECT id,pseudo FROM $nuked[prefix]". _users ." WHERE team='". $team_id ."' ORDER BY pseudo");
            while (list($id, $name) = mysql_fetch_array($sqlname))
            {
                echo "<option value=\"" . $id . "\">&nbsp;&nbsp;&nbsp;" . $name . "</option>\n";
            } 
			echo "<option></option>\n";
        }
		
		$sqlname = mysql_query("SELECT id,pseudo FROM $nuked[prefix]". _users ." WHERE team='' ORDER BY pseudo");
    $count = mysql_num_rows($sqlname);
    
    if ($count > 0)
	   {  
       echo "<option>* ". _NOTEAM ."</option>\n";
       
       while (list($id, $name) = mysql_fetch_array($sqlname))
            {
                echo "<option value=\"" . $id . "\">&nbsp;&nbsp;&nbsp;" . $name . "</option>\n";
            }
	   }
	  else
	   {
       $sqlnamesp4 = mysql_query("SELECT id,pseudo FROM $nuked[prefix]". _users ." ORDER BY pseudo");
           while (list($id, $name) = mysql_fetch_array($sqlnamesp4))
            {
                echo "<option value=\"" . $id . "\">&nbsp;&nbsp;&nbsp;" . $name . "</option>\n";
            }
     }
     		
     
   }

  function add_cotisant()//ajouter cotisant
    {
      global $language, $nuked, $bgcolor1, $bgcolor2, $bgcolor3, $unit_money;

     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language .   "/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\"><H3>". _ADMINCOTISATION ."</h3></div><br />\n"
	     . "<div style=\"text-align: center;\">\n"
         . "<a href=\"index.php?file=Cotisation&amp;page=admin\">\n"
	     . "<b>". _INDEX ."</b></a>\n"
	     . "|\n"
	     . "". _ADDCOTISANT ."\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisation\">\n"
	     . "<b>". _ADDCAT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
	     . "<b>". _CATMANAGEMENT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\">\n"
	     . "<b>". _MESSMANAGEMENT ."</b></a>\n"
	     . "|<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=preference\">\n"
	     . "<b>". _MANAGEMENT ."</b></a>\n"
   	     . "</div><br />\n"	
	     . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"98%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 150px;\">". _DESCR ."</td>\n"
  	     . "<td>". _VALUE ."</td></tr>\n"
	     . "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=send_cotisant\">\n"
	     . "<tr><td><b>". _PSEUDO ."&nbsp;:</b>&nbsp;</td><td><select id=\"add_coti_pseudo\" name=\"pseudo\">\n";
	
	     select_cotisant();
	   
     echo  "</select></td></tr><tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _APAYER ."&nbsp;:</b><n" 
         . "</td><td>\n"
	     . "<input type=\"texte\" size=\"7\" maxlength=\"20\" id=\"add_coti_verse\" name=\"verse\" />\n"
	     . "&nbsp;". $unit_money ."</td></tr>\n"
	     . "<tr><td align=\"left\"><b>". _COT ."&nbsp;:</b></td><td><select id=\"add_coti_cat\" name=\"cat\">\n";
	
  	     select_coti_cat();

     echo  "</td></tr></table></select>\n" 
	     . "<br /><div style=\"text-align: center;\">\n"
	     . "<input type=\"submit\" value=\"". _ADDTHISCOTI ."\" /></form>\n"
	     . "<br /><br /><div style=\"text-align: center;\">\n"
	     . "[<a href=\"index.php?file=Cotisation&amp;page=admin\"><b>". _BACK ."</b></a>]</div><br />\n";
    } 

  function send_cotisant($pseudo,$verse,$cat)//enregistrer la cotisation dans la BDD
    {
     global $nuked;

     $verse = eregi_replace(",", ".", $verse);
     $sql = mysql_query("INSERT INTO $nuked[prefix]". _cotisation ." VALUES ('','". $verse ."','". $verse ."','". $pseudo ."','". $cat ."')");
	 
     echo  "<br /><div style=\"text-align: center;\">". _COTIADD ."</div><br />\n"; 
     redirect("index.php?file=Cotisation&page=admin",2);
    }

  function del_cotisant($sid)//suprimer cotisant
    {
     global $nuked;

     $sql=mysql_query("DELETE FROM $nuked[prefix]". _cotisation ." WHERE sid='". $sid ."'");
	 
     echo  "<br /><div style=\"text-align: center;\">". _COTIDEL ."</div><br />\n";
     redirect("index.php?file=Cotisation&page=admin",2);
    }

  function del_cotisation($cid)//suprimer cotisation
    {
     global $nuked;

     $sql=mysql_query("DELETE FROM $nuked[prefix]". _cotisation_cat ." WHERE cid='". $cid ."'");
	 
     echo  "<br /><div style=\"text-align: center;\">". _CATDEL ."</div><br />\n"; 
     redirect("index.php?file=Cotisation&page=admin&op=main_cotisation",2);
    }

  function edit_cotisant($sid)//editer un cotisant
    {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $unit_money;

     $sql = mysql_query("SELECT verse, restsolde,pseudo, cat FROM $nuked[prefix]". _cotisation ." WHERE sid ='". $sid ."'");
     list($verse, $rest_solde,$pseudo, $cat) = mysql_fetch_array($sql);
 
     if($language == "french")
      {
       $verse = number_format($verse, 2, ',', ' ');
       $rest_solde = number_format($rest_solde, 2, ',', ' ');
      }
     else 
      {
       $verse = number_format($verse, 2, '.', ' ');
       $rest_solde= number_format($rest_solde, 2, '.', ' ');
      }

     $sqlname = mysql_query("SELECT pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
     list($name) = mysql_fetch_array($sqlname);

     $sql2=mysql_query("SELECT cid, titre FROM $nuked[prefix]". _cotisation_cat ." WHERE cid='". $cat ."'");
     list($cid, $categorie) = mysql_fetch_array($sql2);
     $categorie = stripslashes($categorie);

     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language .   "/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\"><H3>". _ADMINCOTISATION ."</h3></div><br />\n"
	     . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"98%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	    . "<td></td><td>\n"
	    . "<b>". _DATAOFCOTI ."</b></td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 200px;\">". _DESCR ."</td>\n"
	    . "<td>". _VALUE ."</td></tr>\n"
	    . "<tr><td>\n"
	    . "<b>". _PSEUDO ."&nbsp;:</b>&nbsp;</td><td>". $name ."   &nbsp;&nbsp;</td></tr>\n"     
	    . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _OLDSOLDE ."&nbsp;:</b>&nbsp;&nbsp;</td>\n"
	    . "<td>". $verse ."&nbsp;". $unit_money ."\n"
	    . "</td></tr>\n"
	    . "<tr><td><b>". _RESTSOLDE ."&nbsp;:</b>&nbsp;&nbsp;</td>\n"
	    . "<td>". $rest_solde ."&nbsp;". $unit_money ."\n"
	    . "</td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\"><td></td><td>\n"
	    . "<b>". _MODIFDATA ."</b></td></tr>\n"
	    . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 150px;\">". _DESCR ."</td>\n"
	    . "<td>". _VALUE ."</td></tr>\n"
	    . "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=modif_cotisant\">\n"
	    . "<tr><td><b>"._PSEUDO."&nbsp;:</b></td><td><select id=\"edit_coti_pseudo\" name=\"pseudo\">\n"
	    . "<option value=\"". $pseudo ."\">". $name ."</option>\n";
	
	 select_cotisant();

     echo  "</select>&nbsp;&nbsp;</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _NEWSOLDE ."&nbsp;:</b></td><td>\n" 
         . "<input type=\"texte\" size=\"7\" maxlength=\"20\" id=\"edit_coti_newsolde\" name=\"newsolde\" />\n"
	     . "&nbsp;". $unit_money ."</td></tr>\n"
	     . "<tr><td>\n"
	     . "<input type=\"hidden\" id=\"edit_coti_restsolde\" name=\"restsolde\" value=\"". $rest_solde ."\" />\n"
	     . "<b>"._COT."&nbsp;:</b></td><td><select id=\"edit_coti_cat\" name=\"cat\">\n"
  	     . "<option value=\"". $cid ."\">". $categorie ."</option>\n";
	
	 select_coti_cat();

     echo  "</select></td></tr></table>\n"
	     . "<input type=\"hidden\" id=\"edit_coti_sid\" name=\"sid\" value=\"". $sid ."\" />\n"
	     . "<br /><div style=\"text-align: center;\">\n"
	     . "<input type=\"submit\" value=\"". _MODIFTHISCOTI ."\" /></form>\n"
	     . "<br /><br /><div style=\"text-align: center;\">\n"
	     . "[<a href=\"index.php?file=Cotisation&amp;page=admin\"><b>". _BACK ."</b></a>]</div><br />\n"
         . "<input type=\"hidden\" id=\"edit_coti_verse\" name=\"verse\" value=\"". $verse ."\" /></form>\n";
    }

	
  function modif_cotisant($sid,$pseudo,$rest_solde,$verse,$cat)//enregistrer les modifications
    {
     global $nuked;

     $_POST['newsolde'] = eregi_replace(",", ".", $_POST['newsolde']);
     $_POST['restsolde'] = eregi_replace(",", ".", $_POST['restsolde']);
     $verse = $_POST['restsolde'] + $_POST['newsolde'];
     

     if($verse <= 0)
      {
       $sql = mysql_query("UPDATE $nuked[prefix]". _cotisation ." SET restsolde='". $verse ."',pseudo='". $pseudo ."',cat='". $cat ."' WHERE sid ='". $sid ."'");
      }
     else
      {
       $sql = mysql_query("UPDATE $nuked[prefix]". _cotisation ." SET verse='". $_POST['newsolde'] ."',restsolde='". $verse ."',pseudo='". $pseudo ."',cat='". $cat ."' WHERE sid ='". $sid ."'");
      }
 
     echo "<br /><div style=\"text-align: center;\">". _COTIMODIF ."</div><br />\n"; 
     redirect("index.php?file=Cotisation&page=admin",2); 
    }
		
  function do_sauvegarde($count_cid, $action)//faire la sauvegarde des donnees
    {
     global $nuked, $user, $bgcolor1, $bgcolor2, $bgcolor3, $unit_money;

     if($action)
      {
        $sql = mysql_query("SELECT cid, titre,somme,periode, temps FROM $nuked[prefix]". _cotisation_cat ." ORDER BY cid");
        $nb_coti = mysql_num_rows($sql);
        $get_cid = 0;

        while ($nb_coti > $get_cid && $nb_coti <> "")
          {
             $titi = $count_cid[$get_cid];
             $get_cid++;

             if ($titi)
              {
		       $sql3 = mysql_query("SELECT cid, titre,somme,periode, temps FROM $nuked[prefix]"._cotisation_cat." WHERE cid='". $titi ."'");
			   
               while (list($cid, $titre,$somme,$periode,$temps) = mysql_fetch_row($sql3))
		        {
                 $sql2 = mysql_query("SELECT sid, verse,pseudo,restsolde,  cat FROM $nuked[prefix]"._cotisation." WHERE cat='$cid' ORDER BY sid");
  
                 $count = mysql_num_rows($sql2);
                 $mois1 = date ('m/Y',$temps-(3600*24*30*($periode-1)));
                 $mois2 = date ('m/Y',$temps);
  
                 if($mois1 == $mois2){$mois = $mois1;}
                 else{$mois = $mois1. _TOS . $mois2;}
  
                 $time = time();
                 $sauvg = date ('d/m/y',$time);
                 $heure = date('H\hi\ms\s', $time);
                 $fichier = eregi_replace(" ", "_", $titre);
				 $a = "¿¡¬√ƒ≈‡·‚„‰Â“”‘’÷ÿÚÛÙıˆ¯»… ÀËÈÍÎ«ÁÃÕŒœÏÌÓÔŸ⁄€‹˘˙˚¸ˇ—Ò";
                 $b = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
                 $fichier = strtr($fichier, $a, $b);
                 $fichier = strtolower($fichier); 

  
                 if($count != 0)
	              {
	                $coti_membre = $somme/$count;
	  	  
	                if($language == "french")
                     {
                      $verse = number_format($verse, 2, ',', ' ');
                      $rest_solde = number_format($rest_solde, 2, ',', ' ');
                     }
                    else 
                     {
                      $somme = number_format($somme, 2, '.', ' ');
                      $coti_membre = number_format($coti_membre, 2, '.', ' ');
                     }
	   
	                 $coti = "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\" align=\"center\">\n"
	                       . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	                       . "<td align=\"center\">\n"
			               .  _CONTRI . $titre . _OF . $mois ." ". _SAVPER ."\n"
			               .  $sauvg . _TO . $heure .".<br />\n"
	                       .  _THECONTRI . $somme ."&nbsp;". $unit_money ."". _FORLONG . $periode . _MONTHS ."\n"
			               .  _THEREARE . $count . _CONTRIB ."(s),". _ISTO  . $coti_membre ."&nbsp;\n"
						   . "". $unit_money ."\n"
			               . "". _BYCOTI ."</td>\n"
	                       . "</tr><tr><td>\n"
						   . "<table align=\"center\" width=\"100%\" cellspacing=\1\" cellpadding=\"0\">\n"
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
	                 if($language == "french")
                      {
                       $verse = number_format($verse, 2, ',', ' ');
                       $rest_solde = number_format($rest_solde, 2, ',', ' ');
                      }
                     else 
                      {
                       $somme = number_format($somme, 2, '.', ' ');
                       $coti_membre = number_format($coti_membre, 2, '.', ' ');
 	                  }
					  
	                 $coti =  "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\" border=\"0\" cellspacing=\"1\" cellpadding=\"0\" align=\"center\">\n"
	                        . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	                        . "<td align=\"center\">\n"
			                .  _CONTRI . $titre . _OF . $mois ." ". _SAVPER ."\n"
			                .  $sauvg . _TO . $heure .".<br />\n"
	                        .  _THECONTRI . $somme ."&nbsp;\n"
							. "". $unit_money ."". _FORLONG . $periode . _MONTHS ."\n"
			                .  _THEREARE . $count . _CONTRIB ."(s),". _ISTO  . $coti_membre ."&nbsp;\n"
							. "". $unit_money ."\n"
			                . "". _BYCOTI ."</td>\n"
	                        . "</tr><tr><td>\n"
							. "<table align=\"center\" width=\"100%\" cellspacing=\1\" cellpadding=\"0\">\n"
	                        . "<tr><td align=\"center\"><b>". _NOCOTI ."</b></td>\n"
	                        . " </tr></table></td></tr>\n";
			
	                 $monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	                 fgets($monfichier);
	                 fputs($monfichier, $coti);
	               }
		  
	             while (list($sid,$verse,$pseudo, $rest_solde, $cat) = mysql_fetch_row($sql2))
		           {
                     $sqlname = mysql_query("SELECT pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
	                 list($name) = mysql_fetch_array($sqlname);
	  
	                 if($language =="french")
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
	                          . "<td>\n"
							  . "<table  align=\"center\" width=\"100%\" cellspacing=\"1\" cellpadding=\"0\">\n"
							  . "<tr>\n"
	                          . "<td style=\"width: 30%;\" align=\"center\"><b>". $name ."</b></td>\n"
	                          . "<td style=\"width: 30%;\" align=\"center\"><b>". $verse ."</b>&nbsp;\n"
							  . "". $unit_money ."\n"
				              . "</td>\n"
	                          . "<td style=\"width: 40%;\" align=\"center\"><b>". $rest_solde ."</b>&nbsp;\n"
			                  . "". $unit_money ."</td>\n"
	                          . "</tr></table></td></tr>\n";
			 
	                    $monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
                        fgets($monfichier);
	                    fputs($monfichier,$info);
	                    fclose($monfichier);
		
	                }
		   
	                $monfichier = fopen("modules/Cotisation/sauvegarde/". $fichier .".html", "a+");
	                fgets($monfichier);
	                fputs($monfichier,"</table><br />");
	                fclose($monfichier);
	 	        } 
	          }
         }
	
	    echo "<br /><div style=\"text-align: center;\">". _SAUVEFECT ."</div><br />";  
        redirect("index.php?file=Cotisation&page=admin&op=main_cotisation",2);
      }
     else
      {
         if (!$count_cid)
          {
            echo "<br /><br /><div style=\"text-align: center;\">" . _NOSELECTCOTI . "</div><br /><br />";
            redirect("index.php?file=Cotisation&page=admin&op=main_cotisation", 2);
            closetable();
            footer();
            exit();
          } 

         $sql = mysql_query("SELECT cid, titre,somme,periode, temps FROM $nuked[prefix]"._cotisation_cat."");
         $nb_coti = mysql_num_rows($sql);

         echo "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=do_sauvegarde&amp;action=ok\">\n"
            . "<div style=\"text-align: center;\"><br /><br /><b>" . _ADMINSAUV . " :</b><br /><br />\n";

         $get_cid = 0;
         while ($nb_coti > $get_cid && $nb_coti <> "")
          {
            $titi = $count_cid[$get_cid];
            $get_cid++;

			if ($titi)
             {
    		   $sql_coti = mysql_query("SELECT titre FROM $nuked[prefix]"._cotisation_cat." WHERE cid = '" . $titi . "'");
			   list($titre) = mysql_fetch_array($sql_coti);
			
			   echo  "<b><big>&middot;</big></b>&nbsp;" . $titre. "<br />\n"
                   . "<input type=\"hidden\" name=\"count_cid[]\" value=\"" . $titi . "\" />\n";
             } 
          } 

         echo  "<br /><br /><input type=\"submit\" value=\"" . _DOCONFIRM . "\" />"
             . "&nbsp;<input type=\"button\" value=\"" . _CANCEL . "\" onclick=\"document.location='index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation'\" />\n"
			 . "</div></form><br />\n";
      } 
    }
	


  function prelever_cot($count_cid, $action)//faire un prelevement par cotisation
    {
     global $nuked, $user, $bgcolor1, $bgcolor2, $bgcolor3;

     if($action)
      {
       $sql = mysql_query("SELECT cid, titre,somme,periode, temps FROM $nuked[prefix]". _cotisation_cat ." ORDER BY cid");
       $nb_coti = mysql_num_rows($sql);
       $get_cid = 0;

  	   while ($nb_coti > $get_cid && $nb_coti <> "")
        {
          $titi = $count_cid[$get_cid];
          $get_cid++;

		  if ($titi)
           {
				
             $sql2 = mysql_query("SELECT cid,somme,periode,temps FROM $nuked[prefix]"._cotisation_cat." WHERE cid='". $titi ."'");
             while (list($cid,$somme,$periode,$temps) = mysql_fetch_row($sql2)){
             $sql3 = mysql_query("SELECT sid, restsolde,  cat FROM $nuked[prefix]"._cotisation." WHERE cat='". $cid ."' ORDER BY sid");
             $count = mysql_num_rows($sql3);
  	         while (list($sid, $rest_solde, $cat) = mysql_fetch_row($sql3))
			 {
               if($count !=0 )
                {
                 $rest_solde = ($rest_solde-($somme/$count));
                 $prel = mysql_query("UPDATE $nuked[prefix]"._cotisation." SET restsolde='$rest_solde' WHERE sid ='$sid'");
	            }
	         }
	       }
	     }
	    }
	
     echo "<br /><div style=\"text-align: center;\">". _PREVEFECT ."</div><br />"; 
     redirect("index.php?file=Cotisation&page=admin&op=main_cotisation",2);	
    }
   else
    {
      if (!$count_cid)
       {
         echo "<br /><br /><div style=\"text-align: center;\">" . _NOSELECTCOTI . "</div><br /><br />";
         redirect("index.php?file=Cotisation&page=admin&op=main_cotisation", 2);
         closetable();
         footer();
         exit();
       } 

      $sql = mysql_query("SELECT cid, titre,somme,periode, temps FROM $nuked[prefix]"._cotisation_cat."");
      $nb_coti = mysql_num_rows($sql);

      echo "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=prelever_cot&amp;action=ok\">\n"
        . "<div style=\"text-align: center;\"><br /><br /><b>" . _ADMINPRELEV . " :</b><br /><br />\n";

      $get_cid = 0;
      while ($nb_coti > $get_cid && $nb_coti <> "")
        {
          $titi = $count_cid[$get_cid];
          $get_cid++;

		  if ($titi)
           {
			$sql_coti = mysql_query("SELECT titre FROM $nuked[prefix]"._cotisation_cat." WHERE cid = '" . $titi . "'");
			list($titre) = mysql_fetch_array($sql_coti);
						
            echo  "<b><big>&middot;</big></b>&nbsp;" . $titre. "<br />\n"
                . "<input type=\"hidden\" name=\"count_cid[]\" value=\"" . $titi . "\" />\n";
           } 
        } 

        echo  "<br /><br /><input type=\"submit\" value=\"" . _DOCONFIRM . "\" />"
            . "&nbsp;<input type=\"button\" value=\"" . _CANCEL . "\" onclick=\"document.location='index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation'\" />\n"
			. "</div></form><br />\n";
      }	
    }	

  function prelever_ind($sid)
   {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3, $unit_money;

     $sql = mysql_query("SELECT verse, restsolde,pseudo, cat FROM $nuked[prefix]". _cotisation ." WHERE sid ='". $sid ."'");
     list($verse, $rest_solde,$pseudo, $cat) = mysql_fetch_array($sql);
 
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

     $sql2 = mysql_query("SELECT cid, titre, somme FROM $nuked[prefix]". _cotisation_cat ." WHERE cid='". $cat ."'");
     list($cid, $categorie, $somme) = mysql_fetch_array($sql2);
     $categorie = stripslashes($categorie);
     $sql3 = mysql_query("SELECT * FROM $nuked[prefix]". _cotisation ." WHERE cat='". $cid ."'");
     $count = mysql_num_rows($sql3);

     if($count != 0)
      {
        $coti_mb = $somme/$count;
        if($language == "french")
         {
           $coti_mb = number_format($coti_mb, 2, ',', ' ');
   
         }
        else 
         {
           $coti_mb = number_format($coti_mb, 2, '.', ' ');
   
         }
      }


     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language .   "/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\"><H3>". _ADMINCOTISATION ."</h3></div><br />\n"
	     . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"98%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	     . "<td></td><td>\n"
	     . "<b>". _DATAOFCOTI ."</b></td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 200px;\">". _DESCR ."</td>\n"
	     . "<td>". _VALUE ."</td></tr>\n"
	     . "<tr><td>\n"
	     . "<b>". _PSEUDO ."&nbsp;:</b>&nbsp;</td><td>". $name ."   &nbsp;&nbsp;</td></tr>\n"     
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _OLDSOLDE .":</b>&nbsp;&nbsp;</td>\n"
	     . "<td>". $verse ."&nbsp;". $unit_money ."\n"
	     . "</td></tr>\n"
	     . "<tr><td><b>". _RESTSOLDE .":</b>&nbsp;&nbsp;</td>\n"
	     . "<td>". $rest_solde ."&nbsp;". $unit_money ."\n"
	     . "</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td></td><td>\n"
	     . "<b>". _PREVCOTI ."</b></td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td style=\"width: 150px;\">". _DESCR ."</td>\n"
	     . "<td>". _VALUE ."</td></tr>\n"
	     . "<form method=\"post\" action=\"index.php?file=Cotisation&amp;page=admin&amp;op=do_prelever_ind\">\n"
	     . "<tr><td><b>"._SOMMEAPREL."&nbsp;:</b></td><td>\n"
	     . "<input type=\"texte\" size=\"7\" name=\"prelever\" value=\"". $coti_mb ."\" />\n"
	     . "&nbsp;". $unit_money ."</td></tr></table>\n"
	     . "<input type=\"hidden\" name=\"sid\" value=\"". $sid ."\" />\n"
	     . "<br /><div style=\"text-align: center;\">\n"
	     . "<input type=\"submit\" value=\"". _PRELTHISCOTI ."\" /></form>\n"
	     . "<br /><br /><div style=\"text-align: center;\">\n"
	     . "[<a href=\"index.php?file=Cotisation&amp;page=admin\"><b>". _BACK ."</b></a>]</div><br />\n";
   }

  function do_prelever_ind($sid,$prelever)//faire un prelevement par cotisant
   {
     global $nuked, $language;

     $prelever = eregi_replace(",", ".", $prelever);
     $sql = mysql_query("SELECT restsolde FROM $nuked[prefix]"._cotisation." WHERE sid='". $sid ."'");	
     list($rest_solde) = mysql_fetch_array($sql);
 
     $rest_solde = $rest_solde-$prelever;
     $sql2 = mysql_query("UPDATE $nuked[prefix]". _cotisation ." SET restsolde='". $rest_solde ."' WHERE sid ='". $sid ."'");

     echo  "<br /><div style=\"text-align: center;\">". _PREVEFECT ."</div><br />"; 
     redirect("index.php?file=Cotisation&page=admin",2);	
   }

  function preference()
   {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

     $sql1 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='fonctione'");
     list($fonctione) = mysql_fetch_row($sql1);
	 
     $sql2 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='alerte'");
     list($alert) = mysql_fetch_row($sql2);
	 
     $sql3 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='send_mod'");
     list($send_mod) = mysql_fetch_row($sql3);
	 
     $sql4 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='nb_jour'");
     list($nb_jour) = mysql_fetch_row($sql4);
	 
     $sql5 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='rec_mod'");
     list($rec_mod) = mysql_fetch_row($sql5);
	 
     $sql6 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='pseudo'");
     list($pseudo) = mysql_fetch_row($sql6);
	 
     $sql7 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='mail'");
     list($mail) = mysql_fetch_row($sql7);
	 
     $sql8 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='text_mail'");
     list($text_mail) = mysql_fetch_row($sql8);
	 
     $sql9 = mysql_query("SELECT value FROM $nuked[prefix]". _cotisation_pref ." WHERE name='unit_money'"); 
     list($unit_money) = mysql_fetch_row($sql9);
	 
     $sqlname = mysql_query("SELECT id,pseudo FROM $nuked[prefix]". _users ." WHERE id='". $pseudo ."'");
     list($id,$name) = mysql_fetch_array($sqlname);

     if($fonctione == "auto"){$check_fonction1 = "checked=\"checked\"";}
     else{$check_fonction2 = "checked=\"checked\"";} 

     if($alert == "alert"){$check1_alert = "checked=\"checked\"";}
     else{$check2_alert = "checked=\"checked\"";}

     if($send_mod == "send_pm"){$check1_send_mod = "checked=\"checked\"";}
     else{$check2_send_mod = "checked=\"checked\"";}

     if($rec_mod == "rec_pm"){$check1_rec_mod = "checked=\"checked\"";}
     if($rec_mod == "rec_mail"){$check2_rec_mod = "checked=\"checked\"";}
     if($rec_mod == "rec_pm_and_mail")
	 {$check1_rec_mod = "checked=\"checked\""; $check2_rec_mod = "checked=\"checked\"";}
     if($nb_jour > 1){$s = "s";}

     echo  "<script type=\"text/javascript\">\n"
         . "<!--\n"
         . "\n"
	     . "function verifchamps()\n"
         . "{\n"
         . "rec_mail = document.getElementById('pref_rec_mail').checked;\n"
	     . "rec_pm = document.getElementById('pref_rec_pm').checked;\n"
	     . "unit_money = document.getElementById('pref_unit').value;\n"
	     . "mail = document.getElementById('pref_mail').value;\n"
	     . "if(rec_pm == false && rec_mail == false)\n"
	     . "{\n"
	     . "alert('". _SELECMODREC ."');\n"
	     . "return false;\n"
	     . "}\n"
	     . "if(unit_money == '')\n"
	     . "{\n"
	     . "alert('". _ENTERUNIT ."');\n"
	     . "return false;\n"
	     . "}\n"
	     . "testmail = false ;\n"
         . "for (var j = 1 ; j<(mail.length) ; j++) {\n"
	     . "if (mail.charAt(j) == '@') {\n"
	     . "if (j<(mail.length-4)){\n"
	     . "for (var k = j ; k<(mail.length-2) ; k++) {\n"
	     . "if (mail.charAt(k) == '.') testmail = true;\n"
	     . "}\n"
	     . "}\n"
	     . "}\n"
	     . "}\n"
	     . "if (testmail == false)\n"
         . "{\n"
	     . "alert('". _MAILFAILED ."');\n"
	     . "return false;\n"
	     . "}\n"
	     . "return true;\n"
	     . "}\n"
         . "// -->\n"
         . "</script>\n";

     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language ."/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<H3>". _ADMINCOTISATION ."</h3></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<a href=\"index.php?file=Cotisation&amp;page=admin\">\n" 
	     . "<b>". _INDEX ."</b></a>\n"
         . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisant\">\n"
	     . "<b>". _ADDCOTISANT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisation\">\n"
	     . "<b>". _ADDCAT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
 	     . "<b>". _CATMANAGEMENT ."</b></a>\n"
         . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\">\n"
	     . "<b>". _MESSMANAGEMENT ."</b></a> | \n"
	     . "". _MANAGEMENT ."\n"
         . "</div><br />\n"	
         . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<form method=\"post\" action=\"index.php?file=Cotisation&page=admin&op=do_preference\" onsubmit=\"return verifchamps();\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	     . "<td>". _DESCR ."</td>\n"
 	     . "<td><b>". _VALUE ."</b></td></tr>\n"
	     . "<tr><td><b>". _DESCFONCTION ."&nbsp;:</b></td>\n"
	     . "<td>\n"
	     . "<input type=\"radio\"  id=\"pref_auto\" name=\"mod\" value=\"auto\" ". $check_fonction1 ." />\n"
         . "". _AUTO ."\n"
         . "<input type=\"radio\"  id=\"pref_manuel\" name=\"mod\" value=\"manuel\" ". $check_fonction2 ." />\n"
         . "". _MANUEL ."\n"
	     . "</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DESCALERTE ."&nbsp;:</b></td>\n"
	     . "<td>\n"
		 . "<input type=\"radio\" id=\"pref_alerte\" name=\"alerte\" value=\"alert\" ". $check1_alert ." />\n"
         . "". _ALERTE ."\n"
         . "<input type=\"radio\" id=\"pref_par_mail\" name=\"alerte\" value=\"mail\" ". $check2_alert ." />\n"
         . "". _PARMAIL ."</td></tr>\n"
	     . "<tr><td><b>". _SENDMESSMOD ."&nbsp;:</b></td>\n"
	     . "<td>\n"
		 . "<input type=\"radio\" id=\"pref_send_pm\" name=\"send_mod\" value=\"send_pm\" ". $check1_send_mod ." />\n"
         . " ". _PM ."\n"
         . "<input type=\"radio\" id=\"pref_send_mail\" name=\"send_mod\" value=\"send_mail\" ". $check2_send_mod ." />\n"
         . "". _MAIL ."</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DESCNBJOUR ."&nbsp;:</b></td>\n"
	     . "<td><select id=\"pref_nb_jour\" name=\"nb_jour\">\n";
	
     if($nb_jour != "")
 	  {
	    echo "<option value=\"". $nb_jour ."\">". $nb_jour ."</option>\n";
	  }
	 for ($i = 1; $i < 8; $i++)
 	  {
        echo "<option value=\"". $i ."\">". $i ."</option>\n";
	  }
	
     echo  "</select> ". _DAY . $s ."</td></tr>\n"
	     . "<tr><td><b>". _UNITMONEY ."&nbsp;:</b></td><td>\n"
	     . "<input type=\"text\" id=\"pref_unit\" name=\"unit\" value=\"". $unit_money ."\" size=\"5\" />\n"
	     . "</td></tr>\n"  
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DESCPSEUDO ."&nbsp;:</b></td>\n"
	     . "<td><select id=\"pref_pseudo\" name=\"pseudo\">\n"
	     . "<option value=\"". $id ."\">". $name ."</option>\n";
	
	 select_cotisant();
	
     echo  "</select></td></tr>\n"
	     . "<tr><td><b>". _RECEVMESSMOD ."&nbsp;:</b></td>\n"
	     . "<td><input type=\"checkbox\" id=\"pref_rec_pm\" name=\"rec_pm\" ". $check1_rec_mod ." />\n"
         . " ". _PM ."\n"
         . "<input type=\"checkbox\" id=\"pref_rec_mail\" name=\"rec_mail\" ". $check2_rec_mod ." />". _MAIL ."\n"
	     . "</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><b>". _DESCMAIL ."&nbsp;:</b></td>\n"
	     . "<td>\n"
	     . "<input type=\"text\" size=\"30\" id=\"pref_mail\" name=\"mail\" value=\"". $mail ."\" /></td></tr>\n"
	     . "<tr><td valign=\"top\"><b>". _DESCTEXTMAIL ."&nbsp;:</b></td>\n"
	     . "<td>\n"
	     . "<textarea id=\"text_mail\" id=\"pref_text_mail\" name=\"text_mail\" cols=\"50\" rows=\"7\">\n"
	     . "".$text_mail ."</textarea></td></tr>\n"
	     . "</table><br />\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<input type=\"submit\" value=\"". _MODIFTHISCOTI ."\" /></form></div><br />\n";
   }

  function do_preference()
   {
     global $nuked;

     if($_POST['rec_pm'] != NULL)
      {
        $rec_mod = "rec_pm";
      }
     else
      {
        $rec_mod = "rec_mail";
      }
     if($_POST['rec_pm'] != NULL && $_POST['rec_mail'] != NULL)
      {
        $rec_mod = "rec_pm_and_mail";
      }
	  
     $text_mail = AddSlashes($_POST['text_mail']);
	 
     $sql1 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['mod'] ."' WHERE name = 'fonctione'"); 
     $sql2 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['alerte'] ."' WHERE name = 'alerte'"); 
     $sql3 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['send_mod'] ."' WHERE name = 'send_mod'"); 
     $sql4 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['nb_jour'] ."' WHERE name = 'nb_jour'"); 
     $sql5 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $rec_mod ."' WHERE name = 'rec_mod'"); 
     $sql6 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['pseudo'] ."' WHERE name = 'pseudo'"); 
     $sql7 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['mail'] ."' WHERE name = 'mail'"); 
     $sql8 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $text_mail ."' WHERE name = 'text_mail'"); 
     $sql9 = mysql_query("UPDATE $nuked[prefix]". _cotisation_pref ." SET value = '". $_POST['unit'] ."' WHERE name = 'unit_money'");

     echo "<br /><div style=\"text-align: center;\">". _COTIMODIF ."</div><br />"; 
     redirect("index.php?file=Cotisation&page=admin",2);
  }

  function message()
   {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

     echo  "<script type=\"text/javascript\">\n"
	     . "<!--\n"
	     . "\n"
	     . "function delmail(nom, id)\n"
	     . "{\n"
	     . "if (confirm('" . _DELETEMESSAGEFROM . " : '+nom+' ?'))\n"
	     . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=del&mid='+id;}\n"
	     . "}\n"
	     . "\n"
	     . "// -->\n"
	     . "</script>\n";

     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language ."/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<H3>". _ADMINCOTISATION ."</h3></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . " <a href=\"index.php?file=Cotisation&amp;page=admin\">\n"
	     . "<b>". _INDEX ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisant\">\n"
	     . "<b>". _ADDCOTISANT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisation\">\n"
	     . "<b>". _ADDCAT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
	     . "<b>". _CATMANAGEMENT ."</b></a>\n"
	     . "|\n"
	     . "". _MESSMANAGEMENT ."\n"
	     . "|<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=preference\">\n"
	     . "<b>". _MANAGEMENT ."</b></a>\n"
         . "</div><br />\n"
	     . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"90%\"  border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	     . "<td style=\"width: 10%;\" align=\"center\"><b>#</b></td>\n"
	     . "<td align=\"center\"><b>" . _TITLE . "</b></td>\n"
	     . "<td style=\"width: 20%;\" align=\"center\"><b>" . _PSEUDO . "</b></td>\n"
	     . "<td style=\"width: 20%;\" align=\"center\"><b>" . _TYPE . "</b></td>\n"
	     . "<td style=\"width: 20%;\" align=\"center\"><b>" . _DATE . "</b></td>\n"
	     . "<td style=\"width: 10%;\" align=\"center\"><b>" . _READMESS . "</b></td>\n"
	     . "<td style=\"width: 10%;\" align=\"center\"><b>" . _DEL . "</b></td></tr>\n";

	 $sql = mysql_query("SELECT id, titre, nom, type, email, date FROM $nuked[prefix]". _cotisation_mess ." ORDER BY date DESC");
	 $count = mysql_num_rows($sql);
	 $l = 0;

	 while (list($id, $titre, $nom, $type, $email, $date) = mysql_fetch_array($sql))
      {
	    $day = strftime("%d/%m/%y %H:%M", $date);
	    $l++;

	    if (strlen($titre) > 45) $title = substr($titre, 0, 45) . "...";
	    else $title = $titre;

        if ($i == 0)
         {
           $bg = $bgcolor2;
           $i++;
         } 
        else
         {
           $bg = $bgcolor1;
           $i = 0;
         } 

	    echo  "<tr style=\"background: " . $bg . ";\">\n"
	        . "<td style=\"width: 10%;\" align=\"center\">" . $l . "</td>\n"
	        . "<td align=\"center\">" . $title . "</td>\n"
			. "<td style=\"width: 20%;\" align=\"center\">\n"
			. "<a href=\"mailto:" . $email . "\">" . $nom . "</a></td>\n"
			. "<td align=\"center\">" . $type . "</td>\n"
	        . "<td style=\"width: 20%;\" align=\"center\">" . $day . "</td>\n"
	        . "<td style=\"width: 10%;\" align=\"center\">\n"
			. "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=view&amp;mid=" . $id . "\">\n"
			. "<img style=\"border: 0;\" src=\"images/report.gif\" alt=\"\" title=\"" . _READTHISMESS. "\" />\n"
			. "</a></td>\n"
	        . "<td style=\"width: 10%;\" align=\"center\">\n"
			. "<a href=\"javascript:delmail('" . addslashes($nom) . "','" . $id . "');\"><n"
			. "<img style=\"border: 0;\" src=\"images/del.gif\" alt=\"\" title=\"" . _DELTHISMESS . "\" />\n"
			. "</a></td></tr>\n";
	  }

	 if ($count == 0) echo "<tr><td align=\"center\" colspan=\"6\">" . _NOMESSINDB . "</td></tr>\n";

     echo  "</table><br /><div style=\"text-align: center;\">\n"
         . "[ <a href=\"index.php?file=Cotisation&amp;page=admin\"><b>" . _BACK . "</b></a> ]</div><br />";
   }

  function view($mid)
   {
     global $nuked, $language, $bgcolor1, $bgcolor2, $bgcolor3;

     $sql = mysql_query("SELECT titre, message, nom, ip, email, date FROM $nuked[prefix]". _cotisation_mess ." WHERE id = '" . $mid . "'");
     list($titre, $message, $nom, $ip, $email, $date) = mysql_fetch_array($sql);

     $day = strftime("%x %H:%M", $date);
     $message = str_replace("\r", "", $message);
     $message = str_replace("\n", "<br />", $message);

     echo  "<script type=\"text/javascript\">\n"
	     . "<!--\n"
	     . "\n"
	     . "function delmail(nom, id)\n"
	     . "{\n"
	     . "if (confirm('" . _DELETEMESSAGEFROM . " : '+nom+' ?'))\n"
	     . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=del&mid='+id;}\n"
	     . "}\n"
	     . "\n"
	     . "// -->\n"
	     . "</script>\n";

     echo  "<div style=\"text-align: left;\"><a href=\"#\" onclick=\"javascript:window.open('help/" . $language ."/Contact.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img style=\"border: 0;\" src=\"help/help.gif\" alt=\"\" title=\"" . _HELP . "\" /></a>\n"
	     . "<div style=\"text-align: center;\"></div>\n"
	     . "<H3>". _ADMINCOTISATION ."</h3></div>\n"
	     . "<table style=\"margin-left: auto;margin-right: auto;text-align: left;background: " . $bgcolor3 . ";\" width=\"90%\" cellspacing=\"1\" cellpadding=\"4\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\"><td>" . _FROM . "  \n"
	     . "<a href=\"mailto:" . $email . "\"><b>" . $nom . "</b></a> (IP : " . $ip . ") " . _THE . "\n"
         . " " . $day . "</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td>\n"
		 . "<b>" . _YSUBJECT . " :</b> " . $titre . "</td></tr>\n"
	     . "<tr style=\"background: " . $bgcolor1 . ";\"><td><br />" . $message . "</td></tr></table>\n"
	     . "<div style=\"text-align: center;\"><br />\n"
	     . "<input type=\"button\" value=\"" . _DELTHISMESS . "\" onclick=\"javascript:delmail('" . addslashes($nom) . "', '" . $mid . "');\" />\n"
	     . "<br /><br />\n"
		 . "[ <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\"><b>" . _BACK . "</b></a> ]\n"
		 . "</div><br />\n";

   }

  function del($mid)
   {
    global $nuked;
 
	$sqldel = mysql_query("DELETE FROM $nuked[prefix]". _cotisation_mess ." WHERE id = '". $mid ."'");
	
	echo "<br /><br /><div style=\"text-align: center;\">" . _MESSDELETE . "</div><br /><br />";
	redirect("index.php?file=Cotisation&page=admin&op=message", 2);
   }

  function main()//afficher l'administration
   {
     global $nuked, $language, $bgcolor3, $bgcolor2, $bgcolor1, $query, $orderby, $unit_money;

     echo  "<script language=\"javascript\">\n"
	     . "function test(ip,id)\n"
	     . "{\n"
	     . "if (confirm('". _DELETECOTI ." '+ip+' ! ". _CONFIRM ."'))\n"
	     . "{document.location.href = 'index.php?file=Cotisation&page=admin&op=del_cotisant&sid='+id;}\n"
	     . "}</script>\n";
	
     echo  "<div style=\"text-align: left;\"><A HREF=# onClick=\"javascript:window.open('help/". $language ."/Cotisation.html','Help','toolbar=0,location=0,directories=0,status=0,scrollbars=1,resizable=0,copyhistory=0,menuBar=0,width=350,height=300');return(false)\">\n"
	     . "<img src=\"help/help.gif\" border=\"0\" alt=\"\" title=\"". _HELP ."\" /></a></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "<H3>". _ADMINCOTISATION ."</h3></div>\n"
	     . "<div style=\"text-align: center;\">\n"
	     . "". _INDEX ."\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisant\">\n"
	     . "<b>". _ADDCOTISANT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=add_cotisation\">\n"
	     . "<b>". _ADDCAT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=main_cotisation\">\n"
	     . "<b>". _CATMANAGEMENT ."</b></a>\n"
	     . "| <a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=message\">\n"
	     . "<b>". _MESSMANAGEMENT ."</b></a>\n"
	     . "|<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=preference\">\n"
	     . "<b>". _MANAGEMENT ."</b></a>\n"
         . "</div><br />\n";

	 if ($orderby == "rest_solde")
      {
        $order_by = "restsolde DESC";
      } 
     else if ($orderby == "verse")
      {
        $order_by = "verse DESC";
      } 
	 else
      {
        $order_by = "$nuked[prefix]". _users.".pseudo";
      }		

     echo "<div style=\"text-align: right;\">" . _ORDERBY . " :\n";
	 
	  if ($orderby == "pseudo" || !$orderby)
      {
        echo "<b>" . _PSEUDO . "</b> | ";
      } 
     else
      {
        echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;orderby=pseudo\">" . _PSEUDO . "</a> | ";
      }         
     if ($orderby == "verse")
      {
        echo "<b>" . _APAYER . "</b> | ";
      } 
     else
      {
        echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;orderby=verse\">" . _APAYER . "</a> | ";
      } 

	 if ($orderby == "rest_solde")
      {
        echo "<b>" . _RESTSOLDE . "</b> ";
      } 
     else
      {
        echo "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;orderby=rest_solde\">\n"
	       . "" . _RESTSOLDE . "</a>";
      }
        
     echo  "</div>\n"	
         . "<table style=\"background: " . $bgcolor2 . ";border: 1px solid " . $bgcolor3 . ";\" width=\"100%\" border=\"0\" cellspacing=\"1\" cellpadding=\"2\">\n"
	     . "<tr style=\"background: " . $bgcolor3 . ";\">\n"
	     . "<td><b>". _PSEUDO ."</b></td>\n"
	     . "<td align=\"right\"><b>". _APAYER ."</b></td>\n"
	     . "<td align=\"right\"><b>". _RESTSOLDE ."</b></td>\n"
	     . "<td align=\"center\"><b>". _COT ."</b></td>\n"
	     . "<td align=\"center\"><b>". _PREVCOTI ."</b></td>\n"
	     . "<td align=\"center\"><b>". _EDIT ."</b></td>\n"
	     . "<td align=\"center\"><b>". _DEL ."</b></td></tr>\n";
	
     $sql = mysql_query ("SELECT sid, $nuked[prefix]". _users .".pseudo,verse, restsolde, cat FROM $nuked[prefix]". _cotisation." INNER JOIN $nuked[prefix]". _users." ON $nuked[prefix]". _cotisation.".pseudo=$nuked[prefix]". _users.".id ORDER BY ". $order_by. "");
     $count = mysql_num_rows($sql);

     while (list($sid,$pseudo, $verse, $rest_solde, $cat) = mysql_fetch_row($sql)) 
	 {
   	   $sql2 = mysql_query("SELECT cid,titre,somme,periode,temps FROM $nuked[prefix]". _cotisation_cat ." WHERE cid='". $cat ."'");
	   list($cid,$categorie,$somme,$periode,$temps) = mysql_fetch_array($sql2);
	   
	   $categorie = stripslashes($categorie);
	  	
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
			
     echo  "<tr style=\"background: " . $bg . ";\">\n"
	     . "<td>". $pseudo ."</td>\n"
         . "<td align=\"right\">". $verse ."&nbsp;". $unit_money ."</td>\n"
	     . "<td align=\"right\">". $rest_solde ."&nbsp;". $unit_money ."</td>\n"
	     . "<td align=\"center\">". $categorie ."</td>\n"
	     . "<td align=\"center\">\n"
	     . "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=prelever_ind&amp;sid=". $sid ."\" style=\"text-decoration:none\" title=\"". _PRELTHISCOTI ."\">\n"
	     . "<img src=\"modules/Cotisation/prel.png\" border=\"0\" alt=\"\" title=\"" . _PRELTHISCOTI . "\" /></a></td>\n"
	     . "<td align=\"center\">\n"
	     . "<a href=\"index.php?file=Cotisation&amp;page=admin&amp;op=edit_cotisant&amp;sid=". $sid ."\" style=\"text-decoration:none\" title=\"". _EDITTHISCOTI ."\">\n"
	     . "<img src=\"images/edit.gif\" border=\"0\" alt=\"\" title=\"". _EDITTHISCOTI ."\" /></a></td>\n"
	     . "<td align=\"center\"><a href=\"javascript:test('". $pseudo ."','". $sid ."');\" style=\"text-decoration:none\" title=\"". _DELTHISCOTI ."\">\n"
	     . "<img src=\"images/del.gif\" border=\"0\" alt=\"\" title=\"" . _DELTHISCOTI . "\" /></a></td></tr>\n";
	 }
	
     if($count == 0)
      {
        echo  "</table><table align=\"center\"><tr><td style=\"align: center;\">\n"
		    . "<div style=\"text-align: center;\">". _NOCOTIS ."</div></td></tr>\n";
      }
 
     echo  "</table><br /><br /><div style=\"text-align: center;\">\n"
         . "[<a href=\"index.php?file=Admin\"><b>". _BACK ."</b></a>]</div><br />\n";
	
   }



  switch($op)
   {
	 case "add_cotisant":
	 add_cotisant();
	 break;
	
	 case "send_cotisant":
	 send_cotisant($pseudo,$verse,$cat);
	 break;
	
	 case "edit_cotisant":
	 edit_cotisant($sid);
	 break;

	 case "modif_cotisant":
	 modif_cotisant($sid,$pseudo,$rest_solde,$verse,$cat);
	 break;
	
	 case "del_cotisant":
	 del_cotisant($sid);
	 break;
	
	 case "main_cotisation":
	 main_cotisation();
	 break;
	
     case "add_cotisation":
	 add_cotisation();
	 break;
	
	 case "send_cotisation":
	 send_cotisation($titre,$somme,$periode,$jour_prel,$description);
	 break;

	 case "edit_cotisation":
	 edit_cotisation($cid);
	 break;

	 case "modif_cotisation":
	 modif_cotisation($cid,$titre,$somme,$periode,$jour_prel,$description,$old_titre);
	 break;

	 case "del_cotisation":
	 del_cotisation($cid);
	 break;
	
	 case "sauvegarde":
	 sauvegarde();
	 break;
	
	 case "do_sauvegarde":
	 do_sauvegarde($count_cid, $action);
	 break;
	
	 case "prelever":
	 prelever();
	 break;
	
	 case "prelever_cot":
	 prelever_cot($count_cid, $action);
	 break;
	
	 case "prelever_ind":
	 prelever_ind($sid);
	 break;
	
	 case "do_prelever_ind":
	 do_prelever_ind($sid,$prelever);
	 break;
	
	 case "preference":
	 preference();
	 break;
	
	 case "do_preference":
	 do_preference();
	 break;
	
	 case "message":
	 message();
	 break;
	
	 case "view":
	 view($mid);
	 break;
	
	 case "del":
	 del($mid);
	 break;
	
     default:
     main();
	 break;
   }
 }

 closetable();	
} 


else if(nivo_mod($ModName)==1 && $visiteur==0)
 {
   opentable();
   
   echo  "<br /><br /><div style=\"text-align: center;\">". _USERENTRANCE ."<br /><br />\n"
       . "<a href=\"index.php?file=User&amp;op=login_screen\"><b>". _LOGINUSER ."</b></a> |\n"
       . "<a href=\"index.php?file=User&amp;op=reg_screen\"><b>". _REGISTERUSER ."</b></a><br /><br />\n"
	   . "</div>\n";
	
   closetable();
	
 }
else
 {
   opentable();
   
   echo  "<br /><br /><div style=\"text-align: center;\">". _NOENTRANCE ."<br /><br />[<a href=\"javascript:history.back()\">\n"
       . "<b>". _BACK ."</b></a>]<br /><br /></div>\n";

   closetable();
 }

?>
