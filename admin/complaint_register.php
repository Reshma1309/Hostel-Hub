<?php
include('android_header.php');
include('../database/dbconnect.php');
$reg_id=0;
if (isset($_COOKIE['user_id'])) {
     $reg_id=$_COOKIE['user_id'];
} else {
    header("Location:student_login.php");
}
if (isset($_POST['btnsave'])) {
    $sql = "insert into tbl_complaint(student_name,regno, roomno, bedno, complaint_type, complaint_details,Complaint_status) values ('" . $_POST['fullname'] . "','" . $reg_id . "', '" . $_POST['roomno'] . "', '" . $_POST['bednumber'] . "', '" . $_POST['complainttype'] . "', '" . $_POST['complaintdetails'] . "','New')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Complaint Register Successfully');</script>";
        header("Location: CacheData.php");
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
                <h3 class="card-title text-left">Complaint Form</h3>
                <form class="forms-sample" action="complaint_register.php" method="POST">
                   
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Full Name</label>
                        <div class="col-sm-8">
                            <input type="text" name="fullname" class="form-control" placeholder="Full Name" required>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Room No</label>
                        <div class="col-sm-8">
                            <input type="text" name="roomno" class="form-control" placeholder="Room Number" required>
                        </div>
                    </div>  
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Bed No</label>
                        <div class="col-sm-8">
                            <input type="text" name="bednumber" class="form-control" placeholder="Bed Number" required>
                        </div>
                    </div>                    
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Complaint Type</label>
                        <div class="col-sm-8">
                            <input type="text" name="complainttype" class="form-control" placeholder="Complaint Type" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Explain Complaint</label>
                        <div class="col-sm-8">
                            <textarea type="text" rows="3" name="complaintdetails" class="form-control" placeholder="Explain Compleint" required>
                            </textarea>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-lg btn-block" name="btnsave">Submit</button>
                       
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
