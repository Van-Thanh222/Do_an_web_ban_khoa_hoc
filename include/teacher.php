<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi Tiết Khóa Học</title>
    <style>
        .course-container {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .teacher-card {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .teacher-image {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-right: 15px;
        }
        .teacher-info {
            flex: 1;
        }
        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #e53835;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
        }
        .btn:hover {
            background: gray;
        }
        .tabs {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }
        .tab {
            cursor: pointer;
            padding-bottom: 5px;
            border-bottom: 2px solid transparent;
        }
        .tab.active {
            border-bottom: 2px solid red;
            font-weight: bold;
        }
        .tab-content {
            display: none;
            margin-top: 15px;
        }
        .tab-content.active {
            display: block;
        }
        .video-thumbnail {
            width: 100%;
            max-width: 300px;
            cursor: pointer;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>

<?php 
// $id_studen = $_SESSION['id']?$_SESSION['id']:'';
$kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối !!!');
$sql = "SELECT * FROM users WHERE role = 'teacher'";
$kq = mysqli_query($kn, $sql) or die('Lỗi kết quả trả về !!!');
$count = 0;
$conn = isset($_GET['limit']) ? $_GET['limit'] : 4; 
while ($row = mysqli_fetch_assoc($kq)) { ?>
    <div class='course-container'>
        <div class='teacher-card'>
            <img src='../img/<?php echo $row['avatar']; ?>' alt='Teacher' class='teacher-image'>
            <div class='teacher-info'>
                <h3><?php echo $row['name']; ?></h3>
                <p><?php echo $row['origin']; ?></p>
            </div>
            <p><?php echo $row['bio']; ?></p>
        </div>

        <div class='tabs'>
            <div class='tab active' onclick="showTab('video-<?php echo $row['id']; ?>')">Trình Độ Học Vấn</div>
            <div class='tab' onclick="showTab('certificate-<?php echo $row['id']; ?>')">Chứng Chỉ</div>
            <div class='tab' onclick="showTab('sample-<?php echo $row['id']; ?>')">Kinh Nghiệm</div>
        </div>

        <div id='video-<?php echo $row['id']; ?>' class='tab-content active'>
            <P><?php echo $row['education_level']; ?></P>
        </div>
        <div id='certificate-<?php echo $row['id']; ?>' class='tab-content'>
            <p><?php echo $row['certificate']; ?></p>
        </div>
        <div id='sample-<?php echo $row['id']; ?>' class='tab-content'>
            <p><?php echo $row['experience']; ?></p>
        </div>
        
    </div>
 
<?php    $count++;
            if ($count == $conn) { 
                break; }} ?>
<?php if (mysqli_num_rows($kq) > $conn) { ?>
    <Center> <div class="load-more">
        <a href="?limit=<?php echo $conn + 4; ?>" class="btn">Xem thêm giáo viên</a>
    </div></Center>
<?php } ?>
<?php if (mysqli_num_rows($kq) <= $conn && $conn > 4) { ?>
    <Center> <div class="load-more">
        <a href="?limit=<?php echo $conn - 4; ?>" class="btn">Ẩn bớt giáo viên</a>
    </div></Center>
<?php } ?>

<script>
    function showTab(tabId) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
        
        document.getElementById(tabId).classList.add('active');
        document.querySelector(`[onclick="showTab('${tabId}')"]`).classList.add('active');
    }
</script>

</body>
</html>
