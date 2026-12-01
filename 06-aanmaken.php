<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";
require __DIR__ . "/includes/game-actions.php";

$page = "create";
$pageTitle = "Game toevoegen — GameSpark";
$activePage = "collection";
$formGame = null;
$editGame = null;
$formError = null;
$formAction = "06-aanmaken.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_token_is_valid($_POST["_csrf"] ?? null)) {
        http_response_code(403);
        $formError =
            "Het formulier is verlopen. Vernieuw de pagina en probeer het opnieuw.";
    } else {
        $result = save_game_from_form($db, $_POST, $_FILES, null);
        if ($result["id"] !== null) {
            header(
                "Location: 09-detail-game.php?id=" . $result["id"],
                true,
                303,
            );
            exit();
        }
        http_response_code($result["status"]);
        $formError = $result["error"];
        $formGame = $result["values"];
    }
}

include __DIR__ . "/includes/layout-start.php";
include __DIR__ . "/includes/game-form.php";
include __DIR__ . "/includes/layout-end.php";
