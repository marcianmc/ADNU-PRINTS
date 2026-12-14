<?php
require_once __DIR__ . '/components/branding.php';

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'config/database.php';

$user_id = $_SESSION['user_id'];

$total_requests = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM print_requests WHERE user_id='$user_id'"
    )
);

$pending_requests = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM print_requests
        WHERE user_id='$user_id'
        AND status='Pending'"
    )
);

$completed_requests = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM print_requests
        WHERE user_id='$user_id'
        AND status='Completed'"
    )
);

$latest_queue = mysqli_query(
    $conn,
    "SELECT queue_number
    FROM print_requests
    WHERE user_id='$user_id'
    ORDER BY id DESC
    LIMIT 1"
);

$queue_data = mysqli_fetch_assoc($latest_queue);

$current_queue = $queue_data['queue_number'] ?? '-';
?>

<!DOCTYPE html>
<html>
<head>

<title>CAMPUS PRINTS Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#eef2f7;
    font-family:'Segoe UI',sans-serif;
}

.sidebar{
    background:#062b78;
    min-height:100vh;
    color:white;
}

.logo{
    font-size:28px;
    font-weight:bold;
    padding:25px;
    border-bottom:1px solid rgba(255,255,255,.15);
}

.user-box{
    padding:20px;
    border-bottom:1px solid rgba(255,255,255,.15);
}

.user-box h5{
    margin:0;
}

.user-box small{
    color:#d6d6d6;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    transition:.3s;
}

.sidebar a:hover{
    background:#0d47c8;
}

.main{
    padding:30px;
}

.stat-card{
    border:none;
    border-radius:18px;
    box-shadow:0 3px 15px rgba(0,0,0,.08);
}

.stat-card .card-body{
    padding:25px;
}

.stat-card h2{
    margin-top:10px;
}

.queue-box{
    background:#0d47c8;
    color:white;
    border-radius:20px;
    padding:30px;
}

.queue-box h1{
    font-size:55px;
    font-weight:bold;
}

