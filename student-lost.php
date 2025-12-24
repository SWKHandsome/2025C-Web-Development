<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

requireRole('student');
$lostItems   = fetchLostItems();
$lostSummary = summarizeLost($lostItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student · Lost & Found</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Lost + Found</p>
        <h1>Lost & Found Center</h1>
        <p>Items submitted by students or staff are photographed, tagged with the discovery location and time, and displayed for up to 3 months before donation.</p>
        <div class="card-grid" style="margin-top: 32px;">
            <div class="data-card">
                <h3><?= e((string) $lostSummary['open']); ?></h3>
                <p>Awaiting claim</p>
            </div>
            <div class="data-card">
                <h3><?= e((string) $lostSummary['claimed']); ?></h3>
                <p>Claimed items</p>
            </div>
            <div class="data-card">
                <h3><?= e((string) $lostSummary['overdue']); ?></h3>
                <p>Expiring soon</p>
            </div>
        </div>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Lost Item List</h2>
                <p>Compare the descriptions, discovery locations, and dates with what you lost. Visit the student centre with your student card and proof to claim.</p>
                <div>
                    <?php foreach ($lostItems as $item): ?>
                        <?php
                        $statusClass = match (strtolower($item['status'])) {
                            'awaiting claim' => 'badge badge-warning',
                            'claimed'        => 'badge badge-success',
                            default          => 'badge badge-danger',
                        };
                        ?>
                        <article class="lost-card" data-filterable data-expiry="<?= e($item['expires_at']); ?>">
                            <img class="item-photo" src="<?= e($item['photo_url']); ?>" alt="<?= e($item['name']); ?>">
                            <div class="lost-meta">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                                    <h3><?= e($item['name']); ?></h3>
                                    <span class="<?= $statusClass; ?>"><?= e($item['status']); ?></span>
                                </div>
                                <div class="meta-list">
                                    <div class="meta-item">
                                        <strong>Found at</strong>
                                        <?= e($item['found_location']); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Date</strong>
                                        <?= formatDateTime($item['found_at']); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Claim before</strong>
                                        <?= formatDateTime($item['expires_at'], 'd M Y'); ?>
                                    </div>
                                </div>
                                <p style="margin-top:12px;color:var(--muted);">Note: <?= e($item['note']); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Student Menu</h4>
                <div class="sidebar-menu">
                    <a href="student-home.php">Home</a>
                    <a class="active" href="student-lost.php">Lost & Found</a>
                    <a href="student-history.php">History</a>
                    <a href="student-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Submit An Item</h4>
                <p>Hand the found item, location, time, and a quick photo to the admin team; once recorded it will remain visible for 90 days.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
