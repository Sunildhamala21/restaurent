<div class="container">

  <div class="row gy-4">

    @foreach ($teams as $team)
    <div class="col-lg-3 col-md-6 col-sm-12" data-aos="fade-up" data-aos-delay="100">
      <div class="member">
        <img src="{{ $team->getmediumImageUrl()  }}" class="img-fluid" alt="{{ $team->name }}">
        <div class="member-info">
          <div class="member-info-content">
            <h4>{{ $team->name }}</h4>
            <span>{{ $team->position }}</span>
          </div>
          <!-- <div class="social">
                  <a href="#"><i class="bi bi-twitter-x"></i></a>
                  <a href="#"><i class="bi bi-facebook"></i></a>
                  <a href="#"><i class="bi bi-instagram"></i></a>
                  <a href="#"><i class="bi bi-linkedin"></i></a>
                </div> -->
        </div>
      </div>
    </div>
    @endforeach

  </div>

</div>