<?php

$kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');

$is_logged_in = isset($_SESSION['id']) && !empty($_SESSION['id']);
$id_user = $_SESSION['id'] ?? '';

if (isset($_POST['favorite_btn'])) {
    if ($is_logged_in) {
        $student_id = $_SESSION['id'];
        $course_id = $_POST['course_id'];

      
        $check_sql = "SELECT * FROM favorites WHERE student_id = $student_id AND course_id = $course_id";
        $check_result = mysqli_query($kn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
       
            $delete_sql = "DELETE FROM favorites WHERE student_id = $student_id AND course_id = $course_id";
            mysqli_query($kn, $delete_sql);
        } else {
  
            $insert_sql = "INSERT INTO favorites (student_id, course_id, created_at) 
                          VALUES ($student_id, $course_id, NOW())";
            mysqli_query($kn, $insert_sql);
        }
    } else {
        echo "
        <script>
            setTimeout(function() {
                alert('Vui lòng đăng nhập để sử dụng tính năng yêu thích!');
            }, 100);
        </script>
        ";
    }
}


$search_name = $_POST['search_name'] ?? '';
$search_certificate = $_POST['search_certificate'] ?? '';

$sql_offline = "SELECT courses.id AS course_idd, 
                       courses.name AS course_name,
                       courses.*, 
                       users.name AS teacher_name,
                       (SELECT COUNT(*) FROM favorites WHERE favorites.course_id = courses.id) AS favorite_count 
                FROM users 
                JOIN courses ON users.id = courses.teacher_id 
                WHERE courses.course_type = 'offline' 
                AND courses.approval_status	= '1'
                AND courses.name LIKE '%$search_name%' 
                AND courses.certificate LIKE '%$search_certificate%'";

$sql_online = "SELECT courses.id AS course_idd, 
                      courses.name AS course_name,
                      courses.*, 
                      users.name AS teacher_name,
                      (SELECT COUNT(*) FROM favorites WHERE favorites.course_id = courses.id) AS favorite_count 
               FROM users 
               JOIN courses ON users.id = courses.teacher_id 
               WHERE courses.course_type = 'online' 
               AND courses.approval_status	= '1'
               AND courses.name LIKE '%$search_name%' 
               AND courses.certificate LIKE '%$search_certificate%'";

$kq_offline = mysqli_query($kn, $sql_offline) or die('Lỗi kết quả trả về !!!');
$kq_online = mysqli_query($kn, $sql_online) or die('Lỗi kết quả trả về !!!');

