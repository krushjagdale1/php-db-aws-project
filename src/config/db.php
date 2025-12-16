<?php
$conn = new mysqli(
    "mariadb",   // docker-compose service name
    "root",
    "root",
    "formdb"
);

if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
