<?php
use App\Support\View;

$currentPath = View::requestPath();
$showAppLayout = isset($_SESSION['user']) && (
    $currentPath === '/dashboard'
    || str_starts_with($currentPath, '/pupils')
    || str_starts_with($currentPath, '/parents')
    || str_starts_with($currentPath, '/fees')
);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::escape($title ?? 'Nursery Management') ?> · Little Steps</title>
  <link rel="stylesheet" href="<?= View::escape(View::url('/assets/css/style.css')) ?>">
</head>
<body class="<?= $currentPath === '/' ? 'landing-body' : '' ?>" data-base-path="<?= View::escape(View::basePath()) ?>">
  <header class="site-header">
    <a class="brand" href="<?= View::escape(View::url('/')) ?>" aria-label="Little Steps home">
      <span class="brand-mark" aria-hidden="true">N</span>
      <span class="brand-name">Little Steps<span class="brand-subtitle">Nursery management</span></span>
    </a>
    <nav aria-label="Primary navigation">
      <a class="<?= $currentPath === '/' ? 'active' : '' ?>" href="<?= View::escape(View::url('/')) ?>">Home</a>
      <a class="<?= $currentPath === '/about' ? 'active' : '' ?>" href="<?= View::escape(View::url('/about')) ?>">About</a>
      <?php if (isset($_SESSION['user'])): ?>
        <a class="dashboard-nav <?= $currentPath === '/dashboard' ? 'active' : '' ?>" href="<?= View::escape(View::url('/dashboard')) ?>">Dashboard</a>
      <?php else: ?>
        <a class="dashboard-nav <?= str_starts_with($currentPath, '/login') ? 'active' : '' ?>" href="<?= View::escape(View::url('/login')) ?>">Login</a>
      <?php endif; ?>
    </nav>
  </header>
<?php if ($showAppLayout): ?>
  <div class="app-layout">
    <aside class="app-sidebar" aria-label="Management navigation">
      <nav class="sidebar-nav" aria-label="Management pages">
        <p class="sidebar-heading">Overview</p>
        <a class="<?= $currentPath === '/dashboard' ? 'active' : '' ?>" href="<?= View::escape(View::url('/dashboard')) ?>">
          <span class="sidebar-icon" aria-hidden="true">D</span>Dashboard
        </a>
        <p class="sidebar-heading">School records</p>
        <a class="<?= str_starts_with($currentPath, '/pupils') ? 'active' : '' ?>" href="<?= View::escape(View::url('/pupils')) ?>">
          <span class="sidebar-icon" aria-hidden="true">P</span>Pupils
        </a>
        <a class="<?= str_starts_with($currentPath, '/parents') ? 'active' : '' ?>" href="<?= View::escape(View::url('/parents')) ?>">
          <span class="sidebar-icon" aria-hidden="true">G</span>Parents
        </a>
        <p class="sidebar-heading">Payments</p>
        <a class="<?= $currentPath !== '/fees/report' && str_starts_with($currentPath, '/fees') ? 'active' : '' ?>" href="<?= View::escape(View::url('/fees')) ?>">
          <span class="sidebar-icon" aria-hidden="true">F</span>Fee records
        </a>
        <a class="<?= $currentPath === '/fees/report' || $currentPath === '/fees/report/download' ? 'active' : '' ?>" href="<?= View::escape(View::url('/fees/report')) ?>">
          <span class="sidebar-icon" aria-hidden="true">R</span>Payment report
        </a>
        <p class="sidebar-heading">Session</p>
        <a href="<?= View::escape(View::url('/logout')) ?>">
          <span class="sidebar-icon" aria-hidden="true">↪</span>Sign out
        </a>
      </nav>
    </aside>
    <main class="container">
<?php else: ?>
  <main class="container">
<?php endif; ?>
