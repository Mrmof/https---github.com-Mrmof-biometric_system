@extends('layouts.homelayout')

@section('content')
    
     <!-- Students Life Block Section -->
 <section id="students-life-block" class="students-life-block section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Students Life</h2>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
          <div class="hero-image-wrapper">
            <img src="{{ asset('home_asset/assets/img/education/students-7.webp')}}" alt="Student Life" class="img-fluid main-image">
            <div class="floating-card" data-aos="zoom-in" data-aos-delay="400">
              <div class="card-icon">
                <i class="bi bi-people-fill"></i>
              </div>
              <div class="card-content">
                <span class="card-number">2500+</span>
                <span class="card-label">Active Students</span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
          <div class="content-wrapper">
            
            <h2 data-aos="fade-up" data-aos-delay="400">Uinque institutional blocks</h2>
            <p class="lead-text" data-aos="fade-up" data-aos-delay="450">Lecture rooms, administrative blocks, laboratories, workshops amongst others are the school blocks that perform essential functions.</p>

            <div class="info-grid" data-aos="fade-up" data-aos-delay="500">
              <div class="info-item">
                <div class="info-icon">
                  <i class="bi bi-calendar-event"></i>
                </div>
                <div class="info-text">
                  <strong>Year-Round Events</strong>
                  
                </div>
              </div>

              <div class="info-item">
                <div class="info-icon">
                  <i class="bi bi-award"></i>
                </div>
                <div class="info-text">
                  <strong>Achievement Programs</strong>
                  
                </div>
              </div>
            </div>

           
          </div>
        </div>
      </div>

      <div class="activities-showcase">
        <div class="row g-4">
          <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
            <div class="featured-activity">
              <div class="activity-media">
                <img src="{{ asset('home_asset/assets/img/education/activities-2.webp')}}" alt="Featured Activity" class="img-fluid">
                <div class="activity-overlay">
                  <div class="overlay-content">
                    <h4>Student Organizations</h4>
                    
                    <a href="#" class="overlay-btn">
                      <i class="bi bi-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
            <div class="activities-list">
              <div class="activity-item" data-aos="slide-up" data-aos-delay="350">
                <div class="activity-thumb">
                  <img src="{{ asset('home_asset/assets/img/education/activities-6.webp')}}" alt="Research Projects" class="img-fluid">
                </div>
                <div class="activity-info">
                  <h6>Research Projects</h6>
                  
                </div>
              </div>

              <div class="activity-item" data-aos="slide-up" data-aos-delay="400">
                <div class="activity-thumb">
                  <img src="{{ asset('home_asset/assets/img/education/activities-1.webp')}}" alt="Community Service" class="img-fluid">
                </div>
                <div class="activity-info">
                  <h6>Community Service</h6>
                  
                </div>
              </div>

              <div class="activity-item" data-aos="slide-up" data-aos-delay="450">
                <div class="activity-thumb">
                  <img src="{{ asset('home_asset/assets/img/education/activities-4.webp')}}" alt="Innovation Labs" class="img-fluid">
                </div>
                <div class="activity-info">
                  <h6>Innovation Labs</h6>
                  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

  </section>
  <!-- /Students Life Block Section -->

@endsection