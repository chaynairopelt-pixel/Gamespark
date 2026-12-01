<?php
$currentSort = $_GET["sort"] ?? $defaultSort;
$currentRating = "";

if (isset($_GET["rating"]) && is_string($_GET["rating"])) {
    $currentRating = $_GET["rating"];
}
?>
<form class="filter-bar games-filter" method="get" action="<?= e(
    $filterAction,
) ?>"
    <?php if ($filterAriaLabel !== ""): ?>aria-label="<?= e(
    $filterAriaLabel,
) ?>"<?php endif; ?>>
    <label>
        Platform
        <select name="platform">
            <option value="">Alle platforms</option>
            <?php foreach ($platforms as $platform): ?>
                <option
                    value="<?= e($platform) ?>"
                    <?php if (
                        ($_GET["platform"] ?? "") ===
                        $platform
                    ): ?>selected<?php endif; ?>
                >
                    <?= e($platform) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Genre
        <select name="genre">
            <option value="">Alle genres</option>
            <?php foreach ($genres as $genre): ?>
                <option
                    value="<?= e($genre) ?>"
                    <?php if (
                        ($_GET["genre"] ?? "") ===
                        $genre
                    ): ?>selected<?php endif; ?>
                >
                    <?= e($genre) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Status
        <select name="status">
            <option value="">Alle statussen</option>
            <?php foreach ($gameStatuses as $status): ?>
                <option
                    value="<?= e($status) ?>"
                    <?php if (
                        ($_GET["status"] ?? "") ===
                        $status
                    ): ?>selected<?php endif; ?>
                >
                    <?= e(status_label($status)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        <?= e($ratingFilterLabel) ?>
        <select name="rating">
            <option value="">Alle scores</option>
            <?php for ($rating = 9; $rating >= 5; $rating--): ?>
                <option
                    value="<?= $rating ?>"
                    <?php if (
                        $currentRating === (string) $rating
                    ): ?>selected<?php endif; ?>
                >
                    <?= $rating ?>+ / 10
                </option>
            <?php endfor; ?>
        </select>
    </label>

    <label class="sort-control">
        Sorteren
        <select name="sort">
            <?php foreach ($sortOptions as $sortOption): ?>
                <option
                    value="<?= e($sortOption["value"]) ?>"
                    <?php if (
                        $currentSort === $sortOption["value"]
                    ): ?>selected<?php endif; ?>
                >
                    <?= e($sortOption["label"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button class="button button-primary" type="submit">Filter games</button>
</form>
