
@extends('admin.adminMaster')

@section('admin')

<div class="container-fluid">


    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{ isset($city)?'Update':'Add' }} City
                </div>
                <div class="card-body" style="width: 25rem;">
                    <form class="user" action="{{ isset($city)? route('City.update',$city->id):route('City.store') }}" method="POST">
                        @csrf
                        @if(isset($city))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            @if(isset($city))
                            <input type="hidden" name="id" value="{{ $city->id }}">
                        @endif
                            <input type="text" class="form-control " name="city_name"
                                placeholder="Enter city..." value="{{ isset($city)?$city->city_name:'' }}">

                                @error('city_name')
                                           <span class="text-danger">{{ $message }}</span>

                                @enderror
                        </div>
                         <div class="form-group">

                             <div class="mb-3">
                                <label for="" class="form-label">Province Name</label>
                                <select class="form-control user-selectall" name="province" id="">
                                    <option value="">Select Province </option>
                                    <option value="Punjab" {{ isset($city)?($city->province_state =='Punjab'? 'Selected':''):'' }}>Punjab</option>
                                    <option value="Sindh" {{ isset($city)?($city->province_state =='Sindh'? 'Selected':''):'' }}>Sindh</option>
                                    <option value="Khyber-Pakhtunkhwa" {{ isset($city)?($city->province_state =='Khyber-Pakhtunkhwa'? 'Selected':''):'' }}>Khyber-Pakhtunkhwa</option>
                                    <option value="Balochistan" {{ isset($city)?($city->province_state =='Blochistan'? 'Selected':''):'' }}>Balochistan</option>
                                    <option value="Azad Jammu and kashmir" {{ isset($city)?($city->province_state =='Azad Jammu & Kashmire'? 'Selected':''):'' }}>Azad Jammu and kashmir</option>
                                    <option value="Gilgit Baltistan" {{ isset($city)?($city->province_state =='Gilgit Baltistan'? 'Selected':''):'' }}>Gilgit Baltistan</option>

                                </select>
                             </div>
                             @error('province')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>

                            <div class="form-group">
                                    <button class="btn btn-primary" type="submit">{{ isset($city)?'Update':'Add' }} City</button>
                            </div>



                    </form>

                </div>
            </div>
        </div>
    </div>
</div>



@endsection



