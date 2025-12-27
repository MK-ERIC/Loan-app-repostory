<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Loan Payback Prediction System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ===== GENERAL ===== */
*{ margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif; }
body{ background:#f4f6fb; color:#333; scroll-behavior: smooth; }

/* ===== NAVBAR ===== */
nav{
  background:#fff; padding:20px 60px; display:flex; justify-content:space-between; align-items:center;
  box-shadow:0 5px 15px rgba(0,0,0,.1);
}
.logo{ display:flex; align-items:center; gap:10px; font-size:22px; font-weight:bold; color:#667eea; }
.menu{ display:flex; gap:25px; align-items:center; }
.menu a{ text-decoration:none; color:#333; font-weight:bold; transition:0.3s; }
.menu a:hover{ color:#667eea; transform: scale(1.1); text-shadow: 0 0 5px #667eea; }
.btn{ padding:10px 18px; border-radius:20px; border:none; cursor:pointer; transition:0.3s, box-shadow 0.4s; }
.btn-login, .btn-register{ background:#667eea; color:#fff; }
.btn-login:hover, .btn-register:hover{ background:#5a6fd8; box-shadow: 0 0 15px rgba(102, 126, 234, 0.7); }

/* ===== HERO ===== */
.hero{ padding:80px 20px; text-align:center; background:linear-gradient(135deg,#667eea,#764ba2); color:#fff; }
.hero h1, .hero p { opacity:0; transform:translateY(30px); animation: fadeInUp 1s forwards; }
.hero p { animation-delay:0.5s; }
@keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }
.hero h1{ font-size:48px; margin-bottom:15px; }
.hero p{ max-width:800px; margin:auto; font-size:20px; }

/* ===== INFO ===== */
.info{ padding:60px 20px; max-width:1100px; margin:auto; }
.info-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:30px; }
.info-card{ background:#fff; padding:30px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,.1);
  transition: transform 0.4s, box-shadow 0.4s, background 0.4s; }
.info-card:hover{ transform: translateY(-10px) scale(1.03); box-shadow:0 20px 40px rgba(0,0,0,0.2); background:#f0f4ff; }
.info-card i{ font-size:35px; color:#667eea; margin-bottom:15px; transition: color 0.4s; }
.info-card:hover i{ color:#764ba2; }
.info-card h3{ margin-bottom:10px; }

/* ===== ABOUT US ===== */
.about{ background:#fff; padding:60px 20px; }
.about-content{ max-width:900px; margin:auto; text-align:center; }
.about-content h2{ margin-bottom:15px; }

/* ===== FOOTER ===== */
footer{ background:#222; color:#ccc; padding:20px; text-align:center; }

/* ===== MODALS ===== */
#loginForm, #registerForm{
  display:none; position:fixed; top:0; left:0; width:100%; height:100%;
  background: rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:1000;
}
.login-card, .register-card{
  background:#fff; width:90%; max-width:600px; padding:50px; border-radius:20px;
  box-shadow:0 15px 50px rgba(0,0,0,.4); position:relative; animation: fadeInModal 0.5s forwards;
}
.login-card h2, .register-card h2{ text-align:center; margin-bottom:25px; font-size:32px; color:#667eea; }
.login-card .close-btn, .register-card .close-btn{
  position:absolute; top:15px; right:15px; background:#e53935; color:#fff; border:none; border-radius:50%;
  width:35px; height:35px; font-weight:bold; cursor:pointer;
}
.input-group{ margin-bottom:20px; position:relative; }
.input-group i{ position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#667eea; font-size:18px; }
.input-group input{ width:100%; padding:16px 14px 16px 50px; border-radius:10px; border:1px solid #ccc; outline:none; font-size:18px; }
.input-group input:focus{ border-color:#667eea; }
.login-btn, .register-btn{ width:100%; padding:18px; border:none; border-radius:12px; background:#667eea; color:#fff; font-size:20px; cursor:pointer; }
.login-btn:hover, .register-btn:hover{ background:#5a6fd8; }

/* ===== MODAL ANIMATION ===== */
@keyframes fadeInModal{ from{opacity:0; transform:scale(0.9);} to{opacity:1; transform:scale(1);} }

/* ===== TOAST ===== */
#toast{ position: fixed; top:30px; left:50%; transform: translateX(-50%) translateY(-50px);
  color:#fff; padding:30px 45px; font-size:20px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,.3);
  display:none; z-index:2000; cursor: move; min-width:350px; max-width:650px; text-align:center; opacity:0;
  transition: transform 0.5s ease, opacity 0.5s ease; }
#toast.show{ display:block; animation: slideBounce 0.6s forwards; }
#toast .close-toast{ position:absolute; top:8px; right:15px; cursor:pointer; font-weight:bold; font-size:22px; }
@keyframes slideBounce{ 0%{ transform: translateX(-50%) translateY(-50px); } 60%{ transform: translateX(-50%) translateY(10px); } 100%{ transform: translateX(-50%) translateY(0); } }

</style>
</head>
<body>

<!-- NAVIGATION -->
<nav>
  <div class="logo"><i class="fas fa-chart-line"></i> Loan Payback Prediction</div>
  <div class="menu">
    <a href="#">Home</a>
    <a href="#about">About Us</a>
    <a href="#contact">Contact</a>
    <button class="btn btn-login" onclick="openLogin()">Login</button>
    <button class="btn btn-register" onclick="openRegister()">Register</button>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <h1>Loan Payback Prediction Using Machine Learning</h1>
  <p>Predict whether a loan applicant is likely to pay back a loan based on financial, demographic, and credit-related factors using machine learning models.</p>
</section>

<!-- INFORMATION -->
<section class="info">
  <div class="info-grid">
    <div class="info-card"><i class="fas fa-brain"></i><h3>Machine Learning Model</h3><p>Uses historical loan data to predict repayment behavior with high accuracy.</p></div>
    
    <div class="info-card"><i class="fas fa-shield-alt"></i><h3>Reliable & Secure</h3><p>Ensures secure handling of financial data and reliable predictions.</p></div>
  </div>
</section>

<!-- ABOUT US -->
<section class="about" id="about">
  <div class="about-content">
    <h2>About Us</h2>
    <p>We are a team of developers and data science students focused on applying machine learning techniques to solve real-world financial problems.</p>
  </div>
</section>

<!-- FOOTER -->
<footer id="contact">
  © 2025 Loan Payback Prediction System | Final Year Project
</footer>

<!-- LOGIN MODAL -->
<div id="loginForm">
  <div class="login-card">
    <button class="close-btn" onclick="closeLogin()">×</button>
    <h2>User Login</h2>
    <form action="login_code.php" method="POST">
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email Address" required>
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit" class="login-btn">Login</button>
    </form>
  </div>
</div>

<!-- REGISTER MODAL -->
<div id="registerForm">
  <div class="register-card">
    <button class="close-btn" onclick="closeRegister()">×</button>
    <h2>Create Account</h2>
    <form action="register_code.php" method="POST">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="fullname" placeholder="Full Name" required>
      </div>
      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Email Address" required>
      </div>
      <div class="input-group">
        <i class="fas fa-phone"></i>
        <input type="text" name="phone" placeholder="Phone Number" required>
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      </div>
      <button type="submit" class="register-btn">Register</button>
    </form>
  </div>
</div>

<!-- TOAST -->
<div id="toast">
  <span id="toastMessage"></span>
  <span class="close-toast" onclick="closeToast()">×</span>
</div>

<script>
// MODALS
function openLogin(){ document.getElementById('loginForm').style.display='flex'; }
function closeLogin(){ document.getElementById('loginForm').style.display='none'; }
function openRegister(){ document.getElementById('registerForm').style.display='flex'; }
function closeRegister(){ document.getElementById('registerForm').style.display='none'; }

// TOAST
var toast = document.getElementById("toast");
var toastMessage = document.getElementById("toastMessage");
var offsetX, offsetY, isDragging = false;

function showToast(message, type="error") {
    toastMessage.innerHTML = message;
    toast.style.background = (type === "success") ? "#4caf50" : "#ff4b5c";
    toast.style.zIndex = "9999";
    toast.classList.add("show");
    setTimeout(()=>{ toast.classList.remove("show"); }, 6000);
}
function closeToast() { toast.classList.remove("show"); }

// DRAG TOAST
toast.addEventListener('mousedown', function(e){
    isDragging = true;
    offsetX = e.clientX - toast.offsetLeft;
    offsetY = e.clientY - toast.offsetTop;
});
document.addEventListener('mouseup', ()=>{ isDragging = false; });
document.addEventListener('mousemove', function(e){
    if(isDragging){
        toast.style.top = (e.clientY - offsetY) + 'px';
        toast.style.left = (e.clientX - offsetX) + 'px';
    }
});

// SHOW TOASTS AFTER PAGE LOAD
window.addEventListener("DOMContentLoaded", function(){
    <?php if(isset($_SESSION["error"])): ?>
        showToast("<?php echo $_SESSION['error']; ?>", "error");
        <?php unset($_SESSION["error"]); ?>
    <?php endif; ?>
    <?php if(isset($_SESSION["success"])): ?>
        showToast("<?php echo $_SESSION['success']; ?>", "success");
        <?php unset($_SESSION["success"]); ?>
    <?php endif; ?>
});
</script>

</body>
</html>
<!-- working -->
