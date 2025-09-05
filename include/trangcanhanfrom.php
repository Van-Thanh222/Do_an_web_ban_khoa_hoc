<?php

$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());

$user_id = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$ketqua = mysqli_query($ketnoi, $sql);
$user = mysqli_fetch_assoc($ketqua);

if (!$user) {
    die('Không tìm thấy thông tin tài khoản!');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $sdt = $_POST['sdt'];
    $password = $_POST['password'];


    if (!empty($password)) {
        $password = password_hash($password, PASSWORD_DEFAULT);
        $sql_update = "UPDATE users SET name='$name', email='$email', sdt='$sdt', password='$password' WHERE id='$user_id'";
    } else {
        $sql_update = "UPDATE users SET name='$name', email='$email', sdt='$sdt' WHERE id='$user_id'";
    }

    if (mysqli_query($ketnoi, $sql_update)) {
        echo "<script>alert('Cập nhật thành công!'); window.location='http://localhost/doanwedbankhoahoc/view/trangcanhan.php';</script>";
    } else {
        echo "Lỗi cập nhật: " . mysqli_error($ketnoi);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang cá nhân</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function toggleEditForm() {
            var form = document.getElementById("edit-form");
            if (form.style.display === "none") {
                form.style.display = "block";
            } else {
                form.style.display = "none";
            }
        }
    </script>
    <style>
        .profile-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    width: 500px;
    text-align: center;
    margin-top: 50px;   
    margin-left: 530px;
    

}

.avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #e53835;
}

.profile-info p {
    background: #f9f9f9;
    padding: 10px;
    border-radius: 6px;
    margin: 5px 0;
    font-size: 16px;
    text-align: center;
}

h1 {
    color: #333;
    font-size: 20px;
    margin-bottom: 10px;
}

.edit-btn, .save-btn {
    display: inline-block;
    padding: 10px 15px;
    background-color: #e53835;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 10px;
    border: none;
    cursor: pointer;
    font-size: 16px;
}

.edit-btn:hover, .save-btn:hover {
    background-color:#6c6b6b;
}


#edit-form {
    margin-top: 15px;
    text-align: left;
    display: none;
    animation: fadeIn 0.3s ease-in-out;
}


#edit-form input {
    width: 100%;
    padding: 8px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}


@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
@media (max-width: 1000px) {
    .profile-container {
    margin-left: 180px;}
}

    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Thông tin cá nhân</h1>
        <div class="profile-info">
            <img src="../img/<?= $user['avatar'] ?: 'default-avatar.png' ?>" alt="Avatar" class="avatar">
            <p><strong>Họ và tên:</strong> <?= $user['name'] ?></p>
            <p><strong>Email:</strong> <?= $user['email'] ?></p>
            <p><strong>Số điện thoại:</strong> <?= $user['sdt'] ?></p>

            <button class="edit-btn" onclick="toggleEditForm()">Chỉnh sửa</button>

            <form method="POST" id="edit-form" style="display: none;">
                <label>Họ và tên:</label>
                <input type="text" name="name" value="<?= $user['name'] ?>" required>

                <label>Email:</label>
                <input type="email" name="email" value="<?= $user['email'] ?>" required>

                <label>Số điện thoại:</label>
                <input type="text" name="sdt" value="<?= $user['sdt'] ?>">

                <label>Mật khẩu mới (để trống nếu không đổi):</label>
                <input type="password" name="password" placeholder="Nhập mật khẩu mới">

                <button type="submit" class="save-btn">Lưu thay đổi</button>
            </form>
        </div>
    </div>
</body>
</html>
