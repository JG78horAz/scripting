<section class="card">
    <div class="section-header">
        <h2>Bevorstehende Veranstaltungen</h2>

        <?php if (!empty($currentUser)): ?>
            <a class="button-link" href="index.php?action=event_create">Neue Veranstaltung</a>
        <?php endif; ?>
    </div>

    <?php if (empty($events)): ?>
        <p>Derzeit sind keine bevorstehenden Veranstaltungen vorhanden.</p>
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