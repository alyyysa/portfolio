<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
    <div class="container">
        <a class="navbar-brand me-4" href="{{ route('home') }}">Portofolio Saya</a>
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
                    <a class="nav-link text-dark" href="{{ route('projects.index') }}">Project</a>
                </li>
            </ul>
        </div>
    </div>
</nav>