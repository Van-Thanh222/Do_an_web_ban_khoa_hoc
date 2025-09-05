<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý khóa học và học viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .course-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .student-list {
            margin-top: 15px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .table th {
            background-color: #f8f9fa;
        }
        .btn-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
        .btn-success {
            background-color: #28a745 !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">Danh sách khóa học và học viên</h1>

        <?php
        $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());

        $user_id = $_SESSION['id'] ?? null; 

        $user_role = null;
        if ($user_id) {
            $sql_user = "SELECT role FROM users WHERE id = $user_id";
            $result_user = mysqli_query($kn, $sql_user);
            if ($result_user && mysqli_num_rows($result_user) > 0) {
                $user_data = mysqli_fetch_assoc($result_user);
                $user_role = $user_data['role'];
            }
        }

        if (isset($_GET['delete_student'])) {
            $registration_id = $_GET['delete_student'];
            $sql_delete = "DELETE FROM course_registrations WHERE id = $registration_id";
            if (mysqli_query($kn, $sql_delete)) {
                echo "<script>alert('Xóa học viên thành công!');</script>";
            } else {
                echo "<script>alert('Lỗi khi xóa học viên: " . mysqli_error($kn) . "');</script>";
            }
        }

        if (isset($_GET['approve_student'])) {
            $registration_id = $_GET['approve_student'];
            $sql_approve = "UPDATE course_registrations SET status = 1 WHERE id = $registration_id";
            if (mysqli_query($kn, $sql_approve)) {
                echo "<script>alert('Duyệt học viên thành công!');</script>";
            } else {
                echo "<script>alert('Lỗi khi duyệt học viên: " . mysqli_error($kn) . "');</script>";
            }
        }

        $sql_courses = "SELECT * FROM courses WHERE approval_status = 1 AND course_type = 'online'"; 
        if ($user_role === 'admin') {

            $sql_courses = "SELECT * FROM courses WHERE course_type = 'online'";
        } elseif ($user_role === 'teacher') {

            $sql_courses .= " AND teacher_id = $user_id";
        }

        $result_courses = mysqli_query($kn, $sql_courses);

        while ($course = mysqli_fetch_assoc($result_courses)) {
            echo '
            <div class="course-container">
                <h3>' . $course['name'] . '</h3>
                <p><strong>Mô tả:</strong> ' . $course['description'] . '</p>
                <p><strong>Giá:</strong> ' . number_format($course['price'], 0, ',', '.') . ' VNĐ</p>
                <p><strong>Trạng thái:</strong> ' . $course['status'] . '</p>
                <p><strong>Số lượng học viên tối đa:</strong> ' . $course['max_students'] . '</p>
                <p><strong>Trạng thái phê duyệt:</strong> ' . ($course['approval_status'] == 1 ? 'Đã phê duyệt' : 'Chưa phê duyệt') . '</p>

                <div class="student-list">
                    <h4>Danh sách học viên đã đăng ký:</h4>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Email</th>
                                <th>Ngày đăng ký</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>';


            $course_id = $course['id'];
            $sql_students = "SELECT cr.id AS registration_id, u.id AS student_id, u.name, u.email, cr.registration_date, cr.status 
                             FROM course_registrations cr 
                             JOIN users u ON cr.student_id = u.id 
                             WHERE cr.course_id = $course_id";
            $result_students = mysqli_query($kn, $sql_students);

            if (mysqli_num_rows($result_students) > 0) {
                while ($student = mysqli_fetch_assoc($result_students)) {
                    echo '
                            <tr>
                                <td>' . $student['name'] . '</td>
                                <td>' . $student['email'] . '</td>
                                <td>' . $student['registration_date'] . '</td>
                                <td>' . ($student['status'] == 1 ? 'Đã duyệt' : 'Chưa duyệt') . '</td>
                                <td>
                                    <a href="?delete_student=' . $student['registration_id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Bạn có chắc chắn muốn xóa học viên này khỏi khóa học?\')">Xóa</a>';
                    if ($student['status'] == 0) {
                        echo '
                                    <a href="?approve_student=' . $student['registration_id'] . '" class="btn btn-success btn-sm" onclick="return confirm(\'Bạn có chắc chắn muốn duyệt học viên này vào khóa học?\')">Duyệt</a>';
                    }
                    echo '
                                </td>
                            </tr>';
                }
            } else {
                echo '
                            <tr>
                                <td colspan="5" class="text-center">Không có học viên nào đăng ký khóa học này.</td>
                            </tr>';
            }

            echo '
                        </tbody>
                    </table>
                </div>
            </div>';
        }

        ?>
    </div>
</body>
</html>