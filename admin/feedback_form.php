<?php
include('android_header.php');
include('../database/dbconnect.php');

if (isset($_POST['btnsave'])) {
    $sql = "insert into tbl_feedback(student_name, roomno, bedno, messege) values ('" . $_POST['fullname'] . "', '" . $_POST['roomno'] . "', '" . $_POST['bednumber'] . "','" . $_POST['message'] . "')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Room added successfully');</script>";
        header("Location:CacheData.php");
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
                <h3 class="card-title text-left">Feedback</h3>
                <form class="forms-sample" action="feedback_form.php" method="POST">
                   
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
                        <label class="col-sm-4 col-form-label">Message</label>
                        <div class="col-sm-8">
                            <textarea type="text" rows="3" name="message" class="form-control" placeholder="Enter Address" required>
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
