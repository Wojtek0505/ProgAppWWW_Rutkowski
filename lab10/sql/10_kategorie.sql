CREATE TABLE IF NOT EXISTS `kategorie` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `matka` INT UNSIGNED DEFAULT NULL,
    `nazwa` VARCHAR(100) NOT NULL,

    PRIMARY KEY (`id`),

    CONSTRAINT `fk_kategorie_matka`
        FOREIGN KEY (`matka`)
        REFERENCES `kategorie` (`id`)
        ON DELETE RESTRICT
        ON UPDATE RESTRICT

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;