<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="baikt1.css">
    
</head>
<body>
    <style>
        #map {
            width: 200px;
            height: auto; /* Có thể điều chỉnh kích thước theo nhu cầu */
            border: 0;
        }
        footer {
            margin-top: 50px;
    display: flex;
    justify-content: center;
    flex-direction: column;
    background: #f5f5f5;
    padding: 20px;
    font-family: Arial, sans-serif;
    font-size: 14px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    margin: auto;
}

.footer-logo, .footer-menu, .footer-contact, .footer-map {
    flex: 1;
    padding: 10px;
}

.footer-logo h2 {
    font-size: 20px;
    font-weight: bold;
}

.footer-logo .red {
    color: red;
}

.footer-menu h3, .footer-contact h3, .footer-map h3 {
    font-size: 16px;
    font-weight: bold;
}

.footer-menu ul {
    list-style: none;
    padding: 0;
}

.footer-menu ul li {
    margin: 5px 0;
}

.footer-menu ul li a {
    text-decoration: none;
    color: black;
    transition: color 0.3s ease;
}
.footer-menu ul li a:hover {
    color: rgb(235, 90, 18);
}
.footer-map iframe {
    width: 100%;
    height: 150px;
    border-radius: 5px;
}

.copyright {
    text-align: center;
    margin-top: 10px;
    font-size: 12px;
    color: gray;
}
    </style>

<footer>
    <div class="footer-container">
    <div class="footer-logo">
    <img src="../img/anhlogo.png" alt="Modern English Logo" class="logo"> 
    <p>Modern English với giáo trình chuẩn quốc tế được biên soạn bởi các giáo viên bản xứ. Đăng ký miễn phí tại <strong>0977822701</strong></p>
    </div>

        <div class="footer-menu">
            <h3>MENU</h3>
            <ul>
                <li><a href="#">Trang chủ</a></li>
                <li><a href="#">Chia sẻ kiến thức</a></li>
                <li><a href="#">Danh sách giáo viên</a></li>
                <li><a href="#">Nhận xét của học viên</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Liên hệ</a></li>
            </ul>
        </div>
        <div class="footer-contact">
            <h3>LIÊN HỆ</h3>
            <p>📧 <a href="mailto:hr@modernenglish.vn">hr@modernenglish.vn</a></p>
            <p>📞 0977822701 - 0932196302</p>
            <p>📍 Chung Cư Topaz Home 102 Phan Văn Hớn</p>
            <p>📍 2324 Quốc lộ 1A, Xuân Tâm, Xuân Lộc, Đồng Nai</p>
        </div>
        <div class="footer-map">
            <h3>BẢN ĐỒ</h3>
  
    </style>
    <iframe 
        id="map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3834.1214070741835!2d108.24093447490387!3d16.059188484618833!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3142177ed575157d%3A0xa54585cda5d67ac7!2zOTkgVMO0IEhp4bq_biBUaMOgbmgsIFBoxrDhu5tjIE3hu7ksIFPGoW4gVHLDoCwgxJDDoCBO4bq1bmcgNTUwMDAwLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1740057950704!5m2!1svi!2s"
        allowfullscreen="" 
        loading="lazy">
    </iframe>

        </div>
    </div>
    <p class="copyright">&copy; 2025 Modern English</p>
</footer>

</body>
</html>