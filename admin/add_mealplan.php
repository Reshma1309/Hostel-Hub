<?php
include('header.php');
include('../database/dbconnect.php');
if(isset($_POST['btn'])) 
{
$sql = "INSERT INTO tbl_mealplan (plan_name, meal_preferance, noofmeals, months, planfees) 
        VALUES (
            '" . mysqli_real_escape_string($conn, $_POST['txt_plan_name']) . "',
            '" . mysqli_real_escape_string($conn, $_POST['txt_meal']) . "',
            '" . mysqli_real_escape_string($conn, $_POST['txt_noofmeal']) . "',
            '" . mysqli_real_escape_string($conn, $_POST['txt_months']) . "',
            '" . mysqli_real_escape_string($conn, $_POST['txt_planfees']) . "'
        )";

  if(mysqli_query($conn,$sql))
  {
    echo "<script>alert('Meal Added Succesfully: " . mysqli_error($conn) . "');</script>";
  }
  else
  {
    echo "Record not Inserted".mysqli_error($conn);
  }
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Meal Plan</title>
</head>
<body>
	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			 <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Manage Plan</h4>
                  <p class="card-description">
                    Add New Meal Plan
                  </p>
                  <form class="forms-sample" action="add_mealplan.php" method="POST">
                    
                     <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Enter Plan</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_plan_name"placeholder="Plan Name">
                      </div>
                    </div>

                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Select  Meal Preference:</label>
                      <div class="col-sm-9">
                        <select class="form-control" name="txt_meal">
                          <option>Select Meal Preference</option>
                        	 <option value="veg">Vegetarian</option>
                    <option value="nonveg">Non-Vegetarian</option>
                    <option value="vegan">Vegan</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Choose Daily No Of Meals </label>
                      <div class="col-sm-9">
                        <select class="form-control" name="txt_noofmeal">
                          <option>Choose No of Meals</option>
                           <option>1</option>
                    <option>2</option>
                    <option>3</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Choose Months </label>
                      <div class="col-sm-9">
                        <select class="form-control" name="txt_months">
                          <option>Choose Months Plan</option>
                           <option>1</option>
                    <option>3</option>
                    <option>6</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Plan Fees</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_planfees" id="exampleInputMobile" placeholder="Plan Fees">
                      </div>
                    </div>
                    
                   
                    <button type="submit" name="btn" class="btn btn-primary mr-2">Submit</button>
                    <button class="btn btn-light">Cancel</button>
                  </form>
                </div>
              </div>
          </div>
      </div>
  </div>
</div>

</body>
</html>
<?php
include('footer.php');
?>
