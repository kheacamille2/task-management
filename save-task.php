<?php
require_once __DIR__ . '/includes/task-utils.php';
require_login();
tf_ensure_task_columns();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: task-history.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$title = trim((string) ($_POST['title'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$dueDate = trim((string) ($_POST['due_date'] ?? ''));
$priority = tf_valid_priority($_POST['priority'] ?? 'Medium');
$status = tf_valid_status($_POST['status'] ?? 'Pending');

if ($title === '') {
    header('Location: add-task.php?error=missing_title' . ($id ? '&id=' . $id : ''));
    exit;
}

$dueDateValue = $dueDate !== '' ? $dueDate : null;
$db = getDB();

if ($id > 0) {
    $existing = tf_fetch_task($id);
    if (!$existing) {
        header('Location: task-history.php?error=not_found');
        exit;
    }

    $stmt = $db->prepare("UPDATE `tasks`
        SET `title` = :title,
            `description` = :description,
            `due_date` = :due_date,
            `priority` = :priority,
            `status` = :status
        WHERE `id` = :id AND `user_id` = :user_id");
    $stmt->execute([
        ':title' => $title,
        ':description' => $description,
        ':due_date' => $dueDateValue,
        ':priority' => $priority,
        ':status' => $status,
        ':id' => $id,
        ':user_id' => tf_user_id(),
    ]);
    header('Location: task-history.php?updated=1');
    exit;
}

$stmt = $db->prepare("INSERT INTO `tasks` (`user_id`, `title`, `description`, `due_date`, `status`, `priority`, `archived`)
    VALUES (:user_id, :title, :description, :due_date, :status, :priority, 0)");
$stmt->execute([
    ':user_id' => tf_user_id(),
    ':title' => $title,
    ':description' => $description,
    ':due_date' => $dueDateValue,
    ':status' => $status,
    ':priority' => $priority,
]);

header('Location: task-history.php?created=1');
exit;
