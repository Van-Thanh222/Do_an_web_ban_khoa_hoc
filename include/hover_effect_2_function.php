<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khóa học tiếng Anh</title>
    <style>
        .courses {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 50px;
            margin-bottom: 50px;
        }
        .course {
            position: relative;
            width: 250px;
            height: 350px;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease-in-out;
        }
        .course img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .course:hover {
            transform: scale(1.05);
        }
        .course .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            opacity: 0;
            padding: 20px;
            transition: opacity 0.3s ease-in-out;
        }
        .course:hover .overlay {
            opacity: 1;
        }
    </style>
</head>
<body>
    <div style="font-size: 27px; font-weight: bold;"><center><v>KHOÁ HỌC</v> TIẾNG ANH GIAO TIẾP <v>ONLINE</v></center></div>
    <div style="font-size: 14px; margin-left: 50px; margin-right: 50px;"><center>Khóa học tiếng Anh giao tiếp Online tại MODERN ENGLISH tập trung vào rèn luyện phản xạ cho học viên thông qua phương pháp tương tác 2 chiều. Mục tiêu cuối cùng là giúp cho học viên giao tiếp tiếng Anh một cách tự nhiên và lưu loát. 100% gia sư tiếng Anh online quốc tế.</center></div>
    <div class="courses">
        <div class="course">
            <img src="../img/anh15.png" alt="IELTS Speaking">
            <div class="overlay">
                <h5>KHÓA IELTS SPEAKING ONLINE</h5>
                <p>Khóa học dành cho những người muốn nâng cao điểm số IELTS, học tiếng Anh giao tiếp cho người đi làm. Bạn sẽ có cơ hội rèn luyện và cải thiện kỹ năng nói một cách hiệu quả, từ đó nắm vững và tự tin với bất kỳ chủ đề nào trong kỳ thi IELTS.</p>
            </div>
        </div>
        <div class="course">
            <img src="../img/anh16.png" alt="Du lịch cấp tốc">
            <div class="overlay">
                <h5>KHÓA HỌC TIẾNG ANH GIAO TIẾP DU LỊCH CẤP TỐC</h5>
                <p>Khóa học dành cho những người yêu thích du lịch và muốn giao tiếp một cách thông thạo khi đi du lịch. Chương trình tập trung vào việc học từ vựng, cấu trúc ngữ pháp và kỹ năng giao tiếp. Bạn sẽ nhanh chóng nắm vững tiếng Anh giao tiếp, tạo ra trải nghiệm du lịch thú vị và không còn gặp khó khăn về rào cản ngôn ngữ.</p>
            </div>
        </div>
        <div class="course">
            <img src="../img/anh17.png" alt="Phát âm chuyên sâu">
            <div class="overlay">
                <h5>KHÓA HỌC PHÁT ÂM TIẾNG ANH CHUYÊN SÂU</h5>
                <p>Khóa học là cơ hội cho bạn rèn luyện và cải thiện khả năng phát âm tiếng Anh một cách chuyên sâu. Giáo viên sẽ giúp bạn xây dựng phong cách phát âm tự nhiên, tăng cường kỹ năng giao tiếp và tự tin khi sử dụng tiếng Anh trong mọi tình huống.</p>
            </div>
        </div>
        <div class="course">
            <img src="../img/anh18.png" alt="Phát âm chuyên sâu">
            <div class="overlay">
                <h5>KHÓA HỌC TIẾNG ANH GIAO TIẾP PHỎNG VẤN CẤP TỐC</h5>
                <p>
                Khóa học là sự lựa chọn hoàn hảo để bạn chuẩn bị và tự tin với các buổi phỏng vấn bằng tiếng Anh. Khóa học tiếng Anh giao tiếp cho người đi làm tập trung vào việc rèn luyện kỹ năng phỏng vấn, cung cấp chiến lược trả lời câu hỏi một cách sáng tạo và tự tin.</p>
            </div>
        </div>
    </div>
</body>
</html>
