<?php
include('header.php');
include('dbconnect.php');
?> 
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Feedback</title>
  <link rel="stylesheet" href="../css/dataTables.bootstrap.min.css">
</head>
<body>
	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			 <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Student Feedback</h4>
                  <p class="card-description">
                 
                  </p>
                  <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                      <th>Sno.</th>
                    
                      <th>Student Name</th>
                    
                      <th>Room No </th>
                      <th>Bed No </th>
                      <th>Feedback</th>
                   
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Sno.</th>
                       <th>Student Name</th>
                     
                      <th>Room No </th>
                      <th>Bed No </th>
                      <th>Feedback</th>
                    
                    </tr>
                  </tfoot>
                  <tbody>

<tr>

<?php
$counter = 1;
$sql = mysqli_query($conn, "SELECT * FROM tbl_feedback");

while ($data = mysqli_fetch_assoc($sql)) { 
    echo '<tr>
            
                <td>' . $counter++ . '</td>
                <td>' . $data['student_name'] . '</td>
                <td>' . $data['roomno'] . '</td>
                <td>' . $data['bedno'] . '</td>
                   <td>' . $data['messege'] . '</td>
                  

               
                
           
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
<script src="js/jquery.dataTables.min.js"></script>
  <script src="js/dataTables.bootstrap.min.js"></script>
</body>
</html>
<?php
include('footer.php');
?>
