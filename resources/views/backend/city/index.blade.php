@extends('admin.adminMaster')
@push('style')

    <link rel="stylesheet" type="text/css" href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.css') }}">
    <link  href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

@endpush
@section('admin')

<div class="container-fluid">


    <div class="row m-2">
        <div class="col-lg-8 m-4">
            <div class="card m-4" >
                <div class="card-header  d-flex justify-content-between">
                    <h4>City List </h4>   <a href="{{ route('City.create') }}" class="btn btn-success"><i class="fas fa-plus-square "></i>Add City</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Province Name</th>
                                    <th>City Name</th>
                                    <th>Action</th>

                                </tr>
                            </thead>

                            <tbody>
                               @foreach ($cities as $city)
                                    <tr>
                                        <td>{{ $city->province_state }}</td>
                                        <td>{{ $city->city_name }}</td>
                                        <td class=" d-flex justify-content-between">
                                               <a href="{{ route('City.edit',$city->id)}}" class="btn btn-success"><i class="fas fa-pencil-alt    "></i></a>
                                               <button  class="btn btn-danger btn-sm"onClick="handleDelete({{ $city->id }})"><i class="fas fa-trash"></i></button>

                                        </td>
                                    </tr>
                               @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Modal Body -->
<!-- if you want to close by clicking outside the modal, delete the last endpoint:data-bs-backdrop and data-bs-keyboard -->


<!-- Optional: Place to the bottom of scripts -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog"   aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <form action="" method="POST" id="DeleteCityForm">
       @csrf
       @method('DELETE')
          <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel">Delete City</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
           <p>Are You Sure You Want To Delete This Skill</p>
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
        console.log(id);

        var form =document.getElementById('DeleteCityForm');
        form.action='/City/'+id;


         $('#deleteModal').modal('show');
    }
</script>
<script src="{{asset('backend/vendor/datatables/jquery.dataTables.js')}}"></script>
<script src="{{ asset('backend/vendor/datatables/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('backend/asset/js/demo/datatables-demo.js') }}"></script>

@endpush


