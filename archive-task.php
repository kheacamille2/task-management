<?php
require_once __DIR__ . '/includes/task-utils.php';
require_login();
tf_ensure_task_columns();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: task-history.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$mode = (string) ($_POST['mode'] ?? 'archive');
$archive = $mode === 'restore' ? 0 : 1;

if ($id > 0) {
    $stmt = getDB()->prepare("UPDATE `tasks`
        SET `archived` = :archived,
            `archived_at` = " . ($archive ? "NOW()" : "NULL") . "
        WHERE `id` = :id AND `user_id` = :user_id");
    $stmt->execute([
        ':archived' => $archive,
        ':id' => $id,
        ':user_id' => tf_user_id(),
    ]);
}

$returnTo = (string) ($_POST['return_to'] ?? '');
if ($returnTo === 'index.php') {
    $target = $archive ? 'index.php?finished=1' : 'index.php?restored=1';
} else {
    $target = $archive ? 'task-history.php?finished=1' : 'task-history.php?restored=1';
}
header('Location: ' . $target);
exit;
