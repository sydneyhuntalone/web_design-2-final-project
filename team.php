<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$members = require __DIR__ . '/includes/team-members.php';
$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Team | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261129-box-contrast">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php" title="Logout">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header">
        <div><p class="dashboard-kicker">OUR PEOPLE</p><h1>Meet the Team</h1></div>
        <a class="logout-button" href="profile.php">My Profile</a>
    </header>
    <section class="feature-card">
        <h2>Project Team</h2>
        <div class="team-grid">
            <?php foreach ($members as $slug => $member): ?>
                <?php $picture = profile_picture_url($slug); ?>
                <a class="team-card" href="member.php?member=<?= e($slug) ?>">
                    <?php if ($picture !== null): ?>
                        <img class="team-avatar" src="<?= e($picture) ?>" alt="<?= e($member['name']) ?> profile picture">
                    <?php else: ?>
                        <span class="team-avatar team-avatar-placeholder" aria-hidden="true"><?= e(strtoupper(substr($member['name'], 0, 1))) ?></span>
                    <?php endif; ?>
                    <span class="team-card-copy"><strong><?= e($member['name']) ?></strong><small><?= e($member['position']) ?></small><span class="team-view-link">View profile</span></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
