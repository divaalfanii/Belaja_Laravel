<nav class="navbar navbar-expand-lg navbar-dark bg-gradient shadow-sm">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <img src="https://via.placeholder.com/36" alt="logo" class="rounded-circle me-2" />
      <span class="fw-bold">BelajarLaravel</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
      aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">Kursus</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ request()->routeIs('resources.*') ? 'active' : '' }}" href="#" id="resourcesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Resource
          </a>
          <ul class="dropdown-menu" aria-labelledby="resourcesDropdown">
            <li><a class="dropdown-item" href="{{ route('resources.blog') }}">Blog</a></li>
            <li><a class="dropdown-item" href="{{ route('resources.docs') }}">Dokumentasi</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('resources.tools') }}">Tools</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pricing</a>
        </li>
      </ul>

      <form class="d-flex me-3" role="search" action="{{ route('search') }}" method="GET">
        <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Cari..." aria-label="Search">
        <button class="btn btn-sm btn-outline-light" type="submit">Cari</button>
      </form>

      <div class="nav-item dropdown">
        <a class="d-flex align-items-center text-decoration-none dropdown-toggle text-white" href="#" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="https://via.placeholder.com/36" alt="avatar" class="rounded-circle me-2" />
          <small>Halo, User</small>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
          <li><a class="dropdown-item" href="#">Profil</a></li>
          <li><a class="dropdown-item" href="#">Pengaturan</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="#">Logout</a></li>
        </ul>
        <p>{{$deskripsi}}</p>
      </div>
    </div>
  </div>

  <style>
    .bg-gradient {
      background: linear-gradient(90deg, #4f46e5 0%, #06b6d4 100%);
    }
    .navbar-nav .nav-link.active {
      font-weight: 600;
      color: #fff !important;
      position: relative;
    }
    .navbar-nav .nav-link.active::after {
      content: "";
      height: 3px;
      width: 40%;
      background: rgba(255,255,255,0.9);
      position: absolute;
      bottom: -8px;
      left: 10%;
      border-radius: 2px;
    }
    @media (max-width: 576px) {
      .navbar-brand span { font-size: 14px; }
    }
  </style>
</nav>