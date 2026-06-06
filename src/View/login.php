<section class="card">
    <h2>Login</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="index.php?action=login">
        <label for="username">Benutzername</label>
        <input
            type="text"
            id="username"
            name="username"
            value="<?= e($username ?? '') ?>"
            required
        >

        <label for="password">Passwort</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >

        <button type="submit">Einloggen</button>
    </form>
</section>