.request-card{
    background:white;
    border-radius:12px;
    padding:15px;
    margin-bottom:12px;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.badge-status{
    padding:8px 12px;
    border-radius:20px;
}

.quick-card{
    border:none;
    border-radius:15px;
}

.quick-card .btn{
    margin-bottom:10px;
}

@media(max-width:768px){

.sidebar{
    min-height:auto;
}

.logo{
    text-align:center;
}

.main{
    padding:15px;
}

.queue-box h1{
    font-size:35px;
}

}
</style>

<link rel="stylesheet" href="mobile.css?v=1">
<style>
/* ADNU DASHBOARD REDESIGN V1 */

body {
    background: #f4f7fc !important;
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #172445;
}

.sidebar {
    background: #192b57 !important;
}

.sidebar .logo {
    font-size: 20px;
    font-weight: 800;
    padding: 25px 18px;
}

.sidebar a {
    border-radius: 9px;
    margin: 5px 10px;
    padding: 14px 15px;
    font-size: 13px;
}

.sidebar a:hover,
.sidebar a[href="dashboard.php"] {
    background: #30477e;
}

.main {
    padding: 35px;
}

.main > h2 {
    color: #192b57;
    font-weight: 800;
}

.stat-card {
    border-radius: 14px;
    border: 1px solid #edf0f6;
    box-shadow: 0 5px 20px rgba(25,43,87,.05);
}

.stat-card h6 {
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
}

.stat-card h2 {
    color: #192b57;
    font-size: 36px;
    font-weight: 800;
}

.queue-box {
    background: linear-gradient(120deg, #192b57, #2563eb);
    border-radius: 16px;
}

.request-card {
    border: 1px solid #edf0f6;
    box-shadow: none;
}

.quick-card .btn {
    border-radius: 8px;
    min-height: 46px;
    font-weight: 600;
}

@media (max-width: 767.98px) {
    .main {
        padding: 20px 14px !important;
    }

    .main > h2 {
        font-size: 23px !important;
    }

    .stat-card h2 {
        font-size: 29px !important;
    }

    .queue-box {
        padding: 22px;
    }
}
</style>

<style>
/* ADNU MOBILE SIDEBAR V2 */

.mobile-app-header,
.mobile-menu-overlay,
.mobile-sidebar-close {
    display: none;
}

@media (max-width: 767.98px) {

    .mobile-app-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        min-height: 65px;
        padding: 10px 17px;
        background: #ffffff;
        border-bottom: 1px solid #e6ecf5;
        position: relative;
        z-index: 10;
    }

    .mobile-app-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 800;
        color: #192b57;
    }

    .mobile-app-brand img {
        width: 37px;
        height: 37px;
        object-fit: contain;
    }

    .mobile-menu-toggle {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f4f7fc;
        color: #192b57;
        border: 1px solid #e2e8f2;
        border-radius: 10px;
        font-size: 24px;
        cursor: pointer;
    }

    /* Hidden sidebar */

    #mobileSidebar.sidebar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        width: min(300px, 85vw) !important;
        max-width: 85vw !important;
        height: 100dvh !important;
        min-height: 0 !important;
        padding: 60px 12px 20px !important;
        margin: 0 !important;

        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        flex-wrap: nowrap !important;
        gap: 5px !important;

        overflow-y: auto !important;
        overflow-x: hidden !important;

        background: #192b57 !important;

        transform: translateX(-105%);
        transition: transform .25s ease;
        z-index: 1002;
        box-shadow: 10px 0 35px rgba(0,0,0,.15);
    }

    /* Open sidebar */

    #mobileSidebar.sidebar.mobile-sidebar-open {
        transform: translateX(0);
    }

    #mobileSidebar .logo {
        display: none !important;
    }

    #mobileSidebar .user-box {
        display: block !important;
        width: 100%;
        padding: 15px 12px 20px;
        margin-bottom: 10px;
        border-bottom: 1px solid rgba(255,255,255,.15);
    }

    #mobileSidebar .user-box h5 {
        color: white;
        font-size: 16px;
        overflow-wrap: anywhere;
    }

    #mobileSidebar .user-box small {
        color: #bdc9e6;
    }

    #mobileSidebar.sidebar a {
        display: block !important;
        width: 100% !important;
        flex: 0 0 auto !important;
        white-space: normal !important;
        padding: 15px 14px !important;
        margin: 2px 0 !important;
        font-size: 14px !important;
        border-radius: 9px !important;
        color: #eef2ff !important;
        text-decoration: none;
    }

    #mobileSidebar.sidebar a:hover,
    #mobileSidebar.sidebar a:focus-visible {
        background: #30477e !important;
    }

    #mobileSidebar.sidebar a[href="dashboard.php"] {
        background: #30477e !important;
    }

    .mobile-sidebar-close {
        display: flex;
        align-items: center;
        justify-content: center;

        position: absolute;
        top: 12px;
        right: 13px;

        width: 40px;
        height: 40px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 9px;
        background: rgba(255,255,255,.1);
        color: white;
        font-size: 28px;
        cursor: pointer;
    }

    .mobile-menu-overlay {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(10,20,45,.55);
        opacity: 0;
        visibility: hidden;
        transition: opacity .25s ease, visibility .25s ease;
        z-index: 1001;
    }

    .mobile-menu-overlay.is-visible {
        opacity: 1;
        visibility: visible;
    }

    body.mobile-menu-active {
        overflow: hidden;
    }

    .main {
        width: 100% !important;
        max-width: 100% !important;
        padding: 20px 15px 35px !important;
    }
}

@media (prefers-reduced-motion: reduce) {
    #mobileSidebar.sidebar,
    .mobile-menu-overlay {
        transition: none !important;
    }
}
</style>

<style>
/* ADNU DASHBOARD THEME V1 */

.dashboard-theme-toolbar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.dashboard-theme-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 43px;
    padding: 10px 17px;
    border: 1px solid #dce5f2;
    border-radius: 10px;
    background: white;
    color: #192b57;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s, color .2s;
}

.dashboard-theme-button:hover {
    background: #edf4ff;
}

.dashboard-theme-button:focus-visible {
    outline: 3px solid #60a5fa;
    outline-offset: 2px;
}

#dashboardThemeIcon {
    font-size: 21px;
    line-height: 1;
}

/* DARK MODE */

body.adnu-dark {
    background: #101827 !important;
    color: #e8eef8 !important;
}

body.adnu-dark .main {
    background: #101827 !important;
    color: #e8eef8 !important;
}

body.adnu-dark .main > h2 {
    color: #f1f5f9 !important;
}

