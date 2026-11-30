<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';
require_login();

$fullName = (string)($_SESSION['full_name'] ?? 'Learner');
$firstName = explode(' ', trim($fullName))[0] ?: 'Learner';
$category = (string)($_GET['category'] ?? '');
$titles = [
    'child-protection' => 'Child Protection & Safeguarding',
    'gender-equality' => 'Gender Equality & Inclusion',
    'youth' => 'Youth Empowerment & Leadership',
    'education' => 'Education & Literacy',
    'health' => 'Health & WASH',
    'climate' => 'Climate Action & Sustainability',
];
$title = $titles[$category] ?? 'Resource Category';
$documents = $category === 'child-protection' ? [
    [
        'key' => 'guide',
        'type' => 'PDF Document',
        'title' => 'Child Protection & Safeguarding Guide',
        'file' => 'Plan_International_Child_Protection_Safeguarding_Guide.pdf',
        'view_label' => 'View PDF',
        'download_label' => 'Download PDF',
    ],
    [
        'key' => 'manual',
        'type' => 'Training Manual',
        'title' => 'Child Protection & Safeguarding Manual',
        'file' => 'Plan_International_Child_Protection_Safeguarding_Manual.pdf',
        'view_label' => 'View Manual',
        'download_label' => 'Download Manual',
    ],
    [
        'key' => 'policy',
        'type' => 'Policy',
        'title' => 'Child Protection & Safeguarding Policy',
        'file' => 'Plan_International_Child_Protection_Safeguarding_Policy.pdf',
        'view_label' => 'View Policy',
        'download_label' => 'Download Policy',
    ],
    [
        'key' => 'report',
        'type' => 'Report',
        'title' => 'Child Protection & Safeguarding Report',
        'file' => 'Plan_International_Child_Protection_Safeguarding_Report.pdf',
        'view_label' => 'View Report',
        'download_label' => 'Download Report',
    ],
] : [];
$requestedView = (string)($_GET['view'] ?? '');
$activeDocument = null;
foreach ($documents as $document) {
    if ($document['key'] === $requestedView) {
        $activeDocument = $document;
        break;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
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
        <div><p class="dashboard-kicker">RESOURCE CATEGORY</p><h1><?= e($title) ?></h1></div>
        <a class="logout-button" href="resources.php">Back to Resources</a>
    </header>
    <section class="feature-card">
        <h2>Available PDFs and Manuals</h2>
        <?php if ($documents !== []): ?>
        <?php if ($activeDocument !== null): ?>
        <?php $activeFileUrl = 'Pdf/' . $activeDocument['file']; ?>
        <section class="resource-viewer" id="resource-viewer" aria-label="PDF viewer">
            <div class="resource-viewer-heading">
                <h3><?= e($activeDocument['title']) ?></h3>
                <a class="feature-button" href="resource.php?category=<?= e(rawurlencode($category)) ?>">Back to documents</a>
            </div>
            <iframe
                class="resource-pdf-frame"
                src="<?= e($activeFileUrl) ?>"
                title="<?= e($activeDocument['title']) ?>"
                loading="eager"
            ></iframe>
        </section>
        <?php endif; ?>
        <div class="detail-grid">
            <?php foreach ($documents as $document): ?>
            <?php $fileUrl = 'Pdf/' . $document['file']; ?>
            <article>
                <small><?= e($document['type']) ?></small>
                <strong><?= e($document['title']) ?></strong>
                <a class="feature-button" href="resource.php?category=<?= e(rawurlencode($category)) ?>&amp;view=<?= e(rawurlencode($document['key'])) ?>#resource-viewer"><?= e($document['view_label']) ?></a>
                <a class="feature-button" href="<?= e($fileUrl) ?>" download="<?= e($document['file']) ?>"><?= e($document['download_label']) ?></a>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p>No documents are available for this category yet.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/includes/dashboard-footer.php'; ?>
</body>
</html>
