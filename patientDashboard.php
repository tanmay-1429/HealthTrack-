<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔐 CHECK PATIENT LOGIN
if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}
if($_SESSION['occupation'] !== 'patient'){
    if($_SESSION['occupation'] === 'doctor'){
        header("Location: doctorDashboard.php");
    } else {
        header("Location: login.php");
    }
    exit();
}

include 'config.php';
require_once 'mail.php';
include 'includes/p_header.php';

$pid = $_SESSION['userid']; // Ensure $pid is available

// 🔔 CHECK FOR UPCOMING PERIOD REMINDERS
$rem_q = "SELECT * FROM period_tracker 
          WHERE patientId='$pid' AND reminder_sent = 0 
          ORDER BY created_at DESC LIMIT 1";
$rem_res = $con->query($rem_q);

if($rem_res && $row = $rem_res->fetch_assoc()){
    $next_date = $row['next_period'];
    $tracker_id = $row['tracker_id'];
    
    $today = new DateTime();
    $target = new DateTime($next_date);
    $interval = $today->diff($target);
    $days_diff = $interval->format('%r%a'); // %r gives - if in past, %a is absolute days

    // If period is in 2 days or less (but not already passed significantly)
    if($days_diff <= 2 && $days_diff >= 0){
        
        $user_info = $con->query("SELECT email, username FROM signup_details WHERE userid='$pid'")->fetch_assoc();
        $u_email = $user_info['email'];
        $u_name = $user_info['username'];
        
        $subject = "Gentle Reminder: Your period is approaching! 🌸";
        $body = "
            <div style='font-family: Arial, sans-serif; padding: 20px; border: 2px solid #ff4da6; border-radius: 15px;'>
                <h2 style='color: #ff4da6;'>Hi $u_name,</h2>
                <p>This is a gentle reminder from <b>HealthTrack+</b>.</p>
                <p>Based on your last tracking, your next period is expected on:</p>
                <div style='background: #fff0f6; padding: 20px; text-align: center; border-radius: 10px; margin: 20px 0;'>
                    <span style='font-size:1.8rem; color:#ff009d; font-weight:bold;'>$next_date</span>
                </div>
                <p>Make sure you have your supplies ready and take some time for self-care! 💜</p>
                <br>
                <p>Stay healthy,<br><b>Team HealthTrack+</b></p>
            </div>
        ";
        
        if(sendMail($u_email, $subject, $body)){
            // Mark as sent so they don't get 100 emails
            $con->query("UPDATE period_tracker SET reminder_sent = 1 WHERE tracker_id = '$tracker_id'");
        }
    }
}
?>

<section class="info3 cid-smHa3xqxC6 mbr-parallax-background" id="info3-r" style="margin-top:80px;">
    <div class="mbr-overlay" style="opacity: 0.6; background-color: rgb(255, 177, 138);">
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="card col-12 col-lg-10">
                <div class="card-wrapper">
                    <div class="card-box align-center">
                        <h4 class="card-title mbr-fonts-style align-center mb-4 display-1"><strong
                                style="font-family: 'Dancing Script', cursive;">Patient Dashboard</strong></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="patient-dashboard">




    <div class="dashboard-main-card">
        <div class="dashboard-card-head">
            Period Tracker History
        </div>

        <?php
$query = "SELECT * FROM period_tracker WHERE patientId='$pid' ORDER BY start_date DESC LIMIT 12";
$res = $con->query($query);

