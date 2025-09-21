@php

    $total_volunteer = App\Models\User::where('Status','Approved')->count('id');
@endphp

@extends('frontend.main')

@push('style')



   <link rel="stylesheet" type="text/javascript" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

   {{-- <link rel="stylesheet" href="https://unpkg.com/dropzone/dist/dropzone.css" />
		<link href="https://unpkg.com/cropperjs/dist/cropper.css" rel="stylesheet"/>
		<script src="https://unpkg.com/dropzone"></script>
		<script src="https://unpkg.com/cropperjs"></script> --}}
{{-- <script src="https://unpkg.com/cropper@4.1.0/dist/cropper.js"></script> --}}

   {{-- <script src="{{ asset('js/image_crop/cropper.min.js') }}"></script>
   <script src="{{ asset('js/image_crop/cropper_app.js') }}"></script> --}}


<style>
* {
  box-sizing: border-box;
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

.input-group-append {
  cursor: pointer;
}

.custom-header{
    color:white;
    background-color:#0061af !important; /* For browsers that do not support gradients */
    background-image: linear-gradient(to right, green , #0061af) !important;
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
        font-family: "Poppins", sans-serif ;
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

        height: 40px !important;
        text-indent: 25px !important;
        border: 2px solid #d6d4d4 !important;



  }

#image-user {
        display: block;
        max-width: 100%;
    }
.preview {
        text-align: center;
        position: absolute;
        position: inherit;
        overflow: hidden;
        width: 400px;
        height: 400px;
        margin: 10px;
        border: 1px solid red;

    }
.output{
        position: relative;
     }
.frame{
        background-image: url('{{ isset($camp_images)?asset($camp_images->campagin_Image_frame):'' }}');
        position: absolute;
        text-align: center;
        overflow: hidden;
        width: 400px;
        height: 400px;
        margin: 10px;
        z-index: 1;

    }
    .modal-xl{
       max-width: 1000px !important;
}
.image_area {
		  position: relative;
}
.overlay {
		  position: absolute;
		  bottom: 0px;
		  left: 0;
		  right: 0;
		  background-color: rgba(0, 0, 0, 0.5);
		  overflow: hidden;
		  height: 0;
		  transition: .5s ease;
		  width: 100%;

		}
        .image_area:hover .overlay {
		  height: 32%;
		  cursor: pointer;
		}
  @media only screen and (max-width: 768px) {
  .volunteer_data {
    order: 2;
  }
  .image_data {
    order: 1;
    margin: 4px 4px 4px 4px;
  }
}

</style>
@endpush


@section('volunteer')
    {{-- <div class="row height d-flex justify-content-center align-items-center mt-5">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <form action="{{route('volunteerSearch')}}" method="post" class="search">
                @csrf()
                <div class="form-group">
                    <div class="form-outline" style="width: 90%;">
                    <input  type="search" name="search_name"id="search_name" class="form-control " placeholder="Search By Name" style="float:left;"/>
                    {{-- <label class="form-label" for="form1">Search</label> --}}
                     {{--   </div>
                    <button type="submit" class="btn btn-primary ml-2">
                    Search <i class="fas fa-search w-60"></i>
                    </button>

                </div>
            </form>
   </div> --}}
        {{-- <div class="col-lg-12 text-center" id="volunteer_list">

        </div>
    </div>--}}

    <div class="row mt-4  search-record p-2 " >

      <div class="col-lg-8 col-md-8 col-sm-12  p-1 volunteer_data">
        <div class="row pb-3 bg-white">
            {{-- NEW CARD DESIGN START--}}
            <div class="col-lg-12">
                <h4 class="mt-1">Our Feature Volunteer Management</h4>
            </div>
            @foreach ($vmt as $v)
            <div class="col-lg-4 col-md-4 col-sm-12 " id="feature_volunteer">
               <div class="card mt-2 border-0">
                <div class="card-body d-flex justify-content-around m-0 p-0">
                    <div class="text-left overflow-hidden">
                        <img src="{{asset($v->profile_photo_path)}}"  alt="Volunteer Photo" style="width: 100%; height:auto; border-radius: 5px 5px 0 0;">
                        {{-- <img src="{{asset($v->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;"> --}}
                    </div>
                </div>
                <div class="card-footer text-white" style="background-color:#003c73;">
                    <div class="text-left ml-2">
                        <h6 class="card-title text-center">{{ $v->name }}</h6>
                    </div>

                    <div class="text-center mb-2">
                        <span class=" card-text badge rounded-pill bg-warning text-dark text-left ml-2">
                                {{$v->desgination }}
                        </span>
                    </div>
                    {{-- <div class="d-flex justify-content-between"> --}}
                    <div class="text-center">
                        {{-- <a href="{{$v->facebook_link  }}"   target="_blank" class="btn btn-primary btn-circle btn-sm m-1"><i class="fab fa-facebook-f "></i></a> --}}
                        <a href="{{$v->twiiter_link}}" target="_blank" class=" btn btn-primary btn-circle btn-sm  btn-twitter m-1"> <i class="fab fa-twitter"></i></a>
                        {{-- <a href="{{$v->instagram_link}}" target="_blank" class="btn btn-circle btn-sm btn-instagram m-1" style="background:#bc2a8d; text-color:white"> <i class="fab fa-instagram    "></i></a>
                        <a href="{{$v->linkdein_link}}" target="_blank" class="btn btn-primary btn-circle btn-sm btn-linkdein m-1"> <i class="fab fa-linkedin"></i> </a></td> --}}
                    </div>
                </div>
               </div>
            </div>
            @endforeach
        </div>

        <hr>







      </div>
      <div class="col-lg-3 col-md-4 col-sm-12 image_data align-item-center " >
          <!--<div class="row justify-content-center  g-2">-->
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1" >
                    <a  class="btn btn-primary "href="{{route('volunteer.registration') }}">If Not Register ?Register As Volunteer </a>
            </div> --}}
            <button type="button" class="btn btn-primary model-btn shadow-lg w-100" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Registation As Volunteer
           </button>
            @include('frontend.common.campgain_image')
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1">
                  @include('frontend.common.campgain_Image')
            </div> --}}

          <!--</div>-->
       </div>
    </div>
