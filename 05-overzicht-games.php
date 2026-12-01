<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Gameoverzicht — GameSpark";
$activePage = "collection";
$catalogResults = filtered_games($db, "title");
$filterAction = "05-overzicht-games.php";
$filterAriaLabel = "Gameoverzicht filteren";
$ratingFilterLabel = "Beoordeling";
$defaultSort = "title";
$sortOptions = [
    ["value" => "title", "label" => "Naam A–Z"],
    ["value" => "year", "label" => "Releasejaar"],
    ["value" => "rating", "label" => "Rating"],
];

include __DIR__ . "/includes/layout-start.php";
?>
<section class="page-intro compact-intro"><span class="eyebrow">GEDEELDE GAMEBIBLIOTHEEK</span>
    <h1>Game<span>overzicht.</span></h1>
    <p>De games, speelplanning en reviewratings die Liam met het GameSpark-team deelt.</p>
</section>
<div class="collection-toolbar">
    <div class="collection-stat"><strong><?= count(
        $catalogResults,
    ) ?></strong><span>van <?= count($catalog) ?>
            games</span></div><a class="button button-primary" href="06-aanmaken.php"><span>＋</span> Game toevoegen</a>
</div>
<?php include __DIR__ . "/includes/game-filters.php"; ?>
<div class="table-wrap">
    <table class="games-table">
        <thead>
            <tr>
                <th>Afbeelding</th>
                <th>Game</th>
                <th>Platform</th>
                <th>Status</th>
                <th>Rating</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($catalogResults as $game): ?>
            <tr>
                <td><?php if (
                    !empty($game["image"])
                ): ?><img class="table-cover" src="<?= e($game["image"]) ?>"
                        alt="Omslag van <?= e(
                            $game["title"],
                        ) ?>"><?php else: ?><span
                        class="table-cover-placeholder cover-<?= e(
                            game_tone($game),
                        ) ?>"
                        aria-hidden="true">✦</span><?php endif; ?></td>
                <td><a class="table-game-title"
                        href="09-detail-game.php?id=<?= e(
                            $game["id"],
                        ) ?>"><?= e($game["title"]) ?></a><span
                        class="table-game-meta"><?= e(
                            $game["genre"],
                        ) ?> · <?= e($game["release_year"]) ?></span></td>
                <td><?= e($game["platform"]) ?></td>
                <td><span
                        class="status-pill status-<?= e(
                            strtolower(str_replace(" ", "-", $game["status"])),
                        ) ?>"><?= e(status_label($game["status"])) ?></span>
                </td>
                <td><?= $game["rating"] !== null
                    ? "★ " . e($game["rating"]) . " / 10"
                    : "—" ?></td>
                <td class="table-actions"><a
                        href="09-detail-game.php?id=<?= e(
                            $game["id"],
                        ) ?>">Bekijken</a><?php if ($isAdmin): ?><a
                        href="07-updaten.php?id=<?= e(
                            $game["id"],
                        ) ?>">Bewerken</a><form
                        class="delete-game-form table-delete-form" action="game-delete.php" method="post"
                        data-game-title="<?= e(
                            $game["title"],
                        ) ?>"><input type="hidden" name="_csrf"
                        value="<?= e(
                            csrf_token(),
                        ) ?>"><input type="hidden" name="id"
                        value="<?= e(
                            $game["id"],
                        ) ?>"><button class="delete-game"
                        type="submit">Verwijderen</button></form><?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php if (
    $catalogResults === []
): ?><section class="empty-collection"><span>✳</span>
    <h2>Geen games gevonden.</h2>
    <p>Pas de filters aan of voeg een game toe aan de bibliotheek.</p><a class="button button-primary"
        href="06-aanmaken.php">Game toevoegen <span>→</span></a>
</section><?php endif; ?>
<?php include __DIR__ . "/includes/layout-end.php"; ?>