if($res){
    while($row=$res->fetch_array()){
        $start = $row['start_date'];
        $end = $row['end_date'];
        $next = $row['next_period'];
        $flow = $row['flow'];
        $mood = $row['mood'];

        echo "
        <div class='report-list' style='display:flex; flex-direction:column; gap:5px;'>
            <div>
                <strong>Period:</strong> $start to $end &emsp;&emsp;
                <span style='color:#ff009d;'>Next Predicted: $next</span>
            </div>
            <div>
                <span class='badge' style='background:#fff0f6; color:#ff009d; border:1px solid #ffd1dc;'>🌊 Flow: $flow</span>
                <span class='badge' style='background:#f0f7ff; color:#007bff; border:1px solid #cce5ff; margin-left:10px;'>😊 Mood: $mood</span>
            </div>
        </div>
        ";
    }
}
?>
    </div>



    <div class="dashboard-main-card">
        <div class="dashboard-card-head" style="background: linear-gradient(135deg, #ff009d, #ff4da6); color: white;">
            👩‍⚕️ Doctor Consultation & Prescriptions
        </div>

        <div style="padding: 20px;">
            <table class="table table-hover" style="border-radius: 10px; overflow: hidden; border: 1px solid #ffd1dc;">
                <thead style="background: #fff0f6; color: #ff009d;">
                    <tr>
                        <th>Doctor Name</th>
                        <th>Title / Subject</th>
                        <th>Prescription Details</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $pid = $_SESSION['userid'];

                // 🛡️ SAFETY CHECK: Only order by created_at if the column actually exists
                $check_created = $con->query("SHOW COLUMNS FROM prescription LIKE 'created_at'");
                $order_by = ($check_created && $check_created->num_rows > 0) ? "ORDER BY p.created_at DESC" : "ORDER BY p.prescription_id DESC";

                $query = "
                SELECT p.*, s.username as doctor_name 
                FROM prescription p
                LEFT JOIN signup_details s ON p.doctorId = s.userid
                WHERE p.patientId='$pid'
                $order_by
                ";
                $res = $con->query($query);

                if($res && $res->num_rows > 0){
                    while($row = $res->fetch_assoc()){
                        $title = $row['title'];
                        $prescription = $row['prescription'];
                        $doc_name = $row['doctor_name'] ? "Dr. " . $row['doctor_name'] : "Consultant";
                        
                        // Use original date if available, otherwise show N/A
                        $date = (isset($row['created_at']) && !empty($row['created_at'])) 
                                ? date('d M Y, h:i A', strtotime($row['created_at'])) 
                                : "N/A";

                        echo "
                        <tr>
                            <td style='font-weight: bold; color: #ff4da6;'>$doc_name</td>
                            <td>$title</td>
                            <td style='max-width: 300px; white-space: pre-line;'>$prescription</td>
                            <td><span class='badge bg-pink' style='background: linear-gradient(45deg, #ff4da6, #ff009d); color: white; padding: 5px 10px; border-radius: 20px;'>$date</span></td>
                        </tr>
                        ";
                    }
                } else if (!$res) {
                    echo "<tr><td colspan='4' class='text-center' style='color:red;'>SQL Error: " . $con->error . "</td></tr>";
                } else {
                    echo "<tr><td colspan='4' class='text-center'>No prescriptions found for ID: $pid</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!--div id="sub-card">
        <div class="dashboard-card">
            <div class="dashboard-card-head">
                Lab Reports
            </div>

        </div>
        <div class="dashboard-card">
            <div class="dashboard-card-head">
                Appointment History
            </div>

        </div>
    </div-->



    <!-- =========================== -->
    <!-- MISSION & VISION SECTION -->
    <!-- =========================== -->
    <section id="mission-vision" style="padding: 60px 20px; background: linear-gradient(135deg, #fff0f6 0%, #ffe3e3 100%); border-radius: 30px; margin: 40px 10px;">
        <div class="container text-center">
            <h2 style="font-family: 'Dancing Script', cursive; color: #ff009d; font-size: 3rem; margin-bottom: 30px;">Our Journey</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255,0,157,0.1); height: 100%;">
                        <h3 style="color: #ff4da6;"><i class="mobi-mbri mobi-mbri-idea"></i> Our Mission</h3>
                        <p style="color: #666; font-size: 1.1rem; line-height: 1.6;">To empower every woman with the knowledge and tools they need to track, understand, and optimize their menstrual health with privacy and ease.</p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(255,0,157,0.1); height: 100%;">
                        <h3 style="color: #ff4da6;"><i class="mobi-mbri mobi-mbri-preview"></i> Our Vision</h3>
                        <p style="color: #666; font-size: 1.1rem; line-height: 1.6;">A world where menstrual health is normalized, accessible, and integrated seamlessly into daily life through innovative technology.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================== -->
    <!-- OUR TEAM SECTION -->
    <!-- =========================== -->
    <section id="our-team" style="padding: 60px 20px;">
        <div class="container text-center">
            <h2 style="font-family: 'Dancing Script', cursive; color: #ff009d; font-size: 3rem; margin-bottom: 40px;">Meet Our Team</h2>
            <div class="row justify-content-center">
                <?php
                $team = [
                    ['name' => 'Atharv Kokane', 'role' => 'Project Lead', 'img' => 'assets/images/team1.jpg'],
                    ['name' => 'Tanmay Hirnak', 'role' => 'Tech Specialist', 'img' => 'assets/images/team2.jpg'],
                    ['name' => 'Shravan Pokharkar', 'role' => 'UI/UX Designer', 'img' => 'assets/images/team3.jpg']
                ];
                foreach ($team as $member) {
                    echo "
                    <div class='col-md-4 mb-4'>
                        <div style='background: white; padding: 20px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: transform 0.3s;'>
                            <div style='width: 120px; height: 120px; background: #ffc0cb; border-radius: 50%; margin: 0 auto 15px; overflow: hidden;'>
                                <img src='{$member['img']}' alt='{$member['name']}' style='width:100%; height:100%; object-fit:cover;' onerror=\"this.src='https://via.placeholder.com/120?text=Member'\">
                            </div>
                            <h4 style='color: #333;'>{$member['name']}</h4>
                            <p style='color: #ff4da6; font-weight: bold;'>{$member['role']}</p>
                        </div>
                    </div>
                    ";
                }
                ?>
            </div>
        </div>
    </section>

   <!-- =========================== -->
    <!-- TESTIMONIALS SECTION -->
    <!-- =========================== -->
    <section id="testimonials" style="padding: 60px 20px; background-color: #fff;">
        <div class="container">
            <h2 class="text-center" style="font-family: 'Dancing Script', cursive; color: #ff009d; font-size: 3rem; margin-bottom: 40px;">What Our Users Say</h2>
            <div class="row">
                <?php
                $t_res = $con->query("SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 3");
                if($t_res && $t_res->num_rows > 0){
                    while($t_row = $t_res->fetch_assoc()){
                        echo "
                        <div class='col-md-4 mb-4'>
                            <div style='background: #fff8fb; padding: 25px; border-left: 5px solid #ff4da6; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);'>
                                <p style='font-style: italic; color: #555;'>\"{$t_row['content']}\"</p>
                                <h5 style='color: #ff4da6; margin-top: 15px;'>- {$t_row['name']}</h5>
                                <div style='color: #ffc107;'>".str_repeat('★', $t_row['rating'])."</div>
                            </div>
                        </div>
                        ";
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- =========================== -->
    <!-- FEEDBACK SECTION -->
    <!-- =========================== -->
    <section id="feedback" style="padding: 60px 20px; background: linear-gradient(to right, #ff4da6, #ff009d); border-radius: 0 100px 0 100px; margin: 40px 10px; color: white;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 style="font-family: 'Dancing Script', cursive; font-size: 3.5rem;">Your Feedback Matters!</h2>
                    <p style="font-size: 1.2rem; opacity: 0.9;">Help us improve HealthTrack+ for you and millions of other women worldwide.</p>
                </div>
                <div class="col-lg-6">
                    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.2);">
                        <form action="submit_feedback.php" method="POST">
                            <div class="form-group mb-3">
                                <label style="color: #333;">Tell us your thoughts:</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="Your experience, suggestions, or concerns..." required style="border-radius: 10px; border: 1px solid #ffd1dc;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100" style="background: #ff009d; border: none; padding: 12px; border-radius: 10px; font-weight: bold; font-size: 1.1rem; transition: 0.3s;">
                                Send Feedback <i class="mobi-mbri mobi-mbri-paper-plane"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</section>


<?php
include 'includes/footer_1.php';
?>