<?php
$title = "Login - Luxen";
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
    filter: blur(60px);
    z-index: 0;
    opacity: 0.7;
    border-radius: 50%;
    animation: move 10s infinite alternate;
  }

  .blob-1 { top: -10%; left: -10%; width: 500px; height: 500px; background: #4f46e5; }
  .blob-2 { bottom: -10%; right: -10%; width: 500px; height: 500px; background: #ec4899; animation-delay: -2s; }
  .blob-3 { top: 40%; left: 40%; width: 300px; height: 300px; background: #06b6d4; animation-delay: -4s; }

  @keyframes move {
    0% { transform: translate(0, 0) scale(1); }
    100% { transform: translate(20px, -20px) scale(1.1); }
  }

  .visual-content {
    position: relative;
    z-index: 2;
    color: white;
    max-width: 400px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(20px);
    padding: 3rem;
    border-radius: 24px;
    border: 1px solid rgba(255,255,255,0.1);
  }

  .auth-form-container {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 4rem;
    background: white;
  }

  .form-floating > .form-control {
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    border-radius: 12px;
  }

  .form-floating > .form-control:focus {
    background: #fff;
    border-color: #6366f1;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
  }

  .btn-primary-luxen {
    background: #0f172a;
    color: white;
    padding: 1rem;
    border-radius: 12px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    width: 100%;
  }

  .btn-primary-luxen:hover {
    background: #6366f1;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
  }

  .social-btn {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 12px;
    font-weight: 500;
    color: #1e293b;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .social-btn:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
  }

  .divider {
    display: flex;
    align-items: center;
    text-align: center;
    color: #94a3b8;
    margin: 2rem 0;
    font-size: 0.9rem;
  }

  .divider::before, .divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e2e8f0;
  }
  .divider:not(:empty)::before { margin-right: .5em; }
  .divider:not(:empty)::after { margin-left: .5em; }
  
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

  @media (max-width: 991px) {
    .auth-visual { display: none; }
    .auth-form-container { padding: 2rem; }
  }
</style>

<div class="container-fluid p-0">
    <div class="row g-0 split-screen">
        
        <div class="col-lg-6 auth-form-container">
            <a href="/" class="logo-abs">Luxen.</a>
            
            <div style="max-width: 450px; margin: 0 auto; width: 100%;">
                <div class="mb-5">
                    <h1 class="display-5 fw-bold mb-2">Welcome back</h1>
                    <p class="text-secondary">Please enter your details to access your account.</p>
                </div>

                <form action="api/action.php" method="GET">
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="emailInput" name="email" placeholder="name@example.com">
                        <label for="emailInput">Email address</label>
                    </div>
                    
                    <div class="form-floating mb-3 position-relative">
                        <input type="password" class="form-control" id="passwordInput" name="password" placeholder="Password">
                        <label for="passwordInput">Password</label>
                        <button type="button" onclick="togglePass()" class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-2 text-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label small text-secondary" for="remember">Remember for 30 days</label>
                        </div>
                        <a href="#" class="small fw-semibold text-primary text-decoration-none">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn-primary-luxen mb-4">Sign in</button>
                </form>

                <p class="text-center mt-5 text-secondary">
                    Don't have an account? <a href="/register.php" class="text-dark fw-bold text-decoration-none">Sign up free</a>
                </p>
            </div>
        </div>

        <div class="col-lg-6 auth-visual">
            <div class="blob blob-1"></div>
            <div class="blob blob-2"></div>
            <div class="blob blob-3"></div>
            
            <div class="visual-content text-center">
                <img src="/media/icon.png" width="80" class="mb-4" style="filter: brightness(100); drop-shadow(0 0 10px rgba(255,255,255,0.5));">
                <h2 class="fw-bold mb-3">Redefining Electronics.</h2>
                <p class="text-white-50">Manage your orders, track shipments, and access exclusive member deals.</p>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePass() {
        var x = document.getElementById("passwordInput");
        if (x.type === "password") { x.type = "text"; } else { x.type = "password"; }
    }
</script>

<?php include "components/footer.php" ?>