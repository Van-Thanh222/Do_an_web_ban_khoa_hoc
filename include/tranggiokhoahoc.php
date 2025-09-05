<?php
$student_id = $_SESSION['id'];
$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc');

// Xử lý xóa khóa học đã đăng ký
if (isset($_GET['delete_course'])) {
    $course_id = $_GET['delete_course'];
    $sql_delete = "DELETE FROM course_registrations WHERE student_id = '$student_id' AND course_id = '$course_id'";
    if (mysqli_query($ketnoi, $sql_delete)) {
        echo "<script>alert('Xóa khóa học thành công!');</script>";
        // Làm mới trang để cập nhật danh sách
        echo "<script>window.location.href = window.location.href.split('?')[0];</script>";
    } else {
        echo "<script>alert('Lỗi khi xóa khóa học: " . mysqli_error($ketnoi) . "');</script>";
    }
}

// Truy vấn SQL
$sql = "SELECT c.id, c.name, c.description, c.course_type, c.price, c.certificate, 
               u.name AS teacher_name, cs.start_date, cs.end_date, cs.days_of_week, cs.start_time, cs.end_time, c.status as c_status, cr.status as cr_status
        FROM course_registrations cr
        JOIN courses c ON cr.course_id = c.id
        JOIN users u ON c.teacher_id = u.id
        LEFT JOIN course_schedules cs ON c.id = cs.course_id
        WHERE cr.student_id = '$student_id'
        ORDER BY cs.start_date DESC";

$result = mysqli_query($ketnoi, query: $sql);

echo "Số khóa học: " . mysqli_num_rows($result) . "<br>";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khóa học đã đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        th {
            text-align: center;
            background-color:  #e53835 !important;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4">Danh sách khóa học đã đăng ký</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Tên khóa học</th>
                        <th>Loại</th>
                        <th>Giá</th>
                        <th>Chứng chỉ</th>
                        <th>Giáo viên</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày kết thúc</th>
                        <th>Lịch học</th>
                        <th>Giờ học</th>
                        <th>Trạng thái đăng ký</th>
                        <th>Trạng thái khóa học</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo ($row['course_type'] === 'online') ? 'Online' : 'Offline'; ?></td>
                            <td><?php echo number_format($row['price'], 0, ',', '.'); ?> VND</td>
                            <td><?php echo $row['certificate'] ? 'Có' : 'Không'; ?></td>
                            <td><?php echo htmlspecialchars($row['teacher_name']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['start_date'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['end_date'])); ?></td>
                            <td><?php echo htmlspecialchars($row['days_of_week']); ?></td>
                            <td><?php echo date('H:i', strtotime($row['start_time'])) . ' - ' . date('H:i', strtotime($row['end_time'])); ?></td>
                            <td><?php echo ($row['cr_status'] == 1) ? 'Đã Duyệt' : 'Chưa Duyệt'; ?></td>
                            <td><?php echo ($row['c_status'] == 1) ? 'Đã kết thúc' : 'Đang diễn ra'; ?></td>
                            <td>
                                <a href="?delete_course=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa khóa học này?')">Xóa</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Không có khóa học nào được đăng ký.</p>
        <?php endif; ?>
    </div>
</body>
</html>