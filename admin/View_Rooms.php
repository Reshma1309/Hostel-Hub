<?php
include('android_header.php');
include('../database/dbconnect.php');
$reg_id=0;
if (isset($_COOKIE['user_id'])) {
     $reg_id=$_COOKIE['user_id'];
} else {
    header("Location:student_login.php");
}
?>
<style type="text/css">
    .room-card {
    margin-bottom: 15px; /* Default margin */
}

@media (max-width: 576px) { /* Adjust for mobile view */
    .room-card {
        display: block; /* Stack cards vertically */
        width: 100%;   /* Full width for small screens */
        margin-right: 0; /* Remove horizontal spacing */
        margin-bottom: 20px; /* Add extra vertical spacing */
    }
}

</style>

   <div class="main-panel" style="width:100%;">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
    <div class="card-body" style="display: inline-block">
        <h3 class="card-title text-left">View Room</h3>
        
        <div class="row">
<?php
$counter = 1;
$sql = mysqli_query($conn, "SELECT * FROM tbl_rooms");

while ($data = mysqli_fetch_array($sql)) {
    echo '
    <div class="col-md-4 col-sm-6 col-12 mb-3">
        <form class="forms-sample" action="book_room.php" method="GET">
            <div class="card h-100">
                <img class="card-img-top img-fluid" src="hostel.jpg" alt="Room Image">
                <div class="card-body">
                    <h5 class="card-title">Room No - ' . htmlspecialchars($data["roomno"]) . '</h5>
                    <hr>
                    <h6 class="card-title">Room Fees - ' . htmlspecialchars($data["fees_perstudent"]) . '</h6>
                    <p class="card-text">Facility: ' . htmlspecialchars($data["facility"]) . '</p>
                    <button type="submit" class="btn btn-primary btn-block">Book Room</button>
                    <input type="hidden" name="room_no" value="' . htmlspecialchars($data["roomno"]) . '">
                    <input type="hidden" name="facility" value="' . htmlspecialchars($data["facility"]) . '">
                    <input type="hidden" name="fees" value="' . htmlspecialchars($data["fees_perstudent"]) . '">
                </div>
            </div>
        </form>
    </div>';
}
?>
</div>


            

          
        
    </div>
</div>

    </div>
</div>
</div>
</div>

<?php
include('android_footer.php');
?>
