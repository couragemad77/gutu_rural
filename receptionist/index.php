<?php require_once '../templates/dashboard_header.php'; ?>

<h1>Receptionist Dashboard</h1>
<p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["fullName"]); ?>!</strong></p>

<!-- We will add dynamic content here later -->
<div class="kpi-cards">
    <div class="card">
        <h3>Total Appointments Today</h3>
        <p class="value">0</p>
    </div>
    <div class="card">
        <h3>Patients Checked-In</h3>
        <p class="value">0</p>
    </div>
</div>

<?php require_once '../templates/dashboard_footer.php'; ?>