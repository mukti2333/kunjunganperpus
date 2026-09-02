<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="">

    <meta name="author" content="">


    <title>
        @yield('title')
    </title>


    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}"
          rel="stylesheet"
          type="text/css">


    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,400,600,700,800,900"
          rel="stylesheet">


    <link href="{{ asset('css/sb-admin-2.min.css') }}"
          rel="stylesheet">


    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.26.5/sweetalert2.all.min.js"></script>


    @stack('styles')

</head>


<body id="page-top">

    <div id="wrapper">


        @include('layouts.inc.sidebar')


        <div id="content-wrapper"
             class="d-flex flex-column">


            <div id="content">


                @include('layouts.inc.navbar')


                <div class="container-fluid">

                    @yield('content')

                </div>


            </div>


            @include('layouts.inc.footer')


        </div>

    </div>


    <a class="scroll-to-top rounded"
       href="#page-top">

        <i class="fas fa-angle-up"></i>

    </a>


    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>


    @stack('scripts')

</body>

</html>