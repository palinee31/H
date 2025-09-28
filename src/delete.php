<?php
include 'connect_db.php';

// ดึง id ที่ต้องการลบ
$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// ลบเสร็จแล้วกลับไปหน้า history
header("Location: history.php");
exit();
