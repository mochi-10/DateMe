@extends('layouts.frontend')

@section('content')

<section id="about" class="about section">
@csrf
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row align-items-xl-center gy-5">

      <div class="col-xl-5 content">
        <h3>About DateMe</h3>
        <h2>Where Meaningful Connections Begin</h2>
        <p>DateMe is more than just a dating platform - we're a community of singles looking for genuine connections. Our advanced matching algorithm and personality-based approach help you find compatible partners who share your values, interests, and relationship goals. Join thousands of successful couples who found love through our platform.</p>
        <a href="{{ route('find-your-match') }}" class="read-more"><span>Find Your Match</span><i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="col-xl-7">
        <div class="row gy-4 icon-boxes">

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="icon-box">
              <i class="bi bi-buildings"></i>
              <h3>Smart Matching</h3>
              <p>Our advanced algorithm connects you with compatible matches based on your personality and preferences</p>
            </div>
          </div> <!-- End Icon Box -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box">
              <i class="bi bi-clipboard-pulse"></i>
              <h3>Verified Profiles</h3>
              <p>We verify all profiles to ensure a safe and authentic dating experience for our members</p>
            </div>
          </div> <!-- End Icon Box -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box">
              <i class="bi bi-command"></i>
              <h3>Secure Dating</h3>
              <p>Your safety is our priority with advanced privacy controls and 24/7 profile monitoring</p>
            </div>
          </div> <!-- End Icon Box -->

          <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="icon-box">
              <i class="bi bi-graph-up-arrow"></i>
              <h3>Success Stories</h3>
              <p>Join thousands of happy couples who found their perfect match through our platform</p>
            </div>
          </div> <!-- End Icon Box -->

        </div>
      </div>

    </div>
  </div>

</section>

@endsection
