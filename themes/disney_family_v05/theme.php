<?php

function top()
{

include ('config/config.php');

global $nuked, $op, $file, $page, $user;

$css_file = dirname(__FILE__).'/css/css_'.$current_color.'.css';
$css_link = '';
if (file_exists($css_file) && is_file($css_file))
{
	$css_link = '<link href="themes/'.$titretheme.'/css/css_'.$current_color.'.css" rel="stylesheet" type="text/css" />';
}

if($file == 'Forum' || $file == 'Tournament' || ($file == 'Fiche' && $op =='rankstats')) {
echo" 
<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\">
<head>
<meta http-equiv=\"content-type\" content=\"text/html; charset=iso-8859-1\" />
<meta http-equiv=\"content-style-type\" content=\"text/css\" />
<meta name=\"keywords\" content=\"" . $nuked['keyword'] . "\" />
<meta name=\"Description\" content=\"" . $nuked['description'] . "\" />
<title>:: $nuked[name] :: $nuked[slogan] - </title>
<link href=\"themes/$titretheme/style.css\" rel=\"stylesheet\" type=\"text/css\" />
$css_link
<script type=\"text/javascript\" src=\"themes/$titretheme/flash.js\"></script>
</head>
<body>
"; 
?>
<table width="1001" height="35" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/haut.jpg">
  <tr>
    <td width="529" align="center"><?php include ('blocks/block_user.php'); ?></td>
    <td width="107">&nbsp;</td>
    <td width="365"><strong>.:: <?php echo $titreteam; ?> ::.</strong></td>
  </tr>
</table>
<table width="1001" height="124" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>
	<?php 
	if ($methode_flash == 0)
	{
	?>
	<img src="themes/<?php echo $titretheme; ?>/images/header.png" alt="Header" />
	<?php
	}
	else if ($methode_flash == 1)
	{
	?>
	<script type="text/javascript">show_flash('1001', '124', 'themes/<?php echo $titretheme; ?>/flash/header.swf', '#FFFFFF', 'team=<?php echo $nuked['name'];?>&slogan=<?php echo $nuked['slogan']; ?>&description=<?php echo $description; ?>');</script>
	<?php
	}
	else if ($methode_flash == 2)
	{
	echo "<object classid=\"clsid:D27CDB6E-AE6D-11cf-96B8-444553540000\" codebase=\"http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0\" width=\"1001\" height=\"124\">
<param name=\"movie\" value=\"themes/$titretheme/flash/header.swf\">
<param name=\"quality\" value=\"high\">
<embed src=\"themes/$titretheme/flash/header.swf\" quality=\"high\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\" type=\"application/x-shockwave-flash\" width=\"1001\" height=\"124\"></embed></object>
	";
}
	else 
	{
	echo "<span style=\"text-align:center;\">Il y a un probl&#xE8;me d'affichage de l'&#xE9;l&#xE9;ment flash, v&#xE9;rifiez votre fichier config.php</span>";
	}
	?>
  </td>
  </tr>
</table>
<table width="1001" height="39" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/menu.jpg">
  <tr>
    <td width="148" height="31" align="center"><a href="<?php echo $lienmenu1; ?>" class="span"><?php echo $lienmenutitre1; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu2; ?>" class="span"><?php echo $lienmenutitre2; ?></a></td>
    <td width="140" align="center"><a href="<?php echo $lienmenu3; ?>" class="span"><?php echo $lienmenutitre3; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu4; ?>" class="span"><?php echo $lienmenutitre4; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu5; ?>" class="span"><?php echo $lienmenutitre5; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu6; ?>" class="span"><?php echo $lienmenutitre6; ?></a></td>
    <td width="145" align="center"><a href="<?php echo $lienmenu7; ?>" class="span"><?php echo $lienmenutitre7; ?></a></td>
  </tr>
</table>


	<?php 
	if ($affichage_blocks == 0)
	{
	}
	else if ($affichage_blocks == 1)
	{
	?>
    <table width="1001" height="89" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/blocks.jpg">
    <tr>
    <td height="27">&nbsp;</td>
    </tr>
    <tr>
    <td height="92">
	<table width="1001" height="92" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="253" valign="top"><?php include ('blocks/block_news.php'); ?></td>
        <td width="247" valign="top"><?php include ('blocks/block_forum.php'); ?></td>
        <td width="250" valign="top"><?php include ('blocks/block_dl.php'); ?></td>
        <td width="251" valign="top"><?php include ('blocks/block_membres.php'); ?></td>
      </tr>
    </table>
	</td>
    </tr>
    </table>
    <?php } ?>

<table width="1001" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/background-forum.jpg">
  <tr>
    <td width="100%" valign="top">
	<?php if ($op == "index" && $file != "Admin" && $file != "Forum" && $page != "admin") get_blok('centre'); 
	} 
	
	
	else {
echo" 
<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
<html xmlns=\"http://www.w3.org/1999/xhtml\">
<head>
<meta http-equiv=\"content-type\" content=\"text/html; charset=iso-8859-1\" />
<meta http-equiv=\"content-style-type\" content=\"text/css\" />
<meta name=\"keywords\" content=\"" . $nuked['keyword'] . "\" />
<meta name=\"Description\" content=\"" . $nuked['description'] . "\" />
<title>:: $nuked[name] :: $nuked[slogan] - </title>
<link href=\"themes/$titretheme/style.css\" rel=\"stylesheet\" type=\"text/css\" /> 
$css_link
<script type=\"text/javascript\" src=\"themes/$titretheme/flash.js\"></script>
</head>
<body>
"; 
?>
<table width="1001" height="35" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/haut.jpg">
  <tr>
    <td width="529" align="center"><?php include ('blocks/block_user.php'); ?></td>
    <td width="107">&nbsp;</td>
    <td width="365"><strong>.:: <?php echo $titreteam; ?> ::.</strong></td>
  </tr>
</table>
<table width="1001" height="124" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td>
	<?php 
	if ($methode_flash == 0)
	{
	?>
	<img src="themes/<?php echo $titretheme; ?>/images/header.png" alt="Header" />
	<?php
	}
	else if ($methode_flash == 1)
	{
	?>
	<script type="text/javascript">show_flash('1001', '124', 'themes/<?php echo $titretheme; ?>/flash/header.swf', '#FFFFFF', 'team=<?php echo $nuked['name'];?>&slogan=<?php echo $nuked['slogan']; ?>&description=<?php echo $description; ?>');</script>
	<?php
	}
	else if ($methode_flash == 2)
	{
	echo "<object classid=\"clsid:D27CDB6E-AE6D-11cf-96B8-444553540000\" codebase=\"http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=6,0,29,0\" width=\"1001\" height=\"124\">
<param name=\"movie\" value=\"themes/$titretheme/flash/header.swf\">
<param name=\"quality\" value=\"high\">
<embed src=\"themes/$titretheme/flash/header.swf\" quality=\"high\" pluginspage=\"http://www.macromedia.com/go/getflashplayer\" type=\"application/x-shockwave-flash\" width=\"1001\" height=\"124\"></embed></object>
	";
}
	else 
	{
	echo "<span style=\"text-align:center;\">Il y a un probl&#xE8;me d'affichage de l'&#xE9;l&#xE9;ment flash, v&#xE9;rifiez votre fichier config.php</span>";
	}
	?>
  </td>
  </tr>
</table>
<table width="1001" height="39" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/menu.jpg">
  <tr>
    <td width="148" height="31" align="center"><a href="<?php echo $lienmenu1; ?>" class="span"><?php echo $lienmenutitre1; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu2; ?>" class="span"><?php echo $lienmenutitre2; ?></a></td>
    <td width="140" align="center"><a href="<?php echo $lienmenu3; ?>" class="span"><?php echo $lienmenutitre3; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu4; ?>" class="span"><?php echo $lienmenutitre4; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu5; ?>" class="span"><?php echo $lienmenutitre5; ?></a></td>
    <td width="142" align="center"><a href="<?php echo $lienmenu6; ?>" class="span"><?php echo $lienmenutitre6; ?></a></td>
    <td width="145" align="center"><a href="<?php echo $lienmenu7; ?>" class="span"><?php echo $lienmenutitre7; ?></a></td>
  </tr>
</table>


	<?php 
	if ($affichage_blocks == 0)
	{
	}
	else if ($affichage_blocks == 1)
	{
	?>
    <table width="1001" height="89" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/blocks.jpg">
    <tr>
    <td height="27">&nbsp;</td>
    </tr>
    <tr>
    <td height="92">
	<table width="1001" height="92" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td width="253" valign="top"><?php include ('blocks/block_news.php'); ?></td>
        <td width="247" valign="top"><?php include ('blocks/block_forum.php'); ?></td>
        <td width="250" valign="top"><?php include ('blocks/block_dl.php'); ?></td>
        <td width="251" valign="top"><?php include ('blocks/block_membres.php'); ?></td>
      </tr>
    </table>
	</td>
    </tr>
    </table>
    <?php } ?>

<table width="1001" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/background.jpg">
  <tr>
   <td width="188" valign="top">
	<?php get_blok('gauche'); ?>
	</td>
    <td width="625" valign="top">
	<?php if ($op == "index" && $file != "Admin" && $page != "admin") get_blok('centre'); 
	} 
	
	}

	
	
