@extends('frontend.main')
@section('content')
@php
    $user =DB::table('users')->where('id','=',Auth::user()->id)->first();
@endphp
 <div class="body-content">
     <div class="container">
         <div class="row">
             <div class="col-md-2">
                <img id="showImage"class=" cardimg-top rounded" src="{{ (!empty(Auth::user()->profile_photo_path))?
                    url('/upload/user_images/'.Auth::user()->profile_photo_path):url('upload/no_image.jpg') }}" alt="User Avatar" style="width:100px;height:100px;border-radius:50%;">
                    <ul class="list-group list-group-flush">
                        <a href="" class="btn btn-primary btn-sm btn-block">Home</a>
                        <a href="{{ route('user.profile') }}" class="btn btn-primary btn-sm btn-block">Profile Update</a>
                        <a href="{{ route('change.password')}}" class="btn btn-primary btn-sm btn-block">Change Password</a>
                        <a href="{{route('user.logout') }}" class="btn btn-primary btn-sm btn-block">Logout</a>
                    </ul>
             </div>
             <div class="col-md-2">

             </div>
             <div class="col-md-6">
                <div class="card">
                    <div class="text-center">
                        <h1>Change Password</h1>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{route('user.password.update') }}" >
                            @csrf
                            
                          <div class="row">
                            <div class="col-12">	
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <h5>Current Password <span class="text-danger">*</span></h5>
                                            <div class="controls">
                                                <input type="password" id="current_password" name="oldpassword" class="form-control" > </div>
                                        </div>
                                    
                                        <div class="form-group">
                                            <h5>Current Password <span class="text-danger">*</span></h5>
                                            <div class="controls">
                                                <input type="password" id="password" name="password" class="form-control" > </div>
                                        </div>
                                        <div class="form-group">
                                            <h5>Conformation Password <span class="text-danger">*</span></h5>
                                            <div class="controls">
                                                <input type="password" id="conformation_password" name="conformation_password" class="form-control"  > </div>
                                        </div>
                                    </div>
                                </div>
                                
                                
                                
                                
                                
                            
                                        
                                <div class="text-xs-right">
                                    <button type="submit" class="btn btn-rounded btn-primary">Update</button>
                                </div>
                                
                            </div>
                            
                        </form>
                    </div>
                </div>
             </div>
         </div>
     </div>
 </div>
    
@endsection