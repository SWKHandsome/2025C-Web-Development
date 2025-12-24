<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

requireRole('admin');

$allPackages    = fetchPackages();
$packageSummary = summarizePackages($allPackages);
$lostSummary    = fetchLostSummary();

$expiringSoon = array_values(
    array_filter($allPackages, fn (array $pkg) => ($days = daysUntil($pkg['expires_at'])) !== null && $days >= 0 && $days <= 30)
);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Dashboard</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Admin Console</p>
        <h1>Parcel & Lost-Item Overview</h1>
        <p>Monitor upcoming expirations, inbound volumes, and pickup logs in one place so admins can plan cleanups and reminders.</p>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Key Metrics</h2>
                <div class="card-grid">
                    <div class="data-card">
                        <h3><?= e((string) $packageSummary['total']); ?></h3>
                        <p>Total packages</p>
                    </div>
                    <div class="data-card">
                        <h3><?= e((string) $packageSummary['awaiting']); ?></h3>
                        <p>Awaiting pickup</p>
                    </div>
                    <div class="data-card">
                        <h3><?= e((string) $packageSummary['overdue']); ?></h3>
                        <p>Overdue cleanup</p>
                    </div>
                    <div class="data-card">
                        <h3><?= e((string) $lostSummary['open']); ?></h3>
                        <p>Lost items open</p>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>Expiring Parcels (next 30 days)
                <p>Reach out to students or schedule reminders so six-month disposals stay minimal.</p>
                <?php foreach ($expiringSoon as $pkg): ?>
                    <article class="package-card" data-expiry="<?= e($pkg['expires_at']); ?>">
                        <img class="carrier-logo" src="<?= e($pkg['logo_url']); ?>" alt="<?= e($pkg['carrier']); ?> logo">
                        <div class="package-meta">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                                <h3><?= e($pkg['tracking_number']); ?> · <?= e($pkg['recipient_name']); ?></h3>
                                <span class="badge badge-warning">Expires in <?= e((string) daysUntil($pkg['expires_at'])); ?> days</span>
                            </div>
                            <div class="meta-list">
                                <div class="meta-item">
                                    <strong>Carrier</strong>
                                    <?= e($pkg['carrier']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Arrived</strong>
                                    <?= formatDateTime($pkg['arrived_at']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Storage</strong>
                                    <?= e($pkg['storage_area']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Deadline</strong>
                                    <?= formatDateTime($pkg['expires_at'], 'd M Y'); ?>
                                </div>
                            </div>
                            <p style="margin-top:12px;color:var(--muted);">Note: <?= e($pkg['status_note']); ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
                <?php if (empty($expiringSoon)): ?>
                    <p>No parcels are nearing expiry.</p>
                <?php endif; ?>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Admin Menu</h4>
                <div class="sidebar-menu">
                    <a class="active" href="admin-home.php">Dashboard</a>
                    <a href="admin-packages.php">Packages</a>
                    <a href="admin-lost.php">Lost & Found</a>
                    <a href="admin-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Operating Notes</h4>
                <p>Log the student card, documents, and pickup time for every release; disposals after six months require supervisor approval.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
