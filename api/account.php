<?php
$title = "Welcome to Luxen";
include "../components/header.php";
?>

<style>
    body {
        background: #0f172a;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .bg-visual {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        overflow: hidden;
        z-index: -1;
    }
    
    .blob {
        position: absolute;
        filter: blur(80px);
        opacity: 0.6;
        border-radius: 50%;
        animation: move 15s infinite alternate;
    }

    .blob-1 { top: -10%; left: 20%; width: 500px; height: 500px; background: #6366f1; }
    .blob-2 { bottom: -10%; right: 20%; width: 600px; height: 600px; background: #8b5cf6; animation-delay: -5s; }

    @keyframes move {
        0% { transform: scale(1) translate(0, 0); }
        100% { transform: scale(1.1) translate(20px, -20px); }
    }

    .success-card {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 3rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        max-width: 600px;
        width: 100%;
        margin: auto;
        position: relative;
        z-index: 10;
    }

    .check-container {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem auto;
        box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
    }
    
    .check-icon {
        color: white;
        font-size: 2.5rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 2rem;
    }

    .info-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 1rem;
        border-radius: 12px;
        transition: transform 0.2s;
    }

    .info-item:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.25rem;
        display: block;
    }

    .info-value {
        color: #0f172a;
        font-weight: 600;
        font-size: 1rem;
        word-break: break-all;
    }

    .full-width { grid-column: span 2; }

    .btn-luxen-home {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: white;
        padding: 1rem;
        border-radius: 12px;
        font-weight: 600;
        border: none;
        transition: all 0.3s;
        width: 100%;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-top: 2rem;
    }

    .btn-luxen-home:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.4);
        color: white;
    }
    
    .error-card {
        border-left: 5px solid #ef4444;
    }
</style>

<div class="bg-visual">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</div>

<div class="container py-5 d-flex align-items-center justify-content-center" style="min-height: 80vh;">

<?php
    if (
        isset($_GET["firstName"]) &&
        isset($_GET["lastName"]) &&
        isset($_GET["email"]) &&
        isset($_GET["birth-day"]) &&
        isset($_GET["birth-month"]) &&
        isset($_GET["birth-year"]) &&
        isset($_GET["password"]) &&
        isset($_GET["gender"])
    ) {
        $fName = htmlspecialchars($_GET["firstName"]);
        $lName = htmlspecialchars($_GET["lastName"]);
        $email = htmlspecialchars($_GET["email"]);
        
        $monthNum  = $_GET["birth-month"];
        $monthName = date('F', mktime(0, 0, 0, $monthNum, 10));
        $dob = htmlspecialchars($monthName . " " . $_GET["birth-day"] . ", " . $_GET["birth-year"]);
        
        $gender = ucfirst(htmlspecialchars($_GET["gender"]));
        $passLen = strlen($_GET["password"]);
        $masked = str_repeat("•", $passLen);
?>

    <div class="success-card">
        <div class="text-center">
            <div class="check-container">
                <i class="bi bi-check-lg check-icon">✔</i>
            </div>
            <h1 class="fw-bold text-dark mb-2">Welcome, <?php echo $fName; ?>!</h1>
            <p class="text-secondary mb-4">Your account has been successfully created.</p>
        </div>

        <div class="info-grid">
            <div class="info-item full-width">
                <span class="info-label">Full Name</span>
                <div class="info-value"><?php echo $fName . " " . $lName; ?></div>
            </div>

            <div class="info-item full-width">
                <span class="info-label">Email Address</span>
                <div class="info-value"><?php echo $email; ?></div>
            </div>

            <div class="info-item">
                <span class="info-label">Date of Birth</span>
                <div class="info-value"><?php echo $dob; ?></div>
            </div>

            <div class="info-item">
                <span class="info-label">Gender</span>
                <div class="info-value"><?php echo $gender; ?></div>
            </div>
            
            <div class="info-item full-width">
                <span class="info-label">Password</span>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="info-value text-muted" style="letter-spacing: 2px;"><?php echo $masked; ?></div>
                    <small class="text-success fw-bold" style="font-size: 0.7rem;">ENCRYPTED</small>
                </div>
            </div>
        </div>

        <a href="/index.php" class="btn-luxen-home">Continue to Homepage</a>
    </div>

<?php } else { ?>

    <div class="success-card error-card text-center">
        <div class="check-container" style="background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.3);">
            <i class="bi bi-x-lg check-icon">✖</i>
        </div>
        <h2 class="fw-bold text-dark mb-2">Something went wrong</h2>
        <p class="text-secondary mb-4">We couldn't process your registration because some information is missing.</p>
        <a href="javascript:history.back()" class="btn-luxen-home">Return to Form</a>
    </div>

<?php } ?>

</div>

<?php include "../components/footer.php" ?>