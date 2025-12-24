<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$user            = requireRole('student');
$studentId       = $user['id'];
$studentPackages = fetchPackages($studentId);
$packageSummary  = summarizePackages($studentPackages);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student · Parcels</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Student Portal</p>
        <h1>Parcel Center · Campus Hub</h1>
        <p>See every parcel that arrives on campus, including carrier details, status, pickup deadlines, and admin notes.</p>
        <div class="card-grid" style="margin-top: 32px;">
            <div class="data-card">
                <h3><?= e((string) $packageSummary['awaiting']); ?></h3>
                <p>Awaiting pickup</p>
            </div>
            <div class="data-card">
                <h3><?= e((string) $packageSummary['expiring']); ?></h3>
                <p>Expiring in 30 days</p>
            </div>
            <div class="data-card">
                <h3><?= e((string) $packageSummary['overdue']); ?></h3>
                <p>Overdue cleanup alerts</p>
            </div>
        </div>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Parcel List</h2>
                <p>Admins capture carrier, tracking number, arrival, and pickup info. Anything left for six months is removed automatically.</p>
                <input type="search" class="search-input" placeholder="Search tracking number, carrier or notes" data-role="search" data-target="#package-list">
                <div id="package-list">
                    <?php foreach ($studentPackages as $pkg): ?>
                        <?php
                        $statusClass = match (strtolower($pkg['status'])) {
                            'awaiting pickup' => 'status-pill status-awaiting',
                            'collected' => 'status-pill status-collected',
                            'overdue' => 'status-pill status-overdue',
                            default => 'status-pill status-transit',
                        };
                        $documents = $pkg['documents'] ?? [];
                        ?>
                        <article class="package-card" data-filterable data-expiry="<?= e($pkg['expires_at']); ?>">
                            <img class="carrier-logo" src="<?= e($pkg['logo_url']); ?>" alt="<?= e($pkg['carrier']); ?> logo">
                            <div class="package-meta">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                                    <h3><?= e($pkg['carrier']); ?> · <?= e($pkg['tracking_number']); ?></h3>
                                    <span class="<?= $statusClass; ?>"><?= e($pkg['status']); ?></span>
                                </div>
                                <p><?= e($pkg['status_note']); ?></p>
                                <div class="meta-list">
                                    <div class="meta-item">
                                        <strong>Arrived</strong>
                                        <?= formatDateTime($pkg['arrived_at']); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Pickup deadline</strong>
                                        <?= formatDateTime($pkg['expires_at'], 'd M Y'); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Storage area</strong>
                                        <?= e($pkg['storage_area']); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Last pickup</strong>
                                        <?= formatDateTime($pkg['pickup_time']); ?>
                                    </div>
                                </div>
                                <div style="margin-top:12px;display:flex;flex-wrap:wrap;gap:10px;">
                                    <?php foreach ($documents as $doc): ?>
                                        <span class="badge badge-soft"><?= e($doc); ?></span>
                                    <?php endforeach; ?>
                                </div>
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
                    <a class="active" href="student-home.php">Home</a>
                    <a href="student-lost.php">Lost & Found</a>
                    <a href="student-history.php">History</a>
                    <a href="student-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Pickup Steps</h4>
                <p>Bring your student ID and parcel slip → admin verifies → student name/ID/pickup time are logged → status switches to Collected.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
