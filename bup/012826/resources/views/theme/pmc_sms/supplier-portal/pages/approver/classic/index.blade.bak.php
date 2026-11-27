@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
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
            <h1> Suppliers From Classic  </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Suppliers From Classic</li>                      
            </ol>
        </div>
    </section>

    <!-- alert message here -->
    @if (\Session::has('success'))
        <div class="alert alert-success mx-auto mt-2" style="width: 80%;">
            <ul style="margin: 0; padding: 0px 10px;">
                <li style="list-style: none;">{!! \Session::get('success') !!}</li>
            </ul>
        </div>
    @endif
    
    <section id="content">
        <div class="content-wrap">
            <div class="container clearfix">  

            	<div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h5>Suppliers From Classic ( {{ $suppliers->total() }} )</h5>
                        </div>
                        <div class="ml-auto bd-highlight mg-t-10">
                            <form class="form-inline" id="searchForm">
                                <div class="search-form mg-r-10">
                                    <input name="search" type="search" id="search" class="form-control"  placeholder="Search by Name">
                                    <button class="btn filter" id="btnSearch"><i data-feather="search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- <div class="float-right" style="margin-left: 14px;">
                    <button class="btn btn-info" id="upload-classic"> Upload Classic Data </button>
                </div> --}}
                <div class="float-right">
                	<button class="btn btn-primary" id="upload-pioneer"> Upload Classic Data </button>
                </div>

                <div class="clearfix"></div>


                <div class="col-md-12">
                    <div class="table-list mg-b-10">
                        <div class="table-responsive-lg">
                            <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
                                <thead>
                                <tr>
                                    <th scope="col" width="30%">Company</th>
                                    <th scope="col" width="25%">Vendor Code</th>
                                    <th scope="col" width="20%">Date Entered</th>
                                    <th scope="col" width="10%">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($suppliers as $supplier)
                                    <tr id="row{{$supplier->supplier_id}}" class="row_cb">
                                        <td><strong> {{ strtoupper($supplier->company_name) }} </strong></td>
                                        <td><strong> {{ strtoupper($supplier->code) }} </strong></td>
                                        <td><strong> {{ \Carbon\Carbon::parse($supplier->created_at)->toFormattedDateString() }}
                                        </strong></td>
                                        <td class="text-left d-flex justify-content-between">
                                            <a target="_blank" href="{{route('sms.auth.profile.view',$supplier->supplier_id)}}" class="btn btn-success">Profile</a>

                                            <span {{$supplier->country?'hidden':''}} class="send-update" style="border: 1px solid #e1e1e1 !important; border-radius: 8px; padding: 6px; position: relative; animation: anishadow 1s infinite; cursor: pointer; background-color: white;" title="Send Email" data-supplierId="{{$supplier->supplier_id}}" data-sendTo="{{$supplier->supplier->email}}">
                                                <svg height="20px" width="20px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="green" viewBox="0 0 24 24">
                                                    <path d="M2.038 5.61A2.01 2.01 0 0 0 2 6v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6c0-.12-.01-.238-.03-.352l-.866.65-7.89 6.032a2 2 0 0 1-2.429 0L2.884 6.288l-.846-.677Z"/>
                                                    <path d="M20.677 4.117A1.996 1.996 0 0 0 20 4H4c-.225 0-.44.037-.642.105l.758.607L12 10.742 19.9 4.7l.777-.583Z"/>
                                                </svg>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th colspan="5" style="text-align: center;"> <p class="text-danger">No records found.</p></th>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mg-t-5">
                                @if ($suppliers->firstItem() == null)
                                    <p class="tx-gray-400 tx-12 d-inline">{{__('common.showing_zero_items')}}</p>
                                @else
                                    <p class="tx-gray-400 tx-12 d-inline">Showing {{($suppliers->firstItem() ?? 0)}} to {{($suppliers->lastItem() ?? 0)}} of {{$suppliers->total()}} items</p>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-right float-md-right mg-t-5">
                                {{ $suppliers->appends((array) $filter)->links() }}
                            </div>
                        </div>
                    </div>

                </div>


            </div>
        </div>
    </section>

    <div class="modal effect-scale" id="classic-data" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Upload Classic Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
  					<form action="{{ route('approver.classic-post-data') }}" method="POST" 
  						id="classic-form" enctype="multipart/form-data" >
  						@csrf 
	                	<input type="file" name="classic" id="classic" />
	                </form>
                </div>                    

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-danger btn-upload-classic-data">Upload</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal effect-scale" id="pioneer-data" tabindex="-1" role="dialog" aria-labelledby="PioneersModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="PioneersModal">Upload Classic Data</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('approver.pioneer-post-data') }}" method="POST" 
                        id="pioneer-form" enctype="multipart/form-data" >
                        @csrf 
                        <input type="file" name="pioneer" id="pioneer" />
                    </form>
                </div>                    

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success btn-upload-pioneer-data">Upload</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Send Email for needed updates modal -->
    <div class="modal effect-scale" id="send-update-modal" tabindex="-1" role="dialog" aria-labelledby="sendLoginModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sendLoginModal">Send Email to Suppplier
                        <br/>
                        <small>Sent an email to supplier to inform them to update details.</small>
                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="send-to">To</label>
                        <input type="text" name="send-to" id="send-to" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" rows="6" id="login-msg" style="font-size: 14px;">Your profile information needs updating. Kindly review and update your supplier account details. Thank you for your cooperation.</textarea>
                    </div>
                    <input type="hidden" id="supplier_id_value" name="supplier_id_value" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success" id="btnSendUpdates">Send</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification email response message -->
    <div class="modal effect-scale" id="send-update-response" tabindex="-1" role="dialog" aria-labelledby="sendLoginResponseModall" role="document">
            <div class="modal-content" style="border-top: 8px solid green;">
                <div class="modal-body d-flex flex-column justify-content-center align-items-center">
                    
                    <div class="w-100 py-4" style="font-size: 18px; font-weight: 600; text-align: center;">
                        <span>Email Successfully Sent!</span>
                    </div>

                    <button type="button" class="btn btn-success" data-dismiss="modal" aria-label="Close" style="width: 120px; font-weight: 500; margin-bottom: 18px;">
                        <span aria-hidden="true">Okay!</span>
                    </button>

                </div>
            </div>
        </div>
    </div>

