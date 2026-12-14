<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <title>Multitel | SAD</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description">
        <meta content="Coderthemes" name="author">
        <!-- App favicon -->
        <link rel="shortcut icon" href="{{ asset ('assets/images/multitell.JPG') }}">

        <!-- App css -->
        <link href=" {{ asset ('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
        <link href="{{ asset ('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="light-style">
        <link href="{{ asset ('assets/css/app-dark.min.css') }}" rel="stylesheet" type="text/css" id="dark-style">
        


    </head>

    <body class="loading" data-layout-config='{"leftSideBarTheme":"dark","layoutBoxed":false, "leftSidebarCondensed":false, "leftSidebarScrollable":false,"darkMode":false, "showRightSidebarOnStart": true}'>
        <!-- Begin page -->
        <div class="wrapper">
            <!-- ========== Left Sidebar Start ========== -->
            @include('tecnico.layouts.partials.menu')
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
                <div class="content">
                    <!-- Topbar Start -->
                    @include('tecnico.layouts.partials.header')
                    <!-- end Topbar -->

                    <!-- Start Content-->
                    @include('tecnico.layouts.partials.content')
                     <!-- container -->

                </div> <!-- content -->

                <!-- Footer Start -->
                
                @include('tecnico.layouts.partials.footer')
                <!-- end Footer -->

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->


       
        <!-- bundle -->
        <script src="{{ asset ('assets/js/vendor.min.js') }}"></script>
        <script src="{{ asset ('assets/js/app.min.js') }}"></script>

        <!-- third party js -->
        <script src="{{ asset ('assets/js/vendor/Chart.bundle.min.js') }}"></script>
        <!-- third party js ends -->

        <!-- demo app -->
        <script src="{{ asset ('assets/js/pages/demo.dashboard-projects.js') }}"></script>
        
        <!-- end demo js-->
        
         <!-- third party js -->
         
         <script  src="{{ asset ('assets/js/vendor/jquery.dataTables.min.js') }}"></script>
         <script  src="{{ asset ('assets/js/vendor/dataTables.bootstrap5.js') }}"></script>
         <script  src="{{ asset ('assets/js/vendor/dataTables.responsive.min.js') }}"></script>
         <script src="{{ asset ('assets/js/vendor/responsive.bootstrap5.min.js') }}"></script>
 
         <!-- third party js ends -->
         <script src="{{ asset ('assets/js/pages/demo.products.js') }}"></script>
         <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
       
          <!-- third party js -->

 
        <script src="{{asset ('assets/js/vendor/dataTables.buttons.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/buttons.bootstrap5.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/buttons.html5.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/buttons.flash.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/buttons.print.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/dataTables.keyTable.min.js')}}"></script>
        <script src="{{asset('assets/js/vendor/dataTables.select.min.js')}}"></script>
        <!-- third party js ends -->
         

    </body>
</html>

