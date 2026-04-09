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
    header("Location: login.php");
    exit();
}

include 'config.php';
include 'includes/p_header.php';
?>

<style>
    :root {
        --primary: #ff009d;
        --secondary: #ff4da6;
        --bg-glass: rgba(255, 255, 255, 0.9);
        --text-dark: #2d3436;
        --shadow: 0 10px 30px rgba(255, 0, 157, 0.1);
    }

    body {
        background: linear-gradient(135deg, #fff5f8 0%, #ffeef2 100%);
        font-family: 'Inter', sans-serif;
    }

    .checker-container {
        max-width: 800px;
        margin: 120px auto 50px;
        padding: 40px;
        background: var(--bg-glass);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        box-shadow: var(--shadow);
    }

    .checker-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .checker-header h1 {
        font-family: 'Dancing Script', cursive;
        color: var(--primary);
        font-size: 3.5rem;
        margin-bottom: 10px;
    }

    .section-title {
        color: var(--secondary);
        font-size: 1.5rem;
        font-weight: 700;
        margin-top: 30px;
        margin-bottom: 20px;
        border-left: 5px solid var(--primary);
        padding-left: 15px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        display: block;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 12px;
        border: 2px solid #ffe3e3;
        padding: 12px 15px;
        transition: 0.3s;
    }

    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(255, 0, 157, 0.1);
    }

    .symptom-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .symptom-item {
        background: white;
        padding: 15px;
        border-radius: 15px;
        border: 2px solid #ffe3e3;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .symptom-item:hover {
        border-color: var(--secondary);
        transform: translateY(-2px);
    }

    .symptom-item input[type="checkbox"] {
        accent-color: var(--primary);
        width: 18px;
        height: 18px;
    }

    .analyze-btn {
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        color: white;
        border: none;
        padding: 15px 40px;
        border-radius: 50px;
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
        width: 100%;
        margin-top: 40px;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(255, 0, 157, 0.2);
    }

    .analyze-btn:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(255, 0, 157, 0.3);
    }

    .input-row {
        display: flex;
        gap: 20px;
    }

    .input-row .form-group {
        flex: 1;
    }
</style>

<div class="container">
    <div class="checker-container">
        <div class="checker-header">
            <h1>Symptom Checker</h1>
            <p class="text-muted">AI-Powered Hybrid Analysis for Women's Health</p>
        </div>

        <form method="POST" action="process_diagnosis.php">
            <div class="section-title">Personal Details</div>
            <div class="input-row">
                <div class="form-group">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" placeholder="e.g. 25" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Weight (kg)</label>
                    <input type="number" step="0.1" name="weight" class="form-control" placeholder="e.g. 60">
                </div>
                <div class="form-group">
                    <label class="form-label">Height (cm)</label>
                    <input type="number" step="0.1" name="height" class="form-control" placeholder="e.g. 165">
                </div>
            </div>

            <div class="input-row">
                <div class="form-group">
                    <label class="form-label">Lifestyle</label>
                    <select name="lifestyle" class="form-control">
                        <option value="Sedentary">Sedentary (Low Activity)</option>
                        <option value="Active">Active (Regular Exercise)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Stress Level</label>
                    <select name="stress" class="form-control">
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                    </select>
                </div>
            </div>

            <div class="section-title">Menstrual Health</div>
            <div class="input-row">
                <div class="form-group">
                    <label class="form-label">Cycle Regularity</label>
                    <select name="cycle_regular" class="form-control">
                        <option value="Regular">Regular</option>
                        <option value="Irregular">Irregular</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Cycle Length (Days)</label>
                    <input type="number" name="cycle_length" class="form-control" placeholder="e.g. 28">
                </div>
                <div class="form-group">
                    <label class="form-label">Typical Flow</label>
                    <select name="flow_type" class="form-control">
                        <option value="Light">Light</option>
                        <option value="Normal">Normal</option>
                        <option value="Heavy">Heavy</option>
                    </select>
                </div>
            </div>

            <div class="section-title">Select Symptoms</div>
            <p class="text-muted mb-3">Choose all that apply to you:</p>
            <div class="symptom-grid">
                <?php
                $symptoms_list = [
                    'fatigue' => '😫 Fatigue',
                    'headache' => '🤕 Headache',
                    'acne' => '🔴 Acne',
                    'weight_gain' => '⚖️ Weight Gain',
                    'hair_loss' => '💇‍♀️ Hair Loss',
                    'facial_hair' => '🧑‍🦰 Facial Hair',
                    'cramps' => '⚡ Cramps',
                    'mood_swings' => '🎭 Mood Swings'
                ];
                foreach ($symptoms_list as $val => $label) {
                    echo "
                    <label class='symptom-item'>
                        <input type='checkbox' name='symptoms[]' value='$val'>
                        <span>$label</span>
                    </label>
                    ";
                }
                ?>
            </div>

            <button type="submit" class="analyze-btn">Start Deep Analysis <i class="mobi-mbri mobi-mbri-play"></i></button>
        </form>
    </div>
</div>

<?php include 'includes/footer_1.php'; ?>
