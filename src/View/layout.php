<?php

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pageTitle = $title ?? 'Veranstaltungsportal';
$isLoggedIn = isset($_SESSION['user_id']);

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
            <a href="index.php?action=events">Veranstaltungen</a>
            <a href="index.php?action=search">Suche</a>

            <?php if ($isLoggedIn): ?>
                <a href="index.php?action=event_create">Neue Veranstaltung</a>
                <a href="index.php?action=my_events">Meine Veranstaltungen</a>
                <a href="index.php?action=logout">Logout</a>
            <?php else: ?>
                <a href="index.php?action=login">Login</a>
                <a href="index.php?action=register">Registrieren</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?php require $viewFile; ?>
</main>
</body>
</html>