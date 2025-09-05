<?php

$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');

$user_id = $_SESSION['id'];
$sql = "SELECT role FROM users WHERE id = '$user_id'";
$ketqua = mysqli_query($ketnoi, $sql);
$user = mysqli_fetch_assoc($ketqua);

if (isset($_POST['delete_user'])) {
    $delete_id = $_POST['user_id'];
    mysqli_query($ketnoi, "DELETE FROM course_registrations WHERE student_id = '$delete_id'");
    mysqli_query($ketnoi, "DELETE FROM courses WHERE teacher_id = '$delete_id'");
    mysqli_query($ketnoi, "DELETE FROM users WHERE id = '$delete_id'");
    echo "
    <script>
        setTimeout(function() {
alert('✅ Tài khoản đã được xóa!');
}, 100);
    </script>
";
}

if ( isset($_POST['save_user'])) {
    $user_id = $_POST['user_id'] ?? null;
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sdt = $_POST['sdt'];
    $role = $_POST['role'];
    $bio = $_POST['bio'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];
    $certificate = $_POST['certificate'];
    $origin = $_POST['origin'];
    $introductory_video = $_POST['introductory_video'];

    if ($user_id) {
        $update_sql = "UPDATE users SET name='$name', email='$email', sdt='$sdt', role='$role', bio='$bio', education='$education', experience='$experience', certificate='$certificate', origin='$origin'";
        if ($password) {
            $update_sql .= ", password='$password'";
        }
        $update_sql .= " WHERE id='$user_id'";
        mysqli_query($ketnoi, $update_sql);
    } else {
        mysqli_query($ketnoi, "INSERT INTO users (name, email, password, sdt, role, bio, education, experience, certificate, origin, introductory_video, created_at) VALUES ('$name', '$email', '$password', '$sdt', '$role', '$bio', '$education', '$experience', '$certificate', '$origin', '$introductory_video', NOW())");
    }
    echo "
    <script>
        setTimeout(function() {
alert('🎉 Tài khoản đã được lưu thành công!');
}, 100);
    </script>
";
}

$users = mysqli_query($ketnoi, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tài khoản</title>
    <style>



.container {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}


h1 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 10px;
    text-align: left;
}

th {
    background-color: #e53835;
    color: white;
}


.action-buttons {
    display: flex;
    gap: 10px;
    justify-content: center;
}

button {
    padding: 8px 12px;
    border: none;
    color: white;
    cursor: pointer;
    border-radius: 4px;
    transition: background 0.3s;
    background-color: #e53835;
}

button.edit {
    background-color: #e53835;
}

button.edit:hover {
    background-color: #6c6b6b;
}

button.delete {
    background-color: #e53835;
}

button:hover {
    background-color:#6c6b6b;
}


.form-container {
    margin-top: 20px;
    padding: 15px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
}

label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
}

input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

button.submit-btn {
    margin-top: 15px;
    width: 100%;
    background-color: #28a745;
}

button.submit-btn:hover {
    background-color: #218838;
}


@media (max-width: 768px) {
    .action-buttons {
        flex-direction: column;
        gap: 5px;
    }
}

    </style>
    
</head>
<body>
    <h1>Quản lý tài khoản</h1>
    <div id="formContainer" style="display:none;">
        <h3>Chỉnh sửa tài khoản</h3>
        <form method="POST">
            <input type="hidden" name="user_id" id="user_id">
            <label>Tên:</label>
            <input type="text" name="name" id="name" required><br>
            <label>Email:</label>
            <input type="email" name="email" id="email" required><br>
            <label>Mật khẩu (để trống nếu không đổi):</label>
            <input type="password" name="password" id="password"><br>
            <label>SĐT:</label>
            <input type="text" name="sdt" id="sdt"><br>
            <label>Vai trò:</label>
            <select name="role" id="role">
                <option value="admin">Admin</option>
                <option value="teacher">Giáo viên</option>
                <option value="student">Học viên</option>
            </select><br>
            <label>Tiểu sử:</label>
            <textarea name="bio" id="bio"></textarea><br>
            <label>Trình độ học vấn:</label>
            <input type="text" name="education" id="education"><br>
            <label>Kinh nghiệm:</label>
            <input type="text" name="experience" id="experience"><br>
            <label>Chứng chỉ:</label>
            <input type="text" name="certificate" id="certificate"><br>
            <label>Xuất xứ:</label>
            <input type="text" name="origin" id="origin"><br>
            <button type="submit" name="save_user">Lưu</button>
        </form>
    </div>

    <h2>Danh sách tài khoản</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($user = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td><?= $user['name'] ?></td>
                    <td><?= $user['email'] ?></td>
                    <td><?= $user['sdt'] ?></td>
                    <td><?= $user['role'] ?></td>
                    <td>
                        <button onclick="editUser(<?= htmlspecialchars(json_encode($user)) ?>)">Sửa</button>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <button type="submit" name="delete_user">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <script>
        function editUser(user) {
            document.getElementById("formContainer").style.display = "block";
            document.getElementById("user_id").value = user.id;
            document.getElementById("name").value = user.name;
            document.getElementById("email").value = user.email;
            document.getElementById("sdt").value = user.sdt;
            document.getElementById("role").value = user.role;
            document.getElementById("bio").value = user.bio;
            document.getElementById("education").value = user.education;
            document.getElementById("experience").value = user.experience;
            document.getElementById("certificate").value = user.certificate;
            document.getElementById("origin").value = user.origin;
        }
    </script>
</body>
</html>
