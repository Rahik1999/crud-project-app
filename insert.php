<?php

include "connection.php";

// Form submit হয়েছে কিনা যাচাই
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Form থেকে data নেওয়া
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    // SQL Query
    $sql = "INSERT INTO userinfo1 (name, phone, email, address)
            VALUES ('$name', '$phone', '$email', '$address')";

    // Query চালানো
    if (mysqli_query($conn, $sql)) {
        echo "Data Inserted Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Connection বন্ধ করা
    mysqli_close($conn);
}

?>