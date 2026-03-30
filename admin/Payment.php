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
    $sql = "insert into payment(acc_no, ifsc, acc_holder, pay_amount, type,reg_id) VALUES ('" . $_POST['accno'] . "', '" . $_POST['ifsc'] . "', '" . $_POST['acc_holder'] . "', '" . $_SESSION['total']. "', '" . $_SESSION['type'] . "', '" . $reg_id . "')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Payment Successfull');</script>";
        header("Location: CacheData.php");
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
                <h3 class="card-title text-left">Pay Here</h3>
                <form class="forms-sample" action="Payment.php" method="POST">
                   
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Account Number</label>
                        <div class="col-sm-8">
                          <input type="text"  class="form-control" name="accno" placeholder="Acc.No" required>

                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">IFSC</label>
                        <div class="col-sm-8">
                            <input type="text"  name="ifsc" class="form-control" placeholder="IFSC" required >
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Account Holder Name</label>
                        <div class="col-sm-8">
                            <input type="text"  name="acc_holder" class="form-control" placeholder="Account Holder Name" required >
                        </div>
                    </div>  
                    <div class="form-group row">
                        <label class="col-sm-4 col-form-label">Pay Amount</label>
                        <div class="col-sm-8">
                           <input type="text" class="form-control" disabled value="<?php echo htmlspecialchars($_SESSION['total']); ?>">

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
