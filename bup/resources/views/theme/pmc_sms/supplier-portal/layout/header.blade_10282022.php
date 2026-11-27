<header id="header" class="full-header transparent-header no-sticky dark">
    <div id="header-wrap" class>
        <div class="container">
            <div class="header-row">
                <div id="logo">
                    <a href="{{ route('home') }}" class="standard-logo"><img src="{{ Setting::get_company_logo_storage_path() }}" alt="PMC"></a>
                    <a href="{{ route('home') }}" class="retina-logo"><img style="height:55px !important;" src="{{ Setting::get_company_logo_storage_path() }}" alt="PMC"></a>  
                </div>
                
                <div id="primary-menu-trigger">
                    <svg class="svg-trigger" viewBox="0 0 100 100">
                        <path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path>
                        <path d="m 30,50 h 40"></path>
                        <path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path>
                    </svg>
                </div>
                
                <nav class="primary-menu" class="with-arrows style-2 center">
                    @include('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.menu')
                </nav>

            </div>
        </div>
    </div>
</header>
<div class="header-wrap-clone"></div>

@if(Session::has('success') || Session::has('error'))
    <div class="container">
        <div class="row mb-20">
            <div class="col-md-12 mt-3">
                @if(Session::has('success'))
                    <div class="style-msg successmsg">
                        <div class="sb-msg"><i class="icon-thumbs-up"></i><strong> Success:</strong> {{ session()->get('success') }}</div>
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    </div>   
                @endif
                @if(Session::has('error') )
                    <div class="style-msg errormsg">
                        <div class="sb-msg"><i class="icon-remove"></i><strong> Error: </strong> {{ session()->get('error') }}</div>
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    </div>   
                @endif
            </div>
        </div>
    </div>
@endif


@if(auth()->user() && !is_null(auth()->user()->password_last_updated_at) && 
    $age = \Carbon\Carbon::parse(auth()->user()->password_last_updated_at)->diff(\Carbon\Carbon::now())->days > 100 && auth()->user()->role_id == env('APPROVER_ID') )

<div class="container mt-5">
    <h3> Your password is more than <span style="color:red;">{{ $age }}</span> days <small> please click the <a href="{{ route('approver.password-reset') }}"> link </a> to update your password. </small></h3>
</div>

@endif 
