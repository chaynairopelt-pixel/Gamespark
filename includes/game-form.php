<?php
$defaultFormGame = [
    "title" => "",
    "platform" => "",
    "genre" => "",
    "release_year" => "",
    "status" => "",
    "rating" => "",
    "description" => "",
    "image" => null,
];

if (!isset($formGame)) {
    $formGame = $defaultFormGame;
}

$platformOptions = [
    "PC",
    "PlayStation",
    "PlayStation 5",
    "PlayStation 4",
    "Xbox",
    "Xbox Series X/S",
    "Xbox One",
    "Nintendo Switch",
    "Steam Deck",
    "Mobile",
];

$genreOptions = [
    "Actie",
    "Avontuur",
    "RPG",
    "Sandbox",
    "Simulatie",
    "Strategie",
    "Sport",
    "Platformer",
    "Racing",
    "Puzzle",
];

foreach ($genres as $genre) {
    if (!in_array($genre, $genreOptions, true)) {
        $genreOptions[] = $genre;
    }
}

if ($page === "edit") {
    $headingLabel = "CENTRALE BIBLIOTHEEK BIJWERKEN";
    $headingTitle = "Game bewerken.";
    $headingDescription =
        "De bijgewerkte gegevens zijn direct zichtbaar voor het hele team.";
    $submitLabel = "Wijzigingen opslaan";
} else {
    $headingLabel = "VOEG EEN GAME TOE VOOR HET TEAM";
    $headingTitle = "Game toevoegen.";
    $headingDescription =
        "Nieuwe game-invoer wordt gedeeld met Liam en alle collega’s.";
    $submitLabel = "Game toevoegen";
}

$platformIsCustom =
    $formGame["platform"] !== "" &&
    !in_array($formGame["platform"], $platformOptions, true);
$genreIsCustom =
    $formGame["genre"] !== "" &&
    !in_array($formGame["genre"], $genreOptions, true);
?>

<a class="back-link" href="05-overzicht-games.php">← <span>Terug naar gameoverzicht</span></a>

<?php if ($page === "edit" && $editGame === null): ?>
    <section class="empty-collection">
        <span>✳</span>
        <h2>Game niet gevonden.</h2>
        <p>Deze game bestaat niet (meer) in de gedeelde bibliotheek.</p>
        <a class="button button-primary" href="05-overzicht-games.php">
            Terug naar overzicht <span>→</span>
        </a>
    </section>
<?php else: ?>
    <section class="form-page">
        <div class="form-page-heading">
            <span class="eyebrow"><?= e($headingLabel) ?></span>
            <h1><?= e($headingTitle) ?></h1>
            <p><?= e($headingDescription) ?></p>
        </div>

        <form
            class="game-form"
            method="post"
            action="<?= e($formAction) ?>"
            enctype="multipart/form-data"
        >
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-columns">
                <label>
                    <span class="field-label">Naam van de game <span>*</span></span>
                    <input
                        name="title"
                        value="<?= e($formGame["title"]) ?>"
                        maxlength="160"
                        placeholder="Bijv. Hades II"
                        required
                    >
                </label>

                <label>
                    <span class="field-label">Platform <span>*</span></span>
                    <select name="platform" required>
                        <option value="">Kies een platform</option>
                        <?php foreach ($platformOptions as $platform): ?>
                            <option
                                value="<?= e($platform) ?>"
                                <?php if (
                                    $formGame["platform"] === $platform
                                ): ?>selected<?php endif; ?>
                            >
                                <?= e($platform) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php if ($platformIsCustom): ?>
                            <option value="<?= e(
                                $formGame["platform"],
                            ) ?>" selected>
                                <?= e($formGame["platform"]) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </label>

                <label>
                    <span class="field-label">Genre <span>*</span></span>
                    <select name="genre" required>
                        <option value="">Kies een genre</option>
                        <?php foreach ($genreOptions as $genre): ?>
                            <option
                                value="<?= e($genre) ?>"
                                <?php if (
                                    $formGame["genre"] === $genre
                                ): ?>selected<?php endif; ?>
                            >
                                <?= e($genre) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php if ($genreIsCustom): ?>
                            <option value="<?= e(
                                $formGame["genre"],
                            ) ?>" selected>
                                <?= e($formGame["genre"]) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </label>

                <label>
                    <span class="field-label">Releasejaar <span>*</span></span>
                    <input
                        name="release_year"
                        type="number"
                        min="1950"
                        max="2100"
                        value="<?= e($formGame["release_year"]) ?>"
                        placeholder="2025"
                        required
                    >
                </label>

                <label>
                    <span class="field-label">Status <span>*</span></span>
                    <select name="status" required>
                        <option value="">Kies status</option>
                        <?php foreach ($gameStatuses as $status): ?>
                            <option
                                value="<?= e($status) ?>"
                                <?php if (
                                    $formGame["status"] === $status
                                ): ?>selected<?php endif; ?>
                            >
                                <?= e(status_label($status)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>
                    <span class="field-label">Beoordeling (1–10) <span>*</span></span>
                    <input
                        name="rating"
                        type="number"
                        min="1"
                        max="10"
                        step="0.1"
                        value="<?= e($formGame["rating"]) ?>"
                        placeholder="Bijv. 8.5"
                        required
                    >
                </label>

                <label class="upload-field">
                    <span class="field-label">
                        Omslagafbeelding <span class="optional">(optioneel, max. 3 MB)</span>
                    </span>
                    <input
                        name="cover_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                    >
                    <span class="upload-help">
                        JPG, PNG, WebP of GIF. Laat leeg om de huidige afbeelding te behouden.
                    </span>
                    <?php if (!empty($formGame["image"])): ?>
                        <img
                            class="form-image-preview"
                            src="<?= e($formGame["image"]) ?>"
                            alt="Huidige omslagafbeelding"
                        >
                    <?php endif; ?>
                </label>

                <label class="notes-field">
                    <span class="field-label">
                        Korte beschrijving of review
                        <span class="optional">(optioneel)</span>
                    </span>
                    <textarea
                        name="description"
                        rows="4"
                        maxlength="500"
                        placeholder="Wat heeft Liam van deze game gevonden?"
                    ><?= e($formGame["description"]) ?></textarea>
                </label>
            </div>

            <?php if (!empty($formError)): ?>
                <p class="form-feedback is-error" role="alert"><?= e(
                    $formError,
                ) ?></p>
            <?php endif; ?>

            <div class="form-actions">
                <a class="button button-quiet" href="05-overzicht-games.php">Annuleren</a>
                <button class="button button-primary" type="submit">
                    <?= e($submitLabel) ?> <span>→</span>
                </button>
            </div>
        </form>

        <?php if ($page === "edit" && $editGame !== null): ?>
            <form
                class="form-actions delete-game-form"
                action="game-delete.php"
                method="post"
                data-game-title="<?= e($editGame["title"]) ?>"
            >
                <input type="hidden" name="_csrf" value="<?= e(
                    csrf_token(),
                ) ?>">
                <input type="hidden" name="id" value="<?= e(
                    $editGame["id"],
                ) ?>">
                <button class="button button-danger" type="submit">Verwijderen</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>
