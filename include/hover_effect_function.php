<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lộ Trình Học Tập</title>
    <link rel="stylesheet" href="../css/hamchi.css">
    <style>
        .container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .step {
            width: 250px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .step h2 {
            font-size: 24px;
            color: #fff;
            background: red;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 10px;
        }
        .step p {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        .step .hidden-content {
            display: none;
            font-size: 14px;
            color: #fff;
            background: red;
            padding: 10px;
            border-radius: 10px;
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 10;
        }
        .step:hover {
            background: red;
            color: white;
        }
        .step:hover .hidden-content {
            display: block;
        }
        .step:hover img {
            display: none;
        }
        .step:hover p {
            color: white;
        }
        .anhanh1 {
            width: 200px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        v{
            color: #ef3738;
        }
    </style>
</head>
<body>
    <div style="font-size: 28px; font-weight: bold;"><center> LỘ TRÌNH HỌC TẬP <v>RIÊNG BIỆT</v> PHÙ HỢP NHẤT CHO <v>TỪNG HỌC VIÊN</v></center></div>
    <div class="container">
        <div class="step">
            <h2>1</h2>
            <p>Đăng ký học thử khóa học tiếng Anh giao tiếp Online</p>
            <img class="anhanh1" src="../img/anh11.png" alt="">
            <div class="hidden-content">
               
                Modern English sẽ tạo cơ hội để bạn có thể đăng ký học thử mà chưa cần đóng học phí. Đăng ký ngay để trải nghiệm khóa học miễn phí này nhé!
            </div>
        </div>

        <div class="step">
            <h2>2</h2>
            <p>Kiểm tra khảo sát đầu vào để có lộ trình phù hợp</p>
            <img class="anhanh1" src="../img/anh12.png" alt="">
            <div class="hidden-content">
              
                <ul>
                    <li>Biết mình đang ở cấp độ nào.</li>
                    <li>Tư vấn lộ trình phù hợp với cấp độ.</li>
                    <li>Hiểu được mục tiêu để chọn khóa học phù hợp.</li>
                </ul>
            </div>
        </div>

        <div class="step">
            <h2>3</h2>
            <p>Bắt đầu khóa học tiếng Anh Online 1 kèm 1</p>
            <img class="anhanh1" src="../img/anh9.png" alt="">
            <div class="hidden-content">
                Học viên có thể tự tin sử dụng tiếng Anh thông qua những giờ trò chuyện thực tế với giáo viên bản xứ.
            </div>
        </div>

        <div class="step">
            <h2>4</h2>
            <p>Tùy chỉnh kế hoạch và thời gian học tập linh hoạt</p>
            <img class="anhanh1" src="../img/anh8.png" alt="">
            <div class="hidden-content">
                <ul>
                    <li>Chọn lịch học từ 6am – 11pm.</li>
                    <li>Tiết học bù cho học viên nghỉ phép.</li>
                    <li>Học 1 kèm 1 trên Zoom, Skype, Google Meet.</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
