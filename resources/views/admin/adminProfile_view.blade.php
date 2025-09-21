@extends('admin.adminMaster')

@section('admin')


    <div class="container-full">
		<!-- Main content -->
		<section class="content p-4 m-4">
			<div class="row p-4 m-4">
              <div class="col-lg-8">
                <div class="card shadow">


                    <div class="card-header">
                        <h6 class="card-title m-0 font-weight-bold text-primary">
                            Admin Profile
                        </h6>
                    </div>
                    <div class="card-body d-flex justify-content-between">
                        <div class="admin-info pt-4">
                            <h6 class="text-primary p-2">Name:{{ $adminData->name }}</h3>

                            <h6 class="p-2" >Admin Email: {{ $adminData->email }}</h6>
                        </div>
                        <div class="admin-photo">
                            <img class="card-img-top w-20 h-20" src="{{ (!empty($adminData->profile_photo_path))?
                                url('upload/admin_images/'.$adminData->profile_photo_path):url('upload/no_image.jpg') }}" alt="Card image cap">
                        </div>

                    </div>
                    <div class="card-footer">
                        <a href="{{route('admin.profile.edit')}}"  class="btn btn-success btn-rounded">Edit Profile</a>
                    </div>
                </div>

              </div>


			</div>
		</section>
		<!-- /.content -->
	  </div>
 @endsection
