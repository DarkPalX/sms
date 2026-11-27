@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/custom.css') }}" type="text/css" />
    <style type="text/css">
        .border-tubular {
            margin-left: 4px;
            border-radius: 8px;
            opacity: .8;
            font-size: 12px;
            font-weight: 600;
        }
        .scroll-style::-webkit-scrollbar {
            width: 8px;
        }
        .scroll-style::-webkit-scrollbar-track {
            background-color: transparent;
            width: 8px;
        }
        .scroll-style::-webkit-scrollbar-thumb {
            background-color: #333333;
            border-radius: 50px;
        }
    </style>
@endsection

@section('content')
	
	<section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1> Generate Report </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Generate Report</li>                      
            </ol>
        </div>
    </section>

	   <section id="content">
            <div class="content-wrap pt-0">
                <div class="clearfix">  

                    <div class="col-md-12">

                    <div class="filter-buttons">
                        <div class="d-flex" style="padding: 14px">
                            <div class="d-flex align-items-center justify-content-between w-100 p-2" style="border-radius: 8px; border: 1px solid #e1e1e1;">
                                <form id="export_report" action="{{ route('evaluator.generate-report-with-filter') }}" method="post" class="d-flex" style="margin: 0;">

                                    <div class="form-group" style="margin-bottom: 0px; padding-left: 10px; margin-right: 10px;" class="d-flex">
                                        <label for="report_filter">Filter</label>
                                        <select class="form-select border-tubular" id="report_filter" name="report_filter" style="padding: 10px; cursor: pointer; border-color: #bfbfbf;">
                                            <option value="Active">Accredited Suppliers</option>
                                            <option value="Upcoming">On Going Suppliers</option>
                                            <option value="Rejected">Rejected Suppliers</option>
                                            <option value="is_one_time">One-Time Suppliers</option>
                                        </select>
                                    </div>

                                    <div class="form-group d-flex" style="margin-bottom: 0px; padding-left: 20px; margin-right: 16px;">
                                        <div>
                                            <small><i>(Applied Date)</i></small>
                                            <label for="date_from">From</label>
                                            <input type="date" class="border-tubular" id="date_from" name="date_from" style="padding: 8px 10px; border-color: #bfbfbf;">
                                        </div>
                                        <div class="pl-2">
                                            <label for="date_to">To</label>
                                            <input type="date" class="border-tubular" id="date_to" name="date_to" style="padding: 8px 10px; border-color: #bfbfbf;">
                                        </div>
                                    </div>

                                    
                                    <button class="btn btn-primary" type="submit">
                                       <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
                                         <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.651 7.65a7.131 7.131 0 0 0-12.68 3.15M18.001 4v4h-4m-7.652 8.35a7.13 7.13 0 0 0 12.68-3.15M6 20v-4h4"/>
                                       </svg>
                                        Generate
                                    </button>

                                    @csrf
                                </form>

                                <form id="export_report" action="{{ route('export.report_csv') }}" method="post" style="margin-bottom: 0px;">
                                    <input type="hidden" name="date_from_csv" id="date_from_csv" value="{{ $date_from }}">
                                    <input type="hidden" name="date_to_csv" id="date_to_csv" value="{{ $date_to }}">
                                    <input type="hidden" name="filter_csv" id="filter_csv" value="{{ $filter }}">

                                    <button type="submit" class="btn btn-success" id="export_csv" @if(!$is_export) disabled @else  @endif>
                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
                                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2"/>
                                        </svg>
                                        Export
                                    </button>
                                    @csrf
                                </form>

                            </div>
                        </div>
                    </div>

                    @if($is_export)
                    <div style="opacity: .75; margin-bottom: 10px; margin-left: 14px;">
                        <small>
                            <i>
                                @php
                                    if($filter == 'Active') { $filter = 'Accredited'; }
                                    elseif($filter == 'Upcoming') { $filter = 'On Going'; }
                                    elseif($filter == 'is_one_time') { $filter = 'One-Time'; }
                                    else $filter = $filter;
                                @endphp
                                System: Found {{ $suppliers->count() }} data of {{ $filter }} Suppliers.
                            </i>
                        </small>
                    </div>
                    @endif

                    <div class="col-md-12">
                        <div class="table-list mg-b-10 scroll-style" style="max-height: 585px; overflow-y: auto; border: 1px solid lightgray; background-color: lightgray;">
                            <div class="table-responsive-lg">
                                <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
                                    <thead>
                                    <tr>
                                        <th scope="col" width="15%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Vendor Code</th>
                                        <th scope="col" width="30%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Company</th>
                                        <th scope="col" width="15%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">TIN</th>
                                        <th scope="col" width="12%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Business Type</th>
                                        <th scope="col" width="16%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">VAT Status</th>
                                        <th scope="col" width="12%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Date Established</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($suppliers as $supplier)
                                        <tr>
                                            <td style="font-size: 14px; font-weight: 600;">{{ $supplier->code }}</td>
                                            <td style="font-size: 14px; font-weight: 600;">{{ $supplier->company_name }}</td>
                                            <td style="font-size: 14px;">{{ $supplier->tin }}</td>
                                            <td style="font-size: 14px;">{{ $supplier->business_type }}</td>
                                            <td style="font-size: 14px;">{{ ($supplier->vat_registered) ? "Vat Regitered" : "Non-Vat Regitered" }}</td>
                                            <td style="font-size: 14px;">{{ $supplier->date_established }}</td>
                                        </tr>
                                        @empty
                                        <!-- do nothing.. -->
                                        <tr>
                                            <td colspan="6" style="text-align: center; opacity: .7;">
                                                <small><i>No data for now. Try to generate some.</i></small>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <!-- Footer here.. -->
                    </div>


                </div>

                </div>
            </div>
        </section>

@endsection


@section('pagejs')

@endsection