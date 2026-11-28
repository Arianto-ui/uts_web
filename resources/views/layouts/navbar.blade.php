<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="{{ route('biodata.index') }}">UTS Pem Web</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('biodata.index') ? 'active' : '' }}" href="{{ route('biodata.index') }}">Home</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#">(Masukkan Nama)</a></li>
                <li class="nav-item"><a class="nav-link disabled" aria-disabled="true">(Masukkan NIM)</a></li>
            </ul>
        </div>
    </div>
</nav>
