<?php
$user = current_user();
$displayName = isset($user['name']) && trim($user['name']) !== '' ? trim($user['name']) : 'User';
$displayEmail = isset($user['email']) ? trim($user['email']) : '';
$pathPrefix = isset($basePath) ? $basePath : '';

$words = preg_split('/\s+/', $displayName);
$initials = '';
if (is_array($words) && count($words) > 0) {
    $initials .= substr($words[0], 0, 1);
    if (count($words) > 1) {
        $initials .= substr($words[count($words) - 1], 0, 1);
    }
}
$initials = strtoupper($initials !== '' ? $initials : 'U');
?>
<aside id="sidebar">
    <div id="logo">
        <h2><i class="bi bi-check2-square"></i> Luisa's Flow</h2>
        <span>Task Management System</span>
    </div>
    <nav>
        <ul>
            <li><a href="<?php echo h($pathPrefix); ?>index.php"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
            <li><a href="<?php echo h($pathPrefix); ?>add-task.php"><i class="bi bi-plus-circle-fill"></i> Add Task</a></li>
            <li><a href="<?php echo h($pathPrefix); ?>task-history.php"><i class="bi bi-clock-history"></i> Task History</a></li>
            <li><a href="<?php echo h($pathPrefix); ?>calendar.php"><i class="bi bi-calendar3"></i> Full Calendar</a></li>
            <li><a href="<?php echo h($pathPrefix); ?>auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
        </ul>
    </nav>
    <div id="profile">
        <div class="avatar"><?php echo h($initials); ?></div>
        <div>
            <p class="pname"><?php echo h($displayName); ?></p>
            <?php if ($displayEmail !== ''): ?>
                <p class="pemail"><?php echo h($displayEmail); ?></p>
            <?php endif; ?>
        </div>
    </div>
</aside>
