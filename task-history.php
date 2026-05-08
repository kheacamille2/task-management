<?php
$pageTitle = 'Task History';
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
require_once __DIR__ . '/includes/task-utils.php';

$showArchived = isset($_GET['view']) && $_GET['view'] === 'archived';
$tasks = tf_fetch_tasks($showArchived);
$counts = tf_task_counts();
?>

<div class="page-header">
    <div>
        <h1>Task History</h1>
        <p><?php echo $showArchived ? 'Archived tasks are stored here and can be restored anytime.' : 'Manage the tasks you created.'; ?></p>
    </div>
</div>

<?php if (isset($_GET['created'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Task added successfully.</div>
<?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-success"><i class="bi bi-check-circle"></i> Task updated successfully.</div>
<?php elseif (isset($_GET['finished']) || isset($_GET['archived'])): ?>
    <div class="alert alert-success"><i class="bi bi-check2-circle"></i> Task finished successfully.</div>
<?php elseif (isset($_GET['restored'])): ?>
    <div class="alert alert-success"><i class="bi bi-arrow-counterclockwise"></i> Task restored successfully.</div>
<?php endif; ?>

<div class="history-toolbar card">
    <div class="card-body">
        <div class="history-toolbar-inner">
            <div class="view-switcher">
                <a href="task-history.php" class="btn <?php echo !$showArchived ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                    <i class="bi bi-list-check"></i> Active <span class="pill-count"><?php echo (int) $counts['total']; ?></span>
                </a>
                <a href="task-history.php?view=archived" class="btn <?php echo $showArchived ? 'btn-primary' : 'btn-outline'; ?> btn-sm">
                    <i class="bi bi-archive"></i> Archived <span class="pill-count"><?php echo (int) $counts['archived']; ?></span>
                </a>
            </div>
            <div class="search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="histSearch" class="form-control" placeholder="Search tasks..." oninput="filterHistory()">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span><i class="bi <?php echo $showArchived ? 'bi-archive' : 'bi-table'; ?>" style="color:var(--primary);margin-right:6px;"></i><?php echo $showArchived ? 'Archived Tasks' : 'Active Tasks'; ?></span>
        <span id="visibleTaskCount" style="font-size:0.8rem;color:var(--text-muted);font-weight:400;"><?php echo count($tasks); ?> task<?php echo count($tasks) === 1 ? '' : 's'; ?></span>
    </div>
    <div class="card-body" style="padding:0;">
        <?php if (count($tasks) === 0): ?>
            <div class="empty-state">
                <i class="bi <?php echo $showArchived ? 'bi-archive' : 'bi-inbox'; ?>"></i>
                <h3><?php echo $showArchived ? 'No archived tasks' : 'No tasks yet'; ?></h3>
                <p><?php echo $showArchived ? 'Archived tasks will appear here.' : 'Create your first task and it will show up in this list and on the calendar.'; ?></p>
                <?php if (!$showArchived): ?>
                    <a href="add-task.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Task</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="tf-table task-table" id="historyTable">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Due Date</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr data-status="<?php echo h(tf_status_slug($task['status'])); ?>" data-priority="<?php echo h($task['priority']); ?>">
                                <td>
                                    <strong><?php echo h($task['title']); ?></strong>
                                    <?php if (!empty($task['description'])): ?>
                                        <small><?php echo h($task['description']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo h(tf_format_date($task['due_date'] ?? null)); ?></td>
                                <td><span class="badge <?php echo h(tf_badge_priority($task['priority'])); ?>"><?php echo h($task['priority']); ?></span></td>
                                <td><span class="badge <?php echo h(tf_badge_status($task['status'])); ?>"><?php echo h($task['status']); ?></span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button type="button" class="btn btn-outline btn-sm task-view-btn"
                                            data-title="<?php echo h($task['title']); ?>"
                                            data-description="<?php echo h($task['description'] ?? ''); ?>"
                                            data-date="<?php echo h(tf_format_date($task['due_date'] ?? null)); ?>"
                                            data-priority="<?php echo h($task['priority']); ?>"
                                            data-status="<?php echo h($task['status']); ?>">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                        <a href="add-task.php?id=<?php echo (int) $task['id']; ?>" class="btn btn-outline btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                                        <form action="archive-task.php" method="POST" onsubmit="return confirm('<?php echo $showArchived ? 'Restore this task?' : 'Finish this task?'; ?>');">
                                            <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                                            <input type="hidden" name="mode" value="<?php echo $showArchived ? 'restore' : 'archive'; ?>">
                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi <?php echo $showArchived ? 'bi-arrow-counterclockwise' : 'bi-check2-circle'; ?>"></i> <?php echo $showArchived ? 'Restore' : 'Finish'; ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal-overlay" id="viewTaskModal">
    <div class="modal-box">
        <div class="modal-header">
            <h4><i class="bi bi-eye" style="color:var(--primary);margin-right:6px;"></i>Task Details</h4>
            <button class="modal-close" data-modal-close>&times;</button>
        </div>
        <div class="task-detail-list">
            <div>
                <span>Title</span>
                <p id="modalTaskTitle"></p>
            </div>
            <div class="form-row">
                <div>
                    <span>Status</span>
                    <p id="modalTaskStatus"></p>
                </div>
                <div>
                    <span>Priority</span>
                    <p id="modalTaskPriority"></p>
                </div>
            </div>
            <div>
                <span>Due date</span>
                <p id="modalTaskDate"></p>
            </div>
            <div>
                <span>Description</span>
                <p id="modalTaskDescription"></p>
            </div>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <button class="btn btn-outline btn-sm" data-modal-close>Close</button>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
