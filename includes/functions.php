<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {

    session_set_cookie_params([
        'httponly' => true,

        'secure' =>
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off',

        'samesite' => 'Lax',

        'path' => '/',
    ]);

    session_start();
}


/*
 * Escape output before displaying it in HTML.
 */
function e(string $value): string
{
    return htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function event_image_url(array $event): ?string
{
    $imagePath = $event['image_path'] ?? null;
    if (
        is_string($imagePath)
        && preg_match('/\Auploads\/event-images\/[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z/', $imagePath)
    ) {
        $absolutePath = __DIR__ . '/../' . $imagePath;
        if (is_file($absolutePath)) {
            return $imagePath . '?v=' . filemtime($absolutePath) . '-' . filesize($absolutePath);
        }
    }

    $defaultImages = [
        '16-days-activism' => 'images/16 Days Activism.jpeg',
        'west-africa-summit' => 'images/West Africa Integration & Investment Summit.jpeg',
        'lcoy-exhibitors' => 'images/LCOY.jpeg',
    ];
    $eventKey = $event['event_key'] ?? '';
    $defaultImage = is_string($eventKey) ? ($defaultImages[$eventKey] ?? null) : null;

    return $defaultImage !== null && is_file(__DIR__ . '/../' . $defaultImage)
        ? $defaultImage
        : null;
}

function save_event_image_upload(string $field, string &$error): ?string
{
    if (!isset($_FILES[$field])) {
        return null;
    }

    $upload = $_FILES[$field];
    if (
        !is_array($upload)
        || !isset($upload['error'], $upload['size'], $upload['tmp_name'])
        || !is_int($upload['error'])
        || !is_int($upload['size'])
        || !is_string($upload['tmp_name'])
    ) {
        $error = 'Choose a valid event image.';
        return null;
    }

    if ($upload['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE => 'The selected image is larger than the server upload limit.',
        UPLOAD_ERR_FORM_SIZE => 'The selected image is too large.',
        UPLOAD_ERR_PARTIAL => 'The image upload was incomplete. Please try again.',
        UPLOAD_ERR_NO_TMP_DIR => 'The server is missing its temporary upload folder.',
        UPLOAD_ERR_CANT_WRITE => 'The server could not save the uploaded image.',
        UPLOAD_ERR_EXTENSION => 'The server blocked this image upload.',
    ];
    if ($upload['error'] !== UPLOAD_ERR_OK) {
        $error = $uploadErrors[$upload['error']] ?? 'The image could not be uploaded.';
        return null;
    }

    if ($upload['size'] < 1 || $upload['size'] > 5 * 1024 * 1024) {
        $error = 'Choose an image that is 5 MB or smaller.';
        return null;
    }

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
        || !is_string($mimeType)
        || !isset($allowedTypes[$mimeType])
        || $imageInfo['mime'] !== $mimeType
    ) {
        $error = 'Upload a valid JPG, PNG, GIF, or WebP image.';
        return null;
    }

    $imageDirectory = __DIR__ . '/../uploads/event-images';
    if (
        !is_dir($imageDirectory)
        && !mkdir($imageDirectory, 0755, true)
        && !is_dir($imageDirectory)
    ) {
        $error = 'The server could not prepare event image storage.';
        return null;
    }

    $relativePath = 'uploads/event-images/' . bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
    if (!move_uploaded_file($upload['tmp_name'], __DIR__ . '/../' . $relativePath)) {
        $error = 'The server could not save the event image.';
        return null;
    }

    return $relativePath;
}

function remove_event_image(?string $imagePath): void
{
    if (
        !is_string($imagePath)
        || !preg_match('/\Auploads\/event-images\/[a-f0-9]{32}\.(?:jpg|png|gif|webp)\z/', $imagePath)
    ) {
        return;
    }

    $absolutePath = __DIR__ . '/../' . $imagePath;
    if (is_file($absolutePath) && !unlink($absolutePath)) {
        error_log('Could not remove event image: ' . $absolutePath);
    }
}

function profile_picture_url(string $slug): ?string
{
    if (!preg_match('/\A[a-z0-9-]+\z/', $slug)) {
        return null;
    }

    foreach (['jpg', 'png', 'gif', 'webp'] as $extension) {
        $relativePath = 'uploads/profile-pictures/' . $slug . '.' . $extension;
        $absolutePath = __DIR__ . '/../' . $relativePath;
        if (is_file($absolutePath)) {
            return $relativePath . '?v=' . filemtime($absolutePath) . '-' . filesize($absolutePath);
        }
    }

    $projectPictures = [
        'sahr-kobba' => 'images/Sahr Kobba.jpeg',
        'sydney-renner-thomas' => 'images/Sydney Renner-Thomas.jpeg',
        'mary-bangura' => 'images/Mary Bangura.jpeg',
        'fatmata-shaw' => 'images/Fatmata Shaw.jpeg',
        'fatmata-k-bah' => 'images/Fatmata K Bah.jpeg',
    ];
    $projectPicture = $projectPictures[$slug] ?? null;

    if (
        $projectPicture !== null
        && is_file(__DIR__ . '/../' . $projectPicture)
    ) {
        $absolutePath = __DIR__ . '/../' . $projectPicture;
        return $projectPicture . '?v=' . filemtime($absolutePath) . '-' . filesize($absolutePath);
    }

    return null;
}

function team_member_slug_for_account(
    string $fullName,
    string $email,
    array $members
): ?string {
    $accountEmail = strtolower(trim($email));

    foreach ($members as $slug => $member) {
        if (
            isset($member['email'])
            && strtolower(trim((string)$member['email'])) === $accountEmail
        ) {
            return (string)$slug;
        }
    }

    $accountName = strtolower((string)preg_replace('/[^a-z0-9]/i', '', $fullName));

    foreach ($members as $slug => $member) {
        if (isset($member['email'])) {
            continue;
        }

        $memberName = strtolower(
            (string)preg_replace('/[^a-z0-9]/i', '', (string)$member['name'])
        );

        if ($memberName === $accountName) {
            return (string)$slug;
        }
    }

    return null;
}


/*
 * Generate a CSRF token for forms.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {

        $_SESSION['csrf_token'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}


/*
 * Verify a submitted CSRF token.
 */
function verify_csrf(): bool
{
    $submitted = $_POST['csrf_token'] ?? '';

    return is_string($submitted)
        && isset($_SESSION['csrf_token'])
        && hash_equals(
            $_SESSION['csrf_token'],
            $submitted
        );
}


/*
 * Protect pages that require authentication.
 */
function require_login(): void
{
    if (empty($_SESSION['user_id'])) {

        header('Location: login.php');

        exit;
    }
}

function require_admin(PDO $pdo): void
{
    require_login();

    $statement = $pdo->prepare(
        'SELECT role FROM users WHERE id = :user_id'
    );
    $statement->execute(['user_id' => (int)$_SESSION['user_id']]);
    $role = $statement->fetchColumn();

    if ($role !== 'admin') {
        http_response_code(403);
        exit('Administrator access is required.');
    }

    $_SESSION['role'] = 'admin';
}