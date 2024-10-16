<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
       
        table tr td:last-child{
            width: 120px;
        }
    </style>
    <script>
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();   
        });
    </script>
</head>
<body>
    <div >
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="mt-5 mb-3 clearfix">
                        <h2 class="pull-left">User Details</h2>
                        
                    </div>
                    <?php
                    // Include config file
                    require_once "config.php";
                    
                    // Attempt select query execution
                    $sql = "SELECT * FROM user_details";
                    if($result = mysqli_query($link, $sql)){
                        if(mysqli_num_rows($result) > 0){
                            echo '<table class="table table-bordered table-striped">';
                                echo "<thead>";
                                    echo "<tr>";
                                        echo "<th>No</th>";
                                        echo "<th>User Name</th>";
                                        echo "<th>Mobile</th>";
                                        echo "<th>Email</th>";
                                        echo "<th>State</th>";
                                        echo "<th>District</th>";
                                        echo "<th>Otp</th>";
                                        echo "<th>Auth Token</th>";
                                        echo "<th>Firebase Token</th>";
                                        echo "<th>Temp Token</th>";
                                        echo "<th>Date</th>";
                                        echo "<th>Payment</th>";
                                        echo "<th>Action</th>";
                                    echo "</tr>";
                                echo "</thead>";
                                echo "<tbody>";
                                $j =1;
                                while($row = mysqli_fetch_array($result)){
                                    echo "<tr>";
                                        echo "<td>" . ($j++) . "</td>";
                                        echo "<td>" . $row['user_name'] . "</td>";
                                        echo "<td>" . $row['user_mobile'] . "</td>";
                                        echo "<td>" . $row['user_email'] . "</td>";
                                        echo "<td>" . $row['user_state'] . "</td>";
                                        echo "<td>" . $row['user_district'] . "</td>";
                                        echo "<td>" . $row['user_otp'] . "</td>";
                                        echo "<td><div style='width:200px;word-wrap: break-word;'>" . $row['auth_token'] . "</div></td>";
                                        echo "<td><div style='width:200px;word-wrap: break-word;'>" . $row['firebase_token'] . "</div></td>";
                                        echo "<td><div style='width:200px;word-wrap: break-word;'>" . $row['temp_token'] . "</div></td>";
                                        echo "<td>" . $row['created_at'] . "</td>";
                                        echo "<td>";
                                            echo '<a href="paid.php?id='. $row['user_code'] .'" title="Paid" data-toggle="tooltip"><span class="fa fa-money"></span></a>';
                                        echo "</td>";
                                        echo "<td>";
                                            echo '<a href="delete.php?id='. $row['id'] .'" title="Delete Record" data-toggle="tooltip"><span class="fa fa-trash"></span></a>';
                                        echo "</td>";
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
                    <a href="schedule.php" class="btn btn-primary">Schedule Exam</a>   
                </div>
            </div>       
        </div>
    </div>
</body>
</html>