<div class="card " id="regForm">



    <div class="card-body">
        <form  action="{{route('volunteer.registration') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <h1>Register Volunteer</h1>
            <!-- One "tab" for each step in the form: -->
            <div class="row ">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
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
                                  <select multiple class="form-select" name="skills[]" id="" aria-label="City">
                                    <option value=""> <h4>Select Skills</h4> </option>
                                    @foreach ($skills as $skill )
                                    <option value="{{ $skill->id }}">{{ $skill->skills_name }}</option>
                                    @endforeach


                                  </select>
                                  @error('skills')
                                          <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                  @enderror
                                </div>
                             </div>
                          </div>
                        </div>
                     </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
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
                                        <input type="file" class="form-control" name="volunteer_profile_image" onchange="mainThamUrl(this)">
                                        @error('volunteer_profile_image')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>
                </div>

            </div>
            <div class="row mt-2">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="fas fa-user"></i>   Personal Infomation
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row mt-2">
                                <div class=" col-sm-6 p-2">
                                    <div class="form-group m-2 p-1">

                                        <input class="form-control" name="name"  placeholder="Enter You name..." aria-label="name" oninput="this.className = ''" >
                                        @error('name')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>

                                <div class="col-sm-6 p-2 ">
                                    <div class="form-group m-2 p-1">

                                        <input class="form-control" name="fathername" placeholder="Father name..."    oninput="this.className = ''" >
                                        @error('fathername')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row mt-2">

                                <div class="col-sm-3 col-md-3 col-lg-3 p-2 ">
                                    <div class="form-group m-2 p-1">

                                      <input type="text" name="dob" id="dob" class="form-control" placeholder="Select Date Of Birth">
                                      @error('dob')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 p-2">
                                    <div class="form-group  m-2 p-1">

                                        <select class=" form-select form-control" name="volunteer_type" id="volunteer_type"  >
                                          <option value="">What do You do?</option>
                                          <option value="Student">Student</option>
                                          <option value="Fresher">Fresher</option>
                                          <option value="Job Holder">Job Holder</option>
                                        </select>
                                        @error('gender')
                                          <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                          @enderror
                                      </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 p-2">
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
                                        @error('bloodgroup')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                      </div>
                                </div>
                                <div class="col-sm-3 col-md-3 col-lg-3 p-2">
                                    <div class="form-group  m-2 p-1">

                                        <select class=" form-select form-control" name="gender" id="gender"  id="">
                                          <option value="">Select Gender</option>
                                          <option value="Male">Male</option>
                                          <option value="Female">Female</option>
                                        </select>
                                        @error('gender')
                                          <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                          @enderror
                                      </div>

                                </div>




                            </div>
                            <div class="row mt-2 ">
                                <div class="col-sm-6 mt-1 p-2">
                                    <div class="form-group m-2 P-1">

                                        <input class="form-control" placeholder="CNIC..."           oninput="this.className = '' " name="cnicno">
                                        @error('cnicno')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-1 p-2">
                                    <div class="form-group m-2 P-1">

                                      <input type="email" name="email" id="" class="form-control" placeholder="Enter Email Address" aria-describedby="helpId">
                                      @error('email')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                 </div>
                            </div>
                            <div class="row mt-2  ">


                                <div class="col-sm-6 mt-1 p-2">
                                  <div class="form-group m-2 P-1">

                                    <input type="text" name="mobile" id="" class="form-control" placeholder="Enter Mobile Number" aria-describedby="helpId">
                                    @error('mobile')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                  </div>
                                </div>
                                <div class="col-sm-6 mt-1 p-2">
                                  <div class="form-group m-2 P-1">

                                    <input type="text" name="emergencycontact" id="" class="form-control" placeholder="Enter Emergency Contact number" aria-describedby="helpId">
                                    @error('emergencycontact')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                  </div>
                                </div>
                            </div>
                            <div class="row mt-2">


                                <div class="col-sm-6 mt-1 p-2">
                                  <div class="form-group m-2 P-1">
                                    <select class="form-select" name="province_name" id="">
                                      <option value="">Select Province</option>


                                      <option value="Sindh">Sindh</option>
                                      <option value="KPK">Khyber-Pakhtunkhwa</option>
                                      <option value="Punjab">Punjab</option>
                                      <option value="Blochaistan">Blochaistan</option>
                                      <option value="Azad Jammu & Kashmire">Azad Jammu & Kashmire</option>
                                      <option value="Gilgat Baltistan" >Gilgat Baltistan</option>

                                    </select>
                                    @error('province_name')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                    @enderror
                                  </div>

                                 </div>
                                 <div class=" col-sm-6 mt-1 p-2 ">

                                        <div class="form-group m-2 P-1">
                                       <select class="form-select" name="city_name" id="city_name">


                                    </select>
                                        @error('city_name')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                      </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-2">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                               <i class="fas fa-graduation-cap" ></i> Education
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class=" col-sm-4 mt-2 p-1">

                                    <div class="form-group m-2 P-1">
                                            <input type="text" name="education_degree"  class="form-control" placeholder="Enter you Degree/Department/Class" >
                                    @error('education_degree')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                    @enderror
                                    </div>

                                </div>
                                <div class="col-sm-4 mt-2 p-1 ">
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
                                      @error('education_smester')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-4 mt-2 p-1">
                                    <div class="form-group m-2 P-1">

                                      <input type="text" class="form-control" name="education_institute" id="" aria-describedby="helpId" placeholder="Enter Education Institute">
                                      @error('education_institute')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                      @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2" id="professional_details">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="fas fa-vr-cardboard"></i> Professional Details
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-3">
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
                                      @error('job_field')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                      @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class=" form-group m-2 p-1">

                                      <input type="text" name="organization" id="" class="form-control" placeholder="Enter Your Organization" >
                                      @error('organization')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                      @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group m-2 p-1">

                                      <input type="text" name="Designation" id="" class="form-control" placeholder="Enter You Designation" aria-describedby="helpId">
                                      @error('Designation')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                      @enderror
                                    </div>
                                </div>
                                <div class="col-lg-3">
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
                                      @error('job_experiance')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                      @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row mt-2 ">

              <div class="col-lg-12">
                <div class="card">
                  <div class="card-header">
                      <h4 class="card-title">
                          <i class="fas fa-cogs"></i>
                          Social Media  Links
                      </h4>
                  </div>
                  <div class="card-body">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class=" form-group mb-1">
                                <label for="" class="form-label"></label>
                                <input type="text" class="form-control" name="facebook_links" id="" aria-describedby="helpId" placeholder="FaceBook Profile  Account Link">
                                     @error('facebook_links')
                                           <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                     @enderror

                              </div>
                        </div>
                        <div class="col-lg-3">
                            <div class=" form-group mb-1">
                                <label for="" class="form-label"></label>
                                <input type="text" class="form-control" name="instagram_links" id="" aria-describedby="helpId" placeholder="Insatagaram Profile  Account Link">
                                @error('instagram_links')
                                <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                               @enderror
                              </div>
                        </div>
                        <div class="col-lg-3">
                            <div class=" form-group mb-1">
                                <label for="" class="form-label"></label>
                                <input type="text" class="form-control" name="twitter_links" id="" aria-describedby="helpId" placeholder="Twitter Profile  Account Links">
                                @error('twitter_links')
                                <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                               @enderror
                             </div>
                        </div>
                        <div class="col-lg-3">
                            <div class=" form-group mb-1">
                                <label for="" class="form-label"></label>
                                <input type="text" class="form-control" name="linkedin_links" id="" aria-describedby="helpId" placeholder="Linkdein Profile  Account Links">
                                @error('linkedin_links')
                                <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                               @enderror
                              </div>
                        </div>


                    </div>
                  </div>
               </div>
              </div>

            </div>
            <div class="row mt-2">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title"><i class="fas fa-task"></i>Prefered Work</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-3 mt-2 p-1">
                                    <h5 class="text-start fs-4 text-decoration-underline">Work Type</h5>
                                    <div class="form-check ">
                                        <input class="form-check-input" type="radio" name="work_type" id="" value="Remote">
                                        <label class="form-check-label" for="">Remote</label>
                                      </div>
                                      <div class="form-check ">
                                        <input class="form-check-input" type="radio" name="work_type" id="" value="Office">
                                        <label class="form-check-label" for="">Office</label>
                                      </div>


                                      @error('shift')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                     @enderror
                                </div>
                                <div class="col-lg-9 mt-2 p-1">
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

                                        @error('workings_day')
                                        <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                                          @enderror

                                    </div>





                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="row mr-2 mt-2">
                <div class="mb-3">
                  <label for="" class="form-label">
                    How did you come to know about Alkhidmat Foundation Pakistan?
                  </label>
                  <textarea class="form-control" name="volunteer_description" id="" columns="10"rows="3"></textarea>
                  @error('volunteer_description')
                                      <span class="text-danger" id="reg-error-message">{{ $message }}</span>

                 @enderror
                </div>
            </div>
            <div class="form-group mr-2">
              <button type="submit" class="btn btn-success">Registration</button>
          </div>


    </div>








          </form>
    </div>
</div>
