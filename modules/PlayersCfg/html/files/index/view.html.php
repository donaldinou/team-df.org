  <?php 
  $subMenus = $controller->getPcfgSubMenus();
  $subMenusColl = $subMenus->getCollection();
  $subMenusCapacity = $subMenus->capacity();
  $commands = $controller->getPcfgCommands();
  $commandsColl = $commands->getCollection();
  $datas = $controller->getDatas();
  $player = $datas['player'];
  $playerCommands = $datas['player_commands'];
  $previousElementIdMenu = 0;
  $nextElementIdMenu = 0;
  ?>
  <?php $controller->displayPcfgMenu(); ?>
  <div id="pcfgMenusContainer" class="dfContainer">
    <div id="upload_playercfg_container" class="hide">
      <form method="post" class="form" id="frm_upload_config" target="_self" enctype="multipart/form-data" action="index.php?file=PlayersCfg&amp;op=upload" name="frm_upload_config">
        <input type="hidden" maxlength="32" id="PlayersCfg['id']" name="PlayersCfg['id']" value="<?php echo $player->getId(); ?>" readonly="readonly" size="0" class="hide" />
        <span>Fichier config.cg: <input id="PlayersCfg['config']" class="input_file" name="PlayersCfg['config']" type="file" /></span><br>
        <span>Fichier userconfig.cfg: <input id="PlayersCfg['userconfig']" class="input_file" name="PlayersCfg['userconfig']" type="file" /></span><br>
        <span>Fichier de menu.cfg: <input id="PlayersCfg['menu']" class="input_file" name="PlayersCfg['menu']" type="file" /></span><br>
        <span>Fichier complementaire.cfg: <input id="PlayersCfg['other']" class="input_file" name="PlayersCfg['other']" type="file" /></span><br>
        <br>
        <input type="submit" name="btn_submit" value="<?php echo _SEND; ?>" class="button" onclick="javascript:msgBox('text', 'CONFIRM');" />
        <input type="reset" name="btn_back" value="<?php echo _CANCEL; ?>" class="button" onclick="javascript:hideShow('upload_playercfg_container');" />
      </form>    
    </div>
    <form method="post" class="form" id="frm_submit_config" target="_self" enctype="text/plain" action="add" name="frm_submit_config">
      <div id="pcfgSubmenuContainer" class="">
      <?php foreach ( $subMenusColl as $kele => $element ) : ?>
        <?php if (!empty($subMenusColl[$kele+1])) : $nextElementIdMenu = $subMenusColl[$kele+1]->getIdMenu(); endif; ?>
        <?php if ($previousElementIdMenu != $element->getIdMenu() || empty($previousElementIdMenu)) : ?>
          <div id="menu<?php echo $element->getIdMenu();?>Container" class="hide">
        <?php endif; ?>
            <fieldset class="" id="submenu<?php echo $element->getId();?>Container">
              <legend><?php echo $element->getLabel(); ?></legend>
              <?php foreach ( $playerCommands as $kobj => $object ) : ?>
                <?php if ($object->getIdSubmenu() ==  $element->getId()) : ?>
                  <span title="<?php echo $object->getDescription(); ?>"><?php echo $object->getLabel(); ?> : </span><span><?php echo $object->getValue(); ?></span><br />
                <?php else : continue; endif; ?>
              <?php endforeach; ?>
            </fieldset>
        <?php if ($nextElementIdMenu != $element->getIdMenu() || empty($nextElementIdMenu)) : ?>
          </div>
        <?php endif; ?>
        <?php 
        $previousElementIdMenu = $element->getIdMenu(); 
        ?>
      <?php endforeach; ?>
      </div>
      <input type="submit" name="btn_submit" value="<?php echo _SEND; ?>" class="button" />
      <span><a href="<?php echo History::back(); ?>" name="btn_back" class="button" ><?php echo _BACK; ?></a></span>
    </form>
  </div>
  <script type="text/javascript">
    var pcfgTabs = new ddajaxtabs("pcfgMenuTabs", "pcfgMenusContainer")
    pcfgTabs.setpersist(true)
    pcfgTabs.setselectedClassTarget("link") //"link" or "linkparent"
    pcfgTabs.init()
  </script>
  <noscript>
  <!-- alternatice to script -->
  </noscript>