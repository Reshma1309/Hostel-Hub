<?php
include('header.php');
include('dbconnect.php');

if(isset($_POST['btnupdate']))
{
  $query="update tbl_mealplan set meal_preferance='".$_POST['txt_meal']."',noofmeals='".$_POST['txt_noofmeal']."',months='".$_POST['txt_months']."',planfees='".$_POST['txt_planfees']."' where meal_id='".$_POST['meal_id']."'";
  if(mysqli_query($conn,$query))
  {echo"<script>alert('Record update successfully..');
    
    </script>";

     echo '<script language="javascript">window.location.href="manage-mealplan.php"</script>';
    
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
                  <h4 class="card-title">Manage Plan</h4>
                  <p class="card-description">
                    Update Meal Plan
                  </p>
                  <form class="forms-sample" action="update_mealplan.php" method="POST">


 <input type="hidden" name="meal_id" value="<?php echo $_POST["meal_id"]?>"> 


                    <div class="form-group row">
                      <label for="exampleInputUsername2" class="col-sm-3 col-form-label">Select  Meal Preference:</label>
                      <div class="col-sm-9">
                        <input list="mealpreferance" class="form-control" name="txt_meal" value="<?php echo $_POST["meal_preferance"]?>">
                          <datalist id="mealpreferance">
                          
                        	 <option value="veg">Vegetarian</option>
                    <option value="nonveg">Non-Vegetarian</option>
                    <option value="vegan">Vegan</option>
                        </datalist>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Choose Daily No Of Meals </label>
                      <div class="col-sm-9">
                        <input list="noofmeal" class="form-control" name="txt_noofmeal" value="<?php echo $_POST["noofmeals"]?>">
                          <datalist id="noofmeal">
                           <option>1</option>
                    <option>2</option>
                    <option>3</option>
                        </datalist>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputEmail2" class="col-sm-3 col-form-label">Choose Months </label>
                      <div class="col-sm-9">
                        <input list="month" class="form-control" name="txt_months" value="<?php echo $_POST["noofmeals"]?>">
                        <datalist id="month">
                           <option>1</option>
                    <option>3</option>
                    <option>6</option>
                        </datalist>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="exampleInputMobile" class="col-sm-3 col-form-label">Plan Fees</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control" name="txt_planfees" id="exampleInputMobile" value="<?php echo $_POST["planfees"]?>" placeholder="Plan Fees">
                      </div>
                    </div>
                    
                   
                    <button type="submit" name="btnupdate" class="btn btn-primary mr-2">update</button>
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
