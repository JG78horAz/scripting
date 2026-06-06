<section class="card">
    <h2>Meine Veranstaltungen</h2>

    <h3>Von mir erstellte Veranstaltungen</h3>

    <?php if (empty($createdEvents)): ?>
        <p>Du hast noch keine Veranstaltungen erstellt.</p>
    <?php else: ?>
        <div class="event-list">
            <?php foreach ($createdEvents as $event): ?>
                <article class="event-item">
                    <h4><?= e($event['title']) ?></h4>
                    <p><?= e(date('d.m.Y H:i', strtotime($event['event_datetime']))) ?> Uhr</p>
                    <p>Ort: <?= e($event['location']) ?></p>
                    <p>Kategorie: <?= e($event['category_name']) ?></p>
                    <p>Teilnehmer*innen: <?= e((string)$event['participant_count']) ?></p>
                    <a href="index.php?action=event_detail&id=<?= e((string)$event['id']) ?>">Details</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h3>Veranstaltungen, bei denen ich teilnehme</h3>

    <?php if (empty($joinedEvents)): ?>
        <p>Du bist noch für keine Veranstaltung angemeldet.</p>
    <?php else: ?>
        <div class="event-list">
            <?php foreach ($joinedEvents as $event): ?>
                <article class="event-item">
                    <h4><?= e($event['title']) ?></h4>
                    <p><?= e(date('d.m.Y H:i', strtotime($event['event_datetime']))) ?> Uhr</p>
                    <p>Ort: <?= e($event['location']) ?></p>
                    <p>Kategorie: <?= e($event['category_name']) ?></p>
                    <p>Ersteller*in: <?= e($event['creator_name']) ?></p>
                    <a href="index.php?action=event_detail&id=<?= e((string)$event['id']) ?>">Details</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>