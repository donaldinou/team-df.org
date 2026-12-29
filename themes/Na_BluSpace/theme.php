<?php 

/*
*************************************************
** Theme nk-arts - Nuked-KlaN b1.7
** Na_BluSpace 
**
** Design par Gigoss & Code par -[sniper]-
** 
** http://www.nk-arts.org
** http://www.nuked-klan.org
*************************************************
*/

function top()
{
 global $nuked, $op, $file, $user, $page, $language;
 include("config.php");
 
 if(!$user)
 {
  $log_img = "login";
  $header_haut = "themes/Na_BluSpace/images/header/header_haut.swf";
 }
 
 else
 {
  $log_img = "acount";
  $header_haut = "";
 }
 
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="fr">
<html>

<head>
<meta name="keywords" lang="fr" content="<?php echo $nuked['keyword']; ?>">
<meta name="Description" content="<?php echo $nuked['description']; ?>">
	<title>
<?php echo $nuked['name'] . " :: " . $nuked['slogan'] . " ::"; ?>
	</title>
<meta http-equiv="content-style-type" content="text/css">
<link title="style" type="text/css" rel="stylesheet" href="themes/Na_BluSpace/style.css" />
<link rel="shortcut icon"  type="image/x-icon" href="themes/Na_BluSpace/images/favicon.png" />
<link rel="icon"  type="image/x-icon" href="themes/Na_BluSpace/images/favicon.png" />
<script type="text/javascript" src="themes/Na_BluSpace/js/flash.js"></script>

</head>

<body>

<table style="width:100%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:100%;" align="center">
  
<table style="width:1000px;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:24px; background-image:url(themes/Na_BluSpace/images/bords/bord_g.png);">
  </td>
  <td style="width:951px;" valign="top">
  
<table style="width:951px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:72px;">
  <td style="width:676px; background-image:url(themes/Na_BluSpace/images/header/header_haut.png);" align="right" valign="top">
  
 <script type="text/javascript">
			show_flash('276', '60', '<?php echo $header_haut; ?>', '#FFFFFF', '');
  </script>
  
  </td>
  <td style="width:275px; background-image:url(themes/Na_BluSpace/images/header/<?php echo $log_img; ?>.png);" valign="top">
  
   <?php include("block/login.php"); ?>
  
  </td>
 </tr>
 <tr style="height:142px;">
  <td style="width:951px;" colspan="2">
  <script type="text/javascript">
			show_flash('951', '142', 'themes/Na_BluSpace/images/header/header.swf', '#FFFFFF', '<?php echo "header=" . flash($nuked['slogan']); ?>');
  </script>
  </td>
 </tr>
 <tr style="height:40px;">
  <td style="width:951px; background-image:url(themes/Na_BluSpace/images/news/flash_news.png);" colspan="2" valign="top">
  
   <?php include("block/flash_news.php"); ?>
  
  </td>
 </tr>
 <tr style="height:157px;">
  <td style="width:951px;" colspan="2">

<table style="width:951px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:157px;">
  <td style="width:366px; background-image:url(themes/Na_BluSpace/images/block/last_wars.png);" valign="top">
  
  <?php include("block/last_wars.php"); ?>
  
  </td>
  <td style="width:220px; background-image:url(themes/Na_BluSpace/images/block/menu.png);" valign="top">
  
  <?php include("block/menu.php"); ?>
  
  </td>
  <td style="width:365px; background-image:url(themes/Na_BluSpace/images/block/infos.png);" valign="top">
  
   <?php include("block/infos.php"); ?>
  
  </td>
 </tr>
</table>
  
  </td>
 </tr>
 <tr style="height:10px;">
  <td style="width:951px; background-color:#FFFFFF;" colspan="2">
  </td>
 </tr>
 <tr>
  <td style="width:951px; background-color:#FFFFFF;" colspan="2">
  
<table style="width:951px;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:181px; background-image:url(themes/Na_BluSpace/images/block/contenu_g.png);" valign="top">
    <?php echo get_blok('gauche'); ?>
  </td>
  <td style="width:4px;">
  </td> 
  <td style="width:581px; background-image:url(themes/Na_BluSpace/images/block/contenu_c.png);" valign="top">
  
<?php
//include des news
 if ($op == "index" && $file != "Admin" && $page != "admin")
 {
  echo get_blok('centre');
 }
}

