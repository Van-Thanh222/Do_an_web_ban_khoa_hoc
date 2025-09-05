<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khóa Học Tiếng Anh Online Cho Trẻ Em</title>
    <style>

        .wrapper {
            text-align: center;
            width: 80%;
            margin: auto;
            padding: 20px;
        }
        .grid-courses, .grid-partners, .grid-reviews {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .card-course, .card-partner, .card-review {
            width: 30%;
            text-align: center;
        }
        .card-course img, .card-partner img, .card-review img {
            width: 100%;
            border-radius: 10px;
        }
        .btn11-secondary {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ff4d4d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
        }
        .section-partners, .section-reviews {
            margin-top: 50px;
        }
        .card-review img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <h1>CHIA SẺ CỦA HỌC VIÊN</h1>
        <div class="grid-reviews">
        <?php 
            $kn = mysqli_connect('localhost','root','','quanlywebbankhoahoc') or die('loi ket noi msql');
            $sql = "select * from users JOIN comments ON users.id = comments.student_id ";
            $kq = mysqli_query($kn,$sql);
            $count =0;
            while($row = mysqli_fetch_array($kq)){
                echo"<div class='card-review'>
                <p>{$row['comment']}</p>
                <img src='../img/{$row['avatar']}' alt='Teacher Shem'>
                <p><strong>{$row['name']}</strong><br></p>
            </div>";
            
            $count++;
                if ($count == 4) { 
                break; 
            }}
        ?>
        </div>
        <a href="#" class="btn1-secondary">XEM THÊM</a>
    </div>
</body>
</html>
