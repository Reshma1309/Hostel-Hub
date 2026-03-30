<?php
include('android_header.php');
include('../database/dbconnect.php');

if (isset($_POST['btnsave'])) {
    $sql = "insert into tbl_personal_information(course_name, registration_id, guardian_name, guardian_relation, guardian_contact, address) values ('" . $_POST['coursename'] . "', '" . $_POST['registration_no'] . "', '" . $_POST['gurdian_name'] . "', '" . $_POST['gurdian_relation'] . "', '" . $_POST['gurdiancontact'] . "', '" . $_POST['address'] . "')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data added successfully');</script>";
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
                <h4 class="card-title text-center">Personal Information</h4>
                <form class="forms-sample" action="Personal_information.php" method="POST">
                   
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Course Name</label>
                        <div class="col-sm-8">
                            <input type="text" name="coursename" class="form-control" placeholder="Course Name" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Registration No</label>
                        <div class="col-sm-8">
                            <input type="text" name="registration_no" class="form-control" placeholder="Registration Number" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Gurdian Name</label>
                        <div class="col-sm-8">
                            <input type="text" name="gurdian_name" class="form-control" placeholder="Gurdian Name" required>
                        </div>
                    </div>  
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Gurdian Relation</label>
                        <div class="col-sm-8">
                            <input type="text" name="gurdian_relation" class="form-control" placeholder="Gurdian Relation" required>
                        </div>
                    </div>                    
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Gurdian Contact</label>
                        <div class="col-sm-8">
                            <input type="number" name="gurdiancontact" class="form-control" placeholder="Gurdian Contact" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Address</label>
                        <div class="col-sm-8">
                            <input type="text" name="address" class="form-control" placeholder="Enter Address" required>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary mr-2" name="btnsave">Submit</button>
                        <button type="reset" class="btn btn-light">Cancel</button>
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
