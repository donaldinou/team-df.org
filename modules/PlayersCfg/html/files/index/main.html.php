  <?php 
  $users = $controller->getUsers(); 
  $usersColl = $users->getCollection();
  $pagedResults = new Paginated($usersColl, 20, $controller->getSubmitVar('page', 'Paginated', 'GET')); 
  $pagedResults->setLayout(new NukedLayout()); 
  ?>
  <div class="dfContainer">
    <?php echo $pagedResults->fetchPagedNavigation('file=PlayersCfg', 'op=main'); ?>
    <br /><br />
    <table class="dfTable">
      <thead>
        <tr>
          <th>&#x20;</th>
          <th>Pseudo</th>
          <th>Team</th>
          <th>Jeu</th>
        </tr>
      </thead>
      <tbody>
        <?php while($element = $pagedResults->fetchPagedRow()) :  ?>
        <tr class="">
          <td><img title="<?php echo getImgName($element->getCountry()); ?>" alt="<?php echo getImgName($element->getCountry()); ?>" src="images/flags/<?php echo $element->getCountry(); ?>" class="flagImg" /></td>
          <td><a href="index.php?file=<?php echo MOD_NAME ?>&amp;op=view&amp;PlayersCfg[player]=<?php echo $element->getId(); ?>"><?php echo $element->getPseudo(); ?></a></td>
          <td><?php echo $element->getTeam(); ?></td>
          <td><?php echo $element->getGameId(); ?></td>
        </tr>
        <?php endwhile; ?>
      </body>
    </table>
    <br /><br />
    <?php echo $pagedResults->fetchPagedNavigation('file=PlayersCfg', 'op=main'); ?>
  </div>