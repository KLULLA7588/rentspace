<?php
// ================= DATABASE CONNECTION =================
$host = "localhost";
$user = "root";
$password = "";
$database = "group_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ================= FORM SUBMISSION =================
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $issue_type = mysqli_real_escape_string($conn, $_POST['issue_type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO porter_support (name, phone, email, issue_type, message)
            VALUES ('$name', '$phone', '$email', '$issue_type', '$message')";

    if (mysqli_query($conn, $sql)) {
        $success = "✅ Support request submitted successfully!";
    } else {
        $error = "❌ Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Porter Support</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Poppins", sans-serif;
    }

    body {
        min-height: 100vh;
        background: #e8f5e9;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .support-card {
        width: 900px; /* INCREASED WIDTH */
        background: #ffffff;
        border-radius: 18px;
        padding: 20px 25px;
        color: #2e7d32;
        box-shadow: 0 20px 35px rgba(0,0,0,0.15);
        border-top: 8px solid #2e7d32;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        font-size: 28px;
        color: #1b5e20;
    }

    .alert {
        text-align: center;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 14px;
    }

    .success {
        background: #e8f5e9;
        color: #1b5e20;
        border: 1px solid #81c784;
    }

    .error {
        background: #ffebee;
        color: #c62828;
        border: 1px solid #ef9a9a;
    }

    .input-group {
        margin-bottom: 16px;
    }

    label {
        font-size: 14px;
        color: #2e7d32;
        font-weight: 500;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #c8e6c9;
        outline: none;
        margin-top: 6px;
        font-size: 14px;
        background: #f9fff9;
    }

    input:focus,
    select:focus,
    textarea:focus {
        border-color: #2e7d32;
    }

    textarea {
        resize: none;
        height: 100px;
    }

    button {
        width: 100%;
        padding: 14px;
        margin-top: 15px;
        background: #2e7d32;
        border: none;
        border-radius: 30px;
        font-size: 16px;
        font-weight: bold;
        color: #fff;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #1b5e20;
        transform: scale(1.03);
    }

    .footer {
        text-align: center;
        font-size: 13px;
        margin-top: 18px;
        color: #4caf50;
    }

    @media (max-width: 700px) {
        .support-card {
            width: 92%;
            padding: 25px;
        }
    }
    /* ================= DARK MODE ================= */
body.dark {
    background: #0f172a;
}

body.dark .support-card {
    background: #1e293b;
    color: #e5e7eb;
    border-top-color: #22c55e;
}

body.dark h2 {
    color: #86efac;
}

body.dark label {
    color: #bbf7d0;
}

body.dark input,
body.dark select,
body.dark textarea {
    background: #020617;
    color: #e5e7eb;
    border-color: #334155;
}

body.dark input::placeholder,
body.dark textarea::placeholder {
    color: #94a3b8;
}

body.dark .footer {
    color: #86efac;
}

</style>
</head>

<body>
    <script>
  (function () {
    if (localStorage.getItem("theme") === "dark") {
      document.body.classList.add("dark");
    }
  })();
</script>


<div class="support-card">
    <h2>🚚 Porter Support</h2>

    <?php if ($success): ?>
        <div class="alert success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required>
        </div>

        <div class="input-group">
            <label>Email (optional)</label>
            <input type="email" name="email">
        </div>

        <div class="input-group">
            <label>Issue Type</label>
            <select name="issue_type" required>
                <option value="">Select issue</option>
                <option>Late Delivery</option>
                <option>Damaged Item</option>
                <option>Wrong Pickup</option>
                <option>Payment Issue</option>
                <option>Other</option>
            </select>
        </div>

        <div class="input-group">
            <label>Message</label>
            <textarea name="message" required></textarea>
        </div>

        <button type="submit">Submit Request</button>
    </form>

    <div class="footer">
        Our support team will contact you shortly 💬
    </div>
</div>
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