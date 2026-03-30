
<?php

include('header.php');
include('dbconnect.php');
$studentCount = 0;
$sql = "SELECT COUNT(*) AS total FROM tbl_student_registration";
$result = mysqli_query($conn, $sql);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $studentCount = $row['total'];
}

// Count rooms
$roomCount = 0;
$sql_rooms = "SELECT COUNT(*) AS total FROM tbl_rooms";
$result_rooms = mysqli_query($conn, $sql_rooms);
if ($result_rooms) {
    $row_rooms = mysqli_fetch_assoc($result_rooms);
    $roomCount = $row_rooms['total'];
}

// Count meal plans
$mealplanCount = 0;
$sql_mealplan = "SELECT COUNT(*) AS total FROM tbl_mealplan";
$result_mealplan = mysqli_query($conn, $sql_mealplan);
if ($result_mealplan) {
    $row_mealplan = mysqli_fetch_assoc($result_mealplan);
    $mealplanCount = $row_mealplan['total'];
}

// Count complaints
$complaintsCount = 0;
$sql_complaints = "SELECT COUNT(*) AS total FROM tbl_complaint";
$result_complaints = mysqli_query($conn, $sql_complaints);
if ($result_complaints) {
    $row_complaints = mysqli_fetch_assoc($result_complaints);
    $complaintsCount = $row_complaints['total'];
}

// Count new complaints
$newComplaintsCount = 0;
$sql_new = "SELECT COUNT(*) AS total FROM tbl_complaint WHERE Complaint_status = 'New'";
$result_new = mysqli_query($conn, $sql_new);
if ($result_new) {
    $row_new = mysqli_fetch_assoc($result_new);
    $newComplaintsCount = $row_new['total'];
}

// Count in-process complaints
$inProcessComplaintsCount = 0;
$sql_inprocess = "SELECT COUNT(*) AS total FROM tbl_complaint WHERE Complaint_status = 'In Process'";
$result_inprocess = mysqli_query($conn, $sql_inprocess);
if ($result_inprocess) {
    $row_inprocess = mysqli_fetch_assoc($result_inprocess);
    $inProcessComplaintsCount = $row_inprocess['total'];
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Dashboard</title>
  <!-- Bootstrap CSS -->
  
  <style>
    .card {
      text-align: center;
      margin: 20px 0;
    }
    .card .card-footer {
      background-color: #0000005e;
    }
    .card h1 {
      font-size: 3rem;
    }

  </style>
</head>
<body style="background:#f4f5fa">

<div class="container">
  <h3 class="text-center">Dashboard</h3>
  <div class="row">
    <!-- Card 1 -->
    <div class="col-md-4">
      <div class="card bg-primary text-white">
        <div class="card-body">
          <h1><?php echo $studentCount; ?></h1>
          <p>Students</p>
        </div>
        <div class="card-footer">
          <a href="manage-students.php" class="text-white">Full Detail &rarr;</a>
        </div>
      </div>
    </div>
    
    <!-- Card 2 -->
    <div class="col-md-4">
      <div class="card bg-success text-white">
        <div class="card-body">
          <h1><?php echo $roomCount; ?></h1>
          <p>Total Rooms</p>
        </div>
        <div class="card-footer">
          <a href="manage-rooms.php" class="text-white">See All &rarr;</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="col-md-4">
      <div class="card bg-info text-white">
        <div class="card-body">
          <h1><?php echo $mealplanCount; ?></h1>
          <p>Total Meal Plan</p>
        </div>
        <div class="card-footer">
          <a href="manage-mealplan.php" class="text-white">See All &rarr;</a>
        </div>
      </div>
    </div>

    <!-- Card 4 -->
    <div class="col-md-4">
      <div class="card bg-info text-white">
        <div class="card-body">
          <h1><?php echo $complaintsCount; ?></h1>
          <p>Registered Complaints</p>
        </div>
        <div class="card-footer">
          <a href="all-complaints.php" class="text-white">Full Detail &rarr;</a>
        </div>
      </div>
    </div>

    <!-- Card 5 -->
    <div class="col-md-4">
      <div class="card bg-danger text-white">
        <div class="card-body">
          <h1><?php echo $newComplaintsCount; ?></h1>
          <p>New Complaints</p>
        </div>
        <div class="card-footer">
          <a href="new-complaints.php" class="text-white">See All &rarr;</a>
        </div>
      </div>
    </div>

    <!-- Card 6 -->
    <div class="col-md-4">
      <div class="card bg-warning text-white">
        <div class="card-body">
          <h1><?php echo $inProcessComplaintsCount; ?></h1>
          <p>In Process Complaints</p>
        </div>
        <div class="card-footer">
          <a href="inprocess-complaints.php" class="text-white">See All &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
include('footer.php');
?>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
