<?php
    declare (strict_types = 1);

    require __DIR__ . '/includes/bootstrap.php';

    $page           = 'games';
    $pageTitle      = 'Ontdek games — GameSpark';
    $activePage     = 'games';
    $catalogResults = filtered_games($db, 'rating');

    include __DIR__ . '/includes/layout-start.php';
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
            <a class="genre-filter<?php echo empty($_GET['genre']) ? ' is-selected' : '' ?>"
                href="02-games.php">Alles<span>↗</span></a>
            <?php foreach ($genres as $genre): ?><a
                class="genre-filter<?php echo ($_GET['genre'] ?? '') === $genre ? ' is-selected' : '' ?>"
                href="?genre=<?php echo rawurlencode($genre) ?>"><?php echo e($genre) ?><span>↗</span></a><?php endforeach; ?>
        </div>
        <div class="sidebar-note"><span>✦</span>
            <p>De mooiste avonturen beginnen met een ontdekking.</p>
        </div>
    </aside>
    <div class="catalog-main">
        <div class="catalog-toolbar">
            <div><span class="eyebrow">CENTRAAL OVERZICHT</span>
                <h2>Games <span class="results-count">(<?php echo count($catalogResults) ?> van
                        <?php echo count($catalog) ?>)</span></h2>
            </div>
        </div>
        <form class="filter-bar games-filter" method="get" action="02-games.php">
            <label>Platform<select name="platform">
                    <option value="">Alle platforms</option><?php foreach ($platforms as $platform): ?><option
                        value="<?php echo e($platform) ?>"
                        <?php echo ($_GET['platform'] ?? '') === $platform ? ' selected' : '' ?>>
                        <?php echo e($platform) ?></option><?php endforeach; ?>
                </select></label>
            <label>Genre<select name="genre">
                    <option value="">Alle genres</option><?php foreach ($genres as $genre): ?><option
                        value="<?php echo e($genre) ?>"
                        <?php echo ($_GET['genre'] ?? '') === $genre ? ' selected' : '' ?>><?php echo e($genre) ?>
                    </option><?php endforeach; ?>
                </select></label>
            <label>Status<select name="status">
                    <option value="">Alle statussen</option><?php foreach ($gameStatuses as $status): ?><option
                        value="<?php echo e($status) ?>"
                        <?php echo ($_GET['status'] ?? '') === $status ? ' selected' : '' ?>>
                        <?php echo e(status_label($status)) ?></option><?php endforeach; ?>
                </select></label>
            <label>Min. beoordeling<select name="rating">
                    <option value="">Alle scores</option><?php for ($rating = 9; $rating >= 5; $rating--): ?><option
                        value="<?php echo $rating ?>"
                        <?php echo (string) ($_GET['rating'] ?? '') === (string) $rating ? ' selected' : '' ?>>
                        <?php echo $rating ?>+ / 10</option><?php endfor; ?>
                </select></label>
            <label class="sort-control">Sorteren<select name="sort">
                    <option value="rating" <?php echo ($_GET['sort'] ?? 'rating') === 'rating' ? ' selected' : '' ?>>
                        Rating</option>
                    <option value="title" <?php echo ($_GET['sort'] ?? '') === 'title' ? ' selected' : '' ?>>Naam A–Z
                    </option>
                    <option value="year" <?php echo ($_GET['sort'] ?? '') === 'year' ? ' selected' : '' ?>>Nieuwste
                        eerst</option>
                </select></label>
            <button class="button button-primary" type="submit">Filter games</button>
        </form>
        <div class="game-grid catalog-grid"><?php foreach ($catalogResults as $game) {game_card($game);}?></div>
        <?php if ($catalogResults === []): ?><p class="no-results">Geen games gevonden met deze filters. Pas je selectie
            aan.</p><?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/layout-end.php'; ?>