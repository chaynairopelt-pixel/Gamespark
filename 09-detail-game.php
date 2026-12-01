<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Game details — GameSpark";
$activePage = "games";
$requestedId = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$selectedGame = null;
if ($requestedId !== false && $requestedId !== null) {
    $statement = $db->prepare("SELECT * FROM games WHERE id = :id");
    $statement->execute(["id" => $requestedId]);
    $selectedGame = $statement->fetch() ?: null;
} elseif ($catalog !== []) {
    $selectedGame = $catalog[0];
}

$relatedGames = [];
if ($selectedGame !== null) {
    foreach ($catalog as $game) {
        if ((int) $game["id"] !== (int) $selectedGame["id"]) {
            $relatedGames[] = $game;
        }
    }
}
$relatedGames = array_slice($relatedGames, 0, 4);

include __DIR__ . "/includes/layout-start.php";
?>
<?php if ($selectedGame !== null): ?>
<?php $hasImage = !empty($selectedGame["image"]); ?>
<?php
$detailCoverClass = "detail-art cover-" . game_tone($selectedGame);
if ($hasImage) {
    $detailCoverClass .= " has-image";
}
?>
<a class="back-link" href="02-games.php">
    ← <span>Terug naar gamebibliotheek</span>
</a>
<section class="detail-hero">
    <div class="<?= e($detailCoverClass) ?>">
        <?php if ($hasImage): ?>
            <img class="game-thumbnail" src="<?= e(
                $selectedGame["image"],
            ) ?>" alt="">
        <?php else: ?>
            <span class="cover-orbit" aria-hidden="true"></span>
            <span class="detail-art-mark">✳</span>
        <?php endif; ?>
        <span class="cover-label">
            <?= e($selectedGame["genre"]) ?> · <?= e(
     $selectedGame["release_year"],
 ) ?>
        </span>
        <span class="cover-title"><?= e($selectedGame["title"]) ?></span>
    </div>
    <div class="detail-copy">
        <span class="eyebrow">GAME IN DE GEDEELDE BIBLIOTHEEK</span>
        <h1><?= e($selectedGame["title"]) ?></h1>
        <div class="detail-rating">
            <?php if ($selectedGame["rating"] !== null): ?>
                <span>★★★★★</span> <?= e(
                    $selectedGame["rating"],
                ) ?><small> / 10</small>
            <?php else: ?>
                <small>Nog geen rating</small>
            <?php endif; ?>
        </div>
        <p><?= e($selectedGame["description"]) ?></p>
        <dl class="detail-facts">
            <div>
                <dt>Platform</dt>
                <dd><?= e($selectedGame["platform"]) ?></dd>
            </div>
            <div>
                <dt>Genre</dt>
                <dd><?= e($selectedGame["genre"]) ?></dd>
            </div>
            <div>
                <dt>Releasejaar</dt>
                <dd><?= e($selectedGame["release_year"]) ?></dd>
            </div>
            <div>
                <dt>Speelstatus</dt>
                <dd><?= e(status_label($selectedGame["status"])) ?></dd>
            </div>
        </dl>
        <?php if ($isAdmin): ?>
        <div class="detail-actions"><a class="button button-primary"
                href="07-updaten.php?id=<?= e(
                    $selectedGame["id"],
                ) ?>">Game bewerken <span>→</span></a><form
                class="delete-game-form" action="game-delete.php" method="post"
                data-game-title="<?= e(
                    $selectedGame["title"],
                ) ?>"><input type="hidden" name="_csrf"
                value="<?= e(csrf_token()) ?>"><input type="hidden" name="id"
                value="<?= e(
                    $selectedGame["id"],
                ) ?>"><button class="button button-danger"
                type="submit">Verwijderen</button></form></div>
        <?php endif; ?>
    </div>
</section>
<section class="home-section related-section">
    <div class="section-heading">
        <div><span class="eyebrow">ANDERE GAMES IN DE BIBLIOTHEEK</span>
            <h2>Meer game-ervaringen</h2>
        </div><a class="text-link" href="02-games.php">Alle games <span>→</span></a>
    </div>
    <div class="game-grid home-grid">
        <?php foreach ($relatedGames as $game): ?>
            <?php game_card($game); ?>
        <?php endforeach; ?>
    </div>
</section>
<?php else: ?>
<a class="back-link" href="02-games.php">← <span>Terug naar gamebibliotheek</span></a>
<section class="empty-collection"><span>✳</span>
    <h2>Game niet gevonden.</h2>
    <p>Deze game staat niet (meer) in de gedeelde bibliotheek.</p><a class="button button-primary"
        href="02-games.php">Bekijk games <span>→</span></a>
</section>
<?php endif; ?>
<?php include __DIR__ . "/includes/layout-end.php"; ?>
