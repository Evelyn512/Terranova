<?php
function getDatabaseConnection() {
    $host = 'srv02958.soton.ac.uk';
    $port = 3306;
    $dbname = 'mgmt_webapp_msc';
    $username = 'MANG6531_student';
    $password = 'tintin6531';

    $conn = new mysqli($host, $username, $password, $dbname, $port);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8");
    return $conn;
}
?>
