<div class="container">

  <div class="row gy-4">

    @foreach ($whychooses as $whychoose)

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
      <div class="card-item">
      <img src="{{ $whychoose->getmediumImageUrl() }}" alt="{{$whychoose->title}}" class="img-fluid">
        <h4><a href="#" class="stretched-link">{{$whychoose->title}}</a></h4>
        {!! $whychoose->description !!}
      </div>
    </div>

    @endforeach

  </div>

</div>