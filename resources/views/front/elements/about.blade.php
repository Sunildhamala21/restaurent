<!-- <section id="about" class="about section"> -->
@php
$image = Setting::get('homePage')['image_name'] ?? url('/img/hero.jpg');
$imageUrl = Setting::getHomePageImage($image);
$backgroundImage = "url('".$imageUrl."')";
@endphp
<!-- <section id="about" class="about section"  style="background-image: {{ $backgroundImage }}; background-position: center center; background-repeat: no-repeat; background-size: cover;"> -->
<section id="about" class="about section"  style="  background-color: color-mix(in srgb, var(--background-color) 90%, white 5%);">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
            <div class="col-lg-6 order-1 order-lg-2">
                <img src="{{ Setting::getHomePageImage(Setting::get('homePage')['image_name']??null) }}" class="img-fluid about-img" alt="{{ Setting::get('homePage')['welcome']['title'] ?? '' }}">
            </div>
            <div class="col-lg-6 order-2 order-lg-1 content">
                <h3>{{ Setting::get('homePage')['welcome']['title'] ?? '' }}</h3>
                <p class="fst-italic">
                    {{ Setting::get('homePage')['welcome']['sub_title'] ?? '' }}
                </p>
                <?= Setting::get('homePage')['welcome']['content'] ?? '' ?>
            </div>
        </div>
    </div>
</section>