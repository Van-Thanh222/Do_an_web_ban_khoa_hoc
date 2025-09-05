<?php
$conn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());

$author_id = $_SESSION['id']; // Lấy ID người dùng từ session

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $summary = $_POST['summary'];
    $content = $_POST['content'];
    $created_at = date('Y-m-d');
    $self_titled = $_POST['self_titled'];
    // Xử lý hình ảnh
    $image1 = $image2 = $image3 = "";

    foreach ($_FILES as $key => $file) {
        if ($file['error'] == 0) {
            $file_name =$file['name'];
            move_uploaded_file($file['tmp_name'], '../img/'.$file_name);
            if ($key == "image1") $image1 = $file_name;
            if ($key == "image2") $image2 = $file_name;
        }
    }

    // Thêm vào database
    $sqll = "INSERT INTO blog (title, summary, content,self_titled, author_id, image1, image2, created_at) 
                            VALUES ('$title', '$summary', '$content','$self_titled', '$author_id', '$image1', '$image2', '$created_at')";
    if (mysqli_query($conn, $sqll)) {
        echo "<script>alert('Đăng bài thành công!');</script>";
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tạo bài blog</title>
    <style>

.container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 400px;
    display: flex;
    justify-content: center;
    align-items: center;
}

h2 {
    text-align: center;
    color: #333;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 10px;
    font-weight: bold;
}

input[type="text"],
textarea,
select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

input[type="file"] {
    margin-top: 5px;
}

button {
    background-color: #e53835;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 15px;
}

button:hover {
    background-color:rgb(62, 55, 55);
}

    </style>
</head>
<body>

    <h2>Viết bài blog mới</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="title">Tiêu đề:</label>
        <input type="text" name="title" required><br>

        <label for="summary">Tóm tắt:</label>
        <textarea name="summary" required></textarea><br>
        <label for="content">Nội Dung:</label>
        <textarea name="content" required></textarea><br>
        <label for="self_titled">Loại Bài Viết:</label>
        <select name="self_titled" required>
            <option value="giaovien">Giáo viên</option>
            <option value="chotreem">Cho trẻ em</option>
            <option value="nguoidilam">Người đi làm</option>
            <option value="noibat">Nổi bật</option>
        </select><br>
        <label for="image1">Ảnh 1:</label>
        <input type="file" name="image1"><br>

        <label for="image2">Ảnh 2:</label>
        <input type="file" name="image2"><br>

        <button type="submit">Đăng bài</button>
    </form>
</body>
</html>
