<?php
$pageTitle = 'Add Task';
include('includes/header.php');
include('includes/sidebar.php');
include('includes/navbar.php');
require_once __DIR__ . '/includes/task-utils.php';

$taskId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$task = $taskId > 0 ? tf_fetch_task($taskId) : null;
$isEdit = (bool) $task;
$pageHeading = $isEdit ? 'Edit Task' : 'Add Task';
$actionLabel = $isEdit ? 'Update Task' : 'Save Task';
$titleValue = $isEdit ? $task['title'] : '';
$descValue = $isEdit ? ($task['description'] ?? '') : '';
$dateValue = $isEdit ? ($task['due_date'] ?? '') : '';
$priorityValue = $isEdit ? ($task['priority'] ?? 'Medium') : 'Medium';
$statusValue = $isEdit ? ($task['status'] ?? 'Pending') : 'Pending';
?>

<div class="page-header">
    <div>
        <h1><?php echo h($pageHeading); ?></h1>
        <p>Only the important details are required. You can add more information later.</p>
    </div>
    <a href="task-history.php" class="btn btn-outline"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> Please enter a task title.</div>
<?php endif; ?>

<div class="simple-form-wrap">
    <div class="card simple-task-card">
        <div class="card-header">
            <span><i class="bi bi-check2-square" style="color:var(--primary);margin-right:6px;"></i>Task Details</span>
        </div>
        <div class="card-body">
            <form action="save-task.php" method="POST" class="simple-task-form">
                <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Task title <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="title" class="form-control form-control-lg" placeholder="Example: Finish report" value="<?php echo h($titleValue); ?>" required autofocus>
                </div>

                <div class="form-row compact-form-row">
                    <div class="form-group">
                        <label class="form-label">Due date</label>
                        <input type="date" name="due_date" class="form-control" value="<?php echo h($dateValue); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select name="priority" class="form-select">
                            <?php foreach (['Low', 'Medium', 'High'] as $priority): ?>
                                <option value="<?php echo h($priority); ?>" <?php echo $priorityValue === $priority ? 'selected' : ''; ?>><?php echo h($priority); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <?php if ($isEdit): ?>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <?php foreach (['Pending', 'In Progress', 'Completed', 'Overdue'] as $status): ?>
                                <option value="<?php echo h($status); ?>" <?php echo $statusValue === $status ? 'selected' : ''; ?>><?php echo h($status); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="status" value="Pending">
                <?php endif; ?>

                <details class="optional-details" <?php echo $descValue !== '' ? 'open' : ''; ?>>
                    <summary><i class="bi bi-plus-circle"></i> Add optional note</summary>
                    <div class="form-group" style="margin-top:12px;">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Add notes, instructions, or reminders..."><?php echo h($descValue); ?></textarea>
                    </div>
                </details>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle"></i> <?php echo $isEdit ? 'Update Task' : 'Finish Task'; ?></button>
                    <a href="task-history.php" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
