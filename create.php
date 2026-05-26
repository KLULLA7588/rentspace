<?php
include "config.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (name,email,password)
                         VALUES ('$name','$email','$password')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Create Account</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required><br><br>
<input type="email" name="email" placeholder="Email" required><br><br>
<input type="password" name="password" placeholder="Password" required><br><br>

<button name="submit">Create</button>
</form>

</body>
</html>
