<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>KSL-20/20 Registrstion</title>
  <meta name="description" content="">
  <meta name="keywords" content="">
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
  <!-- Favicons -->
  <link href="https://brandingwall.com/assets/user/media/favicon.png" rel="icon">
  <link href="{{ asset('assets/vendor/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('assets/vendor/main.css') }}" rel="stylesheet">
<style>
  .alert-message {
    transition: all 0.3s ease;
    padding: 15px;
    margin-top: 15px;
    border-radius: 4px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.loading {
    background-color: #e2e3e5;
    color: #383d41;
    border: 1px solid #d6d8db;
}

.php-email-form .form-control {
    margin-bottom: 15px;
}
 .category-container, .location-container {
    scrollbar-width: thin;
    scrollbar-color: #0d6efd #f8f9fa;
  }
  
  .category-container::-webkit-scrollbar, 
  .location-container::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }
  
  .category-container::-webkit-scrollbar-thumb,
  .location-container::-webkit-scrollbar-thumb {
    background-color: #0d6efd;
    border-radius: 6px;
  }
  
  .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
  }
  
  @media (max-width: 992px) {
    .cta-wrapper {
      margin: 0 -1rem;
      border-radius: 0;
    }
    .english_vdo{
      width: 280px !important;
    }
  }
</style>

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="/" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
       <img src="https://brandingwall.com/assets/user/media/logo.jpg" alt=""> 
        {{-- <h1 class="sitename">Consulting.</h1> --}}
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Home</a></li>
          <li><a href="#about">About</a></li>
          {{-- <li><a href="#why-choose-us">Why Choose Us</a></li>
          <li><a href="#pricing">Pricing</a></li> --}}
        </ul>
      </nav>

      <a class="btn-getstarted" href="#consultation">Get Started</a>

    </div>
  </header>

  <main class="main">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content" data-aos="fade-up" data-aos-delay="200">
              <h2>KSL 20/20:  Your runway to Stardom!</h2>
              <p>KrossPro Sales League 20/20 shortly KSL 20/20 is essentially a Cross Promotion system of Emart Eventures, an end-to-end Marketing Strategy Solutions firm in Coimbatore. In KSL 20/20, Groups of Businesses from unique and distinct categories, with some exceptions though, are jointly promoted to boost individual brands and sales, and their Group’s common objectives. In order to spruce up team spirit, collaboration and joint initiatives among Group Members, an intense yet healthy Sales Contest between the Groups is conducted and the Winning Team/Group duly recognised and rewarded.</p>
              {{-- <div class="hero-btns">
                <a href="#consultation" class="btn btn-primary">Get a Free Consultation</a>
               
              </div> --}}
              <div class="hero-stats"> 
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>+</h3>
                  <p>Editions since 2018</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="300" data-purecounter-duration="1" class="purecounter"></span>+</h3>
                  <p>Brands so far</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="200000" data-purecounter-duration="1" class="purecounter"></span>+</h3>
                  <p>Direct Reach so far</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
              <img src="assets/vendor/img/about/about-21.webp" alt="Consulting Services" class="img-fluid">
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->
<!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      {{-- <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
        <div><span>Check Our</span> <span class="description-title">Services</span></div>
      </div><!-- End Section Title --> --}}

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-6 aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
             
              <h3>English</h3>
              <p>
              <iframe width="560" height="315" class="english_vdo" src="https://www.youtube.com/embed/2hmAjm45Rqw?si=Ut8BWODIBP038t2e" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </p>
              {{--        
              <a href="service-details.html" class="read-more">Learn More <i class="bi bi-arrow-right"></i></a> --}}
            </div>
          </div>

          <div class="col-lg-6 aos-init aos-animate" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              
              <h3>Tamil</h3>
              <p><iframe width="560" height="315" class="english_vdo" src="https://www.youtube.com/embed/GVjREDQXsUY?si=iuXvgbFrHS4g8Mqb" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
              </p>
             
            </div>
          </div>          
        </div>
{{-- 
        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="800">
          <a href="#contact" class="btn btn-primary">Request a Consultation</a>
        </div> --}}

      </div>

    </section><!-- /Services Section -->
   

   <!-- Consultation Section -->
  <section id="consultation" class="consultation section light-background py-5">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="cta-wrapper bg-white shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0">
          <!-- Left Column - Benefits (4 columns) -->
          <div class="col-lg-4 p-4 p-lg-5 d-flex align-items-center" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
            <div class="cta-content w-100">
              <div class="text-center mb-4">
                <img src="https://brandingwall.com/assets/user/media/logo.jpg" alt="KSL Logo" style="max-height: 80px;">
                <h2 class="mt-3 mb-0">Supercharge Your Business</h2>
              </div>
              
              <div class="benefits-list">
                <div class="benefit-item d-flex mb-3 p-3 bg-white rounded-3 shadow-sm">
                  <div class="benefit-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                    <i class="bi bi-people-fill"></i>
                  </div>
                  <div>
                    <h5 class="mb-1">300+ Brands</h5>
                    <p class="text-muted small mb-0">Join our growing network</p>
                  </div>
                </div>
                
                <div class="benefit-item d-flex mb-3 p-3 bg-white rounded-3 shadow-sm">
                  <div class="benefit-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                    <i class="bi bi-graph-up"></i>
                  </div>
                  <div>
                    <h5 class="mb-1">200K+ Reach</h5>
                    <p class="text-muted small mb-0">Massive local exposure</p>
                  </div>
                </div>
                
                <div class="benefit-item d-flex mb-3 p-3 bg-white rounded-3 shadow-sm">
                  <div class="benefit-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                    <i class="bi bi-trophy"></i>
                  </div>
                  <div>
                    <h5 class="mb-1">15+ Editions</h5>
                    <p class="text-muted small mb-0">Proven success</p>
                  </div>
                </div>
                
                <div class="testimonial bg-white p-3 rounded-3 shadow-sm mt-4">
                  <i class="bi bi-quote fs-3 text-primary"></i>
                  <p class="mb-2 fst-italic">"Our sales increased 40% in one month!"</p>
                  <div class="text-end text-primary small">- Happy Member</div>
                </div>
              </div>
            </div> 
          </div>
          
          <!-- Right Column - Registration Form (8 columns) -->
          <div class="col-lg-8 p-4 p-lg-5" style="margin-top:-43px;">
            <div class="cta-form h-100 d-flex flex-column justify-content-center">
              <div class="mb-4">
                <h2 class="fw-bold " style="text-align:center;">Register Now</h2>
                <p class="text-muted"  style="text-align:center;">Complete this form to join KSL 20/20</p>
              </div>
              
              <form id="kslForm" method="POST" class="needs-validation" novalidate>
                @csrf
                
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="form-floating">
                      <input type="text" class="form-control" id="nameInput" name="name"  required>
                      <label for="nameInput"><i class="bi bi-person me-2"></i>Full Name</label>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="form-floating">
                      <input type="email" class="form-control" id="emailInput" name="email"  required>
                      <label for="emailInput"><i class="bi bi-envelope me-2"></i>Email</label>
                    </div>
                  </div> 
                  
                  <div class="col-12">
                    <div class="form-floating">
                      <input type="tel" class="form-control" id="phoneInput" name="phone"  required>
                      <label for="phoneInput"><i class="bi bi-phone me-2"></i>Phone Number</label>
                    </div>
                  </div>
                  
                  <div class="col-12">
                    <label class="form-label fw-bold"><i class="bi bi-tag me-2"></i>Business Category</label>
                    <div class="input-group mb-2">
                      <span class="input-group-text bg-primary text-white"><i class="bi bi-search"></i></span>
                      <input type="text" class="form-control" id="categorySearch" placeholder="Search categories...">
                    </div>
                    <div class="category-container border rounded p-2" style="max-height: 120px; overflow-y: auto;">
                      @foreach(array_chunk($categories->toArray(), ceil(count($categories)/3)) as $chunk)
                      <div class="row g-2">
                        @foreach($chunk as $cat)
                        <div class="col-md-4 col-6">
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" id="cat-{{ Str::slug($cat) }}" value="{{ $cat }}" required>
                            <label class="form-check-label small" for="cat-{{ Str::slug($cat) }}">{{ $cat }}</label>
                          </div>
                        </div>
                        @endforeach
                      </div>
                      @endforeach
                    </div>
                  </div>
                  
                  <div class="col-12">
                    <label class="form-label fw-bold"><i class="bi bi-geo-alt me-2"></i>Location</label>
                    <div class="input-group mb-2">
                      <span class="input-group-text bg-primary text-white"><i class="bi bi-search"></i></span>
                      <input type="text" class="form-control" id="locationSearch" placeholder="Search locations...">
                    </div>
                    <div class="location-container border rounded p-2" style="max-height: 120px; overflow-y: auto;">
                      @foreach(array_chunk($areas->toArray(), ceil(count($areas)/3)) as $chunk)
                      <div class="row g-2">
                        @foreach($chunk as $area)
                        <div class="col-md-4 col-6">
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="location" id="loc-{{ Str::slug($area) }}" value="{{ $area }}" required>
                            <label class="form-check-label small" for="loc-{{ Str::slug($area) }}">{{ $area }}</label>
                          </div>
                        </div>
                        @endforeach
                      </div>
                      @endforeach
                    </div>
                  </div>
                  
                  <div class="col-12 mt-3" id="membershipSection" style="display: none;">
                    <label class="form-label fw-bold"><i class="bi bi-card-checklist me-2"></i>Membership Plan</label>
                    <div class="border rounded p-3 bg-light">
                      @foreach($plans as $plan)
                      <div class="form-check mb-2">
                        <input class="form-check-input plan-radio" type="radio" name="plan_id" id="plan-{{ $plan->id }}" value="{{ $plan->id }}" data-fee="{{ $plan->offer_fee }}" required>
                        <label class="form-check-label w-100 d-flex justify-content-between" for="plan-{{ $plan->id }}">
                          <span>{{ $plan->duration }}</span>
                          <span><del class="text-muted small">₹{{ $plan->actual_fee }}</del> <strong>₹{{ $plan->offer_fee }}</strong></span>
                        </label>
                      </div>
                      @endforeach
                      <hr>
                      <div id="feeSummary" class="d-none">
                        <div class="d-flex justify-content-between small">
                          <span>Membership Fee:</span> <span id="summaryFee">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                          <span>GST (18%):</span> <span id="summaryGST">₹0</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-2 pt-2 border-top text-primary">
                          <span>Grand Total:</span> <span id="summaryTotal">₹0</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary w-100 py-3">
                      <span class="submit-text">Submit Application</span>
                      <span class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                    </button>
                  </div>
                </div>
                
                <div class="mt-3">
                  <div class="alert alert-info d-flex align-items-center d-none" id="loadingAlert">
                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                    Processing your application...
                  </div>
                  <div class="alert alert-success d-none" id="successAlert"></div>
                  <div class="alert alert-danger d-none" id="errorAlert"></div>
                </div>
              </form>
              
              
            </div>
          </div>
        </div>
      </div>
    </div>
