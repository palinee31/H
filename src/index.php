<?php
date_default_timezone_set('Asia/Bangkok'); // ตั้ง timezone ให้ไทย
include 'connect_db.php';

// --- เช็คชื่อ ---
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['student_name']) && isset($_POST['student_id']) && !isset($_POST['edit_id'])) {
    $student_name = $_POST['student_name'];
    $student_id   = $_POST['student_id'];
    $date = date("Y-m-d");  // วัน
    $time = date("H:i:s");  // เวลา

    $stmt = $conn->prepare("INSERT INTO attendance (student_id, student_name, date, time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $student_id, $student_name, $date, $time);
    $stmt->execute();
    $stmt->close();
    $msg = "เช็คชื่อเรียบร้อย!";
}

// --- แก้ไขข้อมูล ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    $edit_id = $_POST['edit_id'];
    $student_id = $_POST['student_id'];
    $student_name = $_POST['student_name'];

    $stmt = $conn->prepare("UPDATE attendance SET student_id = ?, student_name = ? WHERE id = ?");
    $stmt->bind_param("ssi", $student_id, $student_name, $edit_id);
    $stmt->execute();
    $stmt->close();
    $msg = "แก้ไขข้อมูลเรียบร้อย!";
}

// --- ลบข้อมูล ---
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
    $msg = "ลบข้อมูลเรียบร้อย!";
}

// --- ดึงข้อมูลสำหรับแก้ไข ---
$edit_record = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM attendance WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_record = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบเช็คชื่อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">ระบบเช็คชื่อนักเรียน</h1>

    <!-- แสดงข้อความ -->
    <?php if (!empty($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <!-- เช็คชื่อ / แก้ไข -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <?= $edit_record ? "แก้ไขข้อมูล" : "เช็คชื่อ" ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <?php if ($edit_record): ?>
                    <input type="hidden" name="edit_id" value="<?= $edit_record['id'] ?>">
                <?php endif; ?>
                <div class="col-md-6">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" name="student_name" class="form-control" required value="<?= $edit_record ? htmlspecialchars($edit_record['student_name']) : "" ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">รหัสนักเรียน</label>
                    <input type="text" name="student_id" class="form-control" required value="<?= $edit_record ? htmlspecialchars($edit_record['student_id']) : "" ?>">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn <?= $edit_record ? "btn-warning" : "btn-success" ?>">
                        <?= $edit_record ? "บันทึกการแก้ไข" : "เช็คชื่อ" ?>
                    </button>
                    <?php if ($edit_record): ?>
                        <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- ลิงก์ไปหน้าแสดงประวัติ -->
    <div class="text-center">
        <a href="history.php" class="btn btn-info">ดูประวัติการเช็คชื่อ</a>
    </div>

</div>
</body>
</html>