<section class="p-3"id="volunteer_list" style="width: 100% ">
    <div class=" text-white  row " style="background-color: #0061af" id="search_volunteer">
        <div class="col-lg-3 col-md-3 col-sm-12 p-5">
            <h4> Our Volunteers</h4>
        </div>
        <div class="col-lg-5 col-md-5 col-sm-12 p-5">
            <h5 class="font-weight-bold text-left">{{ $total_volunteer }}</h5>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12  p-5">
            <form>
                <div class="form-group">
                    <input  type="search" name="search_name"id="search_name" class="form-control " placeholder="Search By Name"/>
                    {{-- <label class="form-label" for="form1">Search</label> --}}
                </div>
            </form>
        </div>
        <div class="col-lg-12 d-flex justify-content-between mt-3">


        </div>
    </div>


        @include('frontend.common.volunteer_list')

</section>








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

{{-- <div class="modal fade" id="ci-image-modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">How to crop image before upload image in laravel 9 - Techsolutionstuff</h5>
                <button type="button" class="close" data-dismiss-bs="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body mb-4 mt-4">
                <div class="img-container">
                    <div class="row d-flex justify-content-space">


                        <div class="col-md-6 col-sm-6 output " >
                            <div class="frame"></div>


                              <div class="preview" ></div>

                        </div>
                        <div class="col-md-6 col-sm-6 relative ">
                            <img id="image-user" src="https://avatars0.githubusercontent.com/u/3456749">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"  data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="crop">Crop</button>
            </div>
        </div>
    </div>
</div> --}}
@endsection

@push('scripts')


<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


<script type="text/javascript">









