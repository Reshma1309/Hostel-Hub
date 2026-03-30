<?php
include('header.php');
include('dbconnect.php');
?> 
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student List</title>
  <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
</head>
<body>
	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			 <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Student List</h4>
                  <p class="card-description">
                 
                  </p>
                  <div class="table-responsive">
                  <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                        <th>Sno.</th>
                       <th>Student Name</th>
                      <th>Reg No.</th>
                      <th>Contact No </th>
                      <th>Email</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Sno.</th>
                       <th>Student Name</th>
                      <th>Reg No.</th>
                      <th>Contact No </th>
                      <th>Email</th>
                      
                    </tr>
                  </tfoot>
                  <tbody>

<tr>
<?php
$counter = 1;
$sql = mysqli_query($conn, "SELECT * FROM tbl_student_registration");

while ($data = mysqli_fetch_assoc($sql)) { 
    echo '<tr>
            
                <td>' . $counter++ . '</td>
                <td>' . $data['full_name'] . '</td>
                <td>' . $data['ragistration_id'] . '</td>
                <td>' . $data['contact'] . '</td>
                   <td>' . $data['email'] . '</td>

                <td></td>
                
           
        </tr>';
}
?>

                    </tr>
                  
                      
                    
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
</body>
</html>
<?php
include('footer.php');
?>
