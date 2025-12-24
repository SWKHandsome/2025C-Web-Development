<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$user          = requireRole('admin');
$adminProfile  = fetchAdminProfile($user['id']);

if (!$adminProfile) {
    http_response_code(404);
    echo 'Admin profile not found.';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Profile</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Admin Profile</p>
        <h1><?= e($adminProfile['name']); ?></h1>
        <p><?= e($adminProfile['role']); ?> · <?= e($adminProfile['shift']); ?></p>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Contact Information</h2>
                <div class="profile-card">
                    <div class="profile-grid">
                        <div>
                            <span>Staff ID</span>
                            <strong><?= e($adminProfile['admin_id']); ?></strong>
                        </div>
                        <div>
                            <span>Email</span>
                            <strong><?= e($adminProfile['email']); ?></strong>
                        </div>
                        <div>
                            <span>Phone</span>
                            <strong><?= e($adminProfile['phone']); ?></strong>
                        </div>
                        <div>
                            <span>Extension</span>
                            <strong><?= e($adminProfile['extension']); ?></strong>
                        </div>
                        <div>
                            <span>Office</span>
                            <strong><?= e($adminProfile['office']); ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>Shift Log & Metrics</h2>
                <div class="card-grid">
                    <div class="data-card">
                        <h3>18</h3>
                        <p>Packages verified this week</p>
                    </div>
                    <div class="data-card">
                        <h3>6</h3>
                        <p>Lost items processed</p>
                    </div>
                    <div class="data-card">
                        <h3>3</h3>
                        <p>Overdue escalations</p>
                    </div>
                </div>
                <div class="timeline">
                    <div class="timeline-item">
                        <h3>Shelf audit completed</h3>
                        <p>Checked racks A-C, disposed expired packages.</p>
                    </div>
                    <div class="timeline-item">
                        <h3>Lost & found photo session</h3>
                        <p>Uploaded new photos for LF-2031, LF-2050.</p>
                    </div>
                </div>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Admin Menu</h4>
                <div class="sidebar-menu">
                    <a href="admin-home.php">Dashboard</a>
                    <a href="admin-packages.php">Packages</a>
                    <a href="admin-lost.php">Lost & Found</a>
                    <a class="active" href="admin-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Handover Tips</h4>
                <p>Before ending your shift, sync parcel statuses, expiry lists, and lost-item photos so the next team can continue smoothly.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
