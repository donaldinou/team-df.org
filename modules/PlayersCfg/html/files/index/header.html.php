<?php
  echo include_css(
          array (
                  0	=>	'module_playerscfg',
								  1	=>	'dfstyle.'.LIBDF_COLOR_THEME,
								)
					);
							
  echo include_js(
					array (
									0	=>	'jquery-1.3.2.min',
									1	=>	'ajaxtabs',
									2 =>  'dflibscripts',
								)
					);
							
	//echo include_favicon('favicon', 'png');
?>

<div class="middleContainer">
  <div>
    <h3 class="dfH3"><?php echo $controller->getTitle(); ?></h3>
  </div>