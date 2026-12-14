<?php
session_start();

require __DIR__ . '/../config/database.php';

header('Cache-Control: no-store, private');

$adminId = (int) ($_SESSION['user_id'] ?? 0);

$stmt = $conn->prepare(
    'SELECT role FROM users WHERE id = ? LIMIT 1'
);

$stmt->bind_param('i', $adminId);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$admin || $admin['role'] !== 'admin') {
    http_response_code(403);
    exit('Access denied. Administrators only.');
}

function cpEscape($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function cpDisplay($value) {
    return $value === null || trim((string) $value) === ''
        ? 'Not provided'
        : (string) $value;
}

// Check whether registration date is available.

$dateColumn = $conn->query(
    "SHOW COLUMNS FROM users LIKE 'created_at'"
);

$hasDate = $dateColumn && $dateColumn->num_rows > 0;

$dateSelect = $hasDate ? ', created_at' : '';

// Account statistics.

$stats = $conn->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(
            google_id IS NOT NULL AND google_id <> ''
        ), 0) AS google_accounts,
        COALESCE(SUM(
            google_id IS NULL OR google_id = ''
        ), 0) AS regular_accounts
     FROM users
     WHERE role <> 'admin'"
)->fetch_assoc();

// Search registered users.

$search = is_string($_GET['search'] ?? null)
    ? trim($_GET['search'])
    : '';

$search = substr($search, 0, 150);

$like = '%' . $search . '%';

$sql = "SELECT id, fullname, student_id, email,
               contact_number, role,
               CASE WHEN google_id IS NOT NULL
                    AND google_id <> ''
                    THEN 'Google'
                    ELSE 'Email and password'
               END AS login_method
               $dateSelect
        FROM users
        WHERE role <> 'admin'
          AND (
              fullname LIKE ?
              OR student_id LIKE ?
              OR email LIKE ?
              OR contact_number LIKE ?
          )
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    'ssss',
    $like,
    $like,
    $like,
    $like
);

$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Retrieve selected profile securely.

$profile = null;

$profileId = filter_input(
    INPUT_GET,
    'view',
    FILTER_VALIDATE_INT
);

if ($profileId && $profileId > 0) {

    $stmt = $conn->prepare(
        "SELECT id, fullname, student_id, email,
                contact_number, role,
                CASE WHEN google_id IS NOT NULL
                     AND google_id <> ''
                     THEN 'Google'
                     ELSE 'Email and password'
                END AS login_method
                $dateSelect
         FROM users
         WHERE id = ? AND role <> 'admin'
         LIMIT 1"
    );

    $stmt->bind_param('i', $profileId);
    $stmt->execute();
    $profile = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<title>User Management | Campus Prints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link rel="stylesheet"
      href="../components/sidebar.css?v=5">

<style>

body {
    margin: 0;
    background: #f4f7fc;
    color: #192b57;
    font-family: 'Segoe UI', Arial, sans-serif;
}

.users-main {
    padding: 35px;
    min-width: 0;
}

.page-title {
    font-size: 28px;
    font-weight: 800;
}

.cp-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(25,43,87,.05);
    padding: 24px;
}

.stat-label {
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
}

.stat-value {
    color: #192b57;
    font-size: 32px;
    font-weight: 800;
    margin-top: 8px;
}

.search-input {
    min-height: 45px;
    border: 1px solid #dce5f2;
    border-radius: 9px;
    background: #f8fafc;
}

.users-table th {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    padding: 15px 12px;
    background: #f8fafc;
    white-space: nowrap;
}

.users-table td {
    padding: 17px 12px;
    vertical-align: middle;
    font-size: 13px;
    border-color: #edf0f6;
}

.user-avatar {
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #e5edff;
    color: #192b57;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.user-name {
    font-weight: 700;
    color: #192b57;
}

.user-email {
    color: #64748b;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.method-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 7px;
    background: #edf3ff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 600;
}

.view-button {
    border: 1px solid #dce5f2;
    color: #192b57;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    padding: 9px 13px;
    white-space: nowrap;
}

.view-button:hover {
    background: #192b57;
    color: white;
}

.profile-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(10,20,45,.55);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 18px;
}

.profile-modal {
    background: #fff;
    width: 100%;
    max-width: 560px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 18px;
    padding: 27px;
    box-shadow: 0 20px 60px rgba(0,0,0,.15);
}

.profile-avatar {
    width: 76px;
    height: 76px;
    background: #192b57;
    color: #fff;
    font-size: 30px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0 auto 15px;
}

