<?php
declare(strict_types=1);

function normalize_game_title(string $title): string
{
    $title = preg_replace("/\s+/u", " ", trim($title));
    if ($title === null) {
        throw new RuntimeException("De gametitel bevat ongeldige tekst.");
    }
    return mb_strtolower($title, "UTF-8");
}

function database(): PDO
{
    static $connection = null;
    if ($connection instanceof PDO) {
        return $connection;
    }

    $configuredPath = getenv("GAMESPARK_DB_PATH");
    $path =
        $configuredPath !== false && $configuredPath !== ""
            ? $configuredPath
            : __DIR__ . DIRECTORY_SEPARATOR . "data" . DIRECTORY_SEPARATOR . "gamespark.sqlite";
    $directory = dirname($path);

    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException("De map voor de GameSpark-database kon niet worden aangemaakt.");
    }

    $connection = new PDO("sqlite:" . $path, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $connection->exec("PRAGMA foreign_keys = ON");
    $connection->exec("PRAGMA busy_timeout = 5000");
    $schemaPath = __DIR__ . DIRECTORY_SEPARATOR . "database-sqlite.sql";
    $schema = file_get_contents($schemaPath);
    if ($schema === false) {
        throw new RuntimeException("Het SQL-schema kon niet worden gelezen.");
    }
    $connection->exec($schema);

    $seeded = $connection
        ->query("SELECT value FROM app_meta WHERE key = 'catalog_seeded'")
        ->fetchColumn();
    if ($seeded === false) {
        $games = [
            [
                "Red Dead Redemption 2",
                "PlayStation",
                "Avontuur",
                2018,
                "Uitgespeeld",
                9.4,
                "Een epische reis door het Wilde Westen.",
            ],
            [
                "God of War",
                "PlayStation",
                "Actie",
                2018,
                "Uitgespeeld",
                9.6,
                "Een avontuurlijke reis door de Noorse mythologie.",
            ],
            [
                "Minecraft",
                "PC",
                "Sandbox",
                2011,
                "Speelt nu",
                9.1,
                "Bouw, ontdek en maak je eigen wereld.",
            ],
            [
                "Grand Theft Auto VI",
                "PlayStation 5",
                "Actie",
                2026,
                "Wishlist",
                9.7,
                "Een nieuw avontuur in Vice City.",
            ],
            [
                "The Witcher 3",
                "PC",
                "RPG",
                2015,
                "Uitgespeeld",
                9.4,
                "Een uitgestrekte fantasywereld vol verhalen.",
            ],
            [
                "Elden Ring",
                "PlayStation 5",
                "RPG",
                2022,
                "In bezit",
                9.5,
                "Verken de mysterieuze Lands Between.",
            ],
            [
                "Hollow Knight: Silksong",
                "Nintendo Switch",
                "Platformer",
                2025,
                "Wishlist",
                9.2,
                "Een sfeervol avontuur door een nieuwe wereld.",
            ],
            [
                "Stardew Valley",
                "PC",
                "Simulatie",
                2016,
                "In bezit",
                9.3,
                "Begin een nieuw leven op je eigen boerderij.",
            ],
            [
                "Ghost of Yōtei",
                "PlayStation 5",
                "Avontuur",
                2025,
                "Wishlist",
                9.0,
                "Een filmisch avontuur in het noorden van Japan.",
            ],
        ];
        $connection->beginTransaction();
        try {
            $insert = $connection->prepare(
                'INSERT INTO games (title, normalized_title, platform, genre, release_year, status, rating, description)
                 VALUES (:title, :normalized_title, :platform, :genre, :release_year, :status, :rating, :description)',
            );
            foreach ($games as [$title, $platform, $genre, $year, $status, $rating, $description]) {
                $insert->execute([
                    "title" => $title,
                    "normalized_title" => normalize_game_title($title),
                    "platform" => $platform,
                    "genre" => $genre,
                    "release_year" => $year,
                    "status" => $status,
                    "rating" => $rating,
                    "description" => $description,
                ]);
            }
            $connection->exec("INSERT INTO app_meta (key, value) VALUES ('catalog_seeded', '1')");
            $connection->commit();
        } catch (Throwable $error) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $error;
        }
    }

    $coverImages = [
        "Red Dead Redemption 2" => "images/covers/downloaden (2).webp",
        "God of War" => "images/covers/OIP.webp",
        "Minecraft" => "images/covers/downloaden (1).webp",
        "Grand Theft Auto VI" => "images/covers/th.webp",
        "The Witcher 3" => "images/covers/the-witcher-3-wild-hunt-jx4wknxpymnlbzbh.jpg",
        "Elden Ring" => "images/covers/91d085c3d44e1472d3567475d1803f31.jpg",
        "Hollow Knight: Silksong" => "images/covers/OIP (1).webp",
        "Stardew Valley" => "images/covers/OIP (1).jpg",
        "Ghost of Yōtei" => "images/covers/ghost.webp",
    ];
    $coversAdded = $connection
        ->query("SELECT value FROM app_meta WHERE key = 'catalog_covers_added_v2'")
        ->fetchColumn();
    if ($coversAdded === false) {
        $connection->beginTransaction();
        try {
            $updateCover = $connection->prepare(
                "UPDATE games SET image = :image WHERE title = :title AND image IS NULL",
            );
            foreach ($coverImages as $title => $imagePath) {
                $imageFile =
                    __DIR__ .
                    DIRECTORY_SEPARATOR .
                    str_replace("/", DIRECTORY_SEPARATOR, $imagePath);
                if (is_file($imageFile)) {
                    $updateCover->execute([
                        "title" => $title,
                        "image" => $imagePath,
                    ]);
                }
            }
            $connection->exec(
                "INSERT INTO app_meta (key, value) VALUES ('catalog_covers_added_v2', '1')",
            );
            $connection->commit();
        } catch (Throwable $error) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $error;
        }
    }

    return $connection;
}
