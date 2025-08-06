@php
    use Illuminate\Support\Str;
@endphp
<style>
    .breadcrumb {
        background-color: #fff;
        margin: 0;  
        text-transform: none;
        font-size: 14px;
    }
</style>
<nav class="nav-1" aria-label="breadcrumb">
    <ol class="breadcrumb" style="text-transform: none; margin-left: 10px;">
        <li class="breadcrumb-item" style="text-transform: none;">
            <a href="{{ url('admin/dashboard') }}" style="text-transform: none;">Dashboard</a>
        </li>
        <?php 
        $segments = request()->segments(); 
        $url = 'admin'; 
        ?>

        @if(count($segments) > 0)
            @for($i = 1; $i < count($segments); $i++)
                <?php 
                    // Build the URL for the breadcrumb
                    $url .= '/' . $segments[$i];

                    if (!is_numeric($segments[$i]) && !in_array($segments[$i], ['admin', 'dashboard'])): 
                ?>
                    <li class="breadcrumb-item">
                        <a href="{{ url($url) }}" style="text-transform: none;">{{ ucwords(str_replace('-', ' ', $segments[$i])) }}</a>
                    </li>
                <?php endif; ?>
            @endfor
        @endif
    </ol>
</nav>