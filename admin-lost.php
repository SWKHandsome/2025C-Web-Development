<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'add-lost') {
        try {
            createLostItem($_POST);
            $_SESSION['flash'] = 'Lost item added.';
        } catch (Throwable $e) {
            $_SESSION['flash_error'] = 'Unable to add item: ' . $e->getMessage();
        }
    }

    header('Location: admin-lost.php');
    exit;
}

$lostItems  = fetchLostItems();
$flash      = $_SESSION['flash'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash'], $_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Lost & Found</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Lost Items</p>
        <h1>Lost-Item Management</h1>
        <p>When a lost item arrives, admins record its location, time, notes, and a photo. The Add button lets you log a new entry instantly.</p>
        <button class="btn btn-primary" data-toggle-target="#add-lost-form" style="margin-top: 16px;">+ Add Lost Item</button>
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
            <section id="add-lost-form" class="section" hidden>
                <h2>Add Lost Item</h2>
                <form class="form-grid" method="post">
                    <input type="hidden" name="action" value="add-lost">
                    <label>
                        Item Name
                        <input type="text" name="name" placeholder="e.g., Black Wallet" required>
                    </label>
                    <label>
                        Found Location
                        <input type="text" name="found_location" placeholder="Building / Floor / Spot" required>
                    </label>
                    <label>
                        Found Date & Time
                        <input type="datetime-local" name="found_at" required>
                    </label>
                    <label>
                        Upload Photo URL
                        <input type="url" name="photo_url" placeholder="https://..." required>
                    </label>
                    <label>
                        Status
                        <select name="status">
                            <option value="Awaiting Claim">Awaiting Claim</option>
                            <option value="Claimed">Claimed</option>
                            <option value="Overdue">Overdue</option>
                        </select>
                    </label>
                    <label>
                        Notes
                        <textarea rows="3" name="notes" placeholder="Add a short description"></textarea>
                    </label>
                    <button type="submit" class="btn btn-primary">Save Item</button>
                </form>
            </section>

            <section class="section">
                <h2>Lost Item List</h2>
                <?php foreach ($lostItems as $item): ?>
                    <?php
                    $statusClass = match (strtolower($item['status'])) {
                        'awaiting claim' => 'badge badge-warning',
                        'claimed'        => 'badge badge-success',
                        default          => 'badge badge-danger',
                    };
                    ?>
                    <article class="lost-card" data-expiry="<?= e($item['expires_at']); ?>">
                        <img class="item-photo" src="<?= e($item['photo_url']); ?>" alt="<?= e($item['name']); ?>">
                        <div class="lost-meta">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                                <h3><?= e($item['name']); ?> · <?= e($item['code']); ?></h3>
                                <span class="<?= $statusClass; ?>"><?= e($item['status']); ?></span>
                            </div>
                            <div class="meta-list">
                                <div class="meta-item">
                                    <strong>Found location</strong>
                                    <?= e($item['found_location']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Found at</strong>
                                    <?= formatDateTime($item['found_at']); ?>
                                </div>
                                <div class="meta-item">
                                    <strong>Expires</strong>
                                    <?= formatDateTime($item['expires_at'], 'd M Y'); ?>
                                </div>
                            </div>
                            <p style="margin-top:12px;color:var(--muted);">Note: <?= e($item['note']); ?></p>
                            <div style="margin-top:16px;display:flex;gap:10px;flex-wrap:wrap;">
                                <button class="btn btn-outline" type="button">Assign Student</button>
                                <button class="btn btn-outline" type="button">Mark as Claimed</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Admin Menu</h4>
                <div class="sidebar-menu">
                    <a href="admin-home.php">Dashboard</a>
                    <a href="admin-packages.php">Packages</a>
                    <a class="active" href="admin-lost.php">Lost & Found</a>
                    <a href="admin-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Expiry Policy</h4>
                <p>Lost items unclaimed after 90 days are donated; IDs or documents are escalated to campus security.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
