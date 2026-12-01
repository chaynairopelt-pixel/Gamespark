<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#11111b">
  <meta name="description" content="GameSpark — het gedeelde game- en reviewoverzicht voor Liam en zijn team.">
  <title><?= e($pageTitle) ?></title>
  <link rel="stylesheet" href="css/styles.css?v=<?= e((string) filemtime(__DIR__ . '/../css/styles.css')) ?>">
  <script src="js/app.js" defer></script>
</head>
<body>
  <?php include __DIR__ . '/../header.php'; ?>
  <main class="page-shell" data-page="<?= e($page) ?>">
