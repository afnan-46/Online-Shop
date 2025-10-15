<?php
   // session_start();
    $host = "localhost";
    $usr = "root";
    $pwd = "";
    $db = "onlineShop";

    $connection = new mysqli($host, $usr, $pwd, $db);


   if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
} else {
    $message = "Congratulations! Connection successful.";
}

?>