@php

    $total_volunteer = App\Models\User::where('Status','Approved')->count('id');
@endphp


@extends('frontend.main')

@push('style')



   <!--<link rel="stylesheet" type="text/javascript" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">-->
   <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   <script src="{{ asset('js/image_crop/cropper.min.js') }}"></script>
   <script src="{{ asset('js/image_crop/cropper_app.js') }}"></script>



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

    <div class="row mt-4  search-record p-2 shadow" >
      <div class="col-lg-8 col-md-8 col-sm-12  p-1 mt-4">
        <div class="row" id="search_volunteer">
            <div class="col-lg-12 d-flex justify-content-between">
                <h3 class="text-center"> Our Volunteers: {{ $total_volunteer }}</h3>
                <form >

                      <div class="form-group">
                          <div class="" style="width: 90%;">
                          <input  type="search" name="search_name"id="search_name" class="form-control " placeholder="Search By Name" style="float:left;"/>
                          {{-- <label class="form-label" for="form1">Search</label> --}}

                          </div>


                      </div>
                  </form>
            </div>
        </div>


            @include('frontend.common.volunteer_list')


      </div>
      <div class="col-lg-3 col-md-4 col-sm-12 ">
          <!--<div class="row justify-content-center  g-2">-->
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1" >
                    <a  class="btn btn-primary "href="{{route('volunteer.registration') }}">If Not Register ?Register As Volunteer </a>
            </div> --}}
            <button type="button" class="btn btn-primary model-btn" data-bs-toggle="modal" data-bs-target="#exampleModal">
                Registation As Volunteer
           </button>
            @include('frontend.common.campgain_image')
            {{-- <div class="col-lg-12 col-md-4 col-sm-4  p-1">
                  @include('frontend.common.campgain_Image')
            </div> --}}

          <!--</div>-->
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


@endsection

@push('scripts')


<!--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">








