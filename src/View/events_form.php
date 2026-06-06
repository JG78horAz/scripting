<section class="card">
    <h2><?= e($title) ?></h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= e($formAction) ?>">
        <label for="title">Titel</label>
        <input
            type="text"
            id="title"
            name="title"
            value="<?= e($event['title'] ?? '') ?>"
            required
        >

        <label for="description">Beschreibung</label>
        <textarea
            id="description"
            name="description"
            rows="6"
            required
        ><?= e($event['description'] ?? '') ?></textarea>

        <label for="event_datetime">Datum und Uhrzeit</label>
        <input
            type="datetime-local"
            id="event_datetime"
            name="event_datetime"
            value="<?= e($event['event_datetime'] ?? '') ?>"
            required
        >

        <label for="location">Ort</label>
        <input
            type="text"
            id="location"
            name="location"
            value="<?= e($event['location'] ?? '') ?>"
            required
        >

        <label for="category_id">Kategorie</label>
        <select id="category_id" name="category_id" required>
            <option value="">Bitte wählen</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= e((string)$category['id']) ?>"
                    <?= (string)($event['category_id'] ?? '') === (string)$category['id'] ? 'selected' : '' ?>
                >
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="max_participants">Maximale Teilnehmerzahl optional</label>
        <input
            type="number"
            id="max_participants"
            name="max_participants"
            min="1"
            value="<?= e((string)($event['max_participants'] ?? '')) ?>"
        >

        <button type="submit"><?= e($buttonText) ?></button>
    </form>
</section>