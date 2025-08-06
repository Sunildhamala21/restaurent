@foreach ($reviews as $review)

<div class="swiper-slide">
  <div class="testimonial-item" "="">
    <p><i class=" bi bi-quote quote-icon-left"></i>
      <span>{{ $review->title }}</span>
      <span>{{ $review->review }}</span>
    <i class="bi bi-quote quote-icon-right"></i>
    </p>
    <img src="{{ $review->getthumbImageUrl() }}" class="testimonial-img" alt="{{ $review->name }}">
    @for($i = 1; $i <= 5; $i++)
    <i class="fa fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}"></i>
    @endfor
    <small>Rating</small>
    <h3>{{ $review->name }}</h3>
      <!-- <h4>Ceo &amp; Founder</h4> -->
  </div>
</div>
@endforeach