<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-end">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">{{ $info['acronyms'] }}</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home')}}" class="active">Home</a></li>
          <li><a href="{{ route('about')}}">About</a></li>
          <li><a href="{{ route('schoolblock')}}">School Block</a></li>
          <li><a href="{{ route('signup')}}">Sign Up</a></li>
          <li><a href="{{ route('signin')}}">Sign In</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>