@extends('frontend.main')
@section('content')
 <div class="body-content">
     <div class="container">
         <div class="row">
             <div class="col-md-2">
                <img id="showImage"class=" cardimg-top rounded" src="{{ (!empty(Auth::user()->profile_photo_path))?
                    url('/upload/user_images/'.Auth::user()->profile_photo_path):url('upload/no_image.jpg') }}" alt="User Avatar" style="width:100px;height:100px;border-radius:50%;">
                    <ul class="list-group list-group-flush">
                        <a href="" class="btn btn-primary btn-sm btn-block">Home</a>
                        <a href="{{ route('user.profile') }}" class="btn btn-primary btn-sm btn-block">Profile Update</a>
                        <a href="{{ route('change.password') }}" class="btn btn-primary btn-sm btn-block">Change Password</a>
                        <a href="{{route('user.logout') }}" class="btn btn-primary btn-sm btn-block">Logout</a>
                    </ul>
             </div>
             <div class="col-md-2">

             </div>
             <div class="col-md-2">
                <div class="card">
                    <div class="text-center">
                        <span class="text-danger">
                            Hi....
                        </span>
                        <strong>{{ Auth::user()->name }}</strong>
                    </div>
                    
                </div>
             </div>
         </div>
     </div>
 </div>
    
@endsection