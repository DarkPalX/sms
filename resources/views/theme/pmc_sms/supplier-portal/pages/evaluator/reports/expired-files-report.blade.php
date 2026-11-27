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
            <h1> Suppliers Expired Files Report </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Suppliers Expired Files Report</li>                      
            </ol>
        </div>
    </section>

	   <section id="content">
            <div class="content-wrap pt-0">
                <div class="clearfix">  

                    <div class="col-md-12 pt-4">
                        <div class="table-list mg-b-10 scroll-style" style="max-height: 585px; overflow-y: auto; border: 1px solid lightgray; background-color: lightgray;">
                            <div class="table-responsive-lg">
                                <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
                                    <thead>
                                    <tr>
                                        <th scope="col" width="32%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Company</th>
                                        <th scope="col" width="32%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Expired Documents</th>
                                        <th scope="col" width="17%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">VAT Status</th>
                                        <th scope="col" width="12%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Date Established</th>
                                        <th scope="col" width="12%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($suppliers as $supplier_id)
                                            @php
                                                $supplier = \App\SupplierModels\SupplierRequirements::where('supplier_id', $supplier_id)->first();
                                                $requirements = \App\SupplierModels\SupplierRequirements::where('supplier_id', $supplier_id)->whereNotNull('validity')->get();
                                            @endphp
                                            <tr>
                                                <td style="font-size: 14px; font-weight: 600;">
                                                    {{ $supplier->supplierDetails ? $supplier->supplierDetails->company_name : 'N/A' }}
                                                </td>

                                                <td style="font-size: 14px; font-weight: 600;">
                                                    <a href="javsacript:void(0)" data-toggle="modal" data-target="#documentsCountModal{{ $supplier_id }}">{{ $requirements->count() }}</a>

                                                    <div class="modal fade" id="documentsCountModal{{ $supplier_id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                                        <div class="modal-dialog modal-dialog-centered modal-xl" role="document"> <!-- centered here -->
                                                            <div class="modal-content rounded-3 shadow">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Expired Doocuments</h5>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>

                                                                <div class="modal-body">
                                                                    <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
                                                                        <thead>
                                                                            <tr>
                                                                                <th scope="col" width="25%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Type</th>
                                                                                <th scope="col" width="25%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Document</th>
                                                                                <th scope="col" width="25%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Expiration Date</th>
                                                                                <th scope="col" width="25%" style="font-size: 14px; background-color: lightgray; border-top: 0px;">Aging</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @forelse($requirements as $requirement)
                                                                                <tr>
                                                                                    <td>{{ $requirement->name }}</td>
                                                                                    <td><a href="{{ '/' . $requirement->attachment }}">{{ $requirement->attachment }}</a></td>
                                                                                    <td>{{ $requirement->validity ? \Carbon\Carbon::parse($requirement->validity)->format('Y-m-d') : 'N/A' }}</td>
                                                                                    <td>
                                                                                        {{ $requirement->validity 
                                                                                            ? \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($requirement->validity)) 
                                                                                            : 'N/A' 
                                                                                        }}
                                                                                    </td>

                                                                                </tr>
                                                                            @empty
                                                                            @endforelse
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td style="font-size: 14px;">
                                                    @if($supplier->supplierDetails)
                                                        @if($supplier->supplierDetails->vat_registered)
                                                            Vat Registered
                                                        @else
                                                            Non-Vat Registered
                                                        @endif
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td style="font-size: 14px;">
                                                    {{ $supplier->supplierDetails ? $supplier->supplierDetails->date_established : 'N/A' }}
                                                </td>
                                                <td class="text-left">
                                                    @if($supplier->supplierDetails)
                                                        <a href="{{ route('sms.auth.profile.view', $supplier->supplier_id) }}" class="btn btn-success" style="margin-right: 6px; font-size: 14px;" title="View Profile">
                                                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24">
                                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                                            </svg>
                                                            Profile
                                                        </a>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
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