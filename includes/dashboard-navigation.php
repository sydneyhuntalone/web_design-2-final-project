<?php
$currentPage = basename((string)($_SERVER['PHP_SELF'] ?? ''));
$navigationItems = [
    ['href' => 'dashboard.php', 'label' => 'Overview', 'icon' => '⌂', 'pages' => ['dashboard.php', 'notifications.php', 'announcements.php', 'activities.php']],
    ['divider' => true],
    ['href' => 'profile.php', 'label' => 'My Profile', 'icon' => '♙', 'pages' => ['profile.php', 'team.php', 'member.php']],
    ['href' => 'learning.php', 'label' => 'My Learning', 'icon' => '🎓', 'pages' => ['learning.php', 'course.php']],
    ['divider' => true],
    ['href' => 'events.php', 'label' => 'Events', 'icon' => '▦', 'pages' => ['events.php', 'event.php']],
    ['href' => 'resources.php', 'label' => 'Resources', 'icon' => '▤', 'pages' => ['resources.php', 'resource.php']],
    ['href' => 'achievements.php', 'label' => 'Achievements', 'icon' => '★', 'pages' => ['achievements.php', 'achievement.php']],
    ['divider' => true],
    ['href' => 'community interraction.php', 'label' => 'Community Engagement', 'icon' => '💬', 'pages' => ['community interraction.php']],
    ['href' => 'Administrative Pannel.php', 'label' => 'Admin', 'icon' => '⚙', 'pages' => ['Administrative Pannel.php']],
];
?>
<nav class="dashboard-nav" aria-label="Dashboard navigation">
    <?php foreach ($navigationItems as $item): ?>
        <?php if (!empty($item['divider'])): ?>
            <span class="dashboard-nav-divider" aria-hidden="true"></span>
        <?php elseif ($item['href'] === 'Administrative Pannel.php' && ($_SESSION['role'] ?? '') !== 'admin'): ?>
            <?php continue; ?>
        <?php else: ?>
            <?php $isActive = in_array($currentPage, $item['pages'], true); ?>
            <a href="<?= e($item['href']) ?>"<?= $isActive ? ' class="active" aria-current="page"' : '' ?>>
                <span aria-hidden="true"><?= e($item['icon']) ?></span><?= e($item['label']) ?>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
