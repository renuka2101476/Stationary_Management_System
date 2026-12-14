<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$con = mysqli_connect('127.0.0.1', 'root', '', 'sationarydb', 3307);

if (!$con) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

?>