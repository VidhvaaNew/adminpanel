<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule Exam</title>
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
                        <h2 class="pull-left">Schedule Exam</h2>
                        
                    </div>
                    <?php
                    // Include config file
                    require_once "config.php";
                    
                    // Attempt select query execution
                    $sql = "SELECT * FROM plan_schedule_exams where plan_code = 'PLA202110D48'";
                    if($result = mysqli_query($link, $sql)){
                        if(mysqli_num_rows($result) > 0){
                            echo '<table class="table table-bordered table-striped">';
                                echo "<thead>";
                                    echo "<tr>";
                                        echo "<th>No</th>";
                                        echo "<th>Exam Code</th>";
                                        echo "<th>Exam Name</th>";
                                        echo "<th>Title English</th>";
                                        echo "<th>Title Tamil</th>";
                                        echo "<th>Star Count</th>";
                                        echo "<th>Ques Count</th>";
                                        echo "<th>Shuffle</th>";
                                        echo "<th>Date</th>";
                                        echo "<th>Time</th>";
                                        echo "<th>change Time</th>";
                                    echo "</tr>";
                                echo "</thead>";
                                echo "<tbody>";
                                $j =1;
                                while($row = mysqli_fetch_array($result)){
                                    echo "<tr>";
                                        echo "<td>" . ($j++) . "</td>";
                                        echo "<td>" . $row['schedule_exam_code'] . "</td>";
                                        echo "<td>" . $row['exam_name'] . "</td>";
                                        echo "<td><div style='width:200px;word-wrap: break-word;'>" . $row['sub_title'] . "</div></td>";
                                        echo "<td><div style='width:200px;word-wrap: break-word;'>" . $row['sub_title_tamil'] . "</div></td>";
                                        echo "<td>" . $row['star_count'] . "</td>";
                                        echo "<td>" . $row['question_count'] . "</td>";
                                        echo "<td>" . $row['shuffle_question'] . "</td>";
                                        echo "<td>" . $row['exam_date'] . "</td>";
                                        echo "<td>" . $row['exam_time'] . "</td>";
                                        echo "<td>";
                                            echo '<a href="change_time.php?id='. $row['id'] .'" title="Change Time" data-toggle="tooltip">
                                                <span class="fa fa-pencil-square-o fa-2x"></span></a>';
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
        </div>
    </div>
</body>
</html>