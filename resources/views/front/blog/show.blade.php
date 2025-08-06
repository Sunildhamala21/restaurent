<?php
if (session()->has('success')) {
    $session_success = session('success');
    session()->forget('success');
}

if (session()->has('error')) {
    $session_error = session('error');
    session()->forget('error');
}
?>
@push('style')
<style>
    .internal-link {
        color: #007bff;
        text-decoration: underline;
    }

    .external-link {
        color: #28a745;
        text-decoration: underline;
    }

    .external-link::after {
        content: ' ↗';
        font-size: 0.85em;
    }

    .ref-link {
        color: #6c757d;
        font-weight: bold;
        cursor: pointer;
    }

    .ref-link:hover {
        text-decoration: underline;
    }
    a.internal-link {
    color: #007bff;
}

a.external-link {
    color: #28a745;
}

a.external-link::after {
    content: ' ↗';
}

a.ref-link {
    color: #6c757d;
    font-weight: bold;
}
</style>

@endpush
@extends('front.layouts.front_inner')

@section('content')

@section('meta_og_title'){!! $getBlog->seo->meta_title ?? $getBlog->title !!}@stop
@section('meta_description'){!! $getBlog->seo->meta_description ?? '' !!}@stop
@section('meta_keywords'){!! $getBlog->seo->meta_keywords ?? '' !!}@stop
@section('meta_og_url'){!! $getBlog->seo->canonical_url ?? '' !!}@stop
@section('meta_og_description'){!! $getBlog->seo->meta_description ?? '' !!}@stop
@section('meta_og_image'){!! $getBlog->seo->socialImageUrl ?? '' !!}@stop

<section id="herosection" class="herosection section dark-background position-relative overflow-hidden">
    <img src="{{ $getBlog->getlargeImageUrl() }}" alt="{{ $getBlog->title }}"
         class="img-fluid w-100 h-100 position-absolute top-0 start-0 object-fit-cover"
         style="z-index: 1;">

    <div class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-50 text-center">
            <div class="col-lg-10 col-md-12 px-3 text-white">

                <div class="hero-text" data-aos="fade-up">

                    <h1 class="hero-title display-4 fw-bold mb-3" data-aos="fade-up" data-aos-delay="150">
					{{ $getBlog->title }}
                    </h1>
                </div>

                <nav class="mt-4" aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item ">
                            <a href="{{ url('') }}" class="text-decoration-none">Home</a>
                        </li>
                        <li class="breadcrumb-item ">
                            <a href="{{ route('front.blogs.index') }}" class="text-decoration-none">Blogs</a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ $getBlog->title }}</li>
                    </ol>
                </nav>

            </div>
        </div>
    </div>
</section>



<section id="contact" class="contact section" style="padding:0px;">
    <div class="container py-5" data-aos="fade-up" data-aos-delay="100">
        
        {!! $getBlog->description !!}

        <div class="py-3">

            @if (!empty($internalLinks))
                <h5>Internal Links</h5>
                <ol>
                @foreach ($internalLinks as $link)
                    <li><a href="{{ $link['url'] }}">{{ $link['title'] }}</a></li>
                @endforeach
                </ol>
            @endif

            @if (!empty($externalLinks))
                <h5>External Links</h5>
                <ol>
                @foreach ($externalLinks as $link)
                    <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }} ↗</a></li>
                @endforeach
                </ol>
            @endif

            @if (!empty($references))
                <h5>References</h5>
                <ol>
                    @foreach ($references as $ref)
                    <li id="ref-{{ $ref['id'] }}">{{ $ref['text'] }}</li>
                    @endforeach
                </ol>
            @endif
        </div>
    </div>
    
</section>

<section style=" background-color: color-mix(in srgb, var(--background-color) 80%, white 5%);">

    <div class="container">
        @if (isset($getBlog->similar_blogs) && !empty($getBlog->similar_blogs))
        <h4>Relative Blogs</h4>
            <div class="row gy-4">
                @foreach ($getBlog->similar_blogs as $blog)
                <div class="col-12 col-md-6 col-lg-3 py-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ $blog->getmediumImageUrl() }}" alt="{{ $blog->title }}" class="card-img-top img-fluid">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('front.blogs.show', ['slug' => $blog->slug]) }}" class="stretched-link text-decoration-none text-dark">
                                    {{ $blog->title }}
                                </a>
                            </h5>
                            <small class="text-muted"><i class="fa fa-calendar-check me-2 text-success"></i>{{ date('M d, Y', strtotime($blog->created_at)) }}</small>
                            <p class="card-text mt-2 text-dark">
                                {{ Str::limit($blog->short_description, 120) }}
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

</section>

@endsection

@section('script')

<script type="text/javascript">
    $(function() {
        var session_success = '{{ $session_success ?? '' }}';
        var session_error = '{{ $session_error ?? '' }}';

        var Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });

        if (session_success) {
            Toast.fire({
                icon: 'success',
                title: session_success
            });
        }
        if (session_error) {
            Toast.fire({
                icon: 'error',
                title: session_error
            });
        }
    });
</script>
<script>
    var searchAjaxUrl = "{{ route('front.blogs.searchajax') }}";
</script>

<script>
    let debounceTimer;
    $('#search-input').on('input', function() {
        clearTimeout(debounceTimer);
        var keyword = $(this).val().trim();

        if (keyword === "") {
            $('#results').empty();
            return;
        }

        debounceTimer = setTimeout(function() {
            $.ajax({
                url: searchAjaxUrl, // Use the global variable
                method: "GET",
                data: {
                    keyword: keyword
                },
                success: function(response) {
                    $('#results').empty();
                    if (response.success && response.data.length > 0) {
                        response.data.forEach(function(blog) {
                            var image = blog.imageUrl ? blog.imageUrl : "{{ asset('assets/front/img/hero.jpg') }}";
                            var blogUrl = "{{ url('blogs') }}/" + blog.slug;

                            $('#results').append(
                                `<div class="border w-100 mw-100 rounded p-2 shadow-sm">
                                    <a href="${blogUrl}" class="d-block text-primary p-2 text-decoration-none">
                                        <div class="d-flex gap-3 align-items-center">
                                            <img src="${image}" alt="${blog.title}" class="object-fit-cover rounded" style="width: 100px; height: 60px;">
                                            <div>
                                                <h3 class="fw-semibold h5">${blog.title}</h3>
                                                <div class="d-flex justify-content-between text-muted small">
                                                    <span>${blog.created_at}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>`
                            );
                        });
                    } else {
                        $('#results').html('<p>No results found</p>');
                    }
                },
                error: function() {
                    alert('Error fetching blogs');
                }
            });

        }, 500);
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest('#search-input, #results').length) {
            $('#results').empty();
        }
    });
</script>

@endsection