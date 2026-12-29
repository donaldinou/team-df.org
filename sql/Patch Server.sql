ALTER TABLE nuked_serveur 	ADD `name` VARCHAR( 64 ) NULL AFTER `sid`,
							              ADD `type` VARCHAR( 32 ) NULL,
							              ADD `maxplayers` INT( 8 ) NOT NULL DEFAULT 0,
							              ADD `img` VARCHAR( 64 ) NULL,
							              ADD `description` TEXT NULL,
							              ADD `isalternate` ENUM( 'true', 'false' ) NOT NULL DEFAULT 'false';
							
INSERT INTO nuked_config (`name`, `value`) VALUES 	('server_name', ''), ('server_type', ''),
                                                    ('server_maxplayers', 0), ('server_img', ''),
													                          ('server_desc', ''), ('server_isalternate', 'false');
