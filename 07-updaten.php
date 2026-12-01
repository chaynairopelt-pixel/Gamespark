<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";
require __DIR__ . "/includes/game-actions.php";

if (!$isAdmin) {
    header("Location: 04-login.php");
    exit();
}

$page = "edit";
$pageTitle = "Game bewerken — GameSpark";
$activePage = "collection";
$requestedId = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
$editGame = null;
if ($requestedId !== false && $requestedId !== null) {
    $statement = $db->prepare("SELECT * FROM games WHERE id = :id");
    $statement->execute(["id" => $requestedId]);
    $editGame = $statement->fetch() ?: null;
}
$formGame = $editGame;
$formError = null;
$formAction = "07-updaten.php?id=" . rawurlencode((string) $requestedId);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_token_is_valid($_POST["_csrf"] ?? null)) {
        http_response_code(403);
        $formError = "Het formulier is verlopen. Vernieuw de pagina en probeer het opnieuw.";
    } elseif ($requestedId === false || $requestedId === null || $editGame === null) {
        http_response_code(404);
        $formError = "Deze game is niet gevonden.";
    } else {
        $result = save_game_from_form($db, $_POST, $_FILES, $requestedId);
        if ($result["id"] !== null) {
            header("Location: 09-detail-game.php?id=" . $result["id"], true, 303);
            exit();
        }
        http_response_code($result["status"]);
        $formError = $result["error"];
        $formGame = array_merge($editGame, $result["values"]);
    }
}

include __DIR__ . "/includes/layout-start.php";
include __DIR__ . "/includes/game-form.php";
include __DIR__ . "/includes/layout-end.php";
