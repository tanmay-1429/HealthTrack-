<?php
include 'config.php'; // DB connection: $con
session_start();

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$patient_id = $_SESSION['userid'];

// Get form data
$age = $_POST['age'] ?? 0;
$weight = $_POST['weight'] ?? 0;
$height = $_POST['height'] ?? 0;
$lifestyle = $_POST['lifestyle'] ?? 'Sedentary';
$stress = $_POST['stress'] ?? 'Low';
$cycle = $_POST['cycle_regular'] ?? 'Regular';
$cycle_length = $_POST['cycle_length'] ?? 0;
$flow = $_POST['flow_type'] ?? 'Normal';

$symptoms = isset($_POST['symptoms']) ? $_POST['symptoms'] : [];
$symptoms_text = implode(",", $symptoms);


// ------------------
// 🧠 HYBRID LOGIC (Rule + Scoring)
// ------------------

$score = 0;
$result = "General Checkup Recommended";

// Helper function
function hasSymptom($symptoms, $value) {
    return in_array($value, $symptoms);
}

// ---- RULE BASED (Specific Conditions) ----
if ($cycle == "Irregular" && hasSymptom($symptoms, "acne") && hasSymptom($symptoms, "weight_gain")) {
    $result = "Possible Hormonal Imbalance (PCOS Symptoms)";
} else if ($flow == "Heavy" && hasSymptom($symptoms, "cramps") && hasSymptom($symptoms, "fatigue")) {
    $result = "Possible Menorrhagia (Heavy Bleeding)";
}

// ---- SCORING (Confidence Simulation) ----
if ($cycle == "Irregular") $score += 2;
if (hasSymptom($symptoms, "acne")) $score += 2;
if (hasSymptom($symptoms, "weight_gain")) $score += 2;
if (hasSymptom($symptoms, "hair_loss")) $score += 2;
if (hasSymptom($symptoms, "facial_hair")) $score += 2;
if ($stress == "High") $score += 1;
if ($stress == "Medium") $score += 0.5;

// Max score is roughly 10-12
$probability = min(($score / 10) * 100, 100);

// ---- RISK DETERMINATION ----
if ($probability > 70) {
    $risk = "HIGH";
} elseif ($probability > 40) {
    $risk = "MEDIUM";
} else {
    $risk = "LOW";
}


// ------------------
// 💾 SAVE TO DATABASE (Prepared Statement)
// ------------------

// Auto-create table if not exists (Safety)
$con->query("CREATE TABLE IF NOT EXISTS patient_analysis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    age INT,
    weight FLOAT,
    height FLOAT,
    lifestyle VARCHAR(20),
    stress VARCHAR(20),
    cycle_regular VARCHAR(20),
    cycle_length INT,
    flow_type VARCHAR(20),
    symptoms TEXT,
    result VARCHAR(100),
    probability INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$stmt = $con->prepare("INSERT INTO patient_analysis 
(patient_id, age, weight, height, lifestyle, stress, cycle_regular, cycle_length, flow_type, symptoms, result, probability) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if ($stmt === false) {
    $tables = [];
    $res = $con->query("SHOW TABLES");
    while($row = $res->fetch_array()) $tables[] = $row[0];
    die("Statement Preparation Failed: " . $con->error . ". Available tables: " . implode(", ", $tables));
}

$stmt->bind_param("iiddsssssssi", $patient_id, $age, $weight, $height, $lifestyle, $stress, $cycle, $cycle_length, $flow, $symptoms_text, $result, $probability);

if ($stmt->execute()) {
    // 🚀 REDIRECT TO RESULT
    header("Location: result.php?res=" . urlencode($result) . "&prob=$probability&risk=$risk");
} else {
    echo "Database Error: " . $stmt->error;
}
$stmt->close();
exit();
?>
