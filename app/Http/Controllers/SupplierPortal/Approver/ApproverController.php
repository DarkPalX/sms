<?php

namespace App\Http\Controllers\SupplierPortal\Approver;

use App\Http\Controllers\Controller;
use App\EmailRecipient;
use Facades\App\Helpers\ListingHelper;
use App\Helpers\Webfocus\Setting;
use App\Http\Requests\ContactUsRequest;
use App\Mail\InquiryAdminMail;
use App\Mail\InquiryMail;
use App\Page;
use App\SupplierModels\SupplierDetails;
use App\Helpers\FileHelper;
use App\SupplierModels\Supplier;
use App\SupplierModels\SupplierApplicantProducts;
use App\SupplierModels\ApproverSteps;
use App\SupplierModels\Approvals;
use App\SupplierModels\ApproverTemplates;
use Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Message;
use App\User;
use Carbon\Carbon;
use App\Mail\MessageSentToApproverNotification;
use App\Mail\FinalApprovalNotification;
use App\SupplierModels\SupplierApplicants;
use App\SupplierModels\ApproversSetting;
use App\SupplierModels\ApprovalHistory;
use App\SupplierModels\SupplierServices;
use App\SupplierModels\SupplierCertifications;
use App\SupplierModels\SupplierRequirements;
use App\Mail\DocumentExpirationNotificationMessage;
use App\Mail\SendUpdateDetailsMessage;
use App\Mail\MessageSentToSupplierNotification;
use Response;
use DB;

class ApproverController extends Controller
{

	private $searchFields = ['id'];

	public function login()
    {

        if(Auth::user()) return redirect()->route(Auth::user()->user_role_redirect());
        
        $page = new Page();
        $page->name = 'Login';
        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.login',compact('page'));

    }

    public function dashboard (Request $request) 
    {
    	$page = new Page();
        $page->name = 'Dashboard';

        $supplier_collection = ApproverSteps::where('status','!=','Reject')
            ->where('approver_id',Auth::id())
            ->where('is_current', 1);

        $supplier_for_approval = ApproverSteps::where('status','!=','Reject')
            ->where('approver_id',Auth::id())
            ->where('is_current', 1)->get();

        //$applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);
        if($request->has('search')) {

            $search_data = SupplierDetails::where('company_name', 'like', '%'. $request->search . '%')->get();

            $approvalss = Approvals::whereIn('supplier_id', $search_data->pluck('supplier_id')->toArray())->get();

            $supplier_collection = $supplier_collection->whereIn('approval_id', $approvalss->pluck('id')->toArray());

        }

        //$applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);

        $applicants = $supplier_collection->orderBy('created_at','DESC')->paginate(10);
        
        $filter = ListingHelper::get_filter($this->searchFields);
        
        $searchType = 'simple_search';
        // dd($applicants);
        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.dashboard',compact('page', 'applicants', 'filter', 'searchType', 'supplier_for_approval'));
    }
    

    public function sendMessage (Request $request) 
    {

        Message::create($request->all());

        $receiver = User::where('email', $request->to)->first();
        $sender = User::where('email', $request->from)->first();

        if($receiver->role_id == env('APPROVER_ID')) {

            // send to approver
            Mail::to($receiver->email)->send(new MessageSentToApproverNotification($receiver,Setting::info(), $sender));


        } else {

            // send to supplier
            Mail::to($receiver->email)->send(new MessageSentToSupplierNotification($receiver,Setting::info()));

        }

        return response()->json(['status' => 'success', 'message' => 'Message Successfully Send']);

    }
    