$(window).on('load',function(){

  $('#professional_details').hide();
//   $('#vcheckboxes').select2({
//         dropdownParent: $('#exampleModal,#regForm')
//     });

});

$(document).ready(function(){
   jQuery('#ex-search').picker({search : true});
});
// registered button enabled or disabled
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


// model close and open

$('body').on('click','.btn-model',function(){
    $('#professional_details').hide();
    $('.calendar').hide();
    $('#exampleModal').modal('show');
    // jQuery('#mySelect2').select2({
    //     dropdownParent: $('#exampleModal'),
    // });
});

// search record query
$(document).ready(function(){
  var timeDelay=1500;
  var search_div = ".search-record";
    $(document).on('click','#btn-more',function(){
        var value = $(this).data('id');
        let timer;
        console.log(value);
        $("#btn-more").html("Loading....");

        $.ajax({
            url : '{{route("loadmoredata")}}',
            method : "get",
            data : {value:value},
            dataType : "text",
            success : function (data)
            {
                    console.log(data);
                if(data != '')
                {
                $('#remove-row').remove();
                clearTimeout(timer);
                    timer=  setTimeout(function(){

                        $('#load-data').append(data);

                            },timeDelay);




                }
            else
                {

                        $('#remove-row').hide();
                        Swal.fire(
                                            'Alert!',
                                            'All Result Show No More Found.',
                                            'error'
                                          )



                }
        }
        });
    });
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
</script>



{{-- <script>
    let camp_images = {campagin_Image_frame: '{{$camp_images->campagin_Image_frame}}'};
    console.log(camp_images);
</script> --}}


<script type="text/javascript">
// city
    // var j = jQuery.noConflict();
    $(document).ready(function(){
    $('#sub-subcategory,select[name="province_name"]').on('change', function() {
            var province = $(this).val();
            console.log(province);

            if(province) {
                $.ajax({url: "{{url('/citi_list')}}/"+province,
                    type: "GET",
                    dataType: "JSON",
                    success:function(data) {
                        console.log(data.citis_list);

                        $('select[name="city_name"]').empty();
                        $('select[name="city_name"]').append('<option value="">Select City Name</option>')
                        $.each(data.citis_list, function(key, value) {
                                console.log(value.id);

                            $('select[name="city_name"]').append('<option name="city_name[]" value="'+ value['id'] +'">'+ value['city_name'] +'</option>');
                        });


                    }
                });
            }else{
                $('select[name="city_name]').empty();
            }
    });

    });




</script>

<script type="text/javascript">

// user submit
$(document).ready(function(e){
      $('#volunteer_detail').on('submit', function(e){


                e.preventDefault();
                var form = this;
                console.log(form);
                $('.modal-error-text').empty();
                $.ajax({
                    url:$(form).attr('action'),
                    method:$(form).attr('method'),
                    data:new FormData(form),
                    processData:false,
                    dataType:'JSON',
                    contentType:false,
                    beforeSend:function(){
                        $(form).find('span .modal-error-text').text('');
                    },
                    success:function(data){
                       console.log(data);
                        if(data.code == 0){
                            $.each(data.error, function(prefix,val){
                                $(form).find('span.'+prefix+'_error').text(val[0]);
                            });
                        }else{


                            //$('.alert-success').append('<strong><li>''</li></strong>');

                                        $(form)[0].reset();
                                        $('#closeModal').click();
                                        Swal.fire(
                                            'Registered Successfully!',
                                            'Thank you for registration for further updates please check your email.',
                                            'success'
                                          )
                        }
                    }
          });
  });
});

</script>
<script>

    // Select the input file and the hidden button

    // Select the input file and the hidden button
    var inputFile = document.getElementById("upload_image");
    var launchButton = document.getElementById("launchButton");
    var image = document.getElementById("image-user");
    var $modal = $('#ci-image-modal');
    var cropper;


    var downloadValue = parseInt(document.getElementById("download_value").innerHTML);
    console.log(downloadValue);

    // Check if the user is on a touch device
    var isTouchScreen = 'ontouchstart' in window || navigator.maxTouchPoints > 0 || navigator.msMaxTouchPoints > 0;
    // Add an event listener to the input file that listens for a change event
   $("body").on("change", ".image-user", function(e){
            var files = e.target.files;
            var done = function (url) {
                image.src ='';
                image.src = url;

                $modal.modal('show');
            };

            var reader;
            var file;
            var url;

            if (files && files.length > 0) {
                file = files[0];

                if (URL) {
                    done(URL.createObjectURL(file));
                } else if (FileReader) {
                    reader = new FileReader();
                    reader.onload = function (e) {
                        done(reader.result);
                    };
                reader.readAsDataURL(file);
                }
            }
        });

        $modal.on('shown.bs.modal', function () {
            cropper = new Cropper(image, {
                aspectRatio:1,
                viewMode: 0.5,
                preview: '.preview',
                dragMode: isTouchScreen ? 'move' : 'crop' // set dragMode based on device type
            });
            // Add touch support for mobile devices
            if (isTouchScreen) {
            cropper.enable();
            } else {
            cropper.disable();
            }
        }).on('hidden.bs.modal', function () {
            cropper.destroy();
            cropper = null;
        });

        $("#crop").click(function(){
            canvas = cropper.getCroppedCanvas({
                width: 400,
                height: 400,
            });
        var id = $('#ci_id').val();

        canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function() {
                var base64data = reader.result;
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "crop-image-upload-ajax",
                    data: {'_token': $('meta[name="_token"]').attr('content'), 'image': base64data,'id':id,'dc':downloadValue },
                    success: function(data){
                        console.log(data);

                         $modal.modal('hide');
                         download(data.img_url,data.imageName,data.path);

                         $('#download_value').html(data.downloads);
                         function something_happens() {
                             inputFile.replaceWith(input.val('').clone(true));
                          };




                    }
                });
            }
        });
    });

