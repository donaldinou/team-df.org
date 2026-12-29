<?php
//****************************************************************************
//** Th�me Blackdog - Nuked-KlaN b1.6
//**
//** Original by Pyksel - http://www.pyksel.com
//** Adapted by Sky & MaStErPsX for Nuked-KlaN
//**
//** http://www.nuked-klan.org
//** http://www.blackdog.clan.st
//** http://www.themes.nuked-klan.org
//****************************************************************************

$titletheme = 'disney_family_v02';

function top()
{
global $nuked, $op, $titletheme;

echo"	<html><head>
	<meta name=\"keywords\" lang=\"fr\" content=\"$nuked[keyword]\">
	<meta name=\"Description\" content=\"$nuked[description]\">";

echo"	<title>$nuked[name] :: $nuked[slogan] ::</title>";

echo"	<meta http-equiv=\"content-style-type\" content=\"text/css\">
	<link title=\"style\" type=\"text/css\" rel=\"stylesheet\" href=\"themes/$titletheme/style.css\">";

echo"	</head>
	<body background=\"themes/$titletheme/images/fonds.gif\" text=\"FFFFFF\" link=\"0000ff\" topmargin=\"0\">";

echo "	<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  	<tr><td width=\"159\"><img src=\"themes/$titletheme/images/head_logo.jpg\" width=\"159\" height=\"150\"></td>
    	<td background=\"themes/$titletheme/images/head_fd.jpg\"><img src=\"themes/$titletheme/images/head_blackdog.jpg\" width=\"210\" height=\"150\"></td>
    	<td width=\"159\"><img src=\"themes/$titletheme/images/head_ct.jpg\" width=\"159\" height=\"150\"></td>
 	</tr><tr><td width=\"159\" valign=\"top\" background=\"themes/$titletheme/images/head_block_fd.gif\"> 
     	<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
       	<tr><td width=\"16\" background=\"themes/$titletheme/images/head_g.gif\"><img src=\"themes/$titletheme/images/head_g.gif\" width=\"16\" height=\"10\"></td>
        <td><br><div align=\"center\"><font class=\"content\"><b>$nuked[name]</b></div></td>
        <td width=\"16\" background=\"themes/$titletheme/images/head_d.gif\"><img src=\"themes/$titletheme/images/head_d.gif\" width=\"16\" height=\"10\"></td>
        </tr><tr><td width=\"16\" background=\"themes/$titletheme/images/head_g.gif\">&nbsp;</td><td>
        </td><td width=\"16\" background=\"themes/$titletheme/images/head_d.gif\">&nbsp;</td>
        </tr></table></td><td><br><br>
      	<div align=\"center\"><font class=\"content\"><b><a href=\"index.php?file=News\">"._NAVHOME."</a> 
         . <a href=\"index.php?file=Forum\">"._NAVFORUM."</a> 
         . <a href=\"index.php?file=Download\">"._NAVDOWNLOAD."</a> 
         . <a href=\"index.php?file=Members\">"._NAVMEMBERS."</a> 
         . <a href=\"index.php?file=Links\">"._NAVLINKS."</a> 
         . <a href=\"index.php?file=Search\">"._NAVSEARCH."</a></b></font><font class=\"content\"><b> 
        </b></font></div><br>
    </td>
    <td width=\"159\" background=\"themes/$titletheme/images/head_block_fd.gif\" valign=\"top\"> 
      <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
        <tr> 
          <td width=\"16\" background=\"themes/$titletheme/images/head_g.gif\"><img src=\"themes/$titletheme/images/head_g.gif\" width=\"16\" height=\"10\"></td>
          <td> 
            <div align=\"center\">
              <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
                <tr>                  
                </tr>
                <tr>
                  <td><div align=\"center\"><font class=\"content\"><br><b>$nuked[slogan]</b></div></td>
                </tr>
              </table>
            </div>
          </td>
          <td width=\"16\" background=\"themes/$titletheme/images/head_d.gif\"><img src=\"themes/$titletheme/images/head_d.gif\" width=\"16\" height=\"10\"></td>
        </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td width=\"159\" valign=\"top\"><img src=\"themes/$titletheme/images/head_b.gif\" width=\"159\" height=\"17\"></td>
    <td></td>
    <td width=\"159\"><img src=\"themes/$titletheme/images/head_b.gif\" width=\"159\" height=\"17\"></td>
  </tr>
</table>
<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
    
  	<td valign=\"top\" width=\"159\" background=\"themes/$titletheme/images/menu_fonds.gif\">";
	get_blok('gauche'); 
	echo"</td><td valign=\"top\" width=\"100%\">";
	
if($op==index){get_blok('centre');}
}


