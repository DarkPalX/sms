<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="SemiColonWeb" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Stylesheets
    ============================================= -->
    <link rel="shortcut icon" href="{{ Setting::get_company_favicon_storage_path() }}" type="image/x-icon" />
    <link href="{{ asset('css/google_font.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/bootstrap.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/swiper.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/dark.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/font-icons.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/animate.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/magnific-popup.css') }}" type="text/css" />
    
    <!-- DatePicker CSS -->
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/datepicker.css') }}" type="text/css" />
    
    <!-- Bootstrap File Upload CSS -->
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/image-uploader.min.css') }}" type="text/css">    
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/responsive.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/plugins/construction/css/colors.css') }}" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/style.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('theme/pmc_sms/supplier-portal/css/custom.css') }}" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

    <!-- Font Style -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,500,600,700,800,900' rel='stylesheet' type='text/css'>

    <style>
        .heading-block:after{
            border-top: 0px;
        }
        #wrapper.clearfix #page-title.page-title-nobg {
            background-image: url("imgs/bg2.png") !important;
            background-position: bottom !important;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            background-attachment: fixed !important;
        }
        #wrapper.clearfix #page-title.page-title-nobg:before {
            content: '';
            min-width: 100%;
            min-height: 100%;
            background-color: #ffffffd1;
            position: absolute;
            top: 0;
        }
    </style>
 
    @if ($page->name == 'Home')
        <title>{{ Setting::info()->company_name }}</title>
    @else
        <title>{{ (empty($page->meta_title) ? $page->name:$page->meta_title) }} | {{ Setting::info()->company_name }}</title>
    @endif

    @yield('pagecss')

    {!! \Setting::info()->google_analytics !!}
    
</head>

<body class="stretched">

    <!-- Document Wrapper
    ============================================= -->
    <div id="wrapper" class="clearfix">
        
        {{-- @include('theme.'.env('FRONTEND_TEMPLATE').'.main.layout.header-top-bar') --}}

        <div style="position: absolute; z-index: 999999999; width: 100%; max-width: 100%;">
            @include('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.header')
        </div>

        <!-- InstanceBeginEditable name="editableRegion" -->
        
        @yield('content')

        <!-- Content
        ============================================= -->

        @include('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.footer')

    </div><!-- #wrapper end -->

    <!-- Go To Top
    ============================================= -->
    <div id="gotoTop" class="icon-angle-up"></div>

    <!-- External JavaScripts
    ============================================= -->
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/jquery.js') }}"></script>
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/plugins.js') }}"></script>
        
    <!-- DatePicker JS -->
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/components/datepicker.js') }}"></script>
    
    <!-- Bootstrap File Upload Plugin -->
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/components/bs-filestyle.js') }}"></script>
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/image-uploader.min.js') }}"></script>
    <!-- Footer Scripts
    ============================================= -->
    <script src="{{ asset('theme/pmc_sms/supplier-portal/js/functions.js') }}"></script>
    
    <script src="{{ asset('js/jquery.cookie.js') }}"></script>
    <script src="{{ asset('js/privacy_policy.js') }}"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


    @if(Session::has('success') || Session::has('error'))
        
        @if(Session::has('success'))
            <script type="text/javascript">toastr.success("{{ session()->get('success') }}")</script>
        @endif

        @if(Session::has('error') )
            <script type="text/javascript">toastr.error("{{ session()->get('error') }}")</script>
        @endif

    @endif

    @yield('pagejs')

</body>
<!-- InstanceEnd --></html>