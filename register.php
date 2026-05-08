<?php
$title = "Create Account - Luxen";
include "components/header.php";
?>

<style>
  body {
    padding-top: 0 !important;
    overflow-x: hidden;
    background: #fff;
  }

  .split-screen {
    min-height: 100vh;
    display: flex;
  }

  .auth-visual {
    background: #0f172a;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 3rem;
  }

  .blob {
    position: absolute;
    filter: blur(80px);
    z-index: 0;
    opacity: 0.7;
    border-radius: 50%;
    animation: move 12s infinite alternate;
  }

  .blob-1 { top: -10%; right: -10%; width: 500px; height: 500px; background: #6366f1; }
  .blob-2 { bottom: -10%; left: -10%; width: 600px; height: 600px; background: #8b5cf6; animation-delay: -3s; }

  @keyframes move {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
  }

  .auth-form-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 4rem;
    background: white;
  }

  .form-floating > .form-control, .form-select-lg {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 12px;
  }

  .form-floating > .form-control:focus, .form-select-lg:focus {
    background: #fff;
    border-color: #6366f1;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
  }

  .btn-primary-luxen {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: white;
    padding: 1rem;
    border-radius: 12px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    width: 100%;
  }

  .btn-primary-luxen:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.3);
  }

  .gender-selector input[type="radio"] { display: none; }
  
  .gender-selector label {
    display: block;
    width: 100%;
    padding: 1rem;
    text-align: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s;
    color: #64748b;
    font-weight: 500;
  }

  .gender-selector input[type="radio"]:checked + label {
    background: #eff6ff;
    border-color: #6366f1;
    color: #6366f1;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2);
  }

  .logo-abs {
      position: absolute;
      top: 30px;
      left: 30px;
      z-index: 10;
      font-weight: 800;
      font-size: 1.5rem;
      color: #0f172a;
      text-decoration: none;
  }
  
  .logo-abs.white { color: white; left: auto; right: 30px; }

  @media (max-width: 991px) {
    .auth-visual { display: none; }
    .auth-form-container { padding: 2rem; }
    .logo-abs.white { display: none; }
  }
</style>

<div class="container-fluid p-0">
    <div class="row g-0 split-screen">
        
        <div class="col-lg-5 auth-visual">
            <a href="/" class="logo-abs white">Luxen.</a>
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            
            <div class="position-relative z-2 text-center text-white px-5">
                <h1 class="display-4 fw-bold mb-4">Join the<br>Revolution.</h1>
                <p class="lead opacity-75">Be the first to know about new drops, get member-only pricing, and track your gear.</p>
            </div>
        </div>

        <div class="col-lg-7 auth-form-container">
            <a href="/" class="logo-abs d-lg-none">Luxen.</a>
            
            <div style="max-width: 600px; margin: 0 auto; width: 100%;">
                <div class="mb-5">
                    <h2 class="fw-bold mb-2">Create an Account</h2>
                    <p class="text-secondary">It only takes a minute to get started.</p>
                </div>

                <form action="api/action.php" method="POST">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="firstName" id="firstName" placeholder="John">
                                <label for="firstName">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="lastName" id="lastName" placeholder="Doe">
                                <label for="lastName">Last Name</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com">
                        <label for="email">Email Address</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                        <label for="password">Create Password</label>
                    </div>

                    <label class="form-label fw-bold small text-uppercase text-secondary mb-2">Gender</label>
                    <div class="row g-3 mb-4">
                        <div class="col-6 gender-selector">
                            <input type="radio" name="gender" id="male" value="male">
                            <label for="male">Male</label>
                        </div>
                        <div class="col-6 gender-selector">
                            <input type="radio" name="gender" id="female" value="female">
                            <label for="female">Female</label>
                        </div>
                    </div>

                    <label class="form-label fw-bold small text-uppercase text-secondary mb-2">Date of Birth</label>
                    <div class="row g-2 mb-4">
                        <div class="col-3">
                            <select name="birth-day" class="form-select form-select-lg">
                                <option selected disabled>Day</option>
                                <?php for($i=1; $i<=31; $i++){ echo "<option value='$i'>$i</option>"; } ?>
                            </select>
                        </div>
                        <div class="col-5">
                            <select name="birth-month" class="form-select form-select-lg">
                                <option selected disabled>Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <select name="birth-year" class="form-select form-select-lg">
                                <option selected disabled>Year</option>
                                <?php 
                                    $currentYear = date("Y");
                                    for($i=$currentYear; $i>=1920; $i--){ echo "<option value='$i'>$i</option>"; } 
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label small text-secondary" for="terms">
                            I agree to the <a href="#" class="text-dark fw-bold text-decoration-none">Terms of Service</a> and <a href="#" class="text-dark fw-bold text-decoration-none">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-primary-luxen mb-4">Create Account</button>
                    
                    <p class="text-center text-secondary">
                        Already have an account? <a href="/login.php" class="text-dark fw-bold text-decoration-none">Log in</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php" ?>