<?php
session_start();

$conn = @mysqli_connect(
    "sql100.infinityfree.com",
    "if0_41046490",
    "khushilulla7588",
    "if0_41046490_group_db"
);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

/* ---------- FORM SUBMISSION ---------- */
$successMsg = $errorMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $issue_type = trim($_POST['issue_type']);
    $phone      = trim($_POST['phone']);
    $message    = trim($_POST['message']);

    if ($name && $email && $issue_type && $message) {

        $stmt = $conn->prepare(
            "INSERT INTO help_requests (name, email, issue_type, phone, message)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssss", $name, $email, $issue_type, $phone, $message);

        if ($stmt->execute()) {
            $successMsg = "✅ Your request has been submitted successfully.";
        } else {
            $errorMsg = "❌ Database error.";
        }

        $stmt->close();
    } else {
        $errorMsg = "❗ Please fill all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Help Center | E-Bike Rentals</title>

<style>
:root{
    --green:#22c55e;
    --bg:#f5f5f5;
    --card:#ffffff;
    --text:#111111;
    --muted:#555;
    --border:#e5e5e5;
}

/* EXACT DASHBOARD BLACK THEME */
body.dark,
body.dark-mode{
    --bg:#000000;
    --card:#111111;
    --text:#ffffff;
    --muted:#bbbbbb;
    --border:#222222;
}

body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:var(--bg);
    color:var(--text);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    transition:all 0.3s ease;
}

.container{
    max-width:900px;
    width:100%;
    background:var(--card);
    border-radius:28px;
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
    padding:40px 45px;
    transition:all 0.3s ease;
}

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    margin:0;
    font-size:30px;
    font-weight:800;
}

.header p{
    margin-top:8px;
    font-size:15px;
    color:var(--muted);
}

.help-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
    margin-bottom:30px;
}

.help-card{
    border:1px solid var(--border);
    border-radius:20px;
    padding:20px;
    text-align:center;
    background:var(--card);
    transition:all 0.3s ease;
}

.help-card h3{
    margin:10px 0 6px;
    font-size:16px;
}

.help-card p{
    font-size:13px;
    color:var(--muted);
}

form{
    border-top:1px solid var(--border);
    padding-top:30px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}

input, select, textarea{
    width:90%;
    padding:14px 16px;
    border-radius:16px;
    border:1px solid var(--border);
    font-size:14px;
    background:var(--card);   /* change from transparent */
    color:var(--text);
}


textarea{
    resize:none;
    height:90px;
    grid-column:1 / -1;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:var(--green);
}

button{
    margin-top:22px;
    width:100%;
    padding:16px;
    border:none;
    border-radius:999px;
    background:var(--green);
    color:white;
    font-size:16px;
    font-weight:700;
    cursor:pointer;
}

.footer-text{
    text-align:center;
    margin-top:18px;
    font-size:12px;
    color:var(--muted);
}

@media(max-width:768px){
    .help-grid{ grid-template-columns:1fr; }
    .form-grid{ grid-template-columns:1fr; }
}
</style>
</head>

<body>

<script>
function applyTheme() {
    const theme = localStorage.getItem("theme");

    if (theme === "dark" || theme === "dark-mode") {
        document.body.classList.add("dark-mode");
    } else {
        document.body.classList.remove("dark-mode");
    }
}

/* Apply on first load */
applyTheme();

/* Listen for theme change from other pages */
window.addEventListener("storage", function(event) {
    if (event.key === "theme") {
        applyTheme();
    }
});
</script>


<div class="container">

<div class="header">
    <h1>Help Center</h1>
    <p>Need assistance? We're here to help you with anything.</p>
</div>

<?php if ($successMsg): ?>
    <p style="color:green;text-align:center;font-weight:bold;">
        <?php echo $successMsg; ?>
    </p>
<?php endif; ?>

<?php if ($errorMsg): ?>
    <p style="color:red;text-align:center;font-weight:bold;">
        <?php echo $errorMsg; ?>
    </p>
<?php endif; ?>

<div class="help-grid">
    <div class="help-card">
        🚲
        <h3>Bike Issues</h3>
        <p>Battery, range, damage or breakdown</p>
    </div>
    <div class="help-card">
        💳
        <h3>Payments</h3>
        <p>Refunds, billing & subscriptions</p>
    </div>
    <div class="help-card">
        📦
        <h3>Porter issue</h3>
        <p>Delivery & logistics support</p>
    </div>
</div>

<form method="POST" action="">
<div class="form-grid">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Email Address" required>

    <select name="issue_type" required>
        <option value="">Select Issue Type</option>
        <option>Bike Rental Issue</option>
        <option>Subscription issue</option>
        <option>Payment / Refund</option>
        <option>Porter Service refund</option>
        <option>Other</option>
    </select>

    <input type="tel" name="phone" placeholder="Phone Number">

    <textarea name="message" placeholder="Describe your issue in brief..." required></textarea>
</div>

<button type="submit">
    Submit Request
</button>
</form>

<div class="footer-text">
    Our support team usually responds within 24 hours
</div>

</div>

</body>
</html>