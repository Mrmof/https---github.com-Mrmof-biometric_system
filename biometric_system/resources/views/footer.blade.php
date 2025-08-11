<footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{ route('home')}}" class="logo d-flex align-items-center">
            <span class="sitename">{{ $info['acronyms']}}</span>
          </a>
          <div class="footer-contact pt-3">
            <p>{{ $info['address']}}</p>
            <p class="mt-3"><strong>Phone:</strong> <span>{{ $info['phone']}}</span></p>
            <p><strong>Email:</strong> <span>{{ $info['email']}}</span></p>
          </div>
         
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="{{ route('home')}}">Home</a></li>
            <li><a href="{{ route('about')}}">About us</a></li>
            <li><a href="{{ route('signin')}}">Sign in</a></li>
            
          </ul>
        </div>

        

        

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ $info['acronyms']}}</strong> <span>All Rights Reserved</span></p>
    </div>
  </footer>