function footer() 
{
include ('config/config.php');
global $nuked, $op, $file, $page;
    if ($op == "index" && $file != "Admin" && $file != "Forum" && $page != "admin")  get_blok('bas'); ?>

	</td>
	<?php if($file == 'Forum' || $file == 'Tournament' || ($file == 'Fiche' && $op =='rankstats')) 
	{
	} 
	else { ?>
	
	<td width="188" valign="top">
	<?php get_blok('droite'); ?>
	</td>
	<?php } ?>
	
  </tr>
</table>
<table width="1001" height="35" border="0" align="center" cellpadding="0" cellspacing="0" background="themes/<?php echo $titretheme; ?>/images/footer.jpg">
  <tr>
    <td width="188" align="center"></td>
    <td width="625" align="center" style="font-size:10px;color:#FFFFFF;"><strong><?php echo $nuked[footmessage]; ?></strong></td>
    <td width="188" align="center"></td>
  </tr>
</table>
</body>
</html>
<?php
exit;
} 





function news($data)
{
	include ('config/config.php');
?>
	<table width="625" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="38" background="themes/<?php echo $titretheme; ?>/images/centre_haut.jpg" align="center" style="font-variant:small-caps;font-size:12px;"><strong><?php echo "$data[titre]"; ?></strong></td>
      </tr>
      <tr>
        <td height="26" background="themes/<?php echo $titretheme ?>/images/centre_comm.jpg" style="padding-left:15px;">
		<?php echo "News ajout&#xE9;e par $data[auteur] le $data[date] | "; ?><?php echo "<a href=\"index.php?file=News&amp;op=index_comment&amp;news_id=$data[id]\">"; ?>
Afficher les commentaires (<?php echo "$data[nb_comment]"; ?>)</a>
		</td>
      </tr>
      <tr>
        <td background="themes/<?php echo $titretheme; ?>/images/centre_corps.jpg" class="contenu_news">
		<?php echo "$data[image] $data[texte]"; ?>
		</td>
      </tr>
      <tr>
        <td height="22" background="themes/<?php echo $titretheme; ?>/images/centre_bas.jpg">&nbsp;</td>
      </tr>
    </table>
		  
	  <?php
} 

