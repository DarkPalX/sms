<ul class="menu-container ">
    @php
        $menumain = \App\Menu::where('is_active', 1)->whereId(env('MAIN_MENU'))->first();
    @endphp

    @foreach ($menumain->parent_navigation() as $item)
        @include('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.main.layout.menu-item', ['item' => $item])
    @endforeach

    @if (Auth::guest())
        <li class="menu-item"><a class="menu-link" href="{{ route('sp.login') }}">Login </a> </li>
    @endif

</ul>