<?php 
session_start();

// Xử lý đăng xuất
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: home.php"); // Chuyển hướng về trang chính sau khi đăng xuất
    exit();
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Title</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container-fluid">
            <div class="navb-logo">
                <img src="../img/anhlogo.png" alt="logo">
            </div>
            <div class="navb-item">
                <div class="item"><a class="j1" href="home.php">Trang Chủ</a></div>
                <div class="item"><a class="j1" href="tranggiaovien.php">Giáo Viên</a></div>
                <div class="item"><a class="j1" href="trangkhoahoc.php">Khóa Học</a></div>
                <div class="item"><a class="j1" href="trangnhanxet.php">Nhận Xét</a></div>
                <div class="item"><a href="blog.php">Blog</a></div>
                <div class="item"><a href="http://localhost/doanwedbankhoahoc/view/faq.php">FAQ</a></div>

                <!-- Kiểm tra trạng thái đăng nhập -->
                <div class="item-1">
                    <?php if (isset($_SESSION['id'])): ?>
                        <?php
                        // Kết nối cơ sở dữ liệu và truy vấn người dùng
                        $id = $_SESSION['id'];
                        $ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());
                        $sql = "SELECT * FROM users WHERE id = '$id'";
                        $result = mysqli_query($ketnoi, $sql);
                        $row = mysqli_fetch_assoc($result);
                        ?>
                        <div class="dropdown dropdown11">
                            <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                               Hello:<?php echo $row['name']; ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                <?php if ($row['role'] == 'admin'): ?>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/dangkykhoahoc.php">Quản Lý Thêm Khoá Học</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/suaxoakhoahoc.php">Quản Lý Sửa Xóa Khoá Học</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/quanglyteacher.php">Quản lý Giáo Viên</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangtaobaibao.php">Quản lý Tạo Bài Báo</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/quanglytaikhoang.php">Quản lý USERS</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangsxoablog.php">Quản lý Sửa Xóa Blog</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangqlbinhluan.php">Quản lý Comments</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangqldkkhoahoc.php">Quản lý Khóa Học Đã Đăng Ký</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/tranggiiokhoahoc.php">Khóa Học Đã Đăng Ký</a></li>
                                <?php elseif ($row['role'] == 'teacher'): ?>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/suaxoakhoahoc.php">Quản Lý Sửa Xóa Khoá Học</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/dangkykhoahoc.php">Quản lý khóa học</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangqldkkhoahoc.php">Quản lý Khóa Học Đã Đăng Ký</a></li>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/tranggiiokhoahoc.php">Khóa Học Đã Đăng Ký</a></li>
                                <?php elseif ($row['role'] == 'student'): ?>
                                    <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/tranggiiokhoahoc.php">Khóa học của tôi</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="http://localhost/doanwedbankhoahoc/view/trangcanhan.php">Trang cá nhân</a></li>
                                <li><a class="dropdown-item" href="?logout=true"><i class="fa-solid fa-right-to-bracket"></i>Đăng Xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <button class="button-11">
                        <a class="j1-1" href="login.php">Đăng Nhập</a></button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Button trigger modal -->
            <div class="mobile-toggler d-lg-none">
                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <i style="color:black;" class="fa-solid fa-bars"></i>
                </a>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <img src="../img/anhlogo.png" alt="logo">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-line"><a href="#"><i class="fa-solid fa-house"></i> Trang Chủ</a></div>
                            <div class="modal-line"><a href="tranggiaovien.php"><i class="fa-solid fa-user"></i> Giáo Viên</a></div>
                            <div class="modal-line"><a href="#"><i class="fa-solid fa-book"></i> Khóa Học</a></div>
                            <div class="modal-line"><a href="#"><i class="fa-solid fa-square-envelope"></i> Nhận Xét</a></div>
                            <div class="modal-line"><a href="#"><i class="fa-solid fa-table-list"></i> Blog</a></div>
                            <div class="modal-line"><a href="#"><i class="fa-solid fa-question"></i> FAQ</a></div>
                            <div class="modal-line">
                                <?php if (isset($_SESSION['id'])): ?>
                                    <div class="dropdown">
                                        <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fa-solid fa-gear"></i> Tài Khoản
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                            <?php if ($row['role'] == 'admin'): ?>
                                                <li><a class="dropdown-item" href="#">Quản lý hệ thống</a></li>
                                                <li><a class="dropdown-item" href="#">Quản lý hệ thống</a></li>
                                                <li><a class="dropdown-item" href="#">Quản lý hệ thống</a></li>
                                                <li><a class="dropdown-item" href="#">Quản lý hệ thống</a></li>
                                            <?php elseif ($row['role'] == 'teacher'): ?>
                                                <li><a class="dropdown-item" href="#">Quản lý khóa học</a></li>
                                            <?php elseif ($row['role'] == 'student'): ?>
                                                <li><a class="dropdown-item" href="#">Khóa học của tôi</a></li>
                                            <?php endif; ?>
                                            <li><a class="dropdown-item" href="profile.php">Trang cá nhân</a></li>
                                            <li><a class="dropdown-item" href="?logout=true"><i class="fa-solid fa-right-to-bracket"></i>Đăng Xuất</a></li>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <button class="button-11">
                                    <a href="login.php"><i class="fa-solid fa-gear"></i> Đăng Nhập</a></button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="modal-footer"></div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Bootstrap Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>