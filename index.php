<?php
$pageTitle = 'Dashboard';
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
require_once __DIR__ . '/includes/task-utils.php';

$tasks = tf_fetch_tasks(false);
$counts = tf_task_counts();
$today = date('Y-m-d');
$todayTasks = array_values(array_filter($tasks, function ($task) use ($today) {
    return isset($task['due_date']) && $task['due_date'] === $today;
}));
$listedTasks = array_slice($tasks, 0, 6);
?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p>Your task summary is based only on the tasks you add.</p>
    </div>
    <a href="add-task.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Task</a>
</div>

<?php if (isset($_GET['finished'])): ?>
    <div class="alert alert-success"><i class="bi bi-check2-circle"></i> Task finished successfully.</div>
<?php endif; ?>

<div class="row stat-row" style="margin-bottom:8px;">
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-card-checklist"></i></div>
            <div class="stat-info">
                <div class="stat-value" data-count="<?php echo (int) $counts['total']; ?>">0</div>
                <div class="stat-label">Total Tasks</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value" data-count="<?php echo (int) $counts['Completed']; ?>">0</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info">
                <div class="stat-value" data-count="<?php echo (int) $counts['Pending']; ?>">0</div>
                <div class="stat-label">Pending</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value" data-count="<?php echo (int) $counts['Overdue']; ?>">0</div>
                <div class="stat-label">Overdue</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-activity"></i></div>
            <div class="stat-info">
                <div class="stat-value" data-count="<?php echo (int) $counts['In Progress']; ?>">0</div>
                <div class="stat-label">In Progress</div>
            </div>
        </div>
    </div>
</div>

<?php if (count($tasks) === 0): ?>
    <div class="card">
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <h3>No task data yet</h3>
            <p>The dashboard, charts, and calendar will update once you add your own tasks.</p>
            <a href="add-task.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add First Task</a>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-4">
            <div class="card">
                <div class="card-header">
                    <span><i class="bi bi-pie-chart-fill" style="color:var(--primary);margin-right:6px;"></i>Task Status</span>
                </div>
                <div class="card-body chart-card-body">
                    <canvas id="taskStatusChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-8">
            <div class="card">
                <div class="card-header">
                    <span><i class="bi bi-calendar-week" style="color:var(--primary);margin-right:6px;"></i>Tasks by Due Date</span>
                </div>
                <div class="card-body chart-card-body">
                    <canvas id="weeklyTaskChart"></canvas>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-calendar-check-fill" style="color:var(--primary);margin-right:6px;"></i>Today's Tasks</span>
                <a href="add-task.php" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Add</a>
            </div>
            <div class="card-body">
                <?php if (count($todayTasks) === 0): ?>
                    <div class="mini-empty-state">No tasks due today.</div>
                <?php else: ?>
                    <?php foreach ($todayTasks as $task): ?>
                        <div class="task-list-item">
                            <span class="task-title"><?php echo h($task['title']); ?></span>
                            <div class="task-meta">
                                <span class="badge <?php echo h(tf_badge_status($task['status'])); ?>"><?php echo h($task['status']); ?></span>
                                <span class="badge <?php echo h(tf_badge_priority($task['priority'])); ?>"><?php echo h($task['priority']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <div style="margin-top:12px;">
                        <a href="task-history.php" class="btn btn-outline btn-sm"><i class="bi bi-list-ul"></i> View All Tasks</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-list-check" style="color:var(--primary);margin-right:6px;"></i>Listed Tasks</span>
                <a href="task-history.php" class="btn btn-outline btn-sm"><i class="bi bi-list-ul"></i> View All</a>
            </div>
            <div class="card-body dashboard-task-list">
                <?php if (count($listedTasks) === 0): ?>
                    <div class="mini-empty-state">No active listed tasks yet.</div>
                <?php else: ?>
                    <?php foreach ($listedTasks as $task): ?>
                        <div class="task-list-item task-list-item-action">
                            <div class="task-item-main">
                                <span class="task-title"><?php echo h($task['title']); ?></span>
                                <div class="task-meta">
                                    <span class="badge <?php echo h(tf_badge_status($task['status'])); ?>"><?php echo h($task['status']); ?></span>
                                    <span class="badge <?php echo h(tf_badge_priority($task['priority'])); ?>"><?php echo h($task['priority']); ?></span>
                                    <span class="task-date"><?php echo h(tf_format_date($task['due_date'] ?? null)); ?></span>
                                </div>
                            </div>
                            <form action="archive-task.php" method="POST" onsubmit="return confirm('Finish this task?');">
                                <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                                <input type="hidden" name="mode" value="archive">
                                <input type="hidden" name="return_to" value="index.php">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-check2-circle"></i> Finish
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($tasks) > count($listedTasks)): ?>
                        <div style="margin-top:12px;">
                            <a href="task-history.php" class="btn btn-outline btn-sm"><i class="bi bi-list-ul"></i> View remaining tasks</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <span><i class="bi bi-calendar3" style="color:var(--primary);margin-right:6px;"></i>Calendar Overview</span>
                <a href="calendar.php" class="btn btn-outline btn-sm"><i class="bi bi-arrows-fullscreen"></i> Full View</a>
            </div>
            <div class="card-body">
                <div class="cal-nav">
                    <button class="btn btn-outline btn-sm" id="miniCalPrev" type="button"><i class="bi bi-chevron-left"></i></button>
                    <h4 id="miniCalMonthLabel"></h4>
                    <button class="btn btn-outline btn-sm" id="miniCalNext" type="button"><i class="bi bi-chevron-right"></i></button>
                </div>
                <div id="miniCalendarGrid"></div>
            </div>
        </div>
    </div>
</div>

<script>
    window.TASKFLOW_TASKS = <?php echo json_encode(tf_tasks_for_js($tasks), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
</script>

<?php include('includes/footer.php'); ?>
