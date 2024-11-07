@extends('layouts.aspirant')

@section('styles')  
    <meta http-equiv="refresh" content="25"> 
    <style type="text/css">
      /* Common button styles */
      .btn-custom {height: 60px !important;color: white !important;font-size: 16px;font-weight: bold;text-transform: uppercase;border: none;border-radius: 10px;transition: all 0.3s ease-in-out;width: 100%;}

      /* Hover effects */
      .btn-custom:hover {transform: scale(1.05);box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);}

      /* Randomized color classes */
      .btn-color-1 { background-color: #943DB9; }.btn-color-2 { background-color: #3D8AB9; }.btn-color-3 { background-color: #DF3F1F; }.btn-color-4 { background-color: #A99E19; }.btn-color-5 { background-color: #5CC52B; }

      /* Optional layout spacing */
      .card {padding: 20px;box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);border-radius: 15px;}
    </style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Button List</h6>
</nav>
@stop

@section('content')
<div class="container-fluid py-4">
      <div class="row">
         <div class="col-6 d-flex align-items-center">
             <h6 class="mb-0"></h6>
         </div>
             <div class="col-6 text-end">
                <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/dashboard')}}">Back</a>
              </div>
      </div>
    </div>
    <?php $j = 1; ?>
    @foreach($result as $key => $value)
        @if($j == 1)
            <div class="row mt-4">
        @endif
        
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <form action="{{ url('aspirant/plan/users_list/'.$value['buttonId']) }}" method="GET">
                    <input type="hidden" name="limit" value="{{ $value['limit'] }}" />
                    <input type="hidden" name="planCode" value="{{ $value['planCode'] }}" />
                    <input type="hidden" name="startId" value="{{ $value['firstId'] }}" />
                    <input type="hidden" name="endId" value="{{ $value['lastId'] }}" />
                    <!-- Assign a random color class from available options -->
                    <button type="submit" class="btn btn-custom {{ 'btn-color-' . rand(1, 5) }}">
                        {{ $value['buttonId'] }}
                    </button>
                </form>
            </div>
        </div>

        <?php $j++; ?>
        @if($j == 5)
            </div>
            <br>
            <?php $j = 1; ?>
        @endif
    @endforeach
</div>
@stop

@section('scripts')
@stop
