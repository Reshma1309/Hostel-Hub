<?php
include('header.php');
include('dbconnect.php');


?> 

	<div class="main-panel">        
        <div class="content-wrapper">
          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
			 <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Manage Meal Plan</h4>
                  <p class="card-description">
                 
                  </p>
                  <div class="table-responsive">
                  <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                  <thead>
                    <tr>
                      <th>Sno.</th>
                    
                      <th>Meal Preference</th>
                      <th>NO Of meals daily.</th>
                      <th>Total Months</th>

                      <th>Plan Fees </th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>Sno.</th>
                        <th>Meal Preference</th>
                      <th>NO Of meals daily.</th>
                      <th>Total Months</th>

                      <th>Plan Fees </th>
                      <th>Action</th>
                    </tr>
                  </tfoot>
                  <tbody>
<?php
                                    $counter = 1;
                                    $sql = mysqli_query($conn, "SELECT * FROM tbl_mealplan
                                      ");
                                    while ($data = mysqli_fetch_assoc($sql)) {
                                        echo '<tr>
                                        <form method="POST" action="update_mealplan.php" style="display:inline;">

                                        <input type="hidden" name="meal_id" id="meal_id" value="' . $data['meal_id'] . '">

                                        <input type="hidden" name="meal_preferance" value="' . $data['meal_preferance'] . '">

                                        <input type="hidden" name="noofmeals" value="' . $data['noofmeals'] . '">

                                        <input type="hidden" name="months" value="' . $data['months'] . '">

                                        <input type="hidden" name="planfees" value="' . $data['planfees'] . '">


                                            <td>' . $counter++ . '</td>
                                            <td>' . $data['meal_preferance'] . '</td>
                                            <td>' . $data['noofmeals'] . '</td>
                                            <td>' . $data['months'] . '</td>
                                            <td>' . $data['planfees'] . '</td>
                                            <td>
                                                    <button type="submit" name="edit" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></button>
                                               
                                                    <button type="button" name="delete"
                                                    id="btn_delete" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                                
                                            </td>
                                            </form>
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

<script src="jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
  $(document).ready(function() {
  
      $(document).on('click',"#btn_delete",function(){
       
    var id = $(this).closest("tr").find("#meal_id").val(); 
       
       if(confirm("Do you want to Delete this Record?"))
                { 
            $.ajax({
                type:'POST',
                url:'Ajax_Delete.php',
                data:
                {
                  query:"delete from tbl_mealplan where meal_id='"+id+"'" 
                },

                    cache: false,
                   success:function(data){
                  
               
                    alert(data);
                    window.location.href = 'manage-mealplan.php'; 
                }
            }); 
        }
        else
        {
          return false;

        }
    
});
      });

</script>
<?php
include('footer.php');
?>