    public function messages () 
    {

        $page = new Page();
        $page->name = 'Messages';

        $messages = Message::where('to', Auth::user()->email)
            ->orderBy('is_read', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->groupBy('from');

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.messages.index', compact('messages','page'));

    }


    public function getConvo ($email) 
    {
        $convo = Message::where(function($query) use  ($email){
                $query->where('to', Auth::user()->email)
                    ->where('from', $email);
            })->orWhere(function($query) use ($email) {
                $query->where('to', $email)
                    ->where('from', Auth::user()->email);
            })
            ->get();

        foreach($convo as $c){
            if($c->to == Auth::user()->email) {
                $c->is_read = 1;
                $c->save();
            }
        }

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.messages.messages', compact('convo'));
    }
        

    public function upcomingApproval(Request $request) {

        $page = new Page();
        $page->name = 'Upcoming Approval';

        $upcomingApproval = collect();

        // get all unique applications
        //$supplier_applications = ListingHelper::get_unique_item_by_column(ApproverSteps::class, 'approval_id');
        $curr_logged_user = ApproverTemplates::where('approver_id', Auth::id())->first();

        $applications = ApproverSteps::where('is_current', 1)
            ->where('status', '!=','Reject')
            ->where('approver_id', '!=', Auth::id())
            ->where('sequence', '<', $curr_logged_user->sequence_no);

//        $applicants = ListingHelper::simple_search_using_collection($applications, $this->searchFields);
        $supplier_upcoming_approval = ApproverSteps::where('is_current', 1)
            ->where('status', '!=','Reject')
            ->where('approver_id', '!=', Auth::id())
            ->where('sequence', '<', $curr_logged_user->sequence_no)->get();

        if($request->has('search')) {

            $search_data = SupplierDetails::where('company_name', 'like', '%'. $request->search . '%')->get();

            $approvalss = Approvals::whereIn('supplier_id', $search_data->pluck('supplier_id')->toArray())->get();

            $applications = $applications->whereIn('approval_id', $approvalss->pluck('id')->toArray());

        }
        
        $applicants = $applications->orderBy('created_at','DESC')->paginate(10);
    
        $filter = ListingHelper::get_filter($this->searchFields);
        
        $searchType = 'simple_search';
        // dd(array($applicants));
        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.upcoming-approval',compact('page', 'applicants', 'filter', 'searchType', 'supplier_upcoming_approval'));

    }

    public function toggleStatus($id)
    {
        $supplier = SupplierDetails::where('supplier_id', $id)->first();
        
        // dd($supplier->status);

        // Toggle status between Active and Inactive
        $supplier->status = ($supplier->status === 'Inactive') ? 'Active' : 'Inactive';
        $supplier->save();

        ApprovalHistory::create([
                'user_id' => Auth::id(),
                'action' => 'Update Status',
                'remarks' => ($supplier->status === 'Active') ? 'Reactivated supplier' : 'Deactivated Supplier',
                'approval_step_id' => 0,
                'approval_id' => 0
            ]);

        $message = "Supplier status updated to {$supplier->status} successfully.";

        return redirect()->back()->with('success', $message);
    }

    public function accreditedSuppliers(Request $request) {
        
        $this->searchFields = ['company_name'];
        $page = new Page();
        $page->name = 'Active Suppliers';

        // $supplier_collection = SupplierDetails::where('status', 'Active')->where('vat_registered', 1);

        $supplier_collection = SupplierDetails::whereIn('status', ['Active', 'Inactive'])
        ->where('vat_registered', 1)
        // Sort Active (0) before Inactive (1); ListingHelper will append the updated_at sort
        ->orderByRaw("CASE WHEN status = 'Inactive' THEN 1 ELSE 0 END ASC");

        $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);
        
        $filter = ListingHelper::get_filter($this->searchFields);

        // if($request->has('search') && $request->filter_by != '') {
        //     if($request->filter_by == 'goods and services') {
        //         $supplier_services = SupplierServices::where('name', 'like', "%{$request->filter_by}%")->get();
        //     } else if ($request->filter_by == 'iso certification') {
        //         $certifications = SupplierCertifications::where('name', 'like', "%{$request->filter_by}%")->get();
        //     } else {
                
        //     }
        // }

        $searchType = 'simple_search';

        $supplier_active = SupplierDetails::where('status', 'Active')->get();

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.accredited-suppliers',compact('page', 'applicants', 'filter', 'searchType', 'supplier_active'));
    }

    // public function accreditedSuppliers(Request $request) {
        
    //     $this->searchFields = ['company_name'];
    //     $page = new Page();
    //     $page->name = 'Active Suppliers';

    //     // $supplier_collection = SupplierDetails::where('status', 'Active')->where('vat_registered', 1);

    //     $supplier_collection = SupplierDetails::whereIn('status', ['Active', 'Inactive'])
    //     ->where('vat_registered', 1);

    //     $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);
        
    //     $filter = ListingHelper::get_filter($this->searchFields);

