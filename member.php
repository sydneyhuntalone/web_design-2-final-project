<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$members = require __DIR__ . '/includes/team-members.php';
$slug = $_GET['member'] ?? '';
if (!is_string($slug) || !isset($members[$slug])) {
    http_response_code(404);
    exit('Team member not found.');
}

$member = $members[$slug];
$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$email = (string)($_SESSION['email'] ?? '');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$isOwnProfile = team_member_slug_for_account($fullName, $email, $members) === $slug;
$error = '';
$success = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!$isOwnProfile) {
        http_response_code(403);
        exit('You can only update your own profile picture.');
    }

    if (!verify_csrf()) {
        $error = 'Your form session expired. Refresh the page and try again.';
    } elseif (
        !isset($_FILES['profile_picture'])
        || !is_array($_FILES['profile_picture'])
        || !isset(
            $_FILES['profile_picture']['error'],
            $_FILES['profile_picture']['size'],
            $_FILES['profile_picture']['tmp_name']
        )
        || !is_int($_FILES['profile_picture']['error'])
        || !is_int($_FILES['profile_picture']['size'])
        || !is_string($_FILES['profile_picture']['tmp_name'])
    ) {
        $error = 'Choose a profile picture to upload.';
    } else {
        $upload = $_FILES['profile_picture'];
        $uploadErrors = [
            UPLOAD_ERR_INI_SIZE => 'The selected image is larger than the server upload limit.',
            UPLOAD_ERR_FORM_SIZE => 'The selected image is too large.',
            UPLOAD_ERR_PARTIAL => 'The image upload was incomplete. Please try again.',
            UPLOAD_ERR_NO_FILE => 'Choose a profile picture to upload.',
            UPLOAD_ERR_NO_TMP_DIR => 'The server is missing its temporary upload folder.',
            UPLOAD_ERR_CANT_WRITE => 'The server could not save the uploaded image.',
            UPLOAD_ERR_EXTENSION => 'The server blocked this image upload.',
        ];

        if ($upload['error'] !== UPLOAD_ERR_OK) {
            $error = $uploadErrors[$upload['error']] ?? 'The image could not be uploaded.';
        } elseif ($upload['size'] > 5 * 1024 * 1024) {
            $error = 'Choose an image that is 5 MB or smaller.';
        } else {
            $imageInfo = @getimagesize($upload['tmp_name']);
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($upload['tmp_name']);
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];

            if (
                $imageInfo === false
                || !isset($allowedTypes[$mimeType])
                || $imageInfo['mime'] !== $mimeType
            ) {
                $error = 'Upload a valid JPG, PNG, GIF, or WebP image.';
            } else {
                $pictureDirectory = __DIR__ . '/uploads/profile-pictures';
                if (
                    !is_dir($pictureDirectory)
                    && !mkdir($pictureDirectory, 0755, true)
                    && !is_dir($pictureDirectory)
                ) {
                    $error = 'The server could not prepare profile picture storage.';
                } else {
                    $extension = $allowedTypes[$mimeType];
                    $destination = $pictureDirectory . '/' . $slug . '.' . $extension;

                    if (!move_uploaded_file($upload['tmp_name'], $destination)) {
                        $error = 'The server could not save the profile picture.';
                    } else {
                        foreach (array_diff(['jpg', 'png', 'gif', 'webp'], [$extension]) as $oldExtension) {
                            $oldPicture = $pictureDirectory . '/' . $slug . '.' . $oldExtension;
                            if (is_file($oldPicture) && !unlink($oldPicture)) {
                                error_log('Could not remove replaced profile picture: ' . $oldPicture);
                            }
                        }
                        $success = 'Your profile picture has been updated.';
                    }
                }
            }
        }
    }
}

$picture = profile_picture_url($slug);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($member['name']) ?> | Plan International Sierra Leone</title>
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
        <div><p class="dashboard-kicker">PROJECT TEAM</p><h1>Member Profile</h1></div>
        <a class="logout-button" href="team.php">Back to Team</a>
    </header>
    <?php if ($error !== ''): ?><p class="form-message error" role="alert"><?= e($error) ?></p><?php endif; ?>
    <?php if ($success !== ''): ?><p class="form-message success" role="status"><?= e($success) ?></p><?php endif; ?>
    <section class="feature-card profile-feature team-profile-feature">
        <?php if ($picture !== null): ?>
            <img class="profile-large-avatar team-profile-picture" src="<?= e($picture) ?>" alt="<?= e($member['name']) ?> profile picture">
        <?php else: ?>
            <span class="profile-large-avatar" aria-hidden="true"><?= e(strtoupper(substr($member['name'], 0, 1))) ?></span>
        <?php endif; ?>
        <div><p class="dashboard-kicker">TEAM MEMBER</p><h2><?= e($member['name']) ?></h2><p><?= e($member['position']) ?></p></div>
    </section>
    <?php if ($isOwnProfile): ?>
        <section class="feature-card">
            <h2>Profile Picture</h2>
            <p class="team-upload-help">Upload a JPG, PNG, GIF, or WebP image up to 5 MB. Your picture appears on your profile and in the team directory.</p>
            <form class="team-upload-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label for="profile-picture">Choose an image</label>
                <input id="profile-picture" name="profile_picture" type="file" accept="image/jpeg,image/png,image/gif,image/webp" required>
                <button class="feature-button" type="submit">Upload Picture</button>
            </form>
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
