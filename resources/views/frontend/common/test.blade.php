<script type="text/javascript">
    var image_frame;
    var image_photo;



    function mainThamUrl(input){
               if(input.files && input.files[0]){
                   var reader = new FileReader();
                   reader.onload = function(e){

                       $('#mainThmb').attr('src', e.target.result).width(288).height(192);
                   }
                   reader.readAsDataURL(input.files[0]);


                   return mergeImage();
               }
       }

    function mergeImage(){

       image_frame = document.getElementById('image_frame');
       image_photo = document.getElementById('image_photo');
       myCanvas  = document.getElementById('convas');
       console.log(image_frame.width);
       var ctx = canvas.getContext("2d");

         var w = image_frame.width;
         var h = image_frame.height;

         myCanvas.width  = w;
         myCanvas.height = h;

         var pixels = 4 * w * h;
         ctx.drawImage(image_frame, 0, 0);

         var image1 = context.getImageData(0, 0, w, h);
         var imageData1 = image1.data;
         ctx.drawImage(image_photo, 0, 0);

         var image2 = context.getImageData(0, 0, w, h);
         var imageData2 = image2.data;

         while(pixels--) {
            imageData1[pixels] = imageData1[pixels] * 0.5 + imageData2[pixels] * 0.5;
         }
         image1.data = imageData1;
         ctx.putImageData(image1, 0, 0);

     }



   </script>

   <script type="text/javascript">

         var myImg1 = document.getElementById('myImg1');
         var myImg2 = document.getElementById('myImg2');
         var myCanvas = document.getElementById("canvas");
         var ctx = canvas.getContext("2d");

         // width and height
         var w = img1.width;
         var h = img1.height;

         myCanvas.width = w;
         myCanvas.height = h;

         var pixels = 4 * w * h;
         ctx.drawImage(myImg1, 0, 0);

         var image1 = context.getImageData(0, 0, w, h);
         var imageData1 = image1.data;
         ctx.drawImage(myImg2, 0, 0);

         var image2 = context.getImageData(0, 0, w, h);
         var imageData2 = image2.data;

         while (pixels--) {
            imageData1[pixels] = imageData1[pixels] * 0.5 + imageData2[pixels] * 0.5;
         }
         image1.data = imageData1;
         ctx.putImageData(image1, 0, 0);

       function downloadCanvas(){
       // get canvas data
       var image = canvas.toDataURL();

       // create temporary link
       var tmpLink = document.createElement( 'a' );
       tmpLink.download = 'image.png'; // set the name of the download file
       tmpLink.href = image;

       // temporarily add link to body and initiate the download
       document.body.appendChild( tmpLink );
       tmpLink.click();
       document.body.removeChild( tmpLink );
       }
   </script>

<script type="text/javascript">
    var canvas;
    var ctx;
    var img1;
    var img2;
    var imagesLoaded;

    function mainThamUrl(input){
         if(input.files && input.files[0]){
             var reader = new FileReader();
             reader.onload = function(e){
                 canvas = document.getElementById("canvas");

                 ctx = canvas.getContext("2d");
                 img1 = loadImage(document.getElementById('image_frame').getAttribute('src'), main);
                 img2 = loadImage(reader.result, main);
                 console.log(img1);
                 console.log(img2);
                 imagesLoaded = 0;
                 $('#mainThmb').attr('src', reader.result);
             }
             reader.readAsDataURL(input.files[0]);



         }
    }

    function main() {
        imagesLoaded += 1;/*  w  w  w . d   e  m  o   2s    .c   o m  */
      if(imagesLoaded == 2) {
            // composite now
            ctx.drawImage(img1, 0, 0);
            ctx.globalAlpha = 0.5;
            ctx.drawImage(img2, 0, 0);
        }
    }
    function loadImage(src, onload) {
        // http://www.thefutureoftheweb.com/blog/image-onload-isnt-being-called
        var img = new Image();
        img.onload = onload;
        img.src = src;
        return img;
    }

    function download() {
            const image = canvas.toDataURL();
            const link = document.createElement("a");
            link.href = image;
            link.download = "image.png";
            link.click();
          }


