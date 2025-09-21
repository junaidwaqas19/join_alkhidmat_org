@php
  $users =App\Models\User::orderBy('id','desc')
                                ->where('Status','Approved')
                                ->limit(8)->get();
@endphp




 <div class="row "  id="load-data">

@forelse ($users as $data)
            <div class="col-lg-3 p-1 m-1 shadow-lg bg-white " id="volunteer_data">
                {{-- NEW CARD DESIGN START--}}
                <div class="card mt-5 border-0 shadow-lg rounded bg-white  ">
                        <div class="card-body d-flex justify-content-around" style="background-color: #eeeeee;">
                            <div class="text-left overflow-hidden">
                                {{-- <img src="{{asset('uplaods/volunteer_profile/'.$data->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;"> --}}
                                <img src="{{asset('public/'.$data->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;">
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
        <h5>List Not Upload</h5>
    </div>
  @endforelse
 </div>
 @if($users->isNotEmpty())
 <div id="remove-row" class="text-center">
    <button id="btn-more" class="btn btn-success text-white" data-id="{{($users->min()->id)}}" class="loadmore-btn">Load More</button>
</div>
 @endif


 {{-- OLD CARD DESIGN --}}
                    {{-- <div class="card mt-2">
                        <div class="card-body d-flex justify-content-around">
                            <div class="volunteer_image rounded-circle overflow-hidden">
                                <img src="{{Storage::url($data->profile_photo_path)}}" style="width:8rem; height:8rem;"class=" img-cover" alt="...">
                            </div>
                            <div class="d-flex flex-row mr-1 mt-4">
                                <ul class="list-group list-group-flush " style="list-style-type: none;">
                                    <li class="border-bottom-1"><span class="text-start text-blue-900">{{ $data->volunteer_name }}</span></li>
                                    <li class="text-green-900 text-sm border-bottom-1"><strong>Skills:</strong>
                                    @foreach ($skills as $skill)
                                        @if($data->hasUser($skill->id))
                                        <div class="text-start">
                                        <span class="badge bg-success  ">
                                            {{$skill->skills_name }}
                                            </span>
                                        @endif
                                    @endforeach
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div> --}}
