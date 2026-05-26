<?php
include "config.php";
$result = mysqli_query($conn, "SELECT * FROM users");
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User List</title>
</head>
<body>

<h2>Users</h2>
<a href="create.php">Create Account</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo  $row['id'] ?></td>
<td><?php echo $row['name'] ?></td>
<td><?php echo  $row['email'] ?></td>
<td>
<a href="edit.php?id=<?php echo $row['id'] ?>">Edit</a>
<a href="delete.php?id=<?php echo $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</body>
</html>
