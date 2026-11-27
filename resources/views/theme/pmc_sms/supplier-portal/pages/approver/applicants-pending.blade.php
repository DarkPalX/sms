@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/custom.css') }}" type="text/css" />

    
    
    <link href="{{ asset('theme/pmc_sms/supplier-portal/css/new/bootstrap.min.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('theme/pmc_sms/supplier-portal/css/new/all.min.css') }}" rel="stylesheet"> --}}

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    

    <style type="text/css">
        :root {
            --bg-light: #f8f9fa;
            --status-green: #28a745;
            --status-yellow: #ffc107;
            --status-red: #dc3545;
            --status-grey: #adb5bd;
            --border-color: #e9ecef;
        }

        body { background-color: var(--bg-light); font-family: 'Inter', sans-serif; }

        /* Card & Table Styling */
        .tracker-card { border: none; border-radius: 12px; overflow: hidden; }
        .table thead th { 
            background-color: #fff; 
            text-transform: uppercase; 
            font-size: 0.75rem; 
            letter-spacing: 1px; 
            color: #6c757d;
            border-bottom: 2px solid var(--border-color);
            padding: 1.2rem;
        }

        /* Modern Status Icons */
        .status-cell { position: relative; width: 120px; }
        
        /* The Connector Line */
        .status-cell::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border-color);
            z-index: 1;
        }

        /* Icon Styling - Forced Colors */
        .status-icon {
            position: relative;
            z-index: 2;
            background: #fff;
            padding: 4px;
            border-radius: 50%;
            font-size: 1.25rem;
            transition: transform 0.2s ease;
        }
        
        .status-icon:hover { transform: scale(1.2); }

        /* Specific Status Colors !important to override defaults */
        .status-approved i { color: var(--status-green) !important; }
        .status-current i { color: var(--status-yellow) !important; text-shadow: 0 0 8px rgba(255, 193, 7, 0.4); }
        .status-hold i { color: var(--status-red) !important; }
        .status-disapproved i { color: var(--status-grey) !important; }
        .status-pending i { color: #dee2e6 !important; }

        /* Action Buttons */
        .btn-action {
            border-radius: 8px;
            transition: all 0.2s;
            margin: 0 2px;
        }
        
        .btn-view { color: #0d6efd; background: rgba(13, 110, 253, 0.1); border: none; }
        .btn-print { color: #6c757d; background: rgba(108, 117, 125, 0.1); border: none; }
        .btn-cancel { color: #dc3545; background: rgba(220, 53, 69, 0.1); border: none; }
        
        .btn-action:hover { transform: translateY(-2px); filter: brightness(0.9); }


        /* FOR PAGINATION */
        /* Force Bootstrap styling for Laravel's default pagination */
        .pagination { display: flex !important; list-style: none !important; padding: 0 !important; margin: 0 !important; }
        .pagination li { display: inline-block !important; margin: 0 2px !important; }
        .pagination li a, .pagination li span {
            padding: 6px 12px !important;
            border: 1px solid #dee2e6 !important;
            color: #007bff !important;
            text-decoration: none !important;
            background-color: #fff !important;
            border-radius: 4px !important;
            font-size: 14px !important;
        }
        .pagination li.active span { background-color: #007bff !important; color: white !important; border-color: #007bff !important; }
        .pagination li.disabled span { color: #6c757d !important; cursor: not-allowed !important; }
        
        /* Shrink giant SVG arrows */
        .pagination svg { width: 16px !important; height: 16px !important; vertical-align: middle !important; }
        
        /* Hide the extra text Laravel's Tailwind view adds */
        nav div.hidden { display: none !important; }
        nav div.flex-1 { display: none !important; }
        /* END FOR PAGINATION */



        
        .page-item.active .page-link, .page-link:hover, .page-link:focus {
            background: #007bff !important;
            border-color: #007bff !important;
        }

        .page-link {
            background: #ffffff !important;
            border-color: #ffffff !important;
        }


        div#profile.modal.effect-scale.show {
            z-index: 999999999;
        }

        .isClassic {
            border-radius: 10px;
            background-color: #278100;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #ffffff;
        }

    </style>
@endsection

@section('content')
	
	<section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1> Pending Applicants </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pending Applicants</li>                      
            </ol>
        </div>
    </section>

	<section id="content">
        <div class="content-wrap">
            <div class="container clearfix">  

                <div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h2>Pending Applications ({{$applicants->count() ?? 0}})</h2>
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
                            <div class="input-group p-1">
                                @if(request('search'))<a href="{{ route('approver.applications-pending') }}" class="btn btn-transparent text-danger"><i class="fa fa-times"></i></a>@endif
                                <button class="btn btn-primary">Generate</button>
                            </div>

                            <a href="{{ route('approver.applications-pending.export') }}" class="btn btn-success">Export Excel</a>

                        </form>
                    </div>
                </div>
                {{-- SEARCH AND EXPORT END --}}

                <div class="col-md-12">

                    <div class="row d-flex justify-content-end px-3">
                        <!-- w-auto prevents the button from stretching to full width -->
                        <button type="button" id="tableToggle" class="btn btn-secondary btn-sm w-auto mb-2">
                            <i id="toggleIcon" class="fa fa-users"></i> 
                        </button>
                    </div>

                    <div class="detail-table">
                        <div class="table-list mg-b-10">
                            <div class="table-responsive-lg">
                                <table class="table align-middle mb-0" style="width:100%;">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Contact Person</th>
                                        <th>Designation</th>
                                        <th>Status</th>
                                        <th width="15%">Applied Date</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($applicants as $applicant)

                                        <tr id="row{{$applicant->id}}" class="row_cb">

                                            <td>{{ strtoupper($applicant->name) }}
                                                <br>
                                                <span class="{{ $applicant->contact_person != 'Admin' ? '' : 'isClassic'}}">
                                                    {{ $applicant->contact_person != 'Admin' ? '' : 'From Classic'}}
                                                </span>
                                            </td>
                                            <td>{{ $applicant->contact_person }} </td>
                                            <td>{{ $applicant->designation }} </td>
                                            <td>{{ $applicant->status }} </td>
                                            <td>
                                                {{ $applicant->created_at->toFormattedDateString() }} <br> 
                                                ({{ $applicant->created_at->diffForHumans() }})
                                            </td>
                                            <td>
                                                <button class="btn btn-primary send-m" onclick="show_profile({{$applicant->id}});">View Application Details</button>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <th colspan="7" style="text-align: center;"> <p class="text-danger">No record found.</p></th>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <div class="approver-table" style="display: none">
                        <div class="card tracker-card shadow-sm">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0" id="docTable">
                                    <thead>
                                        <tr>
                                            <th scope="col" width="21%">Company</th>
                                            <th scope="col" width="7%" class="text-center">MCD</th>
                                            <th scope="col" width="7%" class="text-center">Accounting</th>
                                            <th scope="col" width="7%" class="text-center">ABD</th>
                                            <th scope="col" width="7%" class="text-center">RCV</th>
                                            <th scope="col" width="2%" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($applicants as $applicant)
                                            @php
                                                $approver_seq = \App\SupplierModels\ApproverSteps::where('approval_id', $applicant->approval_id)->get();
                                                $curr_app = \App\SupplierModels\ApproverSteps::where('approval_id', $applicant->approval_id)
                                                    ->where('is_current', 1)->first();
                                            @endphp

                                            {{-- @if(!$applicant->approval)
                                                @continue
                                            @endif --}}

                                            <tr class="row_cb">
                                            {{-- <tr id="row{{$applicant->approval->supplier->id}}" class="row_cb"> --}}
                                                {{-- Company --}}
                                                <td class="ps-4">
                                                    <div class="d-flex justify-content-between align-items-start border-0">
                                                        <!-- Left Side: Company Name -->
                                                        <div>
                                                            <div>
                                                                {{ strtoupper($applicant->name) }}
                                                            </div>
                                                        </div>

                                                        <!-- Right Side: Uniform Width Badges -->
                                                        <div class="text-end">
                                                            @php
                                                                // Using a style variable to keep the badges uniform
                                                                $badgeStyle = "min-width: 45px; display: inline-block; text-align: center; font-size: 0.7rem; font-weight:700;";
                                                            @endphp

                                                            {{-- @if(!is_null($applicant->approval))
                                                                <span class="badge bg-primary ms-1 p-1" style="{{ $badgeStyle }}">
                                                                    {{ $applicant->approval->supplier_details->code }}
                                                                </span>
                                                            @else
                                                                <span class="badge bg-success ms-1 p-1" style="{{ $badgeStyle }}">
                                                                    NEW
                                                                </span>
                                                            @endif --}}

                                                            {{-- <span class="badge ms-1 p-1" style="background-color:purple; color:white; {{ $badgeStyle }}"> 
                                                                REGULAR 
                                                            </span> --}}

                                                            {{-- @if($applicant->approval->supplier_details->is_one_time == 1 && $applicant->approval->supplier_details->apply_as_permanent == 0)
                                                                <span class="badge ms-1 p-1" style="background-color:purple; color:white; {{ $badgeStyle }}"> 
                                                                    ONE TIME 
                                                                </span>
                                                            @elseif($applicant->approval->supplier_details->is_one_time == 1 && $applicant->approval->supplier_details->apply_as_permanent == 1)
                                                                <span class="badge ms-1 p-1" style="background-color:purple; color:white; {{ $badgeStyle }}"> 
                                                                    REGULAR 
                                                                </span>
                                                            @endif --}}
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="status-cell text-center" data-status="current" title="Pending"></td>


                                                {{-- Approval sequence --}}
                                                @php
                                                    $maxCols = 3; // total columns before Action
                                                    $filledCols = 0;
                                                @endphp

                                                @foreach($approver_seq as $seq)
                                                    @php $filledCols++; @endphp
                                                    @if($seq->sequence <= $curr_app->sequence)
                                                        @if($seq->status == 'Approved')
                                                            <td class="status-cell" data-status="approved" title="Approved"></td>
                                                        @elseif($seq->status == 'Hold')
                                                            <td class="status-cell" data-status="hold" title="On Hold"></td>
                                                        @elseif($seq->status == 'Pending')
                                                            <td class="status-cell text-center" data-status="current" title="In Progress"></td>
                                                        @else
                                                            <td class="status-cell" data-status="hold" title="Rejected"></td>
                                                        @endif
                                                    @else
                                                        <td></td>
                                                    @endif
                                                @endforeach

                                                @for($i = $filledCols; $i < $maxCols; $i++)
                                                {{-- <td class="status-cell" data-status="current" title="In Progress"></td> --}}
                                                    <td class="text-center"><small style="font-size: 7px; color: #aebbc5;">N/A</small></td>
                                                @endfor

                                                {{-- Action Buttons --}}
                                                <td style="display:flex; justify-content:center; align-items:center; gap:5px;">
                                                    <button onclick="show_profile({{$applicant->id}});" class="btn btn-action btn-view">
                                                        <i class="icon-user"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <th colspan="10" style="text-align:center;">
                                                    <p class="text-danger">No record found.</p>
                                                </th>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                   
	            </div>



                <div class="col-md-12">
                    <div class="row align-items-center" style="margin-top: 15px;">
                        <!-- Showing text -->
                        <div class="col-md-6">
                            @if ($applicants->firstItem())
                                <span class="text-muted small">Showing {{ $applicants->firstItem() }} to {{ $applicants->lastItem() }} of {{ $applicants->total() }}</span>
                            @else
                                <span class="text-muted small">Showing 0 items</span>
                            @endif
                        </div>

                        <!-- Pagination links -->
                        <div class="col-md-6 d-flex justify-content-end">
                            {{-- Force use of the built-in Bootstrap-4 view which is compatible with Bootstrap 5 --}}
                            {{ $applicants->appends((array) $filter)->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                
            </div>

            </div>
        </div>
    </section>

    <div class="modal effect-scale" id="profile" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" id="profile_body">
                
            </div>
        </div>
    </div>

    <div class="modal effect-scale" id="remarkss" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    
                    <div class="col-md-12">
                        
                        <input type="hidden" id="hidden_action" />
                        <label> Remarks : </label>
                        <textarea id="remark_field" class="form-control" rows="5"></textarea>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success" onclick="sendWithRemarks();">Send</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                </div>

            </div>
        </div>
    </div>

@endsection


@section('pagejs')
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js') }}"></script>
    <script type="text/javascript" src="{{ asset('theme/pmc_sms/supplier-portal/include/fileupload/image-uploader.min.js') }}"></script>

    <script type="text/javascript">
        
        function show_profile(i){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: { supplier: i},
                type: "get",
                url: "{{ route('supplier-applicants.profile') }}"+'/'+i,
               
                success: function(r) {
                    $('#profile_body').html(r);
                    $('#profile').modal('show');
                }
            });
            
        }

        function showRemarksField(e) {

            $('#remark_field').val("");
            var action = e.text.trim();
            $('#profile').modal('hide');
            $('#remarkss').modal('show');        

            $('#hidden_action').val(action);    

        }

        $(document).on('click', '#one-time', function() {
            if($(this).is(':checked')) {
                $('#is_one_time').val('1');
            } else {
                $('#is_one_time').val(null);
            }
        });

        function sendWithRemarks() {

            var remarks = $('#remark_field').val().trim();
            var action = $('#hidden_action').val();

            if(remarks.length < 1 || remarks == "") {
                alert('remarks is required');
                return false;
            } 

            $('#remarks_hidden').val(remarks);
            $('#action_hidden').val($());
            $('#is_one_time').val();
            $('#approve_form').submit();            

        }

    </script>
    
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/new/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/new/bootstrap.bundle.min.js') }}"></script>

    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}

    <script>
        $(document).ready(function() {
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            $('.status-cell').each(function() {
                const status = $(this).data('status');
                let iconHtml = '';
                let wrapperClass = '';

                switch(status) {
                    case 'approved':
                        iconHtml = '<i class="fa-solid fa-circle-check"></i>';
                        wrapperClass = 'status-approved';
                        break;
                    case 'current':
                        iconHtml = '<i class="fa-solid fa-circle-dot fa-fade"></i>';
                        wrapperClass = 'status-current';
                        break;
                    case 'hold':
                        iconHtml = '<i class="fa-solid fa-circle-exclamation"></i>';
                        wrapperClass = 'status-hold';
                        break;
                    case 'disapproved':
                        iconHtml = '<i class="fa-solid fa-circle-xmark"></i>';
                        wrapperClass = 'status-disapproved';
                        break;
                    default:
                        iconHtml = '<i class="fa-regular fa-circle"></i>';
                        wrapperClass = 'status-pending';
                }
                
                $(this).html(`<div class="status-icon ${wrapperClass}">${iconHtml}</div>`);
            });
        });
    </script>
    <script>
        document.getElementById('tableToggle').addEventListener('click', function() {
            const detailTable = document.querySelector('.detail-table');
            const approverTable = document.querySelector('.approver-table');
            const icon = document.getElementById('toggleIcon');
            const text = document.getElementById('toggleText');

            if (detailTable.style.display === "none") {
                // Show Detail Table
                detailTable.style.display = "block";
                approverTable.style.display = "none";
                
                // Change Icon/Text
                icon.className = "fa fa-users";
            } else {
                // Show Approver Table
                detailTable.style.display = "none";
                approverTable.style.display = "block";
                
                // Change Icon/Text
                icon.className = "fa fa-table";
            }
        });
    </script>

@endsection