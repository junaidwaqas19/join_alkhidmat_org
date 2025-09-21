



<!DOCTYPE html>
<html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}" />
     <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('bootstrap/fontawesome/fontawesome-free-6.1.1-web/css/all.css') }}" />
    <link rel="stylesheet" href="{{asset('bootstrap/fontawesome/fontawesome-free-6.1.1-web/css/all.min.css') }}" />
    <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js" defer></script>

     <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" defer />
    <!--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.2/css/jquery.dataTables.css " defer>-->


<body>


<div class="container-fluid p-2">
   <!-- Some borders are removed -->
   <div class="row p-4  mt-4">
    <div class="col-lg-12 mt-4 p-4">
        <div class="card mt-4  ">
            <div class="card-header text-center">
                <h4 >Volunteer Terms & Conditions</h4>
            </div>

          <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="m-2">
                    By completing and submitting this form to Alkhidmat, you understand and agree to the following:
                </li>
                <li class="m-2">
                        I will conduct all volunteer activities with high standards, professionalism, and good taste, and will do nothing to cause detriment to the reputation or goodwill of Alkhidmat Foundation Pakistan
                </li>
                <li class="m-2">
                        Any contributions for Alkhidmat that I receive (“Individual Contributions”) and any contributions that I make will be sent to Alkhidmat no later than 24hrs following the conclusion of the activity
                </li>
                <li class="m-2">
                        I authorize Alkhidmat to copyright, publish, use, sell or assign any and all photographic portraits or pictures, television spots, movie films, videotapes and/or sound recordings or any part thereof, that may have been taken of me during my volunteer service.
                </li>
                <li class="m-2">
                    	Upon the expiration or sooner termination of volunteer ship, I shall discontinue using the Alkhidmat name and logo and all materials that reference the volunteer ship. I agree to maintain the confidential information of the organisation and of its clients.
                </li>
                <li class="m-2">
                    	We expect staff and volunteers to abide by the law of Pakistan. We will not tolerate any illegal activity, including the consumption or possession of illegal drugs, whether inside or outside the Alkhidmat base.
                </li>
                <li class="m-2">
                	I declare the information provided by me in this Form is true, correct and complete, and intend to be legally bound by its terms.
                </li>


            </ul>
          </div>
        </div>
    </div>
   </div>


</div>






<!--<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>-->
<script src="{{ asset('bootstrap/js/bootstrap.js') }}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>


<script type="text/javascript">

$(document).ready( function () {
         $('#dataTable').DataTable();
});
   function mainThamUrl(input){
            if(input.files && input.files[0]){
                var reader = new FileReader();
                reader.onload = function(e){

                    $('#mainThmb').attr('src', e.target.result).width(288).height(192);
                }
                reader.readAsDataURL(input.files[0]);



            }
    }


 $(document).ready(function(){

            function volunteerSearch(full_text_search_query =''){
                var _token = $("input[name=_token]").val();
                    $.ajax({
                        url:"{{ url('volunteerSearch') }}",
                        method:"POST",
                        data:{full_text_search_query:full_text_search_query, _token:_token},
                        dataType:"json",
                        success:function(data){

                                console.log(data);
                        }

                });
            }

            $('#search').click(function(){
            var full_text_search_query = $('#full_text_search').val();
            volunteerSearch(full_text_search_query);

        });

    });


</script>






</body>
</html>
