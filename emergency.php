<?php
session_start();

/* ---------------- DATABASE CONNECTION ---------------- */
$conn = @mysqli_connect(
    "sql100.infinityfree.com",
    "if0_41046490",
    "khushilulla7588",
    "if0_41046490_group_db"
);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ---------------- FORM SUBMISSION ---------------- */
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
   $name = isset($_POST['name']) ? trim($_POST['name']) : '';
   $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
   $description = isset($_POST['description']) ? trim($_POST['description']) : '';

    if ($name && $phone && $description) {
        $stmt = $conn->prepare(
            "INSERT INTO emergency_reports (name, phone, description) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $phone, $description);

        if ($stmt->execute()) {
            $successMsg = "🚨 Emergency reported successfully. Help is on the way!";
        } else {
            $errorMsg = "Database error. Please try again.";
        }
        $stmt->close();
    } else {
        $errorMsg = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Emergency Assistance | E-Bike Rentals</title>

<style>
:root{
    --green:#16a34a;
    --red:#dc2626;
    --bg:#f0fdf4;
    --card:#ffffff;
    --text:#14532d;
    --muted:#6b8f7a;
    --border:#bbf7d0;
}

/* DARK MODE (same system as payment page) */
body.dark-mode{
    --bg:#000000;
    --card:#111111;
    --text:#ffffff;
    --muted:#9ca3af;
    --border:#1f2937;
}

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: var(--bg);
    color:var(--text);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.container{
    max-width:1000px;
    width:100%;
    background:var(--card);
    border-radius:30px;
    box-shadow:0 35px 90px rgba(0,0,0,0.18);
    padding:40px 45px;
}

/* HEADER */
.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    margin:0;
    font-size:32px;
    font-weight:800;
}

.header p{
    margin-top:8px;
    font-size:15px;
    color:var(--muted);
}

/* EMERGENCY GRID */
.emergency-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:22px;
    margin-bottom:28px;
}

.emergency-card{
    border-radius:22px;
    padding:26px;
    text-align:center;
    background:rgba(22,163,74,0.06);
    border:1px solid var(--border);
}

.emergency-card.red{
    background:rgba(220,38,38,0.08);
    border:1px solid #fecaca;
}

.emergency-card h3{
    margin:12px 0 6px;
    font-size:17px;
}

.emergency-card p{
    font-size:14px;
    color:var(--muted);
}

/* ACTION BUTTONS */
.actions{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-bottom:25px;
}

.action-btn{
    padding:18px;
    border:none;
    border-radius:999px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    color:white;
}

.call{
    background:linear-gradient(135deg,#dc2626,#b91c1c);
}
.support{
    background:linear-gradient(135deg,#22c55e,#16a34a);
}
.location{
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

/* QUICK FORM */
form{
    border-top:1px dashed var(--border);
    padding-top:22px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}

input, textarea{
    width:90%;
    padding:14px 16px;
    border-radius:16px;
    border:1px solid var(--border);
    font-size:14px;
    background:transparent;
    color:var(--text);
}

textarea{
    resize:none;
    height:70px;
    grid-column:1 / -1;
}

input:focus, textarea:focus{
    outline:none;
    border-color:var(--green);
}

.submit-btn{
    margin-top:18px;
    width:100%;
    padding:16px;
    border:none;
    border-radius:999px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:white;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}

/* FOOTER */
.footer-text{
    text-align:center;
    margin-top:14px;
    font-size:12px;
    color:var(--muted);
}

@media(max-width:900px){
    .emergency-grid,
    .actions{
        grid-template-columns:1fr;
    }
    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>
</head>

<body>

<div class="container">

<div class="header">
    <h1>🚨 Emergency Assistance</h1>
    <p>If you're facing any urgent issue during your ride, get help immediately</p>
</div>

<?php if ($successMsg): ?>
    <p style="color:green; text-align:center; font-weight:bold;">
        <?php echo $successMsg; ?>
    </p>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <p style="color:red; text-align:center; font-weight:bold;">
        <?php echo $errorMsg; ?>
    </p>
<?php endif; ?>

<div class="emergency-grid">
    <div class="emergency-card red">
        ⚠️
        <h3>Accident / Injury</h3>
        <p>Immediate medical or safety assistance</p>
    </div>
    <div class="emergency-card">
        🔋
        <h3>Bike Breakdown</h3>
        <p>Battery failure or bike malfunction</p>
    </div>
    <div class="emergency-card">
        📍
        <h3>Stuck Location</h3>
        <p>Unable to move or find support nearby</p>
    </div>
</div>

<div class="actions">
    <button class="action-btn call" onclick="alert('Calling emergency services...')">
        Call Emergency
    </button>
    <button class="action-btn support" onclick="alert('Connecting to support team...')">
        Contact Support
    </button>
    <button class="action-btn location" onclick="alert('Sharing your live location...')">
        Share Location
    </button>
</div>

<form method="POST" action="">
<div class="form-grid">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="tel" name="phone" placeholder="Phone Number" required>
    <textarea name="description" placeholder="Briefly describe the emergency..." required></textarea>
</div>

<button class="submit-btn" type="submit">
    Report Emergency
</button>
</form>

<div class="footer-text">
    Emergency requests are prioritized and handled immediately
</div>

</div>

<!-- THEME SYNC (Same as Payment Page) -->
<script>
if(localStorage.getItem("theme")==="dark"){
    document.body.classList.add("dark-mode");
}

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