<?php

include "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $sql = "UPDATE userinfo1 
            SET 
                name = '$name',
                phone = '$phone',
                email = '$email',
                address = '$address'
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {

        echo "Data Updated Successfully";

        // Read page-এ ফিরে যাও
        header("Location: read.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }

}

mysqli_close($conn);

?>