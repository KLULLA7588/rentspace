<?php
session_start();
$isDark = isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms & Conditions</title>

<style>
:root{
    --green:#16a34a;
    --bg:#f0fdf4;
    --card:#ffffff;
    --text:#14532d;
    --muted:#6b8f7a;
    --border:#bbf7d0;
}
body.dark{
    --bg:#071a12;
    --card:#0f2a1f;
    --text:#dcfce7;
    --muted:#9ae6b4;
    --border:#166534;
}

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#16a34a22,var(--bg));
    color:var(--text);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.container{
    max-width:850px;
    width:100%;
    background:var(--card);
    padding:32px;
    border-radius:22px;
    box-shadow:0 20px 60px rgba(0,0,0,0.1);
}

h1{
    margin:0 0 6px;
    font-size:26px;
    font-weight:800;
    text-align:center;
}

.subtitle{
    color:var(--muted);
    margin-bottom:24px;
    font-size:14px;
    text-align:center;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.section{
    border:1px solid var(--border);
    border-radius:16px;
    padding:18px;
    background:rgba(22,163,74,0.05);
}

.section h2{
    font-size:15px;
    margin-bottom:8px;
    color:var(--green);
}

.section ul{
    margin:0;
    padding-left:18px;
    font-size:14px;
    line-height:1.6;
}

.check-row{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:14px;
    margin-top:18px;
}

.check-row input{
    transform:scale(1.2);
}

.warning{
    color:#dc2626;
    font-size:13px;
    margin-top:6px;
    display:none;
}

button{
    margin-top:26px;
    width:100%;
    padding:14px;
    border:none;
    border-radius:999px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.2s;
}

button:disabled{
    background:#9ca3af;
    cursor:not-allowed;
}

.footer-text{
    text-align:center;
    margin-top:18px;
    font-size:12px;
    color:var(--muted);
}

/* ========================= */
/* 📱 MOBILE RESPONSIVE FIX */
/* ========================= */

@media(max-width:768px){

    body{
        align-items:flex-start;
        padding:15px;
    }

    .container{
        padding:22px 18px;
        border-radius:18px;
    }

    .grid{
        grid-template-columns:1fr;
        gap:14px;
    }

    h1{
        font-size:22px;
    }

    .section{
        padding:15px;
    }

    .check-row{
        font-size:13px;
        align-items:flex-start;
    }

    button{
        padding:13px;
        font-size:14px;
    }
}
</style>
</head>

<body class="<?php echo $isDark ? 'dark' : ''; ?>">

<div class="container">

<h1>Terms & Conditions</h1>
<p class="subtitle">Please review and confirm to continue using our E-Bike services.</p>

<form id="termsForm">

<div class="grid">

  <div class="section">
    <h2>Usage Policy</h2>
    <ul>
      <li>Valid government ID required</li>
      <li>Follow traffic & safety laws</li>
      <li>Return bike in good condition</li>
    </ul>
  </div>

  <div class="section">
    <h2>Liability</h2>
    <ul>
      <li>User rides at own risk</li>
      <li>Company not liable for accidents</li>
      <li>Damage charges may apply</li>
    </ul>
  </div>

</div>

<div class="check-row">
  <input type="checkbox" id="ageCheck">
  <span>I confirm that I am <b>18+ years old</b></span>
</div>

<p class="warning" id="ageWarning">
Age confirmation is required.
</p>

<div class="check-row">
  <input type="checkbox" id="agreeCheck">
  <span>I agree to all terms & conditions</span>
</div>

<button type="submit" id="continueBtn" disabled>
Agree & Continue
</button>

</form>

<div class="footer-text">
© 2026 E-Bike Rentals • All Rights Reserved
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
    window.location.href = "home.php";
});
</script>

</body>
</html>