// Lấy danh sách khóa học đã yêu thích
$favorite_courses = [];
if ($is_logged_in) {
    $student_id = $_SESSION['id'];
    $fav_sql = "SELECT course_id FROM favorites WHERE student_id = $student_id";
    $fav_result = mysqli_query($kn, $fav_sql);
    while ($fav_row = mysqli_fetch_assoc($fav_result)) {
        $favorite_courses[] = $fav_row['course_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Khóa Học</title>
    <style>
        h2 {
            color: #333;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            text-align: center;
            font-family: Arial, sans-serif;
        }
        .card {
            width: 300px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .card-content {
            padding: 15px;
        }
        .rating {
            display: flex;
        }
        .buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-detail {
            background-color: #e53835;
            color: white;
        }
        .btn-register {
            background-color: #e53835;
            color: white;
        }
        .btn:hover {
            opacity: 0.8;
            background-color: gray;
        }
        .tt {
            text-align: left !important;
            margin-left: 20px;
        }
        .rating {
            margin-left: 20px;
        }
        .favorite-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            outline: none;
        }
        .rating form {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .disabled {
            pointer-events: none;
            opacity: 0.5;
        }
        .search-form {
            margin: 20px 0;
            text-align: center;
        }
        .search-form input {
            padding: 8px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .search-form button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            background-color: #e53835;
            color: white;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="search-form">
        <form method="post">
            <input type="text" name="search_name" placeholder="Tìm kiếm theo tên" value="<?php echo htmlspecialchars($search_name); ?>">
            <input type="text" name="search_certificate" placeholder="Tìm kiếm theo chứng chỉ" value="<?php echo htmlspecialchars($search_certificate); ?>">
            <button type="submit">Tìm kiếm</button>
        </form>
    </div>

    <h2>Danh Sách Khóa Học Offline</h2>
    <div class="container">
        <?php while ($row = mysqli_fetch_assoc($kq_offline)) {
            $is_favorited = in_array($row['course_idd'], $favorite_courses);
        ?>
            <div class="card">
                <form action="" method="post">
                    <div class="card-content">
                        <h3><?php echo $row['course_name'] ?></h3>
                        <p><?php echo $row['description'] ?></p>
                        <div class="tt">
                            <div>Loại Khóa Học : <?php echo $row['course_type'] ?></div>
                            <div>Chứng Chỉ Khóa Học : <?php echo $row['certificate'] ?></div>
                            <div>Số lượng Còn : <?php echo $row['max_students'] ?></div>
                            <div>Giá Cả : <?php echo $row['price'] ?> (VND)</div>
                            <div>Tên Giáo Viên : <?php echo $row['teacher_name'] ?></div>
                        </div>
                        <div class="rating">
                            <form method="post">
                                <input type="hidden" name="course_id" value="<?php echo $row['course_idd']; ?>">
                                <button type="submit" name="favorite_btn" class="favorite-btn <?php echo !$is_logged_in ? 'disabled' : ''; ?>">
                                    <i class="fa-solid fa-heart" style="color: <?php echo $is_favorited ? 'red' : '#ccc'; ?>"></i>
                                </button>
                                (<?php echo $row['favorite_count']; ?>)
                            </form>
                        </div>
                        <div class="buttons">
                            <button type="submit" class="btn btn-register" value="<?php echo $row['course_idd']; ?>" name="btn1">Đăng Ký Khóa</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php } ?>
    </div>

    <h2>Danh Sách Khóa Học Online</h2>
    <div class="container">
        <?php while ($row = mysqli_fetch_assoc($kq_online)) {
            $is_favorited = in_array($row['course_idd'], $favorite_courses);
        ?>
            <div class="card">
                <form action="" method="post">
                    <div class="card-content">
                        <h3><?php echo $row['course_name'] ?></h3>
                        <p><?php echo $row['description'] ?></p>
                        <div class="tt">
                            <div>Loại Khóa Học : <?php echo $row['course_type'] ?></div>
                            <div>Chứng Chỉ Khóa Học : <?php echo $row['certificate'] ?></div>
                            <div>Số lượng Còn : <?php echo $row['max_students'] ?></div>
                            <div>Giá Cả : <?php echo $row['price'] ?> (VND)</div>
                            <div>Tên Giáo Viên : <?php echo $row['teacher_name'] ?></div>
                        </div>
                        <div class="rating">
                            <form method="post">
                                <input type="hidden" name="course_id" value="<?php echo $row['course_idd']; ?>">
                                <button type="submit" name="favorite_btn" class="favorite-btn <?php echo !$is_logged_in ? 'disabled' : ''; ?>">
                                    <i class="fa-solid fa-heart" style="color: <?php echo $is_favorited ? 'red' : '#ccc'; ?>"></i>
                                </button>
                                (<?php echo $row['favorite_count']; ?>)
                            </form>
                        </div>
                        <div class="buttons">
                            <button  class="btn btn-detail"><a href="http://localhost/doanwedbankhoahoc/view/trangxemkhoahoc.php?id_courses=<?php echo$row['id']; ?>">Xem Chi Tiết</a></button>
                            <button type="submit" class="btn btn-register" value="<?php echo $row['course_idd']; ?>" name="btn1">Đăng Ký Khóa</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php } ?>
    </div>

    <?php
    // Xử lý đăng ký khóa học
    if (isset($_POST['btn1'])) {
        if (!$is_logged_in) {
            echo "
            <script>
                setTimeout(function() {
                    alert('Vui lòng đăng nhập để sử dụng tính năng này!');
                }, 100);
            </script>
            ";
        } else {
            $course_idd = $_POST['btn1'];
            $student_id = $id_user;
            $date = date('Y-m-d');

            // Lấy thông tin khóa học
            $sql_course = "SELECT * FROM courses WHERE id = '$course_idd'";
            $result_course = mysqli_query($kn, $sql_course);
            $course = mysqli_fetch_assoc($result_course);

            if ($course['course_type'] == 'offline') {
                // Xử lý đăng ký khóa học offline
                $kiemtra = "SELECT * FROM `course_registrations` WHERE course_id = '$course_idd' AND student_id = '$student_id'";
                $kiemtra1 = mysqli_query($kn, $kiemtra) or die('Lỗi kết quả trả về !!!');
                if (mysqli_num_rows($kiemtra1) == 0) {
                    $trangthai =1;
                    $sqlll = "INSERT INTO `course_registrations`(`student_id`, `course_id`,`status`, `registration_date`) 
                               VALUES ('$student_id', '$course_idd','$trangthai', '$date')";
                    if (mysqli_query($kn, $sqlll)) {
                        echo "
                        <script>
                            setTimeout(function() {
                                alert('Đăng Ký Thành Công!!!');
                            }, 100);
                        </script>
                        ";
                    }
                } else {
                    echo "
                    <script>
                        setTimeout(function() {
                            alert('Bạn đã đăng ký khóa học này rồi!!');
                        }, 100);
                    </script>
                    ";
                }
            } else {
                // Xử lý đăng ký khóa học online
                $sql_schedule = "SELECT * FROM course_schedules WHERE course_id = '$course_idd'";
                $result_schedule = mysqli_query($kn, $sql_schedule);
                $new_schedules = [];
                while ($schedule = mysqli_fetch_assoc($result_schedule)) {
                    $new_schedules[] = $schedule;
                }

                $sql_registered = "SELECT cr.course_id 
                                   FROM course_registrations cr 
                                   JOIN courses c ON cr.course_id = c.id 
                                   WHERE cr.student_id = '$student_id' AND c.course_type = 'online'";
                $result_registered = mysqli_query($kn, $sql_registered);
                $registered_courses = [];
                while ($registered = mysqli_fetch_assoc($result_registered)) {
                    $registered_courses[] = $registered['course_id'];
                }

                $conflict = false;
                foreach ($registered_courses as $registered_course_id) {
                    $sql_registered_schedule = "SELECT * FROM course_schedules WHERE course_id = '$registered_course_id'";
                    $result_registered_schedule = mysqli_query($kn, $sql_registered_schedule);
                    while ($registered_schedule = mysqli_fetch_assoc($result_registered_schedule)) {
                        foreach ($new_schedules as $new_schedule) {
                            if ($registered_schedule['days_of_week'] == $new_schedule['days_of_week'] &&
                                (
                                    ($registered_schedule['start_time'] <= $new_schedule['start_time'] && $registered_schedule['end_time'] >= $new_schedule['start_time']) ||
                                    ($registered_schedule['start_time'] <= $new_schedule['end_time'] && $registered_schedule['end_time'] >= $new_schedule['end_time'])
                                )
                            ) {
                                $conflict = true;
                                break 2;
                            }
                        }
                    }
                }

                if ($conflict) {
                    echo "
                    <script>
                        setTimeout(function() {
                            alert('Lịch học của khóa học này trùng với một khóa học khác mà bạn đã đăng ký!');
                        }, 100);
                    </script>
                    ";
                } else {
                    $trangthai =0;
                    $sqlll = "INSERT INTO `course_registrations`(`student_id`, `course_id`,`status`, `registration_date`) 
                               VALUES ('$student_id', '$course_idd','$trangthai', '$date')";
                    if (mysqli_query($kn, $sqlll)) {
                        echo "
                        <script>
                            setTimeout(function() {
                                alert('Đăng Ký Thành Công!!!');
                            }, 100);
                        </script>
                        ";
                    }
                }
            }
        }
    }
    ?>

</body>
</html>