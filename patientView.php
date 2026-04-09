<?php
session_start();
require_once("config.php");

// 🔐 CHECK DOCTOR LOGIN
if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}
if($_SESSION['occupation'] !== 'doctor'){
    // If a patient tries to access doctor view, redirect to patient dashboard instead of just logging out
    if($_SESSION['occupation'] === 'patient'){
        header("Location: patientDashboard.php");
    } else {
        header("Location: login.php");
    }
    exit();
}

$did = $_SESSION['userid'];

// ✅ CHECK PATIENT ID
if(!isset($_GET['id'])){
    echo "Patient not selected";
    exit();
}

$pid = $_GET['id'];

// 👤 FETCH PATIENT DETAILS
$q1 = "SELECT * FROM signup_details WHERE userid='$pid'";
$r1 = $con->query($q1);

if($r1 && $r1->num_rows > 0){
    $patient = $r1->fetch_assoc();
    $name = $patient['username'];
    $email = $patient['email'];
}else{
    echo "Patient not found";
    exit();
}

// ➕ ADD PRESCRIPTION
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $prescription = mysqli_real_escape_string($con, $_POST['prescription']);

    $presid = uniqid('PRES_');

    $q2 = "INSERT INTO prescription(prescription_id, doctorId, patientId, title, prescription)
           VALUES('$presid','$did','$pid','$title','$prescription')";

    if($con->query($q2)){
        echo "<script>alert('Prescription added successfully!'); window.location.href='patientView.php?id=$pid';</script>";
        exit();
    }else{
        echo "<h3 style='color:red'>Error adding prescription: " . $con->error . "</h3>";
    }
}

// ❌ DELETE PRESCRIPTION
if(isset($_GET['delete_pres'])){
    $pres_to_delete = mysqli_real_escape_string($con, $_GET['delete_pres']);
    $q_del = "DELETE FROM prescription WHERE prescription_id = '$pres_to_delete'";
    if($con->query($q_del)){
        echo "<script>alert('Prescription deleted!'); window.location.href='patientView.php?id=$pid';</script>";
        exit();
    }
}

