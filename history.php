<?php
session_start();
require_once("config.php");

// 🔐 CHECK DOCTOR LOGIN
if(!isset($_SESSION['userid']) || $_SESSION['occupation'] !== 'doctor'){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="Mobirise v5.2.0, mobirise.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link rel="shortcut icon" href="assets/images/top.jpg" type="image/x-icon">
    <meta name="description" content="">


    <title>Patient History</title>
    <link rel="stylesheet" href="styles/patientDashboard.css">
    <link rel="stylesheet" href="assets/web/assets/mobirise-icons2/mobirise2.css">
    <link rel="stylesheet" href="assets/tether/tether.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap-grid.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap-reboot.min.css">
    <link rel="stylesheet" href="assets/dropdown/css/style.css">
    <link rel="stylesheet" href="assets/socicon/css/styles.css">
    <link rel="stylesheet" href="assets/theme/css/style.css">
    <link rel="preload" as="style" href="assets/mobirise/css/mbr-additional.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/mobirise/css/mbr-additional.css" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>

    <section class="menu cid-s48OLK6784" once="menu" id="menu1-h">
        <nav class="navbar navbar-dropdown navbar-fixed-top navbar-expand-lg">
            <div class="container-fluid">
                <div class="navbar-brand">
                    <span class="navbar-logo">
                        <a href="index.php">
                            <img src="assets/images/feminine-1-335x335.png" alt="login" style="height: 5rem;">
                        </a>
                    </span>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <div class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav nav-dropdown" data-app-modern-menu="true">
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="patientList.php">Patient List</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="doctorDashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="history.php">History</a>
                        </li>
                        <div class="navbar-buttons mbr-section-btn">
                            <a class="btn btn-danger display-4" href="logout.php">
                                Logout
                            </a>
                        </div>
                    </ul>
            </div>
        </nav>
    </section>




    <?php
$did = $_SESSION['userid'];
?>



    <style>
    body {
        background: #ffffff;
    }

    .card-box {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .head {
        color: #ff4da6;
        font-weight: bold;
    }
    </style>

    <section>

        <div class="container mt-5">

            <h2 class="text-center mb-5" style="margin-top: 120px;">📜 Doctor History</h2>

            <!-- ========================= -->
            <!-- 👥 PATIENT VISIT HISTORY -->
            <!-- ========================= -->

            <div class="card-box" style="border-radius: 20px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <h4 class="head">👥 Patient Visit History</h4>

                <table class="table table-hover text-center mt-3" style="border:none;">
                    <thead style="background: linear-gradient(45deg, #ff4da6, #ff009d); color:white;">
                        <tr style="border-radius: 15px 15px 0 0;">
                            <th style="border:none; padding:15px;">Patient Name</th>
                            <th style="border:none; padding:15px;">Email</th>
                            <th style="border:none; padding:15px;">Last Visit</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
            $q2 = "
            SELECT s.username, s.email, MAX(p.created_at) as last_visit
            FROM prescription p
            LEFT JOIN signup_details s ON p.patientId = s.userid
            WHERE p.doctorId='$did'
            GROUP BY p.patientId
            ORDER BY last_visit DESC
            ";

            $r2 = $con->query($q2);

            if($r2 && $r2->num_rows > 0){
                while($row = $r2->fetch_assoc()){
                    $name = $row['username'] ? $row['username'] : "Unknown Patient";
                    $email = $row['email'] ? $row['email'] : "N/A";
                    
                    // Dynamic date formatting
                    $last_visit = date('d M Y, h:i A', strtotime($row['last_visit']));
                    
                    echo "
                    <tr style='border-bottom: 1px solid #eee;'>
                        <td style='font-weight:bold; padding:15px;'>$name</td>
                        <td style='padding:15px;'>$email</td>
                        <td style='padding:15px; color:#ff4da6; font-weight:500;'>$last_visit</td>
                    </tr>
                    ";
                }
            }else{
                echo "<tr><td colspan='3'>No patient visits found</td></tr>";
            }
            ?>

                    </tbody>
                </table>
            </div>


            <!-- ========================= -->
            <!-- 💊 PRESCRIPTION HISTORY -->
            <!-- ========================= -->

            <div class="card-box">
                <h4 class="head">💊 Prescription History</h4>

                <table class="table table-bordered text-center mt-3">
                    <thead style="background:#ff4da6; color:white;">
                        <tr>
                            <th>Patient Name</th>
                            <th>Prescription Title</th>
                            <th>Date</th>
                            <th>View</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
            $q1 = "
            SELECT p.*, s.username 
            FROM prescription p
            LEFT JOIN signup_details s ON p.patientId = s.userid
            WHERE p.doctorId='$did'
            ORDER BY p.created_at DESC
            ";

            $r1 = $con->query($q1);

            if($r1 && $r1->num_rows > 0){
                while($row = $r1->fetch_assoc()){
                    $pid = $row['patientId'];
                    $title = $row['title'];
                    $name = $row['username'] ? $row['username'] : "Unknown Patient";
                    
                    // Dynamic date formatting
                    $date = date('d M Y, h:i A', strtotime($row['created_at']));

                    echo "
                    <tr>
                        <td style='font-weight:bold;'>$name</td>
                        <td>$title</td>
                        <td>$date</td>
                        <td>
                            <a href='patientView.php?id=$pid' class='btn btn-info btn-sm' style='border-radius:20px; background:#4dabf7; border:none;'>
                                View Details
                            </a>
                        </td>
                    </tr>
                    ";
                }
            }else{
                echo "<tr><td colspan='4'>No prescriptions found</td></tr>";
            }
            ?>

                    </tbody>
                </table>
            </div>

        </div>

    </section>


    <?php
include 'includes/d_footer.php';
?>