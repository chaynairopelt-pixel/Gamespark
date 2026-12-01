<?php
declare(strict_types=1);

require __DIR__ . "/database.php";
require_once __DIR__ . "/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Deze aanvraagmethode is niet toegestaan.");
}

if (!is_admin_logged_in()) {
    http_response_code(403);
    exit("Log in als Liam om games te verwijderen.");
}

if (!csrf_token_is_valid($_POST["_csrf"] ?? null)) {
    http_response_code(403);
    exit("De beveiligingscontrole is verlopen. Vernieuw de pagina en probeer het opnieuw.");
}

$id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit("Ongeldig game-ID.");
}

$statement = database()->prepare("DELETE FROM games WHERE id = :id");
$statement->execute(["id" => $id]);
if ($statement->rowCount() === 0) {
    http_response_code(404);
    exit("Deze game is niet gevonden.");
}

header("Location: 05-overzicht-games.php", true, 303);
exit();
