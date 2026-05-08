<?php
require_once __DIR__ . '/../auth/auth.php';

function tf_user_id(): int {
    if (!empty($_SESSION['user_id'])) return (int) $_SESSION['user_id'];
    $user = current_user();
    return isset($user['id']) ? (int) $user['id'] : 0;
}

function tf_ensure_task_columns(): void {
    $db = getDB();

    $stmt = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tasks' AND COLUMN_NAME = 'archived'");
    $stmt->execute();
    if ((int) $stmt->fetchColumn() === 0) {
        $db->exec("ALTER TABLE `tasks` ADD COLUMN `archived` TINYINT(1) NOT NULL DEFAULT 0 AFTER `priority`");
    }

    $stmt = $db->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tasks' AND COLUMN_NAME = 'archived_at'");
    $stmt->execute();
    if ((int) $stmt->fetchColumn() === 0) {
        $db->exec("ALTER TABLE `tasks` ADD COLUMN `archived_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`");
    }
}

function tf_status_slug(string $status): string {
    $map = [
        'Pending' => 'pending',
        'In Progress' => 'inprogress',
        'Completed' => 'completed',
        'Overdue' => 'overdue',
    ];
    return $map[$status] ?? 'pending';
}

function tf_status_label(string $slug): string {
    $map = [
        'pending' => 'Pending',
        'inprogress' => 'In Progress',
        'completed' => 'Completed',
        'overdue' => 'Overdue',
    ];
    return $map[$slug] ?? 'Pending';
}

function tf_badge_status(string $status): string {
    return 'badge-' . tf_status_slug($status);
}

function tf_badge_priority(string $priority): string {
    $safe = strtolower($priority ?: 'Medium');
    return 'badge-' . ($safe === 'high' || $safe === 'low' || $safe === 'medium' ? $safe : 'medium');
}

function tf_valid_priority(?string $priority): string {
    return in_array($priority, ['Low', 'Medium', 'High'], true) ? $priority : 'Medium';
}

function tf_valid_status(?string $status): string {
    return in_array($status, ['Pending', 'In Progress', 'Completed', 'Overdue'], true) ? $status : 'Pending';
}

function tf_format_date(?string $date): string {
    if (!$date) return 'No due date';
    $ts = strtotime($date);
    return $ts ? date('M d, Y', $ts) : h($date);
}

function tf_fetch_tasks(bool $archived = false, ?int $limit = null): array {
    tf_ensure_task_columns();
    $sql = "SELECT * FROM `tasks` WHERE `user_id` = :user_id AND `archived` = :archived ORDER BY COALESCE(`due_date`, '9999-12-31') ASC, `created_at` DESC";
    if ($limit !== null) {
        $sql .= " LIMIT " . max(1, $limit);
    }
    $stmt = getDB()->prepare($sql);
    $stmt->execute([
        ':user_id' => tf_user_id(),
        ':archived' => $archived ? 1 : 0,
    ]);
    return $stmt->fetchAll();
}

function tf_fetch_task(int $id): ?array {
    tf_ensure_task_columns();
    $stmt = getDB()->prepare("SELECT * FROM `tasks` WHERE `id` = :id AND `user_id` = :user_id LIMIT 1");
    $stmt->execute([':id' => $id, ':user_id' => tf_user_id()]);
    $task = $stmt->fetch();
    return $task ?: null;
}

function tf_task_counts(): array {
    tf_ensure_task_columns();
    $stmt = getDB()->prepare("SELECT `status`, COUNT(*) AS total FROM `tasks` WHERE `user_id` = :user_id AND `archived` = 0 GROUP BY `status`");
    $stmt->execute([':user_id' => tf_user_id()]);
    $counts = ['total' => 0, 'Pending' => 0, 'In Progress' => 0, 'Completed' => 0, 'Overdue' => 0, 'archived' => 0];
    foreach ($stmt->fetchAll() as $row) {
        $counts[$row['status']] = (int) $row['total'];
        $counts['total'] += (int) $row['total'];
    }
    $stmt = getDB()->prepare("SELECT COUNT(*) FROM `tasks` WHERE `user_id` = :user_id AND `archived` = 1");
    $stmt->execute([':user_id' => tf_user_id()]);
    $counts['archived'] = (int) $stmt->fetchColumn();
    return $counts;
}

function tf_tasks_for_js(array $tasks): array {
    return array_map(function ($task) {
        return [
            'id' => (int) $task['id'],
            'title' => $task['title'],
            'date' => $task['due_date'],
            'status' => tf_status_slug($task['status']),
            'priority' => $task['priority'],
            'description' => $task['description'] ?? '',
        ];
    }, $tasks);
}


function tf_notification_data(): array {
    $tasks = tf_fetch_tasks(false);
    $today = date('Y-m-d');
    $overdue = [];
    $dueToday = [];
    $highPriority = [];
    $ids = [];

    foreach ($tasks as $task) {
        $status = $task['status'] ?? 'Pending';
        $isComplete = $status === 'Completed';
        $dueDate = $task['due_date'] ?? null;
        $id = isset($task['id']) ? (int) $task['id'] : 0;

        if ($dueDate && $dueDate < $today && !$isComplete) {
            $overdue[] = $task;
            if ($id > 0) $ids[$id] = true;
        }
        if ($dueDate === $today && !$isComplete) {
            $dueToday[] = $task;
            if ($id > 0) $ids[$id] = true;
        }
        if (($task['priority'] ?? '') === 'High' && !$isComplete) {
            $highPriority[] = $task;
            if ($id > 0) $ids[$id] = true;
        }
    }

    $items = [];
    if (count($overdue) > 0) {
        $items[] = [
            'icon' => 'bi-exclamation-triangle-fill',
            'label' => count($overdue) . ' overdue task' . (count($overdue) === 1 ? '' : 's'),
            'subtext' => 'Review tasks past their due date.',
            'href' => 'task-history.php'
        ];
    }
    if (count($dueToday) > 0) {
        $items[] = [
            'icon' => 'bi-calendar-check-fill',
            'label' => count($dueToday) . ' task' . (count($dueToday) === 1 ? '' : 's') . ' due today',
            'subtext' => 'Open today\'s tasks from your dashboard.',
            'href' => 'index.php'
        ];
    }
    if (count($highPriority) > 0) {
        $items[] = [
            'icon' => 'bi-flag-fill',
            'label' => count($highPriority) . ' high-priority task' . (count($highPriority) === 1 ? '' : 's'),
            'subtext' => 'Prioritize important unfinished tasks.',
            'href' => 'task-history.php'
        ];
    }

    return [
        'count' => count($ids),
        'items' => $items,
    ];
}