body.adnu-dark .main > p,
body.adnu-dark .main .text-muted {
    color: #a8b5ca !important;
}

body.adnu-dark .main .card,
body.adnu-dark .main .stat-card,
body.adnu-dark .main .quick-card,
body.adnu-dark .main .request-card {
    background: #1e293b !important;
    color: #e8eef8 !important;
    border-color: #334155 !important;
    box-shadow: none !important;
}

body.adnu-dark .main .card-header {
    background: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
}

body.adnu-dark .main .card-header h4,
body.adnu-dark .main .stat-card h2,
body.adnu-dark .main .request-card h6,
body.adnu-dark .main h3,
body.adnu-dark .main h4,
body.adnu-dark .main h5 {
    color: #f1f5f9 !important;
}

body.adnu-dark .main .stat-card h6,
body.adnu-dark .main .request-card p {
    color: #a8b5ca !important;
}

body.adnu-dark .queue-box {
    background: linear-gradient(120deg, #172554, #1d4ed8) !important;
    color: white !important;
}

body.adnu-dark .queue-box h1,
body.adnu-dark .queue-box h5,
body.adnu-dark .queue-box p {
    color: white !important;
}

body.adnu-dark .dashboard-theme-button {
    background: #26364d;
    color: #f1f5f9;
    border-color: #42536b;
}

body.adnu-dark .dashboard-theme-button:hover {
    background: #334155;
}

body.adnu-dark .mobile-app-header {
    background: #1e293b !important;
    border-color: #334155 !important;
}

body.adnu-dark .mobile-app-brand {
    color: #f1f5f9 !important;
}

body.adnu-dark .mobile-menu-toggle {
    background: #334155 !important;
    color: #f1f5f9 !important;
    border-color: #475569 !important;
}

@media (max-width: 767.98px) {

    .dashboard-theme-toolbar {
        margin-bottom: 18px;
    }

    .dashboard-theme-button {
        min-height: 44px;
        padding: 10px 14px;
        font-size: 12px;
    }
}
</style>
<style id="campus-sidebar-v3">

.sidebar {
    background: #192b57 !important;
    display: flex !important;
    flex-direction: column !important;
    min-height: 100vh;
}

.sidebar > a {
    display: block;
    color: #e8eeff;
    padding: 13px 15px;
    margin: 4px 10px;
    border-radius: 9px;
    font-size: 14px;
    text-decoration: none;
    font-weight: 600;
}

.sidebar > a:hover {
    background: #30477e;
    color: #fff;
}

.campus-account-footer {
    margin-top: auto !important;
    padding: 12px;
    width: 100%;
}

.campus-account-footer a {
    display: block;
    padding: 12px 16px;
    border-radius: 8px;
    background: rgba(255,255,255,.08);
    color: #fff !important;
    font-size: 13px;
    text-decoration: none;
}

.campus-account-footer a:hover {
    background: rgba(255,255,255,.18);
}

@media (max-width: 767.98px) {
    .campus-account-footer {
        flex-shrink: 0;
    }
}

</style>
<link rel="stylesheet" href="components/sidebar.css?v=3">
<style id="campus-mobile-logo-v4">
.mobile-app-brand img {
    width: 150px !important;
    max-width: 100% !important;
    height: auto !important;
    aspect-ratio: 687 / 263;
    object-fit: contain !important;
}
</style>
<link rel="stylesheet" href="components/mobile-app.css?v=6">
<script defer src="components/mobile-app.js?v=6"></script>

<style id="cp-real-mobile-dashboard-v6">

#cp-phone-dashboard {
    display: none;
}

