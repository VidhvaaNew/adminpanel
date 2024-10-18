<?php
// Process change time operation after confirmation
if(isset($_POST["id"]) && !empty($_POST["id"])){
    require_once "config.php";
    $tid   = trim($_POST["id"]);
    $cTime = trim($_POST["ctime"]);

    $sql = "UPDATE plan_schedule_exams SET exam_time = '". $cTime."' WHERE id = '".$tid."' ";

    if(mysqli_query($link, $sql)){
        header("location: schedule.php");
            exit();
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    } 

    mysqli_close($link);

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
    <title>Change Time</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="mt-5 mb-3 clearfix">
                    <h2 class="pull-left">Change Exam Time</h2>
                </div>
            </div>
        </div>  
        <br>
        <br>
        <div class="row">
            <div class="col-md-12">
                <form action ="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method = "POST">
                    <input type = "hidden" name = "id" value = "<?php echo trim($_GET["id"]); ?>" />
                    <div class="form-group">
                        <label for="ctime">New Time (24 Hours Format)</label>
                        <input type="text" class="form-control" name = "ctime" placeholder="00:00:00" />
                    </div>
                    <br>
                    <div class="form-group">
                        <button type = "submit" value = "change" class = "btn btn-primary">Change </button>
                    </div>
                </form>
            </div>
        </div>

        <br>
        <div class="row">
            <div class="col-md-12" style="text-align: center !important;">
                <a href="schedule.php" class="btn btn-warning">Back</a>   
            </div>
        </div>
           
    </div>
    
</body>
</html>