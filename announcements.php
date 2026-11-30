<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$announcements = $pdo->query(
    'SELECT announcements.title, announcements.body, announcements.created_at, users.full_name AS author
     FROM portal_announcements AS announcements
     LEFT JOIN users ON users.id = announcements.created_by
     ORDER BY announcements.created_at DESC'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Announcements | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261130-admin-tools">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header"><div><p class="dashboard-kicker">LATEST UPDATES</p><h1>Announcements</h1></div><a class="logout-button" href="dashboard.php">Dashboard</a></header>
    <section class="feature-card"><h2>Organisation Updates</h2>
        <?php if ($announcements === []): ?><p>No announcements have been published yet.</p><?php endif; ?>
        <?php foreach ($announcements as $announcement): ?>
        <article class="announcement-feature"><span class="announcement-icon blue">i</span><div><h3><?= e($announcement['title']) ?></h3><p><?= nl2br(e($announcement['body'])) ?></p><small><?= e(date('M j, Y g:i a', strtotime($announcement['created_at']))) ?><?= $announcement['author'] ? ' · ' . e($announcement['author']) : '' ?></small></div></article>
        <?php endforeach; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
