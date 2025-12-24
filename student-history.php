<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$user    = requireRole('student');
$history = fetchStudentHistory($user['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student · History</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">History</p>
        <h1>Pickup History</h1>
        <p>Each pickup log stores timestamps, officers, and required documents so both students and auditors can verify the trail.</p>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Completed Pickups</h2>
                <p>These parcels have already been collected. Spot an error? Contact the admin desk to amend the log.</p>
                <div class="timeline">
                    <?php foreach ($history as $pkg): ?>
                        <div class="timeline-item">
                            <h3><?= e($pkg['carrier']); ?> · <?= e($pkg['tracking_number']); ?></h3>
                            <p style="margin:6px 0;">Picked up at: <?= formatDateTime($pkg['pickup_time']); ?></p>
                            <div class="meta-list">
                                <div class="meta-item">
                                    <strong>Arrived</strong>
                                    <?= formatDateTime($pkg['arrived_at']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Documents</strong>
                                    <?= e(implode(', ', $pkg['documents'] ?? [])); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Handled by</strong>
                                    <?= e($pkg['received_by'] ?? '—'); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if (empty($history)): ?>
                        <p>No pickup history yet.</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Student Menu</h4>
                <div class="sidebar-menu">
                    <a href="student-home.php">Home</a>
                    <a href="student-lost.php">Lost & Found</a>
                    <a class="active" href="student-history.php">History</a>
                    <a href="student-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Audit Reminder</h4>
                <p>Pickup logs are retained for 24 months and can be exported as Excel files for faculty reviews.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
