<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/config.php';
require_admin($pdo);

$fullName = (string)($_SESSION['full_name'] ?? 'Administrator');
$firstName = explode(' ', trim($fullName))[0] ?: 'Administrator';
$adminError = '';
$currentUserId = (int)$_SESSION['user_id'];
$postValue = static function (string $key): string {
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
};

if (isset($_GET['report']) && $_GET['report'] === 'members.csv') {
    $reportRows = $pdo->query(
        'SELECT users.id, users.full_name, users.email, users.role,
            (SELECT COUNT(*) FROM portal_event_registrations r WHERE r.user_id = users.id) AS event_registrations,
            (SELECT COUNT(*) FROM community_discussions d WHERE d.user_id = users.id) AS discussions,
            (SELECT COUNT(*) FROM community_discussion_replies rp WHERE rp.user_id = users.id) AS replies,
            (SELECT COUNT(*) FROM community_gallery_likes l WHERE l.user_id = users.id) AS gallery_likes,
            (SELECT COUNT(*) FROM community_gallery_comments c WHERE c.user_id = users.id) AS gallery_comments,
            (SELECT COUNT(*) FROM community_mentorship_requests mr
                WHERE mr.requester_id = users.id OR mr.mentor_id = users.id) AS mentorship_activity
         FROM users ORDER BY users.created_at DESC' 
    )->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="member-participation-report.csv"');
    $output = fopen('php://output', 'w');
    if ($output === false) {
        http_response_code(500);
        exit('Could not generate the report.');
    }
    fputcsv($output, ['Member ID', 'Name', 'Email', 'Role', 'Event registrations', 'Discussions', 'Replies', 'Gallery likes', 'Gallery comments', 'Mentorship activity']);
    foreach ($reportRows as $reportRow) {
        $cells = array_values($reportRow);
        foreach ($cells as &$cell) {
            $cell = (string)$cell;
            if ($cell !== '' && preg_match('/^[=+\-@]/', $cell)) {
                $cell = "'" . $cell;
            }
        }
        unset($cell);
        fputcsv($output, $cells);
    }
    fclose($output);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $postValue('admin_action');
    if (!verify_csrf()) {
        $adminError = 'Your session expired. Refresh the page and try again.';
    } elseif ($action === 'user_create') {
        $name = $postValue('full_name');
        $email = strtolower($postValue('email'));
        $password = $_POST['password'] ?? '';
        $role = $postValue('role');
        if ($name === '' || strlen($name) > 100) {
            $adminError = 'Enter a name of 1 to 100 characters.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            $adminError = 'Enter a valid email address.';
        } elseif (!is_string($password) || strlen($password) < 8) {
            $adminError = 'The temporary password must contain at least 8 characters.';
        } elseif (!in_array($role, ['member', 'admin'], true)) {
            $adminError = 'Choose a valid account role.';
        } else {
            $checkEmail = $pdo->prepare('SELECT 1 FROM users WHERE email = :email');
            $checkEmail->execute(['email' => $email]);
            if ($checkEmail->fetchColumn()) {
                $adminError = 'An account already uses that email address.';
            } else {
                $createUser = $pdo->prepare(
                    'INSERT INTO users (full_name, email, password_hash, role)
                     VALUES (:full_name, :email, :password_hash, :role)'
                );
                $createUser->execute([
                    'full_name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => $role,
                ]);
            }
        }
    } elseif ($action === 'user_role') {
        $targetId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        $role = $postValue('role');
        if ($targetId === false || $targetId === null || $targetId < 1 || !in_array($role, ['member', 'admin'], true)) {
            $adminError = 'Choose a valid user and role.';
        } else {
            $target = $pdo->prepare('SELECT role FROM users WHERE id = :id');
            $target->execute(['id' => $targetId]);
            $targetRole = $target->fetchColumn();
            if ($targetRole === false) {
                $adminError = 'That account could not be found.';
            } elseif ($targetRole === 'admin' && $role === 'member') {
                $adminCount = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
                if ($adminCount <= 1) {
                    $adminError = 'The last administrator cannot be demoted.';
                } else {
                    $changeRole = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
                    $changeRole->execute(['role' => $role, 'id' => $targetId]);
                    if ($targetId === $currentUserId) {
                        $_SESSION['role'] = 'member';
                    }
                }
            } else {
                $changeRole = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
                $changeRole->execute(['role' => $role, 'id' => $targetId]);
            }
        }
    } elseif ($action === 'user_delete') {
        $targetId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($targetId === false || $targetId === null || $targetId < 1) {
            $adminError = 'Choose a valid account.';
        } elseif ($targetId === $currentUserId) {
            $adminError = 'You cannot delete the account currently in use.';
        } else {
            $target = $pdo->prepare('SELECT role FROM users WHERE id = :id');
            $target->execute(['id' => $targetId]);
            $targetRole = $target->fetchColumn();
            if ($targetRole === false) {
                $adminError = 'That account could not be found.';
            } elseif ($targetRole === 'admin' && (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() <= 1) {
                $adminError = 'The last administrator cannot be deleted.';
            } else {
                $deleteUser = $pdo->prepare('DELETE FROM users WHERE id = :id');
                $deleteUser->execute(['id' => $targetId]);
            }
        }
    } elseif ($action === 'announcement_save') {
        $announcementId = filter_var($_POST['announcement_id'] ?? 0, FILTER_VALIDATE_INT);
        $title = $postValue('title');
        $body = $postValue('body');
        if ($announcementId === false || $announcementId < 0) {
            $adminError = 'Invalid announcement.';
        } elseif ($title === '' || strlen($title) > 180) {
            $adminError = 'Announcement titles must be between 1 and 180 characters.';
        } elseif ($body === '' || strlen($body) > 10000) {
            $adminError = 'Announcement text must be between 1 and 10,000 characters.';
        } elseif ($announcementId > 0) {
            $saveAnnouncement = $pdo->prepare(
                'UPDATE portal_announcements SET title = :title, body = :body WHERE id = :id'
            );
            $saveAnnouncement->execute(['title' => $title, 'body' => $body, 'id' => $announcementId]);
            if ($saveAnnouncement->rowCount() === 0) {
                $exists = $pdo->prepare('SELECT 1 FROM portal_announcements WHERE id = :id');
                $exists->execute(['id' => $announcementId]);
                if (!$exists->fetchColumn()) {
                    $adminError = 'That announcement could not be found.';
                }
            }
        } else {
            $saveAnnouncement = $pdo->prepare(
                'INSERT INTO portal_announcements (title, body, created_by)
                 VALUES (:title, :body, :created_by)'
            );
            $saveAnnouncement->execute(['title' => $title, 'body' => $body, 'created_by' => $currentUserId]);
        }
    } elseif ($action === 'announcement_delete') {
        $announcementId = filter_var($_POST['announcement_id'] ?? null, FILTER_VALIDATE_INT);
        if ($announcementId === false || $announcementId === null || $announcementId < 1) {
            $adminError = 'Choose a valid announcement.';
        } else {
            $deleteAnnouncement = $pdo->prepare('DELETE FROM portal_announcements WHERE id = :id');
            $deleteAnnouncement->execute(['id' => $announcementId]);
            if ($deleteAnnouncement->rowCount() !== 1) {
                $adminError = 'That announcement could not be found.';
            }
        }
    } elseif ($action === 'event_save') {
        $eventId = filter_var($_POST['event_id'] ?? 0, FILTER_VALIDATE_INT);
        $title = $postValue('title');
        $date = $postValue('event_date');
        $time = $postValue('event_time');
        $location = $postValue('location');
        $category = $postValue('category');
        $description = $postValue('description');
        $parsedDate = DateTime::createFromFormat('!Y-m-d', $date);
        if ($eventId === false || $eventId < 0) {
            $adminError = 'Invalid event.';
        } elseif ($title === '' || strlen($title) > 180) {
            $adminError = 'Event titles must be between 1 and 180 characters.';
        } elseif (!$parsedDate || $parsedDate->format('Y-m-d') !== $date) {
            $adminError = 'Choose a valid event date.';
        } elseif (!preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $time)) {
            $adminError = 'Choose a valid event time.';
        } elseif ($location === '' || strlen($location) > 255 || $category === '' || strlen($category) > 60) {
            $adminError = 'Enter a location (up to 255 characters) and category (up to 60 characters).';
        } elseif ($description === '' || strlen($description) > 10000) {
            $adminError = 'Event descriptions must be between 1 and 10,000 characters.';
        } else {
            $newImagePath = save_event_image_upload('event_image', $adminError);
            if ($adminError === '') {
                if ($eventId > 0) {
                    $findEvent = $pdo->prepare('SELECT image_path FROM portal_events WHERE id = :id');
                    $findEvent->execute(['id' => $eventId]);
                    $oldImagePath = $findEvent->fetchColumn();
                    if ($oldImagePath === false) {
                        $adminError = 'That event could not be found.';
                        remove_event_image($newImagePath);
                    } else {
                        $saveEvent = $pdo->prepare(
                            'UPDATE portal_events SET title = :title, event_date = :event_date,
                                event_time = :event_time, location = :location, category = :category,
                                description = :description, image_path = COALESCE(:image_path, image_path)
                             WHERE id = :id'
                        );
                        try {
                            $saveEvent->execute([
                                'title' => $title, 'event_date' => $date, 'event_time' => $time . ':00',
                                'location' => $location, 'category' => $category, 'description' => $description,
                                'image_path' => $newImagePath, 'id' => $eventId,
                            ]);
                        } catch (PDOException $exception) {
                            remove_event_image($newImagePath);
                            throw $exception;
                        }
                        if ($newImagePath !== null && is_string($oldImagePath)) {
                            remove_event_image($oldImagePath);
                        }
                    }
                } else {
                    $baseKey = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', $title), '-'));
                    $baseKey = substr($baseKey !== '' ? $baseKey : 'event', 0, 70);
                    $eventKey = $baseKey . '-' . bin2hex(random_bytes(5));
                    $saveEvent = $pdo->prepare(
                        'INSERT INTO portal_events
                            (event_key, title, event_date, event_time, location, category, description, image_path)
                         VALUES (:event_key, :title, :event_date, :event_time, :location, :category, :description, :image_path)'
                    );
                    try {
                        $saveEvent->execute([
                            'event_key' => $eventKey, 'title' => $title, 'event_date' => $date,
                            'event_time' => $time . ':00', 'location' => $location,
                            'category' => $category, 'description' => $description,
                            'image_path' => $newImagePath,
                        ]);
                    } catch (PDOException $exception) {
                        remove_event_image($newImagePath);
                        throw $exception;
                    }
                }
            }
        }
    } elseif ($action === 'event_delete') {
        $eventId = filter_var($_POST['event_id'] ?? null, FILTER_VALIDATE_INT);
        if ($eventId === false || $eventId === null || $eventId < 1) {
            $adminError = 'Choose a valid event.';
        } else {
            $findEvent = $pdo->prepare('SELECT image_path FROM portal_events WHERE id = :id');
            $findEvent->execute(['id' => $eventId]);
            $imagePath = $findEvent->fetchColumn();
            $deleteEvent = $pdo->prepare('DELETE FROM portal_events WHERE id = :id');
            $deleteEvent->execute(['id' => $eventId]);
            if ($deleteEvent->rowCount() === 1) {
                if (is_string($imagePath)) {
                    remove_event_image($imagePath);
                }
            } else {
                $adminError = 'That event could not be found.';
            }
        }
    } else {
        $adminError = 'Choose a valid administration action.';
    }

    if ($adminError === '') {
        header('Location: Administrative%20Pannel.php?updated=1');
        exit;
    }
}

