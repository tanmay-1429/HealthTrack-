<?php
    require_once(__DIR__ . '/../config.php');
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $pid = $_SESSION['userid'];
    $query= "SELECT * FROM prescription WHERE patientId='$pid'";
    

   
    
?>
<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="generator" content="Mobirise v5.2.0, mobirise.com">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">

<link rel="shortcut icon" href="/HealthTrack/assets/images/top.jpg" type="image/x-icon">

<title>Patient Dashboard</title>

<link rel="stylesheet" href="/HealthTrack/styles/patientDashboard.css">
<link rel="stylesheet" href="/HealthTrack/assets/web/assets/mobirise-icons2/mobirise2.css">
<link rel="stylesheet" href="/HealthTrack/assets/tether/tether.min.css">
<link rel="stylesheet" href="/HealthTrack/assets/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="/HealthTrack/assets/bootstrap/css/bootstrap-grid.min.css">
<link rel="stylesheet" href="/HealthTrack/assets/bootstrap/css/bootstrap-reboot.min.css">
<link rel="stylesheet" href="/HealthTrack/assets/dropdown/css/style.css">
<link rel="stylesheet" href="/HealthTrack/assets/socicon/css/styles.css">
<link rel="stylesheet" href="/HealthTrack/assets/theme/css/style.css">

<link rel="preload" as="style" href="/HealthTrack/assets/mobirise/css/mbr-additional.css">
<link rel="preconnect" href="https://fonts.gstatic.com">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="/HealthTrack/assets/mobirise/css/mbr-additional.css" type="text/css">
</head>

<body>

    <section class="menu cid-s48OLK6784" once="menu" id="menu1-h">
        <nav class="navbar navbar-dropdown navbar-fixed-top navbar-expand-lg">
            <div class="container-fluid">
                <div class="navbar-brand">
                    <span class="navbar-logo">
                        <a href="index2.php">
                            <img src="/HealthTrack/assets/images/feminine-1-335x335.png" alt="login" style="height: 5rem;">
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
                            <a class="nav-link link text-black display-4" href="/HealthTrack/index2.php#features1-n">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="/HealthTrack/index2.php#tabs1-p">Health Awareness</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="/HealthTrack/patientDashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link link text-black dropdown-toggle display-4" href="#"
                                data-toggle="dropdown-submenu" aria-expanded="false">Booking</a>
                            <div class="dropdown-menu">
                                <a class="text-black dropdown-item display-4" href="/HealthTrack/labs.php">Lab Appointment</a>
                                <a class="text-black dropdown-item display-4" href="/HealthTrack/consult-doc.php">Expert
                                    Consultancy</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="/HealthTrack/Tracker.php">Period Tracker</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="/HealthTrack/symptom_checker.php" style="color: #ff009d !important; font-weight: bold;">Symptom Checker</a>
                        </li>

                        <div class="navbar-buttons mbr-section-btn">
                            <a class="btn btn-danger display-4" href="/HealthTrack/logout.php">
                                Logout
                            </a>
                        </div>
                    </ul>
                </div>
            </div>
        </nav>
    </section>