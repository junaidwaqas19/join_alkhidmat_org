
@extends('admin.adminMaster')

@section('admin')

<div class="container-fluid">


    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{ isset($campgain_image)?'Update':'Add' }} Campgain Image
                </div>
                <div class="card-body" style="width: 25rem;">
                    <form class="user" action="{{ isset($campgain_image)? route('CampgainImage.update',$campgain_image->id):route('CampgainImage.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($campgain_image))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            @if(isset($campgain_image))
                            <input type="hidden" name="id" value="{{ $campgain_image->id }}">
                        @endif
                            <input type="text" class="form-control form-control-custom"
                                name="campgain_title"
                                placeholder="Enter Campgain Title..." value="{{ isset($campgain_image)?$campgain_image->campgain_title:'' }}">
                                @error('campgain_title')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>
                         <div class="form-group">
                            <input type="file" name="campgain_image_frame" class="form-control form-custom">
                                   @error('campgain_image_frame')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror

                        </div>

                            <div class="form-group">
                                    <button class="btn btn-primary" type="submit">{{ isset($campgain_image)?'Update'  :'Add' }}Campgain Image</button>
                            </div>



                    </form>

                </div>
            </div>
        </div>
    </div>
</div>



@endsection