.profile-field {
    display: grid;
    grid-template-columns: 140px minmax(0,1fr);
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #edf0f6;
    font-size: 13px;
}

.profile-field span {
    color: #64748b;
}

.profile-field strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.cp-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 24px;
}

.cp-mobile-toggle {
    display: none;
}

body.adnu-dark {
    background: #101827;
    color: #f1f5f9;
}

body.adnu-dark .cp-card,
body.adnu-dark .profile-modal {
    background: #1e293b;
    border-color: #334155;
}

body.adnu-dark .user-name,
body.adnu-dark .stat-value {
    color: #f1f5f9;
}

body.adnu-dark .text-muted,
body.adnu-dark .stat-label,
body.adnu-dark .user-email,
body.adnu-dark .profile-field span {
    color: #a8b5ca !important;
}

body.adnu-dark .users-table {
    --bs-table-bg: #1e293b;
    --bs-table-color: #f1f5f9;
    --bs-table-border-color: #334155;
}

body.adnu-dark .users-table th {
    background: #26364d;
    color: #cbd5e1;
}

body.adnu-dark .search-input {
    background: #26364d;
    color: white;
    border-color: #475569;
}

body.adnu-dark .search-input::placeholder {
    color: #a8b5ca;
}

body.adnu-dark .view-button {
    color: white;
    border-color: #475569;
}

body.adnu-dark .profile-field,
body.adnu-dark .users-table td {
    border-color: #334155;
}

@media(max-width: 767.98px) {

    .users-main {
        padding: 20px 15px;
    }

    .cp-card {
        padding: 17px;
    }

    .cp-mobile-toggle {
        display: inline-block;
    }

    #usersSidebar {
        display: none !important;
    }

    #usersSidebar.is-open {
        display: flex !important;
        position: fixed;
        inset: 0 auto 0 0;
        width: min(300px, 85vw);
        height: 100dvh;
        z-index: 1900;
        overflow-y: auto;
        box-shadow: 0 0 0 100vmax rgba(0,0,0,.45);
    }

    .stat-value {
        font-size: 25px;
    }

    .profile-modal {
        padding: 20px;
    }

    .profile-field {
        grid-template-columns: 105px minmax(0,1fr);
    }
}

</style>
<link rel="stylesheet" href="../components/mobile-app.css?v=2">
<script defer src="../components/mobile-app.js?v=2"></script>
</head>

<body>

<div class="container-fluid">

<div class="row">

<aside id="usersSidebar"
       class="col-md-2 cp-unified-sidebar">

<button type="button"
        id="closeSidebar"
        class="btn btn-outline-light cp-mobile-toggle mt-3">
    Close menu
</button>

<?php
$sidebarMode = 'admin';
include __DIR__ . '/../components/sidebar.php';
?>

</aside>

<main class="col-md-10 users-main">

<div class="cp-topbar">

<button type="button"
        id="openSidebar"
        class="btn btn-outline-secondary cp-mobile-toggle"
        aria-controls="usersSidebar"
        aria-expanded="false">
    Menu
</button>

<div class="ms-auto">

<button type="button"
        id="themeToggle"
        class="btn btn-outline-secondary btn-sm">
    Dark Mode
</button>

</div>
</div>

<h2 class="page-title">User Management</h2>

<p class="text-muted mb-4">
    View registered Campus Prints users and their information.
</p>

<div class="row g-3 mb-4">

<?php foreach ([
    'Total Users' => $stats['total'],
    'Google Accounts' => $stats['google_accounts'],
    'Regular Accounts' => $stats['regular_accounts']
] as $label => $value): ?>

<div class="col-12 col-sm-4">

<div class="cp-card h-100">

<div class="stat-label">
    <?= cpEscape($label) ?>
</div>

<div class="stat-value">
    <?= (int) $value ?>
</div>

</div>
</div>

<?php endforeach; ?>

</div>

<div class="cp-card">

<h5 class="fw-bold mb-3">Registered Users</h5>

<form method="GET" class="d-flex gap-2 mb-4">

<input type="search"
       name="search"
       class="form-control search-input"
       value="<?= cpEscape($search) ?>"
       placeholder="Search name, Student ID or email">

<button class="btn btn-primary px-3">
    Search
</button>

<?php if ($search !== ''): ?>
<a href="users.php"
   class="btn btn-outline-secondary">
    Clear
</a>
<?php endif; ?>

</form>

<div class="table-responsive">

<table class="table users-table align-middle mb-0">

