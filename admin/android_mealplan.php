<?php
include('android_header.php');
include('../database/dbconnect.php');

$query = "select * from tbl_mealplan";
$result = mysqli_query($conn, $query);
session_start();
$reg_id=0;
if (isset($_COOKIE['user_id'])) {
     $reg_id=$_COOKIE['user_id'];
} else {
    header("Location:student_login.php");
}
if (isset($_POST['btn_submit'])) {
    $_SESSION['total'] = $_POST['fees'];
        $_SESSION['type'] = "Meal";
        header("Location: Payment.php");
        
}
?>

<style>
    .card {
    margin: 20px 0;
    border: 1px solid #ddd;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
}
.card-header {
    font-size: 1.5rem;
    font-weight: bold;
}
.card-body h3 {
    font-size: 2rem;
    margin: 10px 0;
}
.card-body p {
    font-size: 1rem;
    color: #666;
}

.card:hover {
    transform: scale(1.05);
    transition: transform 0.3s ease;
}


</style>
  <div class="card-body">
    <h3 class="card-title text-left">Mealplan Pricing</h3>
    <div class="row">
        <?php while($plan = mysqli_fetch_assoc($result)) { ?>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-header bg-primary text-white">
                    <h4><?php echo $plan['plan_name']; ?></h4>
                </div>
                <div class="card-body">
                     <form class="forms-sample" action="android_mealplan.php" method="POST">
                    <h3>₹<?php echo $plan['planfees']; ?></h3>
                    <p>Meal Type : <?php echo $plan['meal_preferance']; ?></p>
                    <p>Package Duration : <?php echo $plan['months']; ?> Months</p>
                    <input type="hidden" name="fees" value="<?php echo $plan['planfees']; ?>">
                    <button type="submit" name="btn_submit" class="btn btn-primary btn-lg btn-block">Select Plan</button>
                </form>
                </div>
            </div>
        </div>
        <?php } ?>
   


    </div>
</div>




<?php
include('android_footer.php');
?>
