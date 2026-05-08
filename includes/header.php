<?php
require_once __DIR__ . '/../auth/auth.php';

$pageTitle = isset($pageTitle) ? $pageTitle : 'Dashboard';
$publicPage = isset($publicPage) ? (bool)$publicPage : false;

if (!$publicPage) {
    require_login();
}

if (!isset($basePath)) {
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
    $scriptDir = basename(dirname($scriptName));
    $basePath = ($scriptDir === 'auth') ? '../' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($pageTitle); ?> - Luisa's Flow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="<?php echo h($basePath); ?>assets/css/style.css">
</head>
<body>
