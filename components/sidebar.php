<?php

require_once __DIR__ . '/branding.php';

$isAdminArea = $sidebarMode === 'admin';

$prefix = $isAdminArea ? '../' : '';

$currentPage = basename($_SERVER['SCRIPT_NAME']);

ob_start();

include __DIR__ . '/account_details.php';

$accountHtml = ob_get_clean();

$isAdministrator = isset($account['role']) &&
    $account['role'] === 'admin';

$icons = [
    'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',

    'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8"/>',

    'queue' => '<path d="m12 2 10 5-10 5L2 7zM2 12l10 5 10-5M2 17l10 5 10-5"/>',

    'history' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l4 2"/>',

    'settings' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v4M12 18v4M2 12h4M18 12h4M5 5l3 3M16 16l3 3M5 19l3-3M16 8l3-3"/>',

    'logout' => '<path d="M10 17l5-5-5-5M15 12H3M14 3h6v18h-6"/>',

    'back' => '<path d="m12 19-7-7 7-7M5 12h15"/>',

    'user' => '<circle cx="12" cy="7" r="4"/><path d="M4 22v-3a8 8 0 0 1 16 0v3"/>'
];

$makeIcon = function ($name) use ($icons) {
    return '<svg class="cp-nav-icon" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round"
        aria-hidden="true">' . $icons[$name] . '</svg>';
};

$links = $isAdminArea ? [
    ['dashboard.php', 'Dashboard', 'dashboard'],
    ['requests.php', 'Manage Requests', 'file'],
    ['../dashboard.php', 'Student View', 'user']
] : [
    ['dashboard.php', 'Dashboard', 'dashboard'],
    ['submit_request.php', 'Submit Request', 'file'],
    ['queue.php', 'Queue Monitor', 'queue'],
    ['history.php', 'Transaction History', 'history']
];

?>

<div class="cp-sidebar-brand">

    <img src="<?= htmlspecialchars(campusLogo($prefix), ENT_QUOTES, 'UTF-8') ?>"
         alt="Campus Prints logo">

    <div>
        

        <?php if ($isAdminArea): ?>
            <small>Administrator</small>
        <?php endif; ?>
    </div>

</div>

<nav class="cp-sidebar-nav" aria-label="Main navigation">

    <?php foreach ($links as $link): ?>

        <?php
        $active = $link[0] === $currentPage;
        ?>

        <a href="<?= htmlspecialchars($link[0], ENT_QUOTES, 'UTF-8') ?>"
           class="cp-nav-link <?= $active ? 'cp-active' : '' ?>"
           <?= $active ? 'aria-current="page"' : '' ?>>

            <?= $makeIcon($link[2]) ?>

            <span><?= htmlspecialchars($link[1], ENT_QUOTES, 'UTF-8') ?></span>

        </a>

    <?php endforeach; ?>

</nav>

<div class="cp-sidebar-footer">

    <?php if ($isAdminArea && $isAdministrator): ?>

        <a href="users.php"
   class="cp-nav-link <?= $currentPage === 'users.php' ? 'cp-active' : '' ?>">

    <svg class="cp-nav-icon"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="1.8"
         stroke-linecap="round"
         stroke-linejoin="round"
         aria-hidden="true">

        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M22 21v-2a4 4 0 0 0-3-3.9"/>
        <path d="M16 3.1a4 4 0 0 1 0 7.8"/>

    </svg>

    <span>User Management</span>

</a>
<a href="settings.php"
           class="cp-nav-link <?= $currentPage === 'settings.php' ? 'cp-active' : '' ?>">

            <?= $makeIcon('settings') ?>

            <span>System Settings</span>

        </a>

    <?php elseif ($isAdministrator): ?>

        <a href="admin/dashboard.php"
           class="cp-nav-link cp-return-admin">

            <?= $makeIcon('back') ?>

            <span>Return to Admin</span>

        </a>

    <?php endif; ?>

    <div class="cp-profile">

        <?= $accountHtml ?>

    </div>

    <a href="<?= $prefix ?>logout.php"
       class="cp-nav-link cp-logout">

        <?= $makeIcon('logout') ?>

        <span>Logout</span>

    </a>

</div>