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
<div style="font-size: 27px; font-weight: bold;"><center><v>KHOÁ HỌC</v> TIẾNG ANH <v>CÁ NHÂN HÓA</v> CHƯƠNC TRÌNH HỌC</center></div>
<div style="font-size: 14px; margin-left: 50px; margin-right: 50px;"><center>Khóa học tiếng Anh cá nhân hóa chương trình học sẽ tập trung vào từ vựng và ngữ pháp liên quan đến chủ đề cụ thể mà học viên mong muốn, giúp người học nhanh chóng đạt được mục tiêu học tập một cách hiệu quả</center></div>
    <div class="courses">
        <div class="course">
            <img src="../img/anh19.png" alt="IELTS Speaking">
            <div class="overlay">
                <h5>KHÓA IELTS SPEAKING ONLINE</h5>
                <p>Khoá học giúp phát triển kiến thức và kỹ năng giao tiếp hiệu quả trong môi trường kinh doanh quốc tế. Chương trình tập trung vào từ vựng, ngữ pháp, kỹ năng tiếng Anh giao tiếp cho người đi làm doanh nghiệp và am hiểu văn hóa kinh doanh quốc tế.</p>
            </div>
        </div>
        <div class="course">
            <img src="../img/anh20.png" alt="Du lịch cấp tốc">
            <div class="overlay">
                <h5>KHÓA HỌC TIẾNG ANH GIAO TIẾP DU LỊCH CẤP TỐC</h5>
                <p>Khóa học tập trung vào việc học từ vựng và kỹ năng giao tiếp cần thiết để thích nghi và giao tiếp hiệu quả với người bản xứ. Với sự hỗ trợ tận tâm từ giáo viên giàu kinh nghiệm và phương pháp học hiện đại, bạn sẽ nhanh chóng nắm vững tiếng Anh và tự tin hòa nhập vào cộng đồng mới.</p>
            </div>
        </div>
        <div class="course">
            <img src="../img/anh21.png" alt="Phát âm chuyên sâu">
            <div class="overlay">
                <h5>KHÓA HỌC PHÁT ÂM TIẾNG ANH CHUYÊN SÂU</h5>
                <p>Khóa học dành cho những người muốn nâng cao điểm số IELTS, học tiếng Anh giao tiếp cho người đi làm. Bạn sẽ có cơ hội rèn luyện và cải thiện kỹ năng nói một cách hiệu quả, từ đó nắm vững và tự tin với bất kỳ chủ đề nào trong kỳ thi IELTS.</p>
            </div>
        </div>
        </div>
    </div>
</body>
</html>
