<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Login</title>

    <!-- Custom fonts for this template-->
    <link type="text/css" href="{{ asset('public/backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link type="text/css"
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link type="text/css" href="{{asset('public/backend/asset/css/sb-admin-2.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
</head>

<body class="bg-gradient-primary">

      <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-6 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">


                            <div class="col-lg-6">
                                <div class="p-5">
                                    <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
                                    <form class="user"  method="POST" action="{{ isset($guard) ? url($guard.'/login') : route('login') }}">
                                        @csrf
                                        <div class="form-group">

                                            <input type="email" class="form-control form-control-user"
                                                id="email" name="email" aria-describedby="emailHelp"
                                                placeholder="Enter Email Address...">
                                                             @error   ('email')
                                                                <span class="alert-danger" role="alert">
                                                                    <strong>{{$message }}</strong>
                                                                </span>
                                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" class="form-control form-control-user"
                                                id="password" placeholder="Password">
                                                @error   ('password')
                                                                <span class="alert-danger" role="alert">
                                                                    <strong>{{$message }}</strong>
                                                                </span>
                                                @enderror

                                        </div>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="customCheck">
                                                <label class="custom-control-label" for="customCheck">Remember
                                                    Me</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-info btn-rounded mt-10">SIGN IN</button>
                                        </div>


                                        <hr>

                                    </form>
                                    <hr>
                                    <div class="text-center">
                                        <a  href="{{ route('password.request') }}"class="small" >Forgot Password?</a>
                                    </div>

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
    <script src="{{ asset('public/backend/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('public/backend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('public/backend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('public/backend/asset/js/sb-admin-2.min.js') }}"></script>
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











