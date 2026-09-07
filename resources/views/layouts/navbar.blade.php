<nav class="navbar navbar-expand-lg localskill-navbar">
    <div class="container">

        <a href="{{ url('/') }}" class="navbar-brand localskill-logo">
            <span class="logo-mark">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </span>
            <span>LocalSkill</span>
        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#localskillNavbar"
                aria-controls="localskillNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="localskillNavbar">

            @guest
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#layanan') }}">
                            Layanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#cara-kerja') }}">
                            Cara Kerja
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#tentang') }}">
                            Tentang
                        </a>
                    </li>
                </ul>
            @endguest

            @auth
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                    @if (Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown"
                               aria-expanded="false">
                                Manajemen
                            </a>

                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/users') }}">
                                        <i class="bi bi-people me-2"></i>
                                        Pengguna
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/categories') }}">
                                        <i class="bi bi-grid me-2"></i>
                                        Kategori
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/skills') }}">
                                        <i class="bi bi-lightning me-2"></i>
                                        Skill
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/providers') }}">
                                        <i class="bi bi-patch-check me-2"></i>
                                        Verifikasi Provider
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/services') }}">
                                        <i class="bi bi-box-seam me-2"></i>
                                        Layanan
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item" href="{{ url('/admin/service-requests') }}">
                                        <i class="bi bi-file-earmark-text me-2"></i>
                                        Service Request
                                    </a>
                                </li>
                            </ul>
                        </li>

                    @elseif (Auth::user()->role === 'provider')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/provider/dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('provider.profile.edit') }}">
                                Profil
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/provider/skills') }}">
                                Skill
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/provider/services') }}">
                                Layanan
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/provider/service-requests') }}">
                                Request
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('chat.index') }}">
                                Chat
                            </a>
                        </li>

                   @elseif (Auth::user()->role === 'customer')

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.dashboard') }}">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('customer.services.index') }}">
                            Layanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('customer.service-requests.index') }}"
                        class="nav-link">
                            Request Saya
                        </a>
                    </li>

                    <li class="nav-item">
                      <a href="{{ route('chat.index') }}" class="nav-link">
                            Chat
                        </a>
                    </li>

                @endif

                </ul>
            @endauth

            <div class="d-flex align-items-center gap-3">

                @auth
                    <span class="localskill-user">
                        <i class="bi bi-person-circle"></i>
                        {{ Auth::user()->nama }}
                    </span>

                    <form action="{{ url('/logout') }}" method="POST" class="m-0">
                        @csrf

                        <button type="submit" class="localskill-logout">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ url('/login') }}" class="localskill-login">
                        Masuk
                    </a>

                    <a href="{{ url('/register') }}" class="btn localskill-btn-primary">
                        Daftar
                    </a>
                @endauth

            </div>

        </div>
    </div>
</nav>