function footer()
{
global $nuked, $titletheme;

echo" 	</td><td valign=\"top\" width=\"159\" background=\"themes/$titletheme/images/menu_fonds.gif\">";
	get_blok('droite');

echo"	</td>
	</table>
	<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  	<tr>
    	<td width=\"159\"><img src=\"themes/$titletheme/images/footer_blackdog.jpg\" width=\"159\" height=\"278\"></td>
    	<td>
      	<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
        <tr>
        <td width=\"23\"><img src=\"themes/$titletheme/images/footer_hg.gif\" width=\"23\" height=\"130\"></td>
        <td background=\"themes/$titletheme/images/footer_h_fd.gif\">&nbsp;</td>
        <td width=\"23\"><img src=\"themes/$titletheme/images/footer_hd.gif\" width=\"23\" height=\"130\"></td>
        </tr>
        <tr>
          <td width=\"23\" height=\"117\"><img src=\"themes/$titletheme/images/footer_g.gif\" width=\"23\" height=\"117\"></td>
          <td height=\"117\" align=\"center\" valign=\"middle\">$nuked[footmessage]<br/>PoWeReD By <a href=\"mailto:spacetouf92@hotmail.com\">SpACet0uF</a> & ReBuilD By <a href=\"donald_duck@team-df.org\">Donald_Duck</a></td>
          <td width=\"23\" height=\"117\"><img src=\"themes/$titletheme/images/footer_d.gif\" width=\"23\" height=\"117\"></td>
        </tr>
        <tr>
          <td width=\"23\" height=\"31\"><img src=\"themes/$titletheme/images/footer_bg.gif\" width=\"23\" height=\"31\"></td>
          <td height=\"31\" background=\"themes/$titletheme/images/footer_b_fd.gif\">&nbsp;</td>
          <td width=\"23\" height=\"31\"><img src=\"themes/$titletheme/images/footer_bd.gif\" width=\"23\" height=\"31\"></td>
        </tr>
      </table>
    </td>
    <td width=\"159\"><img src=\"themes/$titletheme/images/footer_cs.jpg\" width=\"159\" height=\"278\"></td>
  </tr>
</table>";
}



function news($data)
{
global $titletheme;
echo "	<table border=\"1\" cellpadding=\"3\" cellspacing=\"0\" bgcolor=\"#18202B\" width=\"98%\" align=\"center\"><tr><td>
	<table border=\"0\" cellpadding=\"2\" cellspacing=\"0\" bgcolor=\"#727272\" width=\"100%\"><tr><td>
	<table border=\"0\" cellpadding=\"3\" cellspacing=\"0\" width=\"100%\"><tr>
        <td align=\"left\" background=\"themes/$titletheme/images/news_fd.gif\"><font color=#333333>&nbsp;<b>$data[titre]</b></font> 
        </td></tr></table></td></tr></table>
	<br>$data[image]<font class=\"texte\"><br>$data[texte] <br><br></font>
	<font class=\"content\"><b>"._NEWSPOSTBY." <a href=index.php?file=Members&op=detail&autor=$data[auteur]>$data[auteur]</a>  "._THE." $data[date] "._AT." $data[heure]</b>
	<br><a href=\"index.php?file=News&op=index_comment&news_id=$data[id]\">"._NEWSCOMMENT."</a> ($data[nb_comment]) $data[printpage] $data[friend]<br><br></font>
	</td></tr></table><br><br>";
}



