<?php
declare(strict_types=1);

require_once __DIR__ . "/../database.php";
require_once __DIR__ . "/../auth.php";

$db = database();
$isAdmin = is_admin_logged_in();
$catalog = $db
    ->query("SELECT * FROM games ORDER BY title COLLATE NOCASE, release_year")
    ->fetchAll();
$gameStatuses = ["Wishlist", "In bezit", "Speelt nu", "Uitgespeeld"];
$platforms = $db
    ->query(
        "SELECT DISTINCT platform FROM games ORDER BY platform COLLATE NOCASE",
    )
    ->fetchAll(PDO::FETCH_COLUMN);
$genres = $db
    ->query("SELECT DISTINCT genre FROM games ORDER BY genre COLLATE NOCASE")
    ->fetchAll(PDO::FETCH_COLUMN);

function e(string|int|float|null $value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8",
    );
}

function game_tone(array $game): string
{
    $tones = [
        "sunset",
        "ice",
        "forest",
        "neon",
        "violet",
        "gold",
        "pink",
        "meadow",
        "rose",
    ];
    return $tones[((int) $game["id"] - 1) % count($tones)];
}

function status_label(string $status): string
{
    if ($status === "Wishlist") {
        return "Wil ik spelen";
    }
    if ($status === "Speelt nu") {
        return "Speel ik nu";
    }
    return $status;
}

function game_card(array $game, string $extraClass = ""): void
{
    $hasImage = !empty($game["image"]);
    $coverClass = "game-cover cover-" . game_tone($game);
    if ($hasImage) {
        $coverClass .= " has-image";
    }
    ?>
    <article class="game-card <?= e($extraClass) ?>">
        <a class="<?= e(
            $coverClass,
        ) ?>" href="09-detail-game.php?id=<?= e($game["id"]) ?>"
            aria-label="Bekijk <?= e($game["title"]) ?>">
            <?php if ($hasImage): ?>
                <img class="game-thumbnail" src="<?= e(
                    $game["image"],
                ) ?>" alt="" loading="lazy">
            <?php else: ?>
                <span class="cover-orbit" aria-hidden="true"></span>
            <?php endif; ?>
            <span class="cover-label">
                <?= e(
                    $game["genre"],
                ) ?> <span>·</span> <?= e($game["release_year"]) ?>
            </span>
            <span class="cover-title"><?= e($game["title"]) ?></span>
            <span class="cover-arrow" aria-hidden="true">↗</span>
        </a>
        <div class="game-card-content">
            <div class="game-name-line">
                <a href="09-detail-game.php?id=<?= e(
                    $game["id"],
                ) ?>"><?= e($game["title"]) ?></a>
                <span class="score">
                    <?php if ($game["rating"] !== null): ?>
                        ★ <?= e($game["rating"]) ?>
                    <?php else: ?>
                        Nog geen rating
                    <?php endif; ?>
                </span>
            </div>
            <p><?= e(
                $game["platform"],
            ) ?> <span>·</span> <?= e($game["genre"]) ?></p>
            <a class="text-link" href="09-detail-game.php?id=<?= e(
                $game["id"],
            ) ?>">
                Bekijk game <span aria-hidden="true">→</span>
            </a>
        </div>
    </article>
    <?php
}

function filtered_games(PDO $db, string $defaultSort): array
{
    $where = [];
    $parameters = [];
    foreach (["platform", "genre", "status"] as $filter) {
        $value = is_string($_GET[$filter] ?? null) ? trim($_GET[$filter]) : "";
        if ($value !== "") {
            $where[] = "$filter = :$filter";
            $parameters[$filter] = $value;
        }
    }

    $minimumRating = filter_var($_GET["rating"] ?? null, FILTER_VALIDATE_INT);
    if (
        $minimumRating !== false &&
        $minimumRating !== null &&
        $minimumRating >= 1 &&
        $minimumRating <= 10
    ) {
        $where[] = "rating >= :rating";
        $parameters["rating"] = $minimumRating;
    }

    $sortOptions = [
        "title" => "title COLLATE NOCASE ASC, release_year ASC",
        "year" => "release_year DESC, title COLLATE NOCASE ASC",
        "rating" => "rating DESC, title COLLATE NOCASE ASC",
    ];
    $sort = $defaultSort;
    if (isset($_GET["sort"]) && is_string($_GET["sort"])) {
        $sort = $_GET["sort"];
    }

    $orderBy = $sortOptions["rating"];
    if (isset($sortOptions[$sort])) {
        $orderBy = $sortOptions[$sort];
    }

    $query = "SELECT * FROM games";
    if (count($where) > 0) {
        $query .= " WHERE " . implode(" AND ", $where);
    }
    $query .= " ORDER BY " . $orderBy;
    $statement = $db->prepare($query);
    $statement->execute($parameters);
    return $statement->fetchAll();
}
