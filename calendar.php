<?php
$pageTitle = 'Full Calendar';
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
require_once __DIR__ . '/includes/task-utils.php';

$tasks = tf_fetch_tasks(false);
?>

<div class="page-header">
    <div>
        <h1>Calendar</h1>
        <p>View your own tasks by due date. Add a task to place it on the calendar.</p>
    </div>
</div>

<div class="calendar-legend">
    <span class="badge ev-pending">Pending</span>
    <span class="badge ev-inprogress">In Progress</span>
    <span class="badge ev-completed">Completed</span>
    <span class="badge ev-overdue">Overdue</span>
</div>

<div class="card calendar-card">
    <div class="card-header calendar-card-header">
        <span><i class="bi bi-calendar3" style="color:var(--primary);margin-right:6px;"></i>Task Calendar</span>
        <div class="calendar-controls">
            <button class="btn btn-outline btn-sm" id="fullCalPrev" type="button"><i class="bi bi-chevron-left"></i></button>
            <span id="fullCalMonthLabel"></span>
            <button class="btn btn-outline btn-sm" id="fullCalNext" type="button"><i class="bi bi-chevron-right"></i></button>
        </div>
    </div>
    <div class="card-body">
        <?php if (count($tasks) === 0): ?>
            <div class="empty-state calendar-empty-state">
                <i class="bi bi-calendar-plus"></i>
                <h3>No tasks on your calendar yet</h3>
                <p>Tasks with due dates will appear here after you create them.</p>
                <a href="add-task.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Task</a>
            </div>
        <?php endif; ?>
        <div id="fullCalendarGrid"></div>
    </div>
</div>

<script>
    window.TASKFLOW_TASKS = <?php echo json_encode(tf_tasks_for_js($tasks), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
</script>

<?php include('includes/footer.php'); ?>
