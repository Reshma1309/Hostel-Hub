<?php
include('header.php');
include('dbconnect.php');

if(isset($_POST['btnupdate']))
{
  $query="update tbl_rooms set noofbeds='".$_POST['txt_beds']."',roomno='".$_POST['txt_roomno']."',fees_perstudent='".$_POST['txt_fees']."' where room_id='".$_POST['room_id']."'";
  if(mysqli_query($conn,$query))
  {echo"<script>alert('Record update successfully..');
    
    </script>";

     echo '<script language="javascript">window.location.href="manage-rooms.php"</script>';
    
  }
  else
  {
    echo 'error'.mysqli_error($conn);
  }
}
?>

	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			         <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Update Rooms</h4>
                  <p class="card-description">
                    Add New Room
                  </p>
                  <form class="forms-sample" action="update_room.php" method="POST">

<input type="hidden" name="room_id" value="<?php echo $_POST["room_id"]?>"> 


                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Select Beds</label>
                      <div class="col-sm-9">
                        <input list="beds" class="form-control" name="txt_beds" value="<?php echo $_POST["noofbeds"]?>">

                          <datalist id="beds">
                          <option>Single Bed</option>
                          <option>Two Bed</option>
                          <option>Three Bed</option>
                          <option>Four Bed</option>
                          <option>Five Bed</option>
                          </datalist>
                        	
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Room No</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_roomno" class="form-control" id="exampleInputEmail2" placeholder="Room No" value="<?php echo $_POST["roomno"]?>">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Fees(Per Student)</label>
                      <div class="col-sm-9">
                        <input type="text" name="txt_fees" class="form-control" id="exampleInputMobile" placeholder="Fees(Per Student)" value="<?php echo $_POST["fees_perstudent"]?>">
                      </div>
                    </div>
                    
                   
                    <button type="submit" class="btn btn-primary mr-2" name="btnupdate">Update</button>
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
