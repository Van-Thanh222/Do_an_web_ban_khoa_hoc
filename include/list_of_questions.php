<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu hỏi thường gặp</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" data-bs-no-jquery="true"></script>

    <style>
        .faq-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .faq-question {
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            width: 1000px;
        }
        .faq-answer {
            display: none;
            padding: 10px;
            background: #fff;
            border-radius: 5px;
        }
        .toggle-icon {
            font-size: 24px;
        }
        .mt-5{
            display: contents;
            
        }
        .ttt{
            width: 1000px;
    display: flex

;
    flex-direction: column;
    align-content: center;
    justify-content: center;
    margin-top: 50px;
    margin-bottom: 50pxs;
        }
        
    </style>
</head>
<body>
    <center>
<div class="ttt">
<div class="container mt-5">
    <h2>Câu hỏi thường gặp</h2>
    
    <?php 
    $faqs = [
        "1. Tôi mất gốc có học được không?" => "Học ngoại ngữ cần tập trung NGHE – NÓI chứ không phải NGHE GIẢNG, học viên cần loại bỏ thói quen nghe và ghi ghép như các môn học khác. Nếu học viên mất gốc việc chuẩn bị bài mới và vượt qua rào cản tâm lý học với giáo viên nước ngoài là vô cùng cần thiết. Giáo viên nước ngoài sẽ giúp bạn tăng cảm hứng khi đến lớn, bạn sẽ thích phương pháp “học đến đâu xài đến đấy” và cảm nhận được hiệu quả sau thời gian ngắn. Với ưu thế học tiếng Anh 1 kèm 1 với người nước ngoài, bạn đừng ngại mắc lỗi nhé! Các giáo viên sẵn sàng chỉnh sửa tất cả những lỗi sai của bạn.",
        "2. Giáo viên có bằng cấp không?" => "Modern English có quá trình sàn lọc giáo viên khắt khe. Chứng chỉ giảng dạy quốc tế và kinh nghiệm tối thiểu 2 năm là yêu cầu bắt buộc để sàn lọc hồ sơ phỏng vấn. Giáo viên sau khi đậu phỏng vấn sẽ dạy demo, nếu đậu demo sẽ được đào tạo và cam kết tuân thủ nội quy của Modern English. Ngoài ra Modern English  tổ chức đào tạo định kỳ hằng tháng để nâng cao nghiệp vụ của giáo viên, đảm bảo quyền lợi của học viên khi tham gia khóa học.

Modern English cam kết 100% giáo viên có chứng chỉ giảng dạy quốc tế và kinh nghiệm làm việc tối thiểu 2 năm.",
        "3. Quyền lợi của tôi là gì?" => "<li> – Học viên ĐƯỢC TẶNG 1 buổi học online tiếng Anh MIỄN PHÍ để đánh giá chất lượng giáo viên.</li> <li>

– Nếu bạn đăng ký, bạn sẽ được cấp 1 tài khoản để theo dõi toàn bộ khóa học, số lượng buổi học/ giáo trình/ video buổi học của chính bạn/
 những lỗi sai trong lớp cũng sẽ được thống kê và báo cáo sau mỗi buổi học.</li><li>

– Bạn sẽ nhận được tin nhắn sms nhắc vào lớp trước mỗi buổi học.</li><li>

– Đội ngũ admin theo dõi mỗi buổi học và hỗ trợ bất cứ khi nào bạn cần liên lạc.</li><li>

– Cuối tháng bạn có bài kiểm tra định kỳ, bạn nhớ ôn tập các bài đã học nhé!</li><li>

– 100% buổi học tiếng anh giao tiếp online được ghi hình, phụ huynh kiểm tra chất lượng buổi học bất kỳ lúc nào.</li><li>

– Được toàn quyền chọn giáo viên và thời gian học. Bạn cũng có thể yêu cầu thay đổi giáo viên/lịch học với bất kỳ lý do gì.</li><li>

– Được bảo lưu buổi học khi vắng có xin phép trước 2 tiếng.</li><li>

– ĐƯỢC TẶNG 1 buổi học tiếng Anh MIỄN PHÍ nếu giáo viên hủy lớp muộn hơn 2 tiếng.</li>",
        "4. Trung tâm có cam kết bằng văn bản không?" => "Modern English có làm Hợp đồng cam kết bằng văn bản dựa trên điểm test đầu vào và test định kỳ hằng tháng của học viên.",
        "5. Giáo trình học là gì?" => "Modern English đang sử dụng giáo trình chuẩn Cambridge, Oxford và 1 số giáo trình quốc tế khác. Ngoài ra học viên có thể đề xuất giáo trình, Modern English sẽ dạy theo yêu cầu của học viên."
    ];
    ?>

    <?php foreach ($faqs as $question => $answer): ?>
        <div class="faq-item">
            <div class="faq-question">
                <span><?php echo $question; ?></span>
                <span class="toggle-icon">+</span>
            </div>
            <div class="faq-answer" style="display: flex
;
    flex-direction: column;
    align-content: flex-start;
    justify-content: center;
    align-items: flex-start;"><?php echo $answer; ?></div>
        </div>
    <?php endforeach; ?>

</div>
</div>
<script>
    $(document).ready(function(){
        $(".faq-question").click(function(){
            // Đóng tất cả các câu hỏi khác
            $(".faq-answer").slideUp();
            $(".toggle-icon").text("+");

            // Kiểm tra nếu câu hỏi hiện tại đang đóng thì mở ra
            if($(this).next(".faq-answer").is(":hidden")) {
                $(this).next(".faq-answer").slideDown();
                $(this).find(".toggle-icon").text("-");
            }
        });
    });
</script>
</center>
</body>
</html>
