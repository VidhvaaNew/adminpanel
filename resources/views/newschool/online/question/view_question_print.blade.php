<!doctype html>
<html>
<head>
    <style>
    body {
		background: rgb(204,204,204); 
		}
	page[size="A4"] 
	{
	  background: white;
	  width:  8.7in;
	  height: auto;
	  display: block;
	  margin: 0 auto;
	  margin-bottom: 0.5cm;
	  box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
	  border:0px solid blue;
	   padding:0.3in;
	}
    .table td, .table th { padding: 8px 4px !important; font-size:12.5px !important; }
    .hed {padding:4px 0px;color:#909497;font-weight:bold;background-color:#A569BD;color:white;}
	@media print 
	{
	  body, page[size="A4"] 
	  {
		margin: 0;
		box-shadow: 0;
	  }
	}
	@font-face {
          font-family: 'Bamini';
          src: url('./fonts/Bamini.TTF');
        }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js" integrity="sha512-9DkJEmXbL/Tdj8b1SxJ4H2p3RCAXKsu8RqbznEjhFYw0cFIWlII+PnGDU2FX3keyE9Ev6eFaDPyEAyAL2cEX0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>
<body>
<page size="A4">
    <div style="padding:2px 5px; height:10px;">
        <p style="text-align:right;font-size:11px;"><?php echo date("d/m/Y H:i:s"); ?></p>
    </div>
    <div style="padding:2px 10px; height:90px;">
        <center>
            <h4 style="margin-top:5px;margin-bottom:0px;color:#3498DB;">VIDHVAA-CLASSMATE</h4>
            <p>Online Exam Questions</p>
        </center>
    </div>
    <br>
    <div class = "row">
        <div class = "col-2 col-sm-2">
            <label>Exam Code</label>
        </div>
        <div class = "col-3 col-sm-3">
           <label>{{$examCode}}</label>
            
        </div>
    </div>
    <hr>
           
        <?php

        	$str = "";
            $j = 1;
            foreach($scheduleQuestions as $d)
            {
                $str = $str . "<p style = 'margin-bottom:4px;'><b>".$d->on_order;
                                
                $str = $str . ".".$d->on_question."</b></p>";
                    $str = $str ."".$d->on_ans_1."";
                    $str = $str ."".$d->on_ans_2."";
                    $str = $str ."".$d->on_ans_3."";
                    $str = $str ."".$d->on_ans_4."";
                    $str = $str ."<b>Time :</b>".$d->on_seconds."&nbsp Seconds<br>";
                    $str = $str ."<b>Correct Answer:&nbsp;</b>".$d->on_correct_ans."<br>";
                     if($d->on_correct_ans == "1") {
                        $str = $str ."<font style = 'color:green;font-weight:bold;'>".$d->on_ans_1."</font><br>";
                    }
                    else if($d->on_correct_ans == "2") {
                        $str = $str ."<font style = 'color:green;font-weight:bold;'>".$d->on_ans_2."</font><br>";
                    }
                    else if($d->on_correct_ans == "3") {
                        $str = $str ."<font style = 'color:green;font-weight:bold;'>".$d->on_ans_3."</font><br>";
                    }
                    else if($d->on_correct_ans == "4") {
                        $str = $str ."<font style = 'color:green;font-weight:bold;'>".$d->on_ans_4."</font><br>";
                    }
                    $str = $str ."<b>Explanation:&nbsp;</b>".$d->on_explain."";
                               
                $str = $str."<hr>";      
                                
            }
        
          
            
            echo $str;
        
        ?>
   
  
  

    
    
    </div>

</page>
</body>
</html>