<!-- gutu-hospital/templates/dashboard_header.php -->
<?php
// Initialize the session
session_start();

// Check if the user is logged in, if not then redirect him to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: /gutu-hospital/index.php");
    exit;
}

$userRole = $_SESSION["role"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gutu Rural Hospital</title>
    <!-- We link both stylesheets. style.css for variables, dashboard.css for layout -->
    <link rel="stylesheet" href="/gutu-hospital/assets/css/style.css">
    <link rel="stylesheet" href="/gutu-hospital/assets/css/dashboard.css">
</head>
<body class="dashboard-body">
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Gutu Hospital</h2>
            <p>Role: <?php echo ucfirst($userRole); ?></p>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <?php if ($userRole == 'patient'): ?>
                    <li><a href="/gutu-hospital/patient/index.php" class="active">Dashboard</a></li>
                    <li><a href="/gutu-hospital/patient/book-appointment.php">Book Appointment</a></li>
                    <li><a href="/gutu-hospital/patient/history.php">Appointment History</a></li>
                    <li><a href="/gutu-hospital/patient/settings.php">Settings</a></li>
                <?php elseif ($userRole == 'doctor'): ?>
                    <li><a href="/gutu-hospital/doctor/index.php" class="active">Dashboard</a></li>
                    <li><a href="/gutu-hospital/doctor/schedule.php">My Schedule</a></li>
                    <li><a href="/gutu-hospital/doctor/settings.php">Settings</a></li>
                <?php elseif ($userRole == 'receptionist'): ?>
                    <li><a href="/gutu-hospital/receptionist/index.php" class="active">Dashboard</a></li>
                    <li><a href="/gutu-hospital/receptionist/manage-doctors.php">Manage Doctors</a></li>
                    <li><a href="/gutu-hospital/receptionist/analytics.php">Analytics</a></li>
                    <li><a href="/gutu-hospital/receptionist/settings.php">Settings</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <a href="/gutu-hospital/backend/auth.php?action=logout" class="btn logout-btn">Logout</a>
    </aside>

    <main class="main-content">