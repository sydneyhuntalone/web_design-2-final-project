<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$eventKey = $_GET['event'] ?? '';
$event = null;
if (is_string($eventKey) && $eventKey !== '') {
    $findEvent = $pdo->prepare(
        'SELECT id, event_key, title, event_date, event_time, location, category, description, image_path
         FROM portal_events WHERE event_key = :event_key'
    );
    $findEvent->execute(['event_key' => $eventKey]);
    $event = $findEvent->fetch() ?: null;
}

if ($event === null) {
    http_response_code(404);
}

$registrationSuccess = false;
$registrationError = '';
$userId = (int)$_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $event !== null) {
    if (!verify_csrf()) {
        $registrationError = 'Your registration session has expired. Please try again.';
    } else {
        $register = $pdo->prepare(
            'INSERT IGNORE INTO portal_event_registrations (event_id, user_id)
             VALUES (:event_id, :user_id)'
        );
        $register->execute(['event_id' => $event['id'], 'user_id' => $userId]);
        $registrationSuccess = $register->rowCount() === 1;
        if ($registrationSuccess) {
            if (!isset($_SESSION['notifications']) || !is_array($_SESSION['notifications'])) {
                $_SESSION['notifications'] = [];
            }
            array_unshift($_SESSION['notifications'], [
                'title' => 'Event registration confirmed',
                'message' => 'Dear ' . $fullName . ', you have registered for ' . $event['title'] . ' successfully.',
                'event' => $event['event_key'],
                'created_at' => date('Y-m-d H:i:s'),
                'is_read' => false,
            ]);
        }
    }
}

$isRegistered = false;
if ($event !== null) {
    $checkRegistration = $pdo->prepare(
        'SELECT 1 FROM portal_event_registrations WHERE event_id = :event_id AND user_id = :user_id'
    );
    $checkRegistration->execute(['event_id' => $event['id'], 'user_id' => $userId]);
    $isRegistered = (bool)$checkRegistration->fetchColumn();
}
$eventImage = $event !== null ? event_image_url($event) : null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($event['title'] ?? 'Event not found') ?> | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261130-admin-tools">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Member</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main">
    <header class="feature-header">
        <div><p class="dashboard-kicker">EVENT DETAILS</p><h1><?= e($event['title'] ?? 'Event not found') ?></h1></div>
        <a class="logout-button" href="events.php">Back to Events</a>
    </header>
    <?php if ($event === null): ?>
    <section class="feature-card"><p>This event is unavailable or has been removed.</p></section>
    <?php else: ?>
    <?php if ($registrationSuccess): ?>
    <div class="event-success" role="status" aria-live="polite">
        <span class="event-success-icon" aria-hidden="true">✓</span>
        <div><h2>Registration Successful</h2><p>Dear <?= e($fullName) ?>, you have registered for <strong><?= e($event['title']) ?></strong>.</p></div>
    </div>
    <?php endif; ?>
    <?php if ($registrationError !== ''): ?><div class="form-message error" role="alert"><?= e($registrationError) ?></div><?php endif; ?>
    <section class="feature-card">
        <h2>Programme Information</h2>
        <?php if ($eventImage !== null): ?><img class="event-detail-poster" src="<?= e($eventImage) ?>" alt="<?= e($event['title']) ?> event poster"><?php endif; ?>
        <p><?= nl2br(e($event['description'])) ?></p>
        <div class="detail-grid">
            <article><small>Date</small><strong><?= e(date('F j, Y', strtotime($event['event_date']))) ?></strong></article>
            <article><small>Time</small><strong><?= e(date('g:i A', strtotime($event['event_time']))) ?></strong></article>
            <article><small>Location</small><strong><?= e($event['location']) ?></strong></article>
            <article><small>Category</small><strong><?= e($event['category']) ?></strong></article>
        </div>
        <form method="post" class="event-registration-form">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if ($isRegistered): ?>
            <button class="feature-button registered-button" type="button" disabled>Registered Successfully</button>
            <?php else: ?>
            <button class="feature-button" type="submit">Register for this Event</button>
            <?php endif; ?>
        </form>
    </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
