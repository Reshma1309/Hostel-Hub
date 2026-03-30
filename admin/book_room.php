<?php
include('android_header.php');
include('../database/dbconnect.php');
session_start();
$reg_id=0;
if (isset($_COOKIE['user_id'])) {
     $reg_id=$_COOKIE['user_id'];
} else {
    header("Location:student_login.php");
}
if (isset($_POST['btnsave'])) {
    $room_no = mysqli_real_escape_string($conn, $_POST['roomno']);
    $room_details = mysqli_real_escape_string($conn, $_POST['roomdetails']);
    $fees = mysqli_real_escape_string($conn, $_POST['fees']);
    $duration = mysqli_real_escape_string($conn, $_POST['duration']);
    $total_amt = mysqli_real_escape_string($conn, $_POST['total_amt']);
    $stay_from = mysqli_real_escape_string($conn, $_POST['stayfrom']);
    $adhar_no = mysqli_real_escape_string($conn, $_POST['adhar_no']);

    $sql = "INSERT INTO tbl_book_room (room_no, room_details, fees, duration, total_amt, stay_fom, adhar_no,reg_id) 
            VALUES ('$room_no', '$room_details', '$fees', '$duration', '$total_amt', '$stay_from', '$adhar_no','$reg_id')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['total'] = $_POST['total_amt'];
        $_SESSION['type'] = "Room";
        echo "<script>alert('Data added successfully');</script>";
        header("Location: Payment.php");
        
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<script>
function calculateTotal() {
    const duration = parseFloat(document.getElementById("duration").value) || 0;
    const fees = parseFloat(document.getElementById("fees").value) || 0;

    // Calculate total amount
    const totalAmount = duration * fees;

    // Update the total amount field
    document.getElementById("total_amt").value = totalAmount.toFixed(2);
    document.getElementById("total_amt1").value = totalAmount.toFixed(2);
}
</script>

<div class="main-panel" style="width:100%;">        
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title text-left">Book Room</h3>
                        <form class="forms-sample" action="book_room.php" method="POST">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Room No</label>
                                <div class="col-sm-8">
                                    <input type="text" disabled class="form-control" value="<?php echo htmlspecialchars($_GET['room_no'] ?? ''); ?>">
                                    <input type="hidden" name="roomno" value="<?php echo htmlspecialchars($_GET['room_no'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Room Facility</label>
                                <div class="col-sm-8">
                                    <input type="text" disabled class="form-control" value="<?php echo htmlspecialchars($_GET['facility'] ?? ''); ?>">
                                    <input type="hidden" name="roomdetails" value="<?php echo htmlspecialchars($_GET['facility'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Fees</label>
                                <div class="col-sm-8">
                                    <input type="text" disabled id="fees" class="form-control" value="<?php echo htmlspecialchars($_GET['fees'] ?? 0); ?>">
                                    <input type="hidden" name="fees" value="<?php echo htmlspecialchars($_GET['fees'] ?? 0); ?>">
                                </div>
                            </div>  
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Stay Duration</label>
                                <div class="col-sm-8">
                                    <select name="duration" id="duration" class="form-control" onchange="calculateTotal()">
                                        <?php for ($i = 1; $i <= 12; $i++): ?>
                                            <option value="<?php echo $i; ?>">
                                                <?php echo $i . ' ' . ($i == 12 ? 'Year' : 'Month' . ($i > 1 ? 's' : '')); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>  
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Total Amount</label>
                                <div class="col-sm-8">
                                      <input type="text"  name="total_amt1" id="total_amt1" class="form-control">
                                    <input type="hidden"  name="total_amt" id="total_amt" >
                                    
                                </div>
                            </div>  
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Stay From</label>
                                <div class="col-sm-8">
                                    <input type="date" name="stayfrom" class="form-control" required>
                                </div>
                            </div>                    
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Your Aadhar No</label>
                                <div class="col-sm-8">
                                    <input type="text" name="adhar_no" class="form-control" placeholder="Enter Aadhar" required>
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
