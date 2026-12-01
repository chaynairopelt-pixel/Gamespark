<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "GameSpark — Ontdek je volgende avontuur";
$activePage = "home";

$popularGames = $catalog;
usort($popularGames, function (array $firstGame, array $secondGame): int {
    $firstRating = (float) $firstGame["rating"];
    $secondRating = (float) $secondGame["rating"];

    if ($firstRating > $secondRating) {
        return -1;
    }
    if ($firstRating < $secondRating) {
        return 1;
    }
    return 0;
});
$featuredGame = $popularGames[0] ?? null;
$hasFeaturedImage = $featuredGame !== null && !empty($featuredGame["image"]);
$featuredClass = "hero-feature";
if ($featuredGame !== null) {
    $featuredClass .= " cover-" . game_tone($featuredGame);
    if ($hasFeaturedImage) {
        $featuredClass .= " has-image";
    }
}

include __DIR__ . "/includes/layout-start.php";
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">
            <span class="pulse-dot"></span>
            HET GAMEOVERZICHT VOOR LIAM &amp; TEAM
        </span>
        <h1>Games gespeeld.<br><span>Reviews gedeeld.</span></h1>
        <p>
            Een centrale plek voor Liams game-ervaringen, speelplanning en
            aanbevelingen. Zo weet het team wat al gespeeld is en wat er nog op
            de wishlist staat.
        </p>
        <div class="hero-actions">
            <a class="button button-primary" href="02-games.php">
                Bekijk alle games <span>↗</span>
            </a>
            <a class="button button-quiet" href="06-aanmaken.php">＋ Game toevoegen</a>
        </div>
        <div class="hero-proof">
            <span class="proof-stars">★★★★★</span>
            <span>Ratings als inspiratie voor reviews</span>
            <span class="proof-divider"></span>
            <span><?= count($catalog) ?> games bijgehouden</span>
        </div>
    </div>

    <?php if ($featuredGame !== null): ?>
        <a
            class="<?= e($featuredClass) ?>"
            href="09-detail-game.php?id=<?= e($featuredGame["id"]) ?>"
        >
            <?php if ($hasFeaturedImage): ?>
                <img
                    class="game-thumbnail"
                    src="<?= e($featuredGame["image"]) ?>"
                    alt=""
                    loading="lazy"
                >
            <?php endif; ?>
            <span class="hero-feature-glow"></span>
            <span class="feature-topline">
                <span class="live-tag">★ HOOGSTE RATING</span>
                <span><?= count($catalog) ?> GAMES</span>
            </span>
            <span class="feature-art-symbol" aria-hidden="true">✦</span>
            <span class="feature-bottom">
                <span class="feature-category">
                    <?= e($featuredGame["genre"]) ?> · <?= e(
     $featuredGame["release_year"],
 ) ?>
                </span>
                <strong><?= e($featuredGame["title"]) ?></strong>
                <span class="feature-rating">
                    <?php if ($featuredGame["rating"] !== null): ?>
                        ★ <?= e($featuredGame["rating"]) ?>
                    <?php else: ?>
                        Nog geen rating
                    <?php endif; ?>
                    <small>/ 10</small>
                </span>
                <span class="feature-link">Bekijk game <b>↗</b></span>
            </span>
        </a>
    <?php else: ?>
        <div class="hero-feature">
            <span class="feature-bottom">
                <strong>De gamebibliotheek is nog leeg.</strong>
                <a class="button button-primary" href="06-aanmaken.php">
                    Voeg de eerste game toe
                </a>
            </span>
        </div>
    <?php endif; ?>

    <div class="hero-orb orb-one"></div>
    <div class="hero-orb orb-two"></div>
</section>

<section class="home-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">RATINGS ALS REVIEWINSPIRATIE</span>
            <h2>Hoogst beoordeeld</h2>
        </div>
        <a class="text-link" href="02-games.php">
            Bekijk alle games <span>→</span>
        </a>
    </div>
    <div class="game-grid home-grid">
        <?php foreach (array_slice($popularGames, 0, 4) as $game): ?>
            <?php game_card($game); ?>
        <?php endforeach; ?>
    </div>
</section>

<section class="collection-promo">
    <div class="promo-icon">✳</div>
    <div>
        <span class="eyebrow">EEN GEDEELD OVERZICHT VOOR HET TEAM</span>
        <h2>Van speelplanning tot review.</h2>
        <p>
            Iedereen bekijkt dezelfde serverbibliotheek met games, platforms,
            statussen en ratings.
        </p>
    </div>
    <a class="button button-primary" href="05-overzicht-games.php">
        Open gameoverzicht <span>→</span>
    </a>
</section>

<?php include __DIR__ . "/includes/layout-end.php"; ?>
