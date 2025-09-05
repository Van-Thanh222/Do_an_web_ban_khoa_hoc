<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<section class="vh-100" style="background-color: rgb(219, 219, 219);">
  <div class="container h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">
                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 mt-4">Sign up</p>

                <form class="mx-1 mx-md-4" action="" method="post" enctype="multipart/form-data">
                  <div class="mb-4">
                    <label class="form-label" for="name">Your Name</label>
                    <input type="text" id="name" name="name" class="form-control" required />
                  </div>

                  <div class="mb-4">
                    <label class="form-label" for="email">Your Email</label>
                    <input type="email" name="email" id="email" class="form-control" required />
                  </div>

                  <div class="mb-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required />
                  </div>

                  <div class="mb-4">
                    <label class="form-label" for="avatar">Avatar (PNG only)</label>
                    <input type="file" name="avatar" id="avatar" class="form-control" required />
                  </div>

                  <div class="mb-4">
                    <label class="form-label" for="sdt">Phone Number</label>
                    <input type="" name="sdt" id="sdt" class="form-control" required />
                  </div>

                  <div class="form-check d-flex justify-content-center mb-5">
                    <label class="form-check-label">Already have an account? 
                        <a href="login.php">Login</a>
                    </label>
                  </div>

                  <div class="d-flex justify-content-center">
                    <button type="submit" name="btn" class="btn btn-primary btn-lg">Register</button>
                  </div>
                </form>
                <center >
                <?php
            include '../Controller/history_register.php'; 
                if (isset($_POST['btn'])) {
                    $name=$_POST['name'];
                    $email=$_POST['email'];
                    $password=$_POST['password'];
                    $avatar=$_FILES['avatar'];
                    $sdt=$_POST['sdt'];
                    $messag = handle_register($name,$email,$password,$avatar,$sdt); // Gọi hàm xử lý đăng nhập
                    echo htmlspecialchars($messag);
                  }
                ?></center>
              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">
                <img src="../img/web_avatar_1.jpeg" class="img-fluid" alt="Sample image">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</body>
</html>
