<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$email = (string)($_SESSION['email'] ?? '');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$members = require __DIR__ . '/includes/team-members.php';
$teamMemberSlug = team_member_slug_for_account($fullName, $email, $members);

$picture = $teamMemberSlug !== null ? profile_picture_url($teamMemberSlug) : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile | Plan International Sierra Leone</title>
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
        <div><p class="dashboard-kicker">MEMBER ACCOUNT</p><h1>My Profile</h1></div>
        <a class="logout-button" href="logout.php">Logout</a>
    </header>
    <section class="feature-card profile-feature">
        <?php if ($picture !== null): ?>
            <img class="profile-large-avatar team-profile-picture" src="<?= e($picture) ?>" alt="<?= e($fullName) ?> profile picture">
        <?php else: ?>
            <span class="profile-large-avatar" aria-hidden="true"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span>
        <?php endif; ?>
        <div>
            <p class="dashboard-kicker">PROFILE INFORMATION</p>
            <h2><?= e($fullName) ?></h2>
            <p><?= e($email) ?></p>
            <span class="status-pill">Member active</span>
            <?php if ($teamMemberSlug !== null): ?>
                <p><a class="feature-button" href="member.php?member=<?= e($teamMemberSlug) ?>">Manage Profile Picture</a></p>
            <?php endif; ?>
        </div>
    </section>
    <section class="feature-card">
        <h2>Account Details</h2>
        <div class="detail-grid">
            <article><small>Full name</small><strong><?= e($fullName) ?></strong></article>
            <article><small>Email address</small><strong><?= e($email) ?></strong></article>
            <article><small>Membership</small><strong>Plan International Member</strong></article>
            <article><small>Account status</small><strong>Active</strong></article>
            <?php if ($teamMemberSlug !== null): ?>
                <article><small>Team position</small><strong><?= e($members[$teamMemberSlug]['position']) ?></strong></article>
            <?php endif; ?>
        </div>
        <p><a class="feature-button" href="team.php">Meet the Team</a></p>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
