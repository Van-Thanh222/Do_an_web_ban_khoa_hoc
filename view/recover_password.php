<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>recover_password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>

<section class="" style="margin-top: 50px;">

  <div class="px-4 py-5 px-md-5 text-center text-lg-start" style="background-color: hsl(0, 0%, 96%)">
    <div class="container">
      <div class="row gx-lg-5 align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0">
          <h1 class="my-5 display-3 fw-bold ls-tight">
          
Best deals
<br />
            <span class="text-primary">for you </span>
          </h1>
          <p style="color: hsl(217, 10%, 50.8%)">
          Learning English opens the door to the world, bringing many opportunities for personal and professional development. Mastering this language helps learners confidently communicate, gain deep understanding and easily integrate into the international environment. From there, learners can build relationships, expand their connection network and discover many new opportunities. By practicing listening, speaking, reading, and writing skills, learning English is not only an intellectual asset but also an important step on the path to success.
          </p>
        </div>

        <div class="col-lg-6 mb-5 mb-lg-0">
          <div class="card">
            <div class="card-body py-5 px-md-5">
              <form action="" method="post" enctype="multipart/form-data">

                <div class="row">

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" name="name" id="form3Example3" class="form-control" />
                  <label class="form-label"for="form3Example3">Your Name</label>
                </div>


                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="email" name="email" id="form3Example3" class="form-control" />
                  <label class="form-label"  for="form3Example3">Your Email</label>
                </div>

                <div data-mdb-input-init class="form-outline mb-4">
                  <input type="text" name="sdt" id="form3Example4" class="form-control" />
                  <label class="form-label"  for="form3Example4">Phone Number</label>
                </div>

                <div class="form-check d-flex justify-content-center mb-4">
                
                  <label class="form-check-label" for="form2Example33">
                  Return to the <a href="http://localhost/doanwedbankhoahoc/view/login.php">login</a> page
                  </label>
                </div>
                <button type="submit" name="btn" style="width: 514px;" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">
                  Sign up
                </button>
                <div class="text-center" style="color:red;">
                    <?php
    include "../Controller/history_recover_password.php";
    if(isset($_POST['btn'])){
        $name=$_POST['name'];
        $email=$_POST['email'];
        $sdt=$_POST['sdt'];
        $result = handle_recover_password($name,$email,$sdt);
        echo "$result";
    }
?>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>
