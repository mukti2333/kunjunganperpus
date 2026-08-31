<!-- SIDEBAR -->

<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">

    <!-- SIDEBAR BRAND -->

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="{{ route('admin.dashboard') }}">

        <div class="sidebar-brand-icon">
            <i class="fas fa-book-open"></i>
        </div>

        <div class="sidebar-brand-text">
            Kunjungan<br>
            Perpustakaan
        </div>

    </a>


    <!-- GARIS PEMBATAS -->

    <hr class="sidebar-divider">


       <!-- ==================================================
         DASHBOARD
    ================================================== -->

    <li class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">

        <a class="nav-link"
           href="{{ route('admin.dashboard') }}">

            <i class="fas fa-home"></i>

            <span>Dashboard</span>

        </a>

    </li>


    <!-- ==================================================
         DATA KUNJUNGAN
    ================================================== -->

    <li class="nav-item {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}">

    <a class="nav-link"
       href="{{ route('admin.kunjungan.index') }}">

        <i class="fas fa-fw fa-book"></i>

        <span>Data Kunjungan</span>

    </a>

</li>


    <!-- ==================================================
         ARSIP KUNJUNGAN
    ================================================== -->

    <li class="nav-item {{ request()->is('admin/arsip*') ? 'active' : '' }}">

        <a class="nav-link"
           href="#">

            <i class="fas fa-table"></i>

            <span>Arsip Kunjungan</span>

        </a>

    </li>


    <!-- ==================================================
         UBAH PROFILE
    ================================================== -->

    <li class="nav-item {{ request()->is('admin/profile*') ? 'active' : '' }}">

        <a class="nav-link"
           href="#">

            <i class="fas fa-user"></i>

            <span>Ubah Profile</span>

        </a>

    </li>


    <!-- LOGOUT -->

    <li class="nav-item">

        <a class="nav-link"
           href="javascript:void(0)"
           onclick="confirmLogout()">

            <i class="fas fa-fw fa-sign-out-alt"></i>

            <span>Logout</span>

        </a>

    </li>


    <!-- FORM LOGOUT -->

    <form id="logout-form"
          action="{{ route('logout') }}"
          method="POST"
          class="d-none">

        @csrf

    </form>

</ul>


<!-- SWEETALERT LOGOUT -->

<script>

    function confirmLogout() {

        Swal.fire({

            title: 'Logout',

            text: 'Apakah anda yakin ingin keluar?',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#d9534f',

            cancelButtonColor: '#bdbdbd',

            confirmButtonText: 'Ya, Logout',

            cancelButtonText: 'Batal',

            reverseButtons: true

        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById('logout-form').submit();

            }

        });

    }

</script>


<!-- CSS SIDEBAR -->

<style>

    #accordionSidebar {

        background: #dfb4c8 !important;

        background-image: none !important;

        width: 260px !important;

        min-width: 260px !important;

        max-width: 260px !important;

        min-height: 100vh !important;

        margin: 0 !important;

        padding: 0 !important;

        flex-shrink: 0 !important;

    }


    #accordionSidebar .sidebar-brand {

        width: 100% !important;

        height: 140px !important;

        padding: 15px 10px !important;

        margin: 0 !important;

        background: #dfb4c8 !important;

        color: #000 !important;

        display: flex !important;

        align-items: center !important;

        justify-content: center !important;

        text-decoration: none !important;

        box-sizing: border-box !important;

    }


    #accordionSidebar .sidebar-brand-icon {

        color: #000 !important;

        font-size: 38px !important;

        width: 45px !important;

        min-width: 45px !important;

        margin-right: 10px !important;

        display: flex !important;

        align-items: center !important;

        justify-content: center !important;

    }


    #accordionSidebar .sidebar-brand-text {

        color: #000 !important;

        font-size: 19px !important;

        font-weight: 700 !important;

        line-height: 1.25 !important;

        text-align: center !important;

        margin: 0 !important;

        white-space: nowrap !important;

    }


    #accordionSidebar .sidebar-divider {

        width: 100% !important;

        height: 1px !important;

        margin: 0 !important;

        padding: 0 !important;

        border: 0 !important;

        border-top: 1px solid rgba(255, 255, 255, 0.9) !important;

        box-sizing: border-box !important;

    }


    #accordionSidebar .nav-item {

        width: 100% !important;

        margin: 3px 0 !important;

        padding: 0 !important;

    }


    #accordionSidebar .nav-link {

        width: 100% !important;

        height: 58px !important;

        margin: 0 !important;

        padding: 0 25px !important;

        display: flex !important;

        align-items: center !important;

        box-sizing: border-box !important;

        background-color: transparent !important;

        color: #000 !important;

        font-size: 16px !important;

        font-weight: 600 !important;

        text-decoration: none !important;

        border-radius: 0 !important;

        transition: background-color 0.2s ease !important;

    }


    #accordionSidebar .nav-link i {

        width: 32px !important;

        min-width: 32px !important;

        margin-right: 15px !important;

        color: #000 !important;

        font-size: 20px !important;

        text-align: center !important;

    }


    #accordionSidebar .nav-link span {

        color: #000 !important;

        font-size: 16px !important;

        font-weight: 600 !important;

        white-space: nowrap !important;

    }


    /* MENU AKTIF */

    #accordionSidebar .nav-item.active > .nav-link {

        background-color: #d18eae !important;

        color: #000 !important;

        border-radius: 0 !important;

    }


    #accordionSidebar .nav-item.active > .nav-link i,

    #accordionSidebar .nav-item.active > .nav-link span {

        color: #000 !important;

    }


    /* MENU TIDAK AKTIF */

    #accordionSidebar .nav-item:not(.active) > .nav-link {

        background-color: transparent !important;

    }


    /* HOVER */

    #accordionSidebar .nav-item:not(.active) > .nav-link:hover {

        background-color: #d18eae !important;

        color: #000 !important;

    }


    #accordionSidebar .nav-item:not(.active) > .nav-link:hover i,

    #accordionSidebar .nav-item:not(.active) > .nav-link:hover span {

        color: #000 !important;

    }


    #accordionSidebar .nav-link::before,

    #accordionSidebar .nav-link::after,

    #accordionSidebar .nav-item::before {

        display: none !important;

    }


    @media (max-width: 768px) {

        #accordionSidebar {

            width: 260px !important;

            min-width: 260px !important;

            max-width: 260px !important;

        }


        #accordionSidebar .sidebar-brand-text {

            font-size: 17px !important;

        }


        #accordionSidebar .sidebar-brand-icon {

            font-size: 34px !important;

        }

    }

</style>