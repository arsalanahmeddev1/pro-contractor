<?php
$page_title = 'Home';
include('./include/head.php');
include('./include/header.php')
?>
<section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="mb-20 pt-50">
                    <span class="tag btn-primary">Your One Stop Solution</span>
                </div>
                <h1 class="hd-lg mb-20 text-white" style="max-width: 51.6rem;">
                    Find Trusted
                    Local Contractors in Your Area
                </h1>
                <p class="para mb-30">
                    Connecting homeowners and businesses with reliable service providers — from plumbing and electrical to landscaping and beyond.
                </p>
                <div class="d-flex gap-20 pb-60">
                    <a href="" class="btn btn-primary">Find a Pro</a>
                    <a href="" class="btn btn-secondary">Advertise Your Business</a>
                </div>
            </div>
            <div class="col-12">
                <div class="hero-banner-bottom">
                    <h2 class="hd-md mb-20 pl-25">Find the Right Contractor for the Job</h2>
                    <form action="">
                        <div class="row row-gap-20">
                            <div class="col-lg-5">
                                <div class="input-wrapper">
                                    <input type="text" name="service" class="input-field" placeholder="What service do you need?">
                                </div>
                            </div>
                            <div class="col-lg-5">
                                <div class="input-wrapper">
                                    <input type="text" name="zip" class="input-field" placeholder="Enter city or ZIP code">
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="input-wrapper">
                                    <button class="btn btn-primary form-btn">Search Now</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="why-choose-sec sec-pad-top sec-pad-bottom">
    <div class="container">
        <div class="row row-gap-40">
            <div class="col-mlg-6">
                <div class="img-wrapper position-relative h-100">
                    <h5 class="tag tag-lg btn-primary tag-lg-01 position-absolute">Verified Local Professionals</h5>
                    <h5 class="tag tag-lg btn-primary tag-lg-02 position-absolute">Business Growth Opportunities</h5>
                    <h5 class="tag tag-lg btn-primary tag-lg-03 position-absolute">Time-Saving Comparisons</h5>
                    <img src="./assets/images/why-choose-01.png" class="h-100" alt="Why Choose Pro Contractors Hub?">
                </div>
            </div>
            <div class="col-mlg-6">
                <div class="why-choose-content">
                    <div class="mb-20">
                        <span class="tag btn-primary">Why Pro Contractors Hub</span>
                    </div>
                    <h2 class="hd-lg mb-20">Why Choose Pro Contractors Hub?</h2>
                    <p class="para mb-40 lh-lg">
                        Finding the right contractor shouldn’t be complicated. Pro Contractors Hub makes it simple to connect with trusted, local professionals while giving service providers an easy way to grow their business. Whether you’re a homeowner looking for reliable help or a contractor seeking new clients, our platform brings both sides together efficiently and securely.
                    </p>
                    <ul class="common-list">
                        <li class="d-flex gap-20">
                            <div class="icon-wrapper">
                                <img src="./assets/images/check.svg" alt="icon">
                            </div>
                            <div>
                                <h4 class="list-title">Trusted Professionals</h4>
                                <h4 class="list-sub-title ">Hire with confidence knowing each contractor is vetted and trusted.</h4>
                            </div>
                        </li>
                        <li class="d-flex gap-20">
                            <div class="icon-wrapper">
                                <img src="./assets/images/check.svg" alt="icon">
                            </div>
                            <div>
                                <h4 class="list-title">Time-Saving Comparisons</h4>
                                <h4 class="list-sub-title ">Easily compare services, reviews, and pricing in one place.</h4>
                            </div>
                        </li>
                        <li class="d-flex gap-20">
                            <div class="icon-wrapper">
                                <img src="./assets/images/check.svg" alt="icon">
                            </div>
                            <div>
                                <h4 class="list-title">Business Growth Opportunities</h4>
                                <h4 class="list-sub-title ">Contractors can showcase their services and reach more customers with targeted advertising.</h4>
                            </div>
                        </li>
                    </ul>
                    <a href="#" class="btn btn-primary">Get Started Today</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="featured-services-sec sec-pad-bottom">
    <div class="container">
        <div class="row mb-40">
            <div class="col-md-6">
                <div class="mb-20">
                    <span class="tag btn-primary">Featured</span>
                </div>
                <h2 class="hd-lg">Featured Services</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                <div class="slider-arrows-wrapper gap-20 d-flex align-items-center">
                    <div class="left-arrow arrows-btn fs-arrow-left">
                        <i class="fa-solid fa-chevron-left "></i>
                    </div>
                    <div class="right-arrow arrows-btn fs-arrow-right">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="featured-services-slider mb-60">
            <div class="featured-services-slider-item">
                <div class="featured-services-slider-item-img">
                    <img src="./assets/images/featured-slider-01.png" alt="Featured Services">
                </div>
                <div class="featured-services-content d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fs-40 fw-500 featured-services-title ">Plumbing</h5>
                    </div>
                    <div>
                        <div class="right-arrow arrows-btn">
                            <a href="" class="text-white d-flex align-items-center justify-content-center"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="featured-services-slider-item">
                <div class="featured-services-slider-item-img">
                    <img src="./assets/images/featured-slider-02.png" alt="Featured Services">
                </div>
                <div class="featured-services-content d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fs-40 fw-500 featured-services-title ">Electrical</h5>
                    </div>
                    <div>
                        <div class="right-arrow arrows-btn">
                            <a href="" class="text-white d-flex align-items-center justify-content-center"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="featured-services-slider-item">
                <div class="featured-services-slider-item-img">
                    <img src="./assets/images/featured-slider-03.png" alt="Featured Services">
                </div>
                <div class="featured-services-content d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fs-40 fw-500 featured-services-title ">Landscaping</h5>
                    </div>
                    <div>
                        <div class="right-arrow arrows-btn">
                            <a href="" class="text-white d-flex align-items-center justify-content-center"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="featured-services-slider-item">
                <div class="featured-services-slider-item-img">
                    <img src="./assets/images/featured-slider-03.png" alt="Featured Services">
                </div>
                <div class="featured-services-content d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fs-40 fw-500 featured-services-title ">Landscaping</h5>
                    </div>
                    <div>
                        <div class="right-arrow arrows-btn">
                            <a href="" class="text-white d-flex align-items-center justify-content-center"><i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center">
            <a href="#" class="btn btn-primary">Browse All Services</a>
        </div>
    </div>
