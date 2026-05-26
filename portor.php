<?php
$conn = @mysqli_connect(
    "sql100.infinityfree.com",
    "if0_41046490",
    "khushilulla7588",
    "if0_41046490_group_db"
);


$success_msg = "";

if (isset($_POST['book_now'])) {

    $name   = $_POST['name'];
    $pickup = $_POST['pickup_location'];
    $drop   = $_POST['drop_location'];
    $goods  = $_POST['goods_type'];
    $phone  = $_POST['phone_number'];

    $sql = "INSERT INTO porter_info 
            (name, pickup_location, drop_location, goods_type, phone_number)
            VALUES 
            ('$name', '$pickup', '$drop', '$goods', '$phone')";

    if (mysqli_query($conn, $sql)) {
        $success_msg = "✅ Porter successfully booked!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Porter</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<style>
:root {
    --dashboard-green: #00ff88;
    --blue: #0052cc;
}

/* DEFAULT LIGHT */
body {
    margin: 0;
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #f4f7f6;
    color: #2d3748;
    transition: 0.3s;
}

/* DARK MODE */
body.dark {
    background: #000;
    color: #fff;
}

/* NAV */
nav {
    background: #fff;
    padding: 15px 10%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    position: sticky;
    top: 0;
    z-index: 1000;
    transition: 0.3s;
}

body.dark nav {
    background: #111;
    border-bottom: 1px solid #222;
}

/* LOGO */
.logo {
    font-weight: 800;
    font-size: 24px;
    color: var(--blue);
}

body.dark .logo {
    color: var(--dashboard-green);
}

/* NAV LINKS */
.nav-right {
    display: flex;
    gap: 20px;
    font-weight: 600;
}

.nav-right a {
    text-decoration: none;
    color: var(--blue);
    transition: 0.3s;
}

body.dark .nav-right a {
    color: var(--dashboard-green);
}

/* HERO */
.hero {
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.2)),
    url('https://nest-platform-assets.porter.in/IND_desktop_banner_d08506ac6f/IND_desktop_banner_d08506ac6f.webp');
    background-size: cover;
    background-position: center;
    height: 450px;
}

/* SERVICE */
.service-selector {
    background: white;
    width: 90%;
    max-width: 1200px;
    margin: -50px auto 60px;
    border-radius: 16px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    padding: 15px 10px;
    display: flex;
    justify-content: space-around;
    align-items: center;
    height: 120px;
    transition: 0.3s;
}

body.dark .service-selector {
    background: #111;
}

/* FORM */
.booking-form {
    width: 85%;
    max-width: 700px;
    margin: 0 auto 80px;
    background: linear-gradient(135deg, #ffffff, #f0f8ff);
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    transition: 0.3s;
}

body.dark .booking-form {
    background: #111;
}

.booking-form h2 {
    grid-column: 1 / -1;
    text-align: center;
    font-weight: 800;
    color: var(--blue);
}

body.dark .booking-form h2 {
    color: var(--dashboard-green);
}

.booking-form input {
    width: 90%;
    padding: 15px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 16px;
    background: transparent;
    outline: none;
    transition: 0.3s;
}

body.dark .booking-form input {
    background: #1a1a1a;
    border: 1px solid #333;
    color: white;
}

.booking-form button {
    grid-column: 1 / -1;
    padding: 15px;
    border-radius: 15px;
    border: none;
    background: var(--dashboard-green);
    color: black;
    font-weight: 700;
    font-size: 18px;
    cursor: pointer;
}
.main-footer {
    padding: 60px 80px 20px 80px;
    margin-top: 80px;
    transition: 0.3s ease;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-col {
    flex: 1;
    min-width: 220px;
    margin-bottom: 30px;
}

.footer-col ul {
    list-style: disc;
    padding-left: 20px;
}

.main-footer hr {
    margin-top: 30px;
    border: 0.5px solid rgba(255,255,255,0.3);
}

.copyright {
    text-align: center;
    margin-top: 20px;
}

/* FOOTER BASE STYLE (MATCHES SCREENSHOT EXACTLY) */
.main-footer {
    background: #2e7d32;   /* exact green */
    color: #ffffff;
    padding: 60px 10%;
    margin-top: 80px;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* Footer headings */
.main-footer h3 {
    font-weight: 700;
    margin-bottom: 15px;
}

/* Footer text */
.main-footer p,
.main-footer li {
    font-size: 15px;
    line-height: 1.8;
}

/* Links spacing */
.footer-col ul {
    list-style: disc;
    padding-left: 18px;
    margin: 0;
}

/* Divider line */
.main-footer hr {
    margin-top: 40px;
    border: none;
    height: 1px;
    background: rgba(255,255,255,0.3);
}

/* Copyright */
.copyright {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
}


</style>
</head>

<body>

<nav>
    <div class="logo">PORTER</div>
    <div class="nav-right">
        <a href="home.php">Home</a>
        <a href="portorS.php">Support</a>
    </div>
</nav>

<section class="hero"></section>

<div class="service-selector">
    <div><i class="fa-solid fa-truck"></i><br><b>Trucks</b></div>
    <div><i class="fa-solid fa-motorcycle"></i><br><b>2 Wheelers</b></div>
    <div><i class="fa-solid fa-boxes-packing"></i><br><b>Packers & Movers</b></div>
</div>

<form method="POST">
<div class="booking-form">
    <h2>Book Your Delivery</h2>

    <?php if($success_msg != "") { ?>
        <p style="grid-column:1/-1; color:green; font-weight:700; text-align:center;">
            <?php echo $success_msg; ?>
        </p>
    <?php } ?>

    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="pickup_location" placeholder="Pickup Location" required>
    <input type="text" name="drop_location" placeholder="Drop Location" required>
    <input type="text" name="goods_type" placeholder="Goods Type" required>
    <input type="tel" name="phone_number" placeholder="Phone Number" required>

    <button type="submit" name="book_now">Book Now</button>
</div>
</form>

<script>
function applyTheme() {
    const theme = localStorage.getItem("theme");
    if (theme === "dark") {
        document.body.classList.add("dark");
    } else {
        document.body.classList.remove("dark");
    }
}

applyTheme();

window.addEventListener("storage", function () {
    applyTheme();
});
</script>
<footer class="main-footer">

    <div class="footer-container">

        <div class="footer-col">
            <h3>🚲 E-Bike Rentals</h3>
            <p>
                Eco-friendly electric bike rentals for smart and sustainable city travel.
                Ride clean. Ride electric.
            </p>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li>Home</li>
                <li>Bikes</li>
                <li>Subscriptions</li>
                <li>Reviews</li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Support</h3>
            <ul>
                <li>Help Center</li>
                <li>Terms & Conditions</li>
                <li>Privacy Policy</li>
                <li>FAQs</li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Contact Us</h3>
            <p>📍 Mumbai, India</p>
            <p>📞 +91 98765 43210</p>
            <p>✉ support@ebikerentals.com</p>
        </div>

    </div>

    <hr>
    <p class="copyright">
        © 2026 E-Bike Rentals. All Rights Reserved.
    </p>

</footer>

</body>
</html>