<?php
include('android_header.php');
include('dbconnect.php');

$reg_id = 0;
if (isset($_COOKIE['user_id'])) {
    $reg_id = $_COOKIE['user_id'];
} else {
    header("Location: student_login.php");
    exit;
}
?>
<style type="text/css">
  @media (max-width: 768px) {
    .card-title {
        font-size: 18px;
    }
    .card-body {
        padding: 10px;
    }
}

</style>
<div class="main-panel">        
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title text-center">Payment Details</h4>
                        <p class="card-description text-center">View and manage all room payment details below:</p>
                        <!-- Responsive table container -->
                        <div class="table-responsive">
                            <table id="zctb" class="table table-striped table-bordered">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Acc. NO</th>
                                        <th>IFSC</th>
                                        <th>Acc. Holder Name</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>Sno.</th>
                                        <th>Acc. NO</th>
                                        <th>IFSC</th>
                                        <th>Acc. Holder Name</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    <?php
                                    $counter = 1;
                                    $sql = mysqli_query($conn, "SELECT * FROM payment WHERE reg_id = '$reg_id'");
                                    if ($sql) {
                                        while ($data = mysqli_fetch_assoc($sql)) {
                                            echo '<tr>
                                                    <td>' . $counter++ . '</td>
                                                    <td>' . htmlspecialchars($data['acc_no']) . '</td>
                                                    <td>' . htmlspecialchars($data['ifsc']) . '</td>
                                                    <td>' . htmlspecialchars($data['acc_holder']) . '</td>
                                                    <td>' . htmlspecialchars($data['type']) . '</td>
                                                    <td>' . htmlspecialchars($data['pay_amount']) . '</td>
                                                  </tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="6">No records found.</td></tr>';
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

<?php
include('footer.php');
?>
