<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#1F2A44">
  <meta name="description" content="Find and compare boarding houses by location, monthly price, amenities, and available slots.">
  <title>@yield('title', 'BoardingFinder')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  @stack('head')
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <script>
    const PLACEHOLDER_IMAGE = @json(asset('images/placeholder.svg'));
    document.addEventListener('error', (event) => {
      const image = event.target;
      if (image instanceof HTMLImageElement && image.src !== PLACEHOLDER_IMAGE) {
        image.src = PLACEHOLDER_IMAGE;
      }
    }, true);
  </script>
</head>
<body>
<nav class="navbar">
  <div class="container nav-inner">
    <a class="logo" href="{{ route('home') }}"><i class="fa-solid fa-house-chimney"></i>BoardingFinder</a>
    <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle navigation" aria-controls="navLinks" aria-expanded="false">
      <i class="fa-solid fa-bars"></i>
    </button>
    <ul class="nav-links" id="navLinks">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
      <li><a href="{{ route('listings.index') }}" class="{{ request()->routeIs('listings.*') ? 'active' : '' }}">Find a Boarding House</a></li>
      <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
      @auth
        @if(auth()->user()->is_admin)
          <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin Dashboard</a></li>
        @endif
        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-btn" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Log out</button>
          </form>
        </li>
      @else
        <li><a href="{{ route('login') }}">Log in</a></li>
        <li><a class="nav-cta" href="{{ route('register') }}">Create account</a></li>
      @endauth
    </ul>
  </div>
</nav>

@if(session('status'))
  <div class="container"><div class="alert" role="status">{{ session('status') }}</div></div>
@endif
@if($errors->any())
  <div class="container"><div class="alert alert-error" role="alert">{{ $errors->first() }}</div></div>
@endif

@yield('content')

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4>BoardingFinder</h4>
        <p>Helping students and workers discover a place to stay that fits their location and budget.</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('listings.index') }}">Boarding houses</a></li>
          <li><a href="{{ route('about') }}">About the project</a></li>
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><i class="fa-solid fa-envelope"></i> hello@boardingfinder.example</li>
          <li><i class="fa-solid fa-phone"></i> 0917 000 0000</li>
          <li><i class="fa-solid fa-location-dot"></i> Laguna, Philippines</li>
        </ul>
      </div>
    </div>
    <div class="footer-note">© {{ date('Y') }} BoardingFinder · Local Boarding House Locator System. Demo listings must be verified before public use.</div>
  </div>
</footer>
<script>
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  navToggle?.addEventListener('click', () => {
    const isOpen = navLinks.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', String(isOpen));
  });
</script>
@stack('scripts')
</body>
</html>
