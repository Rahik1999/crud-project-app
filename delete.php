<?php

include "connection.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "DELETE FROM userinfo1 WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: read.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);

    }

} else {

    echo "No ID Found.";

}

mysqli_close($conn);

?>