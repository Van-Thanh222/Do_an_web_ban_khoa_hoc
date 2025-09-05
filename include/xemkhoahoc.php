<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết khóa học</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            margin: 50px auto;
        }
        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
        }
        .info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        p {
            color: #444;
            font-size: 16px;
            line-height: 1.6;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        strong {
            color: #000;
        }
        .schedule {
            margin-top: 20px;
        }
        .schedule h3 {
            color:rgb(212, 67, 38);
            margin-bottom: 10px;
            font-size: 22px;
        }
        .h2{
            color:rgb(212, 67, 38) !important;
        }
    </style>
</head>
<div class="container">
    <?php
    // Kết nối cơ sở dữ liệu
    $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');

    // Lấy id_courses từ GET
    $id_courses = isset($_GET['id_courses']) ? intval($_GET['id_courses']) : 0;

    if ($id_courses > 0) {
        $sql = "SELECT courses.*, users.name AS teacher_name FROM courses INNER JOIN users ON courses.teacher_id = users.id WHERE courses.id = " . $id_courses;
        $kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');

        if (mysqli_num_rows($kq) > 0) {
            $row = mysqli_fetch_assoc($kq);
            echo "<h2>Chi tiết khóa học</h2>";
            echo "<div class='info'>";
            echo "<p><strong>Tên khóa học:</strong> " . htmlspecialchars($row['name']) . "</p>";
            echo "<p><strong>Mô tả:</strong> <br>" . nl2br(htmlspecialchars($row['description'])) . "</p>";
            echo "<p><strong>Loại:</strong> " . htmlspecialchars($row['course_type']) . "</p>";
            echo "<p><strong>Số học viên tối đa:</strong> " . ($row['max_students'] ?: 'Không giới hạn') . "</p>";
            
            // Lấy số lượng sinh viên đã đăng ký
            $sql_reg = "SELECT COUNT(*) as registered FROM course_registrations WHERE course_id = " . $id_courses;
            $kq_reg = mysqli_query($kn, $sql_reg);
            $row_reg = mysqli_fetch_assoc($kq_reg);
            $registered = $row_reg['registered'];
            $remaining = $row['max_students'] - $registered;
            
            echo "<p><strong>Số học viên đã đăng ký:</strong> $registered</p>";
            echo "<p><strong>Số chỗ còn lại:</strong> " . ($remaining > 0 ? $remaining : 'Đã đầy') . "</p>";
            echo "<p><strong>Giá:</strong> " . $row['price']. " VND</p>";
            echo "<p><strong>Chứng chỉ:</strong> " . $row['certificate']  . "</p>";
            echo "<p><strong>Giáo viên:</strong> " . htmlspecialchars($row['teacher_name']) . "</p>";
            echo "</div>";
            
            // Lấy lịch học
            $sql_schedule = "SELECT * FROM course_schedules WHERE course_id = " . $id_courses;
            $kq_schedule = mysqli_query($kn, $sql_schedule);
            if (mysqli_num_rows($kq_schedule) > 0) {
                echo "<div class='schedule'>";
                echo "<h3>Lịch học</h3>";
                while ($row_schedule = mysqli_fetch_assoc($kq_schedule)) {
                    echo "<div class='info'>";
                    echo "<p><strong>Ngày bắt đầu:</strong> " . $row_schedule['start_date'] . "</p>";
                    echo "<p><strong>Ngày kết thúc:</strong> " . $row_schedule['end_date'] . "</p>";
                    echo "<p><strong>Các ngày trong tuần:</strong> " . $row_schedule['days_of_week'] . "</p>";
                    echo "<p><strong>Thời gian:</strong> " . $row_schedule['start_time'] . " - " . $row_schedule['end_time'] . "</p>";
                    echo "</div>";
                }
                echo "</div>";
            } else {
                echo "<p>Không có lịch học.</p>";
            }
        } else {
            echo "<p>Không tìm thấy khóa học.</p>";
        }
    } else {
        echo "<p>ID khóa học không hợp lệ.</p>";
    }

    mysqli_close($kn);
    ?>
</div>
</html>
