<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <br>
    <br>
    <div class="container">
      <div class="row">
        <div class="col-12 col-sm-12">
          <input type="number" class="form-control" id = "user_mobile" placeholder="Mobile Number">
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-sm-12">
          <button class="btn-primary" id = "btn_submit">Submit</button>
        </div>
      </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/javascript" src="https://checkout.razorpay.com/v1/razorpay.js"></script>
    <script type="text/javascript">
      $(document).ready(function(){

        $("#btn_submit").click(function(){
            loadData();
        }); 
        function loadData() 
        {
            var mobile = $('#user_mobile').val();
            var paymentData = {
              amount: 100, //pass in paise (amount: 100000 equals ₹1000)
              method: 'upi',
              contact: mobile,  // customer's mobile number
              order_id: 'order_00000000000001'//..  and other payment parameters, as usual
            };
            var razorpay = new Razorpay({  key: 'rzp_live_7jKaQkFtxBaDEY' });

            razorpay.checkPaymentAdapter('gpay')
            .then(() => {
              // Google Pay is available, show the payment option
              alert("available")
              razorpay.createPayment(paymentData, { gpay: true })
                .on('payment.success', function(response) {
                  // response.razorpay_payment_id
                  // response.razorpay_order_id
                })
                .on('payment.error', function(error) {
                  // display error to customer
                })
            })
            .catch(() => {
              // Google Pay is unavailable
              alert("not available")
            });
            /*razorpay.createPayment(paymentData, { gpay: true })
            .on('payment.success', function(response) {
              // response.razorpay_payment_id
              // response.razorpay_order_id
            })
            .on('payment.error', function(error) {
              // display error to customer
            })*/
        }
      });
    </script>
  </body>
</html>