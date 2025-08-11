@extends('layouts.homelayout')

@section('content')

    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-main-wrapper">
                <div class="" style="height: fit-content;">
                    <img src="{{ asset('home_asset/assets/img/education/students-7.webp')}}" alt="Student Life"
                        class="img-fluid">
                </div>

                <div class="contact-content">
                    <div class="contact-cards-container d-flex justify-content-center" data-aos="fade-up"
                        data-aos-delay="300">
                        <div class="contact-card">
                            <div class="contact-text">

                                <h4 class="bold">{{ $info['title']}}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="" data-aos="fade-up" data-aos-delay="400">
                        <div class="contact-card ">
                            <div class="contact-text">
                                <a href="{{ route('lecturer') }}" class="">Sign up as a lecturer</a>
                            </div>
                        </div>
                        <div class="contact-card mt-2">
                            <div class="contact-text">
                                <a href="{{ route('student') }}" class="">Sign up as a student</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection