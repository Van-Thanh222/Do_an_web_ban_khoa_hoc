<?php
session_start();

$kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');


if (isset($_POST['favorite_btn'])) {
    if (isset($_SESSION['id'])) {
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
        echo "<script>alert('Vui lòng đăng nhập để sử dụng tính năng này!');</script>";
    }
}

$id_user = $_SESSION['id'];
$sql = "SELECT courses.id AS course_idd, 
               courses.name AS course_name,
               courses.*, 
               users.name AS teacher_name,
               (SELECT COUNT(*) FROM favorites WHERE favorites.course_id = courses.id) AS favorite_count 
        FROM users 
        JOIN courses ON users.id = courses.teacher_id 
        WHERE courses.course_type = 'offline'";
$kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');


$favorite_courses = [];
if (isset($_SESSION['id'])) {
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
    </style>
</head>
<body>

    <h2>Danh Sách Khóa Học</h2>

    <div class="container">
        <?php while ($row = mysqli_fetch_assoc($kq)) {
            $is_favorited = in_array($row['course_idd'], $favorite_courses);
        ?>
            <div class="card">
                <form action="" method="post">
                    <img src="https://via.placeholder.com/300x180" alt="Khóa học 1">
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
                                <button type="submit" name="favorite_btn" class="favorite-btn">
                                    <i class="fa-solid fa-heart" style="color: <?php echo $is_favorited ? 'red' : '#ccc'; ?>"></i>
                                </button>
                                (<?php echo $row['favorite_count']; ?>)
                            </form>
                        </div>
                        <div class="buttons">
                            <button class="btn btn-register" value="<?php echo $row['course_idd']; ?>" name="btn1">Đăng Ký Khóa</button>
                        </div>
                    </div>
                </form>
            </div>
        <?php } ?>
    </div>

    <?php

    if (isset($_POST['btn1'])) {
        $course_idd = $_POST['btn1'];
        $student_id = $id_user;
        $date = date('Y-m-d');
        $sqll = "SELECT * FROM `courses` WHERE id = '$course_idd'";
        $kqq = mysqli_query($kn, $sqll) or die('Lỗi kết quả trả về !!!');
        $roww = mysqli_fetch_assoc($kqq);
        $kiemtra = "SELECT * FROM `course_registrations` WHERE course_id = '$course_idd'";
        $kiemtra1 = mysqli_query($kn, $kiemtra) or die('Lỗi kết quả trả về !!!');
        if ($roww['course_type'] == 'offline' && mysqli_num_rows($kiemtra1) == 0) {
            $sqlll = "INSERT INTO `course_registrations`(`student_id`, `course_id`, `registration_date`) VALUES ('$student_id','$course_idd','$date')";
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
    }
    ?>

</body>
</html>