

@forelse ($users as $data)
            <div class="col-lg-3 " id="search_volunteer">
                {{-- NEW CARD DESIGN START--}}
                <div class="card mt-5 border-0">
                        <div class="card-body d-flex justify-content-around" style="background-color: #eeeeee;">
                            <div class="text-left overflow-hidden">
                                <img src="{{asset('uplaods/volunteer_profile/'.$data->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;">
                            </div>
                        </div>
                        <div class="card-footer text-white" style="background-color:#003c73;">
                            <div class="text-left ml-2">
                                <h6 class="card-title text-center">{{ $data->volunteer_name }}</h6>
                            </div>

                                @foreach ($skills as $skill)
                                    @if($data->hasUser($skill->id))
                                    <span class=" card-text badge rounded-pill bg-warning text-dark">
                                         {{$skill->skills_name }}
                                        </span>
                                @endif
                                @endforeach

                        </div>
                  </div>
                  {{-- NEW CARD DESIGN END --}}


            </div>
 @empty

    <div class="col-lg-12 text-center">
        <h5>Result Not Found!</h5>
    </div>
@endforelse
