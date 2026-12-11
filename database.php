<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "borang_permohonan_kamsis"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
