<?php

namespace App\Http\Controllers\SupplierPortal\Approver;

use Facades\App\Helpers\ListingHelper;
use App\Helpers\ModelHelper;
use App\Http\Controllers\Controller;
use App\SupplierModels\SupplierCategoryMaster;
use App\SupplierModels\SupplierCategoriesCustomFields;
use App\SupplierModels\SupplierApplicants;
use App\SupplierModels\SupplierDetails;
use App\SupplierModels\SupplierOfficers;
use App\SupplierModels\SupplierContactDetails;
use App\SupplierModels\SupplierBankDetails;
use App\SupplierModels\SupplierServices;
use App\SupplierModels\SupplierRequirements;
use App\SupplierModels\SupplierCredits;
use App\SupplierModels\SupplierCertifications;
use App\SupplierModels\SupplierCustomers;
use App\SupplierModels\SupplierFinancialStatus;
use App\SupplierModels\ApproverTemplates;
use App\SupplierModels\ApproverSteps;
use App\SupplierModels\Approvals;
use App\SupplierModels\ApprovalHistory;
use App\Permission;
use App\Page;
use Illuminate\Http\Request;
use App\User;
use Auth;
use App\Message;
use App\Mail\RejectedSupplierNotification;
use App\Mail\NextApproverNotification;
use App\Mail\SupplierOnHoldNotification;
use App\Mail\PreviousApproverNotification;
use App\Mail\ApprovedSupplierNotification;
use Mail;
use App\Helpers\Webfocus\Setting;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;


class ReportsController extends Controller
{

	function __construct() {
//		$this->middleware('supplier');
	}


	public function index() {

		$page = new Page;
		$page->name = 'Reports';

		$initial_regs = $this->getInitialRegistration();

		// $sis_submission = $this->getSISSubmissions();

		// $for_approvals = $this->getForApprovals();

		// $active_suppliers = $this->getApprovedSuppliers();

		

	}


