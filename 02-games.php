<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Ontdek games — GameSpark";
$activePage = "games";
$catalogResults = filtered_games($db, "rating");
$filterAction = "02-games.php";
$filterAriaLabel = "";
$ratingFilterLabel = "Min. beoordeling";
$defaultSort = "rating";
$sortOptions = [
    ["value" => "rating", "label" => "Rating"],
    ["value" => "title", "label" => "Naam A–Z"],
    ["value" => "year", "label" => "Nieuwste eerst"],
];

include __DIR__ . "/includes/layout-start.php";
?>
<section class="page-intro"><span class="eyebrow">GAMES &amp; REVIEWS VAN LIAM</span>
    <h1>De gedeelde <span>gamebibliotheek.</span></h1>
    <p>Bekijk welke games al zijn gespeeld, wat er op de wishlist staat en welke ratings het team als reviewinspiratie
        kan gebruiken.</p>
</section>
<section class="catalog-layout">
    <aside class="genre-panel">
        <h2>Genres</h2>
        <p>Kies een wereld om in te duiken.</p>
        <div class="genre-list">
            <a class="genre-filter<?php echo empty($_GET["genre"])
                ? " is-selected"
                : ""; ?>"
                href="02-games.php">Alles<span>↗</span></a>
            <?php foreach ($genres as $genre): ?><a
                class="genre-filter<?php echo ($_GET["genre"] ?? "") === $genre
                    ? " is-selected"
                    : ""; ?>"
                href="?genre=<?php echo rawurlencode($genre); ?>"><?php echo e(
    $genre,
); ?><span>↗</span></a><?php endforeach; ?>
        </div>
        <div class="sidebar-note"><span>✦</span>
            <p>De mooiste avonturen beginnen met een ontdekking.</p>
        </div>
    </aside>
    <div class="catalog-main">
        <div class="catalog-toolbar">
            <div><span class="eyebrow">CENTRAAL OVERZICHT</span>
                <h2>Games <span class="results-count">(<?php echo count(
                    $catalogResults,
                ); ?> van
                        <?php echo count($catalog); ?>)</span></h2>
            </div>
        </div>
        <?php include __DIR__ . "/includes/game-filters.php"; ?>
        <div class="game-grid catalog-grid"><?php foreach (
            $catalogResults
            as $game
        ) {
            game_card($game);
        } ?></div>
        <?php if (
            $catalogResults === []
        ): ?><p class="no-results">Geen games gevonden met deze filters. Pas je selectie
            aan.</p><?php endif; ?>
    </div>
</section>
<?php include __DIR__ . "/includes/layout-end.php"; ?>
