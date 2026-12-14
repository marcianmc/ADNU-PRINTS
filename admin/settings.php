<?php
session_start();

require __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../components/branding.php';

$id = (int) ($_SESSION['user_id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT role FROM users WHERE id = ? LIMIT 1"
);

$stmt->bind_param('i', $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user || $user['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied.');
}

if (empty($_SESSION['branding_csrf'])) {
    $_SESSION['branding_csrf'] = bin2hex(random_bytes(32));
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $csrf = $_POST['csrf'] ?? '';

        if (!is_string($csrf) ||
            !hash_equals($_SESSION['branding_csrf'], $csrf)) {
            throw new RuntimeException('Invalid request.');
        }

        $type = $_POST['logo_type'] ?? '';

        if (!in_array($type, ['auth', 'sidebar'], true)) {
            throw new RuntimeException('Invalid logo type.');
        }

        $file = $_FILES['logo'] ?? null;

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Please select an image.');
        }

        if ($file['size'] > 2097152 ||
            !is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Invalid file or file exceeds 2 MB.');
        }

        $info = @getimagesize($file['tmp_name']);

        if (!$info ||
            $info[0] > 2000 ||
            $info[1] > 2000 ||
            !in_array($info['mime'], [
                'image/png',
                'image/jpeg',
                'image/webp'
            ], true)) {
            throw new RuntimeException('Invalid image format or dimensions.');
        }

        if (!function_exists('imagecreatefromstring')) {
            throw new RuntimeException('PHP GD extension is unavailable.');
        }

        $image = @imagecreatefromstring(
            file_get_contents($file['tmp_name'])
        );

        if (!$image) {
            throw new RuntimeException('Unable to process image.');
        }

        $directory = __DIR__ . '/../assets/branding/';

        if (!is_dir($directory) || !is_writable($directory)) {
            imagedestroy($image);
            throw new RuntimeException('Branding folder is unavailable.');
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $temp = tempnam($directory, 'logo-');

        if ($temp === false) {
            imagedestroy($image);
            throw new RuntimeException('Unable to create temporary file.');
        }

        $saved = imagepng($image, $temp);
        imagedestroy($image);

        if (!$saved ||
            !rename($temp, $directory . $type . '-logo.png')) {
            @unlink($temp);
            throw new RuntimeException('Unable to save logo.');
        }

        $message = 'Logo updated successfully!';
        $success = true;

    } catch (Throwable $e) {

        $message = $e instanceof RuntimeException
            ? $e->getMessage()
            : 'Unable to update logo.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>System Settings | Campus Prints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet" href="../components/sidebar.css?v=4">

<style>

body {
    margin: 0;
    background: #f4f7fc;
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #192b57;
}

.settings-main {
    padding: 35px;
}

.settings-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 15px;
    padding: 25px;
    height: 100%;
    box-shadow: 0 5px 20px rgba(25,43,87,.05);
}

.logo-preview {
    width: 120px;
    height: 120px;
    object-fit: contain;
}

.logo-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 160px;
    background: #f4f7fc;
    border-radius: 12px;
    margin: 20px 0;
}

.sidebar-preview {
    background: #192b57;
}

.settings-card h5 {
    font-weight: 700;
}

.btn-primary {
    background: #2563eb;
    border: none;
    padding: 12px;
    border-radius: 9px;
    font-weight: 600;
}

@media (max-width: 767px) {
    .settings-main {
        padding: 20px;
    }
}

</style>
<style id="campus-logo-preview-v4">
.logo-preview {
    width: 280px !important;
    max-width: 100% !important;
    height: auto !important;
    aspect-ratio: 687 / 263;
    object-fit: contain !important;
}

.logo-container {
    padding: 20px;
}
</style>
<link rel="stylesheet" href="../components/mobile-app.css?v=2">
<script defer src="../components/mobile-app.js?v=2"></script>
</head>

<body>

<div class="container-fluid">
<div class="row">

<aside class="col-md-2 cp-unified-sidebar">

<?php
$sidebarMode = 'admin';
include __DIR__ . '/../components/sidebar.php';
?>

</aside>

<main class="col-md-10 settings-main">

<h2 class="fw-bold">System Settings</h2>

<p class="text-muted mb-4">
    Manage your Campus Prints branding.
</p>

<?php if ($message !== ''): ?>

<div class="alert alert-<?=
    $success ? 'success' : 'danger'
?>">
    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
</div>

<?php endif; ?>

<div class="row g-4">

<?php foreach ([
    'auth' => [
        'Login and Registration Logo',
        'Displayed on the login and create account pages.'
    ],
    'sidebar' => [
        'User and Admin Sidebar Logo',
        'Displayed throughout authenticated system pages.'
    ]
] as $type => $details): ?>

<div class="col-lg-6">

<div class="settings-card">

<h5><?= htmlspecialchars($details[0]) ?></h5>

<p class="text-muted small">
    <?= htmlspecialchars($details[1]) ?>
</p>

<div class="logo-container <?=
    $type === 'sidebar' ? 'sidebar-preview' : ''
?>">

<img class="logo-preview"
     src="<?= htmlspecialchars(
         campusLogo('../', $type),
         ENT_QUOTES,
         'UTF-8'
     ) ?>"
     alt="Campus Prints logo">

</div>

<form method="POST" enctype="multipart/form-data">

<input type="hidden"
       name="csrf"
       value="<?= htmlspecialchars(
           $_SESSION['branding_csrf'],
           ENT_QUOTES,
           'UTF-8'
       ) ?>">

<input type="hidden"
       name="logo_type"
       value="<?= htmlspecialchars($type) ?>">

<label class="form-label fw-semibold">
    Upload New Logo
</label>

<input type="file"
       name="logo"
       class="form-control"
       accept="image/png,image/jpeg,image/webp"
       required>

<small class="text-muted">
    PNG, JPG or WebP. Maximum 2 MB.
</small>

<button type="submit"
        class="btn btn-primary w-100 mt-4">
    Save Logo
</button>

</form>

</div>
</div>

<?php endforeach; ?>

</div>

</main>
</div>
</div>

</body>
</html>