@media screen and (max-width: 767.98px) {

    body.cp-dashboard-page {
        --phone-bg: #f3f5fa;
        --phone-card: #ffffff;
        --phone-text: #192b57;
        --phone-muted: #64748b;
        --phone-line: #e4eaf3;
    }

    body.cp-dashboard-page.adnu-dark {
        --phone-bg: #101827;
        --phone-card: #1e293b;
        --phone-text: #f1f5f9;
        --phone-muted: #a8b5ca;
        --phone-line: #334155;
    }

    body.cp-dashboard-page {
        background: var(--phone-bg) !important;
        overflow-x: hidden;
    }

    body.cp-dashboard-page .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body.cp-dashboard-page .container-fluid > .row {
        margin: 0 !important;
        width: 100% !important;
    }

    /* Hide the old desktop dashboard sections. */

    body.cp-dashboard-page .cp-dashboard-main >
    :not(#cp-phone-dashboard):not(.cp-phone-recent) {
        display: none !important;
    }

    /* Dedicated mobile content. */

    body.cp-dashboard-page .cp-dashboard-main {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        flex: 0 0 100% !important;
        margin: 0 !important;
        padding: 20px 16px 28px !important;
        background: var(--phone-bg) !important;
    }

    /* Remove the old navigation only when the
       new app navigation is available. */

    body.cp-dashboard-page.cp-app-student
    #mobileSidebar.sidebar,

    body.cp-dashboard-page.cp-app-student
    .mobile-app-header,

    body.cp-dashboard-page.cp-app-student
    #mobileMenuOverlay {

        display: none !important;
    }

    #cp-phone-dashboard {
        display: block !important;
        width: 100%;
        max-width: 100%;
        color: var(--phone-text);
    }

    .cp-phone-welcome {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 24px;
    }

    .cp-phone-welcome > div {
        min-width: 0;
    }

    .cp-phone-welcome h1 {
        font-size: 25px !important;
        line-height: 1.3 !important;
        font-weight: 800 !important;
        color: var(--phone-text) !important;
        margin: 5px 0 6px !important;
        overflow-wrap: anywhere;
    }

    .cp-phone-muted {
        font-size: 13px !important;
        line-height: 1.5;
        color: var(--phone-muted) !important;
    }

    .cp-phone-theme {
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border: 1px solid var(--phone-line);
        border-radius: 13px;
        background: var(--phone-card);
        color: var(--phone-text);
        font-size: 24px;
        cursor: pointer;
    }

    /* Hero banner */

    .cp-phone-banner {
        padding: 22px;
        margin-bottom: 25px;
        border-radius: 20px;
        background: linear-gradient(
            135deg, #192b57, #244681
        );
        color: #ffffff;
        box-shadow: 0 8px 22px rgba(25,43,87,.12);
    }

    .cp-phone-banner-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .cp-phone-banner-top svg {
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        color: #c6d7f8;
    }

    .cp-phone-banner h2 {
        font-size: 24px !important;
        font-weight: 800 !important;
        line-height: 1.2;
        color: #ffffff !important;
        margin: 0 0 8px !important;
    }

    .cp-phone-banner p {
        font-size: 13px;
        color: #d2def3 !important;
        margin: 0;
    }

    .cp-phone-print-button {
        width: 100%;
        min-height: 48px;
        margin-top: 22px;
        padding: 12px;
        border-radius: 12px;
        background: #ffffff;
        color: #192b57 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
    }

    .cp-phone-print-button span {
        font-size: 22px;
        line-height: 1;
    }

    /* Statistics */

    .cp-phone-section-title {
        font-size: 17px !important;
        font-weight: 750 !important;
        color: var(--phone-text) !important;
        margin: 0 0 14px !important;
    }

    .cp-phone-stats {
        display: flex !important;
        flex-direction: column !important;
        gap: 12px !important;
        width: 100% !important;
        margin: 0 0 22px !important;
    }

    .cp-phone-stat {
        display: flex !important;
        align-items: center !important;
        gap: 13px !important;
        width: 100% !important;
        max-width: none !important;
        min-width: 0 !important;
        min-height: 82px;
        padding: 16px;
        border: 1px solid var(--phone-line);
        border-radius: 16px;
        background: var(--phone-card);
        color: var(--phone-text);
    }

    .cp-phone-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        border-radius: 12px;
    }

    .cp-phone-stat-icon svg {
        width: 23px;
        height: 23px;
    }

    .cp-phone-blue {
        background: #e5edff;
        color: #2563eb;
    }

    .cp-phone-orange {
        background: #fff3d4;
        color: #d97706;
    }

    .cp-phone-green {
        background: #dcfce7;
        color: #059669;
    }

    body.adnu-dark .cp-phone-blue {
        background: #304568;
        color: #93c5fd;
    }

    body.adnu-dark .cp-phone-orange {
        background: #493919;
        color: #fbbf24;
    }

    body.adnu-dark .cp-phone-green {
        background: #164435;
        color: #4ade80;
    }

    .cp-phone-stat-label {
        flex: 1 1 auto;
        min-width: 0 !important;
        font-size: 14px !important;
        font-weight: 600;
        color: var(--phone-text);
        line-height: 1.4;
        white-space: normal !important;
        word-break: normal !important;
    }

    .cp-phone-stat-number {
        flex: 0 0 auto;
        font-size: 28px !important;
        font-weight: 800;
        line-height: 1;
        color: var(--phone-text);
    }

    /* Queue information */

    .cp-phone-queue {
        width: 100%;
        padding: 20px;
        border: 1px solid var(--phone-line);
        border-radius: 17px;
        background: var(--phone-card);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
    }

    .cp-phone-queue-number {
        display: block;
        font-size: 30px;
        font-weight: 800;
        color: var(--phone-text);
        margin-top: 5px;
    }

    .cp-phone-queue a {
        display: inline-flex;
        align-items: center;
        min-height: 44px;
        font-size: 13px;
        font-weight: 700;
        color: #2563eb;
        text-decoration: none;
    }

    body.adnu-dark .cp-phone-queue a {
        color: #93c5fd;
    }

    /* Reuse the existing recent requests.
       No additional database queries. */

    body.cp-dashboard-page .cp-phone-recent {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }

    body.cp-dashboard-page
    .cp-phone-recent > .col-md-8,

    body.cp-dashboard-page
    .cp-phone-recent > .col-md-4 {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body.cp-dashboard-page.cp-app-student
    .cp-phone-recent > .col-md-4 {
        display: none !important;
    }

    body.cp-dashboard-page .cp-phone-recent .card {
        width: 100% !important;
        max-width: none !important;
        min-width: 0 !important;
        border: 1px solid var(--phone-line) !important;
        border-radius: 17px !important;
        background: var(--phone-card) !important;
        overflow: hidden;
        box-shadow: none !important;
    }

    body.cp-dashboard-page
    .cp-phone-recent .card-header {
        padding: 18px !important;
        background: var(--phone-card) !important;
        border-color: var(--phone-line);
    }

    body.cp-dashboard-page
    .cp-phone-recent .card-header h4 {
        font-size: 17px !important;
        font-weight: 750;
        margin: 0;
        color: var(--phone-text) !important;
    }

    body.cp-dashboard-page
    .cp-phone-recent .request-card {
        padding: 16px !important;
        margin-bottom: 12px;
        background: var(--phone-bg) !important;
        border: 1px solid var(--phone-line) !important;
        border-radius: 12px !important;
        overflow-wrap: anywhere;
    }

    body.cp-dashboard-page
    .cp-phone-recent .request-card h6 {
        font-size: 14px !important;
        line-height: 1.5;
        color: var(--phone-text) !important;
        font-weight: 700;
    }

    body.cp-dashboard-page
    .cp-phone-recent .request-card p {
        color: var(--phone-muted) !important;
        font-size: 12px;
    }

    body.cp-dashboard-page.cp-app-student {
        padding-bottom: calc(
            90px + env(safe-area-inset-bottom, 0px)
        ) !important;
    }

}

