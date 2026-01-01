<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title', 'DateMe - Find Your Perfect Match')</title>
  <meta name="description" content="DateMe - The premier dating platform for meaningful connections">
  <meta name="keywords" content="dating, match, relationship, love, singles">

  <!-- Favicons -->
  <link href="{{ asset('frontend/assets/img/favicon.ico') }}" rel="icon">
  <link href="{{ asset('frontend/assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,
  900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,
  900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,
  900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Poppins:wght@300;400;600;700&display=swap" 
  rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Vendor CSS Files -->
  <link href="{{ asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('frontend/assets/css/main.css') }}" rel="stylesheet">
  
  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- =======================================================
  * Template Name: Bootslander
  * Template URL: https://bootstrapmade.com/bootslander-free-bootstrap-landing-page-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

   <style>
    .btn{
      border-radius: 50px;
    }
   </style>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
      <a href="{{ route('home') }}" class="logo d-flex align-items-center">
        <h1 class="sitename">DateMe <i class="bi bi-heart-fill text-danger"></i></h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home') }}"><i class="bi bi-house me-1"></i> Home</a></li>
          <li><a href="{{ route('about.manageAbout') }}"><i class="bi bi-info-circle me-1"></i> About</a></li>
          <li><a href="{{ route('contact.manageContact') }}"><i class="bi bi-box-arrow-in-right me-1"></i> Contact Us</a></li>
          <li><a href="{{ route('admin.profile.dashboard') }}"><i class="bi bi-person me-1"></i> Admin Dashboard</a></li>
          <li><a href="{{ route('find-your-match') }}"><i class="bi bi-search me-1"></i> Find Your Match</a></li>
          <li><a href="{{ route('faqs.manageFaqs') }}"><i class="bi bi-people me-1"></i> FaQs</a></li>
          <li><a href="{{ route('details.manageDetails') }}"><i class="bi bi-details me-1"></i> Our Details</a></li>
          <li><a href="{{ route('gallery.manageGallery') }}"><i class="bi bi-image me-1"></i> Gallery</a></li>
          <li><a href="{{ route('matches.index') }}" class="{{ request()->routeIs('matches*') ? 'active' : '' }}"><i class="bi bi-heart me-1"></i> My Matches</a></li>
          <!-- <li><a href="{{ route('messages') }}">Messages</a></li> -->
          <li class="dropdown">
            <a href="#" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
              <span>Profile</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
            </a>
            <ul>
            <li><a href="{{ route('auth.register') }}"><i class="bi bi-person me-1"></i> Signup</a></li>
            <li><a href="{{ route('auth.login') }}"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a></li>
            <li><a href="{{ route('profile.edit') }}"><i class="bi bi-pencil-square me-1"></i>Edit Profile</a></li>
            <li><a href="#" id="logout-link">
              <i class="bi bi-box-arrow-right me-1"></i>Logout</a></li>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
            <script>
                document.getElementById('logout-link').addEventListener('click', function(e) {
                    e.preventDefault();
                    document.getElementById('logout-form').submit();
                });
            </script>
            </ul>
          </li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

 @yield('content')

  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{ url('/') }}" class="logo d-flex align-items-center">
            <span class="sitename">DateMe <i class="bi bi-heart-fill text-danger"></i></span>
          </a>
          <div class="footer-contact pt-3">
            <p>Find Your Perfect Match</p>
            <p>Connecting Hearts Worldwide</p>
            <p class="mt-3"><strong>Support:</strong> <span>support@dateme.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="#"><i class="bi bi-house me-1"></i> Home</a></li>
            <li><a href="#"><i class="bi bi-person me-1"></i> About us</a></li>
            <li><a href="#"><i class="bi bi-gear me-1"></i> Services</a></li>
            <li><a href="#"><i class="bi bi-file-text me-1"></i> Terms of service</a></li>
            <li><a href="#"><i class="bi bi-shield-lock me-1"></i> Privacy policy</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><a href="#"><i class="bi bi-heart-fill me-1"></i> Premium Matching</a></li>
            <li><a href="#"><i class="bi bi-search me-1"></i> Advanced Search</a></li>
            <li><a href="#"><i class="bi bi-chat-dots me-1"></i> Private Messaging</a></li>
            <li><a href="#"><i class="bi bi-shield-lock me-1"></i> Verified Profiles</a></li>
        <li><a href="#"><i class="bi bi-calendar-event me-1"></i> Date Planning</a></li>
    </ul>
</div>

        <div class="col-lg-4 col-md-12 footer-newsletter">
          <h4>Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
          <form action="forms/newsletter.php" method="post" class="php-email-form">
            <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">Your subscription request has been sent. Thank you!</div>
          </form>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>  Copyright <strong class="px-1 sitename">DateMe</strong> All Rights Reserved</p>
      <div class="credits">
        Designed by <a href="#"><b>mochibrian10@gmail.com</b> | Full Stack Developer</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <!-- <div id="preloader"></div> -->

  <!-- Vendor JS Files -->
  <script src="{{ asset('frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
  
  @stack('scripts')

</body>

</html>