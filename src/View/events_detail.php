<section class="card">
    <h2><?= e($event['title']) ?></h2>

    <p><strong>Datum:</strong> <?= e(date('d.m.Y H:i', strtotime($event['event_datetime']))) ?> Uhr</p>
    <p><strong>Ort:</strong> <?= e($event['location']) ?></p>
    <p><strong>Kategorie:</strong> <?= e($event['category_name']) ?></p>
    <p><strong>Ersteller*in:</strong> <?= e($event['creator_name']) ?></p>

    <p>
        <strong>Teilnehmer*innen:</strong>
        <?= e((string)$event['participant_count']) ?>

        <?php if ($event['max_participants'] !== null): ?>
            / <?= e((string)$event['max_participants']) ?>
        <?php endif; ?>
    </p>

    <h3>Beschreibung</h3>
    <p><?= nl2br(e($event['description'])) ?></p>

    <?php if (!empty($isOwner)): ?>
        <hr>

        <h3>Verwaltung</h3>

        <form method="get" action="index.php">
            <input type="hidden" name="action" value="event_edit">
            <input type="hidden" name="id" value="<?= e((string)$event['id']) ?>">
            <button type="submit">Veranstaltung bearbeiten</button>
        </form>

        <form
            method="post"
            action="index.php?action=event_delete"
            onsubmit="return confirm('Veranstaltung wirklich löschen?');"
        >
            <input type="hidden" name="event_id" value="<?= e((string)$event['id']) ?>">
            <button type="submit">Veranstaltung löschen</button>
        </form>
    <?php endif; ?>

    <hr>

    <h3>Teilnahme</h3>

    <?php if (!empty($currentUser)): ?>
        <?php if ($isParticipant): ?>
            <form method="post" action="index.php?action=event_leave">
                <input type="hidden" name="event_id" value="<?= e((string)$event['id']) ?>">
                <button type="submit">Teilnahme stornieren</button>
            </form>
        <?php else: ?>
            <form method="post" action="index.php?action=event_join">
                <input type="hidden" name="event_id" value="<?= e((string)$event['id']) ?>">
                <button type="submit">Teilnehmen</button>
            </form>
        <?php endif; ?>
    <?php else: ?>
        <p>Zum Teilnehmen bitte einloggen.</p>
    <?php endif; ?>
</section>

<section class="card">
    <h3>Gemeldete Teilnehmer*innen</h3>

    <?php if (empty($participants)): ?>
        <p>Noch keine Teilnehmer*innen gemeldet.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($participants as $participant): ?>
                <li><?= e($participant['username']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>