</style>

</head>

<body class="cp-dashboard-page">

<div class="container-fluid">

<div class="row">

<div class="mobile-app-header">
    <div class="mobile-app-brand">
        <img src="<?= htmlspecialchars(campusLogo(), ENT_QUOTES, "UTF-8") ?>" alt="Ateneo Seal">
        
    </div>

    <button
        type="button"
        class="mobile-menu-toggle"
        id="mobileMenuToggle"
        aria-label="Open navigation menu"
        aria-controls="mobileSidebar"
        aria-expanded="false"
    >
        <span>&#9776;</span>
    </button>
</div>

<div id="mobileMenuOverlay" class="mobile-menu-overlay"></div>
<div class="col-md-2 sidebar p-0 cp-unified-sidebar" id="mobileSidebar">
<button
    type="button"
    class="mobile-sidebar-close"
    id="mobileSidebarClose"
    aria-label="Close navigation menu"
>
    &times;
</button>
<?php $sidebarMode = "student"; include __DIR__ . "/components/sidebar.php"; ?>
</div>

<div class="col-md-10 main cp-dashboard-main">

<section id="cp-phone-dashboard">

    <div class="cp-phone-welcome">

        <div>
            <div class="cp-phone-muted">
                Welcome back
            </div>

            <h1>
                Hello,
                <?= htmlspecialchars(
                    $_SESSION['fullname'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>!
            </h1>

            <div class="cp-phone-muted">
                Ready to print something today?
            </div>
        </div>

        <button type="button"
                id="cpPhoneTheme"
                class="cp-phone-theme"
                aria-label="Toggle color theme">

            <span id="cpPhoneThemeIcon">&#9789;</span>

        </button>

    </div>

    <section class="cp-phone-banner">

        <div class="cp-phone-banner-top">

            <div>
                <h2>Print made easy.</h2>
                <p>Upload. Print. Pick up.</p>
            </div>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M6 9V3h12v6"/>
                <rect x="3" y="9" width="18"
                      height="9" rx="2"/>
                <rect x="6" y="14" width="12"
                      height="8" rx="1"/>
                <path d="M17 12h1"/>

            </svg>

        </div>

        <a href="submit_request.php"
           class="cp-phone-print-button">

            <span>+</span> New Print Request

        </a>

    </section>

    <h3 class="cp-phone-section-title">
        Print Overview
    </h3>

    <div class="cp-phone-stats">

        <article class="cp-phone-stat">

            <div class="cp-phone-stat-icon cp-phone-blue">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="5" y="3" width="14"
                          height="18" rx="2"/>
                    <path d="M9 8h6M9 12h6M9 16h6"/>

                </svg>

            </div>

            <div class="cp-phone-stat-label">
                Total Requests
            </div>

            <strong class="cp-phone-stat-number">
                <?= (int) $total_requests ?>
            </strong>

        </article>

        <article class="cp-phone-stat">

            <div class="cp-phone-stat-icon cp-phone-orange">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>

                </svg>

            </div>

            <div class="cp-phone-stat-label">
                Pending Requests
            </div>

            <strong class="cp-phone-stat-number">
                <?= (int) $pending_requests ?>
            </strong>

        </article>

        <article class="cp-phone-stat">

            <div class="cp-phone-stat-icon cp-phone-green">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>

                </svg>

            </div>

            <div class="cp-phone-stat-label">
                Completed
            </div>

            <strong class="cp-phone-stat-number">
                <?= (int) $completed_requests ?>
            </strong>

        </article>

    </div>

    <section class="cp-phone-queue">

        <div>
            <div class="cp-phone-muted">
                Latest Queue Number
            </div>

            <strong class="cp-phone-queue-number">
                <?= $current_queue === '-'
                    ? '-'
                    : '#' . htmlspecialchars(
                        (string) $current_queue,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
            </strong>
        </div>

        <a href="queue.php">
            View Queue &rsaquo;
        </a>

    </section>

</section>


<div class="dashboard-theme-toolbar">
    <button
        type="button"
        id="dashboardThemeToggle"
        class="dashboard-theme-button"
        aria-label="Switch to dark mode"
        aria-pressed="false"
    >
        <span id="dashboardThemeIcon">&#9790;</span>
        <span id="dashboardThemeText">Dark Mode</span>
    </button>
</div>

<h2>
Good Day,
<?php echo $_SESSION['fullname']; ?>
</h2>

<p class="text-muted">
Here's what's happening with your print requests today.
</p>

<div class="row mt-4">

<div class="col-md-4 mb-3">

<div class="card stat-card">

<div class="card-body">

<h6>Pending Requests</h6>

<h2>
<?php echo $pending_requests; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card stat-card">

<div class="card-body">

<h6>Total Requests</h6>

<h2>
<?php echo $total_requests; ?>
</h2>

</div>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="card stat-card">

<div class="card-body">

<h6>Completed</h6>

<h2>
<?php echo $completed_requests; ?>
</h2>

</div>

</div>

</div>

</div>

<div class="queue-box mt-3">

<h5>CURRENT QUEUE STATUS</h5>

<h1>#<?php echo $current_queue; ?></h1>

<p>
Your latest queue number
</p>

</div>

<div class="row mt-4 cp-phone-recent">
<div class="col-md-8">

<div class="card shadow border-0">

<div class="card-header bg-white">
<h4>Recent Requests</h4>
</div>

<div class="card-body">

<?php

$requests = mysqli_query(
$conn,
"SELECT *
FROM print_requests
WHERE user_id='$user_id'
ORDER BY id DESC
LIMIT 5"
);

if(mysqli_num_rows($requests) > 0){

while($row=mysqli_fetch_assoc($requests)){

?>

<div class="request-card">

<h6>
<?php echo $row['filename']; ?>
</h6>

<p class="mb-1">
Queue #<?php echo $row['queue_number']; ?>
</p>

<span class="badge bg-primary">
<?php echo $row['status']; ?>
</span>

</div>

<?php

}

}else{

echo "<p>No requests yet.</p>";

}

?>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card quick-card shadow">

<div class="card-header bg-white">
<h4>Quick Actions</h4>
</div>

<div class="card-body">

<a href="submit_request.php"
class="btn btn-primary w-100">
New Print Request
</a>

<a href="queue.php"
class="btn btn-success w-100">
Queue Monitor
</a>

<a href="history.php"
class="btn btn-secondary w-100">
Transaction History
</a>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("mobileSidebar");
    const toggle = document.getElementById("mobileMenuToggle");
    const closeButton = document.getElementById("mobileSidebarClose");
    const overlay = document.getElementById("mobileMenuOverlay");

    if (!sidebar || !toggle || !closeButton || !overlay) return;

    function openMenu() {
        sidebar.classList.add("mobile-sidebar-open");
        overlay.classList.add("is-visible");
        document.body.classList.add("mobile-menu-active");
        toggle.setAttribute("aria-expanded", "true");
        toggle.setAttribute("aria-label", "Close navigation menu");
        closeButton.focus();
    }

    function closeMenu() {
        sidebar.classList.remove("mobile-sidebar-open");
        overlay.classList.remove("is-visible");
        document.body.classList.remove("mobile-menu-active");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Open navigation menu");
        toggle.focus();
    }

    toggle.addEventListener("click", function () {
        if (sidebar.classList.contains("mobile-sidebar-open")) {
            closeMenu();
        } else {
            openMenu();
        }
    });

    closeButton.addEventListener("click", closeMenu);
    overlay.addEventListener("click", closeMenu);

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" &&
            sidebar.classList.contains("mobile-sidebar-open")) {
            closeMenu();
        }
    });

    window.addEventListener("resize", function () {
        if (window.innerWidth >= 768 &&
            sidebar.classList.contains("mobile-sidebar-open")) {
            closeMenu();
        }
    });

});
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    const button = document.getElementById("dashboardThemeToggle");
    const text = document.getElementById("dashboardThemeText");
    const icon = document.getElementById("dashboardThemeIcon");

    if (!button || !text || !icon) return;

    // Always start in Light Mode.
    const savedTheme = localStorage.getItem("adnu-prints-theme");
