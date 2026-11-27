<header id="header" class="full-header transparent-header no-sticky dark">
    <div id="header-wrap" class>
        <div class="container">
            <div class="header-row top-search-parent">
                <div id="logo">
                    <a href="{{ route('home') }}" class="standard-logo"><img src="{{ Setting::get_company_logo_storage_path() }}" alt="PMC"></a>
                    <a href="{{ route('home') }}" class="retina-logo"><img style="height:55px !important;" src="{{ Setting::get_company_logo_storage_path() }}" alt="PMC"></a>  
                </div>

                <nav class="primary-menu">
                    @include('theme.'.env('FRONTEND_TEMPLATE').'.main.layout.menu')
                </nav>

            </div>
        </div>
    </div>
</header>