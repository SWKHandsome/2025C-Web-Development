<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/data.php';

$user            = requireRole('student');
$studentProfile  = fetchStudentProfile($user['id']);

if (!$studentProfile) {
    http_response_code(404);
    echo 'Student profile not found.';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student · Profile</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
    <section class="hero">
        <p class="badge badge-soft">Profile</p>
        <h1><?= e($studentProfile['name']); ?></h1>
        <p>Student ID <?= e($studentProfile['student_id']); ?> · <?= e($studentProfile['program']); ?> (<?= e($studentProfile['year_label']); ?>)</p>
    </section>

    <div class="layout">
        <div class="content">
            <section class="section">
                <h2>Core Information</h2>
                <div class="profile-card">
                    <div class="profile-grid">
                        <div>
                            <span>Email</span>
                            <strong><?= e($studentProfile['email']); ?></strong>
                        </div>
                        <div>
                            <span>Phone</span>
                            <strong><?= e($studentProfile['phone']); ?></strong>
                        </div>
                        <div>
                            <span>Residential Address</span>
                            <strong><?= e($studentProfile['address']); ?></strong>
                        </div>
                        <div>
                            <span>Locker</span>
                            <strong><?= e($studentProfile['locker']); ?></strong>
                        </div>
                        <div>
                            <span>Preferred Carrier</span>
                            <strong><?= e($studentProfile['preferred_carrier']); ?></strong>
                        </div>
                        <div>
                            <span>Emergency Contact</span>
                            <strong><?= e($studentProfile['emergency_contact']); ?></strong>
                        </div>
                        <div>
                            <span>Student ID Valid Till</span>
                            <strong><?= formatDateTime($studentProfile['id_valid_till'], 'd M Y'); ?></strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2>Pickup Preferences</h2>
                <p>Use these preferences to brief admins on fragile items, cold-chain needs, or custom reminders.</p>
                <div class="add-panel">
                    <form class="form-grid">
                        <label>
                            Notification method
                            <select>
                                <option>SMS</option>
                                <option>Email</option>
                                <option>Campus App Push</option>
                            </select>
                        </label>
                        <label>
                            Temperature handling
                            <select>
                                <option>No special requirement</option>
                                <option>Chilled</option>
                                <option>Frozen</option>
                            </select>
                        </label>
                        <label>
                            Additional notes
                            <textarea rows="3" placeholder="e.g., inspect the box before handover or keep upright"></textarea>
                        </label>
                    </form>
                </div>
            </section>
        </div>

        <aside class="sidebar-right">
            <div class="sidebar-card">
                <h4>Student Menu</h4>
                <div class="sidebar-menu">
                    <a href="student-home.php">Home</a>
                    <a href="student-lost.php">Lost & Found</a>
                    <a href="student-history.php">History</a>
                    <a class="active" href="student-profile.php">Profile</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
            <div class="sidebar-card">
                <h4>Security Policy</h4>
                <p>Always show your student card and parcel slip at pickup. If a friend collects on your behalf, add an authorization note here first.</p>
            </div>
        </aside>
    </div>
</main>
<script src="assets/js/main.js"></script>
</body>
</html>