@endsection


@section('pagejs')
	
	<script type="text/javascript">
		
		$(document).on('click', '#upload-classic', function(){

			$('#classic-data').modal('show');

		});

		$(document).on('click', '.btn-upload-classic-data', function (){

			$('#classic-form').submit();

		});

        $(document).on('click', '#upload-pioneer', function(){

            $('#pioneer-data').modal('show');

        });

        $(document).on('click', '.btn-upload-pioneer-data', function (){

            $('#pioneer-form').submit();

        });

        jQuery(document).ready( function($){

            $('.send-update').click(function(){
                $('#send-update-modal').modal('show');
                $('#send-to').val($(this).attr('data-sendTo'));
                $('#supplier_id_value').val($(this).attr('data-supplierId'));
            });

            $('#btnSendUpdates').click(function() {

                var data = {
                    to : $('#send-to').val() ,
                    from: "{!! auth()->user()->email !!}",
                    msg: $('#login-msg').val(),
                    supplier_id: $('#supplier_id_value').val(),
                }; 

                sendLoginMessage(data);

            });

        });

        function sendLoginMessage(data) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: data,
                type: "POST",
                url: "{{ route('approver.send-update-message') }}",
               
                success: function(r) {

                    if(r.status=="success")
                    {
                        // alert(r.message);
                        $('#send-update-response').modal('show');
                        $('#send-to').val("");
                        $('#login-msg').val("");
                        $('#supplier_id_value').val("");
                        $('#send-update-modal').modal('hide');
                    }

                }
            });

        }       

    </script>
@endsection