<?php
    session_start();
function handleLogin($email, $password) {
    $ketnoi = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc') or die('Lỗi kết nối: ' . mysqli_connect_error());
    
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $ketqua = mysqli_query($ketnoi, $sql) or die('Lỗi truy vấn: ' . mysqli_error($ketnoi));
    
    if (mysqli_num_rows($ketqua) > 0) {
        $row = mysqli_fetch_assoc($ketqua);
        if ($row['password'] === $password) {
            echo "Login Successfully";
            $_SESSION['id']=$row['id'];
           
            header('Location: http://localhost/doanwedbankhoahoc/view/home.php');
          
        } else {

            echo "
Wrong password. Please check again.<br>";
            echo "<a href='http://localhost/doanwedbankhoahoc/view/recover_password.php'>
Recover password</a>";
        }
    } else {

        echo "
Username does not exist. Please check again.";
    }
    

}
?>
