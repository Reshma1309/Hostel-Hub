<?php
include('android_header.php');
include('../database/dbconnect.php');


if (isset($_POST['btnsave'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
   
    $query = "SELECT * FROM tbl_student_registration WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
    
        $user = mysqli_fetch_assoc($result);

        /*$cacheFile = 'user.txt'; 

            $data = array('userid' => $user['registration_id'], 'username' => $user['full_name']);
            file_put_contents($cacheFile, serialize($data));*/

setcookie("user_id", $user['ragistration_id'] , time() + 3600, "/", "", false, true); // Secure, HttpOnly cookie




            header("Location: CacheData.php");
          exit; 
      
    } else {
        
        echo "<script>alert('Invalid Email or Password');</script>";
        echo "<script>window.location.href='student_login.php';</script>";
    }
}

?>

<style>
    .vertical-center {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh; /* Full viewport height */
        padding: 15px; /* Add some padding for smaller screens */
        background-color: #f8f9fa; /* Optional: Add a light background */
    }

    .card {
        max-width: 400px; /* Limit the width of the form for smaller screens */
        width: 100%;
    }
</style>

<div class="vertical-center">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title text-center">Sign In</h4>
            <form class="forms-sample" action="student_login.php" method="POST">
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Email ID</label>
                    <div class="col-sm-8">
                        <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4 col-form-label">Password</label>
                    <div class="col-sm-8">
                        <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
                    </div>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-lg btn-block" name="btnsave">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
include('android_footer.php');
?>