	public function getInitialRegistration(Request $request) {

		$page = new Page;
		$page->name = 'Initial Registrations';

		// $initial_regs = SupplierApplicants::where('status', 'pending')->paginate(20);

		$query = SupplierApplicants::where('status', 'pending');

		if ($request->has('search') && !empty($request->search)) {
			$search = $request->search;

			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				->orWhere('contact_person', 'like', "%{$search}%")
				->orWhere('status', 'like', "%{$search}%");
			});
		}

		$initial_regs = $query->paginate(20);

		$initial_regs->appends($request->all());


		return view('theme.pmc_sms.supplier-portal.pages.approver.reports.pending-supplier', compact('page', 'initial_regs'));
	}

	public function getSISSubmissions(Request $request)
	{
		$page = new Page;
		$page->name = 'SIS For Submission';

		// Base query: Approved applicants
		$query = SupplierApplicants::where('status', 'Approved');

		// --- 🔍 Apply Search Filter ---
		if ($request->has('search') && !empty($request->search)) {
			$search = $request->search;

			$query->where(function ($q) use ($search) {
				$q->where('name', 'like', "%{$search}%")
				->orWhere('contact_person', 'like', "%{$search}%")
				->orWhere('status', 'like', "%{$search}%");
			});
		}

		$approved_applicants = $query->get();

		$applicantss = [];

		foreach ($approved_applicants as $applicant) {

			if ($applicant->has_account) {
				if ($user = $applicant->user_obj) {

					$applicant_details = SupplierDetails::where('supplier_id', $user->id)->first();

					if ($applicant_details) {
						if ($applicant_details->status == 'Applicant') {
							$applicantss[] = $applicant;
						}
					} else {
						$applicantss[] = $applicant;
					}

				} else {
					$applicantss[] = $applicant;
				}
			}
		}

		$perPage = 20;
		$currentPage = LengthAwarePaginator::resolveCurrentPage();
		$start = ($currentPage - 1) * $perPage;

		$currentPageCollection = collect($applicantss)->slice($start, $perPage)->values();
		$sis_submission = new LengthAwarePaginator($currentPageCollection, count($applicantss), $perPage);
		$sis_submission->setPath($request->url());
		$sis_submission->appends($request->all()); // keep search query in pagination links

		return view('theme.pmc_sms.supplier-portal.pages.approver.reports.sis-for-submission', compact('page', 'sis_submission'));
	}


	// public function getSISSubmissions() {

	// 	$page = new Page;
	// 	$page->name = 'SIS For Submission';

	// 	$applicantss = [];

	// 	$approved_applicants = SupplierApplicants::where('status', 'Approved')
	// 		->get();

	// 	foreach( $approved_applicants as $applicant ) {

	// 		if( $applicant->has_account ) {

	// 			if( $user = $applicant->user_obj ) {

	// 				$applicant_details = SupplierDetails::where('supplier_id', $user->id)
	// 					->first();

	// 				if( $applicant_details ) { 
						
	// 					if($applicant_details->status == 'Applicant') array_push($applicantss, $applicant);

	// 				} else {
	// 					array_push($applicantss, $applicant);
	// 				}

	// 			} else {

	// 				array_push($applicantss, $applicant);

	// 			}

	// 		} 

	// 	}

	// 	$perPage = 20;

	// 	$currentPage = LengthAwarePaginator::resolveCurrentPage();

	// 	if ($currentPage == 1) {
	// 	    $start = 0;
	// 	}
	// 	else {
	// 	    $start = ($currentPage - 1) * $perPage;
	// 	}

	// 	$currentPageCollection = collect($applicantss)->slice($start, $perPage)->all();

	// 	$sis_submission = new LengthAwarePaginator($currentPageCollection, count($applicantss), $perPage);

	// 	$sis_submission->setPath(LengthAwarePaginator::resolveCurrentPath());

	// 	return view('theme.pmc_sms.supplier-portal.pages.approver.reports.sis-for-submission', compact('page', 'sis_submission'));

	// 	/*return SupplierDetails::where('status', 'Applicant')
	// 		->get();*/
	// }

	public function getForApprovals(Request $request) {

		$page = new Page;
		$page->name = 'For Approval';

		// $for_approvals  = SupplierDetails::where('status', 'On-going Approval')->paginate(20);

		$query = SupplierDetails::where('status', 'On-going Approval');

		if ($request->has('search') && !empty($request->search)) {
			$search = $request->search;

			$query->where(function ($q) use ($search) {
				$q->where('company_name', 'like', "%{$search}%");
				// ->orWhere('contact_person', 'like', "%{$search}%")
				// ->orWhere('status', 'like', "%{$search}%");
			});
		}

		$for_approvals = $query->paginate(20);

		$for_approvals->appends($request->all());



		foreach( $for_approvals  as $ongoing ) {

			$approval = Approvals::where('supplier_id', $ongoing->supplier_id)->first();
			$current_approver = ApproverSteps::where('approval_id', $approval->id)
				->where('is_current', 1)->first();

			$ongoing->current_approver = $current_approver;

		}

		return view('theme.pmc_sms.supplier-portal.pages.approver.reports.for-approval', compact('page', 'for_approvals'));

	}

	public function getApprovedSuppliers(Request $request) {

		$page = new Page;
		$page->name = 'Active Suppliers';

		// $active_suppliers =  SupplierDetails::where('status', 'Active')->paginate(20);

		$query = SupplierDetails::where('status', 'Active');

		if ($request->has('search') && !empty($request->search)) {
			$search = $request->search;

			$query->where(function ($q) use ($search) {
				$q->where('company_name', 'like', "%{$search}%");
			});
		}

		$active_suppliers = $query->paginate(20);

		$active_suppliers->appends($request->all());

		return view('theme.pmc_sms.supplier-portal.pages.approver.reports.active-suppliers', compact('page', 'active_suppliers'));

	}

	// EXPORTS

	public function exportInitialRegistration()
	{
		$query = SupplierApplicants::where('status', 'pending');
		return $this->exportToExcel($query, 'initial_registrations' . date('Y-m-d_His') . '.xls');
	}

	public function exportForApprovals()
	{
		$query = SupplierDetails::where('status', 'On-going Approval');
		return $this->exportToExcel($query, 'for_approvals' . date('Y-m-d_His') . '.xls');
	}

	public function exportApprovedSuppliers()
	{
		$query = SupplierDetails::where('status', 'Active');
		return $this->exportToExcel($query, 'active_suppliers' . date('Y-m-d_His') . '.xls');
	}

	public function exportSISSubmission()
	{
		$query = SupplierApplicants::where('status', 'Approved');
		return $this->exportToExcel($query, 'sis_submissions' . date('Y-m-d_His') . '.xls');
	}

	

	


	// DRAFT FOR SPECIFIED COLUMNS

	// public function exportInitialRegistration()
	// {
	// 	// Get ALL supplier applicants — no pagination, no filters
	// 	$rows = SupplierApplicants::orderBy('created_at', 'desc')->get();

	// 	$filename = 'all_suppliers_' . date('Y-m-d_His') . '.xls';
	// 	$headers = [
	// 		'Content-Type'        => 'application/vnd.ms-excel',
	// 		'Content-Disposition' => "attachment; filename=\"$filename\"",
	// 	];

	// 	$callback = function () use ($rows) {
	// 		$file = fopen('php://output', 'w');

	// 		// Header row
	// 		fputcsv($file, ['Date Applied', 'Contact Person', 'Company', 'Status'], "\t");

	// 		foreach ($rows as $r) {
	// 			fputcsv($file, [
	// 				$r->created_at->format('Y-m-d H:i:s'),
	// 				strtoupper($r->contact_person),
	// 				strtoupper($r->name),
	// 				strtoupper($r->status),
	// 			], "\t");
	// 		}

	// 		fclose($file);
	// 	};

	// 	return response()->stream($callback, 200, $headers);
	// }



}