<?php
/* gutu-hospital/backend/appointment_handler.php */

require_once "config.php";
session_start();

// Security check: only allow logged-in patients to perform actions here.
if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] != 'patient') {
    http_response_code(403); 
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {

    $action = $_POST['action'];

    // This block handles the request for getting available time slots.
    if ($action == 'get_available_slots') {
        // ... (This part remains unchanged)
        $doctorId = $_POST['doctorId'];
        $date = $_POST['date'];
        $startTime = new DateTime('09:00');
        $endTime = new DateTime('17:00');
        $interval = new DateInterval('PT30M');
        $sql = "SELECT appointmentDateTime FROM appointments WHERE doctorId = ? AND DATE(appointmentDateTime) = ?";
        $stmt = mysqli_prepare($link, $sql);
        mysqli_stmt_bind_param($stmt, "is", $doctorId, $date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $bookedSlots = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $bookedSlots[] = (new DateTime($row['appointmentDateTime']))->format('H:i');
        }
        mysqli_stmt_close($stmt);
        $allSlots = [];
        $period = new DatePeriod($startTime, $interval, $endTime);
        foreach ($period as $time) {
            $allSlots[] = $time->format('H:i');
        }
        $availableSlots = array_diff($allSlots, $bookedSlots);
        header('Content-Type: application/json');
        echo json_encode(array_values($availableSlots));
        exit;
    }

    // --- NEW: LOGIC TO BOOK THE APPOINTMENT ---
    if ($action == 'book_appointment') {
        // 1. Get all the data from the form submission
        $patientId = $_SESSION['id']; // Get patient ID from the session
        $doctorId = $_POST['doctorId'];
        $department = $_POST['department'];
        $date = $_POST['date'];
        $time = $_POST['time'];

        // 2. Combine date and time into a single DATETIME format for MySQL
        $appointmentDateTime = $date . ' ' . $time;

        // 3. Prepare the INSERT statement
        $sql = "INSERT INTO appointments (patientId, doctorId, department, appointmentDateTime, status) VALUES (?, ?, ?, ?, 'pending')";
        
        if ($stmt = mysqli_prepare($link, $sql)) {
            // 4. Bind the variables to the statement
            mysqli_stmt_bind_param($stmt, "iiss", $patientId, $doctorId, $department, $appointmentDateTime);

            // 5. Execute the statement and send a response
            if (mysqli_stmt_execute($stmt)) {
                // Success
                http_response_code(200);
                echo json_encode(["message" => "Appointment booked successfully!"]);
            } else {
                // Failure
                http_response_code(500);
                echo json_encode(["message" => "Error: Could not book appointment."]);
            }
            mysqli_stmt_close($stmt);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Error: Database prepare statement failed."]);
        }
        exit;
    }
}

mysqli_close($link);
?>