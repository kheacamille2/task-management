<?php
$pageTitle = $pageTitle ?? 'Dashboard';
require_once __DIR__ . '/task-utils.php';

$pathPrefix = isset($basePath) ? $basePath : '';
$notificationData = ['count' => 0, 'items' => []];
try {
    $notificationData = tf_notification_data();
} catch (Throwable $e) {
    $notificationData = ['count' => 0, 'items' => []];
}
$notificationCount = (int) ($notificationData['count'] ?? 0);
$notificationItems = is_array($notificationData['items'] ?? null) ? $notificationData['items'] : [];
?>
<div id="main-wrapper">
    <header id="topbar">
        <div class="topbar-left">
            <button class="icon-btn" id="menuToggle" title="Menu" type="button" aria-label="Toggle menu"><i class="bi bi-list"></i></button>
            <span class="page-title"><i class="bi bi-chevron-right" style="font-size:0.75rem;color:var(--text-muted);"></i> <?php echo h($pageTitle); ?></span>
        </div>
        <div class="topbar-right">
            <button class="icon-btn" id="darkModeToggle" title="Toggle Dark Mode" type="button" aria-label="Toggle dark mode"><i class="bi bi-moon-fill"></i></button>
            <div class="notification-wrap">
                <button class="icon-btn" id="notificationToggle" title="Notifications" type="button" aria-label="Open notifications" aria-expanded="false">
                    <i class="bi bi-bell-fill"></i>
                    <?php if ($notificationCount > 0): ?>
                        <span class="badge-dot"><?php echo $notificationCount > 9 ? '9+' : $notificationCount; ?></span>
                    <?php endif; ?>
                </button>
                <div class="notification-menu" id="notificationMenu" aria-hidden="true">
                    <div class="notification-head">
                        <strong>Notifications</strong>
                        <span><?php echo $notificationCount; ?> active</span>
                    </div>
                    <?php if ($notificationCount === 0): ?>
                        <div class="notification-empty">
                            <i class="bi bi-check-circle"></i>
                            <p>No urgent task notifications.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($notificationItems as $item): ?>
                            <a class="notification-item" href="<?php echo h($pathPrefix . $item['href']); ?>">
                                <i class="bi <?php echo h($item['icon']); ?>"></i>
                                <span>
                                    <strong><?php echo h($item['label']); ?></strong>
                                    <small><?php echo h($item['subtext']); ?></small>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    <main id="page-content">