</section>

<!-- /Consultation Section -->

    <!-- Why Choose Us Section -->
    <!-- /Why Choose Us Section -->
 <!-- About Section -->
    <section id="about" class="about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6" data-aos="zoom-out" data-aos-delay="200">
            <div class="about-image">
              <img src="assets/vendor/img/about/about-square-12.webp" alt="About Our Consulting Firm" class="img-fluid main-image">
              <div class="experience-badge">
                <span class="years">20000 +</span>
                <span class="text">Direct Reach so far</span>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="about-content">
              <h2>Hyper Local Marketing System</h2>
              <p class="lead">We use an entire ecosystem of Hyper Local Marketing to enable Brands to reach their specific Local Audiences and Target Customers.</p>
              <p>Towards this end, we use BrandingWall.com and EMART Flash Sale which are both Hyper Local Marketing platform and concept respectively.</p>

              <div class="row features-row">
                <div class="col-md-6">
                  <div class="feature-item">
                    <div class="icon">
                      <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Cost-effective</h4>
                    <p>KSL 20/20 being a Joint Promotion by 20 Brands incurs very low Cost Per Reach due to shared marketing costs between the Group Members.</p>
                    
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="feature-item">
                    <div class="icon">
                      <i class="bi bi-lightbulb"></i>
                    </div>
                    <h4>Innovative Solutions</h4>
                    <p>With your Offers being promoted through EMART Flash Sale, you will get instant, innumerable and everyday Responses and Sales Results.</p>

                  </div>
                </div>                  

              {{-- <div class="cta-button">
                <a href="#about" class="btn btn-primary">Learn More About Us</a>
              </div> --}}
            </div>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Testimonials Section -->
    <!-- /Testimonials Section -->

    <!-- Pricing Section -->
    <!-- /Pricing Section -->

    <!-- Faq Section -->
    <section id="faq" class="faq section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Frequently Asked Questions</h2>
        <div><span>Frequently Asked</span> <span class="description-title">Questions</span></div>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-between">
          <div class="col-lg-12">

            <div class="faq-list">
              <div class="faq-item faq-active" data-aos="fade-up" data-aos-delay="100">
                <h3>1.	Is KSL 20/20 a Sporting Event?</h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 is not a Sporting Event but a Sales and Branding Event involving a Sales League or Competition between Business Groups.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div><!-- End FAQ Item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <h3>2. Is KSL 20/20 Sales League all about just Fun and Thrilling Excitement?</h3>
                <div class="faq-content">
                  <p>
                    Though KSL 20/20 is an action-packed Sales Contest between Business Groups for Sales Championship, it's not just for fun and excitement. KSL 20/20  is an event that is about real Sales and Brand Promotion for the participating Shops and Businesses.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div><!-- End FAQ Item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <h3>3. What is the Competition like? Between what type of Teams?</h3>
                <div class="faq-content">
                  <p>
                    In KSL 20/20, the competition between the Business Teams is about the actual sales achieved through KSL 20/20-promoted Offers. Obviously, the Team getting the highest sales is the Winner or Champion. These Teams are Local Area Groups of 20 Shopping Outlets each.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div><!-- End FAQ Item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <h3>4. How to see KSL 20/20 Contest Scores?</h3>
                <div class="faq-content">
                  <p>
                    Live scores of the KSL 20/20 Gaming Event can be seen on the KSL Points Table at www.brandingwall.com/points_table. The Live Online Scorecard can be seen not only by the Team Members but also by the general public.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div><!-- End FAQ Item-->

              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>5. How many Brands participate in a KSL 20/20 Team/Group?</h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 Group will have 20 Shops from the Group’s respective Local Area as Members.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>6. How can Members of each Team contribute to their Group's victory?</h3>
                <div class="faq-content">
                  <p>
                    The Member Shops of each KSL Team can contribute to their Team's sales performance and victory in multiple ways such as effective social media posts and updates, efficient flyers distribution, encouraging their customers and networks, and in all possible ways and means in their individual capacities and jointly as a Group.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>7. How will the KSL 20/20 Winner Team and Members be recognised and benefitted?</h3>
                <div class="faq-content">
                  <p>
                    The KSL 20/20 Group that wins the Sales Championship will be recognised with the KSL 20/20 Trophy and the Team Members with Winner Team Certificates. Moreover, each Member will be rewarded with KSL 20/20 Sponsors’ Gifts, Gift Hampers and Vouchers.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>8. What is the duration of each KSL 20/20 Event?</h3>
                <div class="faq-content">
                  <p>
                    The duration of each KSL 20/20 Event/Edition is One Month.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>9. Is KSL 20/20 a Seasonal or Regular Event? </h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 is not a Seasonal Event. As it is for Sales Promotion, it is a Regular Monthly Event.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>10. Who can participate in KSL 20/20?</h3>
                <div class="faq-content">
                  <p>
                    Only Shops from the Local Area can participate in that particular area KSL 20/20 Group. It is not necessary to have a physical store. Even Virtual Stores and Online Stores can join an area Group.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>11. Can Service Providers and Freelancers join KSL 20/20?</h3>
                <div class="faq-content">
                  <p>
                    Yes, Service Providers and Freelancers can join their area KSL 20/20 Group.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>12. How to register in KSL 20/20?</h3>
                <div class="faq-content">
                  <p>
                    You can register for KSL 20/20 Membership online at www.brandingwall.com/ksl_registration.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>13. Is the KSL 20/20 Membership Free or Paid?</h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 offers only Paid  Membership, and the Monthly Registration/Subscription Fees is Rs. 10,000/- for Normal and Rs. 25,000/- for Featured Memberships respectively.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>14. Are there Sponsorship Opportunities in KSL 20/20?</h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 offers a plethora of Advertising and Sponsorship Opportunities with a variety of options. Those include Printed Flyer Ads, Wall Poster Ads, Online Banner Ads, Event Sponsorship, Title Sponsorship, Area Sponsorship, and a lot others.
                  </p>
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>15. How do KSL 20/20 Members and Sponsors get benefitted?</h3>
                <div class="faq-content">
                  <p>
                    KSL 20/20 uses both Online and Offline Platforms and Promotional Media effectively to do all-round promotions and campaigns to boost sales and branding results for both Members and Sponsors.
                    
                    For more information regarding KSL 20/20 promotions and other details, check out the KSL 20/20 Sales League Explainer Videos on this web page, or Call 9042012011 or WhatsApp 9629632011.

                  </p>
                  
                </div>
                <i class="bi bi-plus faq-toggle"></i>
              </div>
              <!-- End FAQ Item-->

            </div>

          </div>

          {{-- <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="faq-card">
              <i class="bi bi-chat-dots-fill"></i>
              <h3>Can't find answer to your question?</h3>
              <p>Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Donec velit neque, auctor sit amet aliquam vel, ullamcorper sit amet ligula. Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui. Curabitur aliquet quam id dui posuere blandit. Nulla quis lorem ut libero malesuada feugiat.</p>
              <a href="#contact" class="btn btn-primary">Contact Us</a>
            </div>
          </div> --}}
        </div>

      </div>

    </section>
    <!-- /Faq Section -->

    <!-- Contact Section -->
    <!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container">
      <div class="row gy-3">
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-geo-alt icon"></i>
          <div class="address">
            <h4>Address</h4>
            <p>161-B, East Ponnurangan Road,R.S.Puram</p>
            <p>Coimbatore - 641002</p>
            <p></p>
          </div>

        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-telephone icon"></i>
          <div>
            <h4>Contact</h4>
            <p>
              <strong>Phone:</strong> <span>9042012011</span><br>
              <strong>WhatsApp:</strong> <span>9629632011</span><br>
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-clock icon"></i>
          <div>
            <h4>Opening Hours</h4>
            <p>
              <strong>Mon-Sat:</strong> <span>11AM - 23PM</span><br>
              <strong>Sunday</strong>: <span>Closed</span>
            </p>
          </div>
        </div>

        <div class="col-lg-3 col-md-6">
          <h4>Follow Us</h4>
          <div class="social-links d-flex">
            <a href="https://x.com/emartrathanroy" class="twitter" target="_blank"><i class="bi bi-twitter-x"></i></a>
            <a href="https://www.facebook.com/krossprosalesleague/" class="facebook" target="_blank"><i class="bi bi-facebook"></i></a>
            {{-- <a href="#" class="instagram"><i class="bi bi-instagram"></i></a> --}}
            <a href="https://www.linkedin.com/in/strategies4biz/" class="linkedin" target="_blank"><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">BrandingWall.</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
        Designed by <a href="#">BrandingWall</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>