function footer()
{
//include des modules
 global $nuked, $op, $file, $page;

 if ($op == "index" && $file != "Admin" && $page != "admin")
 {
  echo "<br />" . get_blok('bas');
 }
?>

  </td>
  <td style="width:4px;">
  </td>
  <td style="width:181px; background-image:url(themes/Na_BluSpace/images/block/contenu_d.png);" valign="top">
   <?php echo get_blok('droite'); ?>
  </td>
 </tr>
</table>

  </td>
 </tr>
 <tr style="height:41px;">
  <td style="width:951;" colspan="2">
  
   <script type="text/javascript">
			show_flash('951', '41', 'themes/Na_BluSpace/images/footer/footer.swf', '#FFFFFF', '<?php echo "footer=" . flash($nuked['slogan']); ?>');
  </script>
  
  </td>
 </tr>
</table>
  
  </td>
  <td style="width:25px; background-image:url(themes/Na_BluSpace/images/bords/bord_d.png);">
  </td>
 </tr>
</table>

  </td>
 </tr>
</table>
</body>

</html>

<?php
exit();
}

function news($data) 
{
 global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked;

$posted = "Par&nbsp;<a href=\"index.php?file=Members&amp;op=detail&amp;autor=" . urlencode($data['auteur']) . "\">" . $data['auteur'] . "</a>";
	
if ($data['nb_comment'] > 1) $pluriel = "s";
else $pluriel = "";
	
$comment = "<a href=\"index.php?file=News&amp;op=index_comment&amp;news_id=" . $data['id'] . "\">" . $data['nb_comment'] . "&nbsp;Commentaire" . $pluriel . "</a>";	
	
?>

<table style="width:581px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:581px; background-image:url(themes/Na_BluSpace/images/news/titre_n.png);" align="center">
   <b><?php echo $data['titre']; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:581px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;" align="left">
   <?php echo $data['image'] . $data['texte']; ?>
  </td>
 </tr>
</table>
<br />

<table style="width:581px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:21px;">
  <td style="width:336px;">   
  </td>
  <td class="autcom"style="width:230px; background-image:url(themes/Na_BluSpace/images/news/infos.png);" align="center">
   <?php echo $posted; ?>&nbsp;|&nbsp;<?php echo $comment; ?>   
  </td>
  <td style="width:15px;">   
  </td>
 </tr>
</table>

  </td>
 </tr>
</table>

<?php
}

function block_centre($block)
{
 global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked;
	
?>

<table style="width:581px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:581px; background-image:url(themes/Na_BluSpace/images/block/titre_h.png);" align="center">
   <b><?php echo $block['titre']; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:581px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;" align="left">
   <?php echo $block['content']; ?>
  </td>
 </tr>
</table>
<br />

  </td>
 </tr>
</table>

<?php
}

function block_bas($block)
{
 global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked;
	
?>

<table style="width:581px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:581px; background-image:url(themes/Na_BluSpace/images/block/titre_b.png);" align="center">
   <b><?php echo $block['titre']; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:581px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;" align="left">
   <?php echo $block['content']; ?>
  </td>
 </tr>
</table>
<br />

  </td>
 </tr>
</table>

<?php
}

function block_gauche($block) 
{
 global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked;
	
?>

<table style="width:181px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:181px; background-image:url(themes/Na_BluSpace/images/block/titre_g.png);" align="center">
   <b><?php echo $block['titre']; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:181px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;" align="left">
   <?php echo $block['content']; ?>
  </td>
 </tr>
</table>
<br />

  </td>
 </tr>
</table>

<?php
}

function block_droite($block) 
{
 global $bgcolor1, $bgcolor2, $bgcolor3, $bgcolor4, $nuked;
	
?>

<table style="width:181px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:181px; background-image:url(themes/Na_BluSpace/images/block/titre_d.png);" align="center">
   <b><?php echo $block['titre']; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:181px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;" align="left">
   <?php echo $block['content']; ?>
  </td>
 </tr>
</table>
<br />

  </td>
 </tr>
</table>

<?php
}

function opentable()
{
global $nuked, $file, $page;
?>

<table style="width:581px;" border="0" cellpadding="0" cellspacing="0">
 <tr style="height:30px;">
  <td style="width:581px; background-image:url(themes/Na_BluSpace/images/block/titre_m.png);" align="center">
   <b><?php echo $file; ?></b>
  </td>
 </tr>
 <tr>
  <td style="width:581px;" align="center">
  
<br />
<table style="width:95%;" border="0" cellpadding="0" cellspacing="0">
 <tr>
  <td style="width:95%;">
        
<?php
}

function closetable()
{
?>
    
  </td>
 </tr>
</table>
<br />

  </td>
 </tr>
</table>

<?php
}

function flash($str)
{
    $a = "ÀÁÂÃÄÅàáâãäåÒÓÔÕÖØòóôõöøÈÉÊËèéêëÇçÌÍÎÏìíîïÙÚÛÜùúûüÿÑñ";
    $b = "AAAAAAaaaaaaOOOOOOooooooEEEEeeeeCcIIIIiiiiUUUUuuuuyNn";
    $str = @html_entity_decode($str);
    $str = strtr($str, $a, $b);
    return($str);
}
?>