
            @csrf
    <div class="card " id="regForm">



        <div class="card-body">


                <!-- One "tab" for each step in the form: -->
                   <div class="row ">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title">
                                    <i class="fas fa-user"></i>   Personal Infomation
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row mt-2">
                                    <div class=" col-sm-6 p-2">
                                        <div class="form-group m-2 p-1">

                                            <input class="form-control" name="name"  placeholder="Enter You name..." aria-label="name" oninput="this.className = ''" >

                                                                                </div>
                                        <span class="text-danger modal-error-text name_error"></span>
                                    </div>

                                    <div class="col-sm-6 p-2 ">
                                        <div class="form-group m-2 p-1">

                                            <input class="form-control" name="fathername" placeholder="Father name..."    oninput="this.className = ''" >

                                        </div>
                                        <span class="text-danger modal-error-text fathername_error"></span>
                                    </div>
                                </div>
                                <div class="row mt-2">

                                    <div class="col-sm-6 col-md-6 col-lg-6 p-2 ">
                                        <div class="form-group m-2 p-1">

                                        <input type="date" name="dob" id="dob" class=" form-control " placeholder="">
                                        <small class="text-danger">Date Of Birth</small>

                                        @error('dob')
                                            <span class="text-danger">{{ $message }}</span>

                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 p-2">
                                        <div class="form-group  m-2 p-1">

                                            <select class=" form-select form-control" name="volunteer_type" id="volunteer_type"  >
                                            <option value="">What do You do?</option>
                                            <option value="Student">Student</option>
                                            <option value="Fresher">Fresher</option>
                                            <option value="Job Holder">Job Holder</option>
                                            </select>

                                        </div>
                                        <span class="text-danger modal-error-text volunteer_type_error"></span>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 p-2">
                                        <div class="form-group m-2 p-1">

                                            <select class="form-select form-control" name="bloodgroup"  id="">
                                            <option value="">Select Blood Group</option>
                                            <option value="A+">A+</option>
                                            <option value="A-">A-</option>
                                            <option value="B+">B+</option>
                                            <option value="B-">B-</option>
                                            <option value="O+">O+</option>
                                            <option value="O-">O-</option>
                                            <option value="AB+">AB+</option>
                                            <option value="AB-">AB-</option>
                                            </select>

                                        </div>
                                        <span class="text-danger modal-error-text bloodgroup_error"></span>
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-6 p-2">
                                        <div class="form-group  m-2 p-1">

                                            <select class=" form-select form-control" name="gender" id="gender"  id="">
                                            <option value="">Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                            </select>

                                        </div>
                                        <span class="text-danger modal-error-text gender_error"></span>

                                    </div>




                                </div>
                                <div class="row mt-2 ">
                                    <div class="col-sm-6 mt-1 p-2">
                                        <div class="form-group m-2 P-1">

                                            <input class="form-control" placeholder="CNIC..."           oninput="this.className = '' " name="cnic_no">

                                        </div>
                                        <span class="text-danger modal-error-text cnicno_error"></span>
                                    </div>
                                    <div class="col-sm-6 mt-1 p-2">
                                        <div class="form-group m-2 P-1">

                                        <input type="email" name="email" id="" class="form-control" placeholder="Enter Email Address" aria-describedby="helpId">

                                        </div>
                                        <span class="text-danger modal-error-text email_error"></span>
                                    </div>
                                </div>
                                <div class="row mt-2  ">


                                    <div class="col-sm-6 mt-1 p-2">
                                    <div class="form-group m-2 P-1">

                                        <input type="text" name="mobile_no" id="" class="form-control" placeholder="Enter Mobile Number" aria-describedby="helpId">

                                    </div>
                                    <span class="text-danger modal-error-text mobile__error"></span>
                                    </div>
                                    <div class="col-sm-6 mt-1 p-2">
                                    <div class="form-group m-2 P-1">

                                        <input type="text" name="emergencycontact" id="" class="form-control" placeholder="Enter Emergency Contact number" aria-describedby="helpId">

                                    </div>
                                        <span class="text-danger modal-error-text emergencycontact_error"></span>
                                    </div>
                                </div>
                                <div class="row mt-2">


                                    <div class="col-sm-6 mt-1 p-2">
                                    <div class="form-group m-2 P-1">
                                     <select class="form-select" name="country_name" id="">
                                        <option value="">Select Country Name</option>

                                        @include('frontend.common.country_list')
                                        <!--<option value="Sindh">Sindh</option>-->
                                        <!--<option value="KPK">Khyber-Pakhtunkhwa</option>-->
                                        <!--<option value="Punjab">Punjab</option>-->
                                        <!--<option value="Blochaistan">Blochaistan</option>-->
                                        <!--<option value="Azad Jammu & Kashmire">Azad Jammu & Kashmire</option>-->
                                        <!--<option value="Gilgat Baltistan" >Gilgat Baltistan</option>-->

                                      </select>

                                    </div>
                                    <span class="text-danger modal-error-text province_name_error"></span>

                                    </div>
                                    <div class=" col-sm-6 mt-1 p-2 ">

                                        <!--    <div class="form-group m-2 P-1">-->
                                        <!--<select class="form-select" name="city_name" id="city_name">-->


                                        <!--</select>-->

                                        <!--</div>-->

                                        <div class="form-group m-2 P-1">

                                                <input type="text" name="city_name" id="" class="form-control" placeholder="Enter City Name" aria-describedby="helpId">

                                        </div>
                                        <span class="text-danger modal-error-text city_name_error"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-2 ">



                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title">
                                    <i class="fas fa-cogs"></i>
                                    Skills
                                </h4>
                            </div>
                            <div class="card-body">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="mb-3 form-inline">
                                        <label for="">I want to volunteer  as</label>
                                    <select id="ex-search" multiple="multiple" class="form-select" name="skills[]"  aria-label="Skill">
                                        <option value=""> <h4>Select Skills</h4> </option>
                                        @foreach ($skills as $skill )
                                        <option value="{{ $skill->id }}">{{ $skill->skills_name }}</option>
                                        @endforeach


                                    </select>

                                    </div>
                                            <span class="text-danger modal-error-text skills_error"></span>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title">
                                <i class="fas fa-graduation-cap" ></i> Education
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class=" col-sm-6 mt-2 p-1">

                                        <div class="form-group m-2 P-1">
                                                <input type="text" name="education_degree"  class="form-control" placeholder="Enter you Degree/Department/Class" >

                                        </div>
                                        <span class="text-danger modal-error-text education_degree_error"></span>

                                    </div>
                                    <div class="col-sm-6 mt-2 p-1 ">
                                        <div class=" form-group m-2 P-1">

                                        <select class="form-control form-select" name="education_smester" id="">
                                            <option value="">Select Semester/Other Option</option>
                                            <option value="Smester-1">Smester-1</option>
                                            <option value="Smester-2">Smester-2</option>
                                            <option value="Smester-3">Smester-3</option>
                                            <option value="Smester-4">Smester-3</option>
                                            <option value="Smester-5">Smester-5</option>
                                            <option value="Smester-6">Smester-6</option>
                                            <option value="Smester-7">Smester-7</option>
                                            <option value="Smester-8">Smester-8</option>
                                            <option value="Part-1">Part-1</option>
                                            <option value="Part-2">Part-2</option>
                                            <option value="Degree Completed">Degree Completed</option>
                                        </select>

                                        </div>
                                        <span class="text-danger modal-error-text education_smester_error"></span>
                                    </div>
                                    <div class="col-sm-6 mt-2 p-1">
                                        <div class="form-group m-2 P-1">

                                        <input type="text" class="form-control" name="education_institute" id="" aria-describedby="helpId" placeholder="Enter Education Institute">

                                        </div>
                                        <span class="text-danger modal-error-text education_institute_error"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-2" id="professional_details">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title">
                                    <i class="fas fa-vr-cardboard"></i> Professional Details
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class=" form-group m-2 p-1">

                                        <select class="form-select " name="job_field" id="">
                                            <option value="">Selet Your Field</option>
                                            <option value="Doctor">Doctor</option>
                                            <option value="Engineer">Engineer</option>
                                            <option value="Management">Management</option>
                                            <option value="Agriculture">Agriculture</option>
                                            <option value="Teacher">Teacher</option>
                                            <option value="Business">Business</option>
                                            <option value="IT">IT</option>

                                        </select>

                                        </div>
                                        <span class="text-danger modal-error-text job_field_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class=" form-group m-2 p-1">

                                        <input type="text" name="organization" id="" class="form-control" placeholder="Enter Your Organization" >

                                        </div>
                                        <span class="text-danger modal-error-text organization_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group m-2 p-1">

                                        <input type="text" name="Designation" id="" class="form-control" placeholder="Enter You Designation" aria-describedby="helpId">

                                        </div>
                                        <span class="text-danger modal-error-text Designation_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class=" form-group m-2 p-1">

                                        <select class="form-select form-control-sm" name="job_experiance" id="">
                                            <option value="">Select Experiance</option>

                                            <option value="Less Than month 6"> Less Than 6 month</option>
                                            <option value="Between 6 Month & 1 Year">Between 6 Month & 1 Year</option>
                                            <option value="Between 1 year & 2 year">Between 1 year & 2 year</option>
                                            <option value="Between 1 year & 2 year">Between 2 year & 3 year</option>
                                            <option value="Between 3 year & 4 year">Between 3 year & 4 year</option>
                                            <option value="Between 4 year & 5 year">Between 4 year & 5 year</option>
                                            <option value="Between 3 year & 4 year">More Than 5 Year</option>
                                        </select>

                                        </div>
                                        <span class="text-danger modal-error-text job_experiance_error"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row mt-2 ">

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title">
                                    <i class="fas fa-cogs"></i>
                                    Social Media Profile                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class=" form-group mb-1">
                                            <label for="" class="form-label"></label>
                                            <input type="text" class="form-control" name="facebook_links" id="" aria-describedby="helpId" placeholder="Facebook User Name">


                                        </div>
                                        <span class="text-danger modal-error-text facebook_inks_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class=" form-group mb-1">
                                            <label for="" class="form-label"></label>
                                            <input type="text" class="form-control" name="instagram_links" id="" aria-describedby="helpId" placeholder="Insatagaram User Name">

                                        </div>
                                        <span class="text-danger modal-error-text instagram_links_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class=" form-group mb-1">
                                            <label for="" class="form-label"></label>
                                            <input type="text" class="form-control" name="twitter_links" id="" aria-describedby="helpId" placeholder="Twitter User Name">

                                        </div>
                                        <span class="text-danger modal-error-text twitter_links_error"></span>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class=" form-group mb-1">
                                            <label for="" class="form-label"></label>
                                            <input type="text" class="form-control" name="linkedin_links" id="" aria-describedby="helpId" placeholder="Linkdein User Name">

                                        </div>
                                        <span class="text-danger modal-error-text linkedin_links_error"></span>
                                    </div>


                                </div>
                            </div>
                    </div>
                </div>


                <div class="row mt-2">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title"><i class="fas fa-task"></i>Prefered Work</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 mt-2 p-1">
                                        <h5 class="text-start fs-4 text-decoration-underline">Work Type</h5>
                                        <div class="form-check ">
                                            <input class="form-check-input" type="radio" name="work_type" id="" value="Remote">
                                            <label class="form-check-label" for="">Remote</label>
                                        </div>
                                        <div class="form-check ">
                                            <input class="form-check-input" type="radio" name="work_type" id="" value="Office">
                                            <label class="form-check-label" for="">Office</label>
                                        </div>



                                         <span class="text-danger modal-error-text work_type_error"></span>
                                    </div>
                                    <div class="col-lg-12 mt-2 p-1">
                                        <div class="row">
                                            <div class="col-lg-12 ">
                                                <h5 class="text-start fs-4 text-decoration-underline">Availability</h5>
                                            </div>

                                            <div class="col-lg-12  ">
                                                <div class="form-check form-check-inline  m-2 ">
                                                    <input class="form-check-input" type="checkbox" id="" name="workings_day[]"value="Mon">
                                                    <label class="form-check-label" for="">Monday</label>
                                                </div>
                                                <div class="form-check form-check-inline  m-2">
                                                    <input class="form-check-input" type="checkbox" id=""  name="workings_day[]"value="Tuesday">
                                                    <label class="form-check-label" for="">Tuesday</label>
                                                </div>
                                                <div class="form-check form-check-inline  m-2">
                                                    <input class="form-check-input" type="checkbox" id="" name="workings_day[]"value="Wednesday" >
                                                    <label class="form-check-label" for="">Wednesday</label>
                                                </div>
                                                <div class="form-check form-check-inline  m-2">
                                                    <input class="form-check-input" type="checkbox" id=""name="workings_day[]" value="Thursday" >
                                                    <label class="form-check-label" for="">Thursday</label>
                                                </div>
                                                <div class="form-check form-check-inline  m-2">
                                                    <input class="form-check-input" type="checkbox" id="" name="workings_day[]"value="Friday" >
                                                    <label class="form-check-label" for="">Friday</label>
                                                </div>
                                                <div class="form-check form-check-inline  m-2">
                                                    <input class="form-check-input" type="checkbox" id="" name="workings_day[]"value="Saturday" >
                                                    <label class="form-check-label" for="">Saturday</label>
                                                </div>
                                            </div>
                                        </div>

                                             <span class="text-danger modal-error-text workings_day_error"></span>

                                        </div>





                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <div class="row mr-2 mt-2">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="" class="form-label">
                                How did you come to know about Alkhidmat Foundation Pakistan?
                            </label>
                            <textarea class="form-control" name="volunteer_description" id="" columns="10"rows="3"></textarea>

                            </div>
                             <span class="text-danger modal-error-text volunteer_description_error"></span>
                    </div>
                     <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header custom-header">
                                <h4 class="card-title"> <i class="fas fa-upload"></i> Upload Profile Image</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 text-center ">
                                        <div class="volunteer_profile_image">
                                            <img id="mainThmb" src="" class="img-fluid rounded-top"  alt="" >
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Upload Profile Photo</label>
                                            <input type="file" class="form-control" name="volunteer_profile_image" >

                                        </div>
                                        <span class="text-danger modal-error-text volunteer_profile_image_error"></span>
                                    </div>

                                </div>

                            </div>

                        </div>
                    </div>
                    <div class="col-lg-12 mt-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="terms_and_conditions" value="1" onclick="terms_changed(this)" >
                            <label class="form-check-label" for="">
                                Please read the our
                                <a href="{{ route('terms_and_conditions') }}" target="_blank" rel="noopener noreferrer">
                                   Terms & Conditions
                                </a>
                            </label>
                          </div>

                    </div>
                </div>




        </div>









        </div>

