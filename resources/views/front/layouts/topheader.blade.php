<header class="top-header d-none-768" id="top-header-1">
    <div class="container">
       <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-7 col-7 d-none-768">
                <div class="list-inline">
                <a href="tel:{{ Setting::get('mobile1') ?? ''}}" class="d-block d-md-inline-block"><i class="fa fa-phone"></i>{{ Setting::get('mobile1') ?? ''}}</a>
                <a href="tel:{{ Setting::get('mobile1') ?? ''}}" class="d-none-768"><i class="fa fa-phone"></i>{{ Setting::get('mobile1') ?? ''}}</a>
                    <!-- <a href="#"><i class="fa fa-location-arrow"></i> 121 King Street, Melbourne</a> -->
                    <a href="mailto:{{ Setting::get('email') ?? ''}}" class="d-none-768"><i class="fa fa-envelope"></i>{{ Setting::get('email') ?? ''}}</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-5 col-5 d-none-768">
                <ul class="top-social-media pull-right d-none-768">
                        <li><a href="{{ Setting::get('facebook') ?? ''}}" class="facebook-bg"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="{{ Setting::get('instagram') ?? ''}}" class="instagram-bg"><i class="fa fa-instagram"></i></a></li>
                        <li><a href="{{ Setting::get('youtube') ?? ''}}" class="youtube-bg"><i class="fa fa-youtube"></i></a></li>
                        <li><a href="{{ Setting::get('twitter') ?? ''}}" class="twitter-bg"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="{{ Setting::get('whatsapp') ?? ''}}" class="whatsapp-bg"><i class="fa fa-whatsapp"></i></a></li>
                        <!-- <li><a href="{{ Setting::get('viber') ?? ''}}" class="viber-bg"><i class="fa fa-viber"></i></a></li> -->
                    <!-- <li>
                        <a href="{{ route('front.contact.index')  }}" class="sign-in bg-theme">Book Now</a>
                    </li> -->
                    <!-- <li>
                        <a href="signup.html" class="sign-in"><i class="fa fa-user"></i> Register</a>
                    </li> -->
                </ul>
            </div>
        </div>
    </div>
</header>