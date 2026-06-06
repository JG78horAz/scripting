<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pageTitle = $title ?? 'Veranstaltungsportal';

?>
<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title><?= e($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>Veranstaltungsportal</h1>
        <nav>
            <a href="index.php">Start</a>
        </nav>
    </div>
</header>

<main class="container">
    <?php require $viewFile; ?>
</main>
</body>
</html>