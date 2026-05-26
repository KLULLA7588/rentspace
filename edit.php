<?php
include "config.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Edit User</h2>

<form method="POST">
<input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>
<input type="email" name="email" value="<?= $row['email'] ?>" required><br><br>

<button name="update">Update</button>
</form>

</body>
</html>
