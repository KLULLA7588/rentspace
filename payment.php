<?php
include "config.php";

if (isset($_POST['confirm_booking'])) {

    $bike_name    = $_POST['bike_name'];
    $bike_range   = $_POST['bike_range'];
    $bike_feature = $_POST['bike_feature'];

    $sql = "INSERT INTO bookings (bike_name, bike_range, bike_feature)
            VALUES ('$bike_name', '$bike_range', '$bike_range')";

    if (mysqli_query($conn, $sql)) {
        header("Location: pay.php?bike=" . urlencode($bike_name));
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$name   = isset($_GET['name'])  ? $_GET['name']  : 'Electric Bike';
$brand  = isset($_GET['brand']) ? $_GET['brand'] : 'Brand';
$price  = isset($_GET['price']) ? (int)$_GET['price'] : 0;
$range  = isset($_GET['range']) ? $_GET['range'] : 0;
$speed  = isset($_GET['speed']) ? $_GET['speed'] : 0;
$image  = isset($_GET['image']) ? $_GET['image'] : 'default.jpg';

$security = 500;
$gstRate  = 0.05;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment | <?= htmlspecialchars($name) ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>

/* ================= THEME ================= */
:root{
--bg-main:#eef2f7;
--bg-card:#ffffff;
--bg-soft:#f8fafc;
--text-main:#0f172a;
--text-muted:#64748b;
--border:#e2e8f0;
--accent:#22c55e;
}

body.dark-mode{
--bg-main:#000;
--bg-card:#0b0b0b;
--bg-soft:#111;
--text-main:#fff;
--text-muted:#9ca3af;
--border:#1f1f1f;
--accent:#22c55e;
}

body{
background:var(--bg-main);
color:var(--text-main);
font-family:'Segoe UI',sans-serif;
transition:.35s;
}

/* ================= WRAPPER ================= */
.wrapper{
max-width:1200px;
margin:auto;
}

/* ================= CARD ================= */
.card-box{
background:var(--bg-card);
border-radius:30px;
border:2px solid var(--border);
padding:25px;
box-shadow:0 20px 60px rgba(0,0,0,.08);
transition:.35s;
}
body.dark-mode .card-box{
box-shadow:0 0 0 1px #1f1f1f,0 30px 80px rgba(0,0,0,.9);
}

/* ================= IMAGE ================= */
.bike-img{
height:250px;
width:100%;
object-fit:cover;
border-radius:25px;
transition:.5s;
}
.bike-img:hover{
transform:scale(1.04);
}

/* ================= HEADINGS ================= */
.title{
font-weight:700;
letter-spacing:.3px;
margin-bottom:18px;
}

/* ================= STATS ================= */
.stats{
display:flex;
gap:12px;
margin-top:12px;
}
.stat{
flex:1;
text-align:center;
padding:14px;
border-radius:14px;
background:var(--bg-soft);
border:1px solid var(--border);
font-weight:600;
}

/* ================= SUMMARY ================= */
.summary{
background:var(--bg-soft);
border:1px solid var(--border);
border-radius:18px;
padding:22px;
transition:.3s;
}
.summary:hover{
border-color:var(--accent);
}

/* ================= PAYMENT OPTIONS ================= */
.method-box{
border:1px solid var(--border);
border-radius:16px;
padding:15px 18px;
cursor:pointer;
transition:.25s;
}
.method-box:hover{
border-color:var(--accent);
transform:translateY(-2px);
background:rgba(34,197,94,.05);
}

/* ================= INPUTS ================= */
input,select{
background:var(--bg-card)!important;
color:var(--text-main)!important;
border:1px solid var(--border)!important;
border-radius:12px!important;
padding:12px!important;
}
input:focus,select:focus{
border-color:var(--accent)!important;
box-shadow:0 0 0 2px rgba(34,197,94,.25)!important;
}
input::placeholder{
color:var(--text-muted);
}

/* ================= BUTTON ================= */
.pay-btn{
background:linear-gradient(135deg,#16a34a,#22c55e);
border:none;
color:#fff;
padding:18px;
border-radius:60px;
font-size:18px;
font-weight:600;
transition:.35s;
}
.pay-btn:hover{
transform:translateY(-3px);
box-shadow:0 18px 40px rgba(34,197,94,.45);
}

/* ================= SUCCESS ================= */
.hidden{display:none;}
#successBox{
animation:fade .7s ease;
}
@keyframes fade{
from{opacity:0; transform:translateY(25px)}
to{opacity:1; transform:translateY(0)}
}

.text-muted{
color:var(--text-muted)!important;
}

</style>
</head>

<body>

<div class="wrapper my-5">
<div class="card-box">

<div class="row g-5">

<!-- LEFT SIDE -->
<div class="col-md-6">

<h4 class="title"><i class="fa-solid fa-motorcycle text-success"></i> Vehicle Details</h4>

<img src="<?= htmlspecialchars($image) ?>" class="bike-img">

<h5 class="mt-3"><?= htmlspecialchars($name) ?></h5>
<p class="text-muted"><?= htmlspecialchars($brand) ?></p>

<div class="stats">
<div class="stat">⚡ <?= $range ?> km</div>
<div class="stat">🏎 <?= $speed ?> km/h</div>
<div class="stat">₹ <?= $price ?>/hr</div>
</div>

</div>

<!-- RIGHT SIDE -->
<div class="col-md-6">

<h5 class="title mb-3">
<i class="fa-solid fa-credit-card text-success"></i> Payment
</h5>

<!-- Hours + Summary Inline -->
<div class="row mb-3">
<div class="col-4">
<label class="fw-semibold small">Hours</label>
<input type="number" id="hours" class="form-control" min="1" value="1">
</div>

<div class="col-8">
<div class="summary p-3">
<small>Rent: ₹<span id="rent">0</span></small><br>
<small>GST: ₹<span id="gst">0</span></small><br>
<small>Security: ₹<?= $security ?></small>
<hr class="my-1">
<strong>Total: ₹<span id="total">0</span></strong>
</div>
</div>
</div>

<h6 class="fw-bold mb-2">Payment Method</h6>

<!-- Payment Methods in 2 Columns -->
<div class="row g-2">

<div class="col-6">
<div class="method-box p-2">
<label class="small">
<input type="radio" name="payment" value="cash"> Cash
</label>
</div>
</div>

<div class="col-6">
<div class="method-box p-2">
<label class="small">
<input type="radio" name="payment" value="upi"> UPI
</label>
<input type="text" id="upiId" class="form-control mt-1 hidden" placeholder="example@upi">
</div>
</div>

<div class="col-6">
<div class="method-box p-2">
<label class="small">
<input type="radio" name="payment" value="card"> Card
</label>
<div id="cardBox" class="hidden mt-1">
<input type="text" class="form-control mb-1" placeholder="Card Number">
<input type="text" class="form-control mb-1" placeholder="Name">
<div class="row g-1">
<div class="col">
<input type="text" class="form-control" placeholder="MM/YY">
</div>
<div class="col">
<input type="password" class="form-control" placeholder="CVV">
</div>
</div>
</div>
</div>
</div>

<div class="col-6">
<div class="method-box p-2">
<label class="small">
<input type="radio" name="payment" value="netbanking"> Net Banking
</label>
<div id="bankBox" class="hidden mt-1">
<select class="form-select">
<option value="">Select Bank</option>
<option>SBI</option>
<option>HDFC</option>
<option>ICICI</option>
<option>Axis</option>
<option>PNB</option>
</select>
</div>
</div>
</div>

</div>

<button class="pay-btn w-100 mt-3" onclick="payNow()">
<i class="fa-solid fa-shield-halved"></i> Confirm & Pay
</button>

<div id="successBox" class="hidden text-center mt-3">
<i class="fa-solid fa-circle-check text-success" style="font-size:50px;"></i>
<h5 class="mt-2 text-success fw-bold">Will Update You Soon</h5>
<button class="btn btn-success mt-2" onclick="window.location.href='home.php'">
Book Another Ride
</button>
</div>

</div>


<script>
const rate = <?= $price ?>;
const security = <?= $security ?>;
const gstRate = <?= $gstRate ?>;

const hoursInput = document.getElementById("hours");
const rentEl = document.getElementById("rent");
const gstEl = document.getElementById("gst");
const totalEl = document.getElementById("total");

function calculate(){
let h = parseInt(hoursInput.value) || 1;
let rent = rate * h;
let gst = rent * gstRate;
let total = rent + gst + security;
rentEl.innerText = rent;
gstEl.innerText = gst.toFixed(0);
totalEl.innerText = total.toFixed(0);
}
hoursInput.addEventListener("input", calculate);
calculate();

document.querySelectorAll("input[name='payment']").forEach(el=>{
el.addEventListener("change",()=>{
document.getElementById("upiId").classList.add("hidden");
document.getElementById("cardBox").classList.add("hidden");
document.getElementById("bankBox").classList.add("hidden");

if(el.value==="upi") document.getElementById("upiId").classList.remove("hidden");
if(el.value==="card") document.getElementById("cardBox").classList.remove("hidden");
if(el.value==="netbanking") document.getElementById("bankBox").classList.remove("hidden");
});
});

function payNow(){
const method = document.querySelector("input[name='payment']:checked");
if(!method){ alert("Please select a payment method"); return; }

if(method.value==="upi" && document.getElementById("upiId").value===""){
alert("Please enter UPI ID"); return;
}

if(method.value==="netbanking" && document.querySelector("#bankBox select").value===""){
alert("Please select a bank"); return;
}

const btn = document.querySelector(".pay-btn");
btn.disabled = true;
btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing Payment...';

setTimeout(()=>{
btn.classList.add("hidden");
document.getElementById("successBox").classList.remove("hidden");
},1200);
}

if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}

/* SYNC THEME ACROSS ALL PAGES + TABS */
window.addEventListener("storage", function(e){
  if(e.key==="theme"){
    if(e.newValue==="dark"){
      document.body.classList.add("dark-mode");
    } else {
      document.body.classList.remove("dark-mode");
    }
  }
});

</script>

</body>
</html>