ALTER TABLE `users` DROP `provider`, DROP `provider_id`;
ALTER TABLE `users` ADD `helpful` BOOLEAN NULL AFTER `country_id`;
