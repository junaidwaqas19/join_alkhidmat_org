
@extends('admin.adminMaster')

@section('admin')

<div class="container-fluid">


    <div class="row m-1">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    {{ isset($skill)?'Update':'Add' }} Skill
                </div>
                <div class="card-body" style="width: 25rem;">
                    <form class="user" action="{{ isset($skill)? route('Skill.update',$skill->id):route('Skill.store') }}" method="POST">
                        @csrf
                        @if(isset($skill))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            @if(isset($skill))
                            <input type="hidden" name="id" value="{{ $skill->id }}">
                        @endif
                            <input type="text" class="form-control form-control-user"
                                name="skills_name"
                                placeholder="Enter Skill..." value="{{ isset($skill)?$skill->skills_name:'' }}">
                                    @error('skills_name')
                                           <span class="text-danger">{{ $message }}</span>

                                     @enderror
                        </div>


                            <div class="form-group">
                                    <button class="btn btn-primary" type="submit">{{ isset($skill)?'Update':'Add' }} Skills</button>
                            </div>



                    </form>

                </div>
            </div>
        </div>
    </div>
</div>



@endsection



