<?php
date_default_timezone_set('Asia/Bangkok'); // ตั้ง timezone ให้ไทย
include 'connect_db.php';

// --- ค้นหาหรือดึงข้อมูลทั้งหมด ---
$records = [];
$search_id = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_id']) && $_POST['search_id'] != "") {
    $search_id = $_POST['search_id'];
    $sql = "SELECT * FROM attendance WHERE student_id = ? ORDER BY date DESC, time DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $search_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $records = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $sql = "SELECT * FROM attendance ORDER BY date DESC, time DESC";
    $result = $conn->query($sql);
    if ($result) $records = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการเช็คชื่อ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">ประวัติการเช็คชื่อ</h1>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-secondary text-white">ค้นหาประวัติ</div>
        <div class="card-body">
            <form method="post" class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">รหัสนักเรียน</label>
                    <input type="text" name="search_id" class="form-control" value="<?= htmlspecialchars($search_id) ?>">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">ค้นหา</button>
                    <a href="index.php" class="btn btn-secondary ms-2">กลับหน้าเช็คชื่อ</a>
                </div>
            </form>

            <?php if (!empty($records)): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>รหัสนักเรียน</th>
                            <th>ชื่อ</th>
                            <th>วันที่</th>
                            <th>เวลา</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['student_name']) ?></td>
                            <td><?= $row['date'] ?></td>
                            <td><?= $row['time'] ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบ?');">ลบ</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div class="alert alert-danger">ไม่พบข้อมูล</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
