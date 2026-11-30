<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';

require_login();


$fullName = (string)(
    $_SESSION['full_name'] ?? 'Learner'
);

$email = (string)(
    $_SESSION['email'] ?? ''
);
$teamMembers = require __DIR__ . '/includes/team-members.php';
$teamMemberSlug = team_member_slug_for_account($fullName, $email, $teamMembers);
$dashboardPicture = $teamMemberSlug !== null ? profile_picture_url($teamMemberSlug) : null;

$firstName = explode(
    ' ',
    trim($fullName)
)[0] ?: 'Learner';
$accountRoleLabel = ($_SESSION['role'] ?? '') === 'admin' ? 'Administrator' : 'Member';

$dashboardNotifications = $_SESSION['notifications'] ?? [];
$latestAnnouncements = $pdo->query(
    'SELECT title, created_at FROM portal_announcements ORDER BY created_at DESC LIMIT 3'
)->fetchAll();
$dashboardEvents = $pdo->query(
    'SELECT event_key, title, event_date, event_time, location, category, image_path
     FROM portal_events ORDER BY event_date ASC, event_time ASC LIMIT 3'
)->fetchAll();
$unreadNotificationCount = 0;
if (is_array($dashboardNotifications)) {
    foreach ($dashboardNotifications as $notification) {
        if (is_array($notification) && empty($notification['is_read'])) {
            $unreadNotificationCount++;
        }
    }
}

?>


<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        My dashboard | Plan International Sierra Leone
    </title>

    <link rel="stylesheet" href="style.css?v=20261130-dashboard-profile-picture">

</head>


<body class="dashboard-page">

<header class="site-header">

    <a class="text-brand" href="landing-page.php">

        Plan International
        <span>Sierra Leone</span>

    </a>

    <nav>

        <a href="landing-page.php">Home</a>

        <a class="nav-button" href="logout.php">
            Logout
        </a>

    </nav>

</header>


