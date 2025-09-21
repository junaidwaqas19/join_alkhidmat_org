<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <!--<link rel="icon" href="{{asset('backend/images/favicon.ico')}}">-->

    <link rel="shortcut icon" type="image/x-icon" href="https://alkhidmat.org/assets/img/favicon.png">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


  <title> Admin - Dashboard</title>
   <!-- Custom fonts for this template-->
   <link href="{{ asset('backend/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
   <link
       href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
       rel="stylesheet">

   <!-- Custom styles for this template-->
   <link href="{{ asset('backend/asset/css/sb-admin-2.min.css') }}" rel="stylesheet">

  <link rel="shortcut icon" href="{{ asset('adminAsset/images/favicon.png') }}" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
  @stack('style')

  </head>

 <body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('admin.body.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('admin.body.header')
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                @yield('admin')
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
             @include('admin.body.footer')
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>







    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('backend/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
<script src="{{ asset('backend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
 <script src="{{ asset('backend/asset/js/sb-admin-2.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

<script type="text/javascript">
     @if (Session::has('message'))
       var type ="{{ Session::get('alert-type','info') }}";
     switch(type){
       case 'info':
           // for info - blue box
         toastr.info("{{ Session::get('message') }}");
         break;
         // for success - green box
       case 'success':
         toastr.success("{{ Session::get('message') }}");
         break;
         // for errors - red box
       case 'error':
         toastr.error("{{ Session::get('message') }}");
         break;
         // for warning - orange box
       case 'warning':
         toastr.warning("{{ Session::get('message') }}");
         break;
     }


   @endif
</script>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="text/javascript">
     $(function(){
        $(document).on('click','#delete',function(){
            e.preventDefault();
              var link  = $(this).attr("href");
              Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href=link;
                  Swal.fire(
                    'Registered!',
                    'You are Registered Successfuly! for your Approval Please Check your emails.',
                    'success'
                  )
                }
      });
  });
});

</script>

@stack('js')





  </body>
</html>
