<?php
include 'connect_db.php';

// ดึง id ที่ต้องการแก้ไข
$id = $_GET['id'] ?? 0;

// ดึงข้อมูลเดิม
$stmt = $conn->prepare("SELECT * FROM attendance WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$record = $result->fetch_assoc();

if (!$record) {
    die("ไม่พบข้อมูลนี้");
}

// อัปเดตข้อมูล
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $student_name = $_POST['student_name'];

    $stmt = $conn->prepare("UPDATE attendance SET student_id = ?, student_name = ? WHERE id = ?");
    $stmt->bind_param("ssi", $student_id, $student_name, $id);
    $stmt->execute();

    header("Location: history.php"); // กลับไปหน้า history หลังแก้ไข
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขข้อมูลนักเรียน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">แก้ไขข้อมูลนักเรียน</h2>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">รหัสนักเรียน</label>
            <input type="text" name="student_id" class="form-control" required value="<?= htmlspecialchars($record['student_id']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">ชื่อ</label>
            <input type="text" name="student_name" class="form-control" required value="<?= htmlspecialchars($record['student_name']) ?>">
        </div>
        <button type="submit" class="btn btn-success">บันทึก</button>
        <a href="history.php" class="btn btn-secondary">ยกเลิก</a>
    </form>
</div>
</body>
</html>