</script>

<script type="text/javascript">
    var canvas;
    var ctx;
    var img1 =new Image();
    var img2 = new Image();
    var imagesLoaded;
    function mainThamUrl(input){
    if(input.files && input.files[0]){
               var reader = new FileReader();
               reader.onload = function(e){
                $('#mainThmb').attr('src', '');
                   $('#mainThmb').attr('src', e.target.result);
                    img2 = e.target.result;
               }
                reader.readAsDataURL(input.files[0]);


               return mergeImage();
     }
    }
 function mergeImage(){
            img1 = document.getElementById('image_frame');
            myCanvas = document.getElementById("canvas");
            ctx = myCanvas.getContext("2d");

            // width and height
            var w = img1.width;
            var h = img1.height;

            myCanvas.width = w;
            myCanvas.height = h;

            var pixels = 4 * w * h;

            ctx.drawImage(img1, 0, 0);
            var image1 = ctx.getImageData(0, 0, w, h);
            var imageData1 = image1.data;

            ctx.drawImage(img2, 0, 0);
            var image2 = ctx.getImageData(0, 0, w, h);
            var imageData2 = image2.data;

            while (pixels--) {
            imageData1[pixels] = imageData1[pixels] * 0.5 + imageData2[pixels] * 0.5;
            }
            image1.data = imageData1;
            ctx.putImageData(image1, 0, 0);

     }

   function downloadCanvas(){
   // get canvas data
   var image = canvas.toDataURL();

   // create temporary link
   var tmpLink = document.createElement( 'a' );
   tmpLink.download = 'image.png'; // set the name of the download file
   tmpLink.href = image;

   // temporarily add link to body and initiate the download
   document.body.appendChild( tmpLink );
   tmpLink.click();
   document.body.removeChild( tmpLink );
   }



    function download() {
            const image = canvas.toDataURL();
            const link = document.createElement("a");
            link.href = image;
            link.download = "image.png";
            link.click();
    }


</script>

<div class="row">
    {{-- NEW CARD DESIGN START--}}
    @foreach ($vmt as $v)
    <div class="col-lg-3 " id="search_volunteer">
       <div class="card mt-5 border-0">
        <div class="card-body d-flex justify-content-around" style="background-color: #eeeeee;">
            <div class="text-left overflow-hidden">
                <img src="{{asset('uplaods/volunteer_profile/'.$v->profile_photo_path)}}"  alt="Volunteer Photo" style=" border-radius:50%; width: 150px; height:150px;">
            </div>
        </div>
        <div class="card-footer text-white" style="background-color:#003c73;">
                <div class="text-left ml-2">
                    <h6 class="card-title text-center">{{ $v->name }}</h6>

                </div>


                    <span class=" card-text badge rounded-pill bg-warning text-dark">
                         {{$v->desigination }}
                        </span>
               <div class="d-flex justify-content-between">
                     <a href="{{$v->facebook_link  }}"   target="_blank" class="btn btn-primary btn-circle btn-sm m-1">
                                    <i class="fab fa-facebook-f "></i></a>

                                  <a href="{{$v->twiiter_link}}" target="_blank" class=" btn btn-primary btn-circle btn-sm  btn-twitter m-1"> <i class="fab fa-twitter"></i></a>
                                 <a href="{{$v->instagram_link}}" target="_blank" class="btn btn-circle btn-sm btn-instagram m-1" style="background:#bc2a8d; text-color:white"> <i class="fab fa-instagram    "></i></a>
                                  <a href="{{$v->linkdein_link}}" target="_blank" class="btn btn-primary btn-circle btn-sm btn-linkdein m-1"> <i class="fab fa-linkedin"></i> </a></td>
               </div>


        </div>
       </div>
    </div>
    @endforeach

</div>
