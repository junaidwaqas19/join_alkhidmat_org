@extends('admin.adminMaster')

@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <div class="container-fulid p-4">
		<!-- Main content -->
        <div class="card shadow ">
			<div class="card-header ">
			  <h4 class="card-title  ">Edit Profile</h4>

			</div>
			<!-- /.card-header -->
			<div class="card-body">
			  <div class="row">
				<div class="col">
					<form method="POST" action="{{route('admin.profile.store') }}" enctype="multipart/form-data">
                        @csrf
					  <div class="row">
						<div class="col-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h5>User Name  <span class="text-danger">*</span></h5>
                                        <div class="controls">
                                            <input type="username" name="username" class="form-control"  value="{{ $editData->name }}"> </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h5>Email  <span class="text-danger">*</span></h5>
                                        <div class="controls">
                                            <input type="email" name="email" class="form-control" value="{{ $editData->email }}"> </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h5>File Input Field <span class="text-danger">*</span></h5>
                                        <div class="controls">
                                            <input type="file" name="profile_photo_path" class="form-control" id="image">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="widget-user-image">
                                        <img id="showImage"class="rounded" src="{{ (!empty($admin->profile_photo_path))?
                                          url('/upload/admin_images'.$admin->profile_photo_path):url('upload/no_image.jpg') }}" alt="User Avatar" style="width:100px;height:100px;">
                                      </div>
                                </div>
                            </div>






                            <div class="text-xs-right">
                                <button type="submit" class="btn btn-rounded btn-primary">Submit</button>
                            </div>

						</div>

					</form>

				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</div>
			<!-- /.card-body -->
		  </div>
		<!-- /.content -->
	  </div>
      <script src="text/javascript">
        $(document).ready(function(){
            $('#image').change(function(e){
                 var reader = new FileReader();
                 reader.onload = function(e){
                     $('#showImage').attr('src',e.target.result);
                     reader.readAsDataURL(e.target.files['0']);
                 }
            });
        });

    </script>
 @endsection