$users = $pdo->query(
    'SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC'
)->fetchAll();
$events = $pdo->query(
    'SELECT events.id, events.event_key, events.title, events.event_date, events.event_time,
            events.location, events.category, events.description, events.image_path,
            COUNT(registrations.id) AS registration_count
     FROM portal_events AS events
     LEFT JOIN portal_event_registrations AS registrations ON registrations.event_id = events.id
     GROUP BY events.id, events.title, events.event_date, events.event_time, events.location,
              events.event_key, events.category, events.description, events.image_path
     ORDER BY events.event_date DESC'
)->fetchAll();
$announcements = $pdo->query(
    'SELECT announcements.id, announcements.title, announcements.body,
            announcements.created_at, users.full_name AS author
     FROM portal_announcements AS announcements
     LEFT JOIN users ON users.id = announcements.created_by
     ORDER BY announcements.created_at DESC'
)->fetchAll();

$summary = [
    'members' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'admins' => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
    'events' => (int)$pdo->query('SELECT COUNT(*) FROM portal_events')->fetchColumn(),
    'registrations' => (int)$pdo->query('SELECT COUNT(*) FROM portal_event_registrations')->fetchColumn(),
    'discussions' => (int)$pdo->query('SELECT COUNT(*) FROM community_discussions')->fetchColumn(),
    'replies' => (int)$pdo->query('SELECT COUNT(*) FROM community_discussion_replies')->fetchColumn(),
    'likes' => (int)$pdo->query('SELECT COUNT(*) FROM community_gallery_likes')->fetchColumn(),
    'comments' => (int)$pdo->query('SELECT COUNT(*) FROM community_gallery_comments')->fetchColumn(),
    'mentorship' => (int)$pdo->query('SELECT COUNT(*) FROM community_mentorship_requests')->fetchColumn(),
];
$participation = $pdo->query(
    'SELECT users.id, users.full_name, users.email, users.role,
        (SELECT COUNT(*) FROM portal_event_registrations r WHERE r.user_id = users.id) AS event_registrations,
        (SELECT COUNT(*) FROM community_discussions d WHERE d.user_id = users.id) AS discussions,
        (SELECT COUNT(*) FROM community_discussion_replies rp WHERE rp.user_id = users.id) AS replies,
        (SELECT COUNT(*) FROM community_gallery_likes l WHERE l.user_id = users.id) AS gallery_likes,
        (SELECT COUNT(*) FROM community_gallery_comments c WHERE c.user_id = users.id) AS gallery_comments,
        (SELECT COUNT(*) FROM community_mentorship_requests mr
            WHERE mr.requester_id = users.id OR mr.mentor_id = users.id) AS mentorship_activity
     FROM users ORDER BY (event_registrations + discussions + replies + gallery_likes + gallery_comments + mentorship_activity) DESC, users.full_name'
)->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrative Panel | Plan International Sierra Leone</title>
    <link rel="stylesheet" href="style.css?v=20261130-event-image-upload">
