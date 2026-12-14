<?php
require_once __DIR__ . '/components/branding.php';

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include 'config/database.php';

$user_id = $_SESSION['user_id'];

$search = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );

    $query = mysqli_query(
        $conn,
        "SELECT *
        FROM print_requests
        WHERE user_id='$user_id'
        AND filename LIKE '%$search%'
        ORDER BY id DESC"
    );

}else{

    $query = mysqli_query(
        $conn,
        "SELECT *
        FROM print_requests
        WHERE user_id='$user_id'
        ORDER BY id DESC"
    );
}

$total_requests = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
        FROM print_requests
        WHERE user_id='$user_id'"
    )
);

$completed = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT *
        FROM print_requests
        WHERE user_id='$user_id'
        AND status='Completed'"
    )
);

$total_pages_data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(pages) as pages
        FROM print_requests
        WHERE user_id='$user_id'"
    )
);

$total_pages = $total_pages_data['pages'] ?? 0;

$total_cost_data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(estimated_cost) as total
        FROM print_requests
        WHERE user_id='$user_id'"
    )
);

$total_cost = $total_cost_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>

<title>Transaction History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f7fc;
}

.sidebar{
    background:#0f2d7a;
    min-height:100vh;
    color:white;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:10px;
    margin-bottom:10px;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
}

.main{
    padding:30px;
}

