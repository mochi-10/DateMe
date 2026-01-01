@extends('layouts.frontend')

@section('content')

<!-- Gallery Section -->
<style>
.gallery-item {
    position: relative;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.gallery-item img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: all 0.3s ease;
}

.gallery-caption {
    position: absolute;
    bottom: -100%;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(102, 126, 234, 0.9));
    color: white;
    padding: 20px;
    text-align: center;
    transition: all 0.3s ease;
    backdrop-filter: blur(5px);
}

.gallery-item:hover .gallery-caption {
    bottom: 0;
}

.gallery-caption h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.gallery-caption p {
    margin: 0;
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>

<section id="gallery" class="gallery section">
    @csrf
    <div class="container section-title" data-aos="fade-up">
        <h2>Gallery</h2>
        <div><span>Check Our</span> <span class="description-title">Gallery</span></div>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-0">
            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-1.jpg') }}" alt="Happy couple enjoying a date" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Romantic Getaway</h4>
                        <p>Couples enjoying quality time together</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-2.jpg') }}" alt="Romantic dinner date" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Dinner Date</h4>
                        <p>Fine dining experience for two</p>
                    </div>
                </div>
            </div>

            <!-- Repeat for other gallery items with appropriate captions -->
            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-3.jpg') }}" alt="Couple walking on the beach" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Beach Walk</h4>
                        <p>Sunset strolls by the shore</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-4.jpg') }}" alt="Coffee date" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Coffee Date</h4>
                        <p>Casual meetings over coffee</p>
                    </div>
                </div>
            </div>

            <!-- Add remaining gallery items with captions -->
            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-5.jpg') }}" alt="Couple enjoying a sunset" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Sunset Views</h4>
                        <p>Romantic moments at dusk</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-6.jpg') }}" alt="Picnic date in the park" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Park Picnic</h4>
                        <p>Outdoor dining experience</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-7.jpg') }}" alt="Couple dancing together" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Dance Night</h4>
                        <p>Moving to the rhythm of love</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4">
                <div class="gallery-item">
                    <img src="{{ asset('frontend/assets/img/gallery/gallery-8.jpg') }}" alt="Couple cooking together" class="img-fluid">
                    <div class="gallery-caption">
                        <h4>Cooking Together</h4>
                        <p>Creating memories in the kitchen</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Initialize GLightbox for image popup
const lightbox = GLightbox({
    selector: '.glightbox'
});
</script><!-- /Gallery Section -->

@endsection
