

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
   <!-- Custom fonts for this template-->
   <link type="text/css" href="{{ asset('/public/backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
   <link type="text/css"
       href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
       rel="stylesheet">

   <!-- Custom styles for this template-->
   <link type="text/css" href="{{asset('/public/backend/asset/css/sb-admin-2.min.css')}}" rel="stylesheet">
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

	<title>Document</title>
</head>

<body class="bg-gradient-primary">
<!-- create a new account -->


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
                                <h4 class="">Reset New Password</h4>

                                <form method="POST" action="{{ route('New.password') }}">
                                    @csrf



                                      <div class="form-group">
                                       
                                        <label class="info-title" for="exampleInputEmail">ENew.passwordmail Address <span>*</span></label>
                                         <input type="hidden" name="email" value="{{$admin->email }}">
                                        <input type="email" name="email" class="form-control unicase-form-control text-input" disabled id="email" value="{{ $admin->email }}" >
                                      </div>

                                    <div class="form-group">
                                        <label class="info-title" for="exampleInputPassword">Password <span>*</span></label>
                                        <input type="password" name="password" class="form-control unicase-form-control text-input" id="password"  >
                                    </div>
                                     <div class="form-group ">
                                        <label class="info-title" for="exampleInputPassword">Confirm Password <span>*</span></label>
                                        <input type="password" class="form-control unicase-form-control text-input" id="confrim_password" onkeyup="validate_password()">
                                        <span id="wrong_pass_alert"></span>
                                    </div>

                                      <button type="submit" id="create" disabled class="btn-upper btn btn-primary checkout-page-button my-4" onclick="wrong_pass_alert()">Reset Password</button>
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
  <script src="{{ asset('/public/backend/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('/public/backend/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

  <!-- Core plugin JavaScript-->
  <script src="{{ asset('/public/backend/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

  <!-- Custom scripts for all pages-->
  <script src="{{ asset('/public/backend/asset/js/sb-admin-2.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
    function validate_password() {

        var pass = document.getElementById('password').value;
        var confirm_pass = document.getElementById('confrim_password').value;
        if (pass != confirm_pass) {
                  document.getElementById('wrong_pass_alert').style.color = 'red';
                  document.getElementById('wrong_pass_alert').innerHTML= '☒ Use same password';
                document.getElementById('create').disabled = true;
                document.getElementById('create').style.opacity = (0.4);
        } else {
            document.getElementById('wrong_pass_alert').style.color = 'green';
            document.getElementById('wrong_pass_alert').innerHTML =
                '🗹 Password Matched';
            document.getElementById('create').disabled = false;
            document.getElementById('create').style.opacity = (1);
        }
    }

    function wrong_pass_alert() {
        if (document.getElementById('pass').value != "" &&
            document.getElementById('confirm_pass').value != "") {
            toastr.success("Your response is submitted");
        } else {
            toastr.error("Please fill all the fields");
        }
    }
</script>

</body>
</html>
