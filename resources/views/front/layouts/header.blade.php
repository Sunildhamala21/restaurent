<!-- <header id="header" class="header fixed-top"> -->
<header class="header fixed flex items-center w-full transition h-28" id="main-header-1">
    <div class="topbar d-flex align-items-center bg-dark">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center text-white"><a class="text-decoration-none text-white" href="mailto:{{ Setting::get('email') ?? ''}}">{{ Setting::get('email') ?? ''}}</a></i>
                <i class="bi bi-phone d-flex align-items-center ms-4 text-white"><span><a class="text-decoration-none text-white" href="tel:{{ Setting::get('mobile1') ?? ''}}">{{ Setting::get('mobile1') ?? ''}}</a></span></i>
            </div>
            <div class="languages d-none d-md-flex align-items-center">
                <ul>
                <li><i class="bi bi-geo-alt me-2"></i>{{ Setting::get('address') ?? ''}}</li>
                </ul>
            </div>
        </div>
    </div><!-- End Top Bar -->

    <div class="container relative flex items-end justify-between w-full">
        <div class="row align-items-center">    
            <div class="flex gap-2 py-3 rounded-lg lg:px-4">
                <nav class="main-nav" role="navigation">
                    <a class="logo-img" href="{{ url('/') }}"><img src="{{ url('assets/front/img/logo.png') }}" alt="{{ config('app.name') }}" class="img-fluid"></a>
                    <input id="main-menu-state" type="checkbox" />
                    <label class="main-menu-btn" for="main-menu-state">
                        <span class="main-menu-btn-icon"></span> Toggle main menu visibility
                    </label>

                    <ul id="main-menu" class="sm sm-simple flex items-end gap-2 py-3 rounded-lg">
                        @if ($menus)
                            @foreach ($menus as $menu)
                                <li class="{!! $menu->mega_menu ? 'has-mega-menu' : '' !!}">
                                    <a href="{!! $menu->link ? $menu->link : 'javascript:;' !!}">{{ $menu->name }}</a>
                                    @if (iterator_count($menu->children))
                                        @if ($menu->mega_menu)
                                            <ul class="mega-menu">
                                                @include('front.layouts.mega_menu', ['menu' => $menu])
                                            </ul>
                                        @else
                                            <ul>
                                                @foreach ($menu->children()->orderBy('display_order', 'asc')->get() as $child)
                                                    <li>
                                                        <a href="{!! $child->link ? $child->link : 'javascript:;' !!}">{{ $child->name }}</a>
                                                        @if (iterator_count($child->children))
                                                            @include('front.layouts.child-menu', [
                                                            'children' => $child->children()->orderBy('display_order', 'asc')->get(),
                                                            'n_count' => 2,
                                                            ])
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </nav>
            </div>
        </div>
    </div>

</header>