<?php

function handle_register($name, $email, $password, $avatar, $sdt) {

    $ktr =0;
    $kn = mysqli_connect('localhost', 'root', '', 'quanlywebbankhoahoc');
    if (!$kn) {
        return "Database connection error: " . mysqli_connect_error();
    }

    $check_email = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($kn, $check_email);
    if (mysqli_num_rows($result) > 0) {   
        $ktr++;
        return "Email already exists. Please use a different email.";
    }

    if (!preg_match('/^[0-9]{10}$/', $sdt)) {
        $ktr++;
        return "Invalid phone number. Please enter a 10-11 digit number.";
    }

    if (strlen($password) < 6) {
        return "Password must be at least 6 characters long.";
    }

    $date = date('Y-m-d');
    $avatar_filename = basename($avatar['name']);
    if (!move_uploaded_file($avatar['tmp_name'], '../img/'.$avatar['name'])) {
        $ktr++;
        return "Failed to upload avatar.";
    }

    $sql = "INSERT INTO users (name, email, password, avatar, sdt, role, created_at) 
            VALUES ('$name', '$email', '$password', '$avatar_filename', '$sdt', 'student', '$date')";

    if (mysqli_query($kn, $sql) &&  $ktr ==0) {
        
        return "Registered successfully!";
    } else {
        
        return "Error: " . mysqli_error($kn);
    }
}

?>
