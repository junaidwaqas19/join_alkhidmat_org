

<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('bootstrap/fontawesome/fontawesome-free-6.1.1-web/css/all.css') }}" />
    <link rel="stylesheet" href="{{asset('bootstrap/fontawesome/fontawesome-free-6.1.1-web/css/all.min.css') }}" />
<!--    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js" defer></script>-->
    <script src="{{ asset('js/js_library/jquery-3.5.1.js') }}"></script>
    <script src="{{ asset('js/js_library/ajax-jquery-3.5.1.js') }}"></script>


    {{-- <link rel="stylesheet" href="https://unpkg.com/flatpickr/dist/flatpickr.min.css"> --}}
    {{-- <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css"> --}}
    <link rel="stylesheet" href="https://unpkg.com/flatpickr/dist/flatpickr.min.css">
<body>


<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#regForm {
  background-color: #ffffff;

  font-family: Raleway;


}

h1 {
  text-align: center;
}

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */



.card-header{
    color:white;
    background-color:#0061af; /* For browsers that do not support gradients */
    background-image: linear-gradient(to right, green , #0061af);
}
/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #04AA6D;
}

    .img-cover{
  object-fit: cover;
  object-position: center;
}
@import url("https://fonts.googleapis.com/css2?family=Poppins:weight@100;200;300;400;500;600;700;800&display=swap");


       body{
        background-color:#eee;
        font-family: "Poppins", sans-serif;
        font-weight: 300;
       }

       .height{
        height: 20vh;
       }


       .search{
       position: relative;
       box-shadow: 0 0 40px rgba(51, 51, 51, .1);

       }

       .search input{

        height: 60px;
        text-indent: 25px;
        border: 2px solid #d6d4d4;


       }
</style>

<div class="container-fluid">


      <div class="row mt-2 p-1">
        <div class="row height d-flex justify-content-center align-items-center">

                 <div class="col-lg-10 col-md-10 col-sm-12">




                     <form action="{{route('volunteerSearch')}}" method="post">
                      @csrf()
                        <div class="form-group">
                            <div class="form-outline">
                            <input type="search" id="form1" class="form-control" placeholder="Search By Name" />
                            {{-- <label class="form-label" for="form1">Search</label> --}}
                            </div>
                            <button type="submit" class="btn btn-primary mt-2">
                            Search <i class="fas fa-search"></i>
                            </button>
                        </div>
                        {{-- <div class="search">
                          <i class="fa fa-search"></i>
                          <input type="text" name="search_name" class="form-control" placeholder="Search Volunteer By Name....">
                          <button class="btn btn-primary">Search</button>
                        </div> --}}

                      </div>
                      </form>
                 </div>

    </div>
    {{-- <div class="row p-2 m-2 rounded " style="width: 100% ;">
      <div  class="col-lg-12 col-md-8 col-sm-6 d-flex justify-content-between    text-center p-4">
          <h4> Registered Volunteer List</h4>

      </div>


   </div> --}}
    <div class="row mt-4  search-record p-2 shadow" >
      <div class="col-lg-9 col-md-8 col-sm-12  p-1">
        <h3 class="text-center"> Registered Volunteer List</h3>
        <div class="row mb-2" id="load-data">
           @include('frontend.common.volunteer_list')
        </div>
        <div id="remove-row" class="text-center">
          <button id="btn-more" class="btn-success text-white" data-id="{{$search_name}}" class="loadmore-btn">Load More</button>
        </div>


      </div>
      <div class="col-lg-3 col-md-4 col-sm-12 ">
          <!--<div class="row justify-content-center  g-2">-->
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1" >
                    <a  class="btn btn-primary "href="{{route('volunteer.registration') }}">If Not Register ?Register As Volunteer </a>
            </div> --}}
            <button type="button" class="btn btn-primary model-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Registered As Volunteer
           </button>
           @include('frontend.common.campgain_Image')
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1">
                  @include('frontend.common.campgain_Image')
            </div> --}}

          <!--</div>-->
       </div>
    </div>

</div>








<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Volunteer Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id='closeModal'></button>
      </div>

      <div class="modal-body">

                <form action="{{route('volunteer.registration') }}" method="POST" id="volunteer_detail" enctype="multipart/form-data">
                    @include('frontend.volunteerRegistr.index')



      </div>
      <div class="modal-footer">
        <div class="form-group">
            <button type="button" class="btn btn-secondary"  >Close</button>
            <button  class="btn btn-primary"  disabled id="volunteerSubmitReg" type="submit">Registration</button>
        </div>
    </form>

      </div>

    </div>
  </div>
</div>




<!--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>-->
<script src="{{ asset('bootstrap/js/bootstrap.js') }}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>


<!--Volunteer Js File Links -->
<script src="{{asset('/akfp_assets/frontendAjax/moresearchVolunteer.js') }}"></script>
<script src="{{asset('/js/ajax_load/volunteer_registration.js') }}"></script>
<script src="{{asset('/js/ajax_load/select_city_ajax.js') }}"></script>
<script src="{{asset('/js/ajax_load/ajax_downloads.js') }}"></script>
{{-- <script src="https://unpkg.com/flatpickr"></script> --}}
{{-- <script  src="https://cdn.jsdelivr.net/npm/flatpickr"></script> --}}
<script src="https://unpkg.com/flatpickr"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">

$(window).on('load',function(){

$('#professional_details').hide();

});




function terms_changed(termsCheckBox){
  //If the checkbox has been checked
  if(termsCheckBox.checked){
      //Set the disabled property to FALSE and enable the button.
      document.getElementById("volunteerSubmitReg").disabled = false;
  } else{
      //Otherwise, disable the submit button.
      document.getElementById("volunteerSubmitReg").disabled = true;
  }
}



$('body').on('click','.btn-model',function(){
  $('#professional_details').hide();

  flatpickr(".flatpickr");

//   $(document).ready(function() {
//   const flatpickr_time = $('#dob').flatpickr({
//     //static: position the calendar inside the wrapper and next to the input element*.
//     static: true
//   });
// });
});


$(document).ready(function(){
      $('#volunteer_type').on('change',function(e){
          var value = $(this).val();
          if(value == 'Job Holder'){
              $('#professional_details').show();
          }else{
              $('#professional_details').hide();
          }
      });
});

function mainThamUrl(input){
        if(input.files && input.files[0]){
            var reader = new FileReader();
            reader.onload = function(e){

                $('#mainThmb').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }






</script>



<script type="text/javascript">
        var canvas = document.getElementById("canvas");
        var ctx = canvas.getContext("2d");
        var img1 = loadImage('https://demo2s.com/javascript/css.png', main);
        var img2 = loadImage('https://demo2s.com/javascript/html.png', main);
        var imagesLoaded = 0;
        function main() {
            imagesLoaded += 1;/*  w  w  w . d   e  m  o   2s    .c   o m  */
            if(imagesLoaded == 2) {
                // composite now
                ctx.drawImage(img1, 0, 0);
                ctx.globalAlpha = 0.5;
                ctx.drawImage(img2, 0, 0);
            }
        }
        function loadImage(src, onload) {
            // http://www.thefutureoftheweb.com/blog/image-onload-isnt-being-called
            var img = new Image();
            img.onload = onload;
            img.src = src;
            return img;
        }


</script>


</body>
</html>
