<?php
include('android_header.php');
include('../database/dbconnect.php');
if (isset($_COOKIE['user_id'])) {
     header("Location: CacheData.php");
          exit; 
} 


if (isset($_POST['btnsave'])) {
    $sql = "insert into tbl_student_registration(full_name, gender, contact, email, password) values ('" . $_POST['fullname'] . "', '" . $_POST['gender'] . "', '" . $_POST['contact'] . "', '" . $_POST['email'] . "', '" . $_POST['password'] . "')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data added successfully');</script>";
         

       
      
        
       
        header('Location:student_login.php');
    
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}


?>


   <div class="main-panel" style="width:100%;">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title text-center">Registration Form</h4>
                <form class="forms-sample" action="student_registration.php" method="POST">
                   
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Full Name</label>
                        <div class="col-sm-8">
                            <input type="text" name="fullname" class="form-control" placeholder="Enter Name" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Gender</label>
                        <div class="col-sm-8">
                            <input type="radio" name="gender" value="male"><label>Male : </label>
                            <input type="radio" name="gender" value="female"><label>Female : </label>
                        
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Contact</label>
                        <div class="col-sm-8">
                            <input type="number" name="contact" class="form-control" placeholder="Contact Number" required>
                        </div>
                    </div>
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
                        <button type="submit" class="btn btn-primary btn-lg btn-block" name="btnsave">Register</button>
                        <a href="student_login.php" class="btn btn-primary btn-lg btn-block">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<?php
include('android_footer.php');
?>
