<style>

    #accordionSidebar {
        background: #dfb4c8 !important;
        background-image: none !important;

        width: 260px !important;
        min-width: 260px !important;
        max-width: 260px !important;

        min-height: 100vh;
    }


    /* ==============================
       LOGO
    ============================== */

    #accordionSidebar .sidebar-brand {
        background: #dfb4c8 !important;
        color: #000 !important;

        height: 140px;

        padding: 15px;

        display: flex;
        align-items: center;
        justify-content: center;
    }


    #accordionSidebar .sidebar-brand-icon {
        color: #000 !important;

        font-size: 40px;

        margin-right: 8px;
    }


    #accordionSidebar .sidebar-brand-text {
        color: #000 !important;

        font-size: 19px;

        font-weight: bold;

        line-height: 1.2;

        text-align: center;
    }


    /* ==============================
       GARIS PEMBATAS
    ============================== */

    #accordionSidebar .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.8);

        margin: 0 20px;
    }


    /* ==============================
       MENU
    ============================== */

    #accordionSidebar .nav-item {
        margin: 2px 0;
    }


    #accordionSidebar .nav-link {
        color: #000 !important;

        font-size: 16px;

        font-weight: 600;

        height: 58px;

        display: flex;

        align-items: center;

        padding: 0 25px;

        transition: 0.2s;
    }


    /* ==============================
       ICON
    ============================== */

    #accordionSidebar .nav-link i {
        color: #000 !important;

        width: 32px;

        min-width: 32px;

        margin-right: 15px;

        font-size: 20px;

        text-align: center;
    }


    /* ==============================
       DASHBOARD AKTIF
    ============================== */

    #accordionSidebar .nav-item.active .nav-link {
        background: #d18eae !important;

        color: #000 !important;
    }


    #accordionSidebar .nav-item.active .nav-link i {
        color: #000 !important;
    }


    /* ==============================
       HOVER
    ============================== */

    #accordionSidebar .nav-link:hover {
        background: #d18eae !important;

        color: #000 !important;
    }


    /* ==============================
       LOGOUT
    ============================== */

    #accordionSidebar .logout-button {
        width: 100%;

        border: none;

        background: transparent;

        text-align: left;

        cursor: pointer;
    }


    #accordionSidebar .logout-button:hover {
        background: #d18eae !important;
    }

</style>


<!-- ==============================
     SIDEBAR
============================== -->

<ul class="navbar-nav sidebar sidebar-light accordion"
    id="accordionSidebar">


    <!-- LOGO -->

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="{{ route('admin.dashboard') }}">

        <div class="sidebar-brand-icon">

            <i class="fas fa-book-open"></i>

        </div>


        <div class="sidebar-brand-text mx-2">

            KUNJUNGAN<br>
            PERPUSTAKAAN

        </div>

    </a>


    <!-- GARIS -->

    <hr class="sidebar-divider my-0">


    <!-- DASHBOARD -->

    <li class="nav-item active">

        <a class="nav-link"
           href="{{ route('admin.dashboard') }}">

            <i class="fas fa-home"></i>

            <span>
                Dashboard
            </span>

        </a>

    </li>


    <!-- DATA KUNJUNGAN -->

    <li class="nav-item">

        <a class="nav-link"
           href="#">

            <i class="fas fa-chart-line"></i>

            <span>
                Data Kunjungan
            </span>

        </a>

    </li>


    <!-- ARSIP KUNJUNGAN -->

    <li class="nav-item">

        <a class="nav-link"
           href="#">

            <i class="fas fa-table"></i>

            <span>
                Arsip Kunjungan
            </span>

        </a>

    </li>


    <!-- UBAH PROFILE -->

    <li class="nav-item">

        <a class="nav-link"
           href="#">

            <i class="fas fa-user"></i>

            <span>
                Ubah Profile
            </span>

        </a>

    </li>


    <!-- LOGOUT -->

    <li class="nav-item">

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button type="submit"
                    class="nav-link logout-button">

                <i class="fas fa-sign-out-alt"></i>

                <span>
                    Logout
                </span>

            </button>

        </form>

    </li>


</ul>