.card-box{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.stat-card{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.badge-status{
    padding:8px 12px;
    border-radius:30px;
}

</style>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="mobile.css?v=1">

<style>
/* ADNU HISTORY REDESIGN V1 */

body {
    background: #f4f7fc !important;
    color: #172445;
    font-family: 'Segoe UI', Arial, sans-serif;
}

.sidebar {
    background: #192b57 !important;
    min-height: 100vh;
}

.sidebar h2 {
    color: white;
    font-size: 21px;
    font-weight: 800;
}

.sidebar a {
    color: #e8eeff;
    padding: 14px 15px;
    margin-bottom: 6px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
}

.sidebar a:hover,
.sidebar a[href="history.php"] {
    background: #30477e;
    color: white;
}

.main {
    padding: 35px 40px;
}

.main > h1 {
    color: #192b57;
    font-size: 28px;
    font-weight: 800;
}

.main > p {
    font-size: 14px;
    color: #64748b;
}

.stat-card {
    background: white;
    border: 1px solid #edf0f6;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(25,43,87,.05);
    height: 100%;
}

.stat-card .card-body {
    padding: 24px;
}

.stat-card h2 {
    color: #192b57;
    font-size: 32px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.stat-card p {
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 0;
}

.card-box {
    background: white;
    border: 1px solid #edf0f6;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(25,43,87,.05);
}

.card-box .card-body {
    padding: 25px;
}

.card-box .form-control {
    min-height: 48px;
    background: #f7f9fc;
    border: 1px solid #e4eaf4;
    border-radius: 9px;
    font-size: 14px;
}

.card-box .form-control:focus {
    background: white;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.table {
    margin-bottom: 0;
}

.table th {
    color: #64748b;
    font-size: 12px;
    font-weight: 700;
    padding: 15px;
    white-space: nowrap;
}

.table td {
    color: #253453;
    font-size: 13px;
    padding: 15px;
    vertical-align: middle;
}

.badge-status {
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.theme-toolbar {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.theme-button {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    min-height: 43px;
    padding: 10px 16px;
    background: white;
    border: 1px solid #dce5f2;
    border-radius: 10px;
    color: #192b57;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.theme-button:focus-visible,
.mobile-menu-toggle:focus-visible,
.mobile-sidebar-close:focus-visible {
    outline: 3px solid #60a5fa;
    outline-offset: 2px;
}

.mobile-app-header,
.mobile-menu-overlay,
.mobile-sidebar-close {
    display: none;
}

/* DARK MODE */

body.adnu-dark {
    background: #101827 !important;
    color: #f1f5f9;
}

body.adnu-dark .main {
    background: #101827 !important;
    color: #f1f5f9;
}

body.adnu-dark .main > h1 {
    color: #f1f5f9 !important;
}

body.adnu-dark .main > p,
body.adnu-dark .text-muted {
    color: #a8b5ca !important;
}

body.adnu-dark .stat-card,
body.adnu-dark .card-box {
    background: #1e293b !important;
    color: #f1f5f9;
    border-color: #334155 !important;
    box-shadow: none;
}

body.adnu-dark .stat-card h2 {
    color: #f1f5f9;
}

body.adnu-dark .stat-card p {
    color: #a8b5ca;
}

body.adnu-dark .card-box .table,
body.adnu-dark .card-box .table td,
body.adnu-dark .card-box .table th {
    background: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
}

body.adnu-dark .card-box .form-control {
    background: #26364d !important;
    color: #f1f5f9;
    border-color: #475569;
}

body.adnu-dark .card-box .form-control::placeholder {
    color: #94a3b8;
}

body.adnu-dark .theme-button {
    background: #26364d;
    color: #f1f5f9;
    border-color: #475569;
}

/* MOBILE */

@media (max-width: 767.98px) {

    .mobile-app-header {
        display: flex;
        width: 100%;
        min-height: 65px;
        padding: 10px 17px;
        align-items: center;
        justify-content: space-between;
        background: white;
        border-bottom: 1px solid #e6ecf5;
    }

    .mobile-app-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #192b57;
        font-size: 15px;
        font-weight: 800;
    }

    .mobile-app-brand img {
        width: 37px;
        height: 37px;
        object-fit: contain;
    }

    .mobile-menu-toggle {
        width: 45px;
        height: 45px;
        border: 1px solid #e2e8f2;
        border-radius: 10px;
        background: #f4f7fc;
        color: #192b57;
        font-size: 24px;
    }

    #historySidebar.sidebar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        width: min(300px, 85vw) !important;
        max-width: 85vw !important;
        height: 100dvh !important;
        min-height: 0 !important;
        padding: 65px 15px 25px !important;
        margin: 0 !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        flex-wrap: nowrap !important;
        overflow-y: auto !important;
        overflow-x: hidden !important;
        background: #192b57 !important;
        transform: translateX(-105%);
        transition: transform .25s ease;
        z-index: 1002;
    }

    #historySidebar.mobile-sidebar-open {
        transform: translateX(0);
    }

    #historySidebar.sidebar h2 {
        display: block !important;
        font-size: 18px;
        margin-bottom: 25px !important;
    }

    #historySidebar.sidebar a {
        display: block !important;
        flex: 0 0 auto !important;
        width: 100% !important;
        padding: 14px !important;
        margin: 3px 0 !important;
        white-space: normal !important;
        font-size: 14px !important;
    }

    .mobile-sidebar-close {
        display: flex;
        position: absolute;
        top: 12px;
        right: 13px;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 9px;
        color: white;
        font-size: 27px;
    }

    .mobile-menu-overlay {
        display: block;
        position: fixed;
        inset: 0;
        background: rgba(10,20,45,.55);
        opacity: 0;
        visibility: hidden;
        transition: opacity .25s ease;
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
        padding: 22px 15px 35px !important;
    }

    .main > h1 {
        font-size: 24px !important;
    }

    .main > .row > .col-md-3 {
        width: 50% !important;
        flex: 0 0 50% !important;
        margin-bottom: 12px;
    }

    .stat-card .card-body {
        padding: 16px !important;
    }

    .stat-card h2 {
        font-size: 25px;
    }

    .stat-card p {
        font-size: 11px;
    }

    .card-box .card-body {
        padding: 18px !important;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        min-width: 680px;
    }

    .card-box .form-control {
        font-size: 16px !important;
    }

    body.adnu-dark .mobile-app-header {
        background: #1e293b;
        border-color: #334155;
    }

    body.adnu-dark .mobile-app-brand {
        color: #f1f5f9;
    }

    body.adnu-dark .mobile-menu-toggle {
        background: #334155;
        color: white;
        border-color: #475569;
    }
}

@media (prefers-reduced-motion: reduce) {
    #historySidebar.sidebar,
    .mobile-menu-overlay {
        transition: none !important;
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
<link rel="stylesheet" href="components/mobile-app.css?v=7">
<script defer src="components/mobile-app.js?v=7"></script>

<style id="cp-dedicated-history-v7">

#cp-phone-history,
.cp-history-mobile-records {
    display: none;
}

@media screen and (max-width: 767.98px) {

    body.cp-history-page {

        --history-bg: #f3f5fa;
        --history-card: #ffffff;
        --history-text: #192b57;
        --history-muted: #64748b;
        --history-line: #e4eaf3;
        --history-input: #f8fafc;

        background: var(--history-bg) !important;
    }

    body.cp-history-page.adnu-dark {

        --history-bg: #101827;
        --history-card: #1e293b;
        --history-text: #f1f5f9;
        --history-muted: #a8b5ca;
        --history-line: #334155;
        --history-input: #26364d;
    }

    body.cp-history-page .container-fluid {
        width: 100% !important;
        max-width: 100% !important;
        padding: 0 !important;
    }

    body.cp-history-page .container-fluid > .row {
        width: 100% !important;
        margin: 0 !important;
    }

    body.cp-history-page .cp-history-main {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        flex: 0 0 100% !important;
        margin: 0 !important;
        padding: 22px 16px 30px !important;
        background: var(--history-bg) !important;
    }

    body.cp-history-page.cp-app-student
    #historySidebar.sidebar,

    body.cp-history-page.cp-app-student
    .mobile-app-header,

    body.cp-history-page.cp-app-student
    #historyMenuOverlay {
        display: none !important;
    }

    /* Hide duplicate desktop sections */

    .cp-history-main > .theme-toolbar,
    .cp-history-main > h1,
    .cp-history-main > p,
    .cp-history-desktop-stats,
    .cp-history-desktop-table {
        display: none !important;
    }

    #cp-phone-history {
        display: block !important;
        width: 100%;
    }

    /* Page heading */

    .cp-history-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 22px;
    }

    .cp-history-heading > div {
        min-width: 0;
    }

    .cp-history-heading h1 {
        color: var(--history-text) !important;
        font-size: 25px !important;
        font-weight: 800 !important;
        line-height: 1.25 !important;
        margin: 0 0 7px !important;
    }

    .cp-history-heading p {
        color: var(--history-muted) !important;
        font-size: 13px;
        margin: 0;
    }

    .cp-history-theme {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        font-size: 23px;
        color: var(--history-text);
        background: var(--history-card);
        border: 1px solid var(--history-line);
        border-radius: 13px;
    }

    /* Summary card */

    .cp-history-summary {
        width: 100%;
        padding: 24px;
        margin-bottom: 24px;
        border-radius: 21px;
        background: linear-gradient(
            135deg,
            #192b57,
            #244681
        );
        color: white;
        box-shadow: 0 8px 22px rgba(25,43,87,.12);
    }

    .cp-history-cost-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-size: 13px;
        font-weight: 600;
        color: #cbd8ef;
    }

    .cp-history-cost-label svg {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
    }

    .cp-history-total {
        font-size: clamp(25px,8vw,36px);
        line-height: 1.25;
        font-weight: 800;
        margin: 10px 0 23px;
        color: white;
        overflow-wrap: anywhere;
    }

    .cp-history-summary-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 8px;
        border-top: 1px solid rgba(255,255,255,.2);
        padding-top: 18px;
    }

    .cp-history-summary-grid > div {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .cp-history-summary-grid strong {
        font-size: 23px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .cp-history-summary-grid span {
        color: #cbd8ef;
        font-size: 12px;
        white-space: normal;
    }

    /* Existing search form */

    body.cp-history-page .card-box {
        background: transparent !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        width: 100% !important;
    }

    body.cp-history-page .card-box > .card-body {
        padding: 0 !important;
        width: 100% !important;
    }

    body.cp-history-page .card-box form {
        margin-bottom: 25px !important;
    }

    body.cp-history-page .card-box .form-control {
        width: 100% !important;
        min-height: 49px !important;
        font-size: 16px !important;
        padding: 13px 16px !important;
        border: 1px solid var(--history-line) !important;
        border-radius: 12px !important;
        background: var(--history-card) !important;
        color: var(--history-text) !important;
    }

    body.cp-history-page
    .card-box .form-control::placeholder {
        color: var(--history-muted) !important;
    }

    /* Transaction cards */

    .cp-history-mobile-records {
        display: block !important;
        width: 100%;
    }

    .cp-history-record-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 15px;
    }

    .cp-history-record-heading h3 {
        margin: 0;
        font-size: 18px !important;
        font-weight: 800;
        color: var(--history-text) !important;
    }

    .cp-history-record-heading > span {
        font-size: 12px;
        color: var(--history-muted);
    }

    .cp-history-record {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: 18px;
        margin-bottom: 15px;
        border-radius: 17px;
        border: 1px solid var(--history-line);
        background: var(--history-card);
    }

    .cp-history-record-top {
        display: flex;
        align-items: center;
        gap: 13px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--history-line);
    }

    .cp-history-file-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        background: #e5edff;
        color: #2563eb;
        border-radius: 12px;
    }

    .cp-history-file-icon svg {
        width: 23px;
        height: 23px;
    }

    body.adnu-dark .cp-history-file-icon {
        background: #304568;
        color: #93c5fd;
    }

    .cp-history-file-info {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-width: 0;
        gap: 6px;
    }

    .cp-history-file-info strong {
        color: var(--history-text);
        font-size: 14px;
        line-height: 1.4;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cp-history-file-info > span {
        color: var(--history-muted);
        font-size: 12px;
    }

    .cp-history-record-price {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 17px 0;
    }

    .cp-history-record-price > div {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .cp-history-record-price > div > span {
        color: var(--history-muted);
        font-size: 12px;
    }

    .cp-history-record-price strong {
        font-size: 22px;
        color: var(--history-text);
        font-weight: 800;
    }

    .cp-history-status {
        border-radius: 9px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
    }

    .cp-history-status.warning {
        background: #fef3c7;
        color: #92400e;
    }

    .cp-history-status.success {
        background: #dcfce7;
        color: #166534;
    }

    .cp-history-status.info {
        background: #dbeafe;
        color: #1d4ed8;
    }

    body.adnu-dark .cp-history-status.warning {
        background: #493919;
        color: #fbbf24;
    }

    body.adnu-dark .cp-history-status.success {
        background: #164435;
        color: #4ade80;
    }

    body.adnu-dark .cp-history-status.info {
        background: #304568;
        color: #93c5fd;
    }

    /* Expandable information */

    .cp-history-details summary {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 44px;
        padding: 12px;
        border: 1px solid var(--history-line);
        border-radius: 10px;
        color: var(--history-text);
        background: var(--history-input);
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .cp-history-details summary::-webkit-details-marker {
        display: none;
    }

    .cp-history-details summary::after {
        content: "\2304";
        font-size: 19px;
        line-height: 1;
    }

    .cp-history-details[open] summary::after {
        transform: rotate(180deg);
    }

    .cp-history-detail-list {
        padding-top: 10px;
    }

    .cp-history-detail-row {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 12px 0;
        border-bottom: 1px solid var(--history-line);
    }

    .cp-history-detail-row:last-child {
        border-bottom: 0;
    }

    .cp-history-detail-row span {
        color: var(--history-muted);
        font-size: 12px;
    }

    .cp-history-detail-row strong {
        font-size: 14px;
        color: var(--history-text);
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* Empty history */

    .cp-history-empty {
        padding: 30px 20px;
        text-align: center;
        border-radius: 17px;
        background: var(--history-card);
        border: 1px solid var(--history-line);
    }

    .cp-history-empty svg {
        width: 42px;
        height: 42px;
        color: var(--history-muted);
        margin-bottom: 15px;
    }

    .cp-history-empty h4 {
        color: var(--history-text);
        font-size: 17px;
    }

    .cp-history-empty p {
        color: var(--history-muted);
        font-size: 13px;
        margin-bottom: 0;
    }

    body.cp-history-page.cp-app-student {
        padding-bottom: calc(
            95px + env(safe-area-inset-bottom,0px)
        ) !important;
    }

}

</style>

</head>

<body class="cp-history-page">

<div class="container-fluid">

<div class="row">

<div class="mobile-app-header">
    <div class="mobile-app-brand">
        <img src="<?= htmlspecialchars(campusLogo(), ENT_QUOTES, "UTF-8") ?>" alt="Ateneo Seal">
        
    </div>

    <button type="button" id="historyMenuToggle"
        class="mobile-menu-toggle"
        aria-label="Open navigation menu"
        aria-controls="historySidebar"
        aria-expanded="false">
        &#9776;
    </button>
</div>

<div class="mobile-menu-overlay" id="historyMenuOverlay"></div>

<div class="col-md-2 sidebar p-4 cp-unified-sidebar" id="historySidebar">
<button type="button" class="mobile-sidebar-close"
    id="historyMenuClose"
    aria-label="Close navigation menu">
    &times;
</button>
<?php $sidebarMode = "student"; include __DIR__ . "/components/sidebar.php"; ?>
</div>

<div class="col-md-10 main cp-history-main">

<section id="cp-phone-history">

    <div class="cp-history-heading">

        <div>

            <h1>Transaction History</h1>

            <p>View all your print requests.</p>

        </div>

        <button type="button"
                id="cpHistoryTheme"
                class="cp-history-theme"
                aria-label="Toggle color theme">

            <span id="cpHistoryThemeIcon">&#9789;</span>

        </button>

    </div>

    <section class="cp-history-summary">

        <div class="cp-history-cost-label">

            <span>Total Printing Cost</span>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <rect x="3" y="5" width="18"
                      height="15" rx="3"/>

                <path d="M3 9h18M16 13h5v4h-5z"/>

            </svg>

        </div>

        <div class="cp-history-total">

            &#8369;<?= number_format(
                (float) $total_cost, 2
            ) ?>

        </div>

        <div class="cp-history-summary-grid">

            <div>

                <strong><?= (int) $total_requests ?></strong>

                <span>Requests</span>

            </div>

            <div>

                <strong><?= (int) $completed ?></strong>

                <span>Completed</span>

            </div>

            <div>

                <strong><?= (int) $total_pages ?></strong>

                <span>Pages</span>

            </div>

        </div>

    </section>

</section>


<div class="theme-toolbar">
    <button type="button" id="historyThemeToggle"
        class="theme-button" aria-pressed="false">
        <span id="historyThemeIcon">&#9790;</span>
        <span id="historyThemeText">Dark Mode</span>
    </button>
</div>

<h1 class="fw-bold">
Transaction History
</h1>

<p class="text-muted">
View all your print requests.
</p>

<div class="row mb-4 cp-history-desktop-stats">

<div class="col-md-3">

<div class="card stat-card">
<div class="card-body">

<h2>
<?php echo $total_requests; ?>
</h2>

<p>Total Requests</p>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card stat-card">
<div class="card-body">

<h2>
<?php echo $completed; ?>
</h2>

<p>Completed</p>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card stat-card">
<div class="card-body">

<h2>
<?php echo $total_pages; ?>
</h2>

<p>Total Pages</p>

</div>
</div>

</div>

<div class="col-md-3">

<div class="card stat-card">
<div class="card-body">

<h2>
&#8369;<?php echo number_format($total_cost,2); ?>
</h2>

<p>Total Cost</p>

</div>
</div>

</div>

</div>

<div class="card card-box">

<div class="card-body">

<form method="GET" class="mb-4">

<input
type="text"
name="search"
class="form-control"
placeholder="Search file name..."
value="<?= htmlspecialchars((string) $search, ENT_QUOTES, 'UTF-8') ?>">

</form>


<section class="cp-history-mobile-records">

    <div class="cp-history-record-heading">

        <h3>Print History</h3>

        <span>
            <?= mysqli_num_rows($query) ?> request(s)
        </span>

    </div>

    <?php if (mysqli_num_rows($query) === 0): ?>

        <div class="cp-history-empty">

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <rect x="5" y="3" width="14"
                      height="18" rx="2"/>

                <path d="M9 9h6M9 13h6"/>

            </svg>

            <h4>No requests found</h4>

            <p>Your matching print requests will appear here.</p>

        </div>

    <?php endif; ?>

    <?php while ($mobileRow = mysqli_fetch_assoc($query)): ?>

        <?php

        $mobileStatus = (string) $mobileRow['status'];

        $mobileStatusClass = 'neutral';

        switch (strtolower($mobileStatus)) {

            case 'completed':
                $mobileStatusClass = 'success';
                break;

            case 'ready':
            case 'ready for pickup':
                $mobileStatusClass = 'success';
                break;

            case 'pending':
                $mobileStatusClass = 'warning';
                break;

            case 'printing':
            case 'in progress':
                $mobileStatusClass = 'info';
                break;
        }

        $mobileFilename = (string) $mobileRow['filename'];

        $mobileQueue = (string) $mobileRow['queue_number'];

        $mobileDate = date(
            'M d, Y',
            strtotime($mobileRow['created_at'])
        );

        ?>

        <article class="cp-history-record">

            <div class="cp-history-record-top">

                <div class="cp-history-file-icon">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>

                        <path d="M14 2v6h6M8 13h8M8 17h8"/>

                    </svg>

                </div>

                <div class="cp-history-file-info">

                    <strong>

                        <?= htmlspecialchars(
                            $mobileFilename,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </strong>

                    <span>

                        Queue #<?= htmlspecialchars(
                            $mobileQueue,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </span>

                </div>

            </div>

            <div class="cp-history-record-price">

                <div>

                    <span>Printing cost</span>

                    <strong>

                        &#8369;<?= number_format(
                            (float) $mobileRow['estimated_cost'],
                            2
                        ) ?>

                    </strong>

                </div>

                <span class="cp-history-status <?= $mobileStatusClass ?>">

                    <?= htmlspecialchars(
                        $mobileStatus,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <details class="cp-history-details">

                <summary>View Details</summary>

                <div class="cp-history-detail-list">

                    <?php

                    $mobileFields = [

                        'Queue Number' => '#' . $mobileQueue,

                        'File Name' => $mobileFilename,

                        'Copies' => $mobileRow['copies'],

                        'Pages' => $mobileRow['pages'],

                        'Cost' => chr(0xE2) . chr(0x82) .
                            chr(0xB1) . number_format(
                                (float) $mobileRow['estimated_cost'],
                                2
                            ),

                        'Status' => $mobileStatus,

                        'Date' => $mobileDate
                    ];

                    foreach ($mobileFields as $label => $value):
                    ?>

                    <div class="cp-history-detail-row">

                        <span>

                            <?= htmlspecialchars(
                                $label,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </span>

                        <strong>

                            <?= htmlspecialchars(
                                (string) $value,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </strong>

                    </div>

                    <?php endforeach; ?>

                </div>

            </details>

        </article>

    <?php endwhile; ?>

</section>

<?php

// Reset the existing buffered query so the original
// desktop table can display the same transaction records.

if (mysqli_num_rows($query) > 0) {
    mysqli_data_seek($query, 0);
}

?>

<div class="table-responsive cp-history-desktop-table">

<table class="table align-middle">

<thead>

<tr>

<th>Queue</th>
<th>File</th>
<th>Copies</th>
<th>Pages</th>
<th>Cost</th>
<th>Status</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<tr>

<td>
#<?php echo $row['queue_number']; ?>
</td>

<td>
<?php echo $row['filename']; ?>
</td>

<td>
<?php echo $row['copies']; ?>
</td>

<td>
<?php echo $row['pages']; ?>
</td>

<td>
&#8369;<?php echo number_format($row['estimated_cost'],2); ?>
</td>

<td>

<?php

$status = $row['status'];

if($status=="Completed"){
    echo "<span class='badge bg-success badge-status'>$status</span>";
}
elseif($status=="Ready for Pickup"){
    echo "<span class='badge bg-warning text-dark badge-status'>$status</span>";
}
elseif($status=="Printing"){
    echo "<span class='badge bg-primary badge-status'>$status</span>";
}
elseif($status=="In Progress"){
    echo "<span class='badge bg-info text-dark badge-status'>$status</span>";
}
else{
    echo "<span class='badge bg-secondary badge-status'>$status</span>";
}

?>

</td>

<td>
<?php echo date("M d, Y", strtotime($row['created_at'])); ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const sidebar = document.getElementById("historySidebar");
    const toggle = document.getElementById("historyMenuToggle");
    const closeButton = document.getElementById("historyMenuClose");
    const overlay = document.getElementById("historyMenuOverlay");

    function openMenu() {
        sidebar.classList.add("mobile-sidebar-open");
        overlay.classList.add("is-visible");
        document.body.classList.add("mobile-menu-active");
        toggle.setAttribute("aria-expanded", "true");
        closeButton.focus();
    }

    function closeMenu() {
        sidebar.classList.remove("mobile-sidebar-open");
        overlay.classList.remove("is-visible");
        document.body.classList.remove("mobile-menu-active");
        toggle.setAttribute("aria-expanded", "false");
        toggle.focus();
    }

    if (sidebar && toggle && closeButton && overlay) {
        toggle.addEventListener("click", openMenu);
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
    }

    const themeButton = document.getElementById("historyThemeToggle");
    const themeText = document.getElementById("historyThemeText");
    const themeIcon = document.getElementById("historyThemeIcon");

    const savedDark =
        localStorage.getItem("adnu-prints-theme") === "dark";

    document.body.classList.toggle("adnu-dark", savedDark);

    if (themeButton && themeText && themeIcon) {

        function updateThemeButton(dark) {
            themeText.textContent = dark ? "Light Mode" : "Dark Mode";
            themeIcon.innerHTML = dark ? "&#9728;" : "&#9790;";
            themeButton.setAttribute("aria-pressed", String(dark));
        }

        updateThemeButton(savedDark);

        themeButton.addEventListener("click", function () {
            const dark = document.body.classList.toggle("adnu-dark");

            localStorage.setItem(
                "adnu-prints-theme",
                dark ? "dark" : "light"
            );

            updateThemeButton(dark);
        });
    }

});
</script>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const mobileButton =
        document.getElementById("cpHistoryTheme");

    const existingButton =
        document.getElementById("historyThemeToggle");

    const icon =
        document.getElementById("cpHistoryThemeIcon");

    if (!mobileButton || !existingButton || !icon) {
        return;
    }

    function updateMobileThemeIcon() {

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

        mobileButton.setAttribute(
            "aria-pressed",
            String(dark)
        );
    }

    mobileButton.addEventListener("click", function () {

        existingButton.click();

        updateMobileThemeIcon();
    });

    new MutationObserver(
        updateMobileThemeIcon
    ).observe(document.body, {

        attributes: true,

        attributeFilter: ["class"]

    });

    updateMobileThemeIcon();

    document.querySelectorAll(
        ".cp-history-details"
    ).forEach(function (details) {

        details.addEventListener("toggle", function () {

            details.querySelector("summary").textContent =
                details.open
                    ? "Hide Details"
                    : "View Details";
        });
    });

});

</script>

</body>
</html>