function block_gauche($block)
{
global $titletheme;
echo "	<table width=\"159\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  <tr> 
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_hg.gif\" width=\"16\" height=\"6\"></td>
    <td width=\"127\" background=\"themes/$titletheme/images/menu_h_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"127\" height=\"6\"></td>
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_hd.gif\" width=\"16\" height=\"6\"></td>
  </tr>
  <tr> 
    <td width=\"16\" background=\"themes/$titletheme/images/menu_g_fd.gif\"></td>
    <td background=\"themes/$titletheme/images/menu_fd.gif\">
      <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"4\">
        <tr>
          <td><font color=\"#333333\"><b>$block[titre]</b></font></td>
        </tr>
      </table>
    </td>
    <td width=\"16\" background=\"themes/$titletheme/images/menu_d_fd.gif\">&nbsp;</td>
  </tr>
  <tr> 
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_bg.gif\" width=\"16\" height=\"6\"></td>
    <td background=\"themes/$titletheme/images/menu_b_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"127\" height=\"6\"></td>
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_bd.gif\" width=\"16\" height=\"6\"></td>
  </tr>
  <tr> 
    <td colspan=\"3\" background=\"themes/$titletheme/images/menu_fonds.gif\"> 
      <table width=\"159\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
        <tr> 
          <td width=\"16\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"16\" height=\"10\"></td>
          <td>
            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"4\">
              <tr> 
                <td><font class=\"content\" color=\"#363636\">$block[content]</font></td>
              </tr>
            </table>
          </td>
          <td width=\"16\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"16\" height=\"10\"></td>
        </tr>
      </table>
    </td>
  </tr>
</table>";
}


function block_droite($block)
{
global $titletheme;
echo "	<table width=\"159\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  <tr> 
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_hg.gif\" width=\"16\" height=\"6\"></td>
    <td width=\"127\" background=\"themes/$titletheme/images/menu_h_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"127\" height=\"6\"></td>
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_hd.gif\" width=\"16\" height=\"6\"></td>
  </tr>
  <tr> 
    <td width=\"16\" background=\"themes/$titletheme/images/menu_g_fd.gif\"></td>
    <td background=\"themes/$titletheme/images/menu_fd.gif\">
      <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"4\">
        <tr>
          <td><font color=\"#333333\"><b>$block[titre]</b></font></td>
        </tr>
      </table>
    </td>
    <td width=\"16\" background=\"themes/$titletheme/images/menu_d_fd.gif\">&nbsp;</td>
  </tr>
  <tr> 
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_bg.gif\" width=\"16\" height=\"6\"></td>
    <td background=\"themes/$titletheme/images/menu_b_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"127\" height=\"6\"></td>
    <td width=\"16\"><img src=\"themes/$titletheme/images/menu_bd.gif\" width=\"16\" height=\"6\"></td>
  </tr>
  <tr> 
    <td colspan=\"3\" background=\"themes/$titletheme/images/menu_fonds.gif\"> 
      <table width=\"159\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
        <tr> 
          <td width=\"16\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"16\" height=\"10\"></td>
          <td>
            <table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"4\">
              <tr> 
                <td><font class=\"content\" color=\"#363636\">$block[content]</font></td>
              </tr>
            </table>
          </td>
          <td width=\"16\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"16\" height=\"10\"></td>
        </tr>
      </table>
    </td>
  </tr>
</table>";
}


function block_centre($block)
{
	global $titletheme;
echo "<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  <tr>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_hg.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_h_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_hd.gif\" width=\"20\" height=\"20\"></td>
  </tr>
  <tr>
    <td width=\"20\" background=\"themes/$titletheme/images/center_g_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_fd.gif\">";
    
echo"<b>$block[titre]</b><br>$block[content]";
echo "</td>
    <td width=\"20\" background=\"themes/$titletheme/images/center_d_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
  </tr>
  <tr>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_bg.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_b_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_b_d.gif\" width=\"20\" height=\"20\"></td>
  </tr>
</table>";
}



function OpenTable() {
global $titletheme;
    echo "<table width=\"100%\" border=\"0\" cellspacing=\"0\" cellpadding=\"0\">
  <tr>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_hg.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_h_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_hd.gif\" width=\"20\" height=\"20\"></td>
  </tr>
  <tr>
    <td width=\"20\" background=\"themes/$titletheme/images/center_g_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_fd.gif\">";
}


function CloseTable() {
    global $titletheme;
	echo "</td>
    <td width=\"20\" background=\"themes/$titletheme/images/center_d_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
  </tr>
  <tr>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_bg.gif\" width=\"20\" height=\"20\"></td>
    <td background=\"themes/$titletheme/images/center_b_fd.gif\"><img src=\"themes/$titletheme/images/pixel.gif\" width=\"20\" height=\"20\"></td>
    <td width=\"20\"><img src=\"themes/$titletheme/images/center_b_d.gif\" width=\"20\" height=\"20\"></td>
  </tr>
</table>";
}


?>