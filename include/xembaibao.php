<?php

$conn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());

// Lấy ID từ URL
$blog_id = isset($_GET['id_blog']) ? $_GET['id_blog'] : 0;

// Truy vấn bài blog
$sql = "SELECT b.*, u.name AS author_name 
        FROM blog b 
        JOIN users u ON b.author_id = u.id 
        WHERE b.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $blog_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $blog = $result->fetch_assoc();
} else {
    die("Bài blog không tồn tại.");
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($blog['title']); ?></title>
    <style>

.container {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 600px;
    margin-top: 50px;
    margin-left: 450px;
    justify-content: center;
    align-items: center;
    font-family: Arial, sans-serif;

}

h2, h1 {
    text-align: center;
    color: #333;
}

p {
    line-height: 1.6;
    color: #555;
}

.blog-content {
    margin-top: 20px;
}

.blog-images {
    margin-top: 20px;
    justify-content: center;
    gap: 10px;
}

.blog-images img {
    width: 550px;
    height: auto;
    margin-top: 30px;
    border-radius: 5px;
}
    </style>
</head>
<body>

    <div class="container">
        
        <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
        <p><strong>Tác giả:</strong> <?php echo htmlspecialchars($blog['author_name']); ?></p>
        <p><em><?php echo nl2br(htmlspecialchars($blog['summary'])); ?></em></p>


        <?php if (!empty($blog['image1']) || !empty($blog['image2']) || !empty($blog['image3'])): ?>
        <div class="blog-images">
            <?php if (!empty($blog['image1'])): ?>
                <img src="../img/<?php echo$blog['image1']; ?>" alt="Image 1">
            <?php endif; ?><br>

        </div>
        <?php endif; ?>
        
        <div class="blog-content">
            <p><?php echo nl2br($blog['content']); ?></p>
        </div>
        <div class="blog-images">
        <?php if (!empty($blog['image2'])): ?>
                <img src="../img/<?php echo$blog['image2']; ?>" alt="Image 3">
            <?php endif; ?>
            </div>
        <small><?php echo date("d/m/Y", strtotime($blog['created_at'])); ?></small>
    </div>

</body>
</html>