<script src="{{ asset('assets/user/dependencies/jquery/js/jquery.min.js') }}"></script>
  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/validate.js') }}"></script>
  <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('assets/vendor/main.js') }}"></script>
{{-- <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  document.getElementById('rzp-button').addEventListener('click', function(e) {
      e.preventDefault();
      
      // Validate form first
      const form = document.getElementById('serviceForm');
      if (!form.checkValidity()) {
          form.reportValidity();
          return;
      }

      // Show loading
      document.querySelector('.loading').style.display = 'block';
      document.querySelector('.error-message').style.display = 'none';

      // Get form data
      const formData = new FormData(form);
      const amount = formData.get('amount') * 100; // Convert to paise

      // Create order on your server
      fetch('/create-razorpay-order', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
              amount: amount,
              name: formData.get('name'),
              email: formData.get('email'),
              phone: formData.get('phone'),
              service: formData.get('service')
          })
      })
      .then(response => response.json())
      .then(data => {
          document.querySelector('.loading').style.display = 'none';
          
          if(data.error) {
              document.querySelector('.error-message').textContent = data.error;
              document.querySelector('.error-message').style.display = 'block';
              return;
          }

          // Razorpay options
          const options = {
              key: "rzp_live_xYdApqD8WWbZaN", // Replace with your key
              amount: data.amount,
              currency: "INR",
              name: "Your Company Name",
              description: "Payment for " + formData.get('service'),
              order_id: data.id,
              handler: function(response) {
                  // On successful payment
                  document.getElementById('submitBtn').click();
              },
              prefill: {
                  name: formData.get('name'),
                  email: formData.get('email'),
                  contact: formData.get('phone')
              },
              theme: {
                  color: "#3399cc"
              }
          };

          const rzp = new Razorpay(options);
          rzp.open();
      })
      .catch(error => {
          document.querySelector('.loading').style.display = 'none';
          document.querySelector('.error-message').textContent = 'Error processing payment. Please try again.';
          document.querySelector('.error-message').style.display = 'block';
          console.error('Error:', error);
      });
  });

  // Form submission handler
  document.getElementById('serviceForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      document.querySelector('.loading').style.display = 'block';
      document.querySelector('.error-message').style.display = 'none';

      // Submit form data to your server
      fetch('/process-service-request', {
          method: 'POST',
          body: new FormData(this)
      })
      .then(response => response.json())
      .then(data => {
          document.querySelector('.loading').style.display = 'none';
          if(data.success) {
              document.querySelector('.sent-message').style.display = 'block';
              document.getElementById('serviceForm').reset();
          } else {
              document.querySelector('.error-message').textContent = data.message || 'Error submitting form';
              document.querySelector('.error-message').style.display = 'block';
          }
      })
      .catch(error => {
          document.querySelector('.loading').style.display = 'none';
          document.querySelector('.error-message').textContent = 'Error submitting form. Please try again.';
          document.querySelector('.error-message').style.display = 'block';
          console.error('Error:', error);
      });
  });