</script>



<script>

// function download() {
//             const image = canvas.toDataURL();
//             const link = document.createElement("a");
//             link.href = image;
//             link.download = "image.png";
//             link.click();
// }
function download(url,name,path){
            // const imageUrl = canvas.toDataURL();
            var link = document.createElement('a');
                link.href = url;
                link.download = name;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                resetImage();
                setTimeout(function(){
                $('#input_upload').val('');
                $('#image-user').attr('src','');
                deleteImage(path);

            }, 2000);

}
function deleteImage(path){

    $.ajax({
                url : '{{route("deleteImage")}}',
                method : "post",
                data : {
                        "_token": "{{ csrf_token() }}",

                        "path": path,
                    },
                    dataType : "json",
                    success : function (data){
                    console.log(data);
                    $('#download_value').html(data);
                    $('#canvas').text(data.client_image)
                    $('#download_value').text(data.downloads_counts);


           }
 });


 }









</script>









<script type="text/javascript">
    $(document).ready(function(){

        let timer;
        let timeDelay=1500;
            $('#search_name').keyup(function(){
                  var value = $(this).val();
                  console.log(value);
                  $.ajax({
            url : '{{route("volunteerSearch")}}',
            method : "get",
            data : {value:value},
            dataType : "json",
            success : function (data)
            {
                    console.log(data);
                if(data != '')
                {
                  $('#remove-row').remove();
                  $('#load-data').empty();
                  $('#load-data').html(data);








                }
            else
                {

                        $('#remove-row').hide();
                        Swal.fire(
                                            'Alert!',
                                             value+ 'Not Found Record',
                                            'error'
                                          )



                }
        }
        });

     });
   });


document.getElementById("search_name").addEventListener("search", function(event) {
    $('#load-data').remove();
    loadView();
});

function loadView(){
    $.ajax({
            type: 'GET',
            url : "/volunteer_list",
            success : function (data) {

                $(data).insertAfter('#search_volunteer');
            }
        });
}


</script>
@endpush

