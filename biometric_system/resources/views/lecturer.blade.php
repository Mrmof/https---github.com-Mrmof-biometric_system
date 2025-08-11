@extends('layouts.homelayout')

@section('content')

    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-main-wrapper" >
                <div class="" style="height: fit-content;">
                    <img src="{{ asset('home_asset/assets/img/education/students-7.webp')}}" alt="Student Life" class="img-fluid">
                </div>

                <div class="contact-content">
                    

                    <div class="contact-form-container" data-aos="fade-up" data-aos-delay="400">
                             
                        <form action="{{ route('lecturersignup')}}" method="post" class="php-email-form">
                            @csrf
                            <div class="row">
                                @error('fullname')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-12 form-group mt-1 ">
                                    <input type="text" class="form-control" name="fullname" 
                                        placeholder="Your Fullname (Surname first...)" required="">
                                </div>
                                @error('email')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <div class="col-md-12 form-group mt-1">
                                    <input type="email" class="form-control" name="email" 
                                        placeholder="Your Email (xxx@pti.edu.ng)" required="">
                                </div>
                                @error('password')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                                <div class="form-group mt-1">
                                    <input type="password" class="form-control" name="password" placeholder="Password"
                                        required="">
                                </div>
                                
                                <div class="form-group mt-1">
                                    <input type="password" class="form-control" name="password_confirmation" id="subject" placeholder="Confirm your Password"
                                        required="">
                                </div>
                            </div>

                            <div class="form-submit d-block text-center">
                                <button type="submit" class="btn btn-primary">Sign Up</button>
                                
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection