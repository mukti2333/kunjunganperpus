<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle -->
    <button id="sidebarToggleTop"
            class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Judul Sistem -->
    <div class="d-none d-sm-inline-block mr-auto">
        <span class="font-weight-bold text-gray-800">
            Kunjungan Perpustakaan
        </span>
    </div>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- User Information -->
        <li class="nav-item dropdown no-arrow">

            <a class="nav-link dropdown-toggle"
               href="#"
               id="userDropdown"
               role="button"
               data-toggle="dropdown"
               aria-haspopup="true"
               aria-expanded="false">

                <!-- Nama User -->
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                    {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                </span>

                <!-- Foto Profile -->
                @if(Auth::check() && Auth::user()->profile_photo)

                    <img
                        class="img-profile rounded-circle"
                        src="{{ asset(Auth::user()->profile_photo) }}"
                        alt="Profile">

                @else

                    <img
                        class="img-profile rounded-circle"
                        src="{{ asset('img/undraw_profile.svg') }}"
                        alt="Profile">

                @endif

            </a>

            <!-- Dropdown User -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                 aria-labelledby="userDropdown">

                <!-- Ubah Profile -->
                <a class="dropdown-item" href="#">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Ubah Profile
                </a>

                <div class="dropdown-divider"></div>

                <!-- Logout -->
                <a class="dropdown-item"
                   href="#"
                   onclick="event.preventDefault(); document.getElementById('form-logout').submit();">

                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Logout
                </a>

                <!-- Logout Form -->
                <form id="form-logout"
                      action="{{ route('logout') }}"
                      method="POST"
                      class="d-none">

                    @csrf

                </form>

            </div>

        </li>

    </ul>

</nav>