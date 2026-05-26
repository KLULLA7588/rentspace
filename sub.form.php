<?php
include "config.php";

$submitted = false;
$errors = [];
$name = $bike = $date = $phone = "";
$price = 0;

$bikePrices = [
    "E-Pluto-Weekly"  => ["name"=>"E-Pluto","plan"=>"Weekly","price"=>1500],
    "E-Pluto-Monthly" => ["name"=>"E-Pluto","plan"=>"Monthly","price"=>5000],
    "E-1-Weekly"      => ["name"=>"E-1 Electric","plan"=>"Weekly","price"=>1800],
    "E-1-Monthly"     => ["name"=>"E-1 Electric","plan"=>"Monthly","price"=>6000]
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['customer_name']);
    $bike  = trim($_POST['bike_model']);
    $date  = trim($_POST['start_date']);
    $phone = trim($_POST['phone']);

    if ($name == "") $errors[] = "Name is required";
    if (!isset($bikePrices[$bike])) $errors[] = "Invalid plan";
    if ($date == "") $errors[] = "Start date is required";
    if (!preg_match("/^[0-9]{10}$/", $phone)) $errors[] = "Phone must be 10 digits";

    if (empty($errors)) {
        $selectedBike = $bikePrices[$bike];
        $price = $selectedBike['price'];
        $stmt = $conn->prepare("INSERT INTO sub (customer_name, phone, bike_name, plan, price, start_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $name, $phone, $selectedBike['name'], $selectedBike['plan'], $price, $date);
        if ($stmt->execute()) { $submitted = true; } 
        else { $errors[] = "Error: " . $stmt->error; }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-Bike Subscription</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #e2f3e5; /* Light green background from image */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #ffffff;
            padding: 60px;
            border-radius: 40px;
            width: 980px; /* Wider container as seen in image */
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        h2 {
            color: #2e7d32;
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .form-row {
            display: flex;
            gap: 40px;
            margin-bottom: 25px;
        }
        .form-group {
            flex: 1;
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 12px;
            font-weight: 500;
            color: #333;
            font-size: 15px;
        }
        input, select {
            width: 100%;
            padding: 18px 25px;
            border-radius: 18px; /* Very rounded inputs */
            border: 1px solid #ddd;
            font-size: 16px;
            background-color: #fff;
            outline: none;
        }
        input:focus { border-color: #2e7d32; }
        
        /* Matching the Green Button */
        button {
            width: 100%;
            padding: 20px;
            background-color: #1b5e20; /* Darker green from image */
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }
        button:hover { background-color: #144618; }

        .price-box {
            background: #f1f8e9;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
            color: #2e7d32;
            display: none;
        }
        .error { color: #d32f2f; margin-bottom: 20px; text-align: center; }
        .return-link{
    display:inline-block;
    margin-top:10px;
    font-size:13px;
    color:#1b5e20;
    text-decoration:none;
}
.return-link:hover{
    text-decoration:underline;
}
.return-home{
    text-align:center;
    margin-top:20px;
}

.return-link{
    font-size:16px;       /* little bigger */
    color:#1b5e20;
    text-decoration:none;
    font-weight:600;
}

.return-link:hover{
    text-decoration:underline;
}
/* ===== DARK MODE ===== */
body.dark {
    background-color: #121212;
    color: #e0e0e0;
}

body.dark .container {
    background-color: #1e1e1e;
}

body.dark label {
    color: #ddd;
}

body.dark input,
body.dark select {
    background-color: #2a2a2a;
    color: #fff;
    border-color: #444;
}

body.dark .price-box {
    background-color: #263238;
    color: #80cbc4;
}

body.dark button {
    background-color: #388e3c;
}

body.dark .return-link {
    color: #81c784;
}


    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg shadow-sm fixed-top">


<body>
    <script>
  (function () {
    if (localStorage.getItem("theme") === "dark") {
      document.body.classList.add("dark");
    }
  })();
</script>


<div class="container">
    <?php if(!$submitted): ?>
        <h2><span style="color:#ff9800">⚡</span> Electric Bike Subscription</h2>

        <?php if($errors): ?>
            <div class="error"><?php foreach($errors as $e) echo $e . "<br>"; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Select Bike & Plan</label>
                <select name="bike_model" id="bike_model" onchange="showTotal()" required>
                    <option value="">-- Select Plan --</option>
                    <option value="E-Pluto-Weekly" data-price="1500">E-Pluto (Weekly) - ₹1500</option>
                    <option value="E-Pluto-Monthly" data-price="5000">E-Pluto (Monthly) - ₹5000</option>
             
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="customer_name" placeholder="Enter name" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="Enter 10 digit number" required>
                </div>
            </div>

            <div class="form-group" style="width: 50%;">
                <label>Start Date</label>
                <input type="date" name="start_date" required>
            </div>

            <div id="totalBox" class="price-box"></div>

            <button type="submit">Confirm Subscription</button>
        </form>
    <?php else: ?>
       <div class="success">
<h2>✅ Subscription Confirmed</h2>
<p><b><?php echo htmlspecialchars($name); ?></b></p>
<p>Bike: <?php echo htmlspecialchars($selectedBike['name']); ?></p>
<p>Plan: <?php echo htmlspecialchars($selectedBike['plan']); ?></p>
<p>Start Date: <?php echo htmlspecialchars($date); ?></p>
<p>Phone: <?php echo htmlspecialchars($phone); ?></p>
<div class="price-box" style="display:block;">
Total Paid: ₹<?php echo $price; ?>
</div>

</div>
<div class="return-home">
    <a href="home.php" class="return-link">🏠 Return Home</a>
</div>

</div>
<?php endif; ?>

</div>

<script>
function showTotal(){
    var s = document.getElementById("bike_model");
    var box = document.getElementById("totalBox");
    var price = s.options[s.selectedIndex].getAttribute("data-price");
    if(price){
        box.style.display = "block";
        box.innerHTML = "Total Amount: ₹" + price;
    }else{
        box.style.display = "none";
    }
}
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