        <table >
            <thead>
                <tr>

                    <th width="25">Name</th>
                    <th width="25">Father Name</th>
                    <th width="25">Email</th>
                    <th width="25">DOB</th>
                    <th width="25">Mobile No</th>
                    <th width="25">Cnic No</th>
                    <th width="25">Apply Skills</th>
                    <th width="25">Education</th>
                    <th width="25">Professional Field</th>
                    <th width="25">Job Expericance</th>
                    <th width="100">Facebook Link</th>
                    <th width="100">Twtitter Link</th>
                    <th width="100">Instagram Link</th>
                    <th width="100">Linkedin Link</th>
                    <th width="40">IP Address</th>
                    <th width="25">Status</th>

                </tr>
            </thead>
            <tbody>
               @foreach ($users as  $user)
                <tr>
                    <td>{{ $user->volunteer_name }}</td>
                    <td>{{ $user->father_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{$user->dob  }}</td>
                    <td>{{ $user->mobile_no  }}</td>
                    <td>{{  $user->cnic_no }}</td>
                    <td>
                                @foreach ($skills as $skill)
                                    @if($user->hasUser($skill->id))
                                    
                                         {{$skill->skills_name.','; }}
                                       
                                @endif
                                @endforeach
                   </td>
                    <td>{{ isset($user->volunteerEducation->degree_name)?$user->volunteerEducation->degree_name: ''  }}</td>
                    <td>{{isset($user->volunteerExperiance->job_field)?$user->volunteerExperiance->job_field:'No Expericance'  }}</td>
                    <td>{{ isset($user->volunteerExperiance->experiance)?$user->volunteerExperiance->experiance:'No Expericance' }}</td>
                    <td>{{ $user->facebook_link  }}</td>
                    <td>{{ $user->twiiter_link }}</td>
                    <td>{{$user->linkdein_link  }}</td>
                    <td>{{$user->linkdein_link  }}</td>
                    <td>{{ $user->IP_Address }}</td>
                    <td>{{$user->Status  }}</td>











                </tr>
               @endforeach


            </tbody>
        </table>
