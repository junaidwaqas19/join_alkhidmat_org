@extends('frontend.main')
@section('content')
 <div class="body-content">
     <div class="container">
         <div class="row">
             <div class="col-md-2">
                <img id="showImage"class=" cardimg-top rounded" src="{{ (!empty($user->profile_photo_path))?
                    url('/upload/user_images/'.$user->profile_photo_path):url('upload/no_image.jpg') }}" alt="User Avatar" style="width:100px;height:100px;border-radius:50%;">
                    <ul class="list-group list-group-flush">
                        <a href="" class="btn btn-primary btn-sm btn-block">Home</a>
                        <a href="{{route('user.profile') }}" class="btn btn-primary btn-sm btn-block">Profile Update</a>
                        <a href="" class="btn btn-primary btn-sm btn-block">Change Password</a>
                        <a href="{{route('user.logout') }}" class="btn btn-primary btn-sm btn-block">Logout</a>
                    </ul>
             </div>
             <div class="col-md-2">

             </div>
             <div class="col-md-6">
                <div class="card">
                    <div class="text-center">
                       <h3>
                        <span class="text-danger">
                            Hi....
                        </span>
                        <strong>{{ Auth::user()->name }}</strong>
                        Update Your Profile
                      </h3>
                    </div>
                      <div class="card-body">
                        <form method="POST" action="{{ route('user.profile.store') }}" enctype="multipart/form-data">
                            @csrf
                    
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail2">Email Address </label>
                                <input type="email" name="email" id="email" class="form-control unicase-form-control text-input" value="{{$user->email }}" >
                              </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail1">Name </label>
                                <input type="text"name="name" id="name" class="form-control unicase-form-control text-input" value="{{$user->name }}" >
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail1">Phone Number </label>
                                <input type="tel" name="phone" class="form-control unicase-form-control text-input" value="{{$user->phone }}" >
                            </div>
                            <div class="form-group">
                                <label class="info-title" for="exampleInputEmail1">Upload Image </label>
                                <input type="file" name="profile_photo_path" id="image" class="form-control unicase-form-control text-input"  >
                            </div>
                            
                              <button type="submit" class="btn-upper btn btn-primary checkout-page-button">Sign Up</button>
                        </form>
                      </div>
                    
                </div>
             </div>
         </div>
     </div>
 </div>
    
@endsection