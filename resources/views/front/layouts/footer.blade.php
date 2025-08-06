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


<footer id="footer" class="footer">

<div class="container footer-top">
  <div class="row gy-4">
    <div class="col-lg-4 col-md-6 footer-about">
      <a href="{{url('/')}}" class="logo d-flex align-items-center">
        <span class="sitename">{{ Setting::get('site_name') ?? ''}}</span>
      </a>
      <div class="footer-contact pt-3">
        <p>{{ Setting::get('address') ?? ''}}</p>
        <p class="mt-3"><strong>Phone:</strong> <span>{{ Setting::get('mobile1') ?? ''}}</span></p>
        <p><strong>Email:</strong> <span>{{ Setting::get('email') ?? ''}}</span></p>
      </div>
      <div class="social-links d-flex mt-4">
        <a href="{{ Setting::get('twitter') ?? ''}}"><i class="bi bi-twitter-x"></i></a>
        <a href="{{ Setting::get('facebook') ?? ''}}"><i class="bi bi-facebook"></i></a>
        <a href="{{ Setting::get('instagram') ?? ''}}"><i class="bi bi-instagram"></i></a>
        <!-- <a href="{{ Setting::get('linkedin') ?? ''}}"><i class="bi bi-linkedin"></i></a> -->
        <a href="{{ Setting::get('whatsapp') ?? ''}}"><i class="bi bi-whatsapp"></i></a>
        <a href="{{ Setting::get('viber') ?? ''}}"><i class="fab fa-viber"></i></a>
      </div>
    </div>

    <div class="col-lg-2 col-md-3 footer-links">
      <h4>Useful Links</h4>
      <ul>
         @if ($footer1)
            @foreach ($footer1 as $menu)
                <li>
                    <a href="{!! $menu->link ? $menu->link : 'javascript:;' !!}">{{ $menu->name }}</a>
                </li>
            @endforeach
        @endif
      </ul>
    </div>

    <div class="col-lg-2 col-md-3 footer-links">
      <h4>Our Services</h4>
      
      <ul>
         @if ($footer2)
            @foreach ($footer2 as $menu)
                <li>
                    <a href="{!! $menu->link ? $menu->link : 'javascript:;' !!}">{{ $menu->name }}</a>
                </li>
            @endforeach
        @endif
      </ul>
    </div>

    <div class="col-lg-4 col-md-12 footer-newsletter">
      <h4>Our Newsletter</h4>
      <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
      <form action="{{ route('front.email-subscribers.store') }}" method="post" class="php-email-form" enctype="multipart/form-data">
          @csrf
        <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
        <div class="loading">Loading</div>
        <div class="error-message"></div>
        <div class="sent-message">Your subscription request has been sent. Thank you!</div>
      </form>
    </div>

  </div>
</div>

<div class="container copyright text-center mt-4">
  <p>© <?php echo Date("Y"); ?> <span>Copyright</span> <strong class="px-1 sitename">{{ Setting::get('site_name') ?? ''}}</strong> <span>All Rights Reserved</span></p>
  <!-- <div class="credits">
    Designed by <a href="#">BootstrapMade</a> Distributed by <a href="#" target="_blank"></a>
  </div> -->
</div>

</footer>

@section('script')
<script>
    $(document).ready(function() {
        $('.datepicker').datepicker({
            format: 'mm/dd/yyyy',
            autoclose: true
        });
    });
</script>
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
  $('.php-email-form').submit(function(e) {
  e.preventDefault();  // Prevent the default form submission

  var form = $(this);

  $.ajax({
    type: form.attr('method'),
    url: form.attr('action'),
    data: form.serialize(),
    success: function(response) {
      // Handle success
      if (response.success) {
        $('.sent-message').fadeIn();
        $('.error-message').fadeOut();
      }
    },
    error: function(response) {
      // Handle error
      $('.error-message').fadeIn().text('There was an issue with your subscription.');
      $('.sent-message').fadeOut();
    }
  });
});

</script>

@endsection
