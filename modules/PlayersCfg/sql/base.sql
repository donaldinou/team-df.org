 CREATE TABLE `dft`.`dft_pcfg_menu` (
`id` INT NOT NULL AUTO_INCREMENT COMMENT 'L''identifiant de la table menu',
`label` VARCHAR( 32 ) NOT NULL COMMENT 'Le label du menu',
`description` TEXT NULL COMMENT 'La description du menu',
`order` INT NOT NULL COMMENT 'L''ordre dans lequel le sous-menu doit être affiché',
PRIMARY KEY ( `id` ) ,
UNIQUE (
`label`
)
) ENGINE = MYISAM COMMENT = 'Table de menus type onglet pour le module PlayersCfg' 

 CREATE TABLE `dft`.`dft_pcfg_submenu` (
`id` INT NOT NULL AUTO_INCREMENT COMMENT 'L''identifiant de la table submenu',
`label` VARCHAR( 32 ) NOT NULL COMMENT 'Le label du sous-menu',
`description` TEXT NULL COMMENT 'La description du sous-menu',
`order` INT NOT NULL COMMENT 'L''ordre dans lequel le sous-menu doit être affiché',
`id_menu` INT NOT NULL COMMENT 'L''identifiant du menu associé',
PRIMARY KEY ( `id` ) ,
INDEX ( `id_menu` ) ,
UNIQUE (
`label`
)
) ENGINE = MYISAM COMMENT = 'Table de sous-menus pour le module PlayersCfg' 

 CREATE TABLE `dft`.`dft_pcfg_command` (
`id` INT NOT NULL AUTO_INCREMENT COMMENT 'L''identifiant de la table command',
`label` VARCHAR( 32 ) NOT NULL COMMENT 'Le label de la commande',
`value` VARCHAR( 32 ) NOT NULL COMMENT 'La valeur par défaut de la commande',
`description` TEXT NOT NULL COMMENT 'La description de la commande',
`order` INT NOT NULL COMMENT 'L''ordre dans lequelle la commande doit apparaître',
`id_submenu` INT NOT NULL COMMENT 'L''identifiant du sous-menu associé',
PRIMARY KEY ( `id` ) ,
INDEX ( `id_submenu` ) ,
UNIQUE (
`label`
)
) ENGINE = MYISAM COMMENT = 'Table de commandes pour le module PlayersCfg' 

 CREATE TABLE `dft`.`dft_pcfg_commandplayers` (
`id_player` VARCHAR( 64 ) NOT NULL COMMENT 'L''identifiant du joueur',
`id_command` INT NOT NULL COMMENT 'Une commande associé au joueur',
`value` VARCHAR( 32 ) NOT NULL COMMENT 'La valeur de cette commande',
PRIMARY KEY ( `id_player` , `id_command` )
) ENGINE = MYISAM COMMENT = 'Table de commandes pour les joueurs pour le module PlayersCfg' 

INSERT INTO `dft`.`dft_pcfg_menu` (
`id` ,
`label` ,
`description` ,
`order`
)
VALUES (
1 , 'Console', 'Commandes pour modifier l''apparence de la console', '1'
), (
2 , 'Multi-joueurs', 'Commandes pour modifier les options de counter-strike', '2'
), (
3 , 'Clavier', 'Commandes pour modifier les touches de déplacements ou autres (radios etc...)', '3'
), (
4 , 'Souris', 'Commandes pour modifier la façon d''utiliser la souris', '4'
), (
5 , 'Audio', 'Commandes pour modifier les paramètres audio', '5'
), (
6 , 'Video', 'Commandes pour modifier les paramètres vidéos', '6'
), (
7 , 'Voix', 'Commandes pour modifier les prises de sons en entrée.', '7'
), (
8 , 'Contenus', 'Commandes pour bloquer certains contenus aux jeunes joueurs', '8'
), (
9 , 'Spéciales', 'Commandes spéciales', '9'
), (
10 , 'Alias', 'Les commandes alias', '10'
), (
11 , 'Autres', 'Les autres commandes', '11'
);

INSERT INTO `dft`.`dft_pcfg_submenu` (`id`, `label`, `description`, `order`, `id_menu`) VALUES
(1, 'Console utilisateur', 'sous menu console avec des données modifiable par l''utilisateur', 1, 1),
(2, 'Console jeu', 'sous menu console avec des données non directement modifiable par le joueur', 2, 1),
(3, 'Multi - Options classique', 'Les options classique pour le multijoueur', 1, 2),
(4, 'Multi - Options avancées', 'Les options avancées du multijoueur', 2, 2),
(5, 'FPS et Touchabilité', 'Les options paramètres pour "mieux toucher"', 3, 2),
(6, 'Déplacements', 'Les touches pour se déplacer', 1, 3),
(7, 'Communications', 'Les touches pour communiquer par radios', 2, 3),
(8, 'Menu', 'Les touches pour afficher les menus', 3, 3),
(9, 'Combat', 'Les touches en combat', 4, 3),
(10, 'Divers', 'Divers...', 5, 3),
(11, 'Messages', 'Les paramètres pour afficher les messages à l''écran', 4, 2),
(12, 'Souris - Options Utilisateur', 'Les options pour modifier les paramètres de la souris par l''utilisateur', 1, 4),
(13, 'Souris - Options de jeu', 'Les options pour modifier les paramètres de la souris non modifiable directement par le joueur', 2, 4),
(14, 'Paramètres audio', 'Les paramètres audio modifiable par l''utilisateur', 1, 5),
(15, 'Voix en jeu', 'Les paramètres voix en jeu', 2, 7),
(16, 'Sprites et sons', 'Les paramètres graphique rattaché au son.', 2, 5),
(17, 'Paramètres vidéo', 'Les paramètres vidéo modifiable par l''utilisateur', 1, 6),
(18, 'Options graphiques', 'Les options graphique avancée', 2, 6),
(19, 'Paramètres Open GL', 'Les propriétés openGL sur le jeu', 3, 6),
(20, 'Paramètres Voix', 'Les paramètres voix modifiable par l''utilisateur', 1, 7),
(21, 'Options de contenu', 'Les options de contenu pour les plus jeunes', 1, 8),
(22, 'Commandes spéciales utilisateur', 'Les commandes spéciales modifiable par l''utilisateur', 1, 9),
(23, 'Commandes spéciales du jeu', 'Les commandes spéciales non modifiable par l''utilisateur', 2, 9),
(24, 'Commandes clients', 'Les commandes cl', 3, 9),
(25, 'Commandes spectateur', 'Les commandes en spectateur', 4, 9),
(26, 'Achats', 'Les commandes d''achats', 4, 2),
(27, 'Alias armes', 'Les alias pour les achats d''armes', 1, 10),
(28, 'Alias Achats', 'Les alias pour les achats', 2, 10),
(29, 'Alias Demo', 'Les alias pour l''enregistrement des demos', 3, 10),
(30, 'Autres commandes', 'Les autres commandes inclassable', 1, 11),
(31, 'Anti-cheats', 'Les commandes à ne pas modifier (anti-cheat)', 2, 11);

INSERT INTO `phoenixc-dft`.`dft_modules` (
`id` ,
`nom` ,
`niveau` ,
`admin`
)
VALUES (
NULL , 'PlayersCfg', '1', '9'
);


