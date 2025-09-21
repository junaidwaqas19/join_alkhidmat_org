

@extends('admin.adminMaster')
@push('style')

    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.css') }}">
    <link  href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

@endpush
@section('admin')

<div class="container-fluid">


    <div class="row ">
        <div class="col-lg-12">
            <div class="card" >
                <div class="card-header  d-flex justify-content-between">
                    <h4>Campgain Image </h4>   <a href="{{ route('CampgainImage.create') }}" class="btn btn-success"><i class="fas fa-plus-square "></i>Add Campaign</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Total Vistor</th>
                                    <th>Total Download</th>
                                    <th>Status</th>
                                    <th>Action</th>


                                </tr>
                            </thead>

                            <tbody>
                               @forelse ($campgainImages as $cgi)
                                    <tr>
                                        <td><img src="{{ asset($cgi->campagin_Image_frame) }}" alt="" style="width:5rem;height:5rem">

                                         </td>
                                        <td>{{ $cgi->campgain_title }}</td>
                                        <td>{{ isset($cgi->downloads)?$cgi->downloads:'0%' }}</td>
                                        <td>{{ isset($cgi->total_vistors)?$cgi->total_vistors:'0%' }}</td>
                                        <td>{{ $cgi->status }}</td>

                                        <td class=" d-flex justify-content-between">
                                            @if ($cgi->status=='In-Active')
                                                     <a href="{{ route('ActiveImage',$cgi->id)}}" class="btn btn-info">Activate</a>
                                             @else
                                                  <a href="{{ route('In-ActiveImage',$cgi->id)}}" class="btn btn-warning">In Active</a>

                                             @endif
                                               <a href="{{ route('CampgainImage.edit',$cgi->id)}}" class="btn btn-success"><i class="fas fa-pencil-alt    "></i></a>

                                               <button class="btn btn-danger btn-sm"onClick="handleDelete({{$cgi->id}})"><i class="fas fa-trash"></i></button>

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

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="" method="POST" id="DeleteCampForm">
       @csrf
       @method('DELETE')
          <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
           <p>Are You Sure You Want To Delete This Campaign </p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">No, Go Back</button>
          <button type="submit" class="btn btn-primary">Yes</button>
        </div>
      </div>

      </form>
    </div>
  </div>

@endsection

@push('js')
<script type="text/javascript">

    function handleDelete(id){

        var form =document.getElementById('DeleteCampForm');
        form.action='/CampgainImage/'+id;


         $('#deleteModal').modal('show');
    }
</script>
<script src="{{asset('backend/vendor/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('backend/vendor/datatables/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('backend/asset/js/demo/datatables-demo.js') }}"></script>

@endpush


