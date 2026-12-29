<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/auth.php';

bizcore_start_session();
$administrator = bizcore_current_user();
if (!$administrator || (int) ($administrator['id'] ?? -1) !== 0 || ($administrator['primary_role'] ?? '') !== 'admin') {
    header('Location: account.php?action=login');
    exit;
}

$database = bizcore_database();
$userCount = (int) $database->query('SELECT COUNT(*) FROM users')->fetchColumn();
$workspaceCount = (int) $database->query('SELECT COUNT(*) FROM workspaces')->fetchColumn();
$subscriptionCount = (int) $database->query('SELECT COUNT(*) FROM subscriptions')->fetchColumn();
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$administratorName = (string) $administrator['first_name'];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#303236">
    <title>Administration — BIZCORE</title>
    <link rel="stylesheet" href="assets/css/app.css?v=20261229-admin-shell">
</head>
<body>
    <svg class="icon-library" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></symbol>
        <symbol id="i-folder" viewBox="0 0 24 24"><path d="M3 6.5A2.5 2.5 0 0 1 5.5 4H10l2 2h6.5A2.5 2.5 0 0 1 21 8.5v9a2.5 2.5 0 0 1-2.5 2.5h-13A2.5 2.5 0 0 1 3 17.5v-11Z"/><path d="M3.5 9h17"/></symbol>
        <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    </svg>
    <div class="app-shell admin-shell">
        <aside class="sidebar admin-sidebar" aria-label="Main navigation">
            <a class="brand" href="admin.php" aria-label="BIZCORE administration"><span class="brand-word"><span class="brand-full">BIZ<span>CORE</span></span></span></a>
            <div class="nav-caption">WORKSPACE</div>
            <nav class="main-nav">
                <a class="nav-item is-active" href="admin.php" aria-current="page"><svg class="icon"><use href="#i-folder"/></svg><span>Storage</span><svg class="icon admin-nav-chevron"><use href="#i-chevron"/></svg></a>
            </nav>
            <div class="sidebar-bottom">
                <div class="nav-caption">ACCOUNT</div>
                <div class="sidebar-profile">
                    <span class="profile-avatar"><?= $escape(strtoupper(substr($administratorName, 0, 1))) ?></span>
                    <span class="profile-name"><strong><?= $escape($administratorName) ?></strong><small>Administrator</small></span>
                </div>
                <form class="admin-sign-out-form" method="post" action="account.php?action=logout">
                    <input type="hidden" name="csrf_token" value="<?= $escape(bizcore_csrf_token()) ?>">
                    <button class="sidebar-sign-out admin-sign-out" type="submit">Sign out</button>
                </form>
            </div>
        </aside>
        <nav class="admin-section-nav" aria-label="Storage administration">
            <div class="admin-section-nav-heading">
                <span class="assistant-drawer-kicker">STORAGE</span>
                <h2>Admin</h2>
            </div>
            <a class="admin-section-link is-active" href="admin.php" aria-current="page"><svg class="icon"><use href="#i-grid"/></svg><span>Admin overview</span></a>
        </nav>
        <main class="main-content admin-main">
            <header class="topbar">
                <div class="breadcrumbs"><span>BIZCORE</span><svg class="icon"><use href="#i-chevron"/></svg><span>Storage</span><svg class="icon"><use href="#i-chevron"/></svg><strong>Admin</strong></div>
                <div class="topbar-actions"><span class="admin-topbar-name"><?= $escape($administratorName) ?></span></div>
            </header>
            <div class="page-content admin-page-content">
                <section class="admin-page-heading">
                    <div><p class="eyebrow">PROTECTED ADMINISTRATION</p><h1>BIZCORE system overview</h1><p class="welcome-subtitle">System-wide account and workspace totals.</p></div>
                </section>
                <section class="stats-grid admin-stats-grid" aria-label="System totals">
                    <article class="stat-card"><div class="stat-heading"><span>Registered users</span></div><p class="stat-value"><?= $userCount ?></p></article>
                    <article class="stat-card"><div class="stat-heading"><span>Workspaces</span></div><p class="stat-value"><?= $workspaceCount ?></p></article>
                    <article class="stat-card"><div class="stat-heading"><span>Subscriptions</span></div><p class="stat-value"><?= $subscriptionCount ?></p></article>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
