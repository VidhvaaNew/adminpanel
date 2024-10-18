<?php
// Process delete operation after confirmation
if(isset($_GET["id"]) && !empty($_GET["id"])){
    require_once "config.php";
    
    $sql = "SELECT a.plan_code, a.register_no, a.plan_amount, b.plan_registered_date, b.plan_expired_date, b.plan_status FROM user_payment_details as a 
            left join user_plan_details as b on b.pack_code = a.pack_code
            WHERE a.user_code = '" . trim($_GET["id"]). "'";
} else{
    // Check existence of id parameter
    if(empty(trim($_GET["id"]))){
        // URL doesn't contain id parameter. Redirect to error page
        header("location: error.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Paid Users Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        
    </style>
</head>
<body>
    <div >
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mt-5 mb-3 clearfix">
                        <h2 class="pull-left">Plan Details</h2>
                        
                    </div>
                    <?php
                    if($result = mysqli_query($link, $sql)){
                        if(mysqli_num_rows($result) > 0){
                            echo '<table class="table table-bordered table-striped">';
                                echo "<thead>";
                                    echo "<tr>";
                                        echo "<th>No</th>";
                                        echo "<th>Plan Code</th>";
                                        echo "<th>User Register No</th>";
                                        echo "<th>Plan Amount</th>";
                                        echo "<th>Registered Date</th>";
                                        echo "<th>Expired Date</th>";
                                        echo "<th>Status</th>";
                                    echo "</tr>";
                                echo "</thead>";
                                echo "<tbody>";
                                $j =1;
                                while($row = mysqli_fetch_array($result)){
                                    echo "<tr>";
                                        echo "<td>" . ($j++) . "</td>";
                                        echo "<td>" . $row['plan_code'] . "</td>";
                                        echo "<td>" . $row['register_no'] . "</td>";
                                        echo "<td>" . $row['plan_amount'] . "</td>";
                                        echo "<td>" . $row['plan_registered_date'] . "</td>";
                                        echo "<td>" . $row['plan_expired_date'] . "</td>";
                                        echo "<td>" . $row['plan_status'] . "</td>";
                                    echo "</tr>";
                                }
                                echo "</tbody>";                            
                            echo "</table>";
                            // Free result set
                            mysqli_free_result($result);
                        } else{
                            echo '<div class="alert alert-danger"><em>No records were found.</em></div>';
                        }
                    } else{
                        echo "Oops! Something went wrong. Please try again later.";
                    }
 
                    // Close connection
                    mysqli_close($link);
                    ?>
                </div>
            </div>  

            <br>
            <div class="row">
                <div class="col-md-12" style="text-align: center !important;">
                    <a href="index.php" class="btn btn-warning">Back</a>   
                </div>
            </div>
               
        </div>
    </div>
</body>
</html>