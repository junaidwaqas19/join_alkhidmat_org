@extends('admin.adminMaster')

@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

     <section class="content p-4 m-4">

		<!-- Main content -->
        <div class="card  m-4">
			<div class="card-header with-border">
			  <h4 class="card-title m-0 font-weight-bold text-primary">Admin Password Change</h4>

			</div>
			<!-- /.box-header -->
			<div class="card-body">
			  <div class="row">
				<div class="col">
					<form class="user" method="POST" action="{{route('update.change.password') }}" >
                        @csrf

					  <div class="row">
						<div class="col-12">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <h5>Current Password <span class="text-danger">*</span></h5>

                                            <input type="password" id="current_password" name="oldpassword" class="form-control form-control-user" >
                                    </div>

                                    <div class="form-group">
                                        <h5>Current Password <span class="text-danger">*</span></h5>
                                            <input type="password" id="password" name="password" class="form-control form-control-user" >
                                    </div>
                                    <div class="form-group">
                                        <h5>Conformation Password <span class="text-danger">*</span></h5>

                                            <input type="password" id="conformation_password" name="conformation_password" class="form-control form-control-user">
                                    </div>
                                </div>
                            </div>







                            <div class="text-xs-right">
                                <button type="submit" class="btn btn-rounded btn-primary">Update</button>
                            </div>

						</div>

					</form>

				</div>
				<!-- /.col -->
			  </div>
			  <!-- /.row -->
			</div>
			<!-- /.box-body -->
		</div>
		<!-- /.content -->

    </section>


 @endsection
