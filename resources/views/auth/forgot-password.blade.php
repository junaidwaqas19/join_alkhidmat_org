<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Alkhidmat Volunteer Dashboard</title>

    <!-- Custom fonts for this template-->
    <link type="text/css" href="{{ asset('backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link type="text/css"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link type="text/css" href="{{asset('backend/asset/css/sb-admin-2.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body class="bg-gradient-primary">

     <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">


                            <div class="col-lg-6">
                                <div class="p-5">
                                    <h4 class="">Forget Your Password? No Problem</h4>

                                            <form method="POST" action="{{route('verfiy.email') }}">
                                                @csrf
                                                <div class="form-group mb-2">
                                                    <label class="info-title" for="exampleInputEmail1">Email Address <span>*</span></label>
                                                    <input type="email" name="email" class="form-control unicase-form-control text-input " id="email" >
                                                </div>
                                                <button type="submit" class="btn-upper btn btn-primary checkout-page-button">Email Password Reset Link</button>
                                            </form>

                                </div>
                            </div>
                            <div class="col-lg-6 " style="background-image: url(https://scontent.flhe5-1.fna.fbcdn.net/v/t39.30808-6/293592184_3175822402682617_5950617531165821435_n.jpg?_nc_cat=102&amp;ccb=1-7&amp;_nc_sid=8bfeb9&amp;_nc_ohc=7WhAEpioaJkAX9KoEl-&amp;_nc_ht=scontent.flhe5-1.fna&amp;oh=00_AfAiT6f32oouOzTz46LKuOOUFaG1t4Uh9NJKK1fFwGU7gA&amp;oe=636D5090);background-position: center;background-repeat: no-repeat;background-size: cover;" >

                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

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
</body>

</html>











