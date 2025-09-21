@extends('admin.adminMaster')
@push('style')

    <link rel="stylesheet" type="text/css" href="{{asset('public/backend/vendor/datatables/dataTables.bootstrap4.css') }}">
    <link  href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
        <script src="{{ asset('js/js_library/jquery-3.5.1.js') }}"></script>
        <script src="{{ asset('js/js_library/ajax-jquery-3.5.1.js') }}"></script>
@endpush
@section('admin')

<div class="container-fluid">

    <!-- Page Heading -->


    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Volunteer List</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <div id="dataTable_wrapper" class="dataTables_wrapper dt-bootstrap4">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">

                            <div class="row">
                                <div class="col-sm-12">
                                   <table class="table table-bordered dataTable" id="dataTable" width="100%" cellspacing="0" role="grid" aria-describedby="dataTable_info" style="width: 100%;">
                                <thead>
                                <tr role="row">

                                <th class="sorting sorting_des" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-sort="descending" aria-label="Name: activate to sort column ascending" style="width: 68px;"> </th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Position: activate to sort column descending" style="width: 8rem;">Profile Photo</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Position: activate to sort column descending" style="width: 8rem;">Volunteer Name</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Start date: activate to sort column ascending" style="width: 70px;">Mobile No</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Salary: activate to sort column ascending" style="width: 67px;">Email</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Position: activate to sort column descending" style="width: 8rem;">Register Date</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Position: activate to sort column descending" style="width: 8rem;">Approved Date</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Position: activate to sort column descending" style="width: 8rem;">Blocked Date</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Salary: activate to sort column ascending" style="width: 20rem;" colspan="2">Social Media A/C</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Salary: activate to sort column ascending" style="width: 67px;" colspan="1">Status</th>
                                <th class="sorting" tabindex="0" aria-controls="dataTable" rowspan="1" colspan="1" aria-label="Salary: activate to sort column ascending" style="width: 67px;" colspan="1">Action</th>
                            </tr>

                    </thead>

                    <tbody>
                        @forelse ($users as $volunteer)
                        <tr class="odd">
                                    <td class="sorting_1"><input type="hidden" name="id" value="{{$volunteer->id}}"></td>
                                    <td><img src="{{asset('public/'.$volunteer->profile_photo_path)}}" style="height 5rem; width:5rem;" alt=""></td>
                                    <td>{{ $volunteer->volunteer_name }}</td>

                                    <td>{{ $volunteer->mobile_no}}</td>
                                    <td>{{ $volunteer->email }}</td>
                                    <td>{{ $volunteer->created_at }}</td>
                                    <td>{{ $volunteer->approved_date }}</td>
                                    <td>{{ $volunteer->blocked_date }}</td>

                                    <td class="d-flex justify-content-between p-1">
                                        <a href="{{$volunteer->facebook_link  }}"   target="_blank" class="btn btn-primary btn-circle btn-sm m-1">
                                            <i class="fab fa-facebook-f "></i></a>

                                          <a href="{{$volunteer->twiiter_link}}" target="_blank" class=" btn btn-primary btn-circle btn-sm  btn-twitter m-1"> <i class="fab fa-twitter"></i></a>
                                         <a href="{{$volunteer->instagram_link}}" target="_blank" class="btn btn-circle btn-sm btn-instagram m-1" style="background:#bc2a8d; text-color:white"> <i class="fab fa-instagram    "></i></a>
                                          <a href="{{$volunteer->linkdein_link}}" target="_blank" class="btn btn-primary btn-circle btn-sm btn-linkdein m-1"> <i class="fab fa-linkedin"></i> </a></td>

                                    <td>
                                        @if ($volunteer->status=='Pending')
                                        <span class="badge badge-pill badge-warning">Pending</span>
                                        @elseif($volunteer->status=='Approved')
                                        <span class="badge badge-pill badge-success">Approved</span>
                                        @elseif($volunteer->status=='Blocked')
                                        <span class="badge badge-pill badge-danger">Blocked</span>
                                        @endif

                                    </td>
                                    <td>
                                        <div class="dropdown mb-4">
                                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Change Status
                                            </button>
                                            <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownMenuButton" style="">
                                                <a class="dropdown-item btn btn-warning {{ ($volunteer->status=='Pending')?'d-none' :'' }}" href="{{route('pending.status',$volunteer->id)}}">Pending</a>
                                                <a class="dropdown-item btn btn-success {{ ($volunteer->status=='Approved')?'d-none' :'' }}" href="{{route('approved.status',$volunteer->id)}}">Approved</a>
                                                <a class="dropdown-item btn btn-black {{ ($volunteer->status=='Blocked')?'d-none' :'' }}" href="{{route('blocked.status',$volunteer->id)}}">Blocked</a>
                                                <a class="dropdown-item btn btn-danger {{ ($volunteer->status=='Approved')?'d-none' :'' }}" href="{{ route('delete.volunteer',$volunteer->id)  }}">Delete</a>
                                                <button class="dropdown-item btn btn-danger showDetial" data-id="{{$volunteer->id}}">Show Detail</button>
                                             </div>
                                        </div>


                                    </td>

                         </tr>
                        @empty

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        </div>
        </div>

        </div>
    </div>

</div>

  <div id="volunteer-detail" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="volunteer-detail-title" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="volunteer-detail-title">Volunteer Information</h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                 <table class="table " id="tblvoluninfo"  style='border-collapse: collapse;'>

                 </table>
            </div>

        </div>
    </div>
  </div>


@endsection

@push('js')
<script src="{{asset('backend/vendor/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('backend/vendor/datatables/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('backend/asset/js/demo/datatables-demo.js') }}"></script>
<script type="text/javascript">
      $(document).ready(function(){

            $('.showDetial').on('click',function(){
                var empid = $(this).attr('data-id');
                console.log(empid);
                if(empid > 0){

                // AJAX request
                var url = "{{ route('detail.volunteer',[':empid']) }}";
                url = url.replace(':empid',empid);

                // Empty modal data
                $('#tblvoluninfo').empty();

                $.ajax({
                    url: url,
                    dataType: 'json',
                    success: function(response){
                            console.log(response);
                        // Add employee details
                        $('#tblvoluninfo').html(response.html);

                        // Display Modal
                        $('#volunteer-detail').modal('show');
                    }
                });
                }
            });

       });



</script>




@endpush

