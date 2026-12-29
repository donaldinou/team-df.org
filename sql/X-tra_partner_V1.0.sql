-- phpMyAdmin SQL Dump
-- version 2.8.1
-- http://www.phpmyadmin.net
-- 
-- Serveur: localhost
-- Généré le : Samedi 02 Septembre 2006 à 20:49
-- Version du serveur: 5.0.22
-- Version de PHP: 5.1.4
-- 
-- Base de données: `nuked_klan_176`
-- 

-- --------------------------------------------------------

-- 
-- Structure de la table `nuked_xtra_partner`
-- 

CREATE TABLE `nuked_xtra_partner` (
  `id` int(11) NOT NULL auto_increment,
  `date` varchar(12) NOT NULL,
  `nom` text NOT NULL,
  `categorie` text NOT NULL,
  `code` text NOT NULL,
  `affichage` int(11) NOT NULL,
  `pseudo` text NOT NULL,
  `proposition` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

-- 
-- Contenu de la table `nuked_xtra_partner`
-- 

INSERT INTO `nuked_xtra_partner` VALUES (10, '', 'FrenchParadise.net', '0', '<a href="http://www.frenchparadise.net" target="_blank"><img src="http://www.frenchparadise.net/banniere/ban2.jpg" alt="FrenchParadise.net" border="0" width="88" height="31"/></a>', 0, '', '0');
INSERT INTO `nuked_xtra_partner` VALUES (11, '', 'Nuked-Klan.org', '0', '<a href="http://www.nuked-klan.org" target="_blank"><img src="http://nk.gamez.solexine.fr/images/ban.gif" alt="Nuked-Klan.org" border="0" width="88" height="31"/></a>', 0, '', '0');
INSERT INTO `nuked_xtra_partner` VALUES (7, '', 'NK-dev.com', '0', '<a href="http://www.nk-dev.com" onclick="window.open(this.href); return false;"><img src="http://www.nk-dev.com/miniban.gif" style="border:0px" alt="http://www.nk-dev.com" title="Codeurs à votre service" /></a>', 0, '', '0');

-- --------------------------------------------------------

-- 
-- Structure de la table `nuked_xtra_partner_config`
-- 

CREATE TABLE `nuked_xtra_partner_config` (
  `id` int(10) NOT NULL auto_increment,
  `name` text NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=23 ;

-- 
-- Contenu de la table `nuked_xtra_partner_config`
-- 

INSERT INTO `nuked_xtra_partner_config` VALUES (1, 'alea', 'on');
INSERT INTO `nuked_xtra_partner_config` VALUES (2, 'mail', 'on');
INSERT INTO `nuked_xtra_partner_config` VALUES (3, 'defil_cote', '3');
INSERT INTO `nuked_xtra_partner_config` VALUES (4, 'defil_centre', '0');
INSERT INTO `nuked_xtra_partner_config` VALUES (5, 'image_cote', '5');
INSERT INTO `nuked_xtra_partner_config` VALUES (6, 'image_centre', '5');
INSERT INTO `nuked_xtra_partner_config` VALUES (7, 'hauteur', '50');
INSERT INTO `nuked_xtra_partner_config` VALUES (8, 'vitesse', '1');
INSERT INTO `nuked_xtra_partner_config` VALUES (9, 'navigateur', '1');
INSERT INTO `nuked_xtra_partner_config` VALUES (10, 'codepartner', '1');
INSERT INTO `nuked_xtra_partner_config` VALUES (11, 'timer', '15');
INSERT INTO `nuked_xtra_partner_config` VALUES (12, 'bwidth', '465');
INSERT INTO `nuked_xtra_partner_config` VALUES (13, 'bheigth', '80');
INSERT INTO `nuked_xtra_partner_config` VALUES (14, 'swidth', '125');
INSERT INTO `nuked_xtra_partner_config` VALUES (15, 'sheigth', '605');
INSERT INTO `nuked_xtra_partner_config` VALUES (16, 'averti', '');
INSERT INTO `nuked_xtra_partner_config` VALUES (17, 'rotate', '1');
INSERT INTO `nuked_xtra_partner_config` VALUES (18, 'version', '1.0B9c');
INSERT INTO `nuked_xtra_partner_config` VALUES (19, 'swidth', '125');
INSERT INTO `nuked_xtra_partner_config` VALUES (20, 'version', '1.0B9c');
INSERT INTO `nuked_xtra_partner_config` VALUES (21, 'swidth', '125');
INSERT INTO `nuked_xtra_partner_config` VALUES (22, 'version', '1.0');
