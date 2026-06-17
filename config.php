<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "im102-lab2"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>