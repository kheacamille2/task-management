<?php
require_once __DIR__ . '/auth.php';
redirect_if_authenticated('../index.php');

$pageTitle = 'Login';
$publicPage = true;
$basePath = '../';
include(__DIR__ . '/../includes/header.php');

$next = safe_redirect_target(isset($_GET['next']) ? $_GET['next'] : '../index.php', '../index.php');
$error = isset($_GET['error']) ? $_GET['error'] : '';
$loggedOut = isset($_GET['logged_out']);
$message = '';
$messageType = '';

if ($loggedOut) {
    $message = 'You have been logged out successfully.';
    $messageType = 'success';
} elseif ($error === 'missing') {
    $message = 'Please enter your username and password.';
    $messageType = 'danger';
} elseif ($error === 'invalid') {
    $message = 'Invalid username or password.';
    $messageType = 'danger';
} elseif ($error === 'db') {
    $message = 'Login is unavailable. Please check the database connection and users table.';
    $messageType = 'danger';
}
?>

<div id="main-wrapper" style="margin-left:0;align-items:center;justify-content:center;background:linear-gradient(135deg,#1e3a5f 0%,#3b8dd5 100%);display:flex;">
    <div class="login-card">
        <div class="login-logo">
            <h2><i class="bi bi-check2-square"></i> Luisa's Flow</h2>
            <p>Sign in to your account</p>
        </div>

        <?php if ($message !== ''): ?>
            <div class="alert alert-<?php echo h($messageType); ?>" style="margin-bottom:16px;padding:10px 12px;border-radius:8px;font-size:0.85rem;<?php echo $messageType === 'success' ? 'background:#e9f7ef;color:#1e7e34;border:1px solid #b7e4c7;' : 'background:#fdecea;color:#b02a37;border:1px solid #f5c2c7;'; ?>">
                <?php echo h($message); ?>
            </div>
        <?php endif; ?>

        <form action="login_handler.php" method="POST" autocomplete="on">
            <input type="hidden" name="next" value="<?php echo h($next); ?>">
            <div class="form-group">
                <label class="form-label">Username or Email</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username or email" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div style="position:relative;">
                    <input type="password" id="passwordField" name="password" class="form-control" placeholder="Enter your password" required style="padding-right:40px;">
                    <button type="button" onclick="togglePass()" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);">
                        <i class="bi bi-eye-fill" id="eyeIcon"></i>
                    </button>
                </div>
            </div>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:0.8rem;">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="checkbox" name="remember" value="1" style="accent-color:var(--primary);"> Remember me
                </label>
                <a href="#" style="color:var(--primary);">Forgot password?</a>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>
        </form>
    </div>
</div>

<script>
function togglePass() {
    const f = document.getElementById('passwordField');
    const i = document.getElementById('eyeIcon');
    if (f.type === 'password') { f.type = 'text'; i.className = 'bi bi-eye-slash-fill'; }
    else { f.type = 'password'; i.className = 'bi bi-eye-fill'; }
}
</script>
<style>
body { display:flex; background:linear-gradient(135deg,#1e3a5f 0%,#3b8dd5 100%); }
.login-card { background:#fff; border-radius:16px; padding:40px 36px; width:400px; max-width:95vw; box-shadow:0 20px 60px rgba(0,0,0,0.25); margin:auto; }
.login-logo { text-align:center; margin-bottom:28px; }
.login-logo h2 { color:#2a6faa; font-size:1.8rem; font-weight:700; }
.login-logo p { color:#6c757d; font-size:0.85rem; margin-top:4px; }
</style>
</body></html>
