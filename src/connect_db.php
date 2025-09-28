<?php
$servername = "mysql";   // service name จาก docker-compose.yml
$username   = "test";
$password   = "test1234";
$dbname     = "attendance";

// รอ MySQL พร้อมก่อนเชื่อมต่อ
$retries = 10;
while ($retries > 0) {
    $conn = @new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        echo "Waiting for MySQL... (" . $conn->connect_error . ")\n";
        $retries--;
        sleep(3);
    } else {
        break;
    }
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "";
?>