function block_gauche($block) 
{
	include ('config/config.php');
?>
<table width="188" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="53" align="center" background="themes/<?php echo $titretheme; ?>/images/blockg_haut<?php echo '.'.$current_color; ?>.jpg" style="font-variant:small-caps;font-size:12px;"><strong><?php echo "$block[titre]"; ?></strong></td>
      </tr>
      <tr>
        <td class="contenu_colonnes"><?php echo "$block[content]"; ?></td>
      </tr>
    </table>
<?php
} 

function block_droite($block) 
{
	include ('config/config.php');
?>
<table width="188" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="53" align="center" background="themes/<?php echo $titretheme; ?>/images/blockd_haut<?php echo '.'.$current_color; ?>.jpg" style="font-variant:small-caps;font-size:12px;"><strong><?php echo "$block[titre]"; ?></strong></td>
      </tr>
      <tr>
       <td class="contenu_colonnes"><?php echo "$block[content]"; ?></td>
      </tr>
    </table>
<?php
} 

function block_centre($block) 
{
	include ('config/config.php');
?>
<table width="625" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="38" background="themes/<?php echo $titretheme; ?>/images/centre_haut.jpg" align="center" style="font-variant:small-caps;font-size:12px;"><strong><?php echo "$block[titre]"; ?></strong></td>
      </tr>
      <tr>
        <td background="themes/<?php echo $titretheme; ?>/images/centre_corps.jpg" class="contenu_news">
		<?php echo "$block[content]"; ?>
		</td>
      </tr>
      <tr>
        <td height="22" background="themes/<?php echo $titretheme; ?>/images/centre_bas.jpg">&nbsp;</td>
      </tr>
    </table>
	  <?php
}

function block_bas($block)
{
	include ('config/config.php');
?>
<table width="625" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="38" background="themes/<?php echo $titretheme; ?>/images/centre_haut.jpg" align="center" style="font-variant:small-caps;font-size:12px;"><strong><?php echo "$block[titre]"; ?></strong></td>
      </tr>
      <tr>
        <td background="themes/<?php echo $titretheme; ?>/images/centre_corps.jpg" class="contenu_news">
		<?php echo "$block[content]"; ?>
		</td>
      </tr>
      <tr>
        <td height="22" background="themes/<?php echo $titretheme ?>/images/centre_bas.jpg">&nbsp;</td>
      </tr>
    </table>
	  <?php
}

function opentable() 
{
global $file;

?>
<table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
        <td>

<?php
}

function closetable() 
{
?>
</td>
</tr>
</table>
<?php
} 
