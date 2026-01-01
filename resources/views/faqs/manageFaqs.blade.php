@extends('layouts.frontend')

@section('content')

<!-- Faq Section -->
<section id="faq" class="faq section light-background">

  <div class="container-fluid">

    <div class="row gy-4">

      <div class="col-lg-7 d-flex flex-column justify-content-center order-2 order-lg-1">

        <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
          <h3><span>Frequently Asked </span><strong>Questions</strong></h3>
          <p>
            Find answers to common questions about DateMe's matching process, security features, and membership options. If you don't see your question here, feel free to contact our support team.
          </p>
        </div>

        <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="200">

          <div class="faq-item faq-active">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>How does DateMe's matching algorithm work?</h3>
            <div class="faq-content">
              <p>Our advanced matching algorithm analyzes multiple factors including your personality traits, interests, values, and relationship goals. We use a combination of your profile information, preferences, and on-platform behavior to suggest compatible matches. The more active you are and the more information you provide, the better our system can match you with potential partners who share your values and lifestyle.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>Is my personal information secure on DateMe?</h3>
            <div class="faq-content">
              <p>Absolutely. We take your privacy and security seriously. All personal information is encrypted, and we never share your data with third parties without your consent. Our verification process helps maintain an authentic community, and you have full control over what information is visible on your profile. For more details, please review our Privacy Policy and Terms of Service.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>What's the difference between free and premium membership?</h3>
            <div class="faq-content">
              <p>Our free membership allows you to create a profile, browse matches, and send a limited number of messages. Premium members enjoy unlimited messaging, advanced search filters, read receipts, and priority placement in search results. Premium members also get access to our exclusive matchmaking features and can see who's viewed their profile. You can upgrade to premium at any time to enhance your dating experience.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>How can I report suspicious activity or block a user?</h3>
            <div class="faq-content">
              <p>Your safety is our top priority. To report a user or suspicious activity, visit the user's profile, click on the three dots in the top right corner, and select 'Report' or 'Block'. Our moderation team reviews all reports promptly. For immediate assistance, please contact our support team with details of the issue. Remember to never share personal or financial information with other users.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <i class="faq-icon bi bi-question-circle"></i>
            <h3>Can I use DateMe to find serious relationships?</h3>
            <div class="faq-content">
              <p>Yes! DateMe is designed for individuals seeking meaningful, long-term relationships. Our detailed profiles and comprehensive matching system help connect people who are genuinely interested in building serious connections. Many of our members are professionals looking for committed relationships, and our platform is optimized to help you find someone who shares your relationship goals and values.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

        </div>

      </div>

      <div class="col-lg-5 order-1 order-lg-2">
        <img src="assets/img/faq.jpg" class="img-fluid" alt="" data-aos="zoom-in" data-aos-delay="100">
      </div>
    </div>

  </div>

</section><!-- /Faq Section -->

@endsection