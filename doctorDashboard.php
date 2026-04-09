<?php
session_start();
require_once("./config.php");

// 🔐 CHECK DOCTOR LOGIN
if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}
if($_SESSION['occupation'] !== 'doctor'){
    if($_SESSION['occupation'] === 'patient'){
        header("Location: patientDashboard.php");
    } else {
        header("Location: login.php");
    }
    exit();
}

$did = $_SESSION['userid'];

// 📊 TOTAL PATIENTS
$q1 = "SELECT COUNT(*) as total FROM signup_details WHERE occupation='patient'";
$r1 = $con->query($q1);
$totalPatients = 0;

if($r1 && $row1 = $r1->fetch_assoc()){
    $totalPatients = $row1['total'];
}

// 📊 TOTAL PRESCRIPTIONS BY THIS DOCTOR
$q2 = "SELECT COUNT(*) as total FROM prescription WHERE doctorId='$did'";
$r2 = $con->query($q2);
$totalPrescriptions = 0;

if($r2 && $row2 = $r2->fetch_assoc()){
    $totalPrescriptions = $row2['total'];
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


    <title>Doctor Dashboard</title>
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


    <!--section class="info3 cid-smHa3xqxC6 mbr-parallax-background" style="margin-top:30px;">
        <div class="mbr-overlay" style="opacity:0.6;background-color:rgb(255,177,138);"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="card col-12 col-lg-10">
                    <div class="card-wrapper">
                        <div class="card-box align-center">
                            <h4 class="card-title mb-4 display-1">
                                <strong style="font-family:'Dancing Script', cursive;">
                                    Doctor Dashboard
                                </strong>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section-->


    <style>
    body {
        background: #ffffff;
    }

    .card-box {
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        color: white;
    }

    .card1 {
        background: #ff6b6b;
    }

    .card2 {
        background: #4dabf7;
    }

    .card3 {
        background: #51cf66;
    }
    </style>


    <div class="container mt-5">

        <h2 class="text-center mb-5" style="margin-top: 120px;">👨‍⚕️ Doctor Dashboard</h2>

        <!-- ROW 1 -->
        <div class="row align-items-center mb-4">

            <div class="col-md-6">
                <div class="card-box card1">
                    <h3><?php echo $totalPatients; ?></h3>
                    <p>Total Patients</p>
                </div>
            </div>

            <div class="col-md-6 text-center">
                <img src="assets/images/patient.jpg" class="img-fluid" style="max-height:200px;">
            </div>

        </div>

        <!-- ROW 2 -->
        <div class="row align-items-center mb-4">

            <div class="col-md-6 text-center">
                <img src="assets/images/prescription.jpg" class="img-fluid" style="max-height:200px;">
            </div>

            <div class="col-md-6">
                <div class="card-box card2">
                    <h3><?php echo $totalPrescriptions; ?></h3>
                    <p>Your Prescriptions</p>
                </div>
            </div>

        </div>

        <!-- ROW 3 -->
        <div class="row align-items-center mb-4">

            <div class="col-md-6">
                <a href="patientList.php" style="text-decoration:none;">
                    <div class="card-box card3">
                        <h3>➡</h3>
                        <p>Manage Patients</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 text-center">
                <img src="assets/images/manage.jpg" class="img-fluid" style="max-height:200px;">
            </div>

        </div>

    </div>

    <?php
include 'includes/d_footer.php';
?>