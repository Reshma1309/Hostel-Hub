<?php
include('header.php');
include('../database/dbconnect.php');
if (isset($_POST['btn'])) {
    $roomno = $_POST['txt_roomno'];

    // Check for duplicate room number
    $check_sql = "SELECT * FROM tbl_rooms WHERE roomno = '$roomno'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Room Number Already Added');</script>";
    } else {
        // If no duplicate, insert the new room
        $sql = "INSERT INTO tbl_rooms(noofbeds, roomno, fees_perstudent, capacity, facility, status)
                VALUES (
                    '" . $_POST['txt_beds'] . "',
                    '" . $_POST['txt_roomno'] . "',
                    '" . $_POST['txt_fees'] . "',
                    '" . $_POST['txt_capacity'] . "',
                    '" . $_POST['txt_facility'] . "',
                    'Available'
                )";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Room Added Successfully');</script>";
        } else {
            echo "Record not Inserted: " . mysqli_error($conn);
        }
    }
}


?>

	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			         <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Manage Rooms</h4>
                  <p class="card-description">
                    Add New Room
                  </p>
                  <form class="forms-sample" action="add_room.php" method="POST">
                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Select Beds</label>
                      <div class="col-sm-9">
                        <select class="form-control" name="txt_beds">
                        	<option>Select Beds</option>
                        	<option>Single Bed</option>
                        	<option>Two Bed</option>
                        	<option>Three Bed</option>
                        	<option>Four Bed</option>
                        	<option>Five Bed</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Room No</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_roomno" class="form-control" id="exampleInputEmail2" placeholder="Room No">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Fees(Per Student)</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_fees" class="form-control" id="exampleInputMobile" placeholder="Fees(Per Student)">
                      </div>
                    </div>

                     <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Room Capacity</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_capacity" class="form-control" id="exampleInputMobile" placeholder="Capacity">
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Room Facility</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_facility" class="form-control" id="exampleInputMobile" placeholder="Facility">
                      </div>
                    </div>
                    
                   
                    <button type="submit" class="btn btn-primary mr-2" name="btn">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                  </form>
                </div>
              </div>
          </div>
      </div>
  </div>
</div>

<?php
include('footer.php');
?>
