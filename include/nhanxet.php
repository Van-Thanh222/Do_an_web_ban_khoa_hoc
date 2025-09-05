<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đánh giá khóa học</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .review-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        .review-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .reviewer-name {
            font-weight: bold;
        }
        .teacher-info {
            display: flex;
            align-items: center;
        }
        .teacher-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        .write-review {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        button{
            background-color: #ef3738 !important;
            color: white !important;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8">
                <?php
                $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());
                $sql = "SELECT comments.*, users.avatar AS course_avatar, courses.name AS course_name, users.name AS user_name 
                        FROM comments 
                        JOIN users ON comments.student_id = users.id 
                        JOIN courses ON comments.course_id = courses.id";
                $kq = mysqli_query($kn, $sql);
                while ($row = mysqli_fetch_assoc($kq)) { ?>
                    <div class="review-container">
                        <div class="review-header">
                            <span class="reviewer-name"><?php echo $row['user_name']; ?></span>
                            <div class="teacher-info">
                                <img src="../img/<?php echo $row['course_avatar']; ?>" alt="Teacher">
                                <span><?php echo $row['course_name']; ?></span>
                            </div>
                        </div>
                        <p><?php echo $row['comment']; ?></p>
                    </div>
                <?php } ?>
            </div>

            <div class="col-md-4">
                <?php
                if (isset($_SESSION['id']) && !empty($_SESSION['id'])) {
                    $id_users = $_SESSION['id'];

                    $sql_courses = "SELECT cr.course_id, c.name AS course_name 
                                    FROM course_registrations cr 
                                    JOIN courses c ON cr.course_id = c.id 
                                    WHERE cr.student_id = $id_users";
                    $result_courses = mysqli_query($kn, $sql_courses);

                    if (mysqli_num_rows($result_courses) > 0) {
                        echo '
                        <div class="write-review">
                            <form action="" method="POST">
                                <div class="form-group">
                                    <label for="course">Chọn khóa học:</label>
                                    <select class="form-control" id="course" name="course_id" required>
                                        <option value="">-- Chọn khóa học --</option>';
                                        while ($row_course = mysqli_fetch_assoc($result_courses)) {
                                            echo '<option value="' . $row_course['course_id'] . '">' . $row_course['course_name'] . '</option>';
                                        }
                        echo '
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="comment">Nhận xét của bạn:</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="3" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Gửi nhận xét</button>
                            </form>
                        </div>';
                    } else {
                        echo '
                        <div class="write-review">
                            <p><strong>Bạn chưa đăng ký khóa học nào để viết nhận xét.</strong></p>
                        </div>';
                    }

                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                        $course_id = mysqli_real_escape_string($kn, $_POST['course_id']);
                        $comment = mysqli_real_escape_string($kn, $_POST['comment']);
                        $created_at = date('Y-m-d H:i:s');

                        $sql_insert = "INSERT INTO comments (student_id, course_id, comment, created_at) 
                                       VALUES ('$id_users', '$course_id', '$comment', '$created_at')";
                        if (mysqli_query($kn, $sql_insert)) {
                            echo "
                            <script>
                                setTimeout(function() {
                                    alert('Nhận xét của bạn đã được gửi thành công!');
                                }, 100);
                            </script>
                            ";
                        } else {
                            echo "
                            <script>
                                setTimeout(function() {
                                    alert('Lỗi: ' . mysqli_error($kn) .');
                                }, 100);
                            </script>
                            ";
                        }
                    }
                } else {
                    echo '
                    <div class="write-review">
                        <p><strong>Đăng nhập để viết nhận xét</strong></p>
                        <button class="btn btn-danger">VIẾT NHẬN XÉT</button>
                    </div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>