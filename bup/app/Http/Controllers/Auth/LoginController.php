<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\ViewPermissions;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

use Validator;
use Auth;
use Session;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
    {
        if (Auth::attempt($request->only(['email', 'password']))) {
            if (auth()->user()->active) {
                return $this->sendLoginResponse($request);
            } else {
                auth()->logout();
                return back()->with('error', __('auth.login.inactive_user'));
            }
        }

        return back()->with('error', __('auth.login.incorrect_input'));
    }

    protected function redirectTo()
    {
        $login_time = date('m/d/Y h:i:s a');
        $user_id = \Auth::user()->id;
        $user_details = \Auth::user()::find($user_id);

        $ip_address = $_SERVER['REMOTE_ADDR'];
        $user_details_browser = explode('][',$user_details->browser_type);

        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $browser_name = 'Unknown';
        $platform = 'Unknown';

        if (preg_match('/linux/i', $user_agent)) {
            $platform = 'linux';
        }
        elseif (preg_match('/macintosh|mac os x/i', $user_agent)) {
            $platform = 'mac';
        }
        elseif (preg_match('/windows|win32/i', $user_agent)) {
            $platform = 'windows';
        }

        if(preg_match('/MSIE/i',$user_agent) && !preg_match('/Opera/i',$user_agent))
        {
            $browser_name = 'Internet Explorer';
        }
        elseif(preg_match('/Firefox/i',$user_agent))
        {
            $browser_name = 'Mozilla Firefox';
        }
        elseif(preg_match('/Chrome/i',$user_agent))
        {
            $browser_name = 'Google Chrome';
        }
        elseif(preg_match('/Safari/i',$user_agent))
        {
            $browser_name = 'Apple Safari';
        }
        elseif(preg_match('/Opera/i',$user_agent))
        {
            $browser_name = 'Opera';
        }
        elseif(preg_match('/Netscape/i',$user_agent))
        {
            $browser_name = 'Netscape';
        }

        if (count($user_details_browser) > 1) {
            $user_details_browser_last = $user_details_browser[1];
        }else {
            $user_details_browser_last = $browser_name ." with IP address ".$ip_address." in a " .$platform ." PC.";
        }

        $user_details_browser_new = $browser_name ." with IP address ".$ip_address." in a " .$platform ." PC.";
        $user_details_browser_new = explode(',', $user_details_browser_new);
        $user_details_browser_last = explode(',', $user_details_browser_last);
        $user_details_browser = array_merge($user_details_browser_last,$user_details_browser_new);
        $browser_type = implode('][', $user_details_browser);

        if($user_details) {
            $user_details->last_login_at = $user_details->last_login_aat;
            $user_details->browser_type = $browser_type;
            $user_details->last_login_aat = $login_time;
            $user_details->save();
        }

        if (\Auth::user()->role_id == env('SUPPLIER_ID')) {
            if(\Auth::user()->account_updated == 1){
                return route('sms.auth.profile.view',Auth::id());           
            } else {
                return route('sms.auth.profile.edit');
            }
        } else if( \Auth::user()->role_id == env('APPROVER_ID')) {
            return route('approver.recent-activities');
        } else if( \Auth::user()->role_id == env('EVALUATOR_ID')) {
            return route('evaluator.dashboard');
        }

        return route('dashboard');
    }

    protected function loggedOut()
    {
        $msg = Session::get('success');

        return redirect()->route('home')->with('msg', $msg);
    }
}
