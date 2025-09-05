

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Giáo Viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
.container {
    font-family: Arial, sans-serif;
    max-width: 600px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    margin-top: 50px;
}

h2 {
    text-align: center;
    color: #333;
}

.form-label {
    font-weight: bold;
}

.form-control {
    border-radius: 5px;
    border: 1px solid #ced4da;
    padding: 10px;
}

.form-control:focus {
    border-color:  #e53835;
    box-shadow: 0px 0px 5px  #e53835;
}

button {
    width: 100%;
    padding: 10px;
    font-size: 16px;
    font-weight: bold;
    background:  #e53835;
    border: none;
    border-radius: 5px;
    color: white;
    transition: 0.3s;
}

button:hover {
    background:rgb(80, 75, 75);
    cursor: pointer;
}

    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Thêm Giáo Viên</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Ảnh đại diện</label>
                <input type="file" name="avatar" class="form-control" accept="image/*">
            </div>
            <div class="mb-3">
                <label class="form-label">Số điện thoại</label>
                <input type="text" name="sdt" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Tiểu sử</label>
                <textarea name="bio" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Trình độ học vấn</label>
                <input type="text" name="education_level" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Kinh nghiệm</label>
                <input type="text" name="experience" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Chứng chỉ</label>
                <input type="text" name="certificate" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Quốc tịch</label>
                <input type="text" name="origin" class="form-control">
            </div>
            <button type="submit" class=" btn-primary">Thêm Giáo Viên</button>
        </form>
        <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name =  $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $avatar = $_FILES['avatar'];
    $ava = $avatar['name'];
    $sdt =  $_POST['sdt'];
    $bio = $_POST['bio'];
    $education_level =$_POST['education_level'];
    $experience = $_POST['experience'];
    $certificate =  $_POST['certificate'];
    $origin =  $_POST['origin'];
    $role = 'teacher';
    $created_at = date('Y-m-d');

    $ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc');
    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($ketnoi, $check_email);
    
    if (mysqli_num_rows($result) > 0) {
        echo 'Email đã tồn tại!';
    } else {
        $sql = "INSERT INTO users (name, email, password, avatar, sdt, role, bio, education_level, experience, certificate, origin, created_at) 
                VALUES ('$name', '$email', '$password', '$ava', '$sdt', '$role', '$bio', '$education_level', '$experience', '$certificate', '$origin','$created_at')";
                move_uploaded_file($avatar['tmp_name'],'../img/'.$avatar['name']);
        if (mysqli_query($ketnoi, $sql)) {
            echo 'Thêm giáo viên thành công!';
        } else {
            echo 'Lỗi: ' . mysqli_error($ketnoi);
        }
    }
}

?>
    </div>
</body>
</html>
