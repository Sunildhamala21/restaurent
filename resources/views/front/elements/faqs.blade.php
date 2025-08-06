<div class="container">
    <div class="row gy-4">

      @foreach ($faq_categories as $category)
        @if ($category->faqs->count())
        
          @foreach ($category->faqs as $faq)
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
              <div class="card-item">
                <span>{{ $faq->category->name }}</span>
                <h5><a href="#" class="stretched-link">{{ $faq->title }}</a></h5>
                {!! $faq->content !!}
              </div>
            </div>
          @endforeach
          
        @endif
      @endforeach

    </div>
  </div>