    //     // if($request->has('search') && $request->filter_by != '') {
    //     //     if($request->filter_by == 'goods and services') {
    //     //         $supplier_services = SupplierServices::where('name', 'like', "%{$request->filter_by}%")->get();
    //     //     } else if ($request->filter_by == 'iso certification') {
    //     //         $certifications = SupplierCertifications::where('name', 'like', "%{$request->filter_by}%")->get();
    //     //     } else {
                
    //     //     }
    //     // }

    //     $searchType = 'simple_search';

    //     $supplier_active = SupplierDetails::where('status', 'Active')->get();

    //     return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.accredited-suppliers',compact('page', 'applicants', 'filter', 'searchType', 'supplier_active'));
    // }

    public function ongoingSuppliers() {

        $this->searchFields = ['company_name'];
        $page = new Page();
        $page->name = 'On-going Approval';

        $supplier_collection = SupplierDetails::where('status', 'On-going Approval');
            // ->orWhere('status', 'Waiting For Vendor Code');
        $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);
        
        $searchType = 'simple_search';

        $supplier_ongoing = SupplierDetails::where('status', 'On-going Approval')
            ->orWhere('status', 'Waiting For Vendor Code')->get();

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.ongoing',compact('page', 'applicants', 'filter', 'searchType','supplier_ongoing'));

    }

    public function rejectedSuppliers() {
        
        $this->searchFields = ['company_name'];
        $page = new Page();
        $page->name = 'Rejected Suppliers';

        $supplier_collection = SupplierDetails::where('status', 'Rejected');

        $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);
        
        $searchType = 'simple_search';

        $supplier_rejected = SupplierDetails::where('status', 'Rejected')->get();

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.rejected-suppliers',compact('page', 'applicants', 'filter', 'searchType', 'supplier_rejected'));
    }

    public function deactiveUsers($id) {

        $user = User::find($id);
        $user->supplier_details->status = 'Inactive';
        $user->supplier_details->save();

        return \Redirect::back()->with('success','The supplier is successfully Inactive.');

    }


    public function finalApproval() {
        
        $page = new Page();
        $page->name = 'For Approval';

        $supplier_collection = SupplierDetails::where('status', 'Waiting For Vendor Code');

        $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);

        $searchType = 'simple_search';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.final-approval',compact('page', 'applicants', 'filter', 'searchType'));

    }

    public function approveFinalApproval(Request $request) {


        $validator = \Validator::make($request->all(), [
            'code'  => 'size:6|alpha_num'
        ]);

        if($validator->fails()) return back()->with('error', $validator->errors()->first());

        $applicant = SupplierDetails::find($request->applicant_id);
        $applicant->code = $request->code;
        $applicant->status = 'Active';
        $applicant->save();

        // send vendor code to supplier
        $supp = User::find($applicant->supplier_id);
        Mail::to($supp->email)->send(new FinalApprovalNotification($supp, Setting::info()));

        return back()->with('success', 'Vendor code Successfully added!!');

    }

    public function passwordReset() {
        $page = new Page();
        $page->name = 'Password Reset';
        return view('theme.pmc_sms.supplier-portal.pages.approver.account.reset', compact('page'));
    }

    public function passwordUpdate(Request $request) {
        $personalInfo = $request->validate([
            'current_password' => ['required', function ($attribute, $value, $fail) {
                if (!\Hash::check($value, auth()->user()->password)) {
                    return $fail(__('The current password is incorrect.'));
                }
            }],
            'password' => [
                'required',
                'min:8',
                'regex:/[a-z]/', // must contain at least one lowercase letter
                'regex:/[A-Z]/', // must contain at least one uppercase letter
                'regex:/[0-9]/', // must contain at least one digit
                'regex:/[@$!%*#?&]/', // must contain a special character
            ],
            'confirm_password' => 'required|same:password',
        ]);

        auth()->user()->update(['password' => bcrypt($personalInfo['password'])]);

        auth()->logout();

        return redirect()->route('approver.login')->with('success', 'Password has been updated');
    }
    


    public function applicationsPending () 
    {

        $this->searchFields = ['name'];

        $page = new Page();
        $page->name = 'Pending Applicants';

        // $collection = SupplierApplicants::where('status', 'Pending');

        $collection = SupplierApplicants::where('status', 'Pending')
        ->when(request('date_from') && request('date_to'), function ($q) {
            $q->whereBetween('created_at', [request('date_from'), request('date_to')]);
        });

        $applicants = ListingHelper::simple_search_using_collection($collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);

        $searchType = 'simple_search';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.applicants-pending',compact('page', 'applicants', 'filter', 'searchType'));

    }

    public function applicationsApproved () 
    {
        $this->searchFields = ['name'];
        $page = new Page();
        $page->name = 'Approved Applicants';

        // $collection = SupplierApplicants::where('status', 'Approved');

        $collection = SupplierApplicants::where('status', 'Approved')
        ->when(request('date_from') && request('date_to'), function ($q) {
            $q->whereBetween('created_at', [request('date_from'), request('date_to')]);
        });

        $applicants = ListingHelper::simple_search_using_collection($collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);

        $searchType = 'simple_search';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.applicants-approved',compact('page', 'applicants', 'filter', 'searchType'));

    }

    public function applicationsRejected () 
    {

        $this->searchFields = ['name'];
        $page = new Page();
        $page->name = 'Reject Applicants';

        // $collection = SupplierApplicants::where('status', 'Disapproved');

        $collection = SupplierApplicants::where('status', 'Disapproved')
        ->when(request('date_from') && request('date_to'), function ($q) {
            $q->whereBetween('created_at', [request('date_from'), request('date_to')]);
        });

        $applicants = ListingHelper::simple_search_using_collection($collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);

        $searchType = 'simple_search';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.applicants-rejected',compact('page', 'applicants', 'filter', 'searchType'));

    }
    
    public function notifyApprover() {

        // get all is_current and pending approval steps

        $pendingSteps = ApproverSteps::where('is_current', '1')
            ->where('status', 'Pending')
            ->get();

        foreach($pendingSteps as $pending) {
            // 2 days || 5 days || 10 days
            if($pending->date_started->diffInDays(Carbon::now()) == 2 ||
                $pending->date_started->diffInDays(Carbon::now()) == 5 || 
                $pending->date_started->diffInDays(Carbon::now()) == 10 ) {
                    dd('aw');
            }

        }

    }

    public function settings () 
    {
            
        $setting = ApproversSetting::where('approver_id', Auth::user()->id)
            ->first();

        $page = new Page();
        $page->name = 'Settings';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.settings',compact('page','setting'));

    }

    public function postSettings (Request $request) 
    {
            
        $setting = ApproversSetting::where('approver_id', Auth::user()->id)->first();

        $input['approver_id'] = Auth::user()->id;
        $input['notif_for_new_suppliers'] = $request->input('notif_for_new_suppliers') ? 1:0;
        $input['notif_for_monthly_unapproved_request'] = $request->input('notif_for_monthly_unapproved_request') ? 1:0;
        $input['notif_to_forward_request_to_next_approver'] = $request->input('notif_to_forward_request_to_next_approver') ? 1:0;

        if($setting) {
            $setting->update($input);
        } else {
            ApproversSetting::create($input);
        }

        return back()->with('success', 'Settings successfully updated');

    }

    public function showHistory(Request $request) {

        $approval = Approvals::where('supplier_id', $request->supplier)
            ->first();

        $history = ApprovalHistory::where('approval_id', $approval->id)
            ->get();

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.reports.history',
            compact('history'));

    }

    public function recentActivities(Request $request) {

        $page = new Page();
        $page->name = 'Recent Activities';

        $curr_logged_user = ApproverTemplates::where('approver_id', Auth::id())->first();

        $approval_history = ApprovalHistory::where('user_id', auth()->user()->id)
            ->orderBy('id', 'DESC')
            ->get()->take(10);

        $last_approver = ApproverTemplates::where('sequence_no', 8)->first();

        $newly_accredited = ApprovalHistory::where('user_id', $last_approver->approver_id)
            ->orderBy('id', 'DESC')
            ->get()->take(10);

        $pendings = ApproverSteps::where('status','!=','Reject')
            ->where('approver_id',Auth::id())
            ->where('is_current', 1)
            ->count();

        $approves = ApproverSteps::where('status', 'Approved')
            ->where('approver_id',Auth::id())
            ->count();

        $hold = ApproverSteps::where('status', 'Hold')
            ->where('approver_id',Auth::id())
            ->count();

        $upcoming = ApproverSteps::where('is_current', 1)
            ->where('status', '!=','Reject')
            ->where('approver_id', '!=', Auth::id())
            ->where('sequence', '<', $curr_logged_user->sequence_no)
            ->count();

        $rejects = ApproverSteps::where('status', 'Reject')
            ->where('approver_id',Auth::id())
            ->count();

        $searchType = 'simple_search';

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.recent-activities',
            compact('page', 'approval_history', 'newly_accredited', 'pendings', 'approves', 'rejects', 'upcoming', 'hold'));

    }

    public function onetimeSupplier() {
        
        $this->searchFields = ['company_name'];

        $page = new Page();
        $page->name = 'One-Time Suppliers';

        // $supplier_collection = SupplierDetails::where('is_one_time', 1);

        $supplier_collection = SupplierDetails::where('is_one_time', 1)
        ->when(request('date_from') && request('date_to'), function ($q) {
            $q->whereBetween('date_established', [request('date_from'), request('date_to')]);
        });

        $applicants = ListingHelper::simple_search_using_collection($supplier_collection, $this->searchFields);

        $filter = ListingHelper::get_filter($this->searchFields);
        
        $searchType = 'simple_search';

        $supplier_onetime = SupplierDetails::where('is_one_time', 1)->get();

        return view('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.pages.approver.onetime-suppliers',compact('page', 'applicants', 'filter', 'searchType', 'supplier_onetime'));
    }

    public function sendExpirationMessage(Request $request) 
    {   
        // $receiver = User::where('email', $request->to)->first();
        $receiver = SupplierApplicants::where('email', $request->to)->first();
        $sender = User::where('email', $request->from)->first();
        $msg = $request->msg;

        $now = Date('Y-m-d');
        $expired_files = SupplierRequirements::where('validity', '<' , $now)
                        ->where('supplier_id', $request->supplier_id )
                        ->get();

        if ($receiver) {
         // send a message to the supplier
            Mail::to($receiver->email)
                ->send(new DocumentExpirationNotificationMessage($receiver,Setting::info(),$sender,$expired_files,$msg));
        }

        return response()->json(['status' => 'success', 'message' => 'Message Successfully Sent.']);
    }

    public function generateReport(Request $request) {

        $page = new Page;
        $page->name = 'Generate Report';
        $suppliers = [];
        $date_from = "1970-01-01 00:00:00";
        $date_to = now();
        $filter = "Active";
        $is_export = false;

        return view('theme.pmc_sms.supplier-portal.pages.evaluator.reports.generate-report', compact(
            'page',
            'date_from',
            'date_to',
            'filter',
            'is_export',
            'suppliers'
        ));
    }

    public function generateReportWithFilter(Request $request) {

        $page = new Page;
        $page->name = 'Generate Report';
        $date_from = $request->date_from;
        $date_to = $request->date_to;
        $filter = $request->report_filter;
        $is_export = true;
    
        if ($date_from == null) {
            $date_from = '1970-01-01 00:00:00';
        }
        if ($date_to == null) {
            $date_to = now();
        }
    
        if($filter == 'Active') {
            $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', 'Active')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
        }
        elseif($filter == 'Upcoming') {
            $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', '<>' , 'Active')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
        }
        elseif($filter == 'Rejected') {
            $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', 'Rejected')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
        }
        else {
            $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.is_one_time', '1')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
        }
    
        return view('theme.pmc_sms.supplier-portal.pages.evaluator.reports.generate-report', compact(
            'page',
            'date_from',
            'date_to',
            'filter',
            'is_export',
            'suppliers'
        ));
    }

    public function exportReport(Request $request)
    {
        $date_from = $request->date_from_csv;
        $date_to = $request->date_to_csv;
        $filter = $request->filter_csv;
    
        $headers = array(
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=sms_report.csv",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        );
    
        $columns = array('Vendor Code' ,'Company Name', 'TIN', 'Business Type', 'Organization Type', 'Business Product', 'Business Address', 'Vat Status', 'Date Established', 'Date Applied', 'Date Approved', 'Contact Person', 'Contact Email');
    
        if ($date_from == null) {
            $date_from = '1970-01-01 00:00:00';
        }
        if ($date_to == null) {
            $date_to = now();
        }
    
        switch ($filter) {
            case 'Active':
                $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', 'Active')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
                break;
    
            case 'Upcoming':
                $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', '<>' , 'Active')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
                break;
    
            case 'Rejected':
                $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.status', 'Rejected')
                            ->where('supplier_details.is_one_time', '0')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
                break;
            default:
                $suppliers = DB::table('supplier_details')
                            ->join('supplier_applicants', 'supplier_applicants.name', '=', 'supplier_details.company_name')
                            ->where('supplier_details.is_one_time', '1')
                            ->WhereBetween('supplier_details.created_at', [$date_from, $date_to])
                            ->orderBy('supplier_details.created_at', 'desc')->get();
                break;
        }
    
        $callback = function () use ($suppliers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
    
            foreach ($suppliers as $supplier) {
                fputcsv($file, array(
                                    $supplier->code,
                                    strtoupper($supplier->company_name), 
                                    preg_match('/[^0-9]/', $supplier->tin) > 0 ? $supplier->tin : wordwrap($supplier->tin ,3 , ' ' , true ),
                                    ucwords($supplier->business_type),
                                    ucwords($supplier->organization_type),
                                    ucwords($supplier->business_style),
                                    ucwords($supplier->city .", ".$supplier->country),
                                    ($supplier->vat_registered) ? "Vat Registered" : "Non-Vat Registered", 
                                    $supplier->date_established, 
                                    date('Y-m-d', strtotime($supplier->created_at)) , 
                                    date('Y-m-d', strtotime($supplier->approved_time)), 
                                    ucwords($supplier->contact_person), 
                                    $supplier->email)
                                );
            }
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }

    public function expiredFilesReport() {

        $page = new Page;
        $page->name = 'Suppliers Expired Files Report';
        $now = Date('Y-m-d');

        // $suppliers = SupplierRequirements::where('validity', '<' , $now)->get();
        // $suppliers = SupplierRequirements::where('validity', '<', $now)->distinct()->pluck('supplier_id');

        $suppliers = SupplierRequirements::where('validity', '<', $now)
                    ->join('supplier_details', 'supplier_requirements.supplier_id', '=', 'supplier_details.supplier_id')
                    ->where('supplier_details.status', 'Active')
                    ->select('supplier_requirements.supplier_id')
                    ->distinct()
                    ->pluck('supplier_id');
        // dd($suppliers);

        return view('theme.pmc_sms.supplier-portal.pages.evaluator.reports.expired-files-report', compact(
            'page',
            'suppliers'
        ));
    }

    // public function expiredFilesReport() {

    //     $page = new Page;
    //     $page->name = 'Suppliers Expired Files Report';
    //     $now = Date('Y-m-d');
    //     $suppliers = SupplierRequirements::where('validity', '<' , $now)->get();

    //     return view('theme.pmc_sms.supplier-portal.pages.evaluator.reports.expired-files-report', compact(
    //         'page',
    //         'suppliers'
    //     ));
    // }

    public function sendUpdatesMessage(Request $request) 
    {   
        $receiver = User::where('email', $request->to)->first();
        $sender = User::where('email', $request->from)->first();
        $msg = $request->msg;

        // send a message to the supplier
        Mail::to($receiver->email)
            ->send(new SendUpdateDetailsMessage($receiver,Setting::info(),$sender,$msg));

        return response()->json(['status' => 'success', 'message' => 'Message Successfully Sent.']);
    }
    

    

	// EXPORTS

	public function applicationsPendingExport()
	{
		$query = SupplierApplicants::where('status', 'pending');
		return $this->exportToExcel($query, 'pending_applications' . date('Y-m-d_His') . '.xls');
	}

	public function applicationsApprovedExport()
	{
		$query = SupplierApplicants::where('status', 'approved');
		return $this->exportToExcel($query, 'approved_applications' . date('Y-m-d_His') . '.xls');
	}

	public function applicationsRejectedExport()
	{
		$query = SupplierApplicants::where('status', 'disapproved');
		return $this->exportToExcel($query, 'rejected_applications' . date('Y-m-d_His') . '.xls');
	}

	public function onetimeSupplierExport()
	{
		$query = SupplierDetails::where('is_one_time', 1);
		return $this->exportToExcel($query, 'one_time_suppliers' . date('Y-m-d_His') . '.xls');
	}

}