<?php
    session_start();
    if(isset($_POST['doctor'])){
        require_once('config.php');
        $u_name= mysqli_real_escape_string($con, $_POST['u_name']);
        $pass= $_POST['password'];
        $password1= crypt($pass,$u_name);
        
        // 🛡️ Explicitly check for 'doctor' occupation
        $query = "SELECT * FROM signup_details WHERE username='$u_name' AND occupation='doctor'";
        $result = $con->query($query);
 
        if(!$result){
            die("Query Failed: " . $con->error);
        }

        $row= $result->fetch_array();
        if(!$row){
            echo "<p style='color:red; text-align:center; margin-top:20px;'>Access Denied: No doctor account found with this name.</p>";
        } else {
            if($row['password']== $password1 ){
                $login_query = "INSERT INTO login_details (userid, username, login_status) VALUES ('$row[userid]', '$row[username]', 'success')";
                $con->query($login_query);

                $_SESSION['username']= $row['username'];
                $_SESSION['userid']=$row['userid'];
                $_SESSION['occupation']='doctor';

                header('location: ./doctorDashboard.php');
                exit();
            } else {
                echo "<h3 style='color:red; text-align:center;'>Incorrect Password</h3>";
            }
        }
        $con->close();
    }
    if(isset($_POST['patient'])){
        require_once('config.php');
        $u_name= mysqli_real_escape_string($con, $_POST['u_name']);
        $pass= $_POST['password'];
        $password1= crypt($pass,$u_name);
        
        // 🌸 Explicitly check for 'patient' occupation
        $query = "SELECT * FROM signup_details WHERE username='$u_name' AND (occupation='patient' OR occupation='other' OR occupation='')";
        $result = $con->query($query);

        if(!$result){
            die("Query Failed: " . $con->error);
        }

        $row = $result->fetch_array();
        if(!$row){
            echo "<p style='color:red; text-align:center; margin-top:20px;'>No such patient user found.</p>";
        } else {
            if($row['password']== $password1 ){
                $login_query = "INSERT INTO login_details (userid, username, login_status) VALUES ('$row[userid]', '$row[username]', 'success')";
                $con->query($login_query);

                $_SESSION['username']= $row['username'];
                $_SESSION['userid'] = $row['userid'];
                $_SESSION['occupation'] = 'patient';

                header('location: ./patientDashboard.php');
                exit();
            } else {
                echo "<h3 style='color:red; text-align:center;'>Incorrect Password</h3>";
            }
        }
        $con->close();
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


    <title>Login</title>
    <link rel="stylesheet" href="styles/login.css">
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
</head>

<body>

    <section class="menu cid-s48OLK6784" once="menu" id="menu1-h" style="margin-top: 47px;">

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
                            <a class="nav-link link text-black display-4" href="signup.php">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="signup.php">Health Awareness</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="signup.php">Dashboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link link text-black dropdown-toggle display-4" href="#"
                                data-toggle="dropdown-submenu" aria-expanded="false">Booking</a>
                            <div class="dropdown-menu">
                                <a class="text-black dropdown-item display-4" href="signup.php">Lab Appointment</a>
                                <a class="text-black dropdown-item display-4" href="signup.php">Expert Consultancy</a>
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link link text-black display-4" href="signup.php">Period Tracker</a>
                        </li>
                    </ul>

                    <div class="navbar-buttons mbr-section-btn">
                        <a class="btn btn-danger display-4" href="signup.php">
                            Log In/ Sign Up
                        </a>
                    </div>
                </div>
        </nav>
    </section>


    <section class="image1 login-section" id="image1-m" style="padding:0px 10%;">
        <div class="container login">
            <div class="col-12 col-lg-6">
                <img src="assets/images/login.jpg" alt="log-in">
            </div>
            <div class="col-12 col-lg-6">
                <div class="text-wrapper align-items-right">
                    <h3 class="mbr-section-title mbr-fonts-style  display-5">
                        <strong style="font-family: 'Dancing Script', cursive; ">Log In</strong>
                    </h3>
                    <div>
                        <form method="post">
                            <div class="form-floating form-field-login">
                                <label for="u_name">Username</label>
                                <input type="text" class="form-control" id="floatingInput" placeholder="Name"
                                    name="u_name" required>
                            </div>
                            <div class="form-floating form-field-login">
                                <label for="password">Password</label>
                                <input type="password" class="form-control" id="floatingPassword" placeholder="Password"
                                    name="password" required>
                            </div>
                            <button type="submit" class="btn btn-danger" name="patient">Login As Patient</button>
                            OR
                            <button type="submit" class="btn btn-danger" name="doctor">Login As Doctor</button>
                            <div class="form-floating form-field-login" style="text-align:center; margin:15px;">
                                <a href="signup.php">New member? Click here to Sign up.</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php
include 'includes/footer.php';
?>