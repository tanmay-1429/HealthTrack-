<?php
include 'config.php';
require 'mail.php';

$today = date('Y-m-d');

// GET USERS WHOSE PERIOD IS TODAY
$query = "
SELECT p.patientId, p.next_period, s.email 
FROM period_tracker p
JOIN signup_details s ON p.patientId = s.userid
WHERE p.next_period = '$today' 
AND p.reminder_sent = 0
";

$result = mysqli_query($con, $query);

while($row = mysqli_fetch_assoc($result)){

    $pid = $row['patientId'];
    $email = $row['email'];
    $predict = $row['next_period'];

    // LINKS
    $yesLink = "http://localhost/HealthTrack/response.php?pid=$pid&res=yes";
    $noLink  = "http://localhost/HealthTrack/response.php?pid=$pid&res=no";

    // EMAIL
    $subject = "Period Reminder 🌸";

    $body = "
        <h2>Reminder 🌸</h2>
        <p>Your predicted period date is <b>$predict</b></p>
        <p>Did your period start today?</p>

        <a href='$yesLink' style='background:green;color:white;padding:10px;'>✅ YES</a>
        <br><br>
        <a href='$noLink' style='background:red;color:white;padding:10px;'>❌ NO</a>
    ";

    // SEND MAIL
    sendMail($email, $subject, $body);

    // ✅ MARK AS SENT (ADD THIS)
    mysqli_query($con, "UPDATE period_tracker 
    SET reminder_sent = 1 
    WHERE patientId = '$pid' 
    AND next_period = '$predict'");
}

echo "Reminders sent!";
?>