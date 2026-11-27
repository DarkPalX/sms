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

        .badgy {
            cursor: default !important;
            height: 20px;
            padding: 12px;
            line-height: .2;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
@endsection

@section('content')
	
	<section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1> One-Time Suppliers </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">One-Time Suppliers</li>                      
            </ol>
        </div>
    </section>

	<section id="content">
        <div class="content-wrap">
            <div class="container clearfix">  

                {{-- <div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h2>One-Time Suppliers ({{$supplier_onetime->count() ?? 0}})</h2>
                        </div>
                        <div class="ml-auto bd-highlight mg-t-10">

                            <div class="d-flex justify-content-end align-items-center mt-2">
                                <form class="form-inline" id="searchForm">
                                    <div class="input-group">
                                        
                                        <input name="search" type="search" id="search" class="form-control"  placeholder="Search" value="{{ request('search') }}">
                                        <button class="btn filter" id="btnSearch"><i data-feather="search"></i></button>
                                    </div>

                                    <a href="{{ route('approver.onetime-suppliers.export') }}" class="btn btn-success">Export Excel</a>

                                </form>
                            </div>

                        </div>
                    </div>
                </div> --}}

                <div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h2>One-Time Suppliers ({{$supplier_onetime->count() ?? 0}})</h2>
                        </div>
                    </div>
                </div>

                {{-- SEARCH AND EXPORT START --}}
                <div class="row">
                    <div class="col-12 d-flex flex-wrap justify-content-end">
                        <form class="form-inline" id="searchForm">
                            <div class="input-group p-2">
                                <label class="p-2">From</label>
                                <input name="date_from" type="date" id="date_from" class="form-control" value="{{ request('date_from') }}">
                                <label class="p-2">to</label>
                                <input name="date_to" type="date" id="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="input-group">
                                <input name="search" type="search" id="search" class="form-control"  placeholder="Search" value="{{ request('search') }}">
                                <button class="btn filter" id="btnSearch" hidden><i data-feather="search"></i></button>
                            </div>
                            <div class="input-group p-2">
                                @if(request()->query())<a href="{{ route('approver.onetime-suppliers') }}" class="btn btn-transparent text-danger">❌</a>@endif
                                <button class="btn btn-primary">Generate</button>
                            </div>

                                    <a href="{{ route('approver.onetime-suppliers.export') }}" class="btn btn-success">Export Excel</a>

                        </form>
                    </div>
                </div>
                {{-- SEARCH AND EXPORT END --}}

                <div class="col-md-12">
	                <div class="table-list mg-b-10">
	                    <div class="table-responsive-lg">
	                        <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
	                            <thead>
	                            <tr>
	                                <th scope="col" width="50%">Company</th>
                                    <th scope="col" width="15%">Date Established</th>
	                                <th scope="col" width="15%">Status</th>
                                    <th scope="col" width="20%">Action</th>
	                            </tr>
	                            </thead>
	                            <tbody>
	                            @forelse($applicants as $applicant)
	                                <tr id="row{{$applicant->supplier_id}}" class="row_cb">

	                                    <td>
                                            <strong> {{ strtoupper($applicant->company_name) }} </strong>
                                            @if($applicant->is_one_time == 1 && $applicant->apply_as_permanent == 0)
                                                &nbsp;&nbsp;
                                                <span class="badge badge-warning mr-2" style="background-color:purple; color: white; font-weight: 900;">ONE TIME SUPPLIER</span>
                                            @elseif($applicant->is_one_time == 1 && $applicant->apply_as_permanent == 1 && $applicant->apply_as_permanent_done == 1)
                                                &nbsp;&nbsp;
                                                <span class="badge badge-warning mr-2" style="background-color:purple; color: white; font-weight: 900;">APPYLING AS REGULAR SUPPLIER</span>
                                            @endif
                                        </td>
                                        <td style="font-size: 14px; opacity: .8;">
                                            <strong><i>{{ \Carbon\Carbon::parse($applicant->date_established)->toFormattedDateString() }}</i></strong>
                                        </td>
	                                    <td>
                                            <button class="badgy btn @if($applicant->status == 'Active') btn-primary @else btn-danger @endif">
                                                {{ $applicant->status }}
                                            </button>
                                        </td>
                                        <td class="text-left">
                                            <a href="{{route('sms.auth.profile.view',$applicant->supplier_id)}}" class="btn btn-success" style="margin-right: 6px; font-size: 14px;" title="View Profile">
                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
                                                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                </svg>
                                                Profile
                                            </a>
                                            <a hidden href="#" class="btn btn-info" style="font-size: 14px;" title="Convert to Standard Supplier">
                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
                                                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.651 7.65a7.131 7.131 0 0 0-12.68 3.15M18.001 4v4h-4m-7.652 8.35a7.13 7.13 0 0 0 12.68-3.15M6 20v-4h4"/>
                                                </svg>
                                                Convert
                                            </a>
                                        </td>
	                                </tr>

	                            @empty
	                                <tr>
	                                    <th colspan="5" style="text-align: center;"> <p class="text-danger">No record found.</p></th>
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
        	                    @if ($applicants->firstItem() == null)
        	                        <p class="tx-gray-400 tx-12 d-inline">{{__('common.showing_zero_items')}}</p>
        	                    @else
        	                        <p class="tx-gray-400 tx-12 d-inline">Showing {{($applicants->firstItem() ?? 0)}} to {{($applicants->lastItem() ?? 0)}} of {{$applicants->total()}} items</p>
        	                    @endif
        	                </div>
        	            </div>
        	            <div class="col-md-6">
        	                <div class="text-md-right float-md-right mg-t-5">
        	                    {{ $applicants->appends((array) $filter)->links() }}
        	                </div>
        	            </div>
                    </div>

                </div>


            </div>

            </div>
        </div>
    </section>

    <div class="modal effect-scale" id="send-message" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Message Supplier Directly</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="to">To</label>
                        <input type="text" name="to" id="to" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" rows="5" id="message"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success" id="btnSend">Send</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('pagejs')
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js') }}"></script>
    <script type="text/javascript" src="{{ asset('theme/pmc_sms/supplier-portal/include/fileupload/image-uploader.min.js') }}"></script>
@endsection