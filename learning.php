<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Learning | Plan International Sierra Leone</title>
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
        <div><p class="dashboard-kicker">LEARNING &amp; DEVELOPMENT</p><h1>My Learning</h1></div>
        <a class="logout-button" href="dashboard.php">Dashboard</a>
    </header>
    <section class="feature-card">
        <h2>Courses &amp; Training</h2>
        <div class="event-feature-grid learning-event-grid">
            <article>
                <img class="event-poster" src="images/Child Rights.jpeg" alt="Child Rights">
                <span class="event-category">In Progress</span>
                <h3>Child Protection &amp; Safeguarding</h3>
                <p>75% complete</p>
                <div class="progress-track"><span style="width:75%"></span></div>
                <a class="feature-button" href="course.php?course=child-protection">Continue Learning</a>
            </article>
            <article>
                <img class="event-poster" src="images/Gender Equality.jpeg" alt="Gender Equality">
                <span class="event-category climate">In Progress</span>
                <h3>Gender Equality &amp; Inclusion</h3>
                <p>40% complete</p>
                <div class="progress-track"><span style="width:40%"></span></div>
                <a class="feature-button" href="course.php?course=gender-equality">Continue Learning</a>
            </article>
            <article>
                <img class="event-poster" src="images/Training.jpeg" alt="Project Management training">
                <span class="event-category safeguarding">Completed</span>
                <h3>Project Management</h3>
                <p>100% complete</p>
                <div class="progress-track"><span class="complete" style="width:100%"></span></div>
                <a class="feature-button secondary" href="achievements.php">View Certificate</a>
            </article>
        </div>
    </section>
    <section class="feature-card peace-learning-card">
        <div class="peace-learning-heading">
            <div>
                <p class="peace-eyebrow">PEACE EDUCATION</p>
                <h2>Peace Awareness Learning</h2>
            </div>
            <span class="peace-status">Video Learning</span>
        </div>
        <div class="peace-learning-box">
            <div class="peace-video-wrap">
                <video controls preload="metadata" aria-label="Peace awareness video">
                    <source src="Videos/Peace.mp4" type="video/mp4">
                    Your browser does not support the video element.
                </video>
            </div>
            <div class="peace-learning-copy">
                <h3>Build Peace. Choose Understanding.</h3>
                <p>Explore the meaning of peace, strengthen awareness, and learn how empathy, dialogue and respect can help communities resolve conflict and live together.</p>
                <div class="peace-word-list" aria-label="Peace learning themes">
                    <span>Peace</span>
                    <span>Awareness</span>
                    <span>Unity</span>
                    <span>Respect</span>
                    <span>Dialogue</span>
                </div>
                <small>Peace &amp; Community Awareness Resource</small>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
