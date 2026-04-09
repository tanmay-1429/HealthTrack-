<?php
include 'config.php';

$pid = $_GET['pid'];
$res = $_GET['res'];

$status = ($res == 'yes') ? "Started" : "Not Started";

$query = "UPDATE period_tracker 
SET response='$status' 
WHERE patientId='$pid' 
ORDER BY next_period DESC LIMIT 1";

mysqli_query($con, $query);

echo "<h2>Response recorded: $status</h2>";
?>