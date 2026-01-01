@extends('layouts.frontend')

@section('content')

<section id="details" class="details section">
@csrf
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Details</h2>
    <div><span>Check Our</span> <span class="description-title">Details</span></div>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="row align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
        <img src="{{ asset('frontend/assets/img/details-1.png') }}" class="img-fluid" alt="">
      </div>
      <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
        <h3>Smart Matching Algorithm for Meaningful Connections</h3>
        <p class="fst-italic">
          Our proprietary matching system goes beyond basic preferences to connect you with truly compatible partners.
        </p>
        <ul>
          <li><i class="bi bi-check"></i><span> Advanced personality assessment for deeper compatibility matching</span></li>
          <li><i class="bi bi-check"></i> <span>Interest-based matching that evolves with your preferences</span></li>
          <li><i class="bi bi-check"></i> <span>Daily curated matches based on your activity and interactions</span></li>
        </ul>
      </div>
    </div><!-- Features Item -->

    <div class="row align-items-center features-item">
      <div class="col-md-5 order-1 order-md-2 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
        <img src="{{ asset('frontend/assets/img/details-2.png') }}" class="img-fluid" alt="">
      </div>
      <div class="col-md-7 order-2 order-md-1" data-aos="fade-up" data-aos-delay="200">
        <h3>Secure and Private Dating Experience</h3>
        <p class="fst-italic">
          Your privacy and security are our top priorities in creating a safe dating environment.
        </p>
        <p>
          DateMe employs industry-leading security measures to protect your data and ensure genuine connections. Our verification process helps maintain an authentic community, while our privacy controls give you complete command over your dating journey. Enjoy peace of mind knowing your personal information is always protected with end-to-end encryption and strict data protection policies.
        </p>
      </div>
    </div><!-- Features Item -->
    <div class="row align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out">
        <img src="{{ asset('frontend/assets/img/details-3.png') }}" class="img-fluid" alt="">
      </div>
      <div class="col-md-7" data-aos="fade-up">
        <h3>Premium Features for Serious Daters</h3>
        <p>Elevate your dating experience with our exclusive premium features designed for those seeking meaningful relationships.</p>
        <p>Unlock advanced search filters, see who's viewed your profile, and get priority placement in search results. Our premium members enjoy unlimited likes, read receipts, and the ability to rematch with expired connections. Experience dating without limits and maximize your chances of finding that special someone who truly matches your lifestyle and aspirations.</p>
        <ul>
          <li><i class="bi bi-check"></i> <span>Advanced search filters to find your ideal match</span></li>
          <li><i class="bi bi-check"></i><span> See who's viewed your profile and liked you</span></li>
          <li><i class="bi bi-check"></i> <span>Priority placement in search results for better visibility</span></li>
        </ul>
      </div>
    </div><!-- Features Item -->


  </div>

</section><!-- /Details Section -->

@endsection
