<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();
require_once __DIR__ . '/includes/config.php';

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$events = $pdo->query(
    'SELECT event_key, title, event_date, event_time, location, category, description, image_path
     FROM portal_events ORDER BY event_date ASC, event_time ASC'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Events &amp; Workshops | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261130-readable-event-posters">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header">
        <div><p class="dashboard-kicker">PROGRAMMES &amp; ACTIVITIES</p><h1>Events &amp; Workshops</h1></div>
        <a class="logout-button" href="dashboard.php">Dashboard</a>
    </header>
    <section class="feature-card">
        <h2>Discover and Register</h2>
        <?php if ($events === []): ?>
        <p>No events are available at this time.</p>
        <?php else: ?>
        <div class="event-feature-grid">
            <?php foreach ($events as $event): ?>
            <article>
                <?php $eventImage = event_image_url($event); ?>
                <?php if ($eventImage !== null): ?><img class="event-poster" src="<?= e($eventImage) ?>" alt="<?= e($event['title']) ?> event poster"><?php endif; ?>
                <span class="event-category"><?= e($event['category']) ?></span>
                <h3><?= e($event['title']) ?></h3>
                <p><strong><?= e(date('F j, Y', strtotime($event['event_date']))) ?> at <?= e(date('g:i A', strtotime($event['event_time']))) ?></strong><br><?= e($event['location']) ?></p>
                <p><?= e($event['description']) ?></p>
                <a class="feature-button" href="event.php?event=<?= e(rawurlencode($event['event_key'])) ?>">View &amp; Register</a>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
