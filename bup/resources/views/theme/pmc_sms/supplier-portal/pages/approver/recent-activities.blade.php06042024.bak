@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/custom.css') }}" type="text/css" />

    <style type="text/css">
        
        .page-item.active .page-link, .page-link:hover, .page-link:focus {
            background: #007bff !important;
            border-color: #007bff !important;
        }

        .page-link {
            background: #ffffff !important;
            border-color: #ffffff !important;
        }

    </style>
@endsection

@section('content')
    
    <section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1>Welcome to Dashboard </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>                      
            </ol>
        </div>
    </section>

    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">  

                <div class="col-md-12">

                <div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h3> Last login {{ \Carbon\Carbon::parse(auth()->user()->last_login_aat)->diffForHumans() }} <small><i> using {{ auth()->user()->browser_type }}</i></small> </h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="table-list mg-b-10">

                        <div class="row">

                            <div class="col-md-3">
                                <div class="card">

                                    <div class="card-header">

                                        <h5 class="card-title text-center" style="margin-bottom: 0 !important;"><a href="{{ route('approver.upcoming-approval') }}">Upcoming</a></h5>
                                        
                                    </div>

                                    <div class="card-body">

                                        <h1 class="card-title text-center">
                                            {{ $upcoming }}
                                        </h1>
                                        
                                    </div>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card">

                                    <div class="card-header">

                                        <h5 class="card-title text-center" style="margin-bottom: 0 !important;"><a href="{{ route('approver.dashboard') }}">For Approval</a></h5>
                                        
                                    </div>

                                    <div class="card-body">

                                        <h1 class="card-title text-center">
                                            {{ $pendings }}
                                        </h1>
                                        
                                    </div>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card">

                                    <div class="card-header">

                                        <h5 class="card-title text-center" style="margin-bottom: 0 !important;">Approved</h5>
                                        
                                    </div>

                                    <div class="card-body">

                                        <h1 class="card-title text-center">
                                            {{ $approves }}
                                        </h1>
                                        
                                    </div>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card">

                                    <div class="card-header">

                                        <h5 class="card-title text-center" style="margin-bottom: 0 !important;">Rejected</h5>
                                        
                                    </div>

                                    <div class="card-body">

                                        <h1 class="card-title text-center">
                                            {{ $rejects }}
                                        </h1>
                                        
                                    </div>                                   
                                </div>
                            </div>
                            
                        </div>

                        <br>

                        <div class="row">

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">

                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Recent Actions</h5>
                                        
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        @forelse($approval_history as $history)
                                            @php 
                                                $approval = $history->approval; 
                                                $supplier = \App\User::find($approval->supplier_id); 
                                            @endphp
                                            <li class="list-group-item"> <a href="{{ route('sms.auth.profile.view', $approval->supplier_id) }}"> {{ $supplier->supplier_details->company_name }} </a> (<strong> {{ $history->action }} </strong>) - {{ $history->remarks }} <br> 
                                            <span class="float-right"><i>{{ \Carbon\Carbon::parse($history->created_at)->diffForHumans() }}</i></span>
                                            </li>
                                        @empty
                                            <li class="list-group-item"> No History Found </li>
                                        @endforelse
                                    
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">

                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Latest movements from your previously approved suppliers</h5>
                                        
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        @forelse($approval_history as $history)
                                            @php 
                                                $recent_changes = \App\SupplierModels\ApprovalHistory::where('approval_id', $history->approval_id)->where('id', '>', $history->id)
                                                ->latest()
                                                ->first();                                             
                                            @endphp
                                            <li class="list-group-item">
                                                @if($recent_changes)
                                                    @php
                                                        $approval = $recent_changes->approval; 
                                                        $supplier = \App\User::find($approval->supplier_id); 
                                                        $approver = \App\User::find($recent_changes->user_id);
                                                    @endphp 
                                                    <p> <a href="{{ route('sms.auth.profile.view', $approval->supplier_id) }}">{{ $supplier->supplier_details->company_name }} </a> (<strong>{{ $approver->username }} - {{ $recent_changes->action }} </strong>) - {{ $recent_changes->remarks }} <br>
                                                        <span class="float-right"><i>{{ \Carbon\Carbon::parse($recent_changes->created_at)->diffForHumans() }}</i></span>
                                                @else
                                                    @php
                                                        $supplier = \App\User::find($history->approval->supplier_id); 
                                                    @endphp
                                                    <p> <a href="{{ route('sms.auth.profile.view', $history->approval->supplier_id) }}"> {{ $supplier->supplier_details->company_name }} </a> has no updates <br> 
                                                        <span class="float-right"><i>last action: {{ \Carbon\Carbon::parse($history->created_at)->diffForHumans() }}</i></span></p>
                                                @endif
                                            </li>                                            
                                        @empty
                                            <li class="list-group-item"> No History Found </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">

                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Newly Accredited Suppliers</h5>
                                        
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        @forelse($newly_accredited as $accredited)
                                            @php
                                                $approval = $accredited->approval; 
                                                $supplier = \App\User::find($approval->supplier_id); 
                                            @endphp 
                                            <li class="list-group-item"><a href="{{ route('sms.auth.profile.view', $approval->supplier_id) }}"> {{ $supplier->supplier_details->company_name }} </a> - <i>{{ \Carbon\Carbon::parse($accredited->created_at)->diffForHumans() }}</i> </li>
                                        @empty
                                            <li class="list-group-item"> No Accredited Supplier Found </li>
                                        @endforelse                                       
                                    </ul>
                                </div>
                            </div>
                            
                        </div>

                    </div>
                </div>

            </div>

            </div>
        </div>
    </section>


@endsection


@section('pagejs')
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js') }}"></script>
    <script type="text/javascript" src="{{ asset('theme/pmc_sms/supplier-portal/include/fileupload/image-uploader.min.js') }}"></script>

    <script>

        jQuery(document).ready( function($){

            $('.send-m').click(function(){
                
                $('#send-message').modal('show');
                $('#to').val($(this).data('to'));

            });

            $('#btnSend').click(function() {

                var data = {
                    to : $('#to').val() ,
                    from: "{!! auth()->user()->email !!}" ,
                    message: $('#message').val()
                };

                sendMessage(data);

            });

        });
        
        function sendMessage(data) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: data,
                type: "POST",
                url: "{{ route('approver.message') }}",
               
                success: function(r) {

                    if(r.status=="success")
                    {
                        alert(r.message);
                        $('#to').val("");
                        $('#message').val("");
                        $('#send-message').modal('hide');
                    }

                }
            });

        }       

    </script>
@endsection