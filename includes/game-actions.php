<?php
declare(strict_types=1);

function game_form_values(array $input): array
{
    $values = [];
    foreach (
        ["title", "platform", "genre", "release_year", "status", "rating", "description"]
        as $field
    ) {
        $values[$field] = is_string($input[$field] ?? null) ? trim($input[$field]) : "";
    }
    return $values;
}

function save_game_from_form(PDO $db, array $input, array $files, ?int $gameId): array
{
    $values = game_form_values($input);
    $title = $values["title"];
    $platform = $values["platform"];
    $genre = $values["genre"];
    $status = $values["status"];
    $description = $values["description"];
    $year = filter_var($values["release_year"], FILTER_VALIDATE_INT);
    $rating =
        $values["rating"] === "" ? false : filter_var($values["rating"], FILTER_VALIDATE_FLOAT);

    if ($title === "" || mb_strlen($title, "UTF-8") > 160) {
        return [
            "id" => null,
            "error" => "Vul een gametitel van maximaal 160 tekens in.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if ($platform === "" || mb_strlen($platform, "UTF-8") > 80) {
        return [
            "id" => null,
            "error" => "Kies een platform van maximaal 80 tekens.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if ($genre === "" || mb_strlen($genre, "UTF-8") > 80) {
        return [
            "id" => null,
            "error" => "Kies een genre van maximaal 80 tekens.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if ($year === false || $year < 1950 || $year > 2100) {
        return [
            "id" => null,
            "error" => "Vul een geldig releasejaar tussen 1950 en 2100 in.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if (!in_array($status, ["Wishlist", "In bezit", "Speelt nu", "Uitgespeeld"], true)) {
        return [
            "id" => null,
            "error" => "Kies een geldige gamestatus.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if ($rating === false || $rating < 1 || $rating > 10) {
        return [
            "id" => null,
            "error" => "De beoordeling moet tussen 1 en 10 liggen.",
            "values" => $values,
            "status" => 422,
        ];
    }
    if (mb_strlen($description, "UTF-8") > 500) {
        return [
            "id" => null,
            "error" => "De beschrijving mag maximaal 500 tekens bevatten.",
            "values" => $values,
            "status" => 422,
        ];
    }

    $existingGame = null;
    if ($gameId !== null) {
        $existing = $db->prepare("SELECT id, image FROM games WHERE id = :id");
        $existing->execute(["id" => $gameId]);
        $existingGame = $existing->fetch();
        if ($existingGame === false) {
            return [
                "id" => null,
                "error" => "Deze game is niet gevonden.",
                "values" => $values,
                "status" => 404,
            ];
        }
    }

    $normalizedTitle = normalize_game_title($title);
    $duplicateQuery =
        "SELECT 1 FROM games WHERE normalized_title = :title AND release_year = :year";
    $duplicateParameters = ["title" => $normalizedTitle, "year" => $year];
    if ($gameId !== null) {
        $duplicateQuery .= " AND id != :id";
        $duplicateParameters["id"] = $gameId;
    }
    $duplicate = $db->prepare($duplicateQuery);
    $duplicate->execute($duplicateParameters);
    if ($duplicate->fetchColumn()) {
        return [
            "id" => null,
            "error" => "Deze game met hetzelfde releasejaar staat al in de bibliotheek.",
            "values" => $values,
            "status" => 409,
        ];
    }

    $image = $existingGame["image"] ?? null;
    $uploadedImagePath = null;
    $uploadedImageFile = null;
    $upload = $files["cover_image"] ?? null;
    if (is_array($upload) && ($upload["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if (($upload["error"] ?? null) !== UPLOAD_ERR_OK) {
            return [
                "id" => null,
                "error" => "De omslagafbeelding kon niet worden geüpload.",
                "values" => $values,
                "status" => 422,
            ];
        }
        if (
            !is_int($upload["size"] ?? null) ||
            !is_string($upload["tmp_name"] ?? null) ||
            $upload["size"] > 3 * 1024 * 1024
        ) {
            return [
                "id" => null,
                "error" => "De afbeelding mag maximaal 3 MB zijn.",
                "values" => $values,
                "status" => 422,
            ];
        }

        $extensionsByMime = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
            "image/gif" => "gif",
        ];
        $mime = new finfo(FILEINFO_MIME_TYPE)->file($upload["tmp_name"]);
        if (!is_string($mime) || !isset($extensionsByMime[$mime])) {
            return [
                "id" => null,
                "error" => "Kies een JPG-, PNG-, WebP- of GIF-afbeelding.",
                "values" => $values,
                "status" => 422,
            ];
        }

        $directory =
            dirname(__DIR__) . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR . "covers";
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return [
                "id" => null,
                "error" => "De map voor afbeeldingen kon niet worden aangemaakt.",
                "values" => $values,
                "status" => 500,
            ];
        }
        $filename = bin2hex(random_bytes(16)) . "." . $extensionsByMime[$mime];
        $uploadedImageFile = $directory . DIRECTORY_SEPARATOR . $filename;
        if (!move_uploaded_file($upload["tmp_name"], $uploadedImageFile)) {
            return [
                "id" => null,
                "error" => "De afbeelding kon niet worden opgeslagen.",
                "values" => $values,
                "status" => 500,
            ];
        }
        $uploadedImagePath = "images/covers/" . $filename;
        $image = $uploadedImagePath;
    }

    try {
        if ($gameId === null) {
            $statement = $db->prepare(
                'INSERT INTO games (title, normalized_title, image, platform, genre, release_year, status, rating, description)
                 VALUES (:title, :normalized_title, :image, :platform, :genre, :release_year, :status, :rating, :description)',
            );
            $statement->execute([
                "title" => $title,
                "normalized_title" => $normalizedTitle,
                "image" => $image,
                "platform" => $platform,
                "genre" => $genre,
                "release_year" => $year,
                "status" => $status,
                "rating" => $rating,
                "description" => $description,
            ]);
            $gameId = (int) $db->lastInsertId();
        } else {
            $statement = $db->prepare(
                'UPDATE games
                 SET title = :title, normalized_title = :normalized_title, image = :image, platform = :platform,
                     genre = :genre, release_year = :release_year, status = :status, rating = :rating,
                     description = :description, updated_at = CURRENT_TIMESTAMP
                 WHERE id = :id',
            );
            $statement->execute([
                "title" => $title,
                "normalized_title" => $normalizedTitle,
                "image" => $image,
                "platform" => $platform,
                "genre" => $genre,
                "release_year" => $year,
                "status" => $status,
                "rating" => $rating,
                "description" => $description,
                "id" => $gameId,
            ]);
        }
    } catch (PDOException $error) {
        if ($uploadedImageFile !== null && is_file($uploadedImageFile)) {
            if (!unlink($uploadedImageFile)) {
                error_log("GameSpark: tijdelijke omslagafbeelding kon niet worden verwijderd.");
            }
        }
        if (($error->errorInfo[1] ?? null) === 19) {
            return [
                "id" => null,
                "error" => "Deze game met hetzelfde releasejaar staat al in de bibliotheek.",
                "values" => $values,
                "status" => 409,
            ];
        }
        throw $error;
    }

    return [
        "id" => $gameId,
        "error" => null,
        "values" => $values,
        "status" => 200,
    ];
}
