<?php
session_start();
require_once("config.php");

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


    <title>Patient List</title>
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
// 🔐 OPTIONAL: CHECK ROLE (recommended)
$did = $_SESSION['userid'];

// 🔍 SEARCH FUNCTIONALITY
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM signup_details 
              WHERE occupation='patient' 
              AND (username LIKE '%$search%' OR email LIKE '%$search%')";
}else{
    $query = "SELECT * FROM signup_details WHERE occupation='patient'";
}

$result = $con->query($query);
?>


    <section id="patient-dashboard">

        <div class="container mt-5">

            <h2 class="text-center mb-4" style="margin-top: 120px;">👨‍⚕️ Patient List</h2>

            <!-- 🔍 SEARCH BAR -->
            <form method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-10">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or email"
                            value="<?php echo $search; ?>">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>

            <!-- 📋 PATIENT TABLE -->
            <table class="table table-bordered table-striped text-center">

                <thead style="background-color: #ff009d">
                    <tr>
                        <th style="color: #ffffff">Patient Name</th>
                        <th style="color: #ffffff">Email</th>
                        <th style="color: #ffffff">View</th>
                        <th style="color: #ffffff">Add Prescription</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $pid = $row['userid'];
                $name = $row['username'];
                $email = $row['email'];

                echo "
                <tr>
                    <td>$name</td>
                    <td>$email</td>

                    <td>
                        <a href='patientView.php?id=$pid' class='btn btn-info btn-sm'>
                            View
                        </a>
                    </td>

                    <td>
                        <a href='patientView.php?id=$pid#addPrescription' class='btn btn-success btn-sm'>
                    Add Prescription
                </a>
                    </td>
                </tr>
                ";
            }
        }else{
            echo "<tr><td colspan='4'>No patients found</td></tr>";
        }
        ?>

                </tbody>
            </table>

            <!-- 🔙 BACK BUTTON -->
            <div class="text-center mt-4">
                <a href="doctorDashboard.php" class="btn btn-secondary">Back to Dashboard</a>
            </div>



    </section>

    <?php
include 'includes/d_footer.php';
?>