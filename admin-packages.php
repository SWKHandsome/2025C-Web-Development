<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$user = requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['action'])) {
        header('Location: admin-packages.php');
        exit;
    }

    if ($_POST['action'] === 'add-package') {
        try {
            createPackage($_POST);
            $_SESSION['flash'] = 'Package created successfully.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to add package: ' . $e->getMessage();
        }
    }

    if ($_POST['action'] === 'mark-collected' && isset($_POST['package_id'])) {
        try {
            markPackageCollected((int) $_POST['package_id'], $user['name']);
            $_SESSION['flash'] = 'Package marked as collected.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to update package: ' . $e->getMessage();
        }
    }

    header('Location: admin-packages.php');
    exit;
}

$packages   = fetchPackages();
$flash      = $_SESSION['flash'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_error']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Packages</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Packages</p>
        <h1>Parcel Management</h1>
        <p>See the same list students view, plus admin-only controls for intake, filtering, and expiry alerts. Use the Add button to capture new parcel records.</p>
        <button class="btn btn-primary" data-toggle-target="#add-package-form" style="margin-top: 16px;">+ Add Package</button>
    </section>

    <div class="layout">
        <div class="content">
            <?php if ($flash): ?>
                <div class="sidebar-card" style="background:#e7fff3;border:1px solid #8fe0b8;">
                    <?= e($flash); ?>
                </div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="sidebar-card" style="background:#fff5f5;border:1px solid #f5c2c2;">
                    <?= e($flashError); ?>
                </div>
            <?php endif; ?>
            <section id="add-package-form" class="section" hidden>
                <h2>Add New Parcel</h2>
                <p>Capture the tracking number, carrier, arrival timestamp, and storage area. Update the status after the student collects it.</p>
                <form class="form-grid" method="post">
                    <input type="hidden" name="action" value="add-package">
                    <label>
                        Tracking Number
                        <input type="text" name="tracking_number" placeholder="e.g., LMY105873452MY" required>
                    </label>
                    <label>
                        Carrier
                        <select name="carrier" required>
                            <option value="">Select carrier</option>
                            <option value="Lalamove">Lalamove</option>
                            <option value="Lazada">Lazada</option>
                            <option value="Shopee">Shopee</option>
                            <option value="Pos Laju">Pos Laju</option>
                        </select>
                    </label>
                    <label>
                        Recipient ID
                        <input type="text" name="recipient_id" placeholder="STU-XXXX" required>
                    </label>
                    <label>
                        Arrival Date & Time
                        <input type="datetime-local" name="arrived_at" required>
                    </label>
                    <label>
                        Storage Area
                        <input type="text" name="storage_area" placeholder="Rack / Locker" required>
                    </label>
                    <label>
                        Notes
                        <textarea rows="3" name="notes" placeholder="e.g., fragile, keep chilled"></textarea>
                    </label>
                    <button type="submit" class="btn btn-primary">Save Parcel</button>
                </form>
            </section>

            <section class="section">
                <h2>Parcel List</h2>
                <input type="search" class="search-input" placeholder="Filter by student, carrier, status" data-role="search" data-target="#admin-package-list">
                <div id="admin-package-list">
                    <?php foreach ($packages as $pkg): ?>
                        <?php
                        $statusClass = match (strtolower($pkg['status'])) {
                            'awaiting pickup' => 'status-pill status-awaiting',
                            'collected'       => 'status-pill status-collected',
                            'overdue'         => 'status-pill status-overdue',
                            default           => 'status-pill status-transit',
                        };
                        $documents = $pkg['documents'] ?? [];
                        ?>
                        <article class="package-card" data-filterable data-expiry="<?= e($pkg['expires_at']); ?>">
                            <img class="carrier-logo" src="<?= e($pkg['logo_url']); ?>" alt="<?= e($pkg['carrier']); ?> logo">
                            <div class="package-meta">
                                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                                    <h3><?= e($pkg['tracking_number']); ?> · <?= e($pkg['recipient_name']); ?> (<?= e($pkg['recipient_id']); ?>)</h3>
                                    <span class="<?= $statusClass; ?>"><?= e($pkg['status']); ?></span>
                                </div>
                                <p><?= e($pkg['status_note']); ?></p>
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
                                        <strong>Expires</strong>
                                        <?= formatDateTime($pkg['expires_at'], 'd M Y'); ?>
                                    </div>
                                    <div class="meta-item">
                                        <strong>Pickup time</strong>
                                        <?= formatDateTime($pkg['pickup_time']); ?>
                                    </div>
                                </div>
                                <div style="margin-top:12px;display:flex;flex-wrap:wrap;gap:10px;">
                                    <?php foreach ($documents as $doc): ?>
                                        <span class="badge badge-soft"><?= e($doc); ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap;">
                                    <?php if (strtolower($pkg['status']) !== 'collected'): ?>
                                        <form method="post">
                                            <input type="hidden" name="action" value="mark-collected">
                                            <input type="hidden" name="package_id" value="<?= e((string) $pkg['id']); ?>">
                                            <button class="btn btn-outline" type="submit">Mark Picked Up</button>
                                        </form>
                                    <?php endif; ?>
                                    <button class="btn btn-outline" type="button">Send Reminder</button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Admin Menu</h4>
                <div class="sidebar-menu">
                    <a href="admin-home.php">Dashboard</a>
                    <a class="active" href="admin-packages.php">Packages</a>
                    <a href="admin-lost.php">Lost & Found</a>
                    <a href="admin-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Expiring Soon</h4>
                <p>The system highlights parcels in orange 30 days before cleanup, making it easy to email reminders proactively.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
