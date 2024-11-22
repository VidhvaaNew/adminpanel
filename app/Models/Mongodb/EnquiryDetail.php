<?php 
namespace App\Models\Mongodb;

use Jenssegers\Mongodb\Eloquent\Model;

class EnquiryDetail extends Model
{
   protected $connection = 'mongodb';
   protected $collection = 'enquiry_details';

}
