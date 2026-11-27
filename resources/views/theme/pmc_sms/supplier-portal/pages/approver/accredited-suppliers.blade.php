@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
    <!-- DataTables Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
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

        /* Compact Inline Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 28px;
            height: 15px;
            margin-bottom: 0;
            vertical-align: middle;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #dc3545;
            transition: .3s;
            border-radius: 15px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 11px;
            width: 11px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #28a745;
        }

        input:checked + .slider:before {
            transform: translateX(13px);
        }
    </style>
@endsection

@section('content')
    <section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1> Accredited Suppliers </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Accredited Suppliers</li>                      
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
                                <h2>Accredited Suppliers ({{$supplier_active->count() ?? 0}})</h2>
                            </div>
                            <div class="ml-auto bd-highlight mg-t-10">
                                <form class="form-inline" id="searchForm" method="GET">
                                    <div class="search-form mg-r-10">
                                        <input name="search" type="search" id="search" class="form-control" placeholder="Search by Name" value="{{ request('search') }}">
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="table-list mg-b-10">
                        <div class="table-responsive-lg">
                            <table id="accredited-suppliers-table" class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th scope="col" width="15%">Vendor Code</th>
                                        <th scope="col" width="25%">Company</th>                                    
                                        <th scope="col" width="15%">Date Established</th>
                                        <th scope="col" width="15%">Aging (Years)</th>
                                        <th scope="col" width="15%">Status</th>
                                        <th scope="col" width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($applicants as $applicant)
                                    <tr id="row{{$applicant->supplier_id}}" class="row_cb">
                                        <td><strong>{{ $applicant->code }}</strong></td>
                                        <td>
                                            <strong> {{ strtoupper($applicant->company_name) }} </strong> 
                                            @if($applicant->is_one_time == 1 && $applicant->apply_as_permanent == 0)
                                                &nbsp;&nbsp;<span class="badge badge-warning mr-2" style="background-color:purple; color: white; font-weight: 900;">ONE TIME SUPPLIER</span>
                                            @elseif($applicant->is_one_time == 1 && $applicant->apply_as_permanent == 1 && $applicant->apply_as_permanent_done == 1)
                                                &nbsp;&nbsp;<span class="badge badge-warning mr-2" style="background-color:purple; color: white; font-weight: 900;">APPLYING AS REGULAR SUPPLIER</span>
                                            @endif
                                        </td>
                                        <td data-order="{{ $applicant->date_established ? \Carbon\Carbon::parse($applicant->date_established)->timestamp : 0 }}">
                                            <strong> {{ $applicant->date_established ? \Carbon\Carbon::parse($applicant->date_established)->toFormattedDateString() : 'N/A' }} </strong>
                                        </td>               
                                        <td data-order="{{ $applicant->approved_date ? \Carbon\Carbon::parse($applicant->approved_date)->timestamp : 0 }}">
                                            {{-- <strong> {{ optional($applicant->approved_date) ? \Carbon\Carbon::parse($applicant->approved_date)->diffForHumans(now(), true, false, 1) : 'N/A' }} </strong> --}}
                                            <strong> {{ $applicant->approved_date ? \Carbon\Carbon::parse($applicant->approved_date)->diffInYears(now()) : 0 }} </strong>
                                        </td>            
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                @if($applicant->status === 'Inactive')
                                                    <span class="badge badge-danger mr-2 mb-0" style="font-size: 11px; padding: 4px 6px;">Inactive</span>
                                                    <form action="{{ route('approver.toggle-status', $applicant->supplier_id) }}" method="POST" style="display: inline-flex; align-items: center; margin: 0;" onsubmit="return confirm('Reactivate this supplier?');">
                                                        @csrf
                                                        <label class="switch mb-0" title="Click to Reactivate" style="margin: 0; display: inline-block; vertical-align: middle;">
                                                            <input type="checkbox" onchange="this.form.submit()">
                                                            <span class="slider"></span>
                                                        </label>
                                                    </form>
                                                @else
                                                    <span class="badge badge-success mr-2 mb-0" style="font-size: 11px; padding: 4px 6px;">Active</span>
                                                    <form action="{{ route('approver.toggle-status', $applicant->supplier_id) }}" method="POST" style="display: inline-flex; align-items: center; margin: 0;" onsubmit="return confirm('Disable this supplier?');">
                                                        @csrf
                                                        <label class="switch mb-0" title="Click to Disable" style="margin: 0; display: inline-block; vertical-align: middle;">
                                                            <input type="checkbox" checked onchange="this.form.submit()">
                                                            <span class="slider"></span>
                                                        </label>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <a href="{{route('sms.auth.profile.view',$applicant->supplier_id)}}" class="btn btn-sm btn-success">Profile</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th colspan="6" style="text-align: center;"> <p class="text-danger">No record found.</p></th>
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
                                {{ $applicants->appends(request()->query())->links() }}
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
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#accredited-suppliers-table').DataTable({
                "paging": false,
                "info": false,
                "searching": false,
                "order": [],
                "columnDefs": [
                    { "orderable": false, "targets": 5 }
                ]
            });
        });
    </script>
@endsection