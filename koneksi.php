<?php
session_start();

if (session_status() == PHP_SESSION_NONE) {
   session_start();
}

$koneksi = mysqli_connect("localhost", "root", "", "perpust");
//check connection
if (mysqli_connect_errno()) {
    echo "failed to connect to mysql : " . mysqli_connect_error();
}
?>