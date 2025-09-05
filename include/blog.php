<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài viết nổi bật</title>
    <style>
        .container {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: auto;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #555;
        }
        .posts {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .post {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            width: 48%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .post img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .post-content {
            padding: 15px;
        }
        .post-title {
            font-family: 'Roboto', sans-serif; /* Kiểu chữ không chân */
            font-size: 16px; /* Cỡ chữ */
            font-weight: 550; /* Độ đậm trung bình */
            color: #4A4A4A; /* Màu chữ xám đậm */
            line-height: 1.4; /* Khoảng cách dòng */
        }
        .post-description {
            color: #555;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .post-meta {
            font-size: 12px;
            color: #888;
        }
        .postz{
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<div class="container">    
    <div class="title">Bài viết nổi bật</div>
        <?php 
        $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
        $sql = "SELECT blog.*, users.name FROM users JOIN blog ON users.id = blog.author_id WHERE blog.self_titled = 'noibat'";
        $kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');
        
        while ($row = mysqli_fetch_assoc($kq)){?>
        <a href="http://localhost/doanwedbankhoahoc/view/trangxemblog.php?id_blog=<?php echo $row['id']; ?>"><div class="posts">
            <div class="post">
                <img src="../img/<?php echo $row['image1'] ?>" alt="">
                <div class="post-content">
                    <div class="post-title"><?php echo $row['title'] ?></div>
                    <div class="post-description"><?php echo $row['summary']?></div>
                    <div class="post-meta"><?php echo $row['name'] ?> | <?php echo $row['created_at']?></div>
                </div>
            </div>
        </div></a>
        <?php } ?>

        <br>
        <br>
        <br>
    <div class="title">Tiếng Anh cho người đi làm</div>
        <div class="posts">
        <?php 
        $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
        $sql = "SELECT blog.*, users.name FROM users JOIN blog ON users.id = blog.author_id WHERE blog.self_titled = 'nguoidilam'";
        $kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');
        
        while ($row = mysqli_fetch_assoc($kq)){?>
             <a href="http://localhost/doanwedbankhoahoc/view/trangxemblog.php?id_blog=<?php echo $row['id']; ?>"><div class="postz">
                <img src="../img/<?php echo$row['image1'] ?>" alt="">
                <div class="post-content">
                    <div class="post-title"><?php echo $row['title'] ?></div>
                    <div class="post-meta"><?php echo $row['name'] ?> | <?php echo $row['created_at']?></div>
                </div>
            </div></a>
           <?php }?>
        </div>


        <br>
        <br>
        <br>
        <div class="title">Tiếng Anh cho con</div>
        <a class="posts">
        <?php 
        $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
        $sql = "SELECT blog.*, users.name FROM users JOIN blog ON users.id = blog.author_id WHERE blog.self_titled = 'chotreem'";
        $kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');
        
        while ($row = mysqli_fetch_assoc($kq)){?>
             <a href="http://localhost/doanwedbankhoahoc/view/trangxemblog.php?id_blog=<?php echo $row['id']; ?>"><div class="postz">
                <img src="../img/<?php echo$row['image1'] ?>" alt="">
                <div class="post-content">
                    <div class="post-title"><?php echo $row['title'] ?></div>
                    <div class="post-meta"><?php echo $row['name'] ?> | <?php echo $row['created_at']?></div>
                </div>
            </div></a>
            <?php } ?>
           
        </div>


        <br>
        <br>
        <br>
        <div class="title">Góc giáo viên</div>
        <div class="posts">
        <?php 
        $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
        $sql = "SELECT blog.*, users.name FROM users JOIN blog ON users.id = blog.author_id WHERE blog.self_titled = 'giaovien'";
        $kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');
        while ($row = mysqli_fetch_assoc($kq)){?>
             <a href="http://localhost/doanwedbankhoahoc/view/trangxemblog.php?id_blog=<?php echo $row['id']; ?>"><div class="postz">
                <img src="../img/<?php echo$row['image1']?>" alt="">
                <div class="post-content">
                    <div class="post-title"><?php echo $row['title'] ?></div>
                    <div class="post-meta"><?php echo $row['name'] ?> | <?php echo $row['created_at']?></div>
                </div>
            </div></a>
            <?php }?>
        </div>
    </div>
</body>
</html>
