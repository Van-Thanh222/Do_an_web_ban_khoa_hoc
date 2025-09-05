<?php
// Kết nối MySQL
$servername = "localhost"; 
$username = "root";       
$password = "";            
$dbname = "quanlywebbankhoahoc"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Xử lý thêm/sửa/xóa bình luận
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add'])) {
        $student_id = $_POST['student_id'];
        $course_id = $_POST['course_id'];
        $comment = $_POST['comment'];
        $stmt = $conn->prepare("INSERT INTO comments (student_id, course_id, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $student_id, $course_id, $comment);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $comment = $_POST['comment'];

        $stmt = $conn->prepare("UPDATE comments SET comment = ? WHERE id = ?");
        $stmt->bind_param("si", $comment, $id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];

        $stmt = $conn->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    exit();
}

// Lấy danh sách bình luận
$sql = "SELECT comments.id, comments.comment, comments.created_at, 
               users.name AS student_name, courses.name AS course_name
        FROM comments
        JOIN users ON comments.student_id = users.id
        JOIN courses ON comments.course_id = courses.id
        ORDER BY comments.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Bình luận</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2 class="text-center">Quản lý Bình luận</h2>

    <!-- Form Thêm/Sửa -->
    <form method="POST" class="mb-4">
        <input type="hidden" id="comment_id" name="id">
        <div class="mb-3">
            <label for="comment" class="form-label">Bình luận:</label>
            <textarea id="comment" name="comment" class="form-control" required></textarea>
        </div>
        <button type="submit" name="add" class="btn btn-success">Thêm</button>
        <button type="submit" name="edit" class="btn btn-primary d-none" id="updateBtn">Cập nhật</button>
        <button type="button" class="btn btn-secondary d-none" id="cancelBtn" onclick="resetForm()">Hủy</button>
    </form>

    <!-- Bảng hiển thị bình luận -->
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Người bình luận</th>
                <th>Khóa học</th>
                <th>Bình luận</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['course_name']) ?></td>
                    <td><?= htmlspecialchars($row['comment']) ?></td>
                    <td><?= $row['created_at'] ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editComment(<?= $row['id'] ?>, '<?= addslashes($row['comment']) ?>')">Sửa</button>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <button type="submit" name="delete" class="btn btn-danger btn-sm" onclick="return confirm('Xóa bình luận này?')">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <script>
        function editComment(id, comment) {
            document.getElementById('comment_id').value = id;
            document.getElementById('comment').value = comment;
            document.getElementById('updateBtn').classList.remove('d-none');
            document.getElementById('cancelBtn').classList.remove('d-none');
        }

        function resetForm() {
            document.getElementById('comment_id').value = "";
            document.getElementById('comment').value = "";
            document.getElementById('updateBtn').classList.add('d-none');
            document.getElementById('cancelBtn').classList.add('d-none');
        }
    </script>
</body>
</html>

