<section class="card">
    <h2>Veranstaltungen suchen</h2>

    <form method="get" action="index.php">
        <input type="hidden" name="action" value="search">

        <label for="q">Suchtext</label>
        <input
            type="text"
            id="q"
            name="q"
            value="<?= e($query ?? '') ?>"
        >

        <label for="category_id">Kategorie</label>
        <select id="category_id" name="category_id">
            <option value="0">Alle Kategorien</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= e((string)$category['id']) ?>"
                    <?= (int)$selectedCategoryId === (int)$category['id'] ? 'selected' : '' ?>
                >
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Suchen</button>
    </form>
</section>

<section class="card">
    <h2>Suchergebnisse</h2>

    <?php if (empty($events)): ?>
        <p>Es wurden keine passenden Veranstaltungen gefunden.</p>
    <?php else: ?>
        <div class="event-list">
            <?php foreach ($events as $event): ?>
                <article class="event-item">
                    <h3><?= e($event['title']) ?></h3>

                    <p><?= e(date('d.m.Y H:i', strtotime($event['event_datetime']))) ?> Uhr</p>
                    <p>Ort: <?= e($event['location']) ?></p>
                    <p>Kategorie: <?= e($event['category_name']) ?></p>
                    <p>Ersteller*in: <?= e($event['creator_name']) ?></p>

                    <p>
                        Teilnehmer*innen:
                        <?= e((string)$event['participant_count']) ?>

                        <?php if ($event['max_participants'] !== null): ?>
                            / <?= e((string)$event['max_participants']) ?>
                        <?php endif; ?>
                    </p>

                    <a href="index.php?action=event_detail&id=<?= e((string)$event['id']) ?>">Details ansehen</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>