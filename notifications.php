<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$notifications = $_SESSION['notifications'] ?? [];
if (!is_array($notifications)) {
    $notifications = [];
}

foreach ($notifications as $index => $notification) {
    if (is_array($notification)) {
        $notifications[$index]['is_read'] = true;
    }
}
$_SESSION['notifications'] = $notifications;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifications | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261129-box-contrast">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header">
        <div><p class="dashboard-kicker">MEMBER UPDATES</p><h1>Notifications</h1></div>
        <a class="logout-button" href="dashboard.php">Dashboard</a>
    </header>
    <section class="feature-card">
        <h2>Recent Notifications</h2>
        <?php if ($notifications === []): ?>
        <p class="notification-empty">You’re all caught up. Event registration updates will appear here.</p>
        <?php else: ?>
            <?php foreach ($notifications as $notification): ?>
                <?php if (!is_array($notification)) { continue; } ?>
                <?php
                $notificationTitle = (string)($notification['title'] ?? 'Notification');
                $notificationMessage = (string)($notification['message'] ?? '');
                $notificationDate = (string)($notification['created_at'] ?? '');
                $notificationEvent = (string)($notification['event'] ?? '');
                ?>
                <article class="announcement-feature notification-item">
                    <span class="announcement-icon blue" aria-hidden="true">✓</span>
                    <div>
                        <h3><?= e($notificationTitle) ?></h3>
                        <p><?= e($notificationMessage) ?></p>
                        <?php if ($notificationDate !== ''): ?><small><?= e(date('M j, Y g:i A', strtotime($notificationDate))) ?></small><?php endif; ?>
                        <?php if ($notificationEvent !== ''): ?><a class="notification-event-link" href="event.php?event=<?= rawurlencode($notificationEvent) ?>">View event</a><?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
