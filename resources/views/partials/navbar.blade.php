<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand me-4 fw-bold text-primary" href="{{ route('home') }}">Portofolio Saya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('education') }}">Education</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('experience') }}">Experience</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('portfolio.projects') }}">Portofolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @auth
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('projects.index') }}">Kelola Project</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark me-3" href="{{ route('project.dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item me-3">
                     <span class="navbar-text text-muted">Halo, {{ Auth::user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                    </form>
                </li>
                @endauth
                
                @guest
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('login') }}">Login</a>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
