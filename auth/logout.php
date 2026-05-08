<?php
require_once __DIR__ . '/auth.php';

logout_user();
header('Location: login.php?logged_out=1');
exit;
