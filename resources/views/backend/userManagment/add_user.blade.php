
@extends('admin.adminMaster')

@section('admin')

<div class="container-fluid">


    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{ isset($user)?'Update':'Add' }} User
                </div>
                <div class="card-body" style="width:auto;">
                 <form class="user" action="{{ isset($user)? route('user.role.update'):route('user.role.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                <div class="row ">

                    <div class="col-lg-7">
                        <div class="form-group">
                          @if(isset($user))
                            <input type="hidden" name="id" value="{{ $user->id }}">
                          @endif
                            <input type="text" class="form-control form-control-custom"
                                name="name"
                                placeholder="Enter Username" value="{{ isset($user)?$user->name:'' }}">
                                    @error('name')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>
                        <div class="form-group ">

                            <select class=" form-control user-selectall" name="gender" id="gender"  >
                            <option value="">Select Gender</option>
                            <option value="male" {{ isset($user)?($user->gender=='male'? 'selected':''):'' }}>Male</option>
                            <option value="female" {{ isset($user)?($user->gender=='female'? 'selected':''):'' }}>Female</option>
                            </select>
                            @error('gender')
                            <span class="text-danger">{{ $message }}</span>

                            @enderror
                       </div>
                        <div class="form-group">

                            <input type="text" class="form-control form-control-custom"
                                name="email"
                                placeholder="Enter Email" value="{{ isset($user)?$user->email:'' }}">
                                    @error('email')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>
                        <div class="form-group">

                            <input type="password" class="form-control form-control-custom"
                                name="password"   placeholder="password" >
                                    @error('password')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>
                        <div class="form-group">


                            <select class="form-control form-custom" name="user_type" id="">
                              <option value="">Select User Type</option>
                              <option value="Sub-Admin" {{ isset($user->type)?'Selected':'' }} >Sub-Admin</option>
                              <option value="User" {{ isset($user->type)?'Selected':'' }}>User</option>
                              <option value="Volunteer-Team" {{ isset($user->type)?'Selected':'' }}>Volunteer-Team</option>
                            </select>
                              @error('user_type')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror



                        </div>
                        <div class="form-group ">

                            <input type="text" name="Designation" id="" class="form-control" placeholder="Enter You Designation" aria-describedby="helpId" value="{{ isset($user)?$user->desgination:'' }}">
                                  @error('Designation')
                                         <span class="text-danger">{{ $message }}</span>

                                      @enderror
                        </div>
                        <div class="form-group ">

                            <select class=" form-control user-selectall" name="office_location" id="office_location"  id="">
                            <option value="">Select Office</option>
                            <option value="central_office" {{ isset($user)?($user->office_Location =='central_office' ?'selected':''):'' }}>Central Office</option>
                            <option value="sindh_office" {{ isset($user)? ($user->office_Location =='sindh_office'? 'selected':''):''  }}>Sindh Office</option>
                            </select>
                            @error('office_location')
                            <span class="text-danger">{{ $message }}</span>

                            @enderror
                       </div>
                       <div class=" form-group ">
                        <label for="" class="form-label"></label>
                        <input type="text" class="form-control form-control-custom" name="twitter_links" id="" aria-describedby="helpId" placeholder="Twitter User Name" value="{{isset($user)?$user->twiiter_link:''  }}">
                        @error('twitter_links')
                             <span class="text-danger">{{ $message }}</span>

                        @enderror

                       </div>
                       <div class=" form-group ">
                        <label for="" class="form-label"></label>
                        <input type="text" class="form-control form-control-custom" name="linkedin_links" id="" aria-describedby="helpId" value="{{isset($user)?$user->linkedln_link:''  }}"placeholder="linkdin User Name">
                        @error('linkedin_links')
                            <span class="text-danger">{{ $message }}</span>

                        @enderror

                       </div>
                       <div class=" form-group ">
                            <label for="" class="form-label"></label>
                            <input type="text" class="form-control form-control-custom" name="instagram_links" id="" aria-describedby="helpId" value="{{isset($user)?$user->instagram_link:''  }}"  placeholder="Instagram User Name">
                            @error('instagram_links')
                                <span class="text-danger">{{ $message }}</span>

                            @enderror

                       </div>
                       <div class=" form-group">
                            <label for="" class="form-label"></label>
                            <input type="text" class="form-control form-control-custom" name="facebook_links" value="{{isset($user)?$user->facebook_link:''  }}"id="" aria-describedby="helpId" placeholder="Facebook User Name">
                            @error('facebook_links')
                                <span class="text-danger">{{ $message }}</span>

                            @enderror

                       </div>

                    </div>
                    <div class="col-lg-4">


                             <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <h5>Profile Photo Upload <span class="text-danger">*</span></h5>
                                        <div class="controls">
                                            <input type="file" name="profile_photo_path" class="form-control" id="image">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="widget-user-image">
                                        <img id="showImage"class="rounded" src="" alt="User Avatar" style="width:100px;height:100px;">
                                      </div>
                                </div>
                            </div>
                    </div>

                  <div class="col-lg-5">
                   <div class="form-group">
                                    <button class="btn btn-primary" type="submit">{{ isset($user)?'Update':'Add' }} User</button>
                            </div>
                  </div>

                </div>
  </form>










                </div>
            </div>
        </div>
    </div>
</div>



@endsection