</section>
<section class="find-locals-sec sec-pad-bottom">
    <div class="container">
        <div class="row mb-40">
            <div class="col-md-6">
                <div class="mb-20">
                    <span class="tag btn-primary">Top-Rated Contractors</span>
                </div>
                <h2 class="hd-lg" style="max-width: 450px;">Find Local Pros Near You</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                <div class="slider-arrows-wrapper gap-20 d-flex align-items-center">
                    <div class="left-arrow arrows-btn find-local-arrow-left">
                        <i class="fa-solid fa-chevron-left "></i>
                    </div>
                    <div class="right-arrow arrows-btn find-local-arrow-right">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="find-locals-slider">
            <div class="find-locals-slider-item">
                <div class="find-locals-slider-item-img">
                    <img src="./assets/images/find-local-slider-01.png" alt="Find Local Pros Near You">
                </div>
                <div class="find-locals-content">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="find-locals-title fs-32 fw-500 text-white">John’s Plumbing Solutions</h3>
                            <p class="text-white secondary-font">Licensed Plumber – Residential & Commercial</p>
                        </div>
                        <div>
                            <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                                <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                                <span class="text-white">4.8/5</span>
                                <span class="sm-line" style="height: 15px; width: 2px;"></span>
                                <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="find-locals-slider-item">
                <div class="find-locals-slider-item-img">
                    <img src="./assets/images/find-local-slider-02.png" alt="Find Local Pros Near You">
                </div>
                <div class="find-locals-content">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="find-locals-title fs-32 fw-500 text-white">Sunny Side Landscaping</h3>
                            <p class="text-white secondary-font">Professional Landscaper</p>
                        </div>
                        <div>
                            <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                                <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                                <span class="text-white">4.8/5</span>
                                <span class="sm-line" style="height: 15px; width: 2px;"></span>
                                <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="find-locals-slider-item">
                <div class="find-locals-slider-item-img">
                    <img src="./assets/images/find-local-slider-01.png" alt="Find Local Pros Near You">
                </div>
                <div class="find-locals-content">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="find-locals-title fs-32 fw-500 text-white">John’s Plumbing Solutions</h3>
                            <p class="text-white secondary-font">Licensed Plumber – Residential & Commercial</p>
                        </div>
                        <div>
                            <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                                <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                                <span class="text-white">4.8/5</span>
                                <span class="sm-line" style="height: 15px; width: 2px;"></span>
                                <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="find-locals-slider-item">
                <div class="find-locals-slider-item-img">
                    <img src="./assets/images/find-local-slider-01.png" alt="Find Local Pros Near You">
                </div>
                <div class="find-locals-content">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="find-locals-title fs-32 fw-500 text-white">John’s Plumbing Solutions</h3>
                            <p class="text-white secondary-font">Licensed Plumber – Residential & Commercial</p>
                        </div>
                        <div>
                            <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                                <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                                <span class="text-white">4.8/5</span>
                                <span class="sm-line" style="height: 15px; width: 2px;"></span>
                                <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="your-home-sec sec-pad-bottom">
    <div class="container">
        <div class="row mb-40">
            <div class="col-md-6">
                <div class="mb-20">
                    <span class="tag btn-primary">Top-Rated Services</span>
                </div>
                <h2 class="hd-lg" style="max-width: 450px;">Keep Your Home In Top Shape</h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                <div class="slider-arrows-wrapper gap-20 d-flex align-items-center">
                    <div class="left-arrow arrows-btn your-home-arrow-left">
                        <i class="fa-solid fa-chevron-left "></i>
                    </div>
                    <div class="right-arrow arrows-btn your-home-arrow-right">
                        <i class="fa-solid fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="your-home-slider">
            <div class="your-home-slider-item">
                <div class="your-home-slider-item-img">
                    <img src="./assets/images/your-home-slider-01.png" alt="Keep Your Home In Top Shape">
                </div>
                <div class="your-home-content">
                    <h3 class="your-home-title fs-28 fw-500 text-white">Faucet & Plumbing Repair Services</h3>
                    <p class="your-home-desc secondary-font text-white mb-10">
                        Licensed Plumber – Residential & Commercial
                    </p>
                    <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                        <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                        <span class="text-white">4.8/5</span>
                        <span class="sm-line" style="height: 15px; width: 2px;"></span>
                        <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                    </div>
                </div>
            </div>
            <div class="your-home-slider-item">
                <div class="your-home-slider-item-img">
                    <img src="./assets/images/your-home-slider-01.png" alt="Keep Your Home In Top Shape">
                </div>
                <div class="your-home-content">
                    <h3 class="your-home-title fs-28 fw-500 text-white">Roof Installation & Repair</h3>
                    <p class="your-home-desc secondary-font text-white mb-10">
                        Licensed Plumber – Residential & Commercial
                    </p>
                    <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                        <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                        <span class="text-white">4.8/5</span>
                        <span class="sm-line" style="height: 15px; width: 2px;"></span>
                        <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$471</span></div>
                    </div>
                </div>
            </div>
            <div class="your-home-slider-item">
                <div class="your-home-slider-item-img">
                    <img src="./assets/images/your-home-slider-01.png" alt="Keep Your Home In Top Shape">
                </div>
                <div class="your-home-content">
                    <h3 class="your-home-title fs-28 fw-500 text-white">Bathroom Remodel</h3>
                    <p class="your-home-desc secondary-font text-white mb-10">
                        Licensed Plumber – Residential & Commercial
                    </p>
                    <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                        <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                        <span class="text-white">4.8/5</span>
                        <span class="sm-line" style="height: 15px; width: 2px;"></span>
                        <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$2450</span></div>
                    </div>
                </div>
            </div>
            <div class="your-home-slider-item">
                <div class="your-home-slider-item-img">
                    <img src="./assets/images/your-home-slider-01.png" alt="Keep Your Home In Top Shape">
                </div>
                <div class="your-home-content">
                    <h3 class="your-home-title fs-28 fw-500 text-white">Faucet & Plumbing Repair Services</h3>
                    <p class="your-home-desc secondary-font text-white mb-10">
                        Licensed Plumber – Residential & Commercial
                    </p>
                    <div class="rating secondary-font d-flex justify-content-between gap-20 align-items-center">
                        <span class="" style="color: #ffc107;"><i class="fa-solid fa-star"></i></span>
                        <span class="text-white">4.8/5</span>
                        <span class="sm-line" style="height: 15px; width: 2px;"></span>
                        <div class="d-flex align-items-center gap-10"><span class="text-white">from </span> <span class="text-white fw-700">$65</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="testimonial-sec position-relative">
    <img src="./assets/images/testimonial-sec-left.png" class="testimonial-sec-left" alt="Testimonial">
    <img src="./assets/images/testimonial-sec-right.png" class="testimonial-sec-right" alt="Testimonial">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="testimonials-content text-center">
                    <div class="mb-20">
                        <span class="tag btn-primary">Reviews</span>
                    </div>
                    <h2 class="hd-lg mx-auto mb-90" style="max-width: 451px;">Customer Testimonials</h2>
                </div>
                <div class="testimonials-slider">
                    <h3 class="testimonials-slider-item">
                        Finding a plumber used to be stressful. With Pro Contractors Hub, I compared multiple pros in one place and booked a verified contractor within minutes. The process was smooth and I felt confident in my choice.
                    </h3>
                    <h3 class="testimonials-slider-item">
                        Finding a plumber used to be stressful. With Pro Contractors Hub, I compared multiple pros in one place and booked a verified contractor within minutes. The process was smooth and I felt confident in my choice.
                    </h3>
                    <h3 class="testimonials-slider-item">
                        Finding a plumber used to be stressful. With Pro Contractors Hub, I compared multiple pros in one place and booked a verified contractor within minutes. The process was smooth and I felt confident in my choice.
                    </h3>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="connecting-people-sec position-relative sec-pad-bottom overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="connecting-people-content text-center">
                    <h2 class="hd-lg mb-40">Connecting People & Professionals — The Smarter Way to Work Together</h2>
                    <div class="d-flex align-items-center justify-content-center gap-20">
                        <a href="#" class="btn btn-secondary">Find a Pro</a>
                        <a href="#" class="btn btn-primary">Advertise Your Business</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="your-trusted-sec sec-pad-bottom">
    <div class="container">
        <div class="row row-gap-50">
            <div class="col-md-12">
                <div class="mb-20">
                    <span class="tag btn-primary">Tips & Advice</span>
                </div>
                <h2 class="hd-lg mb-20" style="max-width: 570px;">Your Trusted Home Care Resource</h2>
                <p class="para">
                    Expert tips and advice to keep your home and business in top shape.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="your-trusted-card-wrapper">
                    <img src="./assets/images/your-trusted-01.png" class="mb-30" alt="Your Trusted Home Care Resource">
                    <div class="your-trusted-card-content">
                        <h3 class="your-trusted-card-title mb-10 fs-32 fw-500 text-white">
                            10 Simple Plumbing Fixes Every Homeowner Should Know
                        </h3>
                        <p class="para mb-10">
                            Quick DIY tips (like unclogging a sink, checking leaks)
                        </p>
                        <a href="#" class="text-white  fw-600 fs-24">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="your-trusted-card-wrapper">
                    <img src="./assets/images/your-trusted-02.png" class="mb-30" alt="Your Trusted Home Care Resource">
                    <div class="your-trusted-card-content">
                        <h3 class="your-trusted-card-title mb-10 fs-32 fw-500 text-white">
                            Electrical Safety Tips Every Family Should Know
                        </h3>
                        <p class="para mb-10">
                            Outlets, circuit breakers, child-proofing
                        </p>
                        <a href="#" class="text-white  fw-600 fs-24">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="your-trusted-card-wrapper">
                    <img src="./assets/images/your-trusted-03.png" class="mb-30" alt="Your Trusted Home Care Resource">
                    <div class="your-trusted-card-content">
                        <h3 class="your-trusted-card-title mb-10 fs-32 fw-500 text-white">
                            Roof Maintenance Checklist for Every Season
                        </h3>
                        <p class="para mb-10">
                            Seasonal roof care (cleaning gutters, checking shingles)
                        </p>
                        <a href="#" class="text-white  fw-600 fs-24">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="your-trusted-card-wrapper">
                    <img src="./assets/images/your-trusted-04.png" class="mb-30" alt="Your Trusted Home Care Resource">
                    <div class="your-trusted-card-content">
                        <h3 class="your-trusted-card-title mb-10 fs-32 fw-500 text-white">
                        Bathroom Remodel: What Adds the Most Value to Your Home?
                        </h3>
                        <p class="para mb-10">
                        Covers ROI of remodels, design tips
                        </p>
                        <a href="#" class="text-white  fw-600 fs-24">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="your-trusted-card-wrapper">
                    <img src="./assets/images/your-trusted-05.png" class="mb-30" alt="Your Trusted Home Care Resource">
                    <div class="your-trusted-card-content">
                        <h3 class="your-trusted-card-title mb-10 fs-32 fw-500 text-white">
                        Landscaping Ideas to Boost Your Curb Appeal
                        </h3>
                        <p class="para mb-10">
                        Easy improvements (mulching, lighting, plants)
                        </p>
                        <a href="#" class="text-white  fw-600 fs-24">Read More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-12 text-center">
                <a href="#" class="btn btn-primary">View All Guides</a>
            </div>
        </div>
    </div>
</section>
<?php include('./include/footer.php') ?>
<?php include('./include/scripts.php') ?>