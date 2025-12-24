<?php
require_once __DIR__ . '/data.php';

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

if (isset($_SESSION['user'])) {
	$target = $_SESSION['user']['role'] === 'admin' ? 'admin-home.php' : 'student-home.php';
	header('Location: ' . $target);
	exit;
}

$packageSummary = fetchPackageSummary();
$lostSummary    = fetchLostSummary();
$loginError     = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Campus Inventory Portal</title>
	<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<main>
	<section class="hero">
		<p class="badge badge-soft">Semester Beta · December 2025</p>
		<h1>Campus Inventory Tracking & Lost + Found</h1>
		<p>
			Centralize parcel and lost-and-found workflows: admins log every arrival in real time,
			students review the live queue online, and anything unclaimed for six months is cleared responsibly.
		</p>
		<div class="card-grid" style="margin-top: 28px;">
			<div class="data-card">
				<h3><?= e((string) $packageSummary['total']); ?></h3>
				<p>Total active packages</p>
			</div>
			<div class="data-card">
				<h3><?= e((string) $packageSummary['expiring']); ?></h3>
				<p>Expiring within 30 days</p>
			</div>
			<div class="data-card">
				<h3><?= e((string) $lostSummary['open']); ?></h3>
				<p>Lost items awaiting claim</p>
			</div>
		</div>
	</section>

	<div class="layout">
		<div class="content">
			<section class="section">
				<h2>Login Options</h2>
				<p>Select the student or admin role to continue. Accounts are validated against the MySQL database so everyone sees live data.</p>
				<?php if ($loginError): ?>
					<div class="sidebar-card" style="margin-top:16px;background:#fff5f5;border:1px solid #f5c2c2;">
						<strong style="display:block;margin-bottom:6px;">Login Error</strong>
						<span><?= e($loginError); ?></span>
					</div>
				<?php endif; ?>

				<div class="card-grid">
					<div class="data-card">
						<p class="badge badge-soft">Student Access</p>
						<h3>Student Portal</h3>
						<p>Review parcels, lost-and-found items, and pickup history.</p>
						<form action="login.php" method="post" style="margin-top: 12px;">
							<input type="hidden" name="role" value="student">
							<div class="form-grid">
								<label>
									Student Email
									<input type="email" name="email" placeholder="nkx105@campus.edu.my" required>
								</label>
								<label>
									Password
									<input type="password" name="password" placeholder="••••••" required>
								</label>
							</div>
							<button class="btn btn-primary" type="submit" style="margin-top: 16px;">Continue as Student</button>
						</form>
					</div>

					<div class="data-card">
						<p class="badge badge-soft">Admin Access</p>
						<h3>Admin Console</h3>
						<p>Capture new parcels, upload lost items, and monitor operational analytics.</p>
						<form action="login.php" method="post" style="margin-top: 12px;">
							<input type="hidden" name="role" value="admin">
							<div class="form-grid">
								<label>
									Staff Email
									<input type="email" name="email" placeholder="siti.aisyah@campus.edu.my" required>
								</label>
								<label>
									Password
									<input type="password" name="password" placeholder="••••••" required>
								</label>
							</div>
							<button class="btn btn-outline" type="submit" style="margin-top: 16px;">Continue as Admin</button>
						</form>
					</div>
				</div>
			</section>
		</div>

		<aside class="sidebar-right">
			<div class="sidebar-card">
				<h4>Live Insights</h4>
				<div class="sidebar-menu">
					<a href="student-home.php">Pending pickups <span class="badge badge-soft"><?= e((string) $packageSummary['awaiting']); ?></span></a>
					<a href="admin-packages.php">Overdue packages <span class="badge badge-danger"><?= e((string) $packageSummary['overdue']); ?></span></a>
					<a href="student-lost.php">Lost items <span class="badge badge-success"><?= e((string) $lostSummary['total']); ?></span></a>
				</div>
			</div>
			<div class="sidebar-card">
				<h4>Process Tips</h4>
				<p>
					Parcels older than six months are disposed with supervisor approval; when releasing a parcel, capture the student ID, name, and pickup timestamp.
				</p>
				<p>
					Lost-and-found entries must include the discovery location, a photo, and claimant details once collected.
				</p>
			</div>
		</aside>
	</div>
</main>

<script src="assets/js/main.js"></script>
</body>
</html>
