<!-- Hero Section -->
<section id="hero" class="hero section">

    <div class="hero-wrapper">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-delay="100">
            <h1>{{ $info['title']}}</h1>
            <p>{{ $info['description']}}</p>
            
            <div class="action-buttons">
              <a href="javascript:void(0)" class="btn-primary">Explore the system</a>
            </div>
          </div>
          <div class="col-lg-6 hero-media" data-aos="zoom-in" data-aos-delay="200">
            <img src="{{ asset('home_asset/assets/img/education/showcase-6.webp')}}" alt="Education" class="img-fluid main-image">
            <div class="image-overlay">
              <div class="badge-accredited">
                <i class="bi bi-patch-check-fill"></i>
                <span>Accredited Excellence</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="feature-cards-wrapper" data-aos="fade-up" data-aos-delay="300">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="feature-card">
              <div class="feature-icon">
                <i class="bi bi-book-fill"></i>
              </div>
              <div class="feature-content">
                <h3>Innovative Curriculum</h3>
                <p>Our school boost one of the best technical curriculum in Nigeria.</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="feature-card active">
              <div class="feature-icon">
                <i class="bi bi-laptop-fill"></i>
              </div>
              <div class="feature-content">
                <h3>Modern Facilities</h3>
                <p>We have the best modern facilities from hostels to our ultra-modern lecture rooms</p>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="feature-card">
              <div class="feature-icon">
                <i class="bi bi-people-fill"></i>
              </div>
              <div class="feature-content">
                <h3>Expert Lecturers</h3>
                <p>Our lecturers are the best trained within the region, delivering lecturers with interactive contents</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /Hero Section -->