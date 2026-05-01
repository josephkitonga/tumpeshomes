<header class="tumphes-header">
  <div class="container flex items-center justify-between w-full">
    <!-- Logo -->
    <div class="flex items-center gap-8">
      <a href="{{ route('home') }}" class="logo-text">
        tumpes
      </a>
      <a href="{{ route('stays') }}" class="hidden md:inline header-link">Browse stays</a>
    </div>

    <!-- Right Menu -->
    <div class="flex items-center gap-6">
      <div class="hidden lg:flex items-center gap-4">
        <a href="{{ route('admin.login') }}" class="header-link">Host / Admin</a>
      </div>
      <div class="flex gap-3 items-center">
        @auth
          <a href="{{ route('reservations.index') }}" class="header-link">My reservations</a>
          <form method="post" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="header-btn border-0 bg-white cursor-pointer">Log out</button>
          </form>
        @else
          <a href="{{ route('register') }}" class="header-btn">Register</a>
          <a href="{{ route('login') }}" class="header-btn">Sign in</a>
        @endauth
      </div>
    </div>
  </div>
</header>