$(window).on('load',function(){

  $('#professional_details').hide();
     $('#vcheckboxes').select2({
        dropdownParent: $('#exampleModal,#regForm')
    });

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




<script type="text/javascript">
// city
    var j = jQuery.noConflict();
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

<script type="text/javascript">





        function mainThamUrl(input){
        if(input.files && input.files[0]){
                   var reader = new FileReader();
                   reader.onload = function(e){


                    $('#mainThmb').attr('src', '');
                       $('#mainThmb').attr('src', e.target.result);



                   }
                    reader.readAsDataURL(input.files[0]);



         }
        }




</script>
<script type="text/javascript">


$('#campaign_Image_download').on('submit touchstart', function(e){
                e.preventDefault()
                var form = this;

                var btn_id = $('.btn_download').attr('id');
                var counts = $('#download_value').text();

                console.log(btn_id)
                console.log(form);
                $.ajax({
                    url:$(form).attr('action'),
                    method:$(form).attr('method'),
                    data:new FormData(form),
                    processData:false,
                    dataType:'JSON',
                    cache:false,
                    contentType:false,
                    beforeSend:function(){
                        $(form).find('span .modal-error-text').text('');
                    },
                    success:function(data){

                        if(data.code == 0){

                            $.each(data.error, function(prefix,val){
                                 toastr.error(val[0]);
                            });



                        }else{
                            console.log(data);
                            var img = new Image(280,280);
                            var img = document.createElement("img");
                            img.src = data.img_url; // http://yoursite.com/img/image.jpg



                             download(img.src);
                             downloadcounts(btn_id,counts);
                             deleteImage(data.id,data.path);
                             resetImage(data.si);
                            //  toastr.success('Succefully! Profile Photo Downloaded ')
                            // //$('.alert-success').append('<strong><li>''</li></strong>');


                    }
                }
          });
  });


function downloadcounts(btn_id,counts) {

    $.ajax({
            url : '{{route("countDownloads")}}',
                method : "get",
                data : {id:btn_id,
                        counts:counts,
                      },
                      dataType : "json",
                      success : function (data){
                      console.log(data);
                      $('#download_value').html(data);
                      $('#download_value').text(data.downloads_counts);


                    }
                });


}

function deleteImage(id,path){

    $.ajax({
                url : '{{route("deleteImage")}}',
                method : "post",
                data : {
                        "_token": "{{ csrf_token() }}",
                        "id":id,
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

function download(source){
    const fileName = source.split('/').pop();
	var el = document.createElement("a");
	el.setAttribute("href", source);
	el.setAttribute("download", fileName);
	document.body.appendChild(el);
 	el.click();
	el.remove();
}
function resetImage(url){
    console.log(url);
       $('#mainThmb').attr('src', '');
       $('#mainThmb').attr('src', url);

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

<!--camp image code-->

<div class="card bg-white mt-2 mx-1 shadow-lg bg-white text-success position-relative" style="width:18rem">

    <div class="card-header position-relative  p-0" style="width:18rem;height:18rem;">
        <div id="preview">
            <div id="crop-area" >
                <img src="{{ asset('public/uplaods/Demo-400x400.png') }}" id="mainThmb" alt="" class="mb-0 " style=" position: absolute; width:18rem; height:18rem;  margin-top:0; margin-left:0;"  >
            </div>

            <img class=" mb-0" id="image_frame"src="{{ isset($camp_images)?asset('public/'.$camp_images->campagin_Image_frame):'' }}"  style=" z-ndex:1;position: absolute; width:18rem; height:18rem;  margin-top:0; margin-left:0;">
        </div>

    </div>

  <div class="card-body ">

    <span class="mx-1">"{{ isset($camp_images->campgain_title)?$camp_images->campgain_title: '' }}"
        Supporters </span> <strong id="download_value">{{isset($camp_images->downloads)? $camp_images->downloads:0 }}</strong>

  </div>
  <div class="card-footer">
     <form  id="campaign_Image_download" action="{{ route('mergeImage') }}" method="POST" enctype="multipart/form-data">
        @csrf()
             <input type="hidden" name="ci_id" value="{{$camp_images->id }}">
             <input type="hidden" name="total_downloads" value="{{$camp_images->downloads}}">
         <div class="mb-3">
           <label class="form-group">

             <input type="file" name="image_upload" placeholder="Upload Photo" class="custom-file-input" onchange="mainThamUrl(this)">
             <span class="custom-file-control"></span>
           </label>

         </div>
         <div>
            <button class="btn btn-primary btn_download" id="{{$camp_images->id }}" type ="submit">Download Photo</button>
    </form>
                <div id="canvas" width="297" height="297"></div>
         </div>


  </div>
</div>


<!--volunteer List code-->

@php
  $users =App\Models\User::orderBy('id','desc')
                                ->where('Status','Approved')
                                ->limit(8)->get();
@endphp




 <div class="row mb-2" id="load-data">

@forelse ($users as $data)
            <div class="col-lg-3 p-1 m-1 shadow-lg bg-white rounded" id="volunteer_data">
                {{-- NEW CARD DESIGN START--}}
                <div class="card  border-0">
                        <div class="card-body bg-white d-flex justify-content-around" >
                            <div class="text-left overflow-hidden">
                                {{-- <img src="{{asset('uplaods/volunteer_profile/'.$data->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;"> --}}
                                <img src="{{asset('public/'.$data->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;">
                            </div>
                        </div>
                        <div class="card-footer text-white" style="background-color:#003c73;">
                            <div class="text-left ml-2">
                                <h6 class="card-title text-center">{{ $data->volunteer_name }}</h6>
                            </div>

                                @foreach ($skills as $skill)
                                    @if($data->hasUser($skill->id))
                                    <span class=" card-text badge rounded-pill bg-warning text-dark">
                                         {{$skill->skills_name }}
                                        </span>
                                @endif
                                @endforeach

                        </div>
                  </div>
                  {{-- NEW CARD DESIGN END --}}


            </div>
 @empty

    <div class="col-lg-12 text-center">
        <h5>List Not Upload</h5>
    </div>
  @endforelse
 </div>
 @if($users->isNotEmpty())
 <div id="remove-row" class="text-center">
    <button id="btn-more" class="btn btn-success text-white" data-id="{{($users->min()->id)}}" class="loadmore-btn">Load More</button>
</div>
 @endif


 {{-- OLD CARD DESIGN --}}
                    {{-- <div class="card mt-2">
                        <div class="card-body d-flex justify-content-around">
                            <div class="volunteer_image rounded-circle overflow-hidden">
                                <img src="{{Storage::url($data->profile_photo_path)}}" style="width:8rem; height:8rem;"class=" img-cover" alt="...">
                            </div>
                            <div class="d-flex flex-row mr-1 mt-4">
                                <ul class="list-group list-group-flush " style="list-style-type: none;">
                                    <li class="border-bottom-1"><span class="text-start text-blue-900">{{ $data->volunteer_name }}</span></li>
                                    <li class="text-green-900 text-sm border-bottom-1"><strong>Skills:</strong>
                                    @foreach ($skills as $skill)
                                        @if($data->hasUser($skill->id))
                                        <div class="text-start">
                                        <span class="badge bg-success  ">
                                            {{$skill->skills_name }}
                                            </span>
                                        @endif
                                    @endforeach
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div> --}}

