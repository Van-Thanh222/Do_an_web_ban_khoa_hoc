<?php
    function handle_recover_password($name,$email,$sdt){
        $ketnoi = mysqli_connect('localhost','root','','quanlywebbankhoahoc') or die('loi ket noi !!!!');
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $ketqua = mysqli_query($ketnoi,$sql) or die('loi ket qua !!!!');
        if(mysqli_num_rows($ketqua) > 0){
            $row = mysqli_fetch_assoc($ketqua);
            if($row['name']===$name && $row['sdt'] ===$sdt){
                echo "Your account password is: {$row['password']}";
            }else{
                echo "Wrong input, please re-enter";
            }
        }else{
            echo "Wrong input, please re-enter";
        };
    }
?>