CREATE TABLE IF NOT EXISTS games (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(160) NOT NULL,
    normalized_title VARCHAR(160) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
    image VARCHAR(255) NULL,
    platform VARCHAR(80) NOT NULL,
    genre VARCHAR(80) NOT NULL,
    release_year SMALLINT UNSIGNED NOT NULL,
    status ENUM('Wishlist', 'In bezit', 'Speelt nu', 'Uitgespeeld') NOT NULL,
    rating DECIMAL(3, 1) NOT NULL,
    description VARCHAR(500) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY games_title_year_unique (normalized_title, release_year),
    CONSTRAINT games_release_year_check CHECK (release_year BETWEEN 1950 AND 2100),
    CONSTRAINT games_rating_check CHECK (rating BETWEEN 1 AND 10)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS app_meta (
    `key` VARCHAR(64) NOT NULL,
    `value` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO games
    (title, normalized_title, platform, genre, release_year, status, rating, description)
VALUES
    ('Red Dead Redemption 2', 'red dead redemption 2', 'PlayStation', 'Avontuur', 2018, 'Uitgespeeld', 9.4, 'Een epische reis door het Wilde Westen.'),
    ('God of War', 'god of war', 'PlayStation', 'Actie', 2018, 'Uitgespeeld', 9.6, 'Een avontuurlijke reis door de Noorse mythologie.'),
    ('Minecraft', 'minecraft', 'PC', 'Sandbox', 2011, 'Speelt nu', 9.1, 'Bouw, ontdek en maak je eigen wereld.'),
    ('Grand Theft Auto VI', 'grand theft auto vi', 'PlayStation 5', 'Actie', 2026, 'Wishlist', 9.7, 'Een nieuw avontuur in Vice City.'),
    ('The Witcher 3', 'the witcher 3', 'PC', 'RPG', 2015, 'Uitgespeeld', 9.4, 'Een uitgestrekte fantasywereld vol verhalen.'),
    ('Elden Ring', 'elden ring', 'PlayStation 5', 'RPG', 2022, 'In bezit', 9.5, 'Verken de mysterieuze Lands Between.'),
    ('Hollow Knight: Silksong', 'hollow knight: silksong', 'Nintendo Switch', 'Platformer', 2025, 'Wishlist', 9.2, 'Een sfeervol avontuur door een nieuwe wereld.'),
    ('Stardew Valley', 'stardew valley', 'PC', 'Simulatie', 2016, 'In bezit', 9.3, 'Begin een nieuw leven op je eigen boerderij.'),
    ('Ghost of Yōtei', 'ghost of yōtei', 'PlayStation 5', 'Avontuur', 2025, 'Wishlist', 9.0, 'Een filmisch avontuur in het noorden van Japan.');

INSERT INTO app_meta (`key`, `value`)
VALUES ('catalog_seeded', '1')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);
