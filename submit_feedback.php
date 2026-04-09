<?php
session_start();
require_once('config.php');

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $pid = $_SESSION['userid'];
    $message = mysqli_real_escape_string($con, $_POST['message']);

    $query = "INSERT INTO feedback (patientId, message) VALUES ('$pid', '$message')";

    if ($con->query($query)) {
        echo "<script>
            alert('Thank you for your feedback!');
            window.location.href = 'patientDashboard.php';
        </script>";
    } else {
        echo "Error: " . $con->error;
    }
} else {
    header("Location: patientDashboard.php");
}
?>
