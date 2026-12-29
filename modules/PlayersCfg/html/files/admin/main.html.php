  <?php 
  $users = $controller->getUsers(); 
  $usersColl = $users->getCollection();
  $games = $controller->getGames(); 
  $gamesColl = $games->getCollection();
  $pagedResults = new Paginated($usersColl, 20, $controller->getSubmitVar('page', 'Paginated', 'GET')); 
  $pagedResults->setLayout(new NukedLayout()); 
  ?>
  <div class="dfContainer">
    <?php echo $pagedResults->fetchPagedNavigation('file=PlayersCfg', 'page=admin', 'op=main'); ?>
    <br /><br />
    <table class="dfTable">
      <thead>
        <tr>
          <th>&#x20;</th>
          <th>Pseudo</th>
          <th>Team</th>
          <th>Jeu</th>
          <th>edit</th>
          <th>delete</th>
        </tr>
      </thead>
      <tbody>
        <?php while($element = $pagedResults->fetchPagedRow()) :  ?>
        <tr class="">
          <td><img title="<?php echo getImgName($element->getCountry()); ?>" alt="<?php echo getImgName($element->getCountry()); ?>" src="images/flags/<?php echo $element->getCountry(); ?>" class="flagImg" /></td>
          <td><a href="index.php?file=<?php echo MOD_NAME ?>&amp;op=view&amp;PlayersCfg[player]=<?php echo $element->getId(); ?>"><?php echo $element->getPseudo(); ?></a></td>
          <td>
            <?php $teams = $element->getTeams(); $team = $teams->firstElement(); echo $team->getTitre(); ?>
          </td>
          <td><?php $game = $element->getGame(); echo $game->getName(); ?></td>
          <td>
            <a href="index.php?file=<?php echo MOD_NAME ?>&amp;page=admin&amp;op=edit&amp;PlayersCfg[player]=<?php echo $element->getId(); ?>">
              <img src="" alt="<?php echo _EDIT; ?>" title="<?php echo _EDIT; ?>" name="imgEdit" class="image" height="10" width="10">
            </a>
          </td>
          <td>
            <form action="index.php?file=<?php echo MOD_NAME ?>&page=admin&op=delete" name="frm_delete_cfg" id="frm_delete_cfg" class="form" method="post"  target="_self" >
              <input type="hidden" id="PlayersCfg[player]" name="PlayersCfg[player]" value="<?php echo $element->getId(); ?>" readonly="readonly" size="0" class="hide">
              <input type="image" id="PlayersCfg[submit]" name="PlayersCfg[submit]" value="<?php echo _DELETE; ?>" src="x" class="image">
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </body>
    </table>
    <br /><br />
    <?php echo $pagedResults->fetchPagedNavigation('file=PlayersCfg', 'op=main'); ?>
  </div>