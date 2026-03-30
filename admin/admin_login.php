<?php
include('header.php');
include('dbconnect.php');

if (isset($_POST['btn'])) {
	$username = $_POST['username'];
    $password = $_POST['password'];

    // Check against fixed credentials
    if ($username == "Admin" && $password == "Admin") {
        // Success
        // Redirect or show success message
        echo "<script>alert('Login Successful'); window.location.href='dashboard.php';</script>";
    } else {
        // Failure
        echo "<script>alert('Invalid Username or Password');</script>";
    }

}
?> 

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" href="../vendors/typicons/typicons.css">
  <link rel="stylesheet" href="../vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="../vendors/select2/select2.min.css">
  <link rel="stylesheet" href="../vendors/select2-bootstrap-theme/select2-bootstrap.min.css">
  <link rel="stylesheet" href="../css/vertical-layout-light/style.css">
  <link rel="shortcut icon" href="../images/favicon.png" />
</head>
<body style="background-image: url(../img/login-bg.jpg);background-size: 100% 600px;">
<div class="container">
	
	<div class="jumbotron" style="margin-top: 130px;width: 40%;">
<form action="admin_login" class="mt" method="post">
	<label class="text-uppercase" style="font-size: 30px;"> Admin Login</label><br>
									<label for="" class="text-uppercase text-sm">Your Username or Email</label>
									<input type="text" placeholder="Username" name="username" class="form-control mb">
									<br>
									<label for="" class="text-uppercase text-sm">Password</label>
									<input type="password" placeholder="Password" name="password" class="form-control mb">
									
<br>
									<button type="submit" name="btn" class="btn btn-primary">Login</button>
									
								</form>
	</div>
</div>

</body>
</html>