</head>
<body class="dashboard-page feature-page">
<aside class="dashboard-sidebar">
    <a class="dashboard-brand" href="dashboard.php"><img class="dashboard-brand-mark" src="images/Plan_Logo.jpeg" alt="Plan International"><span>Plan International<small>Sierra Leone</small></span></a>
    <?php require __DIR__ . '/includes/dashboard-navigation.php'; ?>
    <div class="dashboard-user"><span class="dashboard-avatar"><?= e(strtoupper(substr($firstName, 0, 1))) ?></span><div><strong><?= e($fullName) ?></strong><small>Administrator</small></div><a href="logout.php">↪</a></div>
</aside>
<main class="feature-main admin-main">
    <header class="feature-header"><div><p class="dashboard-kicker">SYSTEM MANAGEMENT</p><h1>Administrative Panel</h1></div><a class="logout-button" href="dashboard.php">Dashboard</a></header>
    <?php if ($adminError !== ''): ?><div class="form-message error" role="alert"><?= e($adminError) ?></div><?php elseif (isset($_GET['updated'])): ?><div class="form-message success" role="status">Changes saved successfully.</div><?php endif; ?>

    <section class="admin-stat-grid" aria-label="Portal analytics summary">
        <article><small>Members</small><strong><?= $summary['members'] ?></strong></article>
        <article><small>Administrators</small><strong><?= $summary['admins'] ?></strong></article>
        <article><small>Events</small><strong><?= $summary['events'] ?></strong></article>
        <article><small>Event registrations</small><strong><?= $summary['registrations'] ?></strong></article>
        <article><small>Discussions / replies</small><strong><?= $summary['discussions'] ?> / <?= $summary['replies'] ?></strong></article>
        <article><small>Gallery likes / comments</small><strong><?= $summary['likes'] ?> / <?= $summary['comments'] ?></strong></article>
        <article><small>Mentorship requests</small><strong><?= $summary['mentorship'] ?></strong></article>
    </section>

    <section class="feature-card admin-section" id="admin-users">
        <div class="admin-section-heading"><div><p class="dashboard-kicker">ACCOUNT CONTROL</p><h2>Manage Members</h2></div></div>
        <form class="admin-create-form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="admin_action" value="user_create">
            <h3>Add a member or administrator</h3>
            <div class="admin-form-grid">
                <label>Full name<input name="full_name" maxlength="100" required></label>
                <label>Email<input name="email" type="email" maxlength="190" required></label>
                <label>Temporary password<input name="password" type="password" minlength="8" required></label>
                <label>Role<select name="role"><option value="member">Member</option><option value="admin">Administrator</option></select></label>
            </div>
            <button class="community-primary-button" type="submit">Create account</button>
        </form>
        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Member</th><th>Email</th><th>Joined</th><th>Role</th><th>Actions</th></tr></thead>
            <tbody><?php foreach ($users as $user): ?><tr>
                <td><?= e($user['full_name']) ?><?= (int)$user['id'] === $currentUserId ? ' (you)' : '' ?></td>
                <td><?= e($user['email']) ?></td>
                <td><?= e(date('M j, Y', strtotime($user['created_at']))) ?></td>
                <td><form class="admin-inline-form" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="admin_action" value="user_role">
                    <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                    <select name="role" aria-label="Role for <?= e($user['full_name']) ?>"><option value="member"<?= $user['role'] === 'member' ? ' selected' : '' ?>>Member</option><option value="admin"<?= $user['role'] === 'admin' ? ' selected' : '' ?>>Admin</option></select>
                    <button type="submit">Save role</button>
                </form></td>
                <td><?php if ((int)$user['id'] !== $currentUserId): ?><form method="post" onsubmit="return confirm('Delete this account and its associated member activity?');">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="admin_action" value="user_delete">
                    <input type="hidden" name="user_id" value="<?= (int)$user['id'] ?>">
                    <button class="admin-danger-button" type="submit">Delete</button>
                </form><?php else: ?><span class="admin-muted">Current account</span><?php endif; ?></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    </section>

    <section class="feature-card admin-section" id="admin-events">
        <div class="admin-section-heading"><div><p class="dashboard-kicker">PROGRAMMES &amp; ACTIVITIES</p><h2>Manage Events</h2></div></div>
        <form class="admin-create-form" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="admin_action" value="event_save">
            <input type="hidden" name="event_id" value="0">
            <h3>Add an event</h3>
            <div class="admin-form-grid">
                <label>Title<input name="title" maxlength="180" required></label>
                <label>Category<input name="category" maxlength="60" required></label>
                <label>Date<input name="event_date" type="date" required></label>
                <label>Time<input name="event_time" type="time" required></label>
                <label class="admin-form-wide">Location<input name="location" maxlength="255" required></label>
                <label class="admin-form-wide">Description<textarea name="description" rows="3" maxlength="10000" required></textarea></label>
                <label class="admin-form-wide">Event image (optional)<input name="event_image" type="file" accept="image/jpeg,image/png,image/gif,image/webp"><small class="admin-upload-help">JPG, PNG, GIF, or WebP; up to 5 MB.</small></label>
            </div>
            <button class="community-primary-button" type="submit">Add event</button>
        </form>
        <div class="admin-managed-list"><?php foreach ($events as $event): ?>
            <form class="admin-managed-item" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="admin_action" value="event_save">
                <input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>">
                <div class="admin-form-grid">
                    <label>Title<input name="title" value="<?= e($event['title']) ?>" maxlength="180" required></label>
                    <label>Category<input name="category" value="<?= e($event['category']) ?>" maxlength="60" required></label>
                    <label>Date<input name="event_date" type="date" value="<?= e($event['event_date']) ?>" required></label>
                    <label>Time<input name="event_time" type="time" value="<?= e(substr($event['event_time'], 0, 5)) ?>" required></label>
                    <label class="admin-form-wide">Location<input name="location" value="<?= e($event['location']) ?>" maxlength="255" required></label>
                    <label class="admin-form-wide">Description<textarea name="description" rows="2" maxlength="10000" required><?= e($event['description']) ?></textarea></label>
                    <?php $eventImage = event_image_url($event); ?>
                    <?php if ($eventImage !== null): ?><div class="admin-form-wide"><img class="admin-event-image-preview" src="<?= e($eventImage) ?>" alt="<?= e($event['title']) ?> event poster"></div><?php endif; ?>
                    <label class="admin-form-wide">Replace event image (optional)<input name="event_image" type="file" accept="image/jpeg,image/png,image/gif,image/webp"><small class="admin-upload-help">JPG, PNG, GIF, or WebP; up to 5 MB.</small></label>
                </div>
                <div class="admin-item-actions"><small><?= (int)$event['registration_count'] ?> registrations</small><button class="community-primary-button" type="submit">Save event</button></div>
            </form>
            <form class="admin-delete-form" method="post" onsubmit="return confirm('Delete this event and its registrations?');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="admin_action" value="event_delete"><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><button class="admin-danger-button" type="submit">Delete event</button>
            </form>
        <?php endforeach; ?></div>
    </section>

    <section class="feature-card admin-section" id="admin-content">
        <div class="admin-section-heading"><div><p class="dashboard-kicker">MEMBER UPDATES</p><h2>Manage Announcements</h2></div></div>
        <form class="admin-create-form" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="admin_action" value="announcement_save"><input type="hidden" name="announcement_id" value="0">
            <h3>Publish an announcement</h3>
            <label>Title<input name="title" maxlength="180" required></label>
            <label>Announcement<textarea name="body" rows="3" maxlength="10000" required></textarea></label>
            <button class="community-primary-button" type="submit">Publish</button>
        </form>
        <div class="admin-managed-list"><?php foreach ($announcements as $announcement): ?>
            <form class="admin-managed-item" method="post">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="admin_action" value="announcement_save"><input type="hidden" name="announcement_id" value="<?= (int)$announcement['id'] ?>">
                <label>Title<input name="title" value="<?= e($announcement['title']) ?>" maxlength="180" required></label>
                <label>Content<textarea name="body" rows="3" maxlength="10000" required><?= e($announcement['body']) ?></textarea></label>
                <div class="admin-item-actions"><small><?= e($announcement['author'] ?? 'Former administrator') ?> · <?= e(date('M j, Y', strtotime($announcement['created_at']))) ?></small><button class="community-primary-button" type="submit">Save content</button></div>
            </form>
            <form class="admin-delete-form" method="post" onsubmit="return confirm('Delete this announcement?');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="admin_action" value="announcement_delete"><input type="hidden" name="announcement_id" value="<?= (int)$announcement['id'] ?>"><button class="admin-danger-button" type="submit">Delete announcement</button>
            </form>
        <?php endforeach; ?></div>
    </section>

    <section class="feature-card admin-section" id="admin-reports">
        <div class="admin-section-heading"><div><p class="dashboard-kicker">PARTICIPATION REPORTING</p><h2>Member Engagement Analytics</h2></div><a class="feature-button" href="Administrative%20Pannel.php?report=members.csv">Download CSV report</a></div>
        <p class="admin-report-note">Counts reflect recorded activity in the portal database. Event registrations, discussions, replies, gallery likes/comments and mentorship requests are counted separately.</p>
        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Member</th><th>Role</th><th>Event registrations</th><th>Discussions</th><th>Replies</th><th>Gallery likes</th><th>Gallery comments</th><th>Mentorship activity</th></tr></thead>
            <tbody><?php foreach ($participation as $member): ?><tr>
                <td><?= e($member['full_name']) ?></td><td><?= e(ucfirst($member['role'])) ?></td>
                <td><?= (int)$member['event_registrations'] ?></td><td><?= (int)$member['discussions'] ?></td>
                <td><?= (int)$member['replies'] ?></td><td><?= (int)$member['gallery_likes'] ?></td>
                <td><?= (int)$member['gallery_comments'] ?></td><td><?= (int)$member['mentorship_activity'] ?></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
