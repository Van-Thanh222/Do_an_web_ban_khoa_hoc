<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slider Gia Sư Tiếng Anh</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- OwlCarousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <style>
        /* Fix xung đột với Bootstrap */
        .owl-carousel {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .owl-carousel .owl-item {
            display: flex;
            justify-content: center;
        }

        .instructor-profile {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 15px;
            text-align: center;
            margin: 20px;
            width: 400px; /* Fix kích thước */
        }

        .instructor-profile img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .instructor-profile h5 {
            font-size: 20px;
            margin-top: 10px;
        }

        .instructor-profile p {
            font-size: 14px;
            color: #666;
        }

        .btn-schedule {
            display: block;
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 10px;
        }
        .next-btn .prev-btn{
            display: none;
        }
    </style>
</head>
<body>

<!-- Phần Slider -->
<div class="container mt-5">
    <div style="font-size: 27px; font-weight: bold;"><center> ĐỘI NGŨ GIA SƯ TIẾNG ANH ONLINE <v>1 KÈM 1 XUẤT SẮC</v></center></div>
    <div style="font-weight: bold;"><center>ĐỘI NGŨ GIA SƯ TIẾNG ANH ONLINE GIÀU KINH NGHIỆM</center></div>
    <div class="owl-carousel">
        <?php 
            $kn = mysqli_connect('localhost','root','','quanlywebbankhoahoc') or die('loi ket noi msql');
            $sql = "select * from users where role = 'teacher'";
            $kq = mysqli_query($kn,$sql);
            $count=0;
            while($row = mysqli_fetch_array($kq)){
                echo"<div class='instructor-profile'>
            <img style='width: 380px;height: 250px;' src='../img/{$row['avatar']}' alt='Teacher Shem'>
            <h5>{$row['name']}</h5>
            <p>{$row['bio']}</p>
        </div>";
            
            $count++;
                if ($count == 15) { 
                break; 
            }}
        ?>
    </div>
</div>

<!-- jQuery (Bắt buộc trước khi dùng OwlCarousel) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap JS (Tắt jQuery để tránh xung đột) -->


<!-- OwlCarousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<script>
    // Chạy OwlCarousel sau khi tất cả tài nguyên đã load
    $(document).ready(function(){
        setTimeout(function() {
            $(".owl-carousel").owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: true,
                
                responsive:{
                    0:{ items: 1 },
                    600:{ items: 2 },
                    1000:{ items: 3 }
                }
            });
        }, 500); 
    });
</script>

</body>
</html>
