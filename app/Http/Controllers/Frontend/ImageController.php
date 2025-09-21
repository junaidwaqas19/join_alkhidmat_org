<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Image;
use Illuminate\Http\UploadedFile;
use App\Models\ImageCampgainList;
use App\Models\CampgainImage;
use Illuminate\Support\Facades\File;



class ImageController extends Controller
{

   public function storeImage(Request $request){

          try {

            $img =CampgainImage::find($request->id);
            $folderPath = public_path('uplaods/client_image/');

            $image_parts = explode(";base64,", $request->image);
            $image_type_aux = explode("image/", $image_parts[0]);
            $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);

            $imageName = uniqid() . '.png';

            $imageFullPath = $folderPath.$imageName;

            ini_set('max_execution_time', 300);

            // get image path
            $image1 = str_replace('\\', '/', public_path( $img->campagin_Image_frame));

            // Save the image to the server
            file_put_contents($imageFullPath, $image_base64);

            // Check if the image exists
            if (!file_exists($imageFullPath)) {
                throw new Exception("The image file does not exist.");
            }

            // Create an image from the uploaded file
            $src = imagecreatefromstring(file_get_contents($imageFullPath));

            // Get the dimensions of the uploaded image
            list($width, $height) = getimagesize($imageFullPath);

            // Check if the second image exists
            if (!file_exists($image1)) {
                throw new Exception("The second image file does not exist.");
            }

            // Create an image from the second image
            $fg = imagecreatefrompng($image1);

            // Create a new image with the same dimensions as the uploaded image
            $croppedFG = imagecreatetruecolor($width, $height);

            // Set the background color of the new image to transparent
            $background = imagecolorallocate($croppedFG, 0, 0, 0);
            imagecolortransparent($croppedFG, $background);
            imagealphablending($croppedFG, false);
            imagesavealpha($croppedFG, true);

            // Resize the second image and copy it onto the new image
            imagecopyresized($croppedFG, $fg, 0, 0, 0, 0, $width, $height, 400, 400);

            // Start merging the images
            $out = imagecreatetruecolor($width, $height);
            imagecopyresampled($out, $src, 0, 0, 0, 0, $width, $height, $width, $height);
            imagecopyresampled($out, $croppedFG, 0, 0, 0, 0, $width, $height, $width, $height);

            // Save the merged image to the server
            $imageName = time().'mi.png';
            $file_name ='uplaods/merge_images/'.$imageName;
            imagepng($out,$file_name);

            // Get the URL of the merged image
            $url = asset($file_name);

            $dci= $request->dc+1;
            $download_count = CampgainImage::findOrFail($request->id)->update(['downloads'=>$dci]);

            // testing code
            if(file_exists($imageFullPath)){
                unlink($imageFullPath);
            }


            // Return the URL and file path in a JSON response
            return response()->json(['img_url' => $url,'path'=>$file_name ,'downloads' => $dci,'imageName'=>$imageName]);
        } catch (\Exception $e) {
            // Return the error message
            return response()->json(['error' => $e->getMessage()]);
        }



    }


   public function deleteImage(Request $request){

       //merge image delete
        unlink($request->path);
 }




 }
