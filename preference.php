<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

/* DEBUG (temporary) */
if (!isset($_SESSION['user_id'])) {
    echo "SESSION NOT SET";
    exit;
}

/* PROTECTION */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Preferences Setup</title>

<style>
:root{
    --green:#1db954;
    --bg:#f4fef7;
    --card:#ffffff;
    --text:#0f172a;
    --muted:#64748b;
    --border:#dcfce7;
}
body.dark{
    --bg:#071a12;
    --card:#0f2a1f;
    --text:#dcfce7;
    --muted:#9ae6b4;
    --border:#166534;
}

/* 🔒 FORCE ONE SCREEN */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:
      radial-gradient(circle at top,#1db95444,transparent 55%),
      linear-gradient(135deg,var(--bg),#ecfdf5);
    color:var(--text);
    padding:20px 10px;
    height:100vh;
    overflow:hidden;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:auto;
    background:var(--card);
    padding:30px 40px;
    border-radius:26px;
    box-shadow:0 30px 80px rgba(0,0,0,0.16);
    height:100%;
}

/* HEADER */
h1{
    margin:0 0 4px;
    font-size:30px;
    font-weight:800;
}
.subtitle{
    color:var(--muted);
    margin-bottom:18px;
    font-size:14px;
}

/* SECTIONS */
.section{
    margin-bottom:18px;
}
.section h2{
    font-size:16px;
    margin-bottom:10px;
    font-weight:600;
}

/* OPTIONS GRID */
.option-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:14px;
}
.option{
    border:1px solid var(--border);
    border-radius:18px;
    padding:18px;
    cursor:pointer;
    display:flex;
    gap:12px;
    align-items:center;
    background:linear-gradient(180deg,transparent,#1db95410);
    transition:.25s;
}
.option:hover{
    border-color:var(--green);
    transform:translateY(-2px);
}
.option input{
    accent-color:var(--green);
    transform:scale(1.2);
}
.option span{
    font-size:15px;
    font-weight:600;
}

/* SELECT */
select{
    width:100%;
    padding:14px;
    border-radius:18px;
    border:1px solid var(--border);
    font-size:15px;
}

/* CONFIRM BOX */
.confirm-box{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
    border:1px dashed var(--green);
    padding:18px;
    border-radius:20px;
    background:linear-gradient(180deg,#1db95415,transparent);
}
.warning{
    grid-column:1/-1;
    font-size:13px;
    color:#dc2626;
    display:none;
}

/* BUTTON */
button{
    margin-top:18px;
    width:100%;
    padding:18px;
    border:none;
    border-radius:999px;
    background:linear-gradient(135deg,#1db954,#16a34a);
    color:white;
    font-size:17px;
    font-weight:800;
    cursor:pointer;
}
button:disabled{
    background:#9ca3af;
    cursor:not-allowed;
}

.footer-text{
    text-align:center;
    margin-top:14px;
    font-size:12px;
    color:var(--muted);
}

/* RESPONSIVE */
@media(max-width:900px){
    body{ overflow:auto; }
    .option-grid{ grid-template-columns:repeat(2,1fr); }
    .confirm-box{ grid-template-columns:1fr; }
}
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm fixed-top">
<script>
  (function () {
    if (localStorage.getItem("theme") === "dark") {
      document.body.classList.add("dark");
    }
  })();
</script>


<body class="<?php echo $isDark ? 'dark' : ''; ?>">

<div class="container">

<h1>Choose Your Ride Style</h1>
<p class="subtitle">Personalize your E-Bike experience</p>

<form id="termsForm">

<!-- PURPOSE -->
<div class="section">
<h2>Why do you ride?</h2>
<div class="option-grid">
<label class="option"><input type="radio" name="purpose"><span>Daily Commute</span></label>
<label class="option"><input type="radio" name="purpose"><span>Delivery / Work</span></label>
<label class="option"><input type="radio" name="purpose"><span>Leisure</span></label>
</div>
</div>

<!-- BIKE TYPE -->
<div class="section">
<h2>Bike preference</h2>
<div class="option-grid">
<label class="option"><input type="checkbox"><span>Lightweight</span></label>
<label class="option"><input type="checkbox"><span>Long Range</span></label>
<label class="option"><input type="checkbox"><span>High Power</span></label>
</div>
</div>

<!-- DURATION -->
<div class="section">
<h2>Rental duration</h2>
<select>
<option>Hourly</option>
<option>Daily</option>
<option>Weekly</option>
<option>Monthly</option>
</select>
</div>

<!-- CONFIRM -->
<div class="section">
<h2>Confirm</h2>
<div class="confirm-box">
<label class="option">
<input type="checkbox" id="ageCheck">
<span>I follow traffic rules</span>
</label>

<label class="option">
<input type="checkbox" id="agreeCheck">
<span>Send me updates</span>
</label>

<p class="warning" id="ageWarning">
Please confirm safety to continue.
</p>
</div>
</div>

<button type="submit" id="continueBtn" disabled>
Continue
</button>

</form>

<div class="footer-text">
One-time setup • Edit anytime
</div>

</div>

<script>
const ageCheck = document.getElementById("ageCheck");
const agreeCheck = document.getElementById("agreeCheck");
const btn = document.getElementById("continueBtn");
const warning = document.getElementById("ageWarning");

function validate(){
    if(!ageCheck.checked){
        btn.disabled = true;
        warning.style.display = "block";
        return;
    }
    warning.style.display = "none";
    btn.disabled = !agreeCheck.checked;
}

ageCheck.addEventListener("change", validate);
agreeCheck.addEventListener("change", validate);

document.getElementById("termsForm").addEventListener("submit", e => {
    e.preventDefault();
    if(!ageCheck.checked || !agreeCheck.checked) return;
    window.location.href = "t&c.php";
});
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const toggleBtn = document.getElementById("dark-mode-toggle");
  const themeIcon = document.getElementById("theme-icon");

  if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark");
    if (themeIcon) themeIcon.classList.replace("fa-moon", "fa-sun");
  }

  if (toggleBtn) {
    toggleBtn.addEventListener("click", () => {
      document.body.classList.toggle("dark");

      if (document.body.classList.contains("dark")) {
        localStorage.setItem("theme", "dark");
        if (themeIcon) themeIcon.classList.replace("fa-moon", "fa-sun");
      } else {
        localStorage.setItem("theme", "light");
        if (themeIcon) themeIcon.classList.replace("fa-sun", "fa-moon");
      }
    });
  }
});
</script>

</body>
</html>