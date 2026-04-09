<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🔐 CHECK PATIENT LOGIN
if(!isset($_SESSION['userid'])){
    header("Location: login.php");
    exit();
}

include 'config.php';
include 'includes/p_header.php';

$result = $_GET['res'] ?? 'No Data';
$prob = $_GET['prob'] ?? 0;
$risk = $_GET['risk'] ?? 'LOW';

$risk_class = strtolower($risk);
$risk_color = ($risk == 'HIGH') ? '#ff4757' : (($risk == 'MEDIUM') ? '#ffa502' : '#2ed573');
?>

<style>
    :root {
        --risk-color: <?php echo $risk_color; ?>;
    }

    body {
        background: #f8f9fa;
        font-family: 'Inter', sans-serif;
    }

    .result-container {
        max-width: 700px;
        margin: 150px auto 100px;
        background: white;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1);
        text-align: center;
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .result-header {
        background: linear-gradient(135deg, #ff009d 0%, #ff4da6 100%);
        padding: 50px 20px;
        color: white;
    }

    .result-header h2 {
        font-family: 'Dancing Script', cursive;
        font-size: 3rem;
        margin-bottom: 10px;
    }

    .result-body {
        padding: 50px 40px;
    }

    .prob-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 10px solid #f1f2f6;
        border-top-color: var(--risk-color);
        margin: 0 auto 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        color: var(--risk-color);
        position: relative;
        transition: 1s;
    }

    .risk-badge {
        display: inline-block;
        padding: 8px 25px;
        border-radius: 50px;
        background: var(--risk-color);
        color: white;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .diagnosis-text {
        font-size: 1.8rem;
        color: #2f3542;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .suggestions {
        text-align: left;
        background: #fffafa;
        padding: 30px;
        border-radius: 20px;
        border: 1px dashed #ffd1dc;
        margin-top: 40px;
    }

    .suggestions h4 {
        color: #ff009d;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .suggestions ul {
        list-style: none;
        padding: 0;
    }

    .suggestions li {
        margin-bottom: 12px;
        padding-left: 30px;
        position: relative;
        color: #57606f;
    }

    .suggestions li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #2ed573;
        font-weight: bold;
    }

    .action-btns {
        margin-top: 40px;
        display: flex;
        gap: 20px;
        justify-content: center;
    }

    .btn-custom {
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-primary-custom {
        background: #ff009d;
        color: white;
    }

    .btn-outline-custom {
        border: 2px solid #ff009d;
        color: #ff009d;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 0, 157, 0.2);
        color: white;
        background: #ff4da6;
    }
</style>

<div class="container">
    <div class="result-container">
        <div class="result-header">
            <h2>Analysis Result</h2>
            <p>Based on your symptoms and history</p>
        </div>

        <div class="result-body">
            <div class="prob-circle">
                <?php echo $prob; ?>%
            </div>
            
            <div class="risk-badge">
                <?php echo $risk; ?> Risk
            </div>

            <div class="diagnosis-text">
                <?php echo $result; ?>
            </div>

            <p class="text-muted">
                Confidence Level: <b><?php echo $prob; ?>%</b> based on our hybrid scoring algorithm.
            </p>

            <div class="suggestions">
                <h4><i class="mobi-mbri mobi-mbri-idea"></i> Recommended Actions:</h4>
                <ul>
                    <li>Schedule a consultation with a specialist for a definitive diagnosis.</li>
                    <li>Continue tracking your cycle data in the HealthTrack+ dashboard.</li>
                    <li>Maintain a balanced diet rich in leafy greens and iron.</li>
                    <li>Practice stress-reduction techniques like yoga or meditation.</li>
                </ul>
            </div>

            <div class="action-btns">
                <a href="consult-doc.php" class="btn-custom btn-primary-custom">Consult Doctor</a>
                <a href="symptom_checker.php" class="btn-custom btn-outline-custom">Retake Test</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer_1.php'; ?>
