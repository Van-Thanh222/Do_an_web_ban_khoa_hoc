<?php
$ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
$user_id = $_SESSION['id'];

$sql = "SELECT role FROM users WHERE id = '$user_id'";
$ketqua = mysqli_query($ketnoi, $sql);
$row = mysqli_fetch_assoc($ketqua);
$role = $row['role'];

if ($role !== 'admin') {
    die("Bạn không có quyền truy cập!");
}

if (isset($_POST['delete_blog'])) {
    $blog_id = $_POST['blog_id'];
    mysqli_query($ketnoi, "DELETE FROM blog WHERE id = '$blog_id'");
    echo "✅ Blog đã được xóa!";
}

if ( isset($_POST['save_blog'])) {
    $blog_id = $_POST['blog_id'] ?? null;
    $title = $_POST['title'];
    $summary = $_POST['summary'];
    $content = $_POST['content'];
    $self_titled = $_POST['self_titled'];
    $author_id = $_POST['author_id'];
    $image1 = $_POST['image1'];
    $image2 = $_POST['image2'];

    if ($blog_id) {
        mysqli_query($ketnoi, "UPDATE blog SET title='$title', summary='$summary', content='$content', self_titled='$self_titled', author_id='$author_id', image1='$image1', image2='$image2' WHERE id='$blog_id'");
    } else {
        mysqli_query($ketnoi, "INSERT INTO blog (title, summary, content, self_titled, author_id, image1, image2) VALUES ('$title', '$summary', '$content', '$self_titled', '$author_id', '$image1', '$image2')");
    }
    echo "🎉 Blog đã được lưu thành công!";
}

$blogs = mysqli_query($ketnoi, "SELECT b.*, u.name as author_name FROM blog b JOIN users u ON b.author_id = u.id");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Blog</title>
    <script>
        function editBlog(blog) {
            document.getElementById("blogForm").style.display = "block";
            document.getElementById("blog_id").value = blog.id;
            document.getElementById("title").value = blog.title;
            document.getElementById("summary").value = blog.summary;
            document.getElementById("content").value = blog.content;
            document.getElementById("self_titled").value = blog.self_titled;
            document.getElementById("author_id").value = blog.author_id;
            document.getElementById("image1").value = blog.image1;
            document.getElementById("image2").value = blog.image2;
        }
    </script>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #e53835;
            color: white;
        }
        button {
            background-color: #e53835;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            margin-right: 5px;
        }
        button:hover {
            background-color: #6c6b6b;
        }
        #formContainer {
            display: none;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div id="blogForm" style="display:none;">
        <h3>Chỉnh sửa Blog</h3>
        <form method="POST">
            <input type="hidden" name="blog_id" id="blog_id">
            <label>Tiêu đề:</label>
            <input type="text" name="title" id="title" required><br>
            <label>Tóm tắt:</label>
            <textarea name="summary" id="summary" required></textarea><br>
            <label>Nội dung:</label>
            <textarea name="content" id="content" required></textarea><br>
            <label>Tựa đề riêng:</label>
            <input type="text" name="self_titled" id="self_titled"><br>
            <label>Tác giả:</label>
            <input type="text" name="author_id" id="author_id" required><br>
            <label>Ảnh 1:</label>
            <input type="text" name="image1" id="image1"><br>
            <label>Ảnh 2:</label>
            <input type="text" name="image2" id="image2"><br>
            <button type="submit" name="save_blog">Lưu</button>
        </form>
    </div>

    <h2>Danh sách Blog</h2>
    <table>
        <thead>
            <tr>
                <th>Tiêu đề</th>
                <th>Tác giả</th>
                <th>Tóm tắt</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($blog = mysqli_fetch_assoc($blogs)) { ?>
                <tr>
                    <td><?= $blog['title'] ?></td>
                    <td><?= $blog['author_name'] ?></td>
                    <td><?= $blog['summary'] ?></td>
                    <td>
                        <button onclick="editBlog(<?= htmlspecialchars(json_encode($blog)) ?>)">Sửa</button>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="blog_id" value="<?= $blog['id'] ?>">
                            <button type="submit" name="delete_blog">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
