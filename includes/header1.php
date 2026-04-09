<!DOCTYPE html>
<html  >
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="Mobirise v5.2.0, mobirise.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link rel="shortcut icon" href="assets/images/top.jpg" type="image/x-icon">
    <meta name="description" content="">
    
    
    <title>HealthTrack+ for Women</title>
    <link rel="stylesheet" href="styles/breastCancerTool.css">
    <link rel="stylesheet" href="styles/pcosTool.css">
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
                        <img src="assets/images/feminine-1-335x335.png" alt="Mobirise" style="width:300px; height:80px;">
                    </a>
                </span>
            </div>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav nav-dropdown" data-app-modern-menu="true">
                    <?php 
                    $is_logged_in = isset($_SESSION['userid']);
                    $dashboard_link = "login.php";
                    $tracker_link = "signup.php";
                    $consult_link = "signup.php";
                    $labs_link = "signup.php";

                    if($is_logged_in) {
                        if($_SESSION['occupation'] === 'doctor') {
                            $dashboard_link = "doctorDashboard.php";
                            $tracker_link = "patientList.php"; // Doctors manage patients
                            $consult_link = "history.php";
                            $labs_link = "patientList.php";
                        } else {
                            $dashboard_link = "patientDashboard.php";
                            $tracker_link = "Tracker.php";
                            $consult_link = "consult-doc.php";
                            $labs_link = "labs.php";
                        }
                    }
                    ?>
                    <li class="nav-item">
                        <a class="nav-link link text-black display-4" href="index.php#features1-n">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link link text-black display-4" href="index.php#tabs1-p">Health Awareness</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link link text-black display-4" href="<?php echo $dashboard_link; ?>">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link link text-black dropdown-toggle display-4" href="#" data-toggle="dropdown-submenu" aria-expanded="false">Booking</a>
                        <div class="dropdown-menu">
                            <a class="text-black dropdown-item display-4" href="<?php echo $labs_link; ?>">Lab Appointment</a>
                            <a class="text-black dropdown-item display-4" href="<?php echo $consult_link; ?>">Expert Consultancy</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link link text-black display-4" href="<?php echo $tracker_link; ?>">Period Tracker</a>
                    </li>
                </ul>
                
                <div class="navbar-buttons mbr-section-btn">
                    <?php if($is_logged_in): ?>
                        <a class="btn btn-danger display-4" href="logout.php">
                            Log Out
                        </a>
                    <?php else: ?>
                        <a class="btn btn-danger display-4" href="login.php">
                            Log In/ Sign Up
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
