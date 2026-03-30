<?php
include('header.php');
include('dbconnect.php');

// Check for form submission
if (isset($_POST['complaint_status'])) {
    $id = $_POST['id'];
    $new_status = $_POST['complaint_status'];

    $update = mysqli_query($conn, "UPDATE tbl_complaint SET Complaint_status='$new_status' WHERE  complaint_id='$id'");

    if ($update) {
        echo "<script>alert('Complaint Status Updated Successfully'); window.location.href=window.location.href;</script>";
    } else {
        echo "<script>alert('Failed to update complaint status');</script>";
    }
}
?> 
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Complaints</title>
  <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
  <div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
       <div class="card">
                <div class="card-body">
                  <h4 class="card-title">New Complaints</h4>
                  <div class="table-responsive">
                  <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                      <th>Sno.</th>
                      <th>Student Name</th>
                      <th>Room No</th>
                      <th>Bed No</th>
                      <th>Complaint Type</th>
                      <th>Complaint</th>
                      <th>Change Status</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Sno.</th>
                      <th>Student Name</th>
                      <th>Room No</th>
                      <th>Bed No</th>
                      <th>Complaint Type</th>
                      <th>Complaint</th>
                      <th>Change Status</th>
                    </tr>
                  </tfoot>
                  <tbody>
<?php
$counter = 1;
$sql = mysqli_query($conn, "SELECT * FROM tbl_complaint WHERE Complaint_status='New'");

while ($data = mysqli_fetch_assoc($sql)) {
    echo '
    <tr>
        <td>' . $counter++ . '</td>
        <td>' . $data['student_name'] . '</td>
        <td>' . $data['roomno'] . '</td>
        <td>' . $data['bedno'] . '</td>
        <td>' . $data['complaint_type'] . '</td>
        <td>' . $data['complaint_details'] . '</td>
        <td>
            <form method="post" action="">
                <input type="hidden" name="id" value="' . $data['complaint_id'] . '">
                <button type="submit" name="complaint_status" value="In Process" class="btn btn-primary btn-sm">
                    In Process
                </button>
                <button type="submit" name="complaint_status" value="Closed" class="btn btn-danger btn-sm">
                    Closed
                </button>
            </form>
        </td>
    </tr>';
}
?>
                  </tbody>
                </table>
            </div>
                </div>
              </div>
          </div>
      </div>
  </div>
</div>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/dataTables.bootstrap.min.js"></script>
<script>
$(document).ready(function() {
    $('#zctb').DataTable();
});
</script>
</body>
</html>
<?php
include('footer.php');
?>
