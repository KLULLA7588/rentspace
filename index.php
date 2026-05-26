<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!$conn) {
        die("Connection failed inside index1.php");
    }

    $name     = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']); // MD5 hashed

    $sql = "INSERT INTO users (username, email, password)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        // Set cookie for auto-login 30 days
        setcookie("user_login", $email, time() + (86400 * 30), "/", "", false, true);

        // Redirect to login page after registration with popup
        $_SESSION['success_message'] = "Account created successfully!";
        header("Location: login.php?from_register=1");
        exit;
    } else {
        $error = mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Registration</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
body { background: linear-gradient(135deg, #eef2f7, #dbeafe); }
.emerald-gradient { background: linear-gradient(135deg, #34d399, #059669); }
.input-box { background: #f1f5f9; transition: 0.3s; }
.input-box:focus { background: white; box-shadow: 0 0 0 3px rgba(16,185,129,.25); }
.glow-btn:hover { box-shadow: 0 10px 25px rgba(16,185,129,.4); transform: translateY(-2px); }



/* FULL PAGE BACKGROUND IMAGE */
body {
    min-height: 100vh;
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: url('electric.jpeg') no-repeat center center fixed;
    background-size: cover;
    position: relative;
}

/* Overlay for subtle fade */
body::after {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(255,255,255,0.25); /* same opacity as create account page */
    z-index: 0;
    pointer-events: none; 
}

/* CARD STAYS ABOVE BACKGROUND */
.card-container {
    position: relative;
    z-index: 10;
}
</style>
</head>

<body class="flex items-center justify-center min-h-screen">




<div class="card-container flex flex-col md:flex-row w-full max-w-4xl bg-white rounded-[2rem] overflow-hidden shadow-2xl">






    <!-- LEFT PANEL -->
    <div class="md:w-2/5 emerald-gradient p-12 text-white flex flex-col justify-center text-center">
        <h2 class="text-3xl font-bold mb-4">Welcome!</h2>
        <p class="text-emerald-100 text-sm">Create your account to continue</p>
    </div>

    <!-- RIGHT PANEL -->
    <div class="md:w-3/5 p-12">
        <h2 class="text-3xl font-extrabold text-emerald-500 text-center mb-8">
            User Registration
        </h2>

        <!-- ERROR MESSAGE -->
        <?php if ($error): ?>
            <p class="text-red-500 text-center mb-4">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <!-- FORM -->
        <form method="POST" class="space-y-6 max-w-sm mx-auto">

            <div class="relative">
                <i class="fa-regular fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="username" required
                       class="input-box w-full p-4 pl-12 rounded-xl outline-none text-sm"
                       placeholder="Username">
            </div>

            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="email" name="email" required
                       class="input-box w-full p-4 pl-12 rounded-xl outline-none text-sm"
                       placeholder="Email Address">
            </div>

            <div class="relative">
                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="password" name="password" id="password" required
                       class="input-box w-full p-4 pl-12 pr-12 rounded-xl outline-none text-sm"
                       placeholder="Password">

                <i class="fa-solid fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 cursor-pointer"
                   id="togglePassword"></i>
            </div>

            <div class="pt-4 text-center">
                <button type="submit"
                        class="glow-btn bg-emerald-500 text-white px-16 py-4 rounded-full font-bold text-xs uppercase tracking-widest transition">
                    Register
                </button>
            </div>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            Already have an account?
            <a href="login.php?manual=1" class="text-emerald-500 font-semibold hover:underline">
                Login here
            </a>
        </p>

    </div>
</div>

<!-- SUCCESS POPUP -->
<?php if (isset($_SESSION['success_message'])): ?>
<script>
    alert("<?php echo $_SESSION['success_message']; ?>");
    <?php unset($_SESSION['success_message']); ?>
</script>
<?php endif; ?>

<script>
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");

togglePassword.addEventListener("click", function () {
    passwordField.type = passwordField.type === "password" ? "text" : "password";
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
});
</script>

</body>
</html>