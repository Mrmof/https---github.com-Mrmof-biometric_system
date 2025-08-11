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

                    <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                        <h1 class="text-center">Sign In</h1>
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        <form action="{{ route('usersignin')}}" method="post" class="php-email-form">
                            @csrf

                            @error('email')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="col-md-12 form-group mt-1 mt-md-0">
                                <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                            </div>
                            @error('password')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                            <div class="form-group mt-1">
                                <input type="password" class="form-control" name="password" placeholder="Password"
                                    required="">
                            </div>

                            <div class="form-submit d-block text-center">
                                <button type="submit" class="btn btn-primary">Sign In</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection