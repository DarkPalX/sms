<?php


Route::get('/test-supplier-all-fields', function () {

    $pdo = null;

    try {

        $pdo = DB::connection('sqlsrv')->getPdo();

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->beginTransaction();

        $email = 'all-fields-' . uniqid() . '@example.invalid';

        Log::info('ALL FIELDS TEST: START');

        $sql = "
            INSERT INTO supplier_applicants (
                name,
                address,
                commodities,
                contact_person,
                territory,
                designation,
                email,
                status,
                contact_person1,
                contact_person2,
                contact_person3,
                contact_person4,
                designation1,
                designation2,
                designation3,
                designation4,
                email1,
                email2,
                email3,
                email4,
                created_at,
                updated_at
            )
            OUTPUT INSERTED.id
            VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?
            )
        ";

        Log::info('ALL FIELDS TEST: BEFORE PREPARE');

        $stmt = $pdo->prepare($sql);

        Log::info('ALL FIELDS TEST: BEFORE EXECUTE');

        $stmt->execute([
            'TEST COMPANY',
            'TEST ADDRESS',
            'TEST COMMODITY',
            'TEST CONTACT',
            'Local',
            'Manager',
            $email,
            'Pending',

            'TEST CONTACT 1',
            null,
            null,
            null,

            'Assistant Manager',
            null,
            null,
            null,

            'contact1@example.invalid',
            null,
            null,
            null,

            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        ]);

        Log::info('ALL FIELDS TEST: EXECUTE COMPLETED');

        $id = $stmt->fetchColumn();

        if (!$id) {
            throw new Exception('No inserted ID returned.');
        }

        Log::info('ALL FIELDS TEST: INSERT SUCCESS', [
            'id' => $id
        ]);

        $pdo->rollBack();

        return response()->json([
            'success' => true,
            'inserted_id' => $id,
            'rolled_back' => true
        ]);

    } catch (\Throwable $e) {

        if ($pdo && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        Log::error('ALL FIELDS TEST: FAILED', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }

});


Route::get('/test-supplier-pdo', function () {

    $pdo = null;

    try {

        $pdo = DB::connection('sqlsrv')->getPdo();

        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $email = 'pdo-test-' . uniqid() . '@example.invalid';

        Log::info('PDO TEST: START');

        $pdo->beginTransaction();

        Log::info('PDO TEST: TRANSACTION STARTED');

        // Test a minimal insert first
        $sql = "
            INSERT INTO supplier_applicants (
                name,
                address,
                contact_person,
                territory,
                email,
                status,
                created_at,
                updated_at
            )
            OUTPUT INSERTED.id
            VALUES (?, ?, ?, ?, ?, ?, GETDATE(), GETDATE())
        ";

        Log::info('PDO TEST: BEFORE PREPARE');

        $stmt = $pdo->prepare($sql);

        Log::info('PDO TEST: BEFORE EXECUTE');

        $stmt->execute([
            'PDO TEST COMPANY',
            'PDO TEST ADDRESS',
            'PDO TEST CONTACT',
            'Local',
            $email,
            'Pending'
        ]);

        Log::info('PDO TEST: EXECUTE COMPLETED');

        $id = $stmt->fetchColumn();

        Log::info('PDO TEST: INSERT SUCCESS', [
            'id' => $id
        ]);

        $pdo->rollBack();

        Log::info('PDO TEST: ROLLBACK SUCCESS');

        return response()->json([
            'success' => true,
            'inserted_id' => $id,
            'rolled_back' => true
        ]);

    } catch (\Throwable $e) {

        if ($pdo && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        Log::error('PDO TEST: FAILED', [
            'message' => $e->getMessage(),
            'code' => $e->getCode()
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }

});




Route::get('/sqlsrv-diagnostics', function () {

    try {

        $pdo = DB::connection('sqlsrv')->getPdo();

        return response()->json([
            'success' => true,
            'php_version' => PHP_VERSION,

            'driver' => $pdo->getAttribute(
                PDO::ATTR_DRIVER_NAME
            ),

            'client_version' => $pdo->getAttribute(
                PDO::ATTR_CLIENT_VERSION
            ),

            'server_version' => $pdo->getAttribute(
                PDO::ATTR_SERVER_VERSION
            ),

            'extensions' => [
                'sqlsrv' => extension_loaded('sqlsrv'),
                'pdo_sqlsrv' => extension_loaded('pdo_sqlsrv'),
                'odbc' => extension_loaded('odbc'),
            ],
        ]);

    } catch (\Throwable $e) {

        \Log::error('SQLSRV DIAGNOSTIC FAILED', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }

});


Route::get('/php-diagnostics', function () {

    return response()->json([
        'php_version' => PHP_VERSION,
        'max_execution_time' => ini_get('max_execution_time'),
        'default_socket_timeout' => ini_get('default_socket_timeout'),
        'memory_limit' => ini_get('memory_limit'),
        'pdo_drivers' => PDO::getAvailableDrivers(),
        'loaded_ini' => php_ini_loaded_file(),
    ]);

});

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

Route::get('/test-applicant-laravel', function () {

    $db = DB::connection('sqlsrv');

    try {

        Log::info('APPLICANT TEST: START');

        $email = 'laravel-test-' . uniqid() . '@example.invalid';

        $data = [
            'name' => 'LARAVEL DIAGNOSTIC',
            'address' => 'TEST ADDRESS',
            'commodities' => 'TEST COMMODITY',
            'territory' => 'Local',
            'contact_person' => 'TEST CONTACT',
            'designation' => 'Manager',
            'email' => $email,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        Log::info('APPLICANT TEST: BEFORE INSERT');

        // No transaction, no insertGetId
        $result = $db->table('supplier_applicants')->insert($data);

        Log::info('APPLICANT TEST: INSERT COMPLETED', [
            'result' => $result
        ]);

        Log::info('APPLICANT TEST: VERIFYING');

        $record = $db->table('supplier_applicants')
            ->where('email', $email)
            ->first();

        Log::info('APPLICANT TEST: VERIFIED', [
            'found' => (bool) $record,
            'id' => $record ? $record->id : null,
        ]);

        return response()->json([
            'success' => true,
            'inserted' => $result,
            'verified' => (bool) $record,
            'id' => $record ? $record->id : null,
        ]);

    } catch (\Throwable $e) {

        Log::error('APPLICANT TEST: FAILED', [
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }

});


Route::get('approval-progress', 'SupplierPortal\FrontController@checkApprovalProgress');
Route::post('validate-email', 'SupplierPortal\FrontController@validateEmail')->name('validate.email');
Route::post('validate-vendor', 'SupplierPortal\FrontController@validateVendor')->name('validate.vendor');

Route::prefix('sp')->group(function () {

	Route::get('/', function(){
		return redirect(route('sp.login'));
	});

	Route::get('/supplier-portal', function() {
       return redirect(route('sp.login'));
   	});

   	Route::get('/becoming-a-supplier', function() {
       return redirect(route('sp.login'));
   	});

    Route::get('/register', 'SupplierPortal\FrontController@register')->name('sp.register');
    Route::get('/login', 'SupplierPortal\FrontController@login')->name('sp.login');
    
    Route::post('/submit-registration', 'SupplierPortal\FrontController@submit_registration')->name('sp.submit-registration');

	Route::group(['middleware' => 'authenticated' ], function() {    

	    Route::get('/update-profile', 'SupplierPortal\Supplier\SupplierProfileController@edit')->name('sms.auth.profile.edit');
		Route::get('/permanent-supplier-form', 'SupplierPortal\Supplier\SupplierProfileController@permanentProfile')->name('sms.auth.profile.permanent');

	    Route::patch('/update-profile', 'SupplierPortal\Supplier\SupplierProfileController@update')->name('sms.auth.profile.update');    
	    Route::get('/submit-to-approver/{supplier}', 'SupplierPortal\Supplier\SupplierProfileController@submit_to_approver')->name('sms.auth.profile.submit');

	    Route::post('/request-update-sections', 'SupplierPortal\Supplier\SupplierProfileController@requestUpdateSection')
	    	->name('request-update-sections');

	    Route::get('/request-for-update/{id}', 'SupplierPortal\Supplier\SupplierProfileController@updateRequest')
	    	->name('update-request');

	    Route::post('/approve-supplier', 'SupplierPortal\Supplier\ApproverController@approve_supplier')->name('sms.approver.supplier.approve');  
	    Route::post('/disapprove-supplier', 'SupplierPortal\Supplier\ApproverController@disapprove_supplier')->name('sms.approver.supplier.disapprove');  
	    //Route::patch('/profile/{id}', 'SupplierPortal\Supplier\SupplierProfileController@profile')->name('sms.auth.profile.view');
		
		Route::post('upload-files', 'SupplierPortal\Supplier\SupplierProfileController@upload')->name('uploaded-files');

		Route::get('/profile/{email?}', 'SupplierPortal\Supplier\SupplierProfileController@profile')->name('sms.auth.profile.view');   

		Route::get('/print/profile/{email?}', 'SupplierPortal\Supplier\SupplierProfileController@printProfile')->name('sms.auth.print-profile.view');   

		Route::post('/send-message', 'SupplierPortal\Supplier\SupplierProfileController@sendMessage')->name('sms.message');

		Route::get('/messages', 'SupplierPortal\Supplier\SupplierProfileController@messages')->name('sms.messages');   
		Route::get('/message/{to}/convo', 'SupplierPortal\Supplier\SupplierProfileController@getConvo')->name('sms.convo');  


		Route::get('/change-password', 'SupplierPortal\FrontController@passwordReset')->name('sms.password-reset');
		Route::post('/change-password', 'SupplierPortal\FrontController@passwordUpdate')->name('sms.password-update');

		Route::post('/remove-attachment', 'SupplierPortal\Supplier\SupplierProfileController@removeUploadedFile')->name('sms.remove-attachment');

		Route::post('/email-update', 'SupplierPortal\Supplier\SupplierProfileController@emailUpdate')->name('sms.email-update');

	});

    Route::get('/{any}', 'SupplierPortal\FrontController@page')->where('any', '.*');

});


Route::prefix('approver')->group(function () {

	Route::get('/', function(){
		return redirect(route('approver.login'));
	});

	Route::get('/login', 'SupplierPortal\Approver\ApproverController@login')->name('approver.login');

	Route::group(['middleware' => 'authenticated' ], function() {  
		Route::get('/dashboard', 'SupplierPortal\Approver\ApproverController@dashboard')->name('approver.dashboard');

		Route::post('/send-message', 'SupplierPortal\Approver\ApproverController@sendMessage')->name('approver.message');

		Route::get('/messages', 'SupplierPortal\Approver\ApproverController@messages')->name('approver.messages');
		Route::get('/message/{to}/convo', 'SupplierPortal\Approver\ApproverController@getConvo')->name('approver.convo'); 

		Route::get('/upcoming-approval', 'SupplierPortal\Approver\ApproverController@upcomingApproval')->name('approver.upcoming-approval');
		Route::get('/accredited-suppliers', 'SupplierPortal\Approver\ApproverController@accreditedSuppliers')
			->name('approver.accredited-suppliers');
		Route::get('/rejected-suppliers', 'SupplierPortal\Approver\ApproverController@rejectedSuppliers')
			->name('approver.rejected-suppliers');
		Route::get('/supplier/approval', 'SupplierPortal\Approver\ApproverController@finalApproval')->name('approver.approval');

		Route::get('/pending-applications', 'SupplierPortal\Approver\ApproverController@applicationsPending')->name('approver.applications-pending');
		Route::get('/pending-applications/export', 'SupplierPortal\Approver\ApproverController@applicationsPendingExport')->name('approver.applications-pending.export');

		Route::get('/approved-applications', 'SupplierPortal\Approver\ApproverController@applicationsApproved')->name('approver.applications-approved');
		Route::get('/approved-applications/export', 'SupplierPortal\Approver\ApproverController@applicationsApprovedExport')->name('approver.applications-approved.export');

		Route::get('/rejected-applications', 'SupplierPortal\Approver\ApproverController@applicationsRejected')->name('approver.applications-rejected');
		Route::get('/rejected-applications/export', 'SupplierPortal\Approver\ApproverController@applicationsRejectedExport')->name('approver.applications-rejected.export');

		Route::get('/ongoing', 'SupplierPortal\Approver\ApproverController@ongoingSuppliers')->name('approver.ongoing-suppliers');

		Route::get('/onetime-suppliers', 'SupplierPortal\Approver\ApproverController@onetimeSupplier')->name('approver.onetime-suppliers');	
		Route::get('/onetime-suppliers/export', 'SupplierPortal\Approver\ApproverController@onetimeSupplierExport')->name('approver.onetime-suppliers.export');	

		Route::get('/deactivate-user/{id}', 'SupplierPortal\Approver\ApproverController@deactiveUsers')->name('approver.deactivate-user');

		Route::post('/supplier/approval', 'SupplierPortal\Approver\ApproverController@approveFinalApproval')->name('approver.approved');


		Route::get('/notif-approver', 'SupplierPortal\Approver\ApproverController@notifyApprover');

		Route::get('/recent-supplier-activities', 'SupplierPortal\Approver\ApproverController@recentActivities')->name('approver.recent-activities');

		Route::get('/changes-password', 'SupplierPortal\Approver\ApproverController@passwordReset')->name('approver.password-reset');
		Route::post('/change-password', 'SupplierPortal\Approver\ApproverController@passwordUpdate')->name('approver.password-update');

		Route::get('/settings', 'SupplierPortal\Approver\ApproverController@settings')->name('approver.settings');
		Route::post('/settings', 'SupplierPortal\Approver\ApproverController@postSettings')->name('approver.post-settings');

		//Route::get('/reports', 'SupplierPortal\Approver\ReportsController@index')->name('approver.reports');
		Route::get('/reports-initial-registration', 'SupplierPortal\Approver\ReportsController@getInitialRegistration')->name('approver.reports-initial-registration');
		Route::get('reports/initial-registration/export', 'SupplierPortal\Approver\ReportsController@exportInitialRegistration')->name('approver.reports.initial-registration.export');

		Route::get('/reports-sis-submission', 'SupplierPortal\Approver\ReportsController@getSISSubmissions')->name('approver.reports-sis-submission');
		Route::get('reports/sis-submission/export', 'SupplierPortal\Approver\ReportsController@exportSISSubmission')->name('approver.reports.sis-submission.export');

		Route::get('/reports-for-approval', 'SupplierPortal\Approver\ReportsController@getForApprovals')->name('approver.reports-for-approval');
		Route::get('reports/for-approval/export', 'SupplierPortal\Approver\ReportsController@exportForApprovals')->name('approver.reports.for-approval.export');

		Route::get('/reports-approved-suppliers', 'SupplierPortal\Approver\ReportsController@getApprovedSuppliers')->name('approver.reports-approved-suppliers');
		Route::get('reports/approved-suppliers/export', 'SupplierPortal\Approver\ReportsController@exportApprovedSuppliers')->name('approver.reports.approved-suppliers.export');

		Route::get('/classic-data', 'SupplierPortal\Approver\ClassicController@index')->name('approver.classic-data');
		Route::get('/classic-data/export', 'SupplierPortal\Approver\ClassicController@suppliersFromClassicExport')->name('approver.classic-data.export');
		Route::get('/classics', 'SupplierPortal\Approver\ClassicController@show')->name('approver.classics');


		Route::post('/classic-data', 'SupplierPortal\Approver\ClassicController@upload')->name('approver.classic-post-data');
		Route::post('/pioneer-data', 'SupplierPortal\Approver\ClassicController@uploadPioneers')->name('approver.pioneer-post-data');

		Route::get('/show-history', 'SupplierPortal\Approver\ApproverController@showHistory')->name('approver.show-history');

		// Document expiration message notification
		Route::post('/send-notification-message', 'SupplierPortal\Approver\ApproverController@sendExpirationMessage')->name('approver.notification-message');

		// Generate Reports
		Route::get('/generate-report', 'SupplierPortal\Approver\ApproverController@generateReport')->name('evaluator.generate-report');

		// Generate Reports With Filter
		Route::post('/generate-report-with-filter', 'SupplierPortal\Approver\ApproverController@generateReportWithFilter')->name('evaluator.generate-report-with-filter');

		// Export Report
		Route::post('/export-report','SupplierPortal\Approver\ApproverController@exportReport')->name('export.report_csv');

		// Suppliers Expired Files Report
		Route::get('/expired-files', 'SupplierPortal\Approver\ApproverController@expiredFilesReport')->name('evaluator.expired-files');

		// Document expiration message notification
		Route::post('/send-update-message', 'SupplierPortal\Approver\ApproverController@sendUpdatesMessage')->name('approver.send-update-message');
		
        //Status Toggle
        Route::post('/supplier-applicants/{id}/toggle-status', 'SupplierPortal\Approver\ApproverController@toggleStatus')->name('approver.toggle-status');
	});

});

Route::prefix('evaluator')->group(function () {

	Route::get('/', function(){
		return redirect(route('evaluator.login'));
	});

	Route::get('/login', 'SupplierPortal\Evaluator\EvaluatorsController@login')->name('evaluator.login');

	Route::group(['middleware' => 'authenticated' ], function() {  
		
		Route::get('/dashboard', 'SupplierPortal\Evaluator\EvaluatorsController@dashboard')->name('evaluator.dashboard');
		Route::get('/accredited-suppliers', 'SupplierPortal\Evaluator\EvaluatorsController@accreditedSuppliers')
			->name('evaluator.accredited-suppliers');
		Route::get('/rejected-suppliers', 'SupplierPortal\Evaluator\EvaluatorsController@rejectedSuppliers')
			->name('evaluator.rejected-suppliers');

		//Route::get('/reports', 'SupplierPortal\Evaluator\ReportsController@index')->name('evaluator.reports');
		Route::get('/reports-initial-registration', 'SupplierPortal\Evaluator\ReportsController@getInitialRegistration')->name('evaluator.reports-initial-registration');
		Route::get('/reports-sis-submission', 'SupplierPortal\Evaluator\ReportsController@getSISSubmissions')->name('evaluator.reports-sis-submission');
		Route::get('/reports-for-approval', 'SupplierPortal\Evaluator\ReportsController@getForApprovals')->name('evaluator.reports-for-approval');
		Route::get('/reports-approved-suppliers', 'SupplierPortal\Evaluator\ReportsController@getApprovedSuppliers')->name('evaluator.reports-approved-suppliers');

		Route::get('/show-history', 'SupplierPortal\Evaluator\EvaluatorsController@showHistory')->name('evaluator.show-history');

		Route::get('/changes-password', 'SupplierPortal\Evaluator\EvaluatorsController@passwordReset')->name('evaluator.password-reset');
		Route::post('/change-password', 'SupplierPortal\Evaluator\EvaluatorsController@passwordUpdate')->name('evaluator.password-update');

	});

});