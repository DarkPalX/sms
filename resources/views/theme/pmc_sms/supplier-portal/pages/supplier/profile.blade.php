@extends('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main')

@section('pagecss')
@endsection

<style type="text/css">
    @keyframes anishadow {
      50% {box-shadow: 0px 0px 10px red;}
    }
    .confirm-btn {
        width: 120px;
        padding: 10px;
        border-radius: 8px;
        background-color: green;
        color: white;
        text-shadow: none;
        font-weight: 500;
        font-size: 20px;
    }
    .isClassic {
        border-radius: 10px;
        background-color: #278100;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
        margin-left: 8px;
        text-transform: capitalize;
        color: #ffffff !important;
    }
</style>

@section('content')

    <section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1>Profile</h1>
            <span>Philsaga Mining Corporation</span>
            @if(Auth::user()->role_id == env('APPROVER_ID'))
                <ol class="breadcrumb">             
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('approver.dashboard') }}">Approver Portal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $supplier_details ? $supplier_details->company_name : '' }}</li>                      
                </ol>
            @elseif(Auth::user()->role_id == env('EVALUATOR_ID'))
                <ol class="breadcrumb">             
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('evaluator.dashboard') }}">Evaluator Portal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $supplier_details ? $supplier_details->company_name : '' }}</li>                      
                </ol>
            @else
                <ol class="breadcrumb">             
                    <li class="breadcrumb-item"><a href="{{ route('sms.auth.profile.view', \Auth()->user()->id) }}">My Account</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Update Profile</li>                      
                </ol>
            @endif
            @if($errors->any())
                <div class="mt-4">
                    <ul>
                        @foreach( $errors->all() as $error )
                            <li class="text-danger">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>

    <section id="content">

        <div class="content-wrap">

            <div class="container clearfix">

                <div class="col-12">
                    <div class="heading-block noborder row">                       

                        <div class="alert alert-danger alert-dismissible fade hide" role="alert" id="reqs-div" style="display:none;">
                            <h4 class="alert-heading">Warning!</h4>
                            <p>The Submission to Approval process failed to continue due to incomplete requirements. Below are the list for your compliance. </p>
                            <hr>
                            <ul class="pr-3 pl-3" id="reqs">
                                
                            </ul>
                        </div>
                        
                        @if(Auth::user()->role_id == 8)

                            <div class="text-right">
                                <a href="{{route('sms.auth.print-profile.view', $user->id)}}" class="btn btn-success"> Print Profile </a>
                            </div>

                        @endif

                        @if($supplier_details)
                        <div class="col-12">
                            <div class="row position-relative" id="company-header">
                            
                                <div class="col-sm-12 position-absolute">
                                    <h3 class="d-block">
                                        
                                        <span class="badge badge-secondary bg-primary active-mem {{ strtolower($supplier_details->status) == 'active' ? 'bg-success': ''}} {{ strtolower($supplier_details->status) == 'rejected' ? 'bg-danger': ''}}">
                                            
                                        {{ ucwords(strtolower($supplier_details->status)) }}                                         
                                            @if( $supplier_details->status == 'On-going Approval' ) 
                                                @php 
                                                    $approval = \App\SupplierModels\Approvals::where('supplier_id', request()->email)->latest()->first();  
                                                    $curr_approver = \App\SupplierModels\ApproverSteps::where('approval_id', $approval->id)
                                                    ->where('is_current', 1)->first();
                                                @endphp
                                                - ( {{ $curr_approver->status }} )
                                            @endif

                                        </span>
                                        
                                    </h3> 
                                </div>
                                <br>
                                <div class="col-md-12">
                                    @if($user->is_one_time == 1 && $supplier_details->apply_as_permanent == 0 && $supplier_details->apply_as_permanent_done == 0)
                                        <p class="badge badge-md active-mem" style="background-color:purple; color: white; font-size: 16px; margin-bottom: 0; margin-top: 5px;"> ( One Time Supplier ) </p>                                
                                    @elseif($user->is_one_time == 1 && $supplier_details->apply_as_permanent == 1 && $supplier_details->apply_as_permanent_done == 0)
                                        <p class="badge badge-md active-mem" style="background-color:purple; color: white; font-size: 16px; margin-bottom: 0; margin-top: 5px;"> ( On going application as regular supplier ) </p>                                
                                    @endif
                                    <h3 class="d-block" style="max-width: 65%;">{{ strtoupper($supplier_details->company_name) }} 
                                                                    
                                        @if(Auth::user()->role_id == env('SUPPLIER_ID') && 
                                            ( $supplier_details->status == 'Applicant' || 
                                            ( $supplier_details->status == 'On-going Approval' && $supplier_details->is_editable == 1)
                                            ) )
                                            <a href="#" onclick="$('#confirmmodal').modal('show')" class="btn btn-success mt-2 mb-2 btn-to-approve">Submit to Approver</a>
                                        @elseif( Auth::user()->role_id == env('SUPPLIER_ID') && $supplier_details->status != 'On-going Approval'
                                            && $supplier_details->apply_as_permanent == 1
                                            && $supplier_details->is_one_time == 1 
                                            && $supplier_details->apply_as_permanent_done == 0
                                        )
                                            <a href="#" onclick="$('#confirmmodal').modal('show')" class="btn btn-success mt-2 mb-2 btn-to-approve">Submit to Approver</a>                                            
                                        @endif
                                        
                                        @if(auth()->user()->role_id == env('APPROVER_ID'))
                                            @if($supplier_details->is_one_time == 1 && $supplier_details->apply_as_permanent == 0 && $supplier_details->status == 'Active')
                                            <a href="{{ route('approver.deactivate-user', $supplier_details->supplier_id) }}" class="btn btn-success mt-2 mb-2 btn-to-approve">Deactivate Supplier</a>    
                                            @endif
                                        @endif
                                    </h3>

                                    <address class="mt-0" style="opacity: .8;"><i style="display: flex;flex-direction: row; gap: 2px; line-height: 1.4;">
                                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                          <path fill-rule="evenodd" d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z" clip-rule="evenodd"/>
                                        </svg>

                                        {{ $supplier_details ? ucwords(strtolower($supplier_details->address)) : '' }}</i></address>
                                    <br>
                                    <span class="mt-0 d-block" style="width: 100%">
                                        <strong>BUSINESS STYLE</strong>:  {{ $supplier_details ? strtoupper($supplier_details->business_style):'' }}
                                    </span>
                                    <span class="d-flex align-items-center justify-content-between w-100 mt-0">
                                        <div>
                                            <strong>TIN:</strong> {{ $supplier_details ? $supplier_details->tin : '' }}
                                            <small class="ml-1 {{ $supplier_details && $supplier_details->vat_registered ? 'text-success' : 'text-fade' }}">
                                                <b><i>{{ $supplier_details && $supplier_details->vat_registered ? '(VAT Registered)' : '(Non-VAT Registered)' }}</i></b>
                                                {{-- <b><i>({{ $supplier_details ? ($supplier_details->vat_registered ? 'VAT Registered' : 'Non-VAT Registered') : 'Not Specified' }})</i></b> --}}
                                            </small>
                                            @if($user->first_name == 'Admin')
                                                <span class="isClassic ml-2"><i>From Classic</i></span>
                                            @endif
                                        </div>

                                        @if(Auth::user()->role_id == env('APPROVER_ID'))
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#emailUpdateModal">Update Email</button>
                                        @endif
                                    </span>

                                    <!-- Update Email Modal -->
                                    <div class="modal fade" id="emailUpdateModal" tabindex="-1" role="dialog" aria-labelledby="updateEmailLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document"> <!-- centered here -->
                                            <div class="modal-content rounded-3 shadow">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="updateEmailLabel">Update Email</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <form method="POST" action="{{ route('sms.email-update') }}">
                                                        @csrf
                                                        <div class="form-group">
                                                            <label for="email">New Email Address</label>
                                                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter new email" value="{{ $user->email }}" required>

                                                            {{-- hidden values --}}
                                                            <input name="user_id" id="user_id" value="{{ $user->id }}" hidden>
                                                        </div>

                                                        <div class="text-right mt-3">
                                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <span class="mt-0 d-block d-flex align-items-center" style="width: 100%">
                                        <strong>TIN</strong>: {{ $supplier_details ? $supplier_details->tin : '' }}
                                        <small class="ml-1 {{$supplier_details->vat_registered ? 'text-success' : 'text-fade'}}"><b><i>{{ $supplier_details->vat_registered ? '(VAT Registered)' : '(Non-VAT Registered)' }}</i></b></small>
                                        <span class="{{ $user->first_name != 'Admin' ? '' : 'isClassic'}}">
                                            <i>
                                                {{ $user->first_name != 'Admin' ? '' : 'From Classic'}}
                                            </i>
                                        </span> 
                                    </span> --}}
                                </div>

                                @php $expired = 0; @endphp
                                @foreach( $supplier_requirements as $req )
                                    @php
                                        $now = Date('Y-m-d', strtotime('+15 days'));
                                        $now = strtotime($now);
                                        $validity = $req->validity;
                                        $validity = strtotime($validity);

                                        if($now == $validity || $now > $validity) {
                                            if(!$validity == '') {
                                                $expired++;
                                            }
                                        }
                                    @endphp
                                @endforeach

                                @if($expired > 0)
                                    @if(Auth::user()->role_id == env('APPROVER_ID'))
                                        <div style="position: absolute; bottom: 58px; right: 25px;">
                                            <span data-to="{{$supplier_contact_cs->email?$supplier_contact_cs->email:$supplier_contact_sales->email}}" class="send-n" style="border: 1px solid #e1e1e1 !important; border-radius: 8px; padding: 10px; position: relative; animation: anishadow 1s infinite; cursor: pointer;" title="Notify supplier document/s expiration due.">
                                                <span style="position: absolute; top: -12px; right: -6px;">
                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="red" viewBox="0 0 24 24">
                                                    <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v5a1 1 0 1 0 2 0V8Zm-1 7a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H12Z" clip-rule="evenodd"/>
                                                    </svg>
                                                </span>
                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red" viewBox="0 0 24 24">
                                                <path d="M6 16v-3h.375a.626.626 0 0 1 .625.626v1.749a.626.626 0 0 1-.626.625H6Zm6-2.5a.5.5 0 1 1 1 0v2a.5.5 0 0 1-1 0v-2Z"/>
                                                <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v5h1a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-1a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2H3a1 1 0 0 1-1-1v-9a1 1 0 0 1 1-1h6a2 2 0 0 0 2-2Zm7.683 6.006 1.335-.024-.037-2-1.327.024a2.647 2.647 0 0 0-2.636 2.647v1.706a2.647 2.647 0 0 0 2.647 2.647H20v-2h-1.335a.647.647 0 0 1-.647-.647v-1.706a.647.647 0 0 1 .647-.647h.018ZM5 11a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h1.376A2.626 2.626 0 0 0 9 15.375v-1.75A2.626 2.626 0 0 0 6.375 11H5Zm7.5 0a2.5 2.5 0 0 0-2.5 2.5v2a2.5 2.5 0 0 0 5 0v-2a2.5 2.5 0 0 0-2.5-2.5Z" clip-rule="evenodd"/>
                                                <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                                                </svg>
                                            </span>
                                        </div>
                                    @else
                                        <div style="position: absolute; bottom: 18px; right: 10px;">
                                            <span data-to="{{$supplier_contact_cs->email?$supplier_contact_cs->email:$supplier_contact_sales->email}}" class="send-n" style="border: 1px solid #e1e1e1 !important; border-radius: 8px; padding: 10px; position: relative; animation: anishadow 1s infinite; cursor: pointer;" title="Notify supplier document/s expiration due.">
                                                <span style="position: absolute; top: -12px; right: -6px;">
                                                    <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="red" viewBox="0 0 24 24">
                                                    <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v5a1 1 0 1 0 2 0V8Zm-1 7a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H12Z" clip-rule="evenodd"/>
                                                    </svg>
                                                </span>
                                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red" viewBox="0 0 24 24">
                                                <path d="M6 16v-3h.375a.626.626 0 0 1 .625.626v1.749a.626.626 0 0 1-.626.625H6Zm6-2.5a.5.5 0 1 1 1 0v2a.5.5 0 0 1-1 0v-2Z"/>
                                                <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v5h1a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1h-1a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2H3a1 1 0 0 1-1-1v-9a1 1 0 0 1 1-1h6a2 2 0 0 0 2-2Zm7.683 6.006 1.335-.024-.037-2-1.327.024a2.647 2.647 0 0 0-2.636 2.647v1.706a2.647 2.647 0 0 0 2.647 2.647H20v-2h-1.335a.647.647 0 0 1-.647-.647v-1.706a.647.647 0 0 1 .647-.647h.018ZM5 11a1 1 0 0 0-1 1v5a1 1 0 0 0 1 1h1.376A2.626 2.626 0 0 0 9 15.375v-1.75A2.626 2.626 0 0 0 6.375 11H5Zm7.5 0a2.5 2.5 0 0 0-2.5 2.5v2a2.5 2.5 0 0 0 5 0v-2a2.5 2.5 0 0 0-2.5-2.5Z" clip-rule="evenodd"/>
                                                <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                                                </svg>
                                            </span>
                                        </div>
                                    @endif
                                @endif

                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- <div class="col-md-2 col-4 p-0 d-block d-lg-none d-flex justify-content-end">
                    <a href="#" class="button button-rounded side-panel-trigger bottommargin btn-options"><span class="icon-bars"></span></a>
                </div> -->
                
                <div id="side-panel">

                    <div id="side-panel-trigger-close" class="side-panel-trigger"><a href="#"><i class="icon-line-cross"></i></a></div>

                    <div class="side-panel-wrap">

                        <div class="widget clearfix">

                            <h4>Options</h4>

                            <nav class="nav-tree nobottommargin table-options">
                                <ul>
                                    <li><a href="#"><i class="icon-bolt2"></i>Bids</a>
                                        <ul>
                                            <li><a href="#">Invites</a></li>
                                            <li><a href="#">Submitted</a></li>
                                            <li><a href="#">Won</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-money-bill"></i>Payments  <span class="badge badge-info">10</span><span class="sr-only">pending</span></a>
                                        <ul>
                                            <li><a href="#">Requested</a></li>
                                            <li><a href="#">Upcoming</a></li>
                                            <li><a href="#">Completed</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-briefcase"></i>Transactions</a>
                                        <ul>
                                            <li><a href="#">PO</a></li>
                                            <li><a href="#">Shipments</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-user"></i>Profile</a>
                                        <ul>
                                            <li><a href="#">Update</a></li>
                                            <li><a href="#">Products</a></li>
                                            <li><a href="#">Summary</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-key2"></i>Account</a>
                                        <ul>
                                            <li><a href="#">Update Password</a></li>
                                            <li><a href="#">Logout</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-note"></i>Messages <span class="badge badge-info">10</span><span class="sr-only">unread messages</span></a>
                                        <ul>
                                            <li><a href="#">Inbox</a></li>
                                            <li><a href="#">Compose</a></li>
                                            <li><a href="#">Sent</a></li>
                                        </ul>
                                    </li>
                                    <li><a href="#"><i class="icon-sign-out-alt"></i>Logout</a></li>
                                </ul>
                            </nav>

                        </div>

                    </div>

                </div>
                <div class="row">

                    <div class="@if(Auth::user()->role_id != env('SUPPLIER_ID')) col-md-8 @else col-md-12 @endif">
                    {{-- <div class="@if(Auth::user()->role_id == env('APPROVER_ID') || Auth::user()->role_id == env('EVALUATOR_ID')) col-md-8 @else col-md-12 @endif"> --}}
                                
                        <h4 class="bg-dark table-bg-main-title text-light p-3">A. General Information</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                              <tbody>
                                <tr>
                                  <td><strong>Date Established:</strong></td>
                                  <td>{{ $supplier_details ? $supplier_details->date_established : '' }}</td>
                                </tr>
                                <tr>
                                  <td><strong>Company Website:</strong></td>
                                  <td><a href="{{ $supplier_details->website ?? '' }}" target="_blank">{{ $supplier_details ? $supplier_details->website : '' }}</a></td>
                                </tr>
                                <tr>
                                  <td><strong>Type of Organization:</strong></td>
                                  <td>{{ $supplier_details ? strtoupper($supplier_details->organization_type):'' }}</td>
                                </tr>                                
                                <tr>
                                    <td><strong>Business Lines:</strong></td>
                                    <td>
                                        @forelse($supplier_bli as $bli)
                                            @if($loop->last)
                                              {{ strtoupper($bli->name) }}                                            
                                            @else
                                              {{ strtoupper($bli->name) }},                                         
                                            @endif
                                        @empty
                                            No Business Line
                                        @endforelse
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Vendor Code:</strong></td>
                                    <td>
                                        {{ $supplier_details ? strtoupper($supplier_details->code) : '' }}
                                    </td>
                                </tr>
                              </tbody>
                            </table>
                        </div>

                        <h5 class="bg-dark text-light p-2">Officers:</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td> Name </td>
                                        <td> Position </td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($supplier_officers as $officer)
                                        <tr>
                                            <td>{{ strtoupper($officer->name) }}</td>
                                            <td>{{ strtoupper($officer->position) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center"> No assigned officer </td>
                                        </tr>
                                    @endforelse                           
                                    
                                </tbody>
                            </table>
                        </div>
                        
                        <h5 class="bg-dark text-light p-2">Contact Details:</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td></td>
                                        <td><strong>Customer Service</strong></td>
                                        <td><strong>Sales</strong></td>
                                        <td><strong>Accounting</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Name:</strong></td>

                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->name) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->name) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->name) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Position:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->position) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->position) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->position) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Email Address:</strong></td>
                                        <td>
                                            @if($supplier_contact_cs)
                                                <a href="mailto:{{$supplier_contact_cs->email}}" target="_blank"> {{ $supplier_contact_cs->email }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            @if($supplier_contact_sales)
                                                <a href="mailto:{{$supplier_contact_sales->email}}" target="_blank">{{ $supplier_contact_sales->email }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            @if($supplier_contact_accounting)
                                                <a href="mailto:{{$supplier_contact_accounting->email}}" target="_blank">{{ $supplier_contact_accounting->email }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Telephone Number:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->telephone_no) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->telephone_no) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->telephone_no) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Fax Number:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->fax_no) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->fax_no) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->fax_no) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Mobile Number:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->mobile_no) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->mobile_no) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->mobile_no) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Skype Account:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->skype) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->skype) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->skype) : ''}}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Others:</strong></td>
                                        <td>{{ $supplier_contact_cs ? strtoupper($supplier_contact_cs->others) : ''}}</td>
                                        <td>{{ $supplier_contact_sales ? strtoupper($supplier_contact_sales->others) : ''}}</td>
                                        <td>{{ $supplier_contact_accounting ? strtoupper($supplier_contact_accounting->others) : ''}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <h5 class="bg-dark text-light p-2">Bank Details:</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td><strong> Bank Name </strong></td>
                                        <td><strong> Account Name </strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse( $supplier_bank_d as $swift_b ) 
                                        <tr>
                                            <td>{{ strtoupper($swift_b->bank_name)  ?? ''}}</td>                                    
                                            <td>{{ strtoupper($swift_b->account_name)  ?? ''}}</td>
                                        </tr>                                   
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center"> No Bank Details </td>
                                        </tr>
                                    @endforelse                                
                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">B. Goods and Services</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">                           
                                <tbody>

                                    <thead>
                                        <tr>
                                            <td><strong> Category </strong></td>
                                            <td><strong> Name </strong></td>
                                            <td><strong> Other Name </strong></td>
                                        </tr>
                                    </thead>

                                    @forelse( $supplier_servicess as $service )

                                        <tr>
                                            <td>{{ strtoupper($service->cat) }}</td>
                                            <td>{{ strtoupper($service->name) }}</td>
                                            <td>{{ strtoupper($service->other_name) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center"> No Goods and Services Selected </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">C. Do you have any access to any form of credit? </h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                
                                <thead>
                                    <tr>
                                        <td><strong>Institution</strong></td>
                                        <td><strong>Address</strong></td>
                                        <td><strong>Telephone</strong></td>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse( $supplier_credits as $credits )

                                        <tr>
                                            <td>{{ strtoupper($credits->institution) }} </td>
                                            <td>{{ strtoupper($credits->address) }} </td>
                                            <td>{{ strtoupper($credits->phone) }}</td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">None (if the user select none)</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>                        
                        
                        <h4 class="bg-dark text-light p-3">D. General Requirement</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td><strong> Name </strong></td>
                                        <td><strong> Attachment </strong></td>
                                        <td><strong> Valid Until </strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse( $supplier_requirements as $req )
                                        <tr>
                                            <td> {{ strtoupper($req->name) }}</td>                                            
                                            <td> 
                                                @if( $req->attachment &&  $req->attachment != 'null' )
                                                    @php $storage_url = env('APP_URL')."/storage/images/supplier/profile".$req->supplier_id."/supplier-details/attachment/" @endphp
                                                    <a href="{{ $storage_url.$req->attachment }}" target="_blank" > {{ $req->attachment}} </a> 
                                                @endif
                                            </a>
                                            <td> {{ $req->validity ? $req->validity->toDateString() : '' }} </td>
                                        </tr>
                                    @empty

                                        <tr>
                                            <td colspan="3" class="text-center"> No Requirements is selected </td>
                                        </tr>

                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">E. Certifications</h4>
                            
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td><strong> Category </strong></td>
                                        <td><strong> Certification Number </strong></td>
                                        <td><strong> Valid Until </strong></td>
                                        <td><strong> Certifying Body </strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($supplier_cqualities as $cquality)
                                        <tr>
                                            <td> Quality Standards </td>
                                            <td> {{ strtoupper($cquality->certification_number) }} </td>
                                            <td> {{ $cquality->certification_validity->toDateString() }} </td>
                                            <td> {{ strtoupper($cquality->certification_body) }} </td>
                                         </tr>
                                    @endforeach
                                    
                                    @foreach($supplier_cenveronmentals as $cquality)
                                        <tr>
                                            <td> Environmental Standards </td>
                                            <td> {{ strtoupper($cquality->certification_number) }} </td>
                                            <td> {{ $cquality->certification_validity->toDateString() }} </td>
                                            <td> {{ strtoupper($cquality->certification_body) }} </td>
                                        </tr> 
                                    @endforeach
                                    
                                    @foreach($supplier_csafety as $cquality)
                                        <tr>
                                            <td> Safety Checks/Standards </td>
                                            <td> {{ strtoupper($cquality->certification_number) }} </td>
                                            <td> {{ $cquality->certification_validity->toDateString() }} </td>
                                            <td> {{ strtoupper($cquality->certification_body) }} </td>
                                        </tr>
                                    @endforeach

                                    @foreach($supplier_cothers as $cquality)
                                        <tr>
                                            <td> Other Standards </td>
                                            <td> {{ strtoupper($cquality->certification_number) }} </td>
                                            <td> {{ $cquality->certification_validity->toDateString() }} </td>
                                            <td> {{ strtoupper($cquality->certification_body) }} </td>
                                        </tr>
                                    @endforeach       

                                    @unless(count($supplier_cqualities) || count($supplier_cenveronmentals) 
                                        || count($supplier_csafety) || count($supplier_cothers) )
                                        <tr>
                                            <td colspan="4" class="text-center"> No Certifications </td>
                                        </tr>
                                    @endunless                         

                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">F. For Timber, Explosives, Chemicals and Other Controlled Commodity Suppliers</h4>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th> Name </th>
                                        <th> Attachment </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse( $supplier_controlled_commodity as $c_comms )
                                        <tr>
                                            @php $storage_url = env('APP_URL')."/storage/images/supplier/profile".$c_comms->supplier_id."/supplier-details/attachment/" @endphp
                                            <td>{{ strtoupper($c_comms->name) }}</td>
                                            <td>
                                                @if( $c_comms->attachment && $c_comms->attachment != 'null'  )
                                                <a href="{{ $storage_url.$c_comms->attachment }}" target="_blank"> {{ $c_comms->attachment }} </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="2"> No Controlled Commodity </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">G. Current and Past Customers</h4>
                        
                        <h5 class="bg-dark text-light p-2">Major Customer:</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td><strong>Institution</strong></td>
                                        <td><strong>Address</strong></td>
                                        <td><strong>Contact Number</strong></td>
                                        <td><strong>Email Address</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($supplier_mc as $mc)
                                        <tr>
                                            <td>{{ strtoupper($mc->name) }}</td>
                                            <td>{{ strtoupper($mc->address) }}</td>
                                            <td>{{ strtoupper($mc->phone) }}</td>                                            
                                            <td><a href="mailto:{{ $mc->email }}" target="_blank"> {{ $mc->email }} </a></td>
                                        </tr>
                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center"> No Major Customer </td>
                                        </tr>

                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <h5 class="bg-dark text-light p-2">Customer of Last Three Years:</h5>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <td><strong>Institution</strong></td>
                                        <td><strong>Address</strong></td>
                                        <td><strong>Contact Number</strong></td>
                                        <td><strong>Email Address</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($supplier_lty as $lty)
                                        <tr>
                                            <td>{{ strtoupper($lty->name) }}</td>
                                            <td>{{ strtoupper($lty->address) }}</td>
                                            <td>{{ strtoupper($lty->phone) }}</td>                                            
                                            <td><a href="mailto:{{ $lty->email }}" target="_blank"> {{ $lty->email }} </a></td>
                                        </tr>
                                    @empty

                                        <tr>
                                            <td colspan="4" class="text-center"> No Customer of Last Three Years </td>
                                        </tr>

                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <h4 class="bg-dark text-light p-3">H. Financial Status</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">

                                <thead>
                                    <tr>
                                        <th> Name </th>
                                        <th> Attachment </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($supplier_financial_stats as $fss)
                                    @php $storage_url = env('APP_URL')."/storage/images/supplier/profile".$fss->supplier_id."/supplier-details/attachment/" @endphp
                                        <tr>
                                            <td>{{ strtoupper($fss->name) }}</td>
                                            <td>
                                                @if( $fss->attachment && $fss->attachment != 'null' )
                                                <a href="{{ $storage_url.$fss->attachment }}" target="_blank"> {{ $fss->attachment }} </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty

                                        <tr>
                                            <td class="text-center" colspan="2"> No Financial Status </td>
                                        </tr>

                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <h4 class="bg-dark text-light p-3">I. Payment Terms</h4>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    @forelse($supplier_pt as $pt)
                                        <tr>
                                            <td>{{ strtoupper($pt->name) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center"> No Payment Terms </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <h4 class="bg-dark text-light p-3 d-flex justify-content-between" style="margin-bottom: 10px;">
                            J. File Attachments

                            @if(Auth::user()->role_id == env('APPROVER_ID') ||  Auth::user()->role_id == env('EVALUATOR_ID'))
                            <span class="text-white font-weight-normal rounded btn-success py-1 px-2 d-flex align-items-center pointer" id="file_card_btn" style="font-size: 14px; gap: 5px" title="Approver and Evaluator only">
                                <svg width="20px" height="20px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                  <path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v6.41A7.5 7.5 0 1 0 10.5 22H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                  <path fill-rule="evenodd" d="M9 16a6 6 0 1 1 12 0 6 6 0 0 1-12 0Zm6-3a1 1 0 0 1 1 1v1h1a1 1 0 1 1 0 2h-1v1a1 1 0 1 1-2 0v-1h-1a1 1 0 1 1 0-2h1v-1a1 1 0 0 1 1-1Z" clip-rule="evenodd"/>
                                </svg>
                                Attach a file
                            </span>
                            @endif

                        </h4>

                        @if(Auth::user()->role_id == env('APPROVER_ID') || Auth::user()->role_id == env('EVALUATOR_ID'))
                        <form method="POST" action="{{ route('supplier-applicants.upload_file') }}" enctype="multipart/form-data" id="file_card" class="hidden d-flex flex-column justify-content-start border rounded px-3 pb-3 pt-2 shadow-sm">

                        @csrf
                            <div>
                                <label class="mr-2 font-weight-bold text-capitalize">
                                    <span class="text-danger">*</span>
                                    File: 
                                </label>
                                <input type="file" name="file_upload" id="file_upload" class="btn-sm rounded pointer w-100" placeholder="Attach SES Certificate" style="background-color: #d1d1d1;" accept="image/*, .doc, .docx, application/pdf, .csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" />
                                <input type="hidden" name="supplier_info_id" value="{{ $supplier_details->supplier_id }}">
                            </div>
                            <div class="mt-2 file_desc" style="display: none;">
                                <label class="mr-2 font-weight-bold text-capitalize">
                                    <span class="text-danger">*</span>
                                    Description: 
                                </label>
                                <textarea rows="2" name="file_description" class="form-control rounded w-100" placeholder="Type file description here.."></textarea>
                            </div>
                            <button type="submit" id="file_upload_btn" class="rounded bg-success p-2 mt-3 pointer w-100 align-items-center justify-content-center" style="display: none; border: none;" title="Submit">
                                <svg width="20px" height="20px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                  <path fill="#ffffff" fill-rule="evenodd" d="M13.7071,4.29289 C14.0976,4.68342 14.0976,5.31658 13.7071,5.70711 L7.70711,11.7071 C7.31658,12.0976 6.68342,12.0976 6.29289,11.7071 L3.29289,8.70711 C2.90237,8.31658 2.90237,7.68342 3.29289,7.29289 C3.68342,6.90237 4.31658,6.90237 4.70711,7.29289 L7,9.58579 L12.2929,4.29289 C12.6834,3.90237 13.3166,3.90237 13.7071,4.29289 Z"/>
                                </svg>
                                <span class="font-weight-bold text-white ml-1">
                                    Submit
                                </span>
                            </button>
                        </form>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    @php
                                        $attchmnts = [];
                                        if($supplier_details && !is_null($supplier_details->attachments)) {
                                            $attchmnts = explode(',',$supplier_details->attachments);
                                        }                                    
                                    @endphp

                                    @forelse($attchmnts as $attch)
                                        @php $path = "storage/images/supplier/profile{$supplier_details->supplier_id}/supplier-details/attachment/{$attch}"; @endphp
                                        @if($attch != '')
                                            <tr>
                                                <td><a href="/{{ $path }}" target="_blank"> {{ $attch }} </a></td>
                                            </tr>
                                        @endif
                                    @empty
                                        <tr><td class="text-center"> No File Attached </td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="border rounded shadow-sm pb-4 {{!is_null($supplier_details->file_description)?'':'hidden'}}">
                            <h5 class="p-3 bg-dark d-flex align-items-center text-white">
                                <svg style="margin-right: 4px;" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                  <path fill-rule="evenodd" d="M9 2.221V7H4.221a2 2 0 0 1 .365-.5L8.5 2.586A2 2 0 0 1 9 2.22ZM11 2v5a2 2 0 0 1-2 2H4v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2h-7ZM8 16a1 1 0 0 1 1-1h6a1 1 0 1 1 0 2H9a1 1 0 0 1-1-1Zm1-5a1 1 0 1 0 0 2h6a1 1 0 1 0 0-2H9Z" clip-rule="evenodd"/>
                                </svg>
                                Attachments with descriptions
                            </h5>
                                @php
                                    $descriptions = [];
                                    if($supplier_details && !is_null($supplier_details->file_description)) {
                                        $descriptions = explode(',',$supplier_details->file_description);
                                    }                                    
                                @endphp
                                <div class="scroll-style" style="max-height: 300px; overflow-y: auto;">
                                @forelse($descriptions as $description)
                                    @if($description != '')
                                        @php
                                            $description_content = explode('||',$description); 
                                        @endphp
                                    <div class="p-3 border rounded shadow-sm mx-4 my-2">
                                            <h5 class="mb-2">{{ $description_content[0] }}</h5>
                                            <p class="mb-0">{{ $description_content[1] }}</p>
                                    </div>
                                    @endif
                                @empty
                                    <span class="w-100 text-center"> No Attachments with description found. </span>
                                @endforelse
                                </div>
                        </div>

                    </div>
                    @if(Auth::user()->role_id != env('SUPPLIER_ID'))
                    {{-- @if(Auth::user()->role_id == env('APPROVER_ID') || Auth::user()->role_id == env('EVALUATOR_ID')) --}}
                        <div class="col-md-4 col-xs-12 border" style="height: fit-content;">
                            <h4 class="d-flex align-items-center justify-content-between p-2 mt-3 mb-3 border box-shadow-md rounded bg-dark text-white" style="font-size: 14px;" title="This area contains history of actions taken in this supplier.">
                                History Logs
                                <svg class="mr-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                  <path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm2-2a1 1 0 1 0 0 2h3a1 1 0 1 0 0-2h-3Zm0 3a1 1 0 1 0 0 2h3a1 1 0 1 0 0-2h-3Zm-6 4a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1v-6Zm8 1v1h-2v-1h2Zm0 3h-2v1h2v-1Zm-4-3v1H9v-1h2Zm0 3H9v1h2v-1Z" clip-rule="evenodd"/>
                                </svg>
                            </h4>

                            <div class="scroll-style" style="max-height: 680px; overflow: auto;">
                            @forelse($approval_history as $history)
                                
                                <div class="mr-1 card text-white mb-3 box-shadow-md @if($history->action == 'Approved') border-l-success @elseif($history->action == 'Hold') border-l-default  @elseif($history->action == 'Return to previous Approver') border-l-warning @elseif($history->action == 'Reject') border-l-danger @else border-l-info @endif" style="max-width: 30rem;">

                                    <div class="card-header">

                                        @if(!$loop->last)

                                            <p style="display: inline; color: #444444"><b>{{$history->user->first_name}}</b>
                                                <small style="float: right; margin-top: 2px;">Response Length: 

                                                    @if($approval_history[$loop->index + 1]->created_at->diffInDays($history->created_at)>0)
                                                        {{$approval_history[$loop->index + 1]->created_at->diffInDays($history->created_at)}} Day(s)
                                                    @elseif($approval_history[$loop->index + 1]->created_at->diffInHours($history->created_at)>0)
                                                        {{$approval_history[$loop->index + 1]->created_at->diffInHours($history->created_at)}} Hour(s)
                                                    @else
                                                        {{$approval_history[$loop->index + 1]->created_at->diffInMinutes($history->created_at)}} Minute(s)
                                                    @endif

                                                </small>
                                            </p>
                                        @else
                                            <b style="color: #444444">{{$history->user->first_name}}</b>
                                        @endif

                                    </div>

                                    <div class="card-body d-flex flex-column px-3">
                                        <div class="d-flex align-items-center justify-content-between rounded py-1 px-2 
                                                    @if($history->action == 'Approved') bg-success @elseif($history->action == 'Hold') bg-secondary 
                                                    @elseif($history->action == 'Return to previous Approver') bg-warning
                                                    @elseif($history->action == 'Reject') bg-danger 
                                                    @else bg-primary @endif">
                                            <p class="m-0 text-white">
                                                <svg class="mb-1" height="20px" width="20px" {{ strtolower($history->action) == "approved" ? "" : "hidden" }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                  <path fill-rule="evenodd" d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z" clip-rule="evenodd"/>
                                                </svg>
                                                <svg class="mb-1" height="20px" width="20px" {{ strtolower($history->action) == "return to previous approver" || strtolower($history->action) == "re submit profile" || strtolower($history->action) == "submit profile" ? "" : "hidden" }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                  <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v5a1 1 0 1 0 2 0V8Zm-1 7a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H12Z" clip-rule="evenodd"/>
                                                </svg>
                                                <svg class="mb-1" height="20px" width="20px" {{ strtolower($history->action) == "reject" ? "" : "hidden" }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                  <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm7.707-3.707a1 1 0 0 0-1.414 1.414L10.586 12l-2.293 2.293a1 1 0 1 0 1.414 1.414L12 13.414l2.293 2.293a1 1 0 0 0 1.414-1.414L13.414 12l2.293-2.293a1 1 0 0 0-1.414-1.414L12 10.586 9.707 8.293Z" clip-rule="evenodd"/>
                                                </svg>
                                                <svg class="mb-1" height="20px" width="20px" {{ strtolower($history->action) == "hold" ? "" : "hidden" }} aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                                  <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm9-3a1 1 0 1 0-2 0v6a1 1 0 1 0 2 0V9Zm4 0a1 1 0 1 0-2 0v6a1 1 0 1 0 2 0V9Z" clip-rule="evenodd"/>
                                                </svg>
                                                <b style="font-size: 14px">{{$history->action}}</b>
                                            </p>
                                            <small class="text-white" style="display: block;">{{$history->created_at->diffForHumans()}}</small>
                                        </div>
                                        <p class="text-dark mt-2" style="font-size: 14px"><i>{{$history->remarks}}</i></p>
                                    </div>

                                </div>
                            @empty
                                <span class="p-4">No history.</span>
                            @endforelse
                            </div>

                        </div>
                    @endif
                    
                </div>

                @if(Auth::user()->role_id == env('APPROVER_ID') && $supplier_details 
                    && $supplier_details->status == 'On-going Approval')

                    <div class="row mt-4">
                        
                        <div class="col-md-12 center">

                            <div class="widget_links">

                                <!-- Modal for approve -->
                                <div class="modal fade" id="approvedModal" tabindex="-1" role="dialog" aria-labelledby="approvedModal" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Confirm Action </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to Approve this record?
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-success yesApprovedModalBtn">Yes</button>
                                                <button type="button" class="btn btn-secondary approvedModalBtn" data-dismiss="modal">No</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $approver = \App\SupplierModels\ApproverSteps::isCurrentApprover($user,Auth::id());
                                    $approval = \App\SupplierModels\Approvals::where('supplier_id', request()->email)->latest()->first();
                                    $curr_approver = \App\SupplierModels\ApproverSteps::where('approval_id', $approval->id)
                                        ->where('is_current', 1)->first();
                                    $logged_approver = \App\SupplierModels\ApproverSteps::where('approver_id', Auth::id())
                                        ->where('approval_id', $approval->id)
                                        ->first();
                                    $isReject = \App\SupplierModels\ApproverSteps::where('approval_id', $approval->id)
                                        ->where('status', 'Reject')->first();
                                @endphp
                                @if( $approver || in_array($curr_approver? $curr_approver->sequence:1, $logged_approver->override))
                                    
                                    @if(!$isReject && $curr_approver)
                                    <div class="row mb-3">
                                        <div class="col-12 center">  
                                            <div style="display:none;" class="btn-group btn-group-toggle d-flex justify-content-center" data-toggle="buttons">
                                                <label class="btn btn-lg btn-outline-success mr-1 ls0 nott approvedModalOption" for="chkNo">
                                                    <input type="radio" class="chk_stat" name="chk" id="chkNo" autocomplete="off" value="approve" onclick="ShowHideDiv()"> Approve 
                                                </label>
                                                <label class="btn btn-lg btn-outline-secondary ls0 nott disapprovedModalOption" for="chkYes">
                                                    <input type="radio" class="chk_stat" name="chk" id="chkYes" autocomplete="off" value="disapprove" onclick="ShowHideDiv()"> Disapprove
                                                </label>
                                            </div>
                                        </div>
                                    </div>       
                                    @endif                                 
                                @endif                                
                                <!-- Modal for disapprove -->
                                <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="disapproveModal" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Confirm Action </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to <strong>Reject</strong> this record?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success disapproveOption" data-dismiss="modal">Yes</button>
                                                <button type="button" class="btn btn-secondary noDisapproveOption" data-dismiss="modal">No</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal for disapprove -->
                                <div class="modal fade" id="holdModal" tabindex="-1" role="dialog" aria-labelledby="disapproveModal" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Confirm Action </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to <strong>Hold</strong> this record?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success disapproveOption" data-dismiss="modal">Yes</button>
                                                <button type="button" class="btn btn-secondary noDisapproveOption" data-dismiss="modal">No</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal for disapprove -->
                                <div class="modal fade" id="returnModal" tabindex="-1" role="dialog" aria-labelledby="disapproveModal" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"> Confirm Action </h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to <strong>Return to previous Approver</strong> this record?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success disapproveOption" data-dismiss="modal">Yes</button>
                                                <button type="button" class="btn btn-secondary noDisapproveOption" data-dismiss="modal">No</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: none" id="dvtext">
                                    <div class="field_wrapper2 mt-3">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <select class="form-control required" name="freelance-quote-project-type" id="freelance-quote-project-type">
                                                    <option class="selectedOption" disabled selected value>-- Select One --</option>
                                                    <option value="Reject">Reject (Disapproved this vendor) </option>
                                                    <option value="Hold">Hold (Return to vendor and allow to edit)</option>
                                                    @if($logged_approver->sequence != 1)
                                                    <option value="Return to previous Approver">Return to previous Approver</option>
                                                    @endif                                                    
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="field_reason" style="display:none;">
                                    <div class="widget quick-contact-widget form-widget clearfix">
                                        <br>
                                        <h4 class="text-left"><span id="rs_m" style="color: #000000;"> Remarks: </span>*</h4>
                                        <div class="form-result"></div>
                                        <form action="{{route('sms.approver.supplier.disapprove')}}" name="disapprove_form" id="disapprove_form" method="post" class="quick-contact-form nobottommargin">
                                            <input type="hidden" name="approve_supplier_id" id="approve_supplier_id" value="{{$user->id}}">
                                            <input type="hidden" name="dis_status" id="dis_status">
                                            @csrf
                                            <div class="form-process"></div>
                                            <textarea class="required sm-form-control input-block-level short-textarea" id="reason" name="reason" rows="4" cols="30"></textarea>                 
                                            <div class="mt-3">
                                                <button type="submit" id="quick-contact-form-submit" name="quick-contact-form-submit" class="add_button btn btn-success">Update</button>
                                            </div>  
                                        </form>

                                    </div>
                                </div>   

                                <form action="{{route('sms.approver.supplier.approve')}}" name="approve_form" id="approve_form" method="post">
                                    @csrf
                                    <input type="hidden" name="approve_supplier_id" id="approve_supplier_id" value="{{$user->id}}">
                                    <input type="hidden" name="approve_reason" id="approve_reason" value="">
                                </form>
                                

                            </div>

                        </div>
                        
                    </div>
                @endif
                <div class="w-100 line d-block d-md-none"></div>

            </div>
            </div>

        </div>

    </section>
    
    <div class="modal fade" id="confirmmodal" tabindex="-1" role="dialog" aria-labelledby="confirmmodalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmmodalLabel">Submit Confirmation</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Make sure to review your profile first before submitting to our approvers as you wont be able to edit your profile during the approval process.
                    Are you sure you want to submit your profile now? 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button data-link="{!!route('sms.auth.profile.submit',$user->id)!!}" id="yes-proceed" 
                        class="btn btn-primary"><span id="y-p">Yes! Proceed</span></button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal effect-scale" id="send-notify" tabindex="-1" role="dialog" aria-labelledby="notifyModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="notifyModalCenterTitle">Inform Supplier via email
                        <br/>
                        <small>Sent an email to supplier about the documents expirations for renewal.</small>
                    </h5>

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
                        <textarea class="form-control" rows="6" id="msg" style="font-size: 14px;">This is a reminder that the document(s) you have submitted to us are set to expire soon. To avoid any disruptions or inconveniences, please take the necessary steps to renew or update the document(s) before the expiration date. If you need any assistance or have any questions, feel free to reach out to us.</textarea>
                    </div>
                    <input type="hidden" id="supplier_id" name="supplier_id" value="{{ $supplier_details->supplier_id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success" id="btnSend">Send</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notification email response message -->
    <div class="modal effect-scale" id="send-response" tabindex="-1" role="dialog" aria-labelledby="responseModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-top: 8px solid green;">
                <div class="modal-body d-flex flex-column justify-content-center align-items-center">
                    
                    <div class="w-100 py-4" style="font-size: 18px; font-weight: 600; text-align: center;">
                        <span>Email Notification Successfully Sent!</span>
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

    
    <script>

        var myValue = "some_value"; // Replace with your actual dynamic value or selector
        var submit_route = new URL("{!! route('sms.auth.profile.submit', $user->id) !!}");
        submit_route.searchParams.append('company_name', myValue);

        // Update the button's data-link attribute with the full URL string
        $('#yes-proceed').attr('data-link', submit_route.toString());

        var _role = "{!! auth()->user()->role_id !!}";
        var _is_one_time = {!! $user->is_one_time !!};
        var _apply_for_permanent = {!! $user->supplier_details ? $user->supplier_details->apply_as_permanent : 0 !!};

        $('#freelance-quote-project-type').on('change', function(){
            $('#dis_status').val($(this).val());            
        });

        $(document).on('click', '#yes-proceed', function() {
            $('#y-p').text('Loading....');
            $('#yes-proceed').prop('disabled', true);

            // Get the company name from Blade or from the DOM
            var companyName = "{!! $supplier_details ? addslashes($supplier_details->company_name) : '' !!}";

            var submit_route = new URL("{!! route('sms.auth.profile.submit', $user->id) !!}");
            submit_route.searchParams.append('company_name', companyName);

            // Redirect using the converted string
            window.location.href = submit_route.toString();
        });

        
    
        // var submit_route = "{!! route('sms.auth.profile.submit',$user->id) !!}";
        // var _role = "{!! auth()->user()->role_id !!}";
        // var _is_one_time = {!! $user->is_one_time !!};
        // var _apply_for_permanent = {!! $user->supplier_details ? $user->supplier_details->apply_as_permanent : null !!};

        // $('#freelance-quote-project-type').on('change',function(){
        //     $('#dis_status').val($(this).val());            
        // });

        // $(document).on('click', '#yes-proceed', function() {

        //     $('#y-p').text('Loading....');
        //     $('#yes-proceed').prop('disabled', true);
        //     window.location = $(this).data('link');

        // });

        jQuery(document).ready( function(){
            $('.datepicker').datepicker({
                autoclose: true
            });

            $('#feedback-form').on( 'formSubmitSuccess', function(){
                $('.feedback-form-success-modal').magnificPopup('open');
            });
            
            // $("#upload-file, #upload-file1, #upload-file2, #upload-file3, #upload-file4, #upload-file5, #upload-file6, #upload-file7, #upload-file8, #upload-file9, #upload-file10, #upload-file11, #upload-file12, #upload-file13").fileinput({
            //     required: true,
            //     browseClass: "btn btn-secondary",
            //     browseIcon: "",
            //     removeClass: "btn btn-danger",
            //     removeLabel: "",
            //     removeIcon: "<i class='icon-trash-alt1'></i>",
            //     showUpload: false
            // });

            $('#quick-contact-form-submit').click(function(e) {
                e.preventDefault();
                
                if ( $('.chk_stat:checked').val() == 'approve' ) {

                    $('#approvedModal').modal('show');                    

                    return false;

                }

                if( $('#freelance-quote-project-type').val() == 'Reject' ) {
                    $('#rejectModal').modal('show');
                } else if( $('#freelance-quote-project-type').val() == 'Hold' ) {
                    $('#holdModal').modal('show');
                } else if( $('#freelance-quote-project-type').val() == 'Return to previous Approver' ) {
                    $('#returnModal').modal('show');
                }

                return false;


            });

            $('.yesApprovedModalBtn').click(function(e){

                $('#approve_reason').val($('#reason').val());

                $('#approve_form').submit();

            });

            $('.disapproveOption').click(function(e){

                $('#disapprove_form').submit();

            });

            if(_is_one_time == 1 && _apply_for_permanent == 0) {

                if( Object.entries(checkList1()).length > 0 ) {
                    console.log('sulod checklist 1');
                    disabledSubmitBtn();
                }

            } else {

                if( Object.entries(checkList()).length > 0 ) {
                    console.log('sulod checklist');
                    disabledSubmitBtn();

                }
            }

        })

        function ShowHideDiv() {
            var dvtext = document.getElementById("dvtext");
            dvtext.style.display = chkYes.checked ? "block" : "none";
            $('.field_reason').show();                      
        }

        function checkList() {

            let req = {
                'tin'                               : 'TIN is required' ,
                'date_established'                  : 'Date Established is required' ,
                'customers_lty'                     : 'atleast 3 Customers for three years are required' ,
                'major_customers'                   : 'atleast 3 Major Customers are required' , 
                'officer'                           : 'atleast 1 Officer is required' ,
                'contact_details'                   : 'atleast 1 Contact Person is required' ,
                'bank_details'                      : 'atleast 1 Bank Details is required' ,    
                'services'                          : 'atleast 1 or more Services is required' ,
            };

            let _global = {
                'business registration documents'   : 'Business Documents is required' ,
                'general information sheet'         : 'General Information Sheet is required' ,
                'company profile'                   : 'Company Profile is required' ,
                'sample charge invoice'             : 'Sample Charge Invoice is required'
            }

            let _local = {
                'bir'                           : 'BIR is required' ,
                'mayors permit'                 : 'Mayors Permit is required' ,
                'dti'                           : 'DTI is required' ,
                'sample official receipt'       : 'Sample Receipt is required',
                'company profile'               : 'Company Profile is required' ,
                'general information sheet'     : 'General Information Sheet is required'
            }
                    
            let tin = "{!! $supplier_details ? $supplier_details->tin : '' !!}";
            let date_established = "{!! $supplier_details ? $supplier_details->date_established : null !!}";
            let supplier_country = "{!! $supplier_details ? $supplier_details->country : null !!}";
            let supplier_bof = "{!! $supplier_details ? $supplier_details->organization_type : null !!}";
            let supplier_lty = {!! $supplier_lty ? $supplier_lty : "[]" !!};
            let supplier_mc = {!! $supplier_mc ? $supplier_mc : "[]" !!};
            let supplier_officers = {!! $supplier_officers ? $supplier_officers : "[]" !!};
            let supplier_contact_accounting = {!! $supplier_contact_accounting ? $supplier_contact_accounting : "null" !!};   
            let supplier_contact_sales = {!! $supplier_contact_sales ? $supplier_contact_sales : "null" !!};
            let supplier_contact_cs = {!! $supplier_contact_cs ? $supplier_contact_cs : "null" !!};
            let supplier_requirements = {!! $supplier_requirements ? $supplier_requirements : "null" !!};
            let supplier_bank_d = {!! $supplier_bank_d ? $supplier_bank_d : "[]" !!};
            let supplier_application = {!! $supplier_application ? $supplier_application : "[]" !!};
            let supplier_services = {!! $supplier_servicess ? $supplier_servicess : "[]" !!};

            if(supplier_bof != 'sole proprietorship') { 
                delete _local['dti']; 
                _local.sec = 'SEC is required';
            }

            if(supplier_bof != 'corporation') { 
                delete _local['general information sheet']; 
                delete _global['general information sheet']; 
            }

            if(supplier_application.territory == 'Local') {
                req.general_requirements = _local;                
                if(tin!='') {
                    delete req['tin'];
                }
            } 
            else {
                    req.general_requirements = _global;
                    delete req['tin'];
            }

            // else {
            //     if(supplier_country == 'PH' && supplier_application.territory == 'Local' || supplier_country == 'Philippines' && supplier_application.territory == 'Local') {
            //         req.general_requirements = _local;
            //         if(tin!='') {
            //             delete req['tin'];
            //         }
            //     }
            //     else {
            //         req.general_requirements = _global;
            //         delete req['tin'];
            //     }
            // }   

            if(supplier_services.length > 0){
                delete req['services'];
            }

            if(date_established!='') {
                delete req['date_established'];
            }

            if(supplier_officers.length>0) {
                delete req['officer'];
            }

            if( supplier_contact_accounting !='' && supplier_contact_accounting != null  && supplier_contact_accounting.name != null && supplier_contact_accounting.position != null && 
                (supplier_contact_accounting.email != null || supplier_contact_accounting.mobile_no != null || supplier_contact_accounting.telephone_no != null) ) {
                delete req['contact_details'];
            } 

            if( supplier_contact_cs !='' && supplier_contact_cs != null && supplier_contact_cs.name != null && supplier_contact_cs.position != null && 
                (supplier_contact_cs.email != null || supplier_contact_cs.mobile_no != null || supplier_contact_cs.telephone_no != null) ) {
                delete req['contact_details'];
            } 

            if( supplier_contact_sales !='' && supplier_contact_sales !=null && supplier_contact_sales.name != null && supplier_contact_sales.position != null && 
                (supplier_contact_sales.email != null || supplier_contact_sales.mobile_no != null || supplier_contact_sales.telephone_no != null) ) {
                delete req['contact_details'];
            } 

            if(supplier_lty.length>2){
                delete req['customers_lty'];
            }

            if(supplier_mc.length>2){
                delete req['major_customers'];
            }

            if(supplier_requirements.length>0) {
                for(var x = 0; x < supplier_requirements.length; x++) {
                    delete req['general_requirements'][supplier_requirements[x].name.toLowerCase()];
                }
            }

            if(supplier_bank_d.length>0) {
                delete req['bank_details'];
            }

            if(Object.entries(req['general_requirements']).length == 0){
                delete req['general_requirements'];
            }

            return req;

        }

        function checkList1() {
            
            let req = {};

            let _global = {
                'business registration documents'   : 'Business Documents is required' ,
                'general information sheet'         : 'General Information Sheet is required' ,
                'company profile'                   : 'Company Profile is required' ,
                'sample charge invoice'             : 'Sample Charge Invoice is required'
            }

            let _local = {
                'sample official receipt'           : 'Sample Receipt is required' ,  
                'sample sales invoice'              : 'Sample Sales Invoice is required' ,                
                'sample charge invoice'             : 'Sample Charge Invoice is required'
            }

            let supplier_requirements = {!! $supplier_requirements ? $supplier_requirements : "null" !!};
            let supplier_application = {!! $supplier_application ? $supplier_application : "null" !!};
            let supplier_country = "{!! $supplier_details ? $supplier_details->country : null !!}";

            if(supplier_country == 'PH' || supplier_country == 'Philippines') {
                req.general_requirements = _local;      
            } else {
                req.general_requirements = _global;
            }

            if(supplier_requirements.length>0) {
                for(var x = 0; x < supplier_requirements.length; x++) {
                    delete req['general_requirements'][supplier_requirements[x].name.toLowerCase()];
                }
            }

            if(Object.entries(req['general_requirements']).length == 0){
                delete req['general_requirements'];
            }

            return req;
            
        }

        function disabledSubmitBtn() {

            let req = '';

            if(_is_one_time == 1 && _apply_for_permanent == 0) {
                req = this.checkList1();
            } else {
                req = this.checkList();
            }

            console.log(req);
            // if(Object.entries(req).length == 0){
            //     window.location.href = e;
            //     return false;
            // }

            let html = "";
            $('#reqs').empty();
            for (var key in req) {
                if(key == 'general_requirements') {
                    for (var key1 in req[key]) {
                        html+= '<li> '+req[key][key1]+'</li>';
                    }
                } else {
                    html+= '<li> '+req[key]+'</li>';
                }

            }

            $('.btn-to-approve').attr('disabled', true).addClass('disabled');
            // $('#confirmmodal').modal('hide');

            if( _role == <?php echo env('SUPPLIER_ID'); ?>) {
                $('#reqs').append(html);
                $('#reqs-div').removeClass('hide').addClass('show').css('display', 'block');
            }
        }

        $("#file_card_btn").on("click", function() {
            $("#file_card").toggleClass('hidden');
        });

        $("#file_upload").change(function (){
            if ($('input[type=file]#file_upload').get(0).files.length > 0) {
                if($(this).val() == '') {
                    $("#file_upload_btn").css("display", "none");
                    $(".file_desc").css("display", "none");
                }
                else {
                    $("#file_upload_btn").css("display", "flex");
                    $(".file_desc").css("display", "block");
                }
            }
        });

    </script>

    <script>

        jQuery(document).ready( function($){

            $('.send-n').click(function(){
                
                $('#send-notify').modal('show');
                $('#to').val($(this).data('to'));

            });

            $('#btnSend').click(function() {

                var data = {
                    to : $('#to').val() ,
                    from: "{!! auth()->user()->email !!}" ,
                    msg: $('#msg').val(),
                    supplier_id: $('#supplier_id').val(),
                }; 

                sendExpirationMessage(data);

            });

        });
        
        function sendExpirationMessage(data) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: data,
                type: "POST",
                url: "{{ route('approver.notification-message') }}",
               
                success: function(r) {

                    if(r.status=="success")
                    {
                        // alert(r.message);
                        $('#send-response').modal('show');
                        $('#to').val("");
                        $('#msg').val("");
                        $('#supplier_id').val("");
                        $('#send-notify').modal('hide');
                    }

                }
            });

        }       

    </script>

@endsection