</script> --}}

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).ready(function() {
    const $form = $('#kslForm');
    let isSubmitting = false;
    let alertTimeout;

    $(document).on('change', 'input[name="location"]', function() {
        $('#membershipSection').slideDown();
    });

    $(document).on('change', '.plan-radio', function() {
        const fee = parseFloat($(this).data('fee'));
        const gst = fee * 0.18;
        const total = fee + gst;

        $('#summaryFee').text('₹' + fee.toFixed(2));
        $('#summaryGST').text('₹' + gst.toFixed(2));
        $('#summaryTotal').text('₹' + total.toFixed(2));
        $('#feeSummary').removeClass('d-none');
    });

    // Form submission handler
    $form.off('submit').on('submit', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        
        if (isSubmitting) return;
        isSubmitting = true;
        
        clearTimeout(alertTimeout);
        
        const $btn = $(this).find('[type="submit"]');
        const $loading = $('#loadingAlert');
        const $successMsg = $('#successAlert');
        const $errorMsg = $('#errorAlert');
        
        $loading.removeClass('d-none');
        $successMsg.addClass('d-none');
        $errorMsg.addClass('d-none');
        
        $btn.prop('disabled', true);
        $btn.find('.submit-text').text('Processing...');
        $btn.find('.spinner-border').removeClass('d-none');
        
        $.ajax({
            url: '/ksl-payment-initiate',
            method: 'POST',
            data: $form.serialize(),
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    var options = {
                        "key": response.key, 
                        "amount": response.amount,
                        "currency": "INR",
                        "name": "KSL 20/20",
                        "description": response.plan_name + " Membership",
                        "order_id": response.order_id,
                        "handler": function (rzp_response){
                            $.ajax({
                                url: '/ksl-payment-success',
                                method: 'POST',
                                data: {
                                    _token: $('input[name="_token"]').val(),
                                    registration_id: response.registration_id,
                                    razorpay_payment_id: rzp_response.razorpay_payment_id,
                                    razorpay_order_id: rzp_response.razorpay_order_id,
                                    razorpay_signature: rzp_response.razorpay_signature
                                },
                                success: function(verify_response) {
                                    if(verify_response.success) {
                                        window.location.href = verify_response.redirect_url;
                                    } else {
                                        alert("Payment Verification Failed. " + verify_response.message);
                                    }
                                },
                                error: function(xhr) {
                                    let msg = "Unknown error";
                                    if (xhr.responseJSON && xhr.responseJSON.message) {
                                        msg = xhr.responseJSON.message;
                                    }
                                    alert("Payment Verification Error: " + msg);
                                    console.error(xhr.responseText);
                                }
                            });
                        },
                        "prefill": {
                            "name": $('input[name="name"]').val(),
                            "email": $('input[name="email"]').val(),
                            "contact": $('input[name="phone"]').val()
                        },
                        "theme": {
                            "color": "#0d6efd"
                        }
                    };
                    
                    isSubmitting = false;
                    $btn.prop('disabled', false);
                    $loading.addClass('d-none');
                    $btn.find('.submit-text').text('Submit Application');
                    $btn.find('.spinner-border').addClass('d-none');
                    
                    var rzp1 = new Razorpay(options);
                    rzp1.on('payment.failed', function (resp){
                        alert("Payment Failed");
                    });
                    rzp1.open();
                }
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred. Please try again.';
                if (xhr.status === 422) {
                    if (xhr.responseJSON.errors) {
                        errorMsg = Object.values(xhr.responseJSON.errors).map(e => e.join('\n')).join('\n');
                    } else if (xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                } else if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                $errorMsg.text(errorMsg).removeClass('d-none');
                alertTimeout = setTimeout(() => { $errorMsg.fadeOut(); }, 5000);
                
                $('html, body').animate({
                    scrollTop: $errorMsg.offset().top - 100
                }, 500);
                
                isSubmitting = false;
                $btn.prop('disabled', false);
                $loading.addClass('d-none');
                $btn.find('.submit-text').text('Submit Application');
                $btn.find('.spinner-border').addClass('d-none');
            }
        });
    });

    // Category search functionality
    $('#categorySearch').on('input', function() {
        const search = $(this).val().toLowerCase();
        $('.category-container .form-check-label').each(function() {
            const $parent = $(this).closest('.col-md-4');
            $parent.toggle($(this).text().toLowerCase().includes(search));
        });
    });

    // Location search functionality
    $('#locationSearch').on('input', function() {
        const search = $(this).val().toLowerCase();
        $('.location-container .form-check-label').each(function() {
            const $parent = $(this).closest('.col-md-4');
            $parent.toggle($(this).text().toLowerCase().includes(search));
        });
    });

    // Dynamic location loading based on category selection
    $('input[name="category"]').change(function() {
        const category = $(this).val();
        const $container = $('.location-container');
        
        $container.html('<div class="text-center py-3"><div class="spinner-border"></div></div>');
        $('#membershipSection').slideUp();
        $('.plan-radio').prop('checked', false);
        $('#feeSummary').addClass('d-none');
        
        const isMultiReg = @json($multiRegistrationCategories).includes(category);
        const endpoint = isMultiReg ? '/get-all-areas' : '/get-available-areas';
            
        $.get(endpoint, { category }, function(areas) {
            if (areas.length === 0) {
                $container.html('<div class="text-center py-2 text-muted">No available locations for this category</div>');
                return;
            }
            
            let html = '';
            const chunkSize = 3; // 3 items per row
            
            for (let i = 0; i < areas.length; i += chunkSize) {
                html += '<div class="row g-2 mb-2">';
                const chunk = areas.slice(i, i + chunkSize);
                
                chunk.forEach(area => {
                    let areaName = area.name || area;
                    let displayLabel = area.name ? area.name + ' (Tot: ' + area.total + ' | Avail: ' + area.available + ')' : area;
                    html += `
                    <div class="col-md-4 col-6">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="location" 
                                   id="loc-${areaName.replace(/\s+/g, '-')}" value="${areaName}" required>
                            <label class="form-check-label small" for="loc-${areaName.replace(/\s+/g, '-')}">
                                ${displayLabel}
                            </label>
                        </div>
                    </div>`;
                });
                
                html += '</div>';
            }
            
            $container.html(html);
        }).fail(function() {
            $container.html('<div class="text-center py-2 text-danger">Failed to load locations</div>');
        });
    });
});
</script>
</body>

</html>