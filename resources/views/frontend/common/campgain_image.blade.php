<div class="card bg-white mt-2  shadow-lg bg-white text-success position-relative" style="width:18rem">

    <div class="card-header position-relative  p-0" style="width:18rem;height:18rem;">
        <div class="image_area">
            <form method="post">
                <label for="upload_images" class="upload_images">
                    <input type="hidden" name="ci_id" id="ci_id" value="{{ $camp_images->id }}">
                    <img src="{{ isset($camp_images)?asset($camp_images->campagin_Image_frame):'' }}" id="ci_image" class="img-responsive " style="height: 18rem;width:18rem;" />
                    <div class="overlay">
                        <div class="text-center mt-2" style="color: white !important">Click to upload Image   <input type="file" name="image" style="color: white !important" class="image-user border-0" id="upload_image"  /></div>

                    </div>

                </label>
            </form>
        </div>



    </div>

  <div class="card-body text-center">
    <h5 class="mx-1">"{{ isset($camp_images->campgain_title)?$camp_images->campgain_title: '' }}"</h5>
  </div>
  <div class="card-footer">
    Supporters: <h5 id="download_value"> {{isset($camp_images->downloads)? $camp_images->downloads:0 }}</h5>
  </div>



  </div>
  <button style="display: none" type="button" class="btn btn-primary btn-lg hidden-button" id="launchButton" data-bs-toggle="modal" data-bs-target="#ci-image-modal">
    Launch
</button>
</div>
<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal modal-image fade" id="ci-image-modal" tabindex="-1" role="dialog" aria-labelledby="modalTitleId" aria-hidden="true">
    <div class="modal-dialog  modal-xl" role="document">
        <div class="modal-content">
                <div class="modal-header">
                        <h5 class="modal-title" id="modalTitleId">Crop Image</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 ">
                        <div class="img-container">
                            <div class="row ">
                                <div class="col-md-6 output">
                                    <div class="frame">


                                    </div>


                                    <div class="preview" >

                                    </div>
                                </div>
                                <div class="col-md-6   ">
                                    <img id="image-user"  src="https://avatars0.githubusercontent.com/u/3456749">
                                </div>
                            </div>
                            <div class="row mt-4 ">




                            </div>
                        </div>
                </div>
            <div class="modal-footer">
                <button type="button"  class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" id="crop" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>