// ✏️ UPDATE PRESCRIPTION (If form submitted)
if(isset($_POST['update_pres'])){
    $pres_to_update = mysqli_real_escape_string($con, $_POST['pres_id']);
    $new_title = mysqli_real_escape_string($con, $_POST['title']);
    $new_content = mysqli_real_escape_string($con, $_POST['prescription']);

    $q_up = "UPDATE prescription SET title='$new_title', prescription='$new_content' 
             WHERE prescription_id = '$pres_to_update'";
    if($con->query($q_up)){
        echo "<script>alert('Prescription updated successfully!'); window.location.href='patientView.php?id=$pid';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>


    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="Mobirise v5.2.0, mobirise.com">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link rel="shortcut icon" href="assets/images/top.jpg" type="image/x-icon">
    <meta name="description" content="">


    <title>Patient List</title>
    <link rel="stylesheet" href="styles/patientList.css">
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
                            <a class="nav-link link text-black display-4" href="history.php">Histroy</a>
                        </li>

                        <div class="navbar-buttons mbr-section-btn">
                            <a class="btn btn-danger display-4" href="logout.php">
                                Logout
                            </a>
                        </div>
                    </ul>
                </div>
            </div>
        </nav>
    </section>



    <style>
    body {
        background: #ffffff;
    }

    .card-box {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border: 5px solid pink;
    }

    .head {
        font-weight: bold;
        color: #ff6b6b;
    }
    </style>

    <section id="patient-dashboard">
        <div class="container mt-5">

            <h2 class="text-center mb-4" style="margin-top: 120px;">👩 Patient Details</h2>

            <!-- 👤 PATIENT INFO -->
            <div class="card-box">
                <p><span class="head">Name:</span> <?php echo $name; ?></p>
                <p><span class="head">Email:</span> <?php echo $email; ?></p>
            </div>

            <!-- 📅 PERIOD HISTORY -->
            <div class="card-box">
                <h4 class="head">📅 Period History</h4>

                <?php
        $q3 = "SELECT * FROM period_tracker 
               WHERE patientId='$pid' 
               ORDER BY start_date DESC";

        $r3 = $con->query($q3);

        if($r3 && $r3->num_rows > 0){
            while($row = $r3->fetch_assoc()){
                echo "
                <div style='margin-bottom:15px; border-bottom: 1px dashed pink; padding-bottom: 10px;'>
                    <p style='margin-bottom:5px;'>
                        <strong>Period:</strong> {$row['start_date']} to {$row['end_date']} 
                        <span style='color:#ff009d; font-weight:bold; margin-left:20px;'>Next Predicted: {$row['next_period']}</span>
                    </p>
                    <p style='margin-bottom:0;'>
                        <span style='background:#fff0f6; color:#ff009d; padding:2px 10px; border-radius:15px; font-size:0.9rem;'>🌊 Flow: {$row['flow']}</span>
                        <span style='background:#f0f7ff; color:#007bff; padding:2px 10px; border-radius:15px; font-size:0.9rem; margin-left:10px;'>😊 Mood: {$row['mood']}</span>
                    </p>
                </div>
                ";
            }
        }else{
            echo "<p>No period history found</p>";
        }
        ?>
            </div>

            <!-- 💊 PRESCRIPTIONS -->
            <div class="card-box">
                <h4 class="head">💊 Prescriptions</h4>

                <?php
        // 🛡️ SAFETY CHECK: Only order by created_at if the column actually exists
        $check_created = $con->query("SHOW COLUMNS FROM prescription LIKE 'created_at'");
        $order_by = ($check_created && $check_created->num_rows > 0) ? "ORDER BY created_at DESC" : "ORDER BY prescription_id DESC";

        $q4 = "SELECT * FROM prescription 
               WHERE patientId='$pid' AND doctorId='$did'
               $order_by";

        $r4 = $con->query($q4);

        if($r4 && $r4->num_rows > 0){
           while($row = $r4->fetch_assoc()){
                $id = $row['prescription_id'];
                
                // Use original date if available, otherwise show N/A
                $date = (isset($row['created_at']) && !empty($row['created_at'])) 
                        ? date('d M Y, h:i A', strtotime($row['created_at'])) 
                        : "N/A";

                // Safely prepare data for JavaScript
                $js_id = json_encode($id);
                $js_title = json_encode($row['title']);
                $js_prescription = json_encode($row['prescription']);

                echo "
                <div style='margin-bottom:20px; padding:20px; border:1px solid #ffc0cb; border-radius:15px; background: #fffafb; position:relative;'>
                    <div style='position:absolute; top:15px; right:15px;'>
                        <button onclick='editPrescription($js_id, $js_title, $js_prescription)' class='btn btn-warning btn-sm' style='font-size:0.7rem;'>✏️ Edit</button>
                        <a href='patientView.php?id=$pid&delete_pres=$id' onclick=\"return confirm('Are you sure you want to delete this prescription? It will be removed from both your records and the patientdashboard.')\" class='btn btn-danger btn-sm' style='font-size:0.7rem;'>❌ Delete</a>
                    </div>
                    <strong style='color:#ff009d; font-size:1.1rem;'>{$row['title']}</strong><br>
                    <p style='margin:10px 0; color:#555; white-space: pre-line;'>{$row['prescription']}</p>
                    <small style='color:gray;'><i class='mobi-mbri mobi-mbri-calendar'></i> Added on: $date</small>
                </div>
                ";
            }
        }else{
            echo "<p>No prescriptions yet</p>";
        }
        ?>
            </div>

            <!-- ✏️ EDIT PRESCRIPTION MODAL (Hidden by default) -->
            <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999;">
                <div style="background:white; padding:30px; border-radius:20px; width:50%; margin:100px auto; border: 5px solid pink;">
                    <h4 class="head">✏️ Edit Prescription</h4>
                    <form method="post">
                        <input type="hidden" name="pres_id" id="edit_id">
                        <div class="form-group mb-3">
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <textarea name="prescription" id="edit_content" class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" name="update_pres" class="btn btn-primary">Save Changes</button>
                        <button type="button" onclick="document.getElementById('editModal').style.display='none'" class="btn btn-secondary">Cancel</button>
                    </form>
                </div>
            </div>

            <script>
            function editPrescription(id, title, content) {
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_title').value = title;
                document.getElementById('edit_content').value = content;
                document.getElementById('editModal').style.display = 'block';
            }
            </script>

            <!-- ➕ ADD PRESCRIPTION -->
            <div class="card-box container mt-5" id="addPrescription">
                <h4 class="head">➕ Add Prescription</h4>

                <form method="post">

                    <div class="form-group mb-3">
                        <input type="text" name="title" class="form-control" placeholder="Prescription Title" required>
                    </div>

                    <div class="form-group mb-3">
                        <textarea name="prescription" class="form-control" rows="4"
                            placeholder="Write medicines, dosage, instructions..." required></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn btn-danger">
                        Add Prescription
                    </button>

                </form>
            </div>
        </div>



    </section>


    <?php
include 'includes/d_footer.php';
?>