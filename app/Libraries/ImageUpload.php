<?php

namespace App\Libraries;

use Illuminate\Http\Request;
use stdClass;

use ImageKit\ImageKit;
use Illuminate\Support\Facades\Storage;

class ImageUpload
{

    public static function addImage($imageId, $file, $imageKitFolderName)
    {
        $imageKit = new ImageKit("public_+lpJw6ljVieHpTyrK+uuRHhbOF4=", "private_dY52zX3v+iotIuL0Rt+eXAYVafY=", "https://ik.imagekit.io/r9jmzjrcaew");

        $uniqueCode   = $imageId.rand(10000,99999);
        $imageName    = $uniqueCode.'_KYC.'.$file->extension();

        //Move file to local path
        $file->move(public_path('uploadkyc'), $imageName);
        $filePath = url('/')."/uploadkyc/".$imageName;

        //ImageKit Coding
        $imageResult = $imageKit->upload(
            [
                'file'              => fopen($filePath, "r"), // required 
                'fileName'          => $imageName, // required 
                'useUniqueFileName' => false, // optional 
                'folder'            => $imageKitFolderName."/",
                "customCoordinates" => null,
                "fileType"          => "image"
            ]
        );

        //gET Image Url
        $qsImageUrl = $imageKit->url([
              'urlEndpoint' => 'https://ik.imagekit.io/r9jmzjrcaew',
              'path'        => $imageKitFolderName."/".$imageName
        ]);

        //Delete file in local path
        $newFilePath = public_path('uploadkyc')."/".$imageName;
        if (file_exists($newFilePath)) {
           unlink($newFilePath);
        };

        return $qsImageUrl;
        
    }

    public static function addS3Upload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_SLIDER.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

        return $cdnUrl;
    }

    public static function addS3CAUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_CA.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

        return $cdnUrl;
    }

    public static function addS3ImgUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_IMG.'.$file->extension();
        // dd($imageName);
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

        return $cdnUrl;
    }

    public static function addS3PdfUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId;
        $imageName   = $uniqueCode.'_MT.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

        return $cdnUrl;
    }

    public static function addS3QuestionUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_'.date("Y-m-d").'.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;

        return $cdnUrl;
    }

    public static function addGcsQuestionUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_'.date("Y-m-d").'.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        // $path = Storage::disk('gcs')->put($filePath, file_get_contents($file));
        // $cdnUrl = "https://storage.googleapis.com/vid-careermate".$filePath;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;
        
        return $cdnUrl;
    }

    public static function addGcsUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_SLIDER.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('gcs')->put($filePath, file_get_contents($file));

        $cdnUrl = "https://storage.googleapis.com/vid-careermate".$filePath;

        return $cdnUrl;
    }

    public static function addGcsPdfUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId;
        $imageName   = $uniqueCode.'_MT.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;

        $path = Storage::disk('gcs')->put($filePath, file_get_contents($file));

        $cdnUrl = "https://storage.googleapis.com/vid-careermate".$filePath;

        return $cdnUrl;
    }

    public static function addAzureUpload($imageId, $file, $s3FolderName)
    {
        $uniqueCode  = $imageId.rand(10000,99999);
        $imageName   = $uniqueCode.'_IMG.'.$file->extension();
        $filePath    =  $s3FolderName . $imageName;
        
        // $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        // $cdnUrl = "https://djkhjrjky0a0s.cloudfront.net/vidhvaa-careermate".$filePath;

        $path = Storage::disk('s3')->put($filePath, file_get_contents($file));
        $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net".$filePath;
        
        return $cdnUrl;
    }
   /* public static function addS3ImgUploadAdmin1($imageId, $files, $s3FolderName)
    {
        $uploadedUrls = []; // To store uploaded image URLs

        foreach ($files as $file) {
            $uniqueCode  = $imageId . rand(10000, 99999);
            $imageName   = $uniqueCode . '_IMG.' . $file->extension();
            $filePath    = $s3FolderName . $imageName;

            Storage::disk('s3')->put($filePath, file_get_contents($file));
            $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net" . $filePath;

            $uploadedUrls[] = $cdnUrl;
        }

        return $uploadedUrls; // Return an array of uploaded URLs
    }*/

    public static function addS3ImgUploadAdmin($imageId, $files, $s3FolderName)
    {
        $uploadedUrls = []; // To store uploaded image URLs

        foreach ($files as $file) {
            // Get original file name and clean it
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            // $originalName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName); // Remove special characters
            $extension = $file->extension();
            
            $imageName = $originalName . '.' . $extension; // Preserve original filename
            $filePath = $s3FolderName . $imageName;
            // dd($filePath);
            // Upload file to S3
            Storage::disk('s3')->put($filePath, file_get_contents($file));

            $cdnUrl = "https://d3t1ql1vwawnhc.cloudfront.net" . $filePath;
            $uploadedUrls[] = $cdnUrl;
        }

        return $uploadedUrls; // Return an array of uploaded URLs
    }


}
