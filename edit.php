<?php

include "connection.php";

$id = $_GET['id'];

$sql = "SELECT * FROM userinfo1 WHERE id = $id";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>

<h2>Edit User</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    Name:
    <input type="text" name="name" value="<?php echo $row['name']; ?>">
    <br><br>

    Phone:
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>">
    <br><br>

    Email:
    <input type="email" name="email" value="<?php echo $row['email']; ?>">
    <br><br>

    Address:
    <input type="text" name="address" value="<?php echo $row['address']; ?>">
    <br><br>

    <input type="submit" value="Update">

</form>

</body>
</html>