const savedDark = savedTheme === "dark";

document.body.classList.toggle("adnu-dark", savedDark);

    text.textContent = savedDark ? "Light Mode" : "Dark Mode";
icon.innerHTML = savedDark ? "&#9728;" : "&#9790;";
button.setAttribute("aria-pressed", String(savedDark));
button.setAttribute(
    "aria-label",
    savedDark ? "Switch to light mode" : "Switch to dark mode"
);
button.addEventListener("click", function () {

        const dark = document.body.classList.toggle("adnu-dark");
localStorage.setItem("adnu-prints-theme", dark ? "dark" : "light");

        text.textContent = dark ? "Light Mode" : "Dark Mode";
        icon.innerHTML = dark ? "&#9728;" : "&#9790;";

        button.setAttribute(
            "aria-label",
            dark ? "Switch to light mode" : "Switch to dark mode"
        );

        button.setAttribute("aria-pressed", String(dark));

    });

});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const mobileButton =
        document.getElementById("cpPhoneTheme");

    const originalButton =
        document.getElementById("dashboardThemeToggle");

    const icon =
        document.getElementById("cpPhoneThemeIcon");

    if (!mobileButton || !originalButton || !icon) {
        return;
    }

    function refreshIcon() {

        const dark =
            document.body.classList.contains("adnu-dark");

        icon.textContent =
            dark ? "\u2600" : "\u263E";

        mobileButton.setAttribute(
            "aria-label",
            dark
                ? "Switch to light mode"
                : "Switch to dark mode"
        );
    }

    mobileButton.addEventListener("click", function () {

        originalButton.click();

        refreshIcon();
    });

    refreshIcon();

    new MutationObserver(refreshIcon).observe(
        document.body,
        {
            attributes: true,
            attributeFilter: ["class"]
        }
    );

});
</script>

</body>
</html>