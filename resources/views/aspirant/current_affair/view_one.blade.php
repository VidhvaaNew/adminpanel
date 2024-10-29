@extends('layouts.aspirant')

@section('styles')  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Current Affair</h6>
</nav>
@stop

@section('content')
<div class="row"> 
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Daily Current Affair</h6>
                <a class="btn btn-outline-primary btn-sm" href="{{ url('aspirant/exams/dashboard') }}">Back</a>
            </div>
            <div class="card-body">
                <form id="affairForm" class="mb-4">
                    <div class="mb-3">
                        <label for="date" class="form-label">Select Date</label>
                        <input type="text" id="date" class="form-control" placeholder="YYYY-MM-DD" required>
                    </div>
                    <div class="mb-3">
                        <label for="pwd" class="form-label">Password</label>
                        <input type="password" id="pwd" class="form-control" placeholder="Enter your password" required>
                    </div>
                    <button type="button" id="getDetail" class="btn btn-primary">Get Details</button>
                </form>
                <div class="affairCount">
                    <div class="row mb-2">
                        <div class="col text-start" style="padding-left: 15px;">
                            <p><strong>Number of Active Count in Tamil:</strong> <span id="active_count_tamil">0</span></p>
                        </div>
                        <div class="col text-start" style="padding-left: 15px;">
                            <p><strong>Number of Active Count in English:</strong> <span id="active_count_english">0</span></p>
                        </div>
                       
                    </div>
                    
                    <div class="row mb-2">
                    <div class="col" style="padding-right: 15px;">
                            <p><strong>Number of Inactive Count in English:</strong> <span id="inactive_count_english">0</span></p>
                        </div>
                        
                        <div class="col" style="padding-right: 10px;">
                            <p><strong>Number of Inactive Count in Tamil:</strong> <span id="inactive_count_tamil">0</span></p>
                        </div>
                    </div>

                    <div class="row">
                    <div class="col-6 d-flex justify-content-center">
                        <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold me-2 changeStatus" data-id="active">Active</button>
                        <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold changeStatus" data-id="inactive">In-Active</button>
                    </div>
                   </div>
                  

                </div>
            </div>
        </div>
    </div>
</div>


@stop

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
    
    @if(session()->has('Result'))
        <script>
            $(document).ready(function() {
                let result = @json(session('Result'));
                let options = {
                    title: result.Status ? 'Success!' : 'Error!',
                    message: result.Message,
                    position: 'center',
                    backgroundColor: result.Status ? '#28a745' : '#dc3545',
                    titleColor: '#ffffff',
                    messageColor: '#ffffff',
                };
                iziToast.show(options);
            });
        </script>
    @endif

    
    <script>
        $(document).ready(function() {
          
            $('.affairCount').hide();
            $('#date').datetimepicker({ format: 'YYYY-MM-DD' });


            $("#getDetail").click(function(e) {
                e.preventDefault();

                let date = $("#date").val();
                let pwd = $("#pwd").val();

                if (!date || !pwd) {
                    iziToast.error({
                        title: 'Error',
                        position: 'center',
                        message: "Both fields are required."
                    });
                    return;
                }

                $.ajax({
                    url: "{{ url('aspirant/exam/currentaffair/details') }}",
                    type: "POST",
                    dataType: "json",
                    data: { date, pwd, "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                      if(response.status == true){

                        $('.affairCount').show();

                      //Active & InactiveCount Tamil
                        $("#active_count_tamil").text(response.currentAffairCount.active_count_tamil);
                        $("#inactive_count_tamil").text(response.currentAffairCount.inactive_count_tamil);

                        //Active & InactiveCount English
                        $("#active_count_english").text(response.currentAffairCount.active_count_english);
                        $("#inactive_count_english").text(response.currentAffairCount.inactive_count_english);


                      }else{

                        iziToast.error({
                            title: 'Error!',
                            position: 'center',
                            message: response.Message
                        });
                      }
                    },
                    error: function(error) {
                        console.log("Error:", error);
                        iziToast.error({
                            title: 'Error!',
                            position: 'center',
                            message: "An error occurred. Please try again."
                        });
                    }
                });
            });
        });

          $('.changeStatus').click(function() {
           var buttonId = $(this).data('id'); // Get the data-id of the clicked button
   
           // You can add your logic here based on which button was clicked
           if (buttonId === 'active') {

            var status = 1;

           } else if (buttonId === 'inactive') {

            var status = 2;

           }

                let date = $("#date").val();
                let pwd = $("#pwd").val();

                if (!date || !pwd) {
                    iziToast.error({
                        title: 'Error',
                        position: 'center',
                        message: "Both fields are required."
                    });
                    return;
                }



           $.ajax({
                    url: "{{ url('aspirant/exam/currentaffair/statusChange') }}",
                    type: "POST",
                    dataType: "json",
                    data: {date, pwd, status, "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                      if(response.status == true){
                      //Active & InactiveCount Tamil
                        $("#active_count_tamil").text(response.currentAffairCount.active_count_tamil);
                        $("#inactive_count_tamil").text(response.currentAffairCount.inactive_count_tamil);

                        //Active & InactiveCount English
                        $("#active_count_english").text(response.currentAffairCount.active_count_english);
                        $("#inactive_count_english").text(response.currentAffairCount.inactive_count_english);

                        iziToast.success({
                               title: 'Success!',
                                           position: 'center',
                            message: response.message || "Operation completed successfully."
                            });
                      }else{
                        iziToast.error({
                            title: 'Error!',
                            position: 'center',
                            message: response.Message
                        });
                      }
                    },
                    error: function(error) {
                        console.log("Error:", error);
                        iziToast.error({
                            title: 'Error!',
                            position: 'center',
                            message: "An error occurred. Please try again."
                        });
                    }
                });

         });

    </script>
@stop