<thead>
<tr>
    <th>Full Name</th>
    <th>Student ID</th>
    <th>Contact Number</th>
    <th>Registration Method</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

<?php if (!$users): ?>

<tr>
<td colspan="5" class="text-center py-5 text-muted">
    No registered users found.
</td>
</tr>

<?php endif; ?>

<?php foreach ($users as $row): ?>

<tr>

<td>
<div class="d-flex align-items-center gap-3">

<div class="user-avatar">
    <?= cpEscape(
        mb_strtoupper(
            mb_substr($row['fullname'], 0, 1)
        )
    ) ?>
</div>

<div>

<div class="user-name">
    <?= cpEscape($row['fullname']) ?>
</div>

<div class="user-email">
    <?= cpEscape($row['email']) ?>
</div>

</div>
</div>
</td>

<td><?= cpEscape(cpDisplay($row['student_id'])) ?></td>

<td><?= cpEscape(cpDisplay($row['contact_number'])) ?></td>

<td>
<span class="method-badge">
    <?= cpEscape($row['login_method']) ?>
</span>
</td>

<td>

<a class="btn view-button"
   href="?<?= cpEscape(http_build_query([
       'search' => $search,
       'view' => $row['id']
   ])) ?>">
    View Profile
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<div class="text-muted small mt-3">
    Showing <?= count($users) ?> user(s)
</div>

</div>

</main>
</div>
</div>

<?php if ($profile): ?>

<div class="profile-overlay">

<section class="profile-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="profileTitle"
         tabindex="-1">

<div class="d-flex justify-content-between align-items-center mb-4">

<h5 id="profileTitle" class="fw-bold mb-0">
    User Information
</h5>

<a href="?<?= cpEscape(http_build_query([
    'search' => $search
])) ?>"
   class="btn btn-outline-secondary btn-sm">
    Close
</a>

</div>

<div class="text-center mb-4">

<div class="profile-avatar">
    <?= cpEscape(
        mb_strtoupper(
            mb_substr($profile['fullname'], 0, 1)
        )
    ) ?>
</div>

<h4 class="fw-bold">
    <?= cpEscape($profile['fullname']) ?>
</h4>

<p class="text-muted">
    Campus Prints User
</p>

</div>

<?php

$fields = [
    'User ID' => $profile['id'],
    'Full Name' => $profile['fullname'],
    'Student ID' => $profile['student_id'],
    'Email Address' => $profile['email'],
    'Contact Number' => $profile['contact_number'],
    'Account Role' => ucfirst($profile['role']),
    'Registration Method' => $profile['login_method']
];

if ($hasDate) {
    $fields['Date Registered'] = $profile['created_at'];
}

foreach ($fields as $label => $value):
?>

<div class="profile-field">

<span><?= cpEscape($label) ?></span>

<strong>
    <?= cpEscape(cpDisplay($value)) ?>
</strong>

</div>

<?php endforeach; ?>

<a href="?<?= cpEscape(http_build_query([
    'search' => $search
])) ?>"
   class="btn btn-primary w-100 mt-4">

    Close Profile

</a>

</section>
</div>

<?php endif; ?>

<script>

const themeButton =
    document.getElementById('themeToggle');

function updateTheme() {

    const dark =
        localStorage.getItem('adnu-prints-theme') === 'dark';

    document.body.classList.toggle('adnu-dark', dark);

    themeButton.textContent =
        dark ? 'Light Mode' : 'Dark Mode';
}

themeButton.addEventListener('click', function () {

    const dark =
        !document.body.classList.contains('adnu-dark');

    localStorage.setItem(
        'adnu-prints-theme',
        dark ? 'dark' : 'light'
    );

    updateTheme();
});

updateTheme();

const sidebar =
    document.getElementById('usersSidebar');

const openButton =
    document.getElementById('openSidebar');

const closeButton =
    document.getElementById('closeSidebar');

function closeMenu() {
    sidebar.classList.remove('is-open');
    openButton.setAttribute('aria-expanded', 'false');
}

openButton.addEventListener('click', function () {
    sidebar.classList.add('is-open');
    openButton.setAttribute('aria-expanded', 'true');
    closeButton.focus();
});

closeButton.addEventListener('click', function () {
    closeMenu();
    openButton.focus();
});

const modal = document.querySelector('.profile-modal');

if (modal) {
    modal.focus();
}

document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

        if (modal) {
            window.location.href =
                modal.querySelector('a').href;
        } else {
            closeMenu();
        }
    }
});

</script>

</body>
</html>