<main class="dashboard-main">

    <div class="new-dashboard">
        <aside class="dashboard-sidebar">
            <a class="dashboard-brand" href="landing-page.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
            <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
            <div class="dashboard-user">
                <?php if ($dashboardPicture !== null): ?>
                    <img class="dashboard-avatar dashboard-avatar-image" src="<?= e($dashboardPicture) ?>" alt="<?= e($fullName) ?> profile picture">
                <?php else: ?>
                    <span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span>
                <?php endif; ?>
                <div><strong><?= e($fullName) ?></strong><small><?= e($accountRoleLabel) ?></small></div>
                <a href="logout.php" title="Logout">↪</a>
            </div>
        </aside>

        <div class="dashboard-topbar" id="overview">
            <div>
                <p class="dashboard-kicker">MEMBER DASHBOARD</p>
                <h1>Welcome back, <?= e($firstName) ?></h1>
            </div>
            <div class="dashboard-actions">
                <a class="icon-button" href="notifications.php" aria-label="Notifications<?= $unreadNotificationCount > 0 ? ', ' . $unreadNotificationCount . ' unread' : '' ?>">🔔<?php if ($unreadNotificationCount > 0): ?><span><?= $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount ?></span><?php endif; ?></a>
                <span><?= date('l, F j, Y') ?></span>
                <a class="logout-button" href="logout.php">Logout</a>
            </div>
        </div>

        <section class="quick-stats" aria-label="Quick statistics">
            <article><span class="stat-icon stat-blue">🎓</span><div><strong>3</strong><small>Courses Enrolled</small></div></article>
            <article><span class="stat-icon stat-green">✓</span><div><strong>2</strong><small>Courses Completed</small></div></article>
            <article><span class="stat-icon stat-orange">▦</span><div><strong>4</strong><small>Upcoming Events</small></div></article>
            <article><span class="stat-icon stat-purple">▤</span><div><strong>16</strong><small>Available Resources</small></div></article>
        </section>

        <div class="dashboard-grid">
            <div class="dashboard-primary">
                <section class="dashboard-card" id="learning">
                    <div class="dashboard-card-heading">
                        <div><p class="dashboard-kicker">LEARNING & DEVELOPMENT</p><h2>My Courses</h2></div>
                        <a href="learning.php">View All</a>
                    </div>
                    <article class="course-row">
                        <div class="course-copy"><span class="course-icon">CP</span><div><h3>Child Protection & Safeguarding</h3><p>Next module: Recognising Signs of Abuse</p></div></div>
                        <div class="progress-copy"><small>75%</small><div class="progress-track"><span style="width:75%"></span></div><a class="dashboard-action-link" href="course.php?course=child-protection">Continue Learning</a></div>
                    </article>
                    <article class="course-row">
                        <div class="course-copy"><span class="course-icon course-purple">GE</span><div><h3>Gender Equality & Inclusion</h3><p>Next module: Inclusive Communities</p></div></div>
                        <div class="progress-copy"><small>40%</small><div class="progress-track"><span style="width:40%"></span></div><a class="dashboard-action-link" href="course.php?course=gender-equality">Continue Learning</a></div>
                    </article>
                    <article class="course-row">
                        <div class="course-copy"><span class="course-icon course-green">PM</span><div><h3>Project Management</h3><p>All modules completed</p></div></div>
                        <div class="progress-copy"><small>100%</small><div class="progress-track"><span class="complete" style="width:100%"></span></div><a class="dashboard-action-link completed-button" href="achievements.php">Download Certificate</a></div>
                    </article>
                </section>

                <section class="dashboard-card" id="events">
                    <div class="dashboard-card-heading"><div><p class="dashboard-kicker">PROGRAMMES & ACTIVITIES</p><h2>Upcoming Events & Workshops</h2></div><a href="events.php">View Calendar</a></div>
                    <?php if ($dashboardEvents === []): ?><p class="admin-muted">No events have been scheduled.</p><?php endif; ?>
                    <div class="event-grid"><?php foreach ($dashboardEvents as $event): ?>
                        <?php $eventImage = event_image_url($event); ?>
                        <article class="event-card"><?php if ($eventImage !== null): ?><img class="event-card-poster" src="<?= e($eventImage) ?>" alt="<?= e($event['title']) ?> event poster"><?php endif; ?><span class="event-date"><strong><?= e(date('d M', strtotime($event['event_date']))) ?></strong><small><?= e(date('Y', strtotime($event['event_date']))) ?></small></span><div><span class="event-category"><?= e($event['category']) ?></span><h3><?= e($event['title']) ?></h3><p><?= e(date('g:i A', strtotime($event['event_time']))) ?><br><?= e($event['location']) ?></p><a class="dashboard-action-link" href="event.php?event=<?= e(rawurlencode($event['event_key'])) ?>">View &amp; Register</a></div></article>
                    <?php endforeach; ?></div>
                </section>

                <section class="dashboard-card" id="resources">
                    <div class="dashboard-card-heading"><div><p class="dashboard-kicker">DOCUMENTS & PUBLICATIONS</p><h2>Resources & Learning Material</h2></div></div>
                    <label class="resource-search"><span>⌕</span><input type="search" placeholder="Search resources, manuals or policies"></label>
                    <div class="resource-grid">
                        <a href="resource.php?category=child-protection"><span>CP</span><div><strong>Child Protection & Safeguarding</strong><small>4 PDF resources</small></div><b>›</b></a>
                        <a href="resource.php?category=gender-equality"><span>GE</span><div><strong>Gender Equality & Inclusion</strong><small>5 PDF resources</small></div><b>›</b></a>
                        <a href="resource.php?category=youth"><span>YL</span><div><strong>Youth Empowerment & Leadership</strong><small>8 PDF resources</small></div><b>›</b></a>
                        <a href="resource.php?category=education"><span>ED</span><div><strong>Education & Literacy</strong><small>4 PDF resources</small></div><b>›</b></a>
                        <a href="resource.php?category=health"><span>HW</span><div><strong>Health & WASH</strong><small>7 PDF resources</small></div><b>›</b></a>
                        <a href="resource.php?category=climate"><span>CA</span><div><strong>Climate Action & Sustainability</strong><small>6 PDF resources</small></div><b>›</b></a>
                    </div>
                </section>
            </div>

            <aside class="dashboard-secondary">
                <section class="dashboard-card" id="profile">
                    <div class="profile-summary">
                        <?php if ($dashboardPicture !== null): ?>
                            <img class="profile-avatar profile-avatar-image" src="<?= e($dashboardPicture) ?>" alt="<?= e($fullName) ?> profile picture">
                        <?php else: ?>
                            <span class="profile-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span>
                        <?php endif; ?>
                        <div><h2><?= e($fullName) ?></h2><p><?= e($email) ?></p></div>
                    </div>
                    <span class="status-pill">Member active</span>
                    <a class="dashboard-action-link" href="profile.php">View Profile</a>
                </section>

                <section class="dashboard-card announcement-card">
                    <div class="dashboard-card-heading"><h2>Announcements</h2><a href="announcements.php">View All</a></div>
                    <?php if ($latestAnnouncements === []): ?><p class="admin-muted">No announcements yet.</p><?php endif; ?>
                    <?php foreach ($latestAnnouncements as $announcement): ?>
                    <article><span class="announcement-icon blue">i</span><div><strong><?= e($announcement['title']) ?></strong><small><?= e(date('M j, Y', strtotime($announcement['created_at']))) ?></small></div></article>
                    <?php endforeach; ?>
                </section>

                <section class="dashboard-card" id="achievements">
                    <div class="dashboard-card-heading"><h2>My Achievements</h2><a href="achievements.php">View</a></div>
                    <div class="achievement"><span>★</span><div><strong>Safeguarding Certified</strong><small>Completed November 2026</small></div></div>
                    <div class="achievement"><span>★</span><div><strong>Project Management Certified</strong><small>Completed October 2026</small></div></div>
                </section>

                <section class="dashboard-card">
                    <div class="dashboard-card-heading"><h2>Recent Activity</h2><a href="activities.php">View All</a></div>
                    <div class="activity"><span class="activity-dot green"></span><div><strong>Completed Project Management</strong><small>Certificate now available</small></div></div>
                    <div class="activity"><span class="activity-dot blue"></span><div><strong>Opened Child Protection module</strong><small>Today, 10:24 AM</small></div></div>
                    <div class="activity"><span class="activity-dot orange"></span><div><strong>Registered for Climate Workshop</strong><small>Yesterday</small></div></div>
                </section>
            </aside>
            </div>
        </div>
    </div>

</main>